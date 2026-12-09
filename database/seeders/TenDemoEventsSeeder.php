<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\SponsorshipPackage;
use App\Models\User;
use Illuminate\Database\Seeder;

class TenDemoEventsSeeder extends Seeder
{
    public function run(): void
    {
        $organizer = User::where('role', User::ROLE_ORGANIZER)
            ->where('is_active', true)
            ->orderBy('id')
            ->first();

        if (! $organizer) {
            return;
        }

        // Ensure standard categories exist without altering existing rows
        $categoryMap = [
            'konferensi' => EventCategory::firstOrCreate(
                ['slug' => 'konferensi'],
                ['name' => 'Konferensi', 'icon' => 'solar:microphone-3-bold-duotone', 'color' => 'primary', 'is_active' => true]
            ),
            'festival' => EventCategory::firstOrCreate(
                ['slug' => 'festival'],
                ['name' => 'Festival', 'icon' => 'solar:confetti-bold-duotone', 'color' => 'secondary', 'is_active' => true]
            ),
            'pameran' => EventCategory::firstOrCreate(
                ['slug' => 'pameran'],
                ['name' => 'Pameran', 'icon' => 'solar:shop-2-bold-duotone', 'color' => 'primary', 'is_active' => true]
            ),
            'seminar' => EventCategory::firstOrCreate(
                ['slug' => 'seminar'],
                ['name' => 'Seminar', 'icon' => 'solar:presentation-graph-bold-duotone', 'color' => 'tertiary', 'is_active' => true]
            ),
            'kompetisi' => EventCategory::firstOrCreate(
                ['slug' => 'kompetisi'],
                ['name' => 'Kompetisi', 'icon' => 'solar:cup-star-bold-duotone', 'color' => 'warning', 'is_active' => true]
            ),
        ];

        $events = [
            [
                'title' => 'Aceh Digital Innovation Summit 2027',
                'slug' => 'aceh-digital-innovation-summit-2027',
                'category' => 'konferensi',
                'short_description' => 'Konferensi inovasi digital tingkat regional yang mempertemukan pelaku startup, akademisi, dan korporasi di Banda Aceh.',
                'description' => "Aceh Digital Innovation Summit 2027 (contoh data demonstrasi) adalah forum tahunan yang membahas transformasi digital, ekonomi kreatif, dan pengembangan talenta teknologi di wilayah barat Indonesia.\n\nAcara mencakup sesi keynote, panel diskusi industri, pameran solusi teknologi, serta matchmaking bisnis antara penyelenggara inovasi dan mitra sponsor.",
                'start_date' => '2027-02-18',
                'end_date' => '2027-02-19',
                'time_range' => '09:00 - 17:00 WIB',
                'location' => 'AAC Dayan Dawood, Banda Aceh',
                'city' => 'Banda Aceh',
                'expected_audience' => 2500,
                'poster' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1200&q=80',
                'packages' => [
                    ['name' => 'Platinum', 'badge_label' => 'Utama', 'tier_color' => 'primary', 'amount' => 120000000, 'quota' => 2, 'benefits' => ['Title Sponsor branding', 'Booth 6x6m area utama', 'Keynote slot 20 menit', 'Logo di seluruh materi digital & cetak']],
                    ['name' => 'Gold', 'badge_label' => 'Populer', 'tier_color' => 'warning', 'amount' => 65000000, 'quota' => 4, 'benefits' => ['Booth 4x4m area strategis', 'Logo pada backdrop panggung', 'Adlibs MC 4x/hari']],
                    ['name' => 'Silver', 'badge_label' => 'Standar', 'tier_color' => 'tertiary', 'amount' => 30000000, 'quota' => 6, 'benefits' => ['Booth 2x2m', 'Logo pada website resmi', '5 tiket VIP']],
                ],
            ],
            [
                'title' => 'Nusantara Creative Festival 2027',
                'slug' => 'nusantara-creative-festival-2027',
                'category' => 'festival',
                'short_description' => 'Festival industri kreatif, desain, kriya, dan pertunjukan seni kontemporer berskala nasional di Bandung.',
                'description' => "Nusantara Creative Festival 2027 (contoh data demonstrasi) menghadirkan ratusan kreator lokal, desainer produk, dan pelaku UMKM kreatif dalam satu ruang kolaborasi.\n\nSponsor berkesempatan menjangkau audiens muda, komunitas desain, dan keluarga urban melalui aktivasi booth interaktif.",
                'start_date' => '2027-03-12',
                'end_date' => '2027-03-14',
                'time_range' => '10:00 - 21:00 WIB',
                'location' => 'Trans Studio Convention Center, Bandung',
                'city' => 'Bandung',
                'expected_audience' => 6000,
                'poster' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1200&q=80',
                'packages' => [
                    ['name' => 'Platinum', 'badge_label' => 'Eksklusif', 'tier_color' => 'primary', 'amount' => 150000000, 'quota' => 2, 'benefits' => ['Naming rights panggung utama', 'Booth aktivasi 6x6m', 'Liputan media partner resmi']],
                    ['name' => 'Gold', 'badge_label' => 'Rekomendasi', 'tier_color' => 'warning', 'amount' => 80000000, 'quota' => 4, 'benefits' => ['Booth 4x4m', 'Branding pada photobooth & media sosial', '10 tiket VIP']],
                    ['name' => 'Bronze', 'badge_label' => 'Komunitas', 'tier_color' => 'secondary', 'amount' => 20000000, 'quota' => 8, 'benefits' => ['Logo di materi digital', 'Distribusi voucher di booth informasi']],
                ],
            ],
            [
                'title' => 'Indonesia Youth Entrepreneurship Expo 2027',
                'slug' => 'indonesia-youth-entrepreneurship-expo-2027',
                'category' => 'pameran',
                'short_description' => 'Pameran kewirausahaan pemuda, inkubator bisnis, dan jejaring investor untuk wirausaha muda Indonesia.',
                'description' => 'Indonesia Youth Entrepreneurship Expo 2027 (contoh data demonstrasi) dirancang untuk mempertemukan wirausaha muda, mahasiswa, mentor bisnis, serta lembaga pembiayaan dan sponsor korporasi.',
                'start_date' => '2027-04-08',
                'end_date' => '2027-04-10',
                'time_range' => '09:00 - 18:00 WIB',
                'location' => 'JCC Senayan, Jakarta Pusat',
                'city' => 'Jakarta',
                'expected_audience' => 4500,
                'poster' => 'https://images.unsplash.com/photo-1551818255-e6e10975bc17?auto=format&fit=crop&w=1200&q=80',
                'packages' => [
                    ['name' => 'Platinum', 'badge_label' => 'Utama', 'tier_color' => 'primary', 'amount' => 140000000, 'quota' => 2, 'benefits' => ['Co-host sesi Business Pitch', 'Booth 5x5m di hall utama', 'Akses database peserta opt-in']],
                    ['name' => 'Gold', 'badge_label' => 'Populer', 'tier_color' => 'warning', 'amount' => 75000000, 'quota' => 5, 'benefits' => ['Booth 3x3m', 'Logo pada backdrop & e-certificate', 'Slot workshop 30 menit']],
                    ['name' => 'Silver', 'badge_label' => 'Hemat', 'tier_color' => 'tertiary', 'amount' => 35000000, 'quota' => 6, 'benefits' => ['Booth 2x2m', 'Logo pada website & buku panduan']],
                ],
            ],
            [
                'title' => 'Aceh Music and Culture Festival 2027',
                'slug' => 'aceh-music-and-culture-festival-2027',
                'category' => 'festival',
                'short_description' => 'Perayaan musik etnik, seni pertunjukan tradisi, dan panggung hiburan kreatif di Aceh.',
                'description' => 'Aceh Music and Culture Festival 2027 (contoh data demonstrasi) menampilkan kolaborasi musisi daerah, sanggar budaya, dan bazar ekonomi kreatif dengan dukungan brand sponsor.',
                'start_date' => '2027-05-14',
                'end_date' => '2027-05-16',
                'time_range' => '15:00 - 22:00 WIB',
                'location' => 'Taman Ratu Safiatuddin, Banda Aceh',
                'city' => 'Banda Aceh',
                'expected_audience' => 8000,
                'poster' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1200&q=80',
                'packages' => [
                    ['name' => 'Platinum', 'badge_label' => 'Panggung Utama', 'tier_color' => 'primary', 'amount' => 110000000, 'quota' => 2, 'benefits' => ['Logo raksasa di panggung utama', 'Booth 6x4m area VIP', 'Adlibs MC setiap pergantian penampil']],
                    ['name' => 'Gold', 'badge_label' => 'Populer', 'tier_color' => 'warning', 'amount' => 55000000, 'quota' => 4, 'benefits' => ['Booth 3x3m', 'Logo pada tiket & umbul-umbul', '8 pass VIP']],
                    ['name' => 'Bronze', 'badge_label' => 'Pendukung', 'tier_color' => 'secondary', 'amount' => 18000000, 'quota' => 10, 'benefits' => ['Logo di LED panggung', 'Booth sampling 2x2m']],
                ],
            ],
            [
                'title' => 'National Technology and Startup Conference 2027',
                'slug' => 'national-technology-and-startup-conference-2027',
                'category' => 'konferensi',
                'short_description' => 'Konferensi nasional teknologi cloud, AI terapan, dan ekosistem startup bagi founder dan engineer.',
                'description' => 'National Technology and Startup Conference 2027 (contoh data demonstrasi) menghadirkan pembicara teknologi, pameran SaaS, dan sesi networking bagi ribuan profesional IT dan startup.',
                'start_date' => '2027-06-10',
                'end_date' => '2027-06-11',
                'time_range' => '08:30 - 17:30 WIB',
                'location' => 'ICE BSD, Tangerang',
                'city' => 'Tangerang',
                'expected_audience' => 5000,
                'poster' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1200&q=80',
                'packages' => [
                    ['name' => 'Platinum', 'badge_label' => 'Eksklusif Utama', 'tier_color' => 'primary', 'amount' => 175000000, 'quota' => 2, 'benefits' => ['Title Sponsor konferensi', 'Booth 6x6m di main foyer', 'Slot Keynote 30 menit']],
                    ['name' => 'Gold', 'badge_label' => 'Populer', 'tier_color' => 'warning', 'amount' => 90000000, 'quota' => 4, 'benefits' => ['Booth 4x4m', 'Slot Tech Talk 15 menit', '12 tiket VIP']],
                    ['name' => 'Silver', 'badge_label' => 'Standar', 'tier_color' => 'tertiary', 'amount' => 45000000, 'quota' => 6, 'benefits' => ['Booth 2x3m', 'Logo pada website & lanyard']],
                ],
            ],
            [
                'title' => 'Green Future Sustainability Forum 2027',
                'slug' => 'green-future-sustainability-forum-2027',
                'category' => 'seminar',
                'short_description' => 'Forum keberlanjutan lingkungan, energi terbarukan, dan praktik ESG bagi korporasi dan komunitas.',
                'description' => 'Green Future Sustainability Forum 2027 (contoh data demonstrasi) mengundang praktisi ESG, perusahaan energi bersih, dan akademisi untuk berdiskusi mengenai transisi hijau di Indonesia.',
                'start_date' => '2027-07-08',
                'end_date' => '2027-07-09',
                'time_range' => '09:00 - 16:30 WITA',
                'location' => 'BICC Nusa Dua, Bali',
                'city' => 'Bali',
                'expected_audience' => 1800,
                'poster' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80',
                'packages' => [
                    ['name' => 'Platinum', 'badge_label' => 'ESG Partner', 'tier_color' => 'success', 'amount' => 130000000, 'quota' => 2, 'benefits' => ['Panelis utama forum ESG', 'Booth 4x4m ramah lingkungan', 'Publikasi studi kasus ESG']],
                    ['name' => 'Gold', 'badge_label' => 'Populer', 'tier_color' => 'warning', 'amount' => 65000000, 'quota' => 4, 'benefits' => ['Booth 3x3m', 'Logo pada materi digital acara']],
                    ['name' => 'Silver', 'badge_label' => 'Pendukung', 'tier_color' => 'tertiary', 'amount' => 30000000, 'quota' => 6, 'benefits' => ['Logo pada backdrop', '4 tiket delegasi']],
                ],
            ],
            [
                'title' => 'Indonesia Education and Scholarship Fair 2027',
                'slug' => 'indonesia-education-and-scholarship-fair-2027',
                'category' => 'pameran',
                'short_description' => 'Pameran pendidikan tinggi, informasi beasiswa dalam dan luar negeri, serta seminar pengembangan karier.',
                'description' => 'Indonesia Education and Scholarship Fair 2027 (contoh data demonstrasi) mempertemukan universitas, lembaga beasiswa, edtech, dan ribuan pelajar pencari peluang studi.',
                'start_date' => '2027-08-20',
                'end_date' => '2027-08-22',
                'time_range' => '09:00 - 18:00 WIB',
                'location' => 'Grand City Convention, Surabaya',
                'city' => 'Surabaya',
                'expected_audience' => 7000,
                'poster' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=1200&q=80',
                'packages' => [
                    ['name' => 'Platinum', 'badge_label' => 'Utama', 'tier_color' => 'primary', 'amount' => 100000000, 'quota' => 2, 'benefits' => ['Booth 6x3m di pintu masuk utama', 'Sesi seminar informasi 45 menit', 'Logo pada tas seminar peserta']],
                    ['name' => 'Gold', 'badge_label' => 'Populer', 'tier_color' => 'warning', 'amount' => 50000000, 'quota' => 5, 'benefits' => ['Booth 3x3m', 'Logo pada materi publikasi']],
                    ['name' => 'Bronze', 'badge_label' => 'Standar', 'tier_color' => 'secondary', 'amount' => 20000000, 'quota' => 8, 'benefits' => ['Meja konsultasi 2x2m', 'Logo pada website acara']],
                ],
            ],
            [
                'title' => 'Aceh Tourism and Culinary Festival 2027',
                'slug' => 'aceh-tourism-and-culinary-festival-2027',
                'category' => 'festival',
                'short_description' => 'Festival pariwisata dan kuliner khas Aceh yang mempromosikan destinasi unggulan dan UMKM kuliner.',
                'description' => 'Aceh Tourism and Culinary Festival 2027 (contoh data demonstrasi) menghadirkan pameran destinasi wisata, demo masak kuliner nusantara, dan bazar produk lokal.',
                'start_date' => '2027-09-10',
                'end_date' => '2027-09-12',
                'time_range' => '10:00 - 21:00 WIB',
                'location' => 'Lapangan Blang Padang, Banda Aceh',
                'city' => 'Banda Aceh',
                'expected_audience' => 9000,
                'poster' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=1200&q=80',
                'packages' => [
                    ['name' => 'Platinum', 'badge_label' => 'Utama', 'tier_color' => 'primary', 'amount' => 95000000, 'quota' => 2, 'benefits' => ['Branding area panggung kuliner', 'Booth aktivasi 5x5m', 'Adlibs MC sepanjang acara']],
                    ['name' => 'Gold', 'badge_label' => 'Populer', 'tier_color' => 'warning', 'amount' => 45000000, 'quota' => 5, 'benefits' => ['Booth 3x3m', 'Logo pada gerbang masuk & media sosial']],
                    ['name' => 'Silver', 'badge_label' => 'UMKM Partner', 'tier_color' => 'tertiary', 'amount' => 22000000, 'quota' => 8, 'benefits' => ['Booth 2x2m', 'Logo pada materi digital']],
                ],
            ],
            [
                'title' => 'Digital Marketing and Business Expo 2027',
                'slug' => 'digital-marketing-and-business-expo-2027',
                'category' => 'pameran',
                'short_description' => 'Ekspo pemasaran digital, martech, dan strategi pertumbuhan bisnis B2B & B2C.',
                'description' => 'Digital Marketing and Business Expo 2027 (contoh data demonstrasi) menghubungkan penyedia layanan SaaS, agensi pemasaran, dan pemilik merek untuk bertukar strategi dan menjalin kemitraan.',
                'start_date' => '2027-10-14',
                'end_date' => '2027-10-15',
                'time_range' => '09:00 - 18:00 WIB',
                'location' => 'The Kasablanka Hall, Jakarta Selatan',
                'city' => 'Jakarta',
                'expected_audience' => 3200,
                'poster' => 'https://images.unsplash.com/photo-1531403009284-440f080d1e12?auto=format&fit=crop&w=1200&q=80',
                'packages' => [
                    ['name' => 'Platinum', 'badge_label' => 'Eksklusif', 'tier_color' => 'primary', 'amount' => 135000000, 'quota' => 2, 'benefits' => ['Keynote 25 menit di main hall', 'Booth 5x4m area registrasi', 'Branding di seluruh materi email & web']],
                    ['name' => 'Gold', 'badge_label' => 'Populer', 'tier_color' => 'warning', 'amount' => 70000000, 'quota' => 4, 'benefits' => ['Booth 3x3m', 'Sesi demo produk 15 menit', '8 tiket VIP']],
                    ['name' => 'Silver', 'badge_label' => 'Standar', 'tier_color' => 'tertiary', 'amount' => 32000000, 'quota' => 6, 'benefits' => ['Booth 2x2m', 'Logo pada backdrop & website']],
                ],
            ],
            [
                'title' => 'National Student Innovation Competition 2027',
                'slug' => 'national-student-innovation-competition-2027',
                'category' => 'kompetisi',
                'short_description' => 'Kompetisi inovasi teknologi dan riset terapan mahasiswa tingkat nasional di Yogyakarta.',
                'description' => 'National Student Innovation Competition 2027 (contoh data demonstrasi) mengundang tim mahasiswa dari seluruh Indonesia untuk mempresentasikan purwarupa teknologi dan solusi sosial.',
                'start_date' => '2027-11-11',
                'end_date' => '2027-11-13',
                'time_range' => '08:00 - 17:00 WIB',
                'location' => 'Grha Sabha Pramana UGM, Yogyakarta',
                'city' => 'Yogyakarta',
                'expected_audience' => 2200,
                'poster' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1200&q=80',
                'packages' => [
                    ['name' => 'Platinum', 'badge_label' => 'Challenge Sponsor', 'tier_color' => 'primary', 'amount' => 85000000, 'quota' => 2, 'benefits' => ['Penentuan topik challenge khusus', 'Kursi dewan juri industri', 'Booth rekrutmen 3 hari']],
                    ['name' => 'Gold', 'badge_label' => 'Populer', 'tier_color' => 'warning', 'amount' => 45000000, 'quota' => 4, 'benefits' => ['Booth 3x3m', 'Logo pada piala & sertifikat pemenang']],
                    ['name' => 'Bronze', 'badge_label' => 'Pendukung', 'tier_color' => 'secondary', 'amount' => 15000000, 'quota' => 8, 'benefits' => ['Logo pada website & materi publikasi']],
                ],
            ],
        ];

        foreach ($events as $item) {
            $category = $categoryMap[$item['category']];
            $packages = $item['packages'];

            $event = Event::firstOrCreate(
                ['slug' => $item['slug']],
                [
                    'organizer_id' => $organizer->id,
                    'category_id' => $category->id,
                    'title' => $item['title'],
                    'short_description' => $item['short_description'],
                    'description' => $item['description'],
                    'start_date' => $item['start_date'],
                    'end_date' => $item['end_date'],
                    'time_range' => $item['time_range'],
                    'location' => $item['location'],
                    'city' => $item['city'],
                    'expected_audience' => $item['expected_audience'],
                    'poster' => $item['poster'],
                    'status' => 'published',
                    'sponsorship_open' => true,
                    'is_featured' => false,
                ]
            );

            foreach ($packages as $order => $pkgData) {
                SponsorshipPackage::firstOrCreate(
                    ['event_id' => $event->id, 'name' => $pkgData['name']],
                    [
                        'badge_label' => $pkgData['badge_label'],
                        'tier_color' => $pkgData['tier_color'],
                        'description' => 'Paket sponsorship '.$pkgData['name'].' untuk '.$event->title,
                        'amount' => $pkgData['amount'],
                        'quota' => $pkgData['quota'],
                        'slots_filled' => 0,
                        'benefits' => $pkgData['benefits'],
                        'is_active' => true,
                        'sort_order' => $order + 1,
                    ]
                );
            }
        }
    }
}
