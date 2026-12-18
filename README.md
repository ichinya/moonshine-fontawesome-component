# MoonShine FontAwesomeIcon Component for [MoonShine Laravel admin panel](https://moonshine-laravel.com)

![PHP](https://img.shields.io/badge/PHP-^8.4-blue.svg?style=flat)

### Requirements

- MoonShine 5.x
- PHP ^8.4
- Font Awesome Free 7.3.1 (bundled, no CDN required)

### Version compatibility

| Component version | MoonShine constraint | PHP constraint | Bundled Font Awesome CSS |
|-------------------|----------------------|----------------|--------------------------|
| 1.7 (`main`)      | `^5.0`               | `^8.4`         | 7.3.1                    |
| 1.4.0             | `^4.0`               | `^8.3`         | 7.1.0                    |
| 1.3.7             | `^3.10`              | `^8.3`         | 7.1.0                    |
| 1.3.3–1.3.5       | `^3.10`              | `^8.3`         | 6.7.1                    |
| 1.1.1–1.3.1       | `^3.0`               | `^8.1`         | 6.7.1                    |

The [PHPUnit workflow](.github/workflows/tests.yml) tests the current MoonShine 5
component on PHP 8.4 and 8.5 with both Laravel 12 (Testbench 10) and Laravel 13
(Testbench 11). The older rows describe the dependencies and published CSS of
previous releases.

## Installation

For tagged releases, use `composer require ichinya/moonshine-fontawesome-component`.
To try the MoonShine 5 component before the 1.7 release, install the development branch.

```bash
composer require ichinya/moonshine-fontawesome-component:dev-main
```

Publish the stylesheet, webfonts and manifest after installing or upgrading.

```bash
php artisan vendor:publish --tag=moonshine-fontawesome-assets --force
```

## Colors

The `color` argument accepts a MoonShine `Color` enum, a CSS string, or an empty string.

- **Default (`''`)** → inherits `currentColor` from the parent element (works in both light and dark MoonShine themes, buttons, and menu items).
- **`Color` enum** → Tailwind class `text-{value}` (`text-primary`, `text-success`, `text-purple`, …).
  Follows the active MoonShine palette and light/dark theme.
- **Plain string** → inline CSS `style="color: …"`. The component passes the value through to CSS. Browsers ignore invalid colors. Use trusted CSS values or map user choices to a fixed set of colors.

```php
use Ichinya\FontAwesome\Components\FontAwesome;
use MoonShine\Support\Enums\Color;

FontAwesome::make('fa-brands fa-telegram');              // inherits theme/parent color
FontAwesome::make('fa-brands fa-telegram', Color::BLUE); // palette-aware
FontAwesome::make('fa-brands fa-telegram', 'tomato');    // any CSS color
```

## Usage

Pass a space-separated class list or an empty `<i>` element with a quoted
`class` attribute. The component extracts only the classes from that element
and escapes the result in its own `<i>` tag. The same rule applies to Blade
slots. Other markup is escaped as class text. Unknown classes are preserved,
so a missing icon has no fallback glyph.

The third argument adds classes to the outer `<span>`. HTML escaping keeps
quotes inside attribute values. Use application-defined classes and attributes
when building a component from user input.

```php
$icon = FontAwesome::make('<i class="fa-brands fa-telegram"></i>', Color::BLUE);

$html = (string) $icon->render();
$html = (string) $icon;
$html = $icon->toString();
```

All three calls produce the same HTML on success. With the default template,
`render()` returns a Laravel view that can be cast to a string. Rendering
errors such as a missing view propagate through `render()` and the string cast.
`toString()` catches rendering errors and returns an empty string.

### Blade

```blade
<x-moonshine-fontawesome::fontawesome icon="fa-brands fa-telegram" :color="\MoonShine\Support\Enums\Color::BLUE" class="text-xl" />
<x-moonshine-fontawesome::fontawesome color="tomato">fa-brands fa-telegram</x-moonshine-fontawesome::fontawesome>
```

### Badges and select options

`Badge` renders its content as HTML. Escape any dynamic label with `e()`
before appending it to the icon.

```php
use MoonShine\UI\Components\Badge;

Badge::make(
    FontAwesome::make('fa-brands fa-telegram', Color::BLUE) . ' Telegram',
    Color::INFO
);
```

Standard MoonShine `Select::options()` labels are escaped as text. Passing an
icon or a badge displays its markup as text. Use a plain label such as
`Select::make('Channel', 'channel')->options(['telegram' => 'Telegram'])`.

### Menu items

```php
use Ichinya\FontAwesome\Components\MenuItem;
use MoonShine\Support\Enums\Color;

protected function menu(): array
{
    return [
        MenuItem::make(FileResource::class, 'Файлы')
            ->fontAwesomeIcon('<i class="fa-solid fa-upload"></i>'),
        MenuItem::make(PostResource::class, 'Посты')
            ->fontAwesomeIcon('fa-solid fa-newspaper', Color::PRIMARY),
    ];
}
```

`getIcon(size: 6, color: Color::BLUE, attributes: ['class' => 'extra'])` renders
the menu icon at six MoonShine spacing units. The color and attributes apply to
that call. Calling `getIcon()` again uses the configured menu defaults.

## Assets

The package ships prebuilt Font Awesome 7.3.1 assets in `public/`
(CSS, woff2 webfonts, and Vite `manifest.json`), published by the service provider to
`public/vendor/moonshine-fontawesome`.

Rebuilding assets requires Node.js 22.12 or later in the 22.x series,
24.x, or 26 and later. Run `npm ci` and `npm run build` to rebuild from
the bundled resources.

To refresh the bundled files from the locked Font Awesome version, run
these commands in Bash with an empty `svgs-full/` directory.

```bash
npm ci
cp node_modules/@fortawesome/fontawesome-free/css/all.min.css resources/css/all.min.css
cp node_modules/@fortawesome/fontawesome-free/webfonts/*.woff2 resources/webfonts/
mkdir -p svgs-full
cp -r node_modules/@fortawesome/fontawesome-free/svgs/{brands,regular,solid} svgs-full/
php update-json.php   # regenerates resources/json/*.json icon lists
npm run build         # rebuilds public/css, public/webfonts, and public/manifest.json
```

## Plans

* [ ] Macros to Fields.
* [ ] fa-brands fa-telegram => telegram
* [ ] Add more customization options for the FontAwesome Component.

## Contributing

Pull requests are welcome. For major changes, please open an issue first
to discuss what you would like to change.

Please make sure to update tests as appropriate.
