<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Traits\BelongsToBranch;
use App\Traits\BelongsToCompany;
class Client extends Authenticatable
{
    use BelongsToCompany;
    use HasFactory, Notifiable;
use BelongsToBranch;
    protected $fillable = [
        'client_code',
        'name',
        'company_name',
        'email',
        'password',
        'phone',
        'address',
        'package_id',
        'status',
        'branch_id',
        'company_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function package()
    {
        return $this->belongsTo(ServicePackage::class, 'package_id');
    }

    public function assignments()
    {
        return $this->hasMany(ClientAssignment::class, 'client_id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'client_id');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'client_id');
    }
}