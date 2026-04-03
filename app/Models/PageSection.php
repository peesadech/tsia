<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class PageSection extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'section_key',
        'title',
        'headline',
        'subheadline',
        'badge_text',
        'background_image',
        'cta_button_1_text',
        'cta_button_1_link',
        'cta_button_2_text',
        'cta_button_2_link',
        'link',
        'content',
        'is_active',
        'sort_order',
        'updated_by',
    ];

    public array $translatable = [
        'title', 'headline', 'subheadline', 'badge_text',
        'cta_button_1_text', 'cta_button_2_text', 'content',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function updater()
    {
        return $this->belongsTo(Admin::class, 'updated_by');
    }

    public function versions()
    {
        return $this->morphMany(ContentVersion::class, 'versionable');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order');
    }

    public static function findByKey(string $key): ?self
    {
        return static::where('section_key', $key)->first();
    }

    public function getBackgroundImageUrlAttribute(): ?string
    {
        if ($this->background_image) {
            return asset('storage/' . $this->background_image);
        }
        return null;
    }
}
