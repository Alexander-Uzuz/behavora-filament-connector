<?php

namespace Behavora\FilamentConnector;

use Illuminate\Support\ServiceProvider;

class BehavoraServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/behavora.php',
            'behavora'
        );
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/behavora.php' => config_path('behavora.php'),
        ], 'behavora-config');

        $this->loadViewsFrom(
            __DIR__.'/../resources/views',
            'behavora'
        );
    }
}
