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
        'remaining_budget',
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

    public function payable() {
        return $this->hasOne(Payable::class);
    }

    public function payables() {
        return $this->hasMany(Payable::class);
    }

    public function budgets() {
        return $this->hasMany(Budget::class, 'project_request_id');
    }

    public function totalPaid()
    {
        return $this->payables()->where('status', 'paid')->sum('amount');
    }


public function totalBudgetUsed()
{
    return $this->budgets()->where('status', 'approved')->sum('amount');
}
public function remainingBudget()
{
    return $this->totalPaid() - $this->totalBudgetUsed();
}
}
