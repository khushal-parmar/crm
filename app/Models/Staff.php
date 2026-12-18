<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Traits\BelongsToBranch;

class Staff extends Authenticatable
{
    use HasFactory, Notifiable;
use BelongsToBranch;
    protected $table = 'staff';

    protected $fillable = [
        'staff_code',
        'name',
        'email',
        'password',
        'phone',
        'department_id',
        'designation',
        'role',
        'joining_date',
        'status',
        'bond_duration',
        'bond_amount',
        'bond_status',
        'bond_signature',
        'bond_signed_at',
        'monthly_salary',
        'branch_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'joining_date' => 'date',
        'bond_signed_at' => 'datetime',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function assignments()
    {
        return $this->hasMany(ClientAssignment::class, 'staff_id');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'staff_id');
    }

    public function documents()
    {
        return $this->hasMany(StaffDocument::class, 'staff_id');
    }
    public function workLogs()
{
    return $this->hasMany(StaffWorkLog::class, 'staff_id');
}
}