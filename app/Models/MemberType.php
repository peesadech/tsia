<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class MemberType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'fee_amount', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'fee_amount' => 'decimal:2',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $type) {
            if (empty($type->slug)) {
                $slug = Str::slug($type->name);
                $type->slug = $slug !== '' ? $slug : 'type-' . Str::random(8);
            }
        });
    }

    public function members()
    {
        return $this->hasMany(Member::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
