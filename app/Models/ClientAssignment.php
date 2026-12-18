<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToBranch;
class ClientAssignment extends Model
{
    use HasFactory;
use BelongsToBranch;
    protected $fillable = [
        'assignment_code',
        'client_id',
        'staff_id',
        'work_type',
        'status',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }
}