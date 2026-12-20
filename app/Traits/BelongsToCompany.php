<?php

namespace App\Traits;

use App\Models\Company;
use Illuminate\Database\Eloquent\Builder;

trait BelongsToCompany
{
    protected static function bootBelongsToCompany(): void
    {
        static::addGlobalScope('company', function (Builder $builder) {
            if (!auth()->check()) {
                return;
            }

            $user = auth()->user();

            if ($user->company_id !== null) {
                $builder->where($builder->getModel()->getTable() . '.company_id', $user->company_id);
                return;
            }

            if (session()->has('active_company_id')) {
                $builder->where($builder->getModel()->getTable() . '.company_id', session('active_company_id'));
            }
        });

        static::creating(function ($model) {
            if ($model->company_id !== null) {
                return;
            }

            if (auth()->check() && auth()->user()->company_id !== null) {
                $model->company_id = auth()->user()->company_id;
            } elseif (session()->has('active_company_id')) {
                $model->company_id = session('active_company_id');
            }
        });
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}