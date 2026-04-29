<?php

namespace Filters\Services;

use Filters\FiltersContainer;
use Illuminate\Support\Collection;
use Filters\Interfaces\FilterInterface;
use Filters\Interfaces\PrecachedFilter;
use Illuminate\Database\Eloquent\Builder;

class FiltersApplyingService
{
    public function __construct(
        protected FiltersPrecacheService $filtersPrecacheService,
    )
    {
    }

    public function getIds(Builder $query, FiltersContainer $filtersContainer): ?array
    {
        $precachedFilters = $data = [];

        foreach ($filtersContainer->getFilters() as $filter) {
            $input = $filtersContainer->getInput()->get($filter->getName());

            if ($input === null) {
                continue;
            }

            $filter->setInput($input);

            if ($filter instanceof PrecachedFilter) {
                $precachedFilters[$filter->getName()] = $filter;
                continue;
            }

            $data[$filter->getName()] = $filter->getIds($query->clone());
            $filter->loadValues($query->clone());
        }

        if ($precachedFilters) {
            foreach ($precachedFilters as $filter) {
                if ($this->filtersPrecacheService->needToCache($filter->getName())) {
                    $this->filtersPrecacheService->makeCache(clone $filter, $query->clone());
                }
            }

            foreach ($this->filtersPrecacheService->getIds($precachedFilters, $filtersContainer->getInput()) as $name => $ids) {
                $data[$name] = $ids;
            }
        }

        $this->setCounts($filtersContainer->getFilters(), $query, $data);

        $result = null;
        foreach ($data as $ids) {
            $result = $result === null ? $ids : array_intersect($result, $ids);
        }

        return $result;
    }

    private function setCounts(Collection $filters, Builder $query, array $data): void
    {
        $all = $this->filtersPrecacheService->getAll($filters->toArray())
            ->groupBy('key');

        $model = $query->getModel();

        /** @var FilterInterface $filter */
        foreach ($filters as $filter) {
            $dataWithoutFilter = $data;
            unset($dataWithoutFilter[$filter->getName()]);

            $ids = array_reduce($dataWithoutFilter, function ($result, $item) {
                return $result === null ? $item : array_intersect($result, $item);
            });

            if ($filter instanceof PrecachedFilter && $all->has($filter->getName())) {
                $valuesWithCounts = $all->get($filter->getName())
                    ->keyBy('value')
                    ->map(fn ($item) => count($ids == null ? $item->ids : array_intersect($item->ids, $ids)))
                    ->toArray();
                $filter->setValues($valuesWithCounts);
            } else {
                $filterQuery = $query->clone();
                if ($ids !== null) {
                    $filterQuery->whereIn($model->getTable() . '.' . $model->getKeyName(), $ids);
                }
                $filter->loadValues($filterQuery);
            }
        }
    }
}
