<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_code',
        'client_id',
        'invoice_date',
        'due_date',
        'total_amount',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'invoice_date' => 'date',
            'due_date' => 'date',
        ];
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'invoice_id');
    }

    public function getPaidAmountAttribute()
    {
        return $this->payments()->sum('amount_paid');
    }

    public function getPendingAmountAttribute()
    {
        return max(0, $this->total_amount - $this->paid_amount);
    }
}