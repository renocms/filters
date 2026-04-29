<?php

namespace Filters\Interfaces;

interface PrecachedFilter
{
    public function setValues(array $valuesWithCounts): void;
}
