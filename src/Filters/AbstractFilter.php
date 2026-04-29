<?php

namespace Filters\Filters;

use Filters\Interfaces\FilterInterface;
use Illuminate\Database\Eloquent\Builder;
use Filters\Interfaces\SourceAdapterInterface;

abstract class AbstractFilter implements FilterInterface
{
    protected string $label;
    protected ?string $view = null;

    public function __construct(
        protected string $fieldName,
        protected SourceAdapterInterface $sourceAdapter,
    )
    {
        $this->label = $this->fieldName;
    }

    public static function make(string $fieldName, SourceAdapterInterface $sourceAdapter): self
    {
        return new static($fieldName, $sourceAdapter);
    }

    public function label(string $label): self
    {
        $this->label = $label;
        return $this;
    }

    public function setView(string $view): self
    {
        $this->view = $view;
        return $this;
    }

    public function getName(): string
    {
        return $this->fieldName;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getIds(Builder $query): array
    {
        $model = $query->getModel();

        return $this->applyToQuery($query)
            ->select($model->getTable() . '.' . $model->getKeyName())
            ->pluck($model->getKeyName())
            ->toArray();
    }
}
