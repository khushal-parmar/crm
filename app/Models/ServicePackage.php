<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToBranch;
use App\Traits\BelongsToCompany;
class ServicePackage extends Model
{
    use BelongsToCompany;
    use HasFactory;
use BelongsToBranch;
    protected $fillable = [
        'package_code',
        'name',
        'category',
        'price',
        'billing_type',
        'branch_id',
        'company_id',
    ];

    public function clients()
    {
        return $this->hasMany(Client::class, 'package_id');
    }
}