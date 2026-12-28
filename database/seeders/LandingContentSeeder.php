<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\ContactSetting;
use App\Models\Facility;
use App\Models\HomeSetting;
use App\Models\News;
use App\Models\ProfileSetting;
use Illuminate\Database\Seeder;

class LandingContentSeeder extends Seeder
{
    public function run(): void
    {
        HomeSetting::updateOrCreate(
            ['id' => 1],
            [
                'school_name' => 'SDN 138/1 Jangga Baru',
                'tagline' => 'Unggul dalam Prestasi, Santun dalam Pekerti, Peduli Lingkungan',
                'hero_subtitle' => 'SDN 138/1 JANGGA BARU',
                'hero_title' => 'Mewujudkan Generasi Cerdas & Berkarakter',
                'hero_cta_text' => 'SELENGKAPNYA',
                'hero_cta_link' => '/profil',
            ]
        );

        ProfileSetting::updateOrCreate(
            ['id' => 1],
            [
                'principal_name' => 'Asep Suriana, S.Pd.',
                'principal_title' => 'Kepala Sekolah SDN 138/1 Jangga Baru',
                'principal_message' => "Assalamu'alaikum Warahmatullahi Wabarakatuh.\n\nSelamat datang di portal resmi SDN 138/1 Jangga Baru. Kami berkomitmen menghadirkan pendidikan dasar yang berkualitas, ramah anak, serta memadukan kecakapan akademik dengan pembentukan akhlak mulia. Bersama orang tua dan masyarakat, kami terus berinovasi agar setiap peserta didik tumbuh menjadi pribadi yang percaya diri, berprestasi, dan siap menghadapi masa depan.",
                'history' => "SDN 138/1 Jangga Baru berdiri sebagai lembaga pendidikan dasar negeri yang melayani masyarakat Desa Jangga Baru, Kecamatan Batin XXIV, Kabupaten Batang Hari, Provinsi Jambi.\n\nSejak awal berdirinya, sekolah ini terus berbenah dari sisi mutu pembelajaran, kompetensi pendidik, serta sarana dan prasarana. Berbekal semangat gotong royong antara tenaga pendidik, komite sekolah, dan wali murid, SDN 138/1 Jangga Baru telah meluluskan ribuan alumni yang melanjutkan pendidikan ke jenjang lebih tinggi dan berkontribusi positif di tengah masyarakat.",
                'vision' => 'Terwujudnya peserta didik SDN 138/1 Jangga Baru yang beriman, berakhlak mulia, cerdas, terampil, berprestasi, dan peduli lingkungan.',
                'mission' => "1. Menyelenggarakan pembelajaran aktif, kreatif, efektif, dan menyenangkan berbasis Kurikulum Merdeka.\n2. Membiasakan sikap disiplin, jujur, santun, dan beribadah sesuai ajaran agama masing-masing.\n3. Mengembangkan minat dan bakat siswa melalui kegiatan ekstrakurikuler akademik, olahraga, dan seni budaya.\n4. Menyediakan sarana prasarana pendidikan yang bersih, aman, nyaman, dan ramah anak.\n5. Menjalin kemitraan harmonis antara sekolah, orang tua, dan masyarakat sekitar.",
                'npsn' => '10500138',
                'accreditation' => 'B',
                'student_count' => 248,
                'teacher_count' => 16,
                'study_group_count' => 9,
            ]
        );

        ContactSetting::updateOrCreate(
            ['id' => 1],
            [
                'address' => 'Jl. Lintas Jangga Baru, Desa Jangga Baru, Kec. Batin XXIV, Kab. Batang Hari, Jambi 36656',
                'phone' => '(0743) 21138',
                'email' => 'info@sdn138janggabaru.sch.id',
                'whatsapp' => '6281278901380',
                'operating_hours' => 'Senin – Sabtu, 07.00 – 13.00 WIB',
                'map_embed_url' => 'https://www.openstreetmap.org/export/embed.html?bbox=102.98%2C-1.88%2C103.12%2C-1.78&layer=mapnik&marker=-1.8300%2C103.0500',
                'facebook_url' => 'https://facebook.com',
                'instagram_url' => 'https://instagram.com',
                'youtube_url' => 'https://youtube.com',
            ]
        );

        $achievements = [
            [
                'title' => 'Juara 1 Olimpiade Sains Nasional (OSN) IPA Tingkat Kecamatan',
                'category' => 'Akademik',
                'level' => 'Kecamatan',
                'year' => '2026',
                'student_name' => 'Muhammad Rizky Pratama (Kelas VI)',
                'description' => 'Meraih peringkat pertama pada seleksi OSN bidang Ilmu Pengetahuan Alam tingkat Kecamatan Batin XXIV.',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Juara 2 Festival Lomba Seni Siswa Nasional (FLS2N) Tari Kreasi',
                'category' => 'Seni',
                'level' => 'Kabupaten',
                'year' => '2026',
                'student_name' => 'Tim Tari Kreasi Melati',
                'description' => 'Menampilkan tari kreasi daerah Jambi dengan penuh kekompakan dan berhasil meraih juara 2 tingkat Kabupaten Batang Hari.',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Juara 1 Lomba Cerdas Cermat Keagamaan (MTQ Pelajar)',
                'category' => 'Keagamaan',
                'level' => 'Kecamatan',
                'year' => '2025',
                'student_name' => 'Aisyah Putri, Zahra, & Farhan',
                'description' => 'Menunjukkan pemahaman mendalam dalam bidang akidah, tajwid, dan sejarah Islam pada ajang MTQ Pelajar.',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Juara 1 Turnamen Sepak Bola Mini O2SN SD',
                'category' => 'Olahraga',
                'level' => 'Kabupaten',
                'year' => '2025',
                'student_name' => 'Tim Sepak Bola SDN 138/1',
                'description' => 'Menjadi juara bertahan pada kompetisi olahraga siswa nasional cabang sepak bola mini tingkat kabupaten.',
                'is_featured' => false,
                'sort_order' => 4,
            ],
            [
                'title' => 'Juara Harapan 1 Lomba Pramuka Siaga Berprestasi',
                'category' => 'Non-Akademik',
                'level' => 'Kabupaten',
                'year' => '2025',
                'student_name' => 'Barung Merah Putra & Putri',
                'description' => 'Meraih penghargaan dalam ketangkasan baris-berbaris, tali-temali, dan kekompakan regu di Jambore Cabang.',
                'is_featured' => false,
                'sort_order' => 5,
            ],
        ];

        foreach ($achievements as $item) {
            Achievement::firstOrCreate(
                ['title' => $item['title']],
                $item
            );
        }

        $facilities = [
            [
                'name' => 'Ruang Kelas Nyaman & Interaktif',
                'category' => 'Ruang Belajar',
                'capacity' => '28 Siswa / Kelas',
                'condition' => 'Sangat Baik',
                'description' => 'Seluruh ruang kelas dilengkapi pencahayaan alami, ventilasi baik, papan tulis, serta sudut baca kelas untuk mendukung literasi siswa.',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Perpustakaan Cahaya Ilmu',
                'category' => 'Penunjang',
                'capacity' => '40 Pengunjung',
                'condition' => 'Sangat Baik',
                'description' => 'Menyediakan lebih dari 1.500 koleksi buku pelajaran, cerita anak, ensiklopedia, dan area baca lesehan yang nyaman.',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Ruang Komputer & Multimedia',
                'category' => 'Penunjang',
                'capacity' => '20 Unit Komputer',
                'condition' => 'Baik',
                'description' => 'Digunakan untuk pembelajaran teknologi informasi dasar, asesmen berbasis komputer (ANBK), dan pengenalan literasi digital.',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Lapangan Olahraga & Upacara',
                'category' => 'Olahraga & Seni',
                'capacity' => '300 Siswa',
                'condition' => 'Sangat Baik',
                'description' => 'Area terbuka yang luas dan tertata rapi untuk kegiatan upacara bendera, senam pagi, futsal, voli, dan latihan pramuka.',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Musholla Al-Ikhlas',
                'category' => 'Ibadah',
                'capacity' => '80 Jamaah',
                'condition' => 'Sangat Baik',
                'description' => 'Sarana pembinaan karakter religius siswa melalui sholat berjamaah, tadarus Al-Qur\'an, dan kegiatan keagamaan rutin.',
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'name' => 'Unit Kesehatan Sekolah (UKS)',
                'category' => 'Penunjang',
                'capacity' => '4 Tempat Tidur',
                'condition' => 'Baik',
                'description' => 'Dilengkapi kotak P3K, alat ukur tinggi/berat badan, dan pembinaan dokter kecil bekerja sama dengan Puskesmas setempat.',
                'is_featured' => false,
                'sort_order' => 6,
            ],
        ];

        foreach ($facilities as $item) {
            Facility::firstOrCreate(
                ['name' => $item['name']],
                $item
            );
        }

        $newsItems = [
            [
                'title' => 'Penerimaan Peserta Didik Baru (PPDB) SDN 138/1 Jangga Baru Tahun Ajaran 2026/2027',
                'slug' => 'ppdb-sdn-138-1-jangga-baru-2026-2027',
                'category' => 'Pengumuman',
                'excerpt' => 'Informasi jadwal, persyaratan berkas, dan alur pendaftaran peserta didik baru kelas 1 di SDN 138/1 Jangga Baru.',
                'content' => "SDN 138/1 Jangga Baru membuka Penerimaan Peserta Didik Baru (PPDB) untuk Tahun Ajaran 2026/2027.\n\nPersyaratan Umum:\n1. Berusia minimal 6 tahun pada tanggal 1 Juli tahun berjalan.\n2. Fotokopi Akta Kelahiran (2 lembar).\n3. Fotokopi Kartu Keluarga (2 lembar).\n4. Pas foto berwarna ukuran 3x4 (3 lembar).\n\nOrang tua/wali dapat langsung datang ke Sekretariat PPDB SDN 138/1 Jangga Baru pada hari kerja pukul 08.00 – 12.00 WIB atau menghubungi kontak resmi sekolah melalui halaman Kontak Kami.",
                'author_name' => 'Panitia PPDB',
                'published_at' => now()->subDays(2),
                'is_published' => true,
            ],
            [
                'title' => 'Siswa SDN 138/1 Jangga Baru Raih Juara 1 OSN IPA Tingkat Kecamatan',
                'slug' => 'siswa-sdn-138-1-raih-juara-1-osn-ipa-kecamatan',
                'category' => 'Prestasi',
                'excerpt' => 'Muhammad Rizky Pratama berhasil mengharumkan nama sekolah setelah unggul dalam seleksi Olimpiade Sains Nasional tingkat kecamatan.',
                'content' => "Kabar membanggakan datang dari ajang Olimpiade Sains Nasional (OSN) tingkat Kecamatan Batin XXIV. Muhammad Rizky Pratama, siswa kelas VI SDN 138/1 Jangga Baru, berhasil meraih Juara 1 bidang Ilmu Pengetahuan Alam.\n\nKepala Sekolah menyampaikan apresiasi setinggi-tingginya kepada siswa dan guru pembimbing yang telah berlatih dengan tekun selama beberapa bulan terakhir. Selanjutnya, Rizky akan mewakili kecamatan menuju seleksi tingkat Kabupaten Batang Hari.",
                'author_name' => 'Tim Humas Sekolah',
                'published_at' => now()->subDays(7),
                'is_published' => true,
            ],
            [
                'title' => 'Gerakan Jumat Bersih & Penghijauan Lingkungan Sekolah Bersama Komite',
                'slug' => 'gerakan-jumat-bersih-dan-penghijauan-sekolah',
                'category' => 'Kegiatan',
                'excerpt' => 'Seluruh warga sekolah bersama orang tua bergotong royong menanam tanaman hias dan membersihkan taman baca sekolah.',
                'content' => "Dalam rangka mewujudkan sekolah yang asri dan nyaman, SDN 138/1 Jangga Baru menggelar kegiatan Jumat Bersih dan Penghijauan.\n\nPara siswa dari kelas I hingga VI tampak antusias menanam bibit tanaman toga dan bunga di taman depan kelas masing-masing. Kegiatan ini juga menjadi bagian dari penguatan Projek Penguatan Profil Pelajar Pancasila (P5) bertema Gaya Hidup Berkelanjutan.",
                'author_name' => 'Admin Sekolah',
                'published_at' => now()->subDays(14),
                'is_published' => true,
            ],
            [
                'title' => 'Pelaksanaan Asesmen Nasional Berbasis Komputer (ANBK) Berjalan Lancar',
                'slug' => 'pelaksanaan-anbk-sdn-138-1-berjalan-lancar',
                'category' => 'Berita',
                'excerpt' => 'Siswa kelas V mengikuti kegiatan ANBK di ruang komputer sekolah dengan dukungan jaringan dan perangkat yang memadai.',
                'content' => "Pelaksanaan Asesmen Nasional Berbasis Komputer (ANBK) di SDN 138/1 Jangga Baru berjalan tertib dan lancar tanpa kendala teknis berarti.\n\nSebanyak 30 siswa kelas V mengikuti asesmen literasi, numerasi, serta survei karakter di Ruang Komputer sekolah. Pihak sekolah berharap hasil ANBK tahun ini menjadi bahan evaluasi positif untuk terus meningkatkan kualitas pembelajaran.",
                'author_name' => 'Operator Sekolah',
                'published_at' => now()->subDays(21),
                'is_published' => true,
            ],
        ];

        foreach ($newsItems as $item) {
            News::firstOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
