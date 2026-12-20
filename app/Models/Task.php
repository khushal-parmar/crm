<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToBranch;
use App\Traits\BelongsToCompany;
class Task extends Model
{
    use BelongsToCompany;
    use HasFactory;
use BelongsToBranch;
    protected $fillable = [
        'task_code',
        'client_id',
        'staff_id',
        'title',
        'description',
        'priority',
        'deadline',
        'status',
        'completed_date',
        'branch_id',
        'company_id',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'completed_date' => 'date',
        ];
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }

    public function submissions()
    {
        return $this->hasMany(WorkSubmission::class, 'task_id');
    }

    public function activities()
    {
        return $this->hasMany(TaskActivity::class, 'task_id')->latest();
    }
}