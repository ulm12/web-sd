<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class SchoolSetting extends Model
{
    use HasImageUrl;

    protected $fillable = [
        'school_name',
        'tagline',
        'logo_path',
        'hero_subtitle',
        'hero_title',
        'hero_cta_text',
        'hero_cta_link',
        'hero_image_path',
        'hero_pillars',
        'principal_name',
        'principal_title',
        'principal_photo_path',
        'principal_message',
        'profile_image_path',
        'history',
        'vision',
        'mission',
        'npsn',
        'accreditation',
        'student_count',
        'teacher_count',
        'study_group_count',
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
    ];

    protected $appends = [
        'logo_url',
        'hero_image_url',
        'principal_photo_url',
        'profile_image_url',
    ];

    protected function casts(): array
    {
        return [
            'hero_pillars' => 'array',
            'student_count' => 'integer',
            'teacher_count' => 'integer',
            'study_group_count' => 'integer',
        ];
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->resolveImageUrl($this->logo_path);
    }

    public function getHeroImageUrlAttribute(): ?string
    {
        return $this->resolveImageUrl($this->hero_image_path);
    }

    public function getPrincipalPhotoUrlAttribute(): ?string
    {
        return $this->resolveImageUrl($this->principal_photo_path);
    }

    public function getProfileImageUrlAttribute(): ?string
    {
        return $this->resolveImageUrl($this->profile_image_path);
    }

    public static function current(): self
    {
        return static::firstOrCreate([], [
            'school_name' => 'SDN 138/1 Jangga Baru',
            'hero_subtitle' => 'SDN 138/1 JANGGA BARU',
            'hero_title' => 'Mewujudkan Generasi Cerdas & Berkarakter',
            'hero_cta_text' => 'SELENGKAPNYA',
            'hero_cta_link' => '/profil',
        ]);
    }
}
