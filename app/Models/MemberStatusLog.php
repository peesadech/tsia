<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberStatusLog extends Model
{
    protected $fillable = [
        'member_id', 'from_status', 'to_status', 'reason', 'changed_by',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'changed_by');
    }
}
