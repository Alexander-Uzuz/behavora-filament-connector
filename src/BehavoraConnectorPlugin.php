<?php

namespace Behavora\FilamentConnector;

use Behavora\FilamentConnector\Pages\ConnectionSettings;
use Filament\Contracts\Plugin;
use Filament\Panel;

class BehavoraConnectorPlugin implements Plugin
{
    public static function make(): static
    {
        return app(static::class);
    }

    public function getId(): string
    {
        return 'behavora-connector';
    }

    public function register(Panel $panel): void
    {
        $panel->pages([
            ConnectionSettings::class,
        ]);
    }

    public function boot(Panel $panel): void {}
}
