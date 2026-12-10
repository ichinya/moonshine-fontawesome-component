<?php

declare(strict_types=1);

namespace Ichinya\FontAwesome\Providers;

use Ichinya\FontAwesome\Components\FontAwesome;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use MoonShine\AssetManager\Css;
use MoonShine\Contracts\AssetManager\AssetManagerContract;
use MoonShine\Contracts\UI\LayoutContract;

final class FontAwesomeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'moonshine-fontawesome');

        Blade::component(FontAwesome::class, 'moonshine-fontawesome::fontawesome');

        $this->addFontAwesomeAssets();

        // Re-register after MoonShine flushes AssetManager between requests (Octane / multi-request)
        $this->app->resolving(LayoutContract::class, function (): void {
            $this->addFontAwesomeAssets();
        });

        $this->publishes([
            __DIR__ . '/../../public' => public_path('vendor/moonshine-fontawesome'),
        ], ['moonshine-fontawesome-assets', 'laravel-assets', 'moonshine-assets', 'public']);
    }

    public static function htmlStyle(): string
    {
        $vite = clone Vite::getFacadeRoot();

        return $vite->useBuildDirectory('vendor/moonshine-fontawesome')
            ->useHotFile(public_path('vendor/moonshine-fontawesome/hot'))
            ->useManifestFilename('manifest.json')
            ->withEntryPoints(['resources/css/all.min.css'])
            ->toHtml();
    }

    private function addFontAwesomeAssets(): void
    {
        if (! $this->app->bound(AssetManagerContract::class)) {
            return;
        }

        moonshineAssets()->add([
            Css::make('vendor/moonshine-fontawesome/css/moonshine-fontawesome.css'),
        ]);
    }
}
