<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffWorkLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'staff_id',
        'work_date',
        'work_description',
        'work_link',
        'status',
        'admin_remark',
    ];

    protected $casts = [
        'work_date' => 'date',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }
}