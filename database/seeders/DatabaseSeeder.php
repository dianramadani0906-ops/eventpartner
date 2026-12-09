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
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. System Settings
        $settings = [
            ['key' => 'platform_name', 'value' => 'EVENTPARTNER', 'group' => 'general'],
            ['key' => 'contact_email', 'value' => 'halo@eventpartner.id', 'group' => 'contact'],
            ['key' => 'contact_phone', 'value' => '+62 811 2345 6789', 'group' => 'contact'],
            ['key' => 'contact_address', 'value' => 'Jl. Teknologi No. 123, Jakarta Selatan, 12345, Indonesia', 'group' => 'contact'],
            ['key' => 'require_event_approval', 'value' => '0', 'group' => 'workflow'],
        ];
        foreach ($settings as $setting) {
            SystemSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        // 2. Admin User (uses env ADMIN_SEED_PASSWORD if set)
        $adminPassword = env('ADMIN_SEED_PASSWORD', 'AdminEventPartner#2026');
        User::updateOrCreate(
            ['email' => 'admin@eventpartner.id'],
            [
                'name' => 'Administrator EVENTPARTNER',
                'role' => User::ROLE_ADMIN,
                'phone' => '+62 811 2345 6789',
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => Hash::make($adminPassword),
            ]
        );

        // 3. Categories (matching desain/02-eventpartner-jelajahi-event.html)
        $categories = [
            ['name' => 'Konferensi', 'slug' => 'konferensi', 'icon' => 'solar:microphone-3-bold-duotone', 'color' => 'primary'],
            ['name' => 'Seminar', 'slug' => 'seminar', 'icon' => 'solar:presentation-graph-bold-duotone', 'color' => 'tertiary'],
            ['name' => 'Festival', 'slug' => 'festival', 'icon' => 'solar:confetti-bold-duotone', 'color' => 'secondary'],
            ['name' => 'Kompetisi', 'slug' => 'kompetisi', 'icon' => 'solar:cup-star-bold-duotone', 'color' => 'warning'],
            ['name' => 'Workshop', 'slug' => 'workshop', 'icon' => 'solar:laptop-minimalistic-bold-duotone', 'color' => 'success'],
            ['name' => 'Pameran', 'slug' => 'pameran', 'icon' => 'solar:shop-2-bold-duotone', 'color' => 'primary'],
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[$cat['slug']] = EventCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 4. Demo Organizers & Sponsors
        $demoPassword = env('DEMO_USER_PASSWORD', 'Password123!');

        $organizer1 = User::updateOrCreate(
            ['email' => 'organizer@techasia.id'],
            [
                'name' => 'Andi Pratama',
                'role' => User::ROLE_ORGANIZER,
                'phone' => '+62 812 8899 1122',
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => Hash::make($demoPassword),
            ]
        );

        OrganizerProfile::updateOrCreate(
            ['user_id' => $organizer1->id],
            [
                'organization_name' => 'TechAsia Organizer',
                'organization_type' => 'Event Organizer',
                'pic_name' => 'Andi Pratama',
                'pic_title' => 'Partnership Manager',
                'phone' => '+62 812 8899 1122',
                'website' => 'https://techasia.id',
                'city' => 'Jakarta',
                'address' => 'Menara Sudirman Lt. 12, Jakarta Pusat',
                'description' => 'Penyelenggara konferensi dan eksebisi teknologi terkemuka di Asia Tenggara sejak 2018.',
                'is_verified' => true,
            ]
        );

        $organizer2 = User::updateOrCreate(
            ['email' => 'organizer@marketeers.id'],
            [
                'name' => 'Siti Rahmawati',
                'role' => User::ROLE_ORGANIZER,
                'phone' => '+62 813 7766 5544',
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => Hash::make($demoPassword),
            ]
        );

        OrganizerProfile::updateOrCreate(
            ['user_id' => $organizer2->id],
            [
                'organization_name' => 'Marketeers ID',
                'organization_type' => 'Media & Event',
                'pic_name' => 'Siti Rahmawati',
                'pic_title' => 'Event Director',
                'phone' => '+62 813 7766 5544',
                'website' => 'https://marketeers.id',
                'city' => 'Surabaya',
                'address' => 'Jl. Basuki Rahmat No. 88, Surabaya',
                'description' => 'Komunitas dan penyelenggara forum pemasaran digital terbesar di Indonesia.',
                'is_verified' => true,
            ]
        );

        $sponsor1 = User::updateOrCreate(
            ['email' => 'sponsor@gotech.id'],
            [
                'name' => 'Anita Wijaya',
                'role' => User::ROLE_SPONSOR,
                'phone' => '+62 811 9988 7766',
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => Hash::make($demoPassword),
            ]
        );

        SponsorProfile::updateOrCreate(
            ['user_id' => $sponsor1->id],
            [
                'company_name' => 'PT GoTech Solutions',
                'industry' => 'Teknologi & Software Development',
                'pic_name' => 'Anita Wijaya',
                'pic_title' => 'Marketing Director',
                'phone' => '+62 811 9988 7766',
                'website' => 'https://gotech.id',
                'city' => 'Jakarta',
                'address' => 'SCBD Lot 14, Jakarta Selatan',
                'description' => 'Perusahaan teknologi penyedia solusi cloud enterprise dan pengembangan perangkat lunak.',
                'annual_budget_min' => 100000000,
                'annual_budget_max' => 750000000,
                'is_verified' => true,
            ]
        );

        // 5. Seed Events & Packages
        $eventsData = [
            [
                'organizer_id' => $organizer1->id,
                'category_id' => $categoryModels['konferensi']->id,
                'title' => 'TechCon Indonesia 2024',
                'slug' => 'techcon-indonesia-2024',
                'short_description' => 'Konferensi teknologi terbesar di Indonesia mengumpulkan 5000+ developer, founders, dan tech enthusiast.',
                'description' => "TechCon Indonesia 2024 adalah konferensi teknologi tahunan terbesar di Asia Tenggara yang mengumpulkan ribuan pengembang, pendiri startup, investor, dan penggemar teknologi. Mengusung tema \"Masa Depan AI dan Keberlanjutan\", acara ini akan mengeksplorasi bagaimana teknologi mutakhir dapat memecahkan tantangan dunia nyata.\n\nSelama tiga hari, peserta akan disuguhkan dengan keynote session dari pemimpin industri global, workshop teknikal mendalam, pameran inovasi produk, dan kesempatan networking eksklusif.",
                'start_date' => now()->addDays(35)->toDateString(),
                'end_date' => now()->addDays(37)->toDateString(),
                'time_range' => '09:00 - 18:00 WIB',
                'location' => 'JCC, Jakarta Pusat',
                'city' => 'Jakarta',
                'expected_audience' => 5000,
                'audience_stats' => [
                    ['value' => '5000+', 'label' => 'Peserta Hadir', 'color' => 'primary'],
                    ['value' => '50+', 'label' => 'Pembicara Ahli', 'color' => 'secondary'],
                    ['value' => '150+', 'label' => 'Startup Eksebisi', 'color' => 'tertiary'],
                    ['value' => '80%', 'label' => 'Profesional IT', 'color' => 'success'],
                ],
                'objectives' => [
                    ['title' => 'Networking Industri', 'description' => 'Membangun ekosistem teknologi yang kuat dengan menghubungkan para pelaku industri.'],
                    ['title' => 'Transfer Pengetahuan', 'description' => 'Membagikan insight terbaru seputar AI, Web3, dan keamanan siber.'],
                ],
                'schedule' => [
                    ['day' => 'Hari 1', 'title' => 'Pembukaan & Keynote AI', 'description' => 'Sesi pembukaan dan paparan tren AI global.'],
                    ['day' => 'Hari 2', 'title' => 'Developer Workshop & Startup Pitch', 'description' => 'Lebih dari 20 kelas teknikal paralel dan sesi pitching startup inovatif.'],
                    ['day' => 'Hari 3', 'title' => 'Career Fair & Awarding Night', 'description' => 'Pameran bursa kerja teknologi dan malam penganugerahan TechCon Awards.'],
                ],
                'poster' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1200&q=80',
                'status' => 'published',
                'sponsorship_open' => true,
                'is_featured' => true,
                'packages' => [
                    [
                        'name' => 'Platinum',
                        'badge_label' => 'Eksklusif Utama',
                        'tier_color' => 'primary',
                        'description' => 'Visibilitas maksimal dan eksklusivitas branding sepanjang acara.',
                        'amount' => 150000000,
                        'quota' => 2,
                        'slots_filled' => 1,
                        'sort_order' => 1,
                        'benefits' => [
                            'Penyebutan nama brand sebagai "Title Sponsor"',
                            'Booth ukuran 6x6 meter di area utama pameran',
                            'Slot 30 menit presentasi pada main stage',
                            'Logo pada seluruh materi promosi digital & cetak',
                            'Adlibs oleh MC sebanyak 5 kali per hari',
                        ],
                    ],
                    [
                        'name' => 'Gold',
                        'badge_label' => 'Populer',
                        'tier_color' => 'warning',
                        'description' => 'Eksposur premium di area pameran dan materi publikasi.',
                        'amount' => 75000000,
                        'quota' => 4,
                        'slots_filled' => 1,
                        'sort_order' => 2,
                        'benefits' => [
                            'Booth ukuran 4x4 meter di area strategis',
                            'Logo pada backdrop panggung & media sosial',
                            'Slot 15 menit product demo di stage kedua',
                            'Akses 10 tiket VIP untuk tim perusahaan',
                        ],
                    ],
                    [
                        'name' => 'Silver',
                        'badge_label' => 'Standar',
                        'tier_color' => 'tertiary',
                        'description' => 'Paket kolaborasi efisien untuk menjangkau audiens tech.',
                        'amount' => 35000000,
                        'quota' => 6,
                        'slots_filled' => 2,
                        'sort_order' => 3,
                        'benefits' => [
                            'Booth ukuran 2x2 meter di area eksebisi',
                            'Logo pada website resmi & materi digital',
                            'Akses 5 tiket VIP peserta',
                        ],
                    ],
                ],
            ],
            [
                'organizer_id' => $organizer2->id,
                'category_id' => $categoryModels['seminar']->id,
                'title' => 'Digital Marketing Summit',
                'slug' => 'digital-marketing-summit',
                'short_description' => 'Wadah bertemunya para digital marketer, agency, dan brand untuk membahas tren pemasaran 2025.',
                'description' => 'Digital Marketing Summit mempertemukan lebih dari 2.000 praktisi pemasaran digital, brand manager, dan agensi kreatif untuk membahas strategi pertumbuhan bisnis, AI dalam marketing, dan omnichannel engagement.',
                'start_date' => now()->addDays(45)->toDateString(),
                'end_date' => now()->addDays(45)->toDateString(),
                'time_range' => '08:30 - 17:00 WIB',
                'location' => 'Grand City Convention, Surabaya',
                'city' => 'Surabaya',
                'expected_audience' => 2000,
                'audience_stats' => [
                    ['value' => '2000+', 'label' => 'Marketer', 'color' => 'primary'],
                    ['value' => '25+', 'label' => 'Pembicara', 'color' => 'secondary'],
                    ['value' => '80+', 'label' => 'Brand Partner', 'color' => 'tertiary'],
                    ['value' => '75%', 'label' => 'Decision Maker', 'color' => 'success'],
                ],
                'objectives' => [
                    ['title' => 'Brand Awareness', 'description' => 'Meningkatkan eksposur brand di kalangan decision maker pemasaran.'],
                    ['title' => 'Lead Generation', 'description' => 'Membuka peluang B2B partnership langsung di area summit.'],
                ],
                'schedule' => [
                    ['day' => 'Sesi Pagi', 'title' => 'Future of Digital Growth', 'description' => 'Keynote panel bersama CMO perusahaan nasional.'],
                    ['day' => 'Sesi Siang', 'title' => 'Performance & Creative Lab', 'description' => 'Diskusi mendalam mengenai AI content & conversion optimization.'],
                ],
                'poster' => 'https://images.unsplash.com/photo-1551818255-e6e10975bc17?auto=format&fit=crop&w=1200&q=80',
                'status' => 'published',
                'sponsorship_open' => true,
                'is_featured' => true,
                'packages' => [
                    [
                        'name' => 'Main Partner',
                        'badge_label' => 'Utama',
                        'tier_color' => 'primary',
                        'description' => 'Dominasi branding dan sesi panel eksklusif.',
                        'amount' => 90000000,
                        'quota' => 2,
                        'slots_filled' => 0,
                        'sort_order' => 1,
                        'benefits' => [
                            'Co-branding pada seluruh materi acara',
                            'Booth 4x4m di lobby utama',
                            '1 slot panelis di main stage',
                        ],
                    ],
                    [
                        'name' => 'Supporting Partner',
                        'badge_label' => 'Hemat',
                        'tier_color' => 'secondary',
                        'description' => 'Eksposur logo dan booth pameran.',
                        'amount' => 40000000,
                        'quota' => 5,
                        'slots_filled' => 1,
                        'sort_order' => 2,
                        'benefits' => [
                            'Booth 2x3m di area networking',
                            'Logo pada LED panggung & media sosial',
                        ],
                    ],
                ],
            ],
            [
                'organizer_id' => $organizer1->id,
                'category_id' => $categoryModels['festival']->id,
                'title' => 'Startup Fest Asia',
                'slug' => 'startup-fest-asia',
                'short_description' => 'Festival startup tahunan yang menghubungkan 500+ startup dengan VCs dan angel investors dari seluruh Asia.',
                'description' => 'Startup Fest Asia adalah perayaan ekosistem inovasi di Bali yang mempertemukan ratusan founder, venture capital, inkubator, dan korporasi untuk berkolaborasi dan berinvestasi.',
                'start_date' => now()->addDays(60)->toDateString(),
                'end_date' => now()->addDays(62)->toDateString(),
                'time_range' => '10:00 - 20:00 WITA',
                'location' => 'BICC, Nusa Dua, Bali',
                'city' => 'Bali',
                'expected_audience' => 3500,
                'audience_stats' => [
                    ['value' => '3500+', 'label' => 'Peserta', 'color' => 'primary'],
                    ['value' => '100+', 'label' => 'Investor & VC', 'color' => 'secondary'],
                    ['value' => '500+', 'label' => 'Startup', 'color' => 'tertiary'],
                    ['value' => '15+', 'label' => 'Negara', 'color' => 'success'],
                ],
                'objectives' => [
                    ['title' => 'Ecosystem Connect', 'description' => 'Menghubungkan korporasi sponsor dengan startup potensial.'],
                    ['title' => 'Global Exposure', 'description' => 'Liputan media teknologi tingkat Asia Tenggara.'],
                ],
                'schedule' => [
                    ['day' => 'Hari 1', 'title' => 'Opening & Investor Speed Dating', 'description' => 'Sesi matchmaking startup dan investor.'],
                    ['day' => 'Hari 2', 'title' => 'Pitch Battle Finals', 'description' => 'Kompetisi pitching memperebutkan pendanaan awal.'],
                ],
                'poster' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1200&q=80',
                'status' => 'published',
                'sponsorship_open' => true,
                'is_featured' => true,
                'packages' => [
                    [
                        'name' => 'Platinum Partner',
                        'badge_label' => 'Hampir Penuh',
                        'tier_color' => 'primary',
                        'description' => 'Title sponsor untuk panggung utama & investor lounge.',
                        'amount' => 200000000,
                        'quota' => 2,
                        'slots_filled' => 1,
                        'sort_order' => 1,
                        'benefits' => [
                            'Branding eksklusif di Investor Lounge',
                            'Booth 6x6m di area utama',
                            'Keynote speech 20 menit',
                        ],
                    ],
                ],
            ],
            [
                'organizer_id' => $organizer2->id,
                'category_id' => $categoryModels['kompetisi']->id,
                'title' => 'National Hackathon 2025',
                'slug' => 'national-hackathon-2025',
                'short_description' => 'Ajang kompetisi pemrograman 48 jam bagi talenta digital terbaik Indonesia.',
                'description' => 'Kompetisi inovasi teknologi 48 jam nonstop yang diikuti oleh 300 tim developer dan desainer produk dari berbagai universitas dan komunitas teknologi.',
                'start_date' => now()->addDays(75)->toDateString(),
                'end_date' => now()->addDays(77)->toDateString(),
                'time_range' => '08:00 - 21:00 WIB',
                'location' => 'Sabuga ITB, Bandung',
                'city' => 'Bandung',
                'expected_audience' => 1500,
                'poster' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1200&q=80',
                'status' => 'published',
                'sponsorship_open' => true,
                'is_featured' => false,
                'packages' => [
                    [
                        'name' => 'Challenge Sponsor',
                        'badge_label' => 'Khusus Industri',
                        'tier_color' => 'secondary',
                        'description' => 'Sponsor kategori tantangan khusus sesuai kebutuhan produk Anda.',
                        'amount' => 55000000,
                        'quota' => 3,
                        'slots_filled' => 0,
                        'sort_order' => 1,
                        'benefits' => [
                            'Menentukan topik/challenge kategori khusus',
                            'Akses database CV talenta terbaik',
                            'Booth rekrutmen selama 3 hari',
                        ],
                    ],
                ],
            ],
            [
                'organizer_id' => $organizer1->id,
                'category_id' => $categoryModels['workshop']->id,
                'title' => 'UI/UX & Product Design Bootcamp',
                'slug' => 'ui-ux-product-design-bootcamp',
                'short_description' => 'Workshop intensif desain produk digital bersama praktisi senior startup unicorn.',
                'description' => 'Pelatihan intensif 2 hari mengenai design system, user research, dan prototyping interaktif untuk desainer produk dan product manager.',
                'start_date' => now()->addDays(25)->toDateString(),
                'end_date' => now()->addDays(26)->toDateString(),
                'time_range' => '09:00 - 16:30 WIB',
                'location' => 'Jogja Expo Center, Yogyakarta',
                'city' => 'Yogyakarta',
                'expected_audience' => 600,
                'poster' => 'https://images.unsplash.com/photo-1531403009284-440f080d1e12?auto=format&fit=crop&w=1200&q=80',
                'status' => 'published',
                'sponsorship_open' => true,
                'is_featured' => false,
                'packages' => [
                    [
                        'name' => 'Tools & Community Partner',
                        'badge_label' => 'Rekomendasi',
                        'tier_color' => 'tertiary',
                        'description' => 'Cocok untuk brand SaaS, perangkat keras, dan platform edukasi.',
                        'amount' => 25000000,
                        'quota' => 4,
                        'slots_filled' => 1,
                        'sort_order' => 1,
                        'benefits' => [
                            'Demo produk 15 menit di sesi workshop',
                            'Penempatan merchandise kit untuk seluruh peserta',
                        ],
                    ],
                ],
            ],
        ];

        $firstEvent = null;
        $firstPackage = null;
        foreach ($eventsData as $idx => $eData) {
            $packages = $eData['packages'];
            unset($eData['packages']);

            $event = Event::updateOrCreate(['slug' => $eData['slug']], $eData);
            foreach ($packages as $pData) {
                $pkg = SponsorshipPackage::updateOrCreate(
                    ['event_id' => $event->id, 'name' => $pData['name']],
                    $pData
                );
                if ($idx === 0 && ! $firstPackage) {
                    $firstPackage = $pkg;
                }
            }
            if ($idx === 0) {
                $firstEvent = $event;
            }
        }

        // 6. Sample Submission -> Negotiation -> Agreement -> Realization for demo flow
        if ($firstEvent && $firstPackage) {
            $submission = SponsorshipSubmission::updateOrCreate(
                ['reference_code' => 'SUB-TC24-001'],
                [
                    'event_id' => $firstEvent->id,
                    'package_id' => $firstPackage->id,
                    'sponsor_id' => $sponsor1->id,
                    'company_name' => 'PT GoTech Solutions',
                    'industry' => 'Teknologi & Software Development',
                    'pic_name' => 'Anita Wijaya',
                    'pic_title' => 'Marketing Director',
                    'pic_email' => 'sponsor@gotech.id',
                    'pic_phone' => '+62 811 9988 7766',
                    'proposed_amount' => 150000000,
                    'cooperation_goals' => 'Meningkatkan brand awareness GoTech Cloud di komunitas developer Indonesia dan membuka rekrutmen talenta IT.',
                    'special_requests' => 'Eksklusivitas kategori Software Development pada tier Platinum.',
                    'status' => 'negotiating',
                    'reviewed_by' => $organizer1->id,
                    'reviewed_at' => now()->subDays(2),
                ]
            );

            $negotiation = Negotiation::updateOrCreate(
                ['submission_id' => $submission->id],
                [
                    'status' => 'deal_reached',
                    'current_offer_amount' => 150000000,
                    'agreed_terms_summary' => 'Paket Platinum dengan eksklusivitas kategori Software Development dan 1 slot speaking session tambahan.',
                    'last_message_at' => now()->subHours(2),
                ]
            );

            if ($negotiation->messages()->count() === 0) {
                NegotiationMessage::create([
                    'negotiation_id' => $negotiation->id,
                    'sender_id' => $sponsor1->id,
                    'message_type' => 'text',
                    'body' => 'Halo Tim TechAsia, kami dari PT GoTech Solutions sangat tertarik dengan paket Platinum Sponsor untuk TechCon 2024.',
                    'is_read' => true,
                    'created_at' => now()->subDays(2),
                ]);
                NegotiationMessage::create([
                    'negotiation_id' => $negotiation->id,
                    'sender_id' => $organizer1->id,
                    'message_type' => 'text',
                    'body' => 'Halo Ibu Anita, terima kasih atas ketertarikannya! Kami telah mereview proposal dari GoTech. Untuk paket Platinum, kami menawarkan booth 6x6m di area utama.',
                    'is_read' => true,
                    'created_at' => now()->subDays(1),
                ]);
                NegotiationMessage::create([
                    'negotiation_id' => $negotiation->id,
                    'sender_id' => $sponsor1->id,
                    'message_type' => 'text',
                    'body' => 'Apakah kami bisa mendapatkan eksklusivitas untuk kategori Software Development?',
                    'is_read' => true,
                    'created_at' => now()->subHours(5),
                ]);
                NegotiationMessage::create([
                    'negotiation_id' => $negotiation->id,
                    'sender_id' => $organizer1->id,
                    'message_type' => 'offer',
                    'body' => 'Tentu, kami mengunci kategori Software Development untuk GoTech pada nilai Rp 150.000.000 dengan tambahan 1 slot speaking session.',
                    'offer_amount' => 150000000,
                    'is_read' => true,
                    'created_at' => now()->subHours(3),
                ]);
                NegotiationMessage::create([
                    'negotiation_id' => $negotiation->id,
                    'sender_id' => null,
                    'message_type' => 'system',
                    'body' => 'Kesepakatan awal telah dicapai. Draft MoU telah disiapkan untuk ditinjau dan ditandatangani.',
                    'is_read' => true,
                    'created_at' => now()->subHours(2),
                ]);
            }

            $agreement = Agreement::updateOrCreate(
                ['agreement_number' => 'MOU-TC24-GTC-001'],
                [
                    'submission_id' => $submission->id,
                    'event_id' => $firstEvent->id,
                    'package_id' => $firstPackage->id,
                    'organizer_id' => $organizer1->id,
                    'sponsor_id' => $sponsor1->id,
                    'agreed_amount' => 150000000,
                    'agreement_date' => now()->toDateString(),
                    'deliverables' => [
                        'Mencantumkan logo PIHAK KEDUA pada seluruh materi promosi (Digital & Cetak) dengan ukuran Platinum.',
                        'Menyediakan booth ukuran 6x6 meter di area utama pameran.',
                        'Memberikan slot 30 menit presentasi pada main stage di hari kedua.',
                        'Menyebutkan nama PIHAK KEDUA (Adlibs) oleh MC sebanyak 5 kali per hari.',
                    ],
                    'payment_terms' => "Tahap 1 (Down Payment 50%): Rp 75.000.000 selambatnya 3 hari kerja setelah MoU ditandatangani.\nTahap 2 (Pelunasan 50%): Rp 75.000.000 selambatnya 14 hari sebelum acara.",
                    'cancellation_terms' => 'Apabila terjadi pembatalan oleh sepihak, maka pihak yang membatalkan dikenakan penalti sesuai ketentuan yang berlaku.',
                    'status' => 'sent_to_sponsor',
                    'organizer_signatory_name' => 'Andi Pratama',
                    'organizer_signatory_title' => 'Partnership Manager',
                    'organizer_signed_at' => now()->subHours(1),
                ]
            );

            if ($agreement->realizations()->count() === 0) {
                SponsorshipRealization::create([
                    'agreement_id' => $agreement->id,
                    'title' => 'Penempatan Logo pada Media Digital & Website',
                    'description' => 'Pemasangan logo GoTech Solutions sebagai Title Sponsor di website resmi dan media sosial.',
                    'progress_percentage' => 100,
                    'status' => 'completed',
                    'due_date' => now()->addDays(10)->toDateString(),
                    'completed_at' => now(),
                    'updated_by' => $organizer1->id,
                ]);
                SponsorshipRealization::create([
                    'agreement_id' => $agreement->id,
                    'title' => 'Persiapan Booth 6x6m Area Utama',
                    'description' => 'Koordinasi desain booth dan kelistrikan di JCC Jakarta Pusat.',
                    'progress_percentage' => 45,
                    'status' => 'in_progress',
                    'due_date' => now()->addDays(30)->toDateString(),
                    'updated_by' => $organizer1->id,
                ]);
            }
        }

        if (app()->environment(['local', 'testing'])) {
            $this->call(DemoAccountSeeder::class);
        }
    }
}
