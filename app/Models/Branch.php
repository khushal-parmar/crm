<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToCompany;
class Branch extends Model
{
    use BelongsToCompany;
    protected $fillable = [
        'name',
        'code',
        'city',
        'phone',
        'address',
        'status',
        'company_id',
    ];
}