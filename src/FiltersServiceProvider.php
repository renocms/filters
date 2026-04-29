<?php

namespace Filters;

use Illuminate\Support\ServiceProvider;

class FiltersServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(dirname(__DIR__) . '/views', 'filters');
        $this->loadTranslationsFrom(dirname(__DIR__) . '/lang', 'filters');
        $this->loadMigrationsFrom(dirname(__DIR__) . '/migrations');
    }
}
