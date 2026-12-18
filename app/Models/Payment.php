<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToBranch;
class Payment extends Model
{
    use HasFactory;
use BelongsToBranch;
    protected $fillable = [
        'payment_code',
        'invoice_id',
        'payment_date',
        'amount_paid',
        'method',
        'transaction_ref',
        'branch_id',
    ];

    protected function casts(): array
    {
        return [
            'payment_date' => 'date',
        ];
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }
}