<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToBranch;
use App\Traits\BelongsToCompany;
class Department extends Model
{
    use BelongsToCompany;
    use HasFactory;
use BelongsToBranch;
    protected $fillable = [
        'dept_code',
        'name',
        'head_staff_id',
        'status',
        'branch_id',
        'company_id',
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