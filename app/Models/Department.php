<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'dept_code',
        'name',
        'head_staff_id',
        'status',
    ];

    public function staff()
    {
        return $this->hasMany(Staff::class, 'department_id');
    }

    public function head()
    {
        return $this->belongsTo(Staff::class, 'head_staff_id');
    }
}