<?php

use App\Models\Achievement;
use App\Models\ContactMessage;
use App\Models\ContactSetting;
use App\Models\Facility;
use App\Models\HomeSetting;
use App\Models\ImageSetting;
use App\Models\News;
use App\Models\ProfileSetting;
use App\Models\User;
use Database\Seeders\LandingContentSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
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

test('legacy school settings are copied into their split tables', function () {
    Schema::create('school_settings', function (Blueprint $table) {
        $table->id();
        $table->string('school_name');
        $table->string('tagline')->nullable();
        $table->string('logo_path')->nullable();
        $table->string('hero_subtitle');
        $table->string('hero_title');
        $table->string('hero_cta_text');
        $table->string('hero_cta_link');
        $table->string('hero_image_path')->nullable();
        $table->json('hero_pillars')->nullable();
        $table->string('principal_name');
        $table->string('principal_title');
        $table->string('principal_photo_path')->nullable();
        $table->text('principal_message')->nullable();
        $table->string('profile_image_path')->nullable();
        $table->longText('history')->nullable();
        $table->text('vision')->nullable();
        $table->longText('mission')->nullable();
        $table->string('npsn')->nullable();
        $table->string('accreditation');
        $table->unsignedInteger('student_count');
        $table->unsignedInteger('teacher_count');
        $table->unsignedInteger('study_group_count');
        $table->text('address')->nullable();
        $table->string('phone')->nullable();
        $table->string('email')->nullable();
        $table->string('whatsapp')->nullable();
        $table->string('operating_hours')->nullable();
        $table->text('map_embed_url')->nullable();
        $table->string('facebook_url')->nullable();
        $table->string('instagram_url')->nullable();
        $table->string('youtube_url')->nullable();
        $table->text('footer_description')->nullable();
        $table->timestamps();
    });

    DB::table('school_settings')->insert([
        'id' => 7,
        'school_name' => 'SDN Uji Data Lama',
        'tagline' => 'Tagline lama',
        'logo_path' => 'landing/logo/logo.png',
        'hero_subtitle' => 'Subjudul lama',
        'hero_title' => 'Judul lama',
        'hero_cta_text' => 'Lihat',
        'hero_cta_link' => '/profil',
        'hero_image_path' => 'landing/hero/hero.jpg',
        'principal_name' => 'Kepala lama',
        'principal_title' => 'Kepala Sekolah',
        'principal_photo_path' => 'landing/principal/principal.jpg',
        'principal_message' => 'Sambutan lama',
        'profile_image_path' => 'landing/profile/profile.jpg',
        'history' => 'Sejarah lama',
        'vision' => 'Visi lama',
        'mission' => 'Misi lama',
        'npsn' => '12345678',
        'accreditation' => 'A',
        'student_count' => 100,
        'teacher_count' => 10,
        'study_group_count' => 5,
        'address' => 'Alamat lama',
        'phone' => '08123456789',
        'email' => 'lama@example.com',
        'whatsapp' => '628123456789',
        'operating_hours' => '07.00 - 13.00',
        'map_embed_url' => 'https://maps.example.test',
        'facebook_url' => 'https://facebook.example.test',
        'instagram_url' => 'https://instagram.example.test',
        'youtube_url' => 'https://youtube.example.test',
        'footer_description' => 'Footer lama',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $migration = require database_path('migrations/2026_12_27_000008_copy_school_settings_to_split_settings.php');
    $migration->up();

    $home = HomeSetting::findOrFail(7);
    $profile = ProfileSetting::findOrFail(7);
    $contact = ContactSetting::findOrFail(7);

    expect($home->school_name)->toBe('SDN Uji Data Lama')
        ->and($home->image->hero_image_path)->toBe('landing/hero/hero.jpg')
        ->and($profile->principal_photo_path)->toBe('landing/principal/principal.jpg')
        ->and($profile->profile_image_path)->toBe('landing/profile/profile.jpg')
        ->and($contact->address)->toBe('Alamat lama');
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
        'principal_name' => 'Kepala Sekolah Baru',
        'principal_title' => 'Kepala Sekolah',
        'address' => 'Alamat terbaru',
        'student_count' => 260,
        'teacher_count' => 18,
        'study_group_count' => 9,
    ])->assertRedirect();

    expect(HomeSetting::current()->hero_title)->toBe('Judul Hero Diperbarui')
        ->and(ProfileSetting::current()->principal_name)->toBe('Kepala Sekolah Baru')
        ->and(ContactSetting::current()->address)->toBe('Alamat terbaru');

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

    $settingsPayload = [
        'school_name' => 'SDN 138/1 Jangga Baru',
        'hero_subtitle' => 'SDN 138/1 JANGGA BARU',
        'hero_title' => 'Mewujudkan Generasi Cerdas',
        'hero_cta_text' => 'SELENGKAPNYA',
        'hero_cta_link' => '/profil',
        'principal_name' => 'Kepala Sekolah',
        'principal_title' => 'Kepala Sekolah',
        'student_count' => 248,
        'teacher_count' => 16,
        'study_group_count' => 9,
        'logo' => UploadedFile::fake()->create('logo.png', 10, 'image/png'),
        'hero_image_files' => [
            UploadedFile::fake()->create('hero.jpg', 10, 'image/jpeg'),
            UploadedFile::fake()->create('hero-second.jpg', 10, 'image/jpeg'),
        ],
        'principal_photo' => UploadedFile::fake()->create('kepala.jpg', 10, 'image/jpeg'),
        'profile_image' => UploadedFile::fake()->create('profil.jpg', 10, 'image/jpeg'),
    ];
    $this->post('/dashboard/landing-settings', $settingsPayload)->assertRedirect();

    $homeSettings = HomeSetting::current();
    $profileSettings = ProfileSetting::current();
    $imageSetting = ImageSetting::findOrFail($homeSettings->image_path_id);
    $heroImages = $homeSettings->images()->get();

    expect($heroImages)->toHaveCount(2)
        ->and($heroImages->every(fn (ImageSetting $image): bool => $image->home_setting_id === $homeSettings->id))->toBeTrue();

    foreach ([$homeSettings->logo_path, ...$heroImages->pluck('hero_image_path')->all(), $profileSettings->principal_photo_path, $profileSettings->profile_image_path] as $imagePath) {
        expect($imagePath)->toBeString();
        Storage::disk('public')->assertExists($imagePath);
    }
    expect($homeSettings->logo_url)->toContain('/storage/landing/logo/')
        ->and($imageSetting->hero_image_url)->toContain('/storage/landing/hero/')
        ->and($profileSettings->principal_photo_url)->toContain('/storage/landing/principal/')
        ->and($profileSettings->profile_image_url)->toContain('/storage/landing/profile/');

    $imageToRemove = $heroImages->first();
    $remainingImage = $heroImages->last();
    Storage::disk('public')->assertExists($imageToRemove->hero_image_path);

    $removePayload = collect($settingsPayload)
        ->except(['logo', 'hero_image_files', 'principal_photo', 'profile_image'])
        ->all();
    $removePayload['remove_hero_images'] = [$imageToRemove->id];

    $this->post('/dashboard/landing-settings', $removePayload)->assertRedirect();

    Storage::disk('public')->assertMissing($imageToRemove->hero_image_path);
    expect(HomeSetting::current()->image_path_id)->toBe($remainingImage->id)
        ->and(HomeSetting::current()->images()->count())->toBe(1);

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
