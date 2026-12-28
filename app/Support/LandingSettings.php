<?php

namespace App\Support;

use App\Models\ContactSetting;
use App\Models\HomeSetting;
use App\Models\ProfileSetting;

final class LandingSettings
{
    /** @return array<string, mixed> */
    public static function current(): array
    {
        $home = HomeSetting::current();
        $profile = ProfileSetting::current();
        $contact = ContactSetting::current();

        return [
            ...$home->only([
                'school_name',
                'tagline',
                'logo_url',
                'hero_subtitle',
                'hero_title',
                'hero_cta_text',
                'hero_cta_link',
            ]),
            'hero_image_url' => $home->hero_image_url,
            'hero_images' => $home->images
                ->map(fn ($image): array => [
                    'id' => $image->id,
                    'image_url' => $image->hero_image_url,
                ])
                ->all(),
            'hero_pillars' => null,
            ...$profile->only([
                'principal_name',
                'principal_title',
                'principal_photo_url',
                'principal_message',
                'profile_image_url',
                'history',
                'vision',
                'mission',
                'npsn',
                'accreditation',
                'student_count',
                'teacher_count',
                'study_group_count',
            ]),
            ...$contact->only([
                'address',
                'phone',
                'email',
                'whatsapp',
                'operating_hours',
                'map_embed_url',
                'facebook_url',
                'instagram_url',
                'youtube_url',
                'footer_description',
            ]),
        ];
    }
}
