<?php

namespace Filters\Interfaces;

use Illuminate\Http\Request;

interface DataAdapterInterface
{
    public static function fromRequest(FiltersSchemaInterface $filtersSchema, Request $request): static;

    public function getAppends(): array;

    public function getQuery(): string;

    public function get(string $key): mixed;
}
