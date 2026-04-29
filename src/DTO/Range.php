<?php

namespace Filters\DTO;

class Range
{
    public function __construct(
        public int|float|null $min = null,
        public int|float|null $max = null,
    )
    {
    }
}
