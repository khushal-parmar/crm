<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkLogClient extends Model
{
    use HasFactory;

    protected $fillable = [
        'staff_work_log_id',
        'client_id',
        'work_description',
        'status',
        'work_file',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
        ];
    }

    public function workLog()
    {
        return $this->belongsTo(StaffWorkLog::class, 'staff_work_log_id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}