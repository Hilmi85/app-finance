<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    //    
    protected $fillable = 
    [
        'name',
        'type', // supplier, client, mitra
        'contact_person',
        'email',
        'phone',
        'address',
    ];
}
