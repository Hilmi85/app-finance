<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $fillable = [
        'name',
        'budget',
        'start_date',
        'end_date',
        'description',
    ];
    protected $casts = [
    'start_date' => 'datetime',
    'end_date' => 'datetime',
];

}
