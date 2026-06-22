<?php

namespace Behavora\FilamentConnector\Pages;

use Filament\Actions\Action;
use Filament\Pages\Page;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class ConnectionSettings extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-signal';

    protected string $view = 'behavora::pages.connection-settings';

    protected static ?string $navigationLabel = 'Behavora';

    protected static ?string $title = 'Behavora Connector';

    protected static string|\UnitEnum|null $navigationGroup = 'Settings';

    public string $siteId = '';

    public string $apiUrl = '';

    public ?string $connectionStatus = null;

    public ?string $connectionMessage = null;

    public function mount(): void
    {
        $this->siteId = config('behavora.site_id') ?? '';
        $this->apiUrl = config('behavora.api_url') ?? '';
    }

    public function testConnection(): void
    {
        $siteId = config('behavora.site_id');
        $apiUrl = config('behavora.api_url');

        if (! $siteId || ! $apiUrl) {
            $this->connectionStatus = 'error';
            $this->connectionMessage = 'BEHAVORA_SITE_ID or BEHAVORA_API_URL is not set in .env';

            return;
        }

        try {
            $response = Http::timeout(5)
                ->withHeaders(['Site-ID' => $siteId])
                ->get($apiUrl.'/api/v1/ping');

            if ($response->successful()) {
                $this->connectionStatus = 'success';
                $this->connectionMessage = 'Connected successfully';
            } elseif ($response->status() === 404) {
                $this->connectionStatus = 'error';
                $this->connectionMessage = 'Website not found (404) — check BEHAVORA_SITE_ID';
            } else {
                $this->connectionStatus = 'error';
                $this->connectionMessage = 'Unexpected response: HTTP '.$response->status();
            }
        } catch (ConnectionException) {
            $this->connectionStatus = 'error';
            $this->connectionMessage = 'API unreachable — check BEHAVORA_API_URL';
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('testConnection')
                ->label('Test Connection')
                ->icon('heroicon-o-arrow-path')
                ->action('testConnection'),
        ];
    }
}
