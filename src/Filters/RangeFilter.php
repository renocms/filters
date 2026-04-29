<?php

namespace Filters\Filters;

use Filters\DTO\Range;
use Filters\DTO\RangeValue;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Builder;
use Filters\Interfaces\FilterInterface;
use Filters\Interfaces\FilterValueInterface;

class RangeFilter extends AbstractFilter implements FilterInterface
{
    protected ?Range $value = null;
    protected ?Range $constraints = null;

    public function setInput(array $input): void
    {
        $this->value = new Range(
            min: isset($input['min']) && is_numeric($input['min']) ? $input['min'] : null,
            max: isset($input['max']) && is_numeric($input['max']) ? $input['max'] : null,
        );
    }

    public function getAvailableValues(): Collection
    {
        return Collection::make([
            'min' => new RangeValue($this->constraints?->min ?? 0),
            'max' => new RangeValue($this->constraints?->max ?? 0),
        ]);
    }

    public function getSelectedValue(string $key): ?FilterValueInterface
    {
        return new RangeValue($this->value?->{$key} ?? 0);
    }

    public function getSelectedValues(): ?Collection
    {
        return Collection::make([
            'min' => new RangeValue($this->value?->min ?? 0),
            'max' => new RangeValue($this->value?->max ?? 0),
        ]);
    }

    public function getViewName(): string
    {
        return $this->view ?? 'partials.range';
    }

    public function loadValues(Builder $query): void
    {
        $this->constraints = $this->sourceAdapter->getRange($query);

        $this->value = new Range(
            min: $this->value?->min ? max($this->constraints->min, $this->value->min) : $this->constraints->min,
            max: $this->value?->max ? min($this->constraints->max, $this->value->max) : $this->constraints->max,
        );
    }

    public function applyToQuery(Builder $query): Builder
    {
        return $this->sourceAdapter->applyRangeToQuery($query, $this->value);
    }
}
