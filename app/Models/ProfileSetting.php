<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class ProfileSetting extends Model
{
    use HasImageUrl;

    protected $fillable = [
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
    ];

    protected $appends = [
        'principal_photo_url',
        'profile_image_url',
    ];

    protected $attributes = [
        'principal_name' => 'Kepala Sekolah SDN 138/1',
        'principal_title' => 'Kepala Sekolah',
        'accreditation' => 'B',
        'student_count' => 0,
        'teacher_count' => 0,
        'study_group_count' => 0,
    ];

    protected function casts(): array
    {
        return [
            'student_count' => 'integer',
            'teacher_count' => 'integer',
            'study_group_count' => 'integer',
        ];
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
        return static::firstOrCreate([]);
    }
}
