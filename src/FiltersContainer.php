<?php

namespace Filters;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Filters\Interfaces\FilterInterface;
use Filters\Interfaces\FiltersSchemaInterface;
use Filters\Interfaces\DataAdapterInterface;

class FiltersContainer
{
    private ?Collection $filters = null;

    public function __construct(
        private readonly FiltersSchemaInterface $schema,
        private readonly DataAdapterInterface $input,
    )
    {
    }

    public static function makeFromRequest(FiltersSchemaInterface $schema, Request $request): FiltersContainer
    {
        /** @var DataAdapterInterface $inputAdapter */
        $inputAdapter = $schema->getDataAdapter();
        $input = $inputAdapter::fromRequest($schema, $request);
        return new self($schema, $input);
    }

    public function getInput(): DataAdapterInterface
    {
        return $this->input;
    }

    /**
     * @return Collection<FilterInterface>
     */
    public function getFilters(): Collection
    {
        if ($this->filters === null) {
            $this->filters = Collection::make($this->schema->getSchema())
                ->filter(fn ($filter) => $filter instanceof FilterInterface);
        }

        return $this->filters;
    }
}
