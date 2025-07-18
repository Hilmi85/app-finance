<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaction extends Model
{
    use HasFactory;

    protected $table = 'transactions'; 

protected $fillable = [
    'partner_id',
    'amount',
    'type',
    'status',
    'payment_method',
    'journal_id',
];

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    public function journal()
    {
        return $this->belongsTo(Journal::class);
    }
    
public function payable()
{
    return $this->hasOne(Payable::class);
}   

}
