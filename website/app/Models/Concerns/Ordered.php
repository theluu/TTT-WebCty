<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait Ordered
{
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy($this->qualifyColumn('sort_order'))->orderBy($this->qualifyColumn('id'));
    }
}
