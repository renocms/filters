<?php

namespace Filters\Interfaces;

use Illuminate\Support\Collection;

interface UsesTitles
{
    public function getTitles(array $ids): Collection;
}
