<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_settings', function (Blueprint $table) {
            $table->id();
            $table->string('school_name')->default('SDN 138/1 Jangga Baru');
            $table->string('tagline')->nullable();
            $table->string('logo_path')->nullable();

            // Hero Section
            $table->string('hero_subtitle')->default('SDN 138/1 JANGGA BARU');
            $table->string('hero_title')->default('Mewujudkan Generasi Cerdas & Berkarakter');
            $table->string('hero_cta_text')->default('SELENGKAPNYA');
            $table->string('hero_cta_link')->default('/profil');
            $table->foreignId('image_path_id')
                ->nullable()
                ->constrained('image_settings')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_settings');
    }
};
