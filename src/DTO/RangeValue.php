<?php

namespace Filters\DTO;

use Filters\Interfaces\FilterValueInterface;

readonly class RangeValue implements FilterValueInterface
{
    public function __construct(
        private int|float $value,
    )
    {
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function getTitle(): string
    {
        return $this->value;
    }

    public function getCount(): int
    {
        return 0;
    }

    public function isSelected(): string
    {
        return true;
    }

    public function isDisabled(): string
    {
        return false;
    }
}
