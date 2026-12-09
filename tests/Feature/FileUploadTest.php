<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\SponsorshipPackage;
use App\Models\SponsorshipSubmission;
use App\Models\User;
use App\Services\UploadService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileUploadTest extends TestCase
{
    use RefreshDatabase;

    private function seedEventAndUsers(): array
    {
        $category = EventCategory::create(['name' => 'Konferensi', 'slug' => 'konferensi']);
        $organizer = User::factory()->create(['role' => User::ROLE_ORGANIZER]);
        $sponsor = User::factory()->create(['role' => User::ROLE_SPONSOR]);
        $otherSponsor = User::factory()->create(['role' => User::ROLE_SPONSOR]);

        $event = Event::create([
            'organizer_id' => $organizer->id,
            'category_id' => $category->id,
            'title' => 'Upload Test Event',
            'slug' => 'upload-test-event',
            'short_description' => 'Short',
            'description' => 'Desc',
            'start_date' => now()->addDays(20),
            'location' => 'Jakarta',
            'city' => 'Jakarta',
            'expected_audience' => 500,
            'status' => 'published',
            'sponsorship_open' => true,
        ]);

        $package = SponsorshipPackage::create([
            'event_id' => $event->id,
            'name' => 'Gold',
            'amount' => 50000000,
            'quota' => 10,
            'benefits' => ['Logo'],
        ]);

        return [$organizer, $sponsor, $otherSponsor, $event, $package];
    }

    private function createFakeFileWithContent(string $filename, string $content): UploadedFile
    {
        $tmpPath = tempnam(sys_get_temp_dir(), 'ep_test_');
        file_put_contents($tmpPath, $content);

        return new UploadedFile($tmpPath, $filename, null, UPLOAD_ERR_OK, true);
    }

    public function test_allowed_document_image_and_archive_formats_upload_and_download_securely(): void
    {
        Storage::fake('local');
        [$organizer, $sponsor, $otherSponsor, $event, $package] = $this->seedEventAndUsers();

        // Real minimal magic bytes for PDF, ZIP (also valid container for docx/xlsx/pptx), PNG, JPEG
        $pdfBytes = "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF";
        $zipTmp = tempnam(sys_get_temp_dir(), 'ep_zip_');
        $zip = new \ZipArchive;
        $zip->open($zipTmp, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        $zip->addFromString('content.txt', 'EVENTPARTNER test document');
        $zip->close();
        $zipBytes = (string) file_get_contents($zipTmp);
        @unlink($zipTmp);
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $jpgBytes = "\xFF\xD8\xFF\xE0\x00\x10JFIF\x00\x01\x01\x00\x00\x01\x00\x01\x00\x00\xFF\xD9";

        $cases = [
            ['proposal.pdf', $pdfBytes, 'lampiran.docx', $zipBytes],
            ['proposal.docx', $zipBytes, 'budget.xlsx', $zipBytes],
            ['deck.pptx', $zipBytes, 'banner.jpg', $jpgBytes],
            ['proposal2.pdf', $pdfBytes, 'logo.png', $pngBytes],
            ['proposal3.pdf', $pdfBytes, 'bundle.zip', $zipBytes],
        ];

        foreach ($cases as $idx => [$propName, $propContent, $suppName, $suppContent]) {
            $sponsorUser = User::factory()->create(['role' => User::ROLE_SPONSOR]);

            $res = $this->actingAs($sponsorUser)->post(route('sponsor.submissions.store', $event->slug), [
                'package_id' => $package->id,
                'company_name' => 'PT Test '.$idx,
                'pic_name' => 'PIC '.$idx,
                'pic_email' => "pic{$idx}@test.id",
                'pic_phone' => '08123456789',
                'cooperation_goals' => 'Test upload '.$propName.' & '.$suppName,
                'proposal_file' => $this->createFakeFileWithContent($propName, $propContent),
                'supporting_file' => $this->createFakeFileWithContent($suppName, $suppContent),
            ]);

            $submission = SponsorshipSubmission::where('sponsor_id', $sponsorUser->id)->firstOrFail();
            $res->assertRedirect(route('sponsor.submissions.show', $submission));
            $res->assertSessionHas('success');

            $docs = $submission->documents;
            $this->assertCount(2, $docs);
            foreach ($docs as $doc) {
                $this->assertTrue(Storage::disk('local')->exists($doc->file_path));
                $this->actingAs($sponsorUser)->get(route('files.submission', $doc))->assertOk();
                $this->actingAs($organizer)->get(route('files.submission', $doc))->assertOk();
                $this->actingAs($otherSponsor)->get(route('files.submission', $doc))->assertForbidden();
            }
        }
    }

    public function test_oversized_dangerous_mismatched_and_corrupted_files_are_rejected_without_fake_submission(): void
    {
        Storage::fake('local');
        [$organizer, $sponsor, $otherSponsor, $event, $package] = $this->seedEventAndUsers();

        // 1. Oversized file (> effectiveMaxKb)
        $oversizedKb = UploadService::effectiveMaxKb() + 100;
        $this->actingAs($sponsor)->post(route('sponsor.submissions.store', $event->slug), [
            'package_id' => $package->id,
            'company_name' => 'PT Test',
            'pic_name' => 'PIC',
            'pic_email' => 'pic@test.id',
            'pic_phone' => '08123456789',
            'cooperation_goals' => 'Test',
            'proposal_file' => UploadedFile::fake()->create('huge.pdf', $oversizedKb, 'application/pdf'),
        ])->assertSessionHasErrors('proposal_file')->assertSessionMissing('success');

        // 2. Executable / PHP / JS / HTML rejected
        foreach (['shell.php', 'virus.exe', 'run.bat', 'script.sh', 'app.js', 'page.html'] as $badName) {
            $this->actingAs($sponsor)->post(route('sponsor.submissions.store', $event->slug), [
                'package_id' => $package->id,
                'company_name' => 'PT Test',
                'pic_name' => 'PIC',
                'pic_email' => 'pic@test.id',
                'pic_phone' => '08123456789',
                'cooperation_goals' => 'Test',
                'proposal_file' => $this->createFakeFileWithContent($badName, '<?php echo "evil"; ?>'),
            ])->assertSessionHasErrors('proposal_file')->assertSessionMissing('success');
        }

        // 3. Mismatched MIME (PHP code disguised as .pdf) rejected
        $this->actingAs($sponsor)->post(route('sponsor.submissions.store', $event->slug), [
            'package_id' => $package->id,
            'company_name' => 'PT Test',
            'pic_name' => 'PIC',
            'pic_email' => 'pic@test.id',
            'pic_phone' => '08123456789',
            'cooperation_goals' => 'Test',
            'proposal_file' => $this->createFakeFileWithContent('fake.pdf', '<?php system($_GET["c"]); ?>'),
        ])->assertSessionHasErrors('proposal_file')->assertSessionMissing('success');

        // 4. Empty/corrupted 0-byte file rejected
        $this->actingAs($sponsor)->post(route('sponsor.submissions.store', $event->slug), [
            'package_id' => $package->id,
            'company_name' => 'PT Test',
            'pic_name' => 'PIC',
            'pic_email' => 'pic@test.id',
            'pic_phone' => '08123456789',
            'cooperation_goals' => 'Test',
            'proposal_file' => $this->createFakeFileWithContent('empty.pdf', ''),
        ])->assertSessionHasErrors('proposal_file')->assertSessionMissing('success');

        $this->assertDatabaseCount('sponsorship_submissions', 0);
        $this->assertCount(0, Storage::disk('local')->allFiles('submissions'));
    }
}
