<?php

namespace Tests\Feature;

use App\Models\Agreement;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Negotiation;
use App\Models\SponsorshipPackage;
use App\Models\SponsorshipSubmission;
use App\Models\User;
use Database\Seeders\DemoAccountSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_official_demo_accounts_can_login_and_access_dashboards(): void
    {
        $this->seed(DemoAccountSeeder::class);

        $demos = [
            ['email' => 'admin@eventpartner.test', 'password' => 'EvtPartner!Admin2026', 'route' => 'admin.dashboard'],
            ['email' => 'organizer@eventpartner.test', 'password' => 'EvtPartner!Org2026', 'route' => 'organizer.dashboard'],
            ['email' => 'sponsor@eventpartner.test', 'password' => 'EvtPartner!Sponsor2026', 'route' => 'sponsor.dashboard'],
        ];

        foreach ($demos as $demo) {
            $this->post(route('login.store'), [
                'email' => $demo['email'],
                'password' => $demo['password'],
            ])->assertRedirect(route($demo['route']));

            $this->get(route($demo['route']))->assertOk();
            $this->post(route('logout'))->assertRedirect(route('home'));
        }
    }

    public function test_admin_crud_for_users_categories_events_and_settings(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Webinar',
            'color' => 'tertiary',
        ])->assertRedirect();
        $cat = EventCategory::where('slug', 'webinar')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.categories.update', $cat), [
            'name' => 'Webinar Nasional',
            'color' => 'primary',
        ])->assertRedirect();
        $this->assertEquals('Webinar Nasional', $cat->fresh()->name);

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'New Organizer',
            'email' => 'neworg@test.id',
            'role' => 'organizer',
            'password' => 'Password123!',
        ])->assertRedirect(route('admin.users.index'));
        $created = User::where('email', 'neworg@test.id')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.users.update', $created), [
            'name' => 'Updated Organizer',
            'email' => 'neworg@test.id',
            'role' => 'organizer',
            'is_active' => '1',
        ])->assertRedirect(route('admin.users.index'));
        $this->assertEquals('Updated Organizer', $created->fresh()->name);

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'platform_name' => 'EVENTPARTNER',
            'contact_email' => 'halo@eventpartner.id',
            'contact_phone' => '+62 811 2345 6789',
            'contact_address' => 'Jakarta',
        ])->assertRedirect();

        $this->actingAs($admin)->get(route('admin.logs.index'))->assertOk();
    }

    public function test_cross_user_idor_and_workflow_state_guards(): void
    {
        $category = EventCategory::create(['name' => 'Seminar', 'slug' => 'seminar']);
        $org = User::factory()->create(['role' => User::ROLE_ORGANIZER]);
        $sponsorA = User::factory()->create(['role' => User::ROLE_SPONSOR]);
        $sponsorB = User::factory()->create(['role' => User::ROLE_SPONSOR]);

        $event = Event::create([
            'organizer_id' => $org->id,
            'category_id' => $category->id,
            'title' => 'Security Test Event',
            'slug' => 'security-test-event',
            'short_description' => 'Short',
            'description' => 'Desc',
            'start_date' => now()->addDays(20),
            'location' => 'Jakarta',
            'city' => 'Jakarta',
            'expected_audience' => 100,
            'status' => 'published',
            'sponsorship_open' => true,
        ]);

        $package = SponsorshipPackage::create([
            'event_id' => $event->id,
            'name' => 'Silver',
            'amount' => 10000000,
            'quota' => 2,
            'benefits' => ['Logo'],
        ]);

        $submission = SponsorshipSubmission::create([
            'reference_code' => 'SUB-SEC-01',
            'event_id' => $event->id,
            'package_id' => $package->id,
            'sponsor_id' => $sponsorA->id,
            'company_name' => 'PT A',
            'pic_name' => 'Pic A',
            'pic_email' => 'a@test.id',
            'pic_phone' => '08123',
            'status' => 'rejected',
        ]);

        $negotiation = Negotiation::create([
            'submission_id' => $submission->id,
            'status' => 'open',
        ]);

        $agreement = Agreement::create([
            'agreement_number' => 'MOU-SEC-01',
            'submission_id' => $submission->id,
            'event_id' => $event->id,
            'package_id' => $package->id,
            'organizer_id' => $org->id,
            'sponsor_id' => $sponsorA->id,
            'agreed_amount' => 10000000,
            'agreement_date' => now()->toDateString(),
            'payment_terms' => 'DP 50%',
            'status' => 'sent_to_sponsor',
        ]);

        $this->actingAs($sponsorB)->get(route('negotiations.show', $submission))->assertForbidden();
        $this->actingAs($sponsorB)->post(route('negotiations.messages.store', $negotiation), ['body' => 'Hack'])->assertForbidden();
        $this->actingAs($sponsorB)->get(route('agreements.show', $agreement))->assertForbidden();
        $this->actingAs($sponsorB)->post(route('agreements.sign', $agreement), [
            'agree_terms' => '1',
            'signatory_name' => 'Hacker',
            'signatory_title' => 'CEO',
        ])->assertForbidden();

        // Role isolation
        $this->actingAs($sponsorA)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($sponsorA)->get(route('organizer.dashboard'))->assertForbidden();
        $this->actingAs($org)->get(route('admin.dashboard'))->assertForbidden();

        // Organizer cannot create new MoU on rejected submission
        $agreement->delete();
        $this->actingAs($org)->get(route('agreements.create', $submission))
            ->assertRedirect()
            ->assertSessionHas('error');
    }
}
