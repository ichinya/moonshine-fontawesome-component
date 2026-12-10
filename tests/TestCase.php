<?php

declare(strict_types=1);

namespace Ichinya\FontAwesome\Tests;

use Ichinya\FontAwesome\Providers\FontAwesomeServiceProvider;
use MoonShine\Laravel\Providers\MoonShineServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('optimize:clear');
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.debug', true);
        $app['config']->set('moonshine.cache', 'array');
        $app['config']->set('moonshine.use_migrations', false);
        $app['config']->set('moonshine.auth.enabled', false);
    }

    protected function getPackageProviders($app): array
    {
        return [
            MoonShineServiceProvider::class,
            FontAwesomeServiceProvider::class,
        ];
    }
}
