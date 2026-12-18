<?php

namespace App\Traits;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Builder;

trait BelongsToBranch
{
    protected static function bootBelongsToBranch(): void
    {
        static::addGlobalScope('branch', function (Builder $builder) {
            if (app()->runningInConsole() || !auth()->hasUser()) {
                return;
            }

            $user = auth()->user();

            // Admin jyare branch select karine andar hoy tyare te branch no j data dekhay
            if ($user->role === 'Super Admin') {
                if (session()->has('active_branch_id')) {
                    $builder->where($builder->getModel()->getTable() . '.branch_id', session('active_branch_id'));
                }
                return;
            }

            // Staff / Manager ne hamesha potani j branch no data dekhay
            if (!empty($user->branch_id)) {
                $builder->where($builder->getModel()->getTable() . '.branch_id', $user->branch_id);
            }
        });

        static::creating(function ($model) {
            if (!empty($model->branch_id)) {
                return;
            }

            if (session()->has('active_branch_id')) {
                $model->branch_id = session('active_branch_id');
            } elseif (auth()->hasUser() && !empty(auth()->user()->branch_id)) {
                $model->branch_id = auth()->user()->branch_id;
            }
        });
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }
}