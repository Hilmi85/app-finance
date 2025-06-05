<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Journal;
class Transaction extends Model
{
    protected $fillable = [
        'journal_id', 'type', 'amount', 'payment_method', 'vendor_id', 'file_url'
    ];

    public function journal()
    {
        return $this->belongsTo(Journal::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
