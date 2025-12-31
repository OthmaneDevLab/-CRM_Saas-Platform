<?php
namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToCompany
{
    protected static function bootBelongsToCompany()
    {
        static::addGlobalScope('company', function (Builder $builder) {
            if (app()->has('company')) {
                $builder->where('company_id', app('company')->id);
            }
        });
    }
}

