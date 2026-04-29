<?php

namespace Filters\Filters;

use Filters\DTO\OptionValue;
use Illuminate\Support\Collection;
use Filters\Interfaces\PrecachedFilter;
use Illuminate\Database\Eloquent\Builder;
use Filters\Interfaces\UsesTitles;
use Filters\Interfaces\FilterInterface;
use Filters\Interfaces\FilterValueInterface;
use Filters\Interfaces\SourceAdapterInterface;
use Filters\Interfaces\SupportsValuesListInterface;

/**
 * @property SourceAdapterInterface & SupportsValuesListInterface $sourceAdapter
 */
class CheckboxFilter extends AbstractFilter implements FilterInterface, PrecachedFilter
{
    protected ?Collection $values = null;
    protected ?Collection $selectedValues = null;

    public function setInput(array $input): void
    {
        $this->selectedValues = Collection::make();

        foreach ($input as $value) {
            if (is_scalar($value)) {
                $this->selectedValues->put($value, $value);
            }
        }
    }

    public function getAvailableValues(): Collection
    {
        return $this->values ?? Collection::make();
    }

    public function getSelectedValues(): ?Collection
    {
        return $this->selectedValues;
    }

    public function getSelectedValue(string $key): ?FilterValueInterface
    {
        if ($this->values?->has($key) && $this->selectedValues?->has($key)) {
            return $this->values->get($key);
        }

        return null;
    }

    public function getViewName(): string
    {
        return $this->view ?? 'partials.checkbox';
    }

    public function loadValues(Builder $query): void
    {
        $this->values = Collection::make();

        foreach ($this->sourceAdapter->getValues($query) as $value => $title) {
            $this->values->put($value, new OptionValue(
                value: $value,
                title: $title,
                count: 0,
                isSelected: $this->selectedValues?->has($value) ?? false,
            ));
        }
    }

    public function setValues(array $valuesWithCounts): void
    {
        if ($this->sourceAdapter instanceof UsesTitles) {
            $titles = $this->sourceAdapter->getTitles(array_keys($valuesWithCounts));
        }

        $this->values = Collection::make();

        foreach ($valuesWithCounts as $value => $count) {
            $this->values->put($value, new OptionValue(
                value: $value,
                title: $titles[$value] ?? $value,
                count: $count ?? 0,
                isSelected: $this->selectedValues?->has($value) ?? false,
            ));
        }

        if ($this->selectedValues) {
            $this->selectedValues = $this->selectedValues
                ->filter(fn (string $selectedValue) => $this->values->has($selectedValue));
        }
    }

    public function applyToQuery(Builder $query): Builder
    {
        return $this->sourceAdapter->applyValuesToQuery($query, $this->selectedValues);
    }
}
