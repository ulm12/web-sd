<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('school_settings')) {
            return;
        }

        $settings = DB::table('school_settings')->orderBy('id')->first();

        if (! $settings) {
            return;
        }

        $imagePathId = null;
        if ($settings->hero_image_path) {
            $imagePathId = $settings->id;
            DB::table('image_settings')->updateOrInsert(
                ['id' => $imagePathId],
                [
                    'hero_image_path' => $settings->hero_image_path,
                    'created_at' => $settings->created_at,
                    'updated_at' => $settings->updated_at,
                ],
            );
        }

        DB::table('home_settings')->updateOrInsert(
            ['id' => $settings->id],
            [
                'school_name' => $settings->school_name,
                'tagline' => $settings->tagline,
                'logo_path' => $settings->logo_path,
                'hero_subtitle' => $settings->hero_subtitle,
                'hero_title' => $settings->hero_title,
                'hero_cta_text' => $settings->hero_cta_text,
                'hero_cta_link' => $settings->hero_cta_link,
                'image_path_id' => $imagePathId,
                'created_at' => $settings->created_at,
                'updated_at' => $settings->updated_at,
            ],
        );

        DB::table('profile_settings')->updateOrInsert(
            ['id' => $settings->id],
            [
                'principal_name' => $settings->principal_name,
                'principal_title' => $settings->principal_title,
                'principal_photo_path' => $settings->principal_photo_path,
                'principal_message' => $settings->principal_message,
                'profile_image_path' => $settings->profile_image_path,
                'history' => $settings->history,
                'vision' => $settings->vision,
                'mission' => $settings->mission,
                'npsn' => $settings->npsn,
                'accreditation' => $settings->accreditation,
                'student_count' => $settings->student_count,
                'teacher_count' => $settings->teacher_count,
                'study_group_count' => $settings->study_group_count,
                'created_at' => $settings->created_at,
                'updated_at' => $settings->updated_at,
            ],
        );

        DB::table('contact_settings')->updateOrInsert(
            ['id' => $settings->id],
            [
                'address' => $settings->address,
                'phone' => $settings->phone,
                'email' => $settings->email,
                'whatsapp' => $settings->whatsapp,
                'operating_hours' => $settings->operating_hours,
                'map_embed_url' => $settings->map_embed_url,
                'facebook_url' => $settings->facebook_url,
                'instagram_url' => $settings->instagram_url,
                'youtube_url' => $settings->youtube_url,
                'footer_description' => $settings->footer_description,
                'created_at' => $settings->created_at,
                'updated_at' => $settings->updated_at,
            ],
        );
    }

    public function down(): void {}
};
