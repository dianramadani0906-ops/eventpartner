<?php

namespace Tests\Feature;

use App\Models\Agreement;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Negotiation;
use App\Models\SponsorshipPackage;
use App\Models\SponsorshipRealization;
use App\Models\SponsorshipSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SponsorshipBusinessFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_end_to_end_sponsorship_lifecycle_and_visibility_across_roles(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $organizer = User::factory()->create(['role' => User::ROLE_ORGANIZER]);
        $otherOrganizer = User::factory()->create(['role' => User::ROLE_ORGANIZER]);
        $sponsor = User::factory()->create(['role' => User::ROLE_SPONSOR]);
        $otherSponsor = User::factory()->create(['role' => User::ROLE_SPONSOR]);
        $category = EventCategory::create(['name' => 'Festival', 'slug' => 'festival']);

        // 1. Organizer creates event & package
        $this->actingAs($organizer)->post(route('organizer.events.store'), [
            'title' => 'Indo Tech Fest 2026',
            'category_id' => $category->id,
            'short_description' => 'Festival teknologi nasional',
            'description' => 'Deskripsi lengkap Indo Tech Fest 2026.',
            'start_date' => now()->addDays(30)->toDateString(),
            'end_date' => now()->addDays(31)->toDateString(),
            'location' => 'ICE BSD',
            'city' => 'Tangerang',
            'expected_audience' => 3000,
            'status' => 'published',
            'sponsorship_open' => '1',
        ])->assertRedirect();

        $event = Event::where('title', 'Indo Tech Fest 2026')->firstOrFail();

        // Other organizer cannot edit/view this event (IDOR)
        $this->actingAs($otherOrganizer)->get(route('organizer.events.edit', $event))->assertForbidden();

        $this->actingAs($organizer)->post(route('organizer.events.packages.store', $event), [
            'name' => 'Platinum',
            'badge_label' => 'Utama',
            'tier_color' => 'primary',
            'description' => 'Paket utama',
            'amount' => 100000000,
            'quota' => 2,
            'benefits' => "Logo di panggung utama\nBooth 4x4m",
        ])->assertRedirect();

        $package = SponsorshipPackage::where('event_id', $event->id)->firstOrFail();

        // Update package
        $this->actingAs($organizer)->put(route('organizer.events.packages.update', [$event, $package]), [
            'name' => 'Platinum Plus',
            'badge_label' => 'Eksklusif',
            'amount' => 110000000,
            'quota' => 2,
            'benefits' => "Logo utama\nBooth 6x6m",
        ])->assertRedirect();
        $this->assertEquals('Platinum Plus', $package->fresh()->name);

        // 2. Invalid submission & invalid file rejected without success flash
        $badRes = $this->actingAs($sponsor)->post(route('sponsor.submissions.store', $event->slug), [
            'package_id' => $package->id,
            'company_name' => 'PT Maju Terus',
            'pic_name' => 'Andi',
            'pic_email' => 'andi@maju.id',
            'pic_phone' => '08123456789',
            'cooperation_goals' => 'Branding produk baru',
            'proposal_file' => UploadedFile::fake()->create('malicious.php', 100, 'application/x-php'),
        ]);
        $badRes->assertSessionHasErrors('proposal_file');
        $badRes->assertSessionMissing('success');
        $this->assertDatabaseCount('sponsorship_submissions', 0);

        // 3. Valid submission with PDF proposal
        $okRes = $this->actingAs($sponsor)->post(route('sponsor.submissions.store', $event->slug), [
            'package_id' => $package->id,
            'company_name' => 'PT Maju Terus',
            'pic_name' => 'Andi',
            'pic_email' => 'andi@maju.id',
            'pic_phone' => '08123456789',
            'proposed_amount' => 95000000,
            'cooperation_goals' => 'Branding produk cloud baru',
            'proposal_file' => UploadedFile::fake()->create('proposal.pdf', 500, 'application/pdf'),
        ]);
        $submission = SponsorshipSubmission::where('event_id', $event->id)->firstOrFail();
        $okRes->assertRedirect(route('sponsor.submissions.show', $submission));
        $okRes->assertSessionHas('success');

        // 4. Appears in Sponsor history, Organizer incoming, and Admin submissions
        $this->actingAs($sponsor)->get(route('sponsor.submissions.index'))
            ->assertOk()
            ->assertSee($submission->reference_code)
            ->assertSee('Indo Tech Fest 2026');

        $this->actingAs($organizer)->get(route('organizer.submissions.index'))
            ->assertOk()
            ->assertSee($submission->reference_code)
            ->assertSee('PT Maju Terus');

        $this->actingAs($admin)->get(route('admin.submissions.index'))
            ->assertOk()
            ->assertSee($submission->reference_code)
            ->assertSee('PT Maju Terus');

        // Duplicate active submission prevented
        $this->actingAs($sponsor)->post(route('sponsor.submissions.store', $event->slug), [
            'package_id' => $package->id,
            'company_name' => 'PT Maju Terus',
            'pic_name' => 'Andi',
            'pic_email' => 'andi@maju.id',
            'pic_phone' => '08123456789',
            'cooperation_goals' => 'Duplikat',
            'proposal_file' => UploadedFile::fake()->create('proposal2.pdf', 200, 'application/pdf'),
        ])->assertRedirect(route('sponsor.submissions.index'))->assertSessionHas('error');
        $this->assertDatabaseCount('sponsorship_submissions', 1);

        // IDOR checks on submission & document
        $document = $submission->documents()->firstOrFail();
        $this->actingAs($otherSponsor)->get(route('sponsor.submissions.show', $submission))->assertForbidden();
        $this->actingAs($otherSponsor)->get(route('files.submission', $document))->assertForbidden();
        $this->actingAs($organizer)->get(route('files.submission', $document))->assertOk();
        $this->actingAs($admin)->get(route('files.submission', $document))->assertOk();

        // 5. Organizer moves submission to negotiation (reflected in Sponsor view)
        $this->actingAs($organizer)->patch(route('organizer.submissions.status', $submission), [
            'status' => 'negotiating',
            'review_notes' => 'Mari kita diskusikan detail booth.',
        ])->assertRedirect(route('negotiations.show', $submission));

        $this->actingAs($sponsor)->get(route('sponsor.submissions.show', $submission))
            ->assertOk()
            ->assertSee('Negosiasi');

        $negotiation = Negotiation::where('submission_id', $submission->id)->firstOrFail();

        // 6. Negotiation messages & deal
        $this->actingAs($sponsor)->post(route('negotiations.messages.store', $negotiation), [
            'body' => 'Kami setuju dengan nominal Rp 95.000.000.',
            'offer_amount' => 95000000,
        ])->assertRedirect();

        $this->actingAs($organizer)->post(route('negotiations.deal', $negotiation))->assertRedirect();
        $this->assertEquals('deal_reached', $negotiation->fresh()->status);

        // 7. MoU creation, document access & signing
        $this->actingAs($organizer)->post(route('agreements.store', $submission), [
            'agreed_amount' => 95000000,
            'agreement_date' => now()->toDateString(),
            'deliverables' => "Logo di panggung utama\nBooth 4x4m",
            'payment_terms' => 'DP 50% dan Pelunasan 50%',
            'organizer_signatory_name' => $organizer->name,
            'organizer_signatory_title' => 'Director',
        ])->assertRedirect();

        $agreement = Agreement::where('submission_id', $submission->id)->firstOrFail();

        $this->actingAs($sponsor)->post(route('agreements.sign', $agreement), [
            'agree_terms' => '1',
            'signatory_name' => 'Andi Wijaya',
            'signatory_title' => 'CMO',
        ])->assertRedirect();

        $this->assertEquals('active', $agreement->fresh()->status);
        $this->assertEquals(1, $package->fresh()->slots_filled);

        // 8. Realization update & proof upload
        $realization = SponsorshipRealization::where('agreement_id', $agreement->id)->firstOrFail();
        $this->actingAs($organizer)->patch(route('organizer.realizations.update', $realization), [
            'progress_percentage' => 100,
            'status' => 'completed',
            'proof' => UploadedFile::fake()->create('bukti-logo.pdf', 200, 'application/pdf'),
        ])->assertRedirect();

        $this->assertEquals(100, $realization->fresh()->progress_percentage);
        $this->actingAs($sponsor)->get(route('sponsor.realizations.index'))->assertOk()->assertSee('bukti-logo.pdf');

        // 9. Admin reports & notifications
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertOk()->assertSee('Indo Tech Fest 2026');
        $this->actingAs($sponsor)->post(route('notifications.read-all'))->assertRedirect();
    }
}
