<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToBranch;
use App\Traits\BelongsToCompany;
class StaffWorkLog extends Model
{
    use BelongsToCompany;
    use HasFactory;
use BelongsToBranch;
    protected $fillable = [
        'staff_id',
        'assigned_by',
        'work_date',
        'work_description',
        'work_link',
        'status',
        'workflow_status',
        'accepted_at',
        'completed_at',
        'admin_remark',
        'is_admin_override',
        'branch_id',
        'company_id',
        'pending_reason',
        'submitted_at',
    ];

    protected $casts = [
        'work_date' => 'date',
        'accepted_at' => 'datetime',
        'completed_at' => 'datetime',
        'is_admin_override' => 'boolean',
        'submitted_at' => 'datetime',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }

    public function assigner()
    {
        return $this->belongsTo(Staff::class, 'assigned_by');
    }
    public function clients()
{
    return $this->hasMany(WorkLogClient::class, 'staff_work_log_id');
}
}