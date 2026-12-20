<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'email',
        'phone',
        'address',
        'plan_name',
        'max_branches',
        'max_staff',
        'subscription_start',
        'subscription_end',
        'status',
        'plan_price',
        'paid_amount',
    ];

    protected $casts = [
        'subscription_start' => 'date',
        'subscription_end' => 'date',
        'plan_price' => 'decimal:2',
    'paid_amount' => 'decimal:2',
    ];

    public function branches()
    {
        return $this->hasMany(Branch::class);
    }

    public function staff()
    {
        return $this->hasMany(Staff::class);
    }

    public function isSubscriptionActive(): bool
    {
        if ($this->status !== 'Active') {
            return false;
        }

        if (!$this->subscription_end) {
            return true;
        }

        return Carbon::today('Asia/Kolkata')->lte($this->subscription_end->copy()->startOfDay());
    }

    public function isExpired(): bool
    {
        if (!$this->subscription_end) {
            return false;
        }

        return Carbon::today('Asia/Kolkata')->gt($this->subscription_end->copy()->startOfDay());
    }
    public function getPendingAmountAttribute(): float
    {
        $pending = (float) $this->plan_price - (float) $this->paid_amount;

        return $pending > 0 ? round($pending, 2) : 0.0;
    }

    public function daysUntilExpiry(): ?int
    {
        if (!$this->subscription_end) {
            return null;
        }

        $today = Carbon::today('Asia/Kolkata');
        $end = $this->subscription_end->copy()->startOfDay();

        return (int) $today->diffInDays($end, false);
    }

    public function getExpiryReminderAttribute(): ?array
    {
        $days = $this->daysUntilExpiry();

        if ($days === null || $days < 0) {
            return null;
        }

        if ($days === 0) {
            return [
                'level' => 'critical',
                'title' => 'Last Day of Your Subscription!',
                'message' => 'Your CRM subscription expires today (' . $this->subscription_end->format('d M Y') . '). Please renew today to avoid interruption.',
                'days' => 0,
            ];
        }

        if ($days <= 3) {
            return [
                'level' => 'danger',
                'title' => 'Urgent Renewal Reminder (' . $days . ' ' . ($days === 1 ? 'Day' : 'Days') . ' Left)',
                'message' => 'Your CRM subscription will expire on ' . $this->subscription_end->format('d M Y') . '. Please renew soon.',
                'days' => $days,
            ];
        }

        if ($days <= 7) {
            return [
                'level' => 'warning',
                'title' => '1 Week Renewal Reminder (' . $days . ' Days Left)',
                'message' => 'Your CRM subscription will expire on ' . $this->subscription_end->format('d M Y') . '.',
                'days' => $days,
            ];
        }

        if ($days <= 15) {
            return [
                'level' => 'info',
                'title' => 'Upcoming Renewal Reminder (' . $days . ' Days Left)',
                'message' => 'Your CRM subscription is due for renewal on ' . $this->subscription_end->format('d M Y') . '.',
                'days' => $days,
            ];
        }

        return null;
    }
}