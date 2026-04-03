<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'member_code', 'member_type_id', 'first_name', 'last_name', 'email', 'phone',
        'password', 'organization_name', 'position', 'address', 'province', 'district',
        'subdistrict', 'postal_code', 'profile_image', 'id_card_number', 'tax_id',
        'website', 'facebook_url', 'line_id', 'bio', 'registration_source', 'status',
        'approved_at', 'approved_by', 'rejected_at', 'rejected_by', 'rejection_reason',
        'sort_order', 'is_active', 'show_in_directory', 'email_verified_at',
        'last_login_at', 'notes', 'created_by', 'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'show_in_directory' => 'boolean',
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'sort_order' => 'integer',
            'password' => 'hashed',
        ];
    }

    // -- Relationships --

    public function memberType()
    {
        return $this->belongsTo(MemberType::class);
    }

    public function documents()
    {
        return $this->hasMany(MemberDocument::class);
    }

    public function statusLogs()
    {
        return $this->hasMany(MemberStatusLog::class)->latest();
    }

    public function approver()
    {
        return $this->belongsTo(Admin::class, 'approved_by');
    }

    public function rejecter()
    {
        return $this->belongsTo(Admin::class, 'rejected_by');
    }

    // -- Accessors --

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function getInitialsAttribute(): string
    {
        return mb_strtoupper(
            mb_substr($this->first_name, 0, 1) . mb_substr($this->last_name, 0, 1)
        );
    }

    // -- Scopes --

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeDirectory($query)
    {
        return $query->where('status', 'approved')->where('is_active', true)->where('show_in_directory', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    // -- Actions --

    public static function generateMemberCode(): string
    {
        $year = date('Y');
        $last = static::withTrashed()
            ->where('member_code', 'like', "MBR-{$year}-%")
            ->orderByRaw('CAST(SUBSTRING(member_code, -4) AS UNSIGNED) DESC')
            ->value('member_code');

        $next = $last ? (int) substr($last, -4) + 1 : 1;

        return sprintf('MBR-%s-%04d', $year, $next);
    }

    public function logStatusChange(string $toStatus, ?string $reason = null): void
    {
        $this->statusLogs()->create([
            'from_status' => $this->getOriginal('status') ?? $this->status,
            'to_status' => $toStatus,
            'reason' => $reason,
            'changed_by' => auth('admin')->id(),
        ]);
    }
}
