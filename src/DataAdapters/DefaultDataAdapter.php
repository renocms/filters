<?php

namespace Filters\DataAdapters;

use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use Filters\Filters\RangeFilter;
use Illuminate\Support\Collection;
use Filters\Interfaces\PrecachedFilter;
use Filters\Interfaces\DataAdapterInterface;
use Filters\Interfaces\FiltersSchemaInterface;

class DefaultDataAdapter implements DataAdapterInterface
{
    public function __construct(
        private Collection $values,
    )
    {
    }

    public static function fromRequest(FiltersSchemaInterface $filtersSchema, Request $request): static
    {
        $values = Collection::make();

        foreach ($filtersSchema->getSchema() as $filter) {
            $name = $filter->getName();
            $filterInput = $request->input('f.' . $name);

            if ($filter instanceof PrecachedFilter) {
                if (!is_array($filterInput)) {
                    $filterInput = [$filterInput];
                }

                $values->put($name, array_filter(array_map('trim', array_filter($filterInput, 'is_scalar'))));
            } else if ($filter instanceof RangeFilter) {
                if (!is_array($filterInput)) {
                    $filterInput = [
                        'min' => null,
                        'max' => trim(Arr::first($filterInput)),
                    ];
                } else {
                    $filterInput = array_filter(array_map('trim', array_filter($filterInput, 'is_scalar')));

                    $filterInput = [
                        'min' => trim(Arr::get($filterInput, 'min')) ?: null,
                        'max' => trim(Arr::get($filterInput, 'max')) ?: null,
                    ];
                }

                $values->put($name, $filterInput);
            } else {
                if (is_scalar($filterInput)) {
                    $values->put($name, trim($filterInput));
                }
            }
        }

        return new static($values);
    }

    public function getAppends(): array
    {
        return [
            'f' => $this->values->toArray(),
        ];
    }

    public function getQuery(): string
    {
        return http_build_query($this->getAppends());
    }

    public function get(string $key): mixed
    {
        return $this->values->get($key) ?? null;
    }
}
