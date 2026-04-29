<?php

namespace Filters\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Filters\Interfaces\FilterInterface;
use Illuminate\Database\Eloquent\Builder;
use Filters\DataAdapters\DefaultDataAdapter;
use Filters\Interfaces\FilterValueInterface;
use Illuminate\Database\Query\Builder as QueryBuilder;

class FiltersPrecacheService
{
    private const string CACHE_KEY = 'filters-precache';

    public function needToCache(string $filterName): bool
    {
        $cache = Cache::get(self::CACHE_KEY);
        return !is_array($cache) || empty($cache[$filterName]);
    }

    public function dropCacheFor(string $filterName): void
    {
        $cache = Cache::get(self::CACHE_KEY);
        if (is_array($cache) && isset($cache[$filterName])) {
            unset($cache[$filterName]);
            Cache::put(self::CACHE_KEY, $cache);
        }
    }

    public function dropCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function makeCache(FilterInterface $filter, Builder $query): void
    {
        $model = $query->getModel();

        DB::beginTransaction();

        try {
            $filter->loadValues($query->clone());
            $values = $filter->getAvailableValues();

            $attributes = [];

            /** @var FilterValueInterface $value */
            foreach ($values as $value) {
                $filter->setInput([$value->getValue()]);

                $ids = $filter->applyToQuery($query->clone())
                    ->select($model->getTable() . '.' . $model->getKeyName())
                    ->pluck($model->getKeyName());

                $attributes[] = [
                    'key' => $filter->getName(),
                    'value' => $value->getValue(),
                    'ids' => json_encode($ids),
                ];
            }

            /*$ids = $query->clone()
                ->select($model->getTable() . '.' . $model->getKeyName())
                ->pluck($model->getKeyName());

            $attributes[] = [
                'key' => $filter->getName(),
                'value' => '',
                'ids' => json_encode($ids),
            ];*/

            DB::table('precached_filters')
                ->where('key', $filter->getName())
                ->where(function (QueryBuilder $query) use ($values) {
                    $query->whereNotIn('value', $values->map(fn (FilterValueInterface $val) => $val->getValue()))
                        ->orWhere('value', '');
                })
                ->delete();

            DB::table('precached_filters')
                ->upsert($attributes, [
                    'key', 'value',
                ], [
                    'ids',
                ]);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        $cache = Cache::get(self::CACHE_KEY);
        if (!is_array($cache)) {
            $cache = [];
        }
        $cache[$filter->getName()] = true;
        Cache::put(self::CACHE_KEY, $cache);
    }

    /**
     * @param FilterInterface[] $filters
     * @param DefaultDataAdapter $filtersInput
     */
    public function getIds(array $filters, DefaultDataAdapter $filtersInput): array
    {
        $data = DB::table('precached_filters')
            ->where(function (QueryBuilder $query) use ($filters, $filtersInput) {
                foreach ($filters as $filter) {
                    $query->orWhere(function (QueryBuilder $query) use ($filter, $filtersInput) {
                        $query->where('key', $filter->getName())
                            ->whereIn('value', $filtersInput->get($filter->getName()));
                    });
                }
            })
            ->get();

        $result = [];

        foreach ($data->groupBy('key') as $key => $rows) {
            $ids = [];
            foreach ($rows as $row) {
                $ids = array_merge($ids, json_decode($row->ids, true));
            }
            $result[$key] = array_unique($ids);
        }

        return $result;
    }

    public function getAll(array $filters): Collection
    {
        return DB::table('precached_filters')
            ->whereIn('key', array_map(fn (FilterInterface $filter) => $filter->getName(), $filters))
            ->get()
            ->map(function (object $row) {
                $row->ids = json_decode($row->ids, true);
                return $row;
            });
    }
}
