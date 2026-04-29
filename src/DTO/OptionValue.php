<?php

namespace Filters\DTO;

use Filters\Interfaces\FilterValueInterface;

readonly class OptionValue implements FilterValueInterface
{
    public function __construct(
        private string|int|float $value,
        private string $title,
        private int $count,
        private bool $isSelected = false,
    )
    {
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getCount(): int
    {
        return $this->count;
    }

    public function isSelected(): string
    {
        return $this->isSelected;
    }

    public function isDisabled(): string
    {
        return $this->count == 0;
    }
}
