<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PriceItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'price_category_id',
        'name',
        'slug',
        'short_description',
        'image',
        'min_price',
        'max_price',
        'unit',
        'badge_text',
        'note',
        'is_active',
        'is_featured',
        'sort_order',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'min_price' => 'decimal:2',
            'max_price' => 'decimal:2',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $item) {
            if (empty($item->slug)) {
                $item->slug = static::generateUniqueSlug($item->name);
            }
            if (auth('admin')->check()) {
                $item->created_by = auth('admin')->id();
                $item->updated_by = auth('admin')->id();
            }
        });

        static::updating(function (self $item) {
            if (auth('admin')->check()) {
                $item->updated_by = auth('admin')->id();
            }
        });
    }

    public static function generateUniqueSlug(string $name): string
    {
        $slug = Str::slug($name);
        $original = $slug;
        $count = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $count++;
        }

        return $slug;
    }

    public function category()
    {
        return $this->belongsTo(PriceCategory::class, 'price_category_id');
    }

    public function creator()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(Admin::class, 'updated_by');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    public function getFormattedPriceAttribute(): string
    {
        $min = number_format($this->min_price, 2);

        if ($this->max_price && $this->max_price > $this->min_price) {
            $max = number_format($this->max_price, 2);
            return "฿{$min} - ฿{$max}";
        }

        return "฿{$min}";
    }
}
