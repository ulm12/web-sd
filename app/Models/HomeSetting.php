<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HomeSetting extends Model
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
        'image_path_id',
    ];

    protected $appends = [
        'logo_url',
        'hero_image_url',
    ];

    protected $attributes = [
        'school_name' => 'SDN 138/1 Jangga Baru',
        'hero_subtitle' => 'SDN 138/1 JANGGA BARU',
        'hero_title' => 'Mewujudkan Generasi Cerdas & Berkarakter',
        'hero_cta_text' => 'SELENGKAPNYA',
        'hero_cta_link' => '/profil',
    ];

    /** @return BelongsTo<ImageSetting, $this> */
    public function image(): BelongsTo
    {
        return $this->belongsTo(ImageSetting::class, 'image_path_id');
    }

    /** @return HasMany<ImageSetting, $this> */
    public function images(): HasMany
    {
        return $this->hasMany(ImageSetting::class)->orderBy('sort_order')->orderBy('id');
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->resolveImageUrl($this->logo_path);
    }

    public function getHeroImageUrlAttribute(): ?string
    {
        return $this->image?->hero_image_url;
    }

    public static function current(): self
    {
        return static::firstOrCreate([]);
    }
}
