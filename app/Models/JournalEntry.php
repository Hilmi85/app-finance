<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalEntry extends Model
{
    //
    
protected $fillable = [
    'journal_id',
    'account_id',
    'description',
    'debit',
    'credit',
];
public function journal()
{
    return $this->belongsTo(Journal::class);
}

}
