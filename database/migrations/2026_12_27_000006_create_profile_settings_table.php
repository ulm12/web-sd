<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profile_settings', function (Blueprint $table) {
            $table->id();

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

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profile_settings');
    }
};
