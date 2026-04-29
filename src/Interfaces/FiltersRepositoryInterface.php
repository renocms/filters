<?php

namespace Filters\Interfaces;

use Illuminate\Support\Collection;

interface FiltersRepositoryInterface
{
    public function getAll(): Collection;
}
