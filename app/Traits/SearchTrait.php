<?php

namespace App\Traits;


use Illuminate\Database\Eloquent\Builder;

trait SearchTrait
{
    public function filter($query, $model): Builder
    {
        foreach($model->filters??[] as $filter) {
            $query = $query->$filter(request($filter));
        }
        return $query;
    }
}
