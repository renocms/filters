<?php

namespace Filters\Interfaces;

use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Builder;

interface FilterInterface
{
    public static function make(string $fieldName, SourceAdapterInterface $sourceAdapter): self;

    public function label(string $label): self;

    public function getName(): string;

    public function getLabel(): string;

    public function setInput(array $input): void;

    public function loadValues(Builder $query): void;

    public function getAvailableValues(): Collection;

    public function getSelectedValues(): ?Collection;

    public function getSelectedValue(string $key): ?FilterValueInterface;

    public function getViewName(): string;

    public function applyToQuery(Builder $query): Builder;

    public function getIds(Builder $query): array;
}
