<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_settings', function (Blueprint $table) {
            $table->id();
            $table->string('school_name')->default('SDN 138/1 Jangga Baru');
            $table->string('tagline')->nullable();
            $table->string('logo_path')->nullable();

            // Hero Section
            $table->string('hero_subtitle')->default('SDN 138/1 JANGGA BARU');
            $table->string('hero_title')->default('Mewujudkan Generasi Cerdas & Berkarakter');
            $table->string('hero_cta_text')->default('SELENGKAPNYA');
            $table->string('hero_cta_link')->default('/profil');
            $table->string('hero_image_path')->nullable();
            $table->json('hero_pillars')->nullable();

            // Profil & Sambutan Kepala Sekolah
            $table->string('principal_name')->default('Kepala Sekolah SDN 138/1');
            $table->string('principal_title')->default('Kepala Sekolah');
            $table->string('principal_photo_path')->nullable();
            $table->text('principal_message')->nullable();
            $table->string('profile_image_path')->nullable();
            $table->longText('history')->nullable();
            $table->text('vision')->nullable();
            $table->longText('mission')->nullable();
            $table->string('npsn')->nullable();
            $table->string('accreditation')->default('B');
            $table->unsignedInteger('student_count')->default(0);
            $table->unsignedInteger('teacher_count')->default(0);
            $table->unsignedInteger('study_group_count')->default(0);

            // Kontak & Footer Map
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
    }

    public function down(): void
    {
        Schema::dropIfExists('school_settings');
    }
};
