<?php

namespace Filters\Interfaces;

interface FilterValueInterface
{
    public function getValue(): string;

    public function getTitle(): string;

    public function getCount(): int;

    public function isSelected(): string;

    public function isDisabled(): string;
}
