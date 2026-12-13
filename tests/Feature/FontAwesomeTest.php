<?php

declare(strict_types=1);

namespace Ichinya\FontAwesome\Tests\Feature;

use Ichinya\FontAwesome\Components\FontAwesome;
use Ichinya\FontAwesome\Components\MenuItem;
use Ichinya\FontAwesome\Providers\FontAwesomeServiceProvider;
use Ichinya\FontAwesome\Tests\TestCase;
use Ichinya\FontAwesome\Traits\WithAwesomeIcon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Vite;
use InvalidArgumentException;
use MoonShine\Laravel\Layouts\AppLayout;
use MoonShine\Support\Enums\Color;
use MoonShine\UI\Components\Badge;
use MoonShine\UI\Fields\Select;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;

final class FontAwesomeTest extends TestCase
{
    #[Test]
    #[TestWith([
        ['fa-brands fa-telegram'],
        '<span ><i class="fa-brands fa-telegram"></i></span>',
    ])]
    #[TestWith([
        ['fa-solid fa-star', Color::PRIMARY, 'text-xl'],
        '<span class="text-xl text-primary"><i class="fa-solid fa-star"></i></span>',
    ])]
    #[TestWith([
        ['<i class="fa-solid fa-star"></i>', 'tomato'],
        '<span style="color: tomato;"><i class="fa-solid fa-star"></i></span>',
    ])]
    #[TestWith([
        ['fa-solid fa-unknown-icon', 'unknown-color'],
        '<span style="color: unknown-color;"><i class="fa-solid fa-unknown-icon"></i></span>',
    ])]
    public function rendering_methods_produce_the_same_html(array $arguments, string $expected): void
    {
        $rendered = (string) FontAwesome::make(...$arguments)->render();

        self::assertSame($expected, trim($rendered));
        self::assertSame($rendered, (string) FontAwesome::make(...$arguments));
        self::assertSame($rendered, FontAwesome::make(...$arguments)->toString());
    }

    #[Test]
    public function to_string_returns_an_empty_string_for_a_missing_view(): void
    {
        $icon = FontAwesome::make('fa-solid fa-star')->customView('missing-icon-view');
        self::assertSame('', $icon->toString());
    }

    #[Test]
    public function render_propagates_a_missing_view_error(): void
    {
        $icon = FontAwesome::make('fa-solid fa-star')->customView('missing-icon-view');
        $this->expectException(InvalidArgumentException::class);
        $icon->render();
    }

    #[Test]
    public function string_cast_propagates_a_missing_view_error(): void
    {
        $icon = FontAwesome::make('fa-solid fa-star')->customView('missing-icon-view');
        $this->expectException(InvalidArgumentException::class);
        (string) $icon;
    }

    #[Test]
    public function it_preserves_attributes_classes_and_merges_single_style(): void
    {
        $html = trim((string) FontAwesome::make('fa-solid fa-star', Color::BLUE, 'text-xl')
            ->class('extra-a')
            ->customAttributes(['class' => 'extra-b', 'data-test' => '1'])
            ->style('font-size: 2rem'));

        self::assertStringContainsString('text-xl', $html);
        self::assertStringContainsString('text-blue', $html);
        self::assertStringContainsString('extra-a', $html);
        self::assertStringContainsString('extra-b', $html);
        self::assertStringContainsString('data-test="1"', $html);
        self::assertStringContainsString('style="font-size: 2rem;"', $html);

        $styledHtml = trim((string) FontAwesome::make('fa-solid fa-star', 'red')->style('font-size: 20px'));

        self::assertSame(1, substr_count($styledHtml, 'style="'));
        self::assertStringContainsString('color: red; font-size: 20px;', $styledHtml);
    }

    #[Test]
    public function it_sanitizes_html_i_tags_and_escapes_untrusted_quotes(): void
    {
        self::assertSame(
            '<span ><i class="fa-solid fa-star"></i></span>',
            trim((string) FontAwesome::make('<i class="fa-solid fa-star"></i>'))
        );

        self::assertSame(
            '<span ><i class="fa-solid fa-star"></i></span>',
            trim((string) FontAwesome::make("  <i aria-hidden='true' class='fa-solid fa-star' > </i>  "))
        );

        self::assertSame(
            '<span ><i class="fa-solid fa-star"></i></span>',
            trim((string) FontAwesome::make('<i data-class="wrong" class="fa-solid fa-star"></i>'))
        );

        $escaped = trim((string) FontAwesome::make('fa-star" data-note="quoted'));

        self::assertSame('<span ><i class="fa-star&quot; data-note=&quot;quoted"></i></span>', $escaped);
        self::assertStringContainsString('class="&lt;b&gt;star&lt;/b&gt;"', (string) FontAwesome::make('<b>star</b>'));
    }

    #[Test]
    public function quotes_in_the_color_and_wrapper_class_stay_inside_their_attributes(): void
    {
        $html = (string) FontAwesome::make('fa-solid fa-star', 'red" data-tone="warm', 'large" data-size="wide');

        self::assertStringContainsString('style="color: red&quot; data-tone=&quot;warm;"', $html);
        self::assertStringContainsString('class="large&quot; data-size=&quot;wide"', $html);
    }

    #[Test]
    public function it_renders_via_blade_component_tag(): void
    {
        self::assertStringContainsString(
            FontAwesome::class . '::resolve(',
            Blade::compileString('<x-moonshine-fontawesome::fontawesome />')
        );

        $propHtml = trim(Blade::render(
            '<x-moonshine-fontawesome::fontawesome icon="fa-brands fa-telegram" :color="\MoonShine\Support\Enums\Color::BLUE" class="text-xl" data-foo="bar" />'
        ));

        self::assertSame('<span class="text-xl text-blue" data-foo="bar"><i class="fa-brands fa-telegram"></i></span>', $propHtml);

        $slotHtml = trim(Blade::render(
            '<x-moonshine-fontawesome::fontawesome :color="\MoonShine\Support\Enums\Color::PURPLE" class="text-lg"><i class="fa-brands fa-php"></i></x-moonshine-fontawesome::fontawesome>'
        ));

        self::assertSame('<span class="text-lg text-purple"><i class="fa-brands fa-php"></i></span>', $slotHtml);

        $otherMarkup = Blade::render(
            '<x-moonshine-fontawesome::fontawesome><b>star</b></x-moonshine-fontawesome::fontawesome>'
        );
        self::assertStringContainsString('<i class="&lt;b&gt;star&lt;/b&gt;"></i>', $otherMarkup);
    }

    #[Test]
    public function a_badge_renders_the_icon_and_label_as_html(): void
    {
        $icon = FontAwesome::make('fa-brands fa-telegram', Color::BLUE);
        $badge = (string) Badge::make($icon . ' Telegram', Color::INFO);

        self::assertStringContainsString('<span class="text-blue"><i class="fa-brands fa-telegram"></i></span>', $badge);
        self::assertStringContainsString(' Telegram', $badge);
    }

    #[Test]
    public function select_escapes_icons_and_badges_in_option_labels(): void
    {
        $icon = FontAwesome::make('fa-brands fa-telegram', Color::BLUE);
        $badge = Badge::make($icon . ' Telegram', Color::INFO);
        $label = $icon . ' Direct message';
        $select = (string) Select::make('Channel', 'channel')->options([
            'telegram' => $badge,
            'direct' => $label,
        ]);

        self::assertStringContainsString(e((string) $badge), $select);
        self::assertStringContainsString(e($label), $select);
        self::assertStringNotContainsString('<i ', $select);
    }

    #[Test]
    public function it_renders_menu_item_icons_and_falls_back_to_heroicons(): void
    {
        $defaultItem = MenuItem::make('/admin', 'FA')->fontAwesomeIcon('<i class="fa-solid fa-icons"></i>');
        self::assertSame('<span ><i class="fa-solid fa-icons"></i></span>', trim($defaultItem->getIcon()));

        $coloredItem = MenuItem::make('/admin', 'FA')->fontAwesomeIcon('fa-solid fa-icons', Color::PRIMARY, 'fa-lg');
        self::assertSame('<span class="fa-lg text-primary"><i class="fa-solid fa-icons"></i></span>', trim($coloredItem->getIcon()));
        self::assertStringContainsString('<i class="fa-solid fa-icons"></i>', (string) $coloredItem);

        $stringColoredItem = MenuItem::make('/admin', 'FA')->fontAwesomeIcon('fa-solid fa-icons', 'red');
        self::assertSame('<span style="color: red;"><i class="fa-solid fa-icons"></i></span>', trim($stringColoredItem->getIcon()));

        $nativeItem = MenuItem::make('/admin', 'Native')->icon('star');
        self::assertStringContainsString('<svg', $nativeItem->getIcon());
    }

    #[Test]
    public function it_handles_standalone_with_awesome_icon_trait_and_custom_color_priority(): void
    {
        $uninitialized = new class {
            use WithAwesomeIcon;
        };
        self::assertSame('', $uninitialized->getIcon());

        $initialized = new class {
            use WithAwesomeIcon;
        };
        $initialized->fontAwesomeIcon('fa-solid fa-star');
        self::assertSame('<span ><i class="fa-solid fa-star"></i></span>', trim($initialized->getIcon()));

        $customColor = new class {
            use WithAwesomeIcon;

            public function getCustomColor(): Color|string|null
            {
                return Color::SUCCESS;
            }
        };
        $customColor->fontAwesomeIcon('fa-solid fa-check');
        self::assertSame('<span class="text-success"><i class="fa-solid fa-check"></i></span>', trim($customColor->getIcon()));

        $customColor->fontAwesomeIcon('fa-solid fa-check', Color::ERROR);
        self::assertSame('<span class="text-error"><i class="fa-solid fa-check"></i></span>', trim($customColor->getIcon()));
    }

    #[Test]
    public function menu_render_arguments_override_defaults_for_one_call(): void
    {
        $item = MenuItem::make('/admin', 'FA')
            ->fontAwesomeIcon('fa-solid fa-star', Color::PRIMARY, 'configured-class');

        $html = $item->getIcon(size: 6, color: Color::BLUE, attributes: [
            'class' => 'extra-class',
            'data-test' => 'menu-icon',
        ]);

        self::assertStringContainsString('text-blue', $html);
        self::assertStringContainsString('font-size: calc(var(--spacing, 0.25rem) * 6)', $html);
        self::assertStringContainsString('configured-class', $html);
        self::assertStringContainsString('extra-class', $html);
        self::assertStringContainsString('data-test="menu-icon"', $html);
        self::assertStringContainsString('text-primary', $item->getIcon());
        self::assertStringNotContainsString('extra-class', $item->getIcon());
    }

    #[Test]
    public function menu_icon_value_follows_the_last_icon_selected(): void
    {
        $item = MenuItem::make('/admin', 'Icons')->icon('star')
            ->fontAwesomeIcon('fa-solid fa-house');
        self::assertSame('fa-solid fa-house', $item->getIconValue());

        $item->icon('bell');
        self::assertSame('bell', $item->getIconValue());
        self::assertStringContainsString('<svg', $item->getIcon());
    }

    #[Test]
    public function it_publishes_manifest_and_generates_html_style(): void
    {
        $target = public_path('vendor/moonshine-fontawesome');
        File::deleteDirectory($target);

        try {
            $this->artisan('vendor:publish', [
                '--tag' => 'moonshine-fontawesome-assets',
                '--force' => true,
            ])->assertExitCode(0);

            self::assertFileExists($target . '/manifest.json');
            self::assertFileExists($target . '/css/moonshine-fontawesome.css');

            $appHotFile = $target . '/application.hot';
            File::put($appHotFile, 'http://localhost:5173');
            Vite::useHotFile($appHotFile)
                ->useManifestFilename('app-manifest.json')
                ->withEntryPoints(['resources/app.js']);

            $html = FontAwesomeServiceProvider::htmlStyle();

            self::assertStringContainsString('vendor/moonshine-fontawesome/css/moonshine-fontawesome.css', $html);
            self::assertStringContainsString('rel="stylesheet"', $html);
            self::assertSame($appHotFile, Vite::hotFile());
            self::assertStringContainsString('http://localhost:5173/resources/app.js', Vite::toHtml());
        } finally {
            File::deleteDirectory($target);
        }
    }

    #[Test]
    public function it_keeps_assets_registered_after_state_flush(): void
    {
        self::assertStringContainsString('moonshine-fontawesome.css', moonshineAssets()->toHtml());

        moonshine()->flushState();
        self::assertSame('', trim(moonshineAssets()->toHtml()));

        FontAwesome::make('fa-solid fa-star');
        self::assertMatchesRegularExpression(
            '/<link href="[^"]*moonshine-fontawesome\.css[^"]*" rel="stylesheet">/',
            moonshineAssets()->toHtml()
        );

        moonshine()->flushState();
        self::assertSame('', trim(moonshineAssets()->toHtml()));

        $this->app->make(AppLayout::class);
        $afterLayout = moonshineAssets()->toHtml();

        self::assertMatchesRegularExpression(
            '/<link href="[^"]*moonshine-fontawesome\.css[^"]*" rel="stylesheet">/',
            $afterLayout
        );
    }
}
