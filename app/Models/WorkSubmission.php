<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToBranch;
use App\Traits\BelongsToCompany;
class WorkSubmission extends Model
{
    use BelongsToCompany;
    use HasFactory;
use BelongsToBranch;
    protected $fillable = [
        'submission_code',
        'task_id',
        'staff_id',
        'file_name',
        'file_path',
        'work_link',
        'upload_date',
        'review_status',
        'client_status',
        'client_feedback',
        'comments',
        'company_id',
    ];

    protected function casts(): array
    {
        return [
            'upload_date' => 'date',
        ];
    }

    public function task()
    {
        return $this->belongsTo(Task::class, 'task_id');
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }
}