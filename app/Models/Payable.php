<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payable extends Model
{
    //    \
    public $timestamps = false;
    protected $casts = [
        'paid_at' => 'datetime',
    ];

    protected $fillable = [
        'partner_id',
        'project_request_id',
        'invoice_number',
        'amount',
        'due_date',
        'status',
        'created_at',
        'transaction_id',
        'paid_at',
    ];

        public function partner()
    {
        return $this->belongsTo(Partner::class, 'partner_id');
    }
    public function projectRequest()
    {
        return $this->belongsTo(ProjectRequest::class);
    }
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }


}
