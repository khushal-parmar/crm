<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServicePackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'package_code',
        'name',
        'category',
        'price',
        'billing_type',
    ];

    public function clients()
    {
        return $this->hasMany(Client::class, 'package_id');
    }
}