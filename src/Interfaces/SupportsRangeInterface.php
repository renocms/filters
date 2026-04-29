<?php

namespace Filters\Interfaces;

use Filters\DTO\Range;
use Illuminate\Database\Eloquent\Builder;

interface SupportsRangeInterface
{
    public function getRange(Builder $query): Range;

    public function applyRangeToQuery(Builder $query, ?Range $range): Builder;
}
