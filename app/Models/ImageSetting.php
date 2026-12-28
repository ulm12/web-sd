<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImageSetting extends Model
{
    use HasImageUrl;

    protected $fillable = [
        'home_setting_id',
        'hero_image_path',
        'sort_order',
    ];

    protected $appends = [
        'hero_image_url',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    /** @return BelongsTo<HomeSetting, $this> */
    public function homeSetting(): BelongsTo
    {
        return $this->belongsTo(HomeSetting::class);
    }

    public function getHeroImageUrlAttribute(): ?string
    {
        return $this->resolveImageUrl($this->hero_image_path);
    }
}
