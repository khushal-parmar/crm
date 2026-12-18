<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToBranch;
class ServicePackage extends Model
{
    use HasFactory;
use BelongsToBranch;
    protected $fillable = [
        'package_code',
        'name',
        'category',
        'price',
        'billing_type',
        'branch_id',
    ];

    public function clients()
    {
        return $this->hasMany(Client::class, 'package_id');
    }
}