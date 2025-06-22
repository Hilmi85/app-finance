<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectRequest extends Model
{
    protected $fillable = [
        'vendor_id',
        'user_id',
        'title',
        'description',
        'status',
        'approved_by',
        'approved_at',
    ];

    public function vendor() {
    return $this->belongsTo(Partner::class, 'vendor_id');
}

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approver() {
        return $this->belongsTo(User::class, 'approved_by');
    }
    public function payable()
{
    return $this->hasOne(Payable::class);
}


}
