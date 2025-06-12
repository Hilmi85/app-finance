<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    //
    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'description',
        'status',
    ];
        protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];
    public function budgets()
{
    return $this->hasMany(Budget::class);
}

}
