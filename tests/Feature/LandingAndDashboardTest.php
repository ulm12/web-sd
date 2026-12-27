<?php

use App\Models\Achievement;
use App\Models\ContactMessage;
use App\Models\Facility;
use App\Models\News;
use App\Models\SchoolSetting;
use App\Models\User;
use Database\Seeders\LandingContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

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
