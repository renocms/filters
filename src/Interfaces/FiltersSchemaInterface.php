<?php

namespace Filters\Interfaces;

interface FiltersSchemaInterface
{
    /**
     * @return FilterInterface[]
     */
    public function getSchema(): array;

    public function getDataAdapter(): string;
}
