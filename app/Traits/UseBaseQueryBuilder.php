<?php

namespace App\Traits;

use App\QueryBuilders\BaseQueryBuilder;
use Illuminate\Database\Eloquent\Builder;

trait UseBaseQueryBuilder
{
    /**
     * @param  \Illuminate\Database\Query\Builder  $query
     */
    public function newEloquentBuilder($query): Builder
    {
        return new BaseQueryBuilder($query);
    }
}
