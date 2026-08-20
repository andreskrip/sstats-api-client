<?php

namespace Andreskrip\SstatsApiClient;

use Illuminate\Support\ServiceProvider;

class SstatsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/sstats.php', 'sstats');

        $this->app->singleton(SstatsClient::class, fn ($app) => new SstatsClient(
            apiKey:  $app['config']['sstats.api_key'],
            baseUrl: $app['config']['sstats.base_url'],
            timeout: (int) $app['config']['sstats.timeout'],
        ));

        $this->app->alias(SstatsClient::class, 'sstats');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/sstats.php' => config_path('sstats.php'),
            ], 'sstats-config');
        }
    }
}
