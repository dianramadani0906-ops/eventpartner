<?php

namespace Database\Seeders;

use App\Models\Agreement;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Negotiation;
use App\Models\NegotiationMessage;
use App\Models\OrganizerProfile;
use App\Models\SponsorProfile;
use App\Models\SponsorshipPackage;
use App\Models\SponsorshipRealization;
use App\Models\SponsorshipSubmission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoAccountSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        // 1. Official Demo Admin
        User::firstOrCreate(
            ['email' => 'admin@eventpartner.test'],
            [
                'name' => 'Demo Admin EVENTPARTNER',
                'role' => User::ROLE_ADMIN,
                'phone' => '+62 811 1000 0001',
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('EvtPartner!Admin2026'),
            ]
        );

        // 2. Official Demo Organizer
        $demoOrganizer = User::firstOrCreate(
            ['email' => 'organizer@eventpartner.test'],
            [
                'name' => 'Demo Organizer',
                'role' => User::ROLE_ORGANIZER,
                'phone' => '+62 812 2000 0002',
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('EvtPartner!Org2026'),
            ]
        );

        OrganizerProfile::firstOrCreate(
            ['user_id' => $demoOrganizer->id],
            [
                'organization_name' => 'EventPartner Demo Organizer',
                'organization_type' => 'Event Organizer',
                'pic_name' => 'Demo Organizer',
                'pic_title' => 'Event Director',
                'phone' => '+62 812 2000 0002',
                'website' => 'https://eventpartner.test',
                'city' => 'Jakarta',
                'address' => 'Jl. Jend. Sudirman Kav. 52, Jakarta Selatan',
                'description' => 'Akun demo penyelenggara event untuk menguji alur manajemen event, paket sponsorship, negosiasi, MoU, dan realisasi.',
                'is_verified' => true,
            ]
        );

        // 3. Official Demo Sponsor
        $demoSponsor = User::firstOrCreate(
            ['email' => 'sponsor@eventpartner.test'],
            [
                'name' => 'Demo Sponsor',
                'role' => User::ROLE_SPONSOR,
                'phone' => '+62 813 3000 0003',
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('EvtPartner!Sponsor2026'),
            ]
        );

        SponsorProfile::firstOrCreate(
            ['user_id' => $demoSponsor->id],
            [
                'company_name' => 'PT Demo Mitra Nusantara',
                'industry' => 'Teknologi & Inovasi Digital',
                'pic_name' => 'Demo Sponsor',
                'pic_title' => 'Brand Partnership Lead',
                'phone' => '+62 813 3000 0003',
                'website' => 'https://mitranusantara.test',
                'city' => 'Jakarta',
                'address' => 'Menara Karya Lt. 10, Jakarta Selatan',
                'description' => 'Akun demo perusahaan sponsor untuk menguji eksplorasi event, pengajuan proposal, negosiasi, dan MoU.',
                'annual_budget_min' => 50000000,
                'annual_budget_max' => 500000000,
                'is_verified' => true,
            ]
        );

        // 4. Demo Event, Package, Submission, Negotiation, Agreement & Realization
        $category = EventCategory::firstOrCreate(
            ['slug' => 'konferensi'],
            ['name' => 'Konferensi', 'icon' => 'solar:microphone-3-bold-duotone', 'color' => 'primary', 'is_active' => true]
        );

        $demoEvent = Event::firstOrCreate(
            ['slug' => 'nusantara-innovation-summit-2026'],
            [
                'organizer_id' => $demoOrganizer->id,
                'category_id' => $category->id,
                'title' => 'Nusantara Innovation Summit 2026',
                'short_description' => 'Forum kolaborasi teknologi dan bisnis yang mempertemukan 3000+ pemimpin industri.',
                'description' => 'Nusantara Innovation Summit 2026 menghadirkan sesi keynote, pameran produk digital, dan ruang networking B2B bagi sponsor dan pelaku industri.',
                'start_date' => now()->addDays(40)->toDateString(),
                'end_date' => now()->addDays(41)->toDateString(),
                'time_range' => '09:00 - 17:30 WIB',
                'location' => 'Balai Kartini, Jakarta Selatan',
                'city' => 'Jakarta',
                'expected_audience' => 3000,
                'poster' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1200&q=80',
                'status' => 'published',
                'sponsorship_open' => true,
                'is_featured' => true,
            ]
        );

        $demoPackage = SponsorshipPackage::firstOrCreate(
            ['event_id' => $demoEvent->id, 'name' => 'Gold Partner'],
            [
                'badge_label' => 'Populer',
                'tier_color' => 'warning',
                'description' => 'Paket sponsorship strategis dengan booth utama dan eksposur panggung.',
                'amount' => 85000000,
                'quota' => 3,
                'slots_filled' => 1,
                'sort_order' => 1,
                'benefits' => [
                    'Booth pameran ukuran 4x4m di area lobby utama',
                    'Logo pada seluruh materi promosi digital dan cetak',
                    'Slot presentasi 15 menit di main stage',
                ],
                'is_active' => true,
            ]
        );

        $demoSubmission = SponsorshipSubmission::firstOrCreate(
            ['reference_code' => 'SUB-DEMO-001'],
            [
                'event_id' => $demoEvent->id,
                'package_id' => $demoPackage->id,
                'sponsor_id' => $demoSponsor->id,
                'company_name' => 'PT Demo Mitra Nusantara',
                'industry' => 'Teknologi & Inovasi Digital',
                'pic_name' => 'Demo Sponsor',
                'pic_title' => 'Brand Partnership Lead',
                'pic_email' => 'sponsor@eventpartner.test',
                'pic_phone' => '+62 813 3000 0003',
                'proposed_amount' => 85000000,
                'cooperation_goals' => 'Memperkenalkan solusi digital perusahaan kepada pelaku industri nasional.',
                'status' => 'negotiating',
                'reviewed_by' => $demoOrganizer->id,
                'reviewed_at' => now()->subDay(),
            ]
        );

        $demoNegotiation = Negotiation::firstOrCreate(
            ['submission_id' => $demoSubmission->id],
            [
                'status' => 'open',
                'current_offer_amount' => 85000000,
                'last_message_at' => now()->subHour(),
            ]
        );

        if ($demoNegotiation->messages()->count() === 0) {
            NegotiationMessage::create([
                'negotiation_id' => $demoNegotiation->id,
                'sender_id' => $demoSponsor->id,
                'message_type' => 'text',
                'body' => 'Halo tim EventPartner Demo Organizer, kami tertarik berpartisipasi sebagai Gold Partner.',
                'is_read' => true,
            ]);
            NegotiationMessage::create([
                'negotiation_id' => $demoNegotiation->id,
                'sender_id' => $demoOrganizer->id,
                'message_type' => 'offer',
                'body' => 'Terima kasih! Slot Gold Partner masih tersedia pada nilai Rp 85.000.000 dengan lokasi booth di lobby utama.',
                'offer_amount' => 85000000,
                'is_read' => false,
            ]);
        }

        $demoAgreement = Agreement::firstOrCreate(
            ['agreement_number' => 'MOU-DEMO-2026-001'],
            [
                'submission_id' => $demoSubmission->id,
                'event_id' => $demoEvent->id,
                'package_id' => $demoPackage->id,
                'organizer_id' => $demoOrganizer->id,
                'sponsor_id' => $demoSponsor->id,
                'agreed_amount' => 85000000,
                'agreement_date' => now()->toDateString(),
                'deliverables' => $demoPackage->benefits,
                'payment_terms' => 'DP 50% setelah MoU ditandatangani, pelunasan 50% H-14 sebelum acara.',
                'cancellation_terms' => 'Pembatalan sepihak dikenakan penalti sesuai ketentuan MoU.',
                'status' => 'sent_to_sponsor',
                'organizer_signatory_name' => 'Demo Organizer',
                'organizer_signatory_title' => 'Event Director',
                'organizer_signed_at' => now()->subHours(2),
            ]
        );

        if ($demoAgreement->realizations()->count() === 0) {
            SponsorshipRealization::create([
                'agreement_id' => $demoAgreement->id,
                'title' => 'Pemasangan Logo di Website & Materi Promosi',
                'description' => 'Logo PT Demo Mitra Nusantara ditampilkan pada website resmi acara.',
                'progress_percentage' => 60,
                'status' => 'in_progress',
                'due_date' => now()->addDays(15)->toDateString(),
                'updated_by' => $demoOrganizer->id,
            ]);
        }
    }
}
