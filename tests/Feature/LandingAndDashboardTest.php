<?php

use App\Models\Achievement;
use App\Models\ContactMessage;
use App\Models\Facility;
use App\Models\News;
use App\Models\SchoolSetting;
use App\Models\User;
use Database\Seeders\LandingContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('public landing pages render successfully with seeded data', function () {
    $this->seed(LandingContentSeeder::class);

    $this->get('/')->assertOk();
    $this->get('/profil')->assertOk();
    $this->get('/prestasi')->assertOk();
    $this->get('/fasilitas')->assertOk();
    $this->get('/berita')->assertOk();
    $this->get('/kontak')->assertOk();

    $news = News::firstOrFail();
    $this->get("/berita/{$news->slug}")->assertOk();
});

test('visitor can submit contact message from kontak page', function () {
    $this->seed(LandingContentSeeder::class);

    $response = $this->post('/kontak', [
        'name' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'phone' => '08123456789',
        'subject' => 'Tanya PPDB',
        'message' => 'Kapan pendaftaran siswa baru dibuka?',
    ]);

    $response->assertRedirect();
    expect(ContactMessage::where('name', 'Budi Santoso')->exists())->toBeTrue();
});

test('authenticated admin can access dashboard and manage landing content', function () {
    $this->seed(LandingContentSeeder::class);
    $user = User::factory()->create();

    $this->actingAs($user);

    $this->get('/dashboard')->assertOk();
    $this->get('/dashboard/landing-settings')->assertOk();
    $this->get('/dashboard/prestasi')->assertOk();
    $this->get('/dashboard/fasilitas')->assertOk();
    $this->get('/dashboard/berita')->assertOk();
    $this->get('/dashboard/pesan')->assertOk();

    $this->post('/dashboard/landing-settings', [
        'school_name' => 'SDN 138/1 Jangga Baru',
        'tagline' => 'Unggul & Berkarakter',
        'hero_subtitle' => 'SDN 138/1 JANGGA BARU',
        'hero_title' => 'Judul Hero Diperbarui',
        'hero_cta_text' => 'SELENGKAPNYA',
        'hero_cta_link' => '/profil',
        'hero_pillars' => [
            ['title' => 'AKADEMIK', 'description' => 'Desc 1'],
            ['title' => 'PRESTASI', 'description' => 'Desc 2'],
            ['title' => 'FASILITAS', 'description' => 'Desc 3'],
            ['title' => 'KARAKTER', 'description' => 'Desc 4'],
        ],
        'principal_name' => 'Kepala Sekolah Baru',
        'principal_title' => 'Kepala Sekolah',
        'student_count' => 260,
        'teacher_count' => 18,
        'study_group_count' => 9,
    ])->assertRedirect();

    expect(SchoolSetting::current()->hero_title)->toBe('Judul Hero Diperbarui');

    $this->post('/dashboard/prestasi', [
        'title' => 'Juara 1 Lomba Matematika',
        'category' => 'Akademik',
        'level' => 'Kabupaten',
        'year' => '2026',
        'is_featured' => true,
        'sort_order' => 1,
    ])->assertRedirect();

    expect(Achievement::where('title', 'Juara 1 Lomba Matematika')->exists())->toBeTrue();

    $this->post('/dashboard/fasilitas', [
        'name' => 'Taman Literasi',
        'category' => 'Penunjang',
        'condition' => 'Sangat Baik',
        'is_featured' => true,
        'sort_order' => 1,
    ])->assertRedirect();

    expect(Facility::where('name', 'Taman Literasi')->exists())->toBeTrue();

    $this->post('/dashboard/berita', [
        'title' => 'Berita Uji Coba Dashboard',
        'category' => 'Berita',
        'content' => 'Konten berita lengkap.',
        'author_name' => 'Admin',
        'is_published' => true,
    ])->assertRedirect();

    expect(News::where('title', 'Berita Uji Coba Dashboard')->exists())->toBeTrue();
});

test('dashboard image uploads are stored and exposed with working public URLs', function () {
    Storage::fake('public');
    $this->seed(LandingContentSeeder::class);
    $this->actingAs(User::factory()->create());

    $this->post('/dashboard/landing-settings', [
        'school_name' => 'SDN 138/1 Jangga Baru',
        'hero_subtitle' => 'SDN 138/1 JANGGA BARU',
        'hero_title' => 'Mewujudkan Generasi Cerdas',
        'hero_cta_text' => 'SELENGKAPNYA',
        'hero_cta_link' => '/profil',
        'hero_pillars' => [
            ['title' => 'AKADEMIK', 'description' => 'Pilar akademik'],
            ['title' => 'PRESTASI', 'description' => 'Pilar prestasi'],
            ['title' => 'FASILITAS', 'description' => 'Pilar fasilitas'],
            ['title' => 'KARAKTER', 'description' => 'Pilar karakter'],
        ],
        'principal_name' => 'Kepala Sekolah',
        'principal_title' => 'Kepala Sekolah',
        'student_count' => 248,
        'teacher_count' => 16,
        'study_group_count' => 9,
        'logo' => UploadedFile::fake()->create('logo.png', 10, 'image/png'),
        'hero_image' => UploadedFile::fake()->create('hero.jpg', 10, 'image/jpeg'),
        'principal_photo' => UploadedFile::fake()->create('kepala.jpg', 10, 'image/jpeg'),
        'profile_image' => UploadedFile::fake()->create('profil.jpg', 10, 'image/jpeg'),
    ])->assertRedirect();

    $settings = SchoolSetting::current();
    foreach ([$settings->logo_path, $settings->hero_image_path, $settings->principal_photo_path, $settings->profile_image_path] as $imagePath) {
        expect($imagePath)->toBeString();
        Storage::disk('public')->assertExists($imagePath);
    }
    expect($settings->logo_url)->toContain('/storage/landing/logo/');
    expect($settings->hero_image_url)->toContain('/storage/landing/hero/');

    $this->post('/dashboard/fasilitas', [
        'name' => 'Ruang Baca',
        'category' => 'Penunjang',
        'condition' => 'Sangat Baik',
        'is_featured' => true,
        'sort_order' => 1,
        'image' => UploadedFile::fake()->create('ruang-baca.jpg', 10, 'image/jpeg'),
    ])->assertRedirect();

    $facility = Facility::where('name', 'Ruang Baca')->firstOrFail();
    Storage::disk('public')->assertExists($facility->image_path);
    expect($facility->image_url)->toContain('/storage/landing/facilities/');

    $this->post('/dashboard/berita', [
        'title' => 'Kegiatan Literasi',
        'category' => 'Berita',
        'content' => 'Kegiatan membaca bersama.',
        'author_name' => 'Admin Sekolah',
        'is_published' => true,
        'image' => UploadedFile::fake()->create('literasi.jpg', 10, 'image/jpeg'),
    ])->assertRedirect();

    $news = News::where('title', 'Kegiatan Literasi')->firstOrFail();
    Storage::disk('public')->assertExists($news->image_path);
    expect($news->image_url)->toContain('/storage/landing/news/');

    $this->post('/dashboard/prestasi', [
        'title' => 'Juara Lomba Literasi',
        'category' => 'Akademik',
        'level' => 'Kabupaten',
        'year' => '2026',
        'is_featured' => true,
        'sort_order' => 1,
        'image' => UploadedFile::fake()->create('prestasi.jpg', 10, 'image/jpeg'),
    ])->assertRedirect();

    $achievement = Achievement::where('title', 'Juara Lomba Literasi')->firstOrFail();
    Storage::disk('public')->assertExists($achievement->image_path);
    expect($achievement->image_url)->toContain('/storage/landing/achievements/');
});
