<?php

namespace Filters\Interfaces;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Builder;

interface SupportsValuesListInterface
{
    public function getValues(Builder $query): array;

    public function applyValuesToQuery(Builder $query, ?Collection $values): Builder;
}
