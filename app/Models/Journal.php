<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Journal extends Model
{
    //
    protected $fillable = [
    'transaction_id',
    'description',
    'date',
    'status',
    'created_by',
    'approved_by',
    'product_id',
    'reference'
];
public function entries()
{
    return $this->hasMany(JournalEntry::class);
}

}
