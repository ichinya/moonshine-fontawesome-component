# MoonShine FontAwesomeIcon Component for [MoonShine Laravel admin panel](https://moonshine-laravel.com)

![PHP](https://img.shields.io/badge/PHP-^8.4-blue.svg?style=flat)

### Requirements

- MoonShine 5.x
- PHP ^8.4
- Font Awesome Free 7.1.0 (bundled, no CDN required)

### Version compatibility

| MoonShine | FontAwesomeIcon | Font Awesome | Comment |
|-----------|-----------------|--------------|---------|
| 2.0+      | 1.0             | 6.7.1        |         |
| 3.0+      | 1.1+            | 6.7.2        | Color::Blue |
| 4.x       | 1.4             | 6.7.2        | Color::BLUE |
| 5.x       | 1.7             | **7.1.0**    | Palette-aware colors |

## Installation

```bash
composer require ichinya/moonshine-fontawesome-component
```

Publish assets (CSS, webfonts, manifest):

```bash
php artisan vendor:publish --tag=moonshine-fontawesome-assets --force
```

## Colors

The `color` argument accepts a MoonShine `Color` enum, a plain CSS string, or an empty string (default):

- **Default (`''`)** → inherits `currentColor` from the parent element (works in both light and dark MoonShine themes, buttons, and menu items).
- **`Color` enum** → Tailwind class `text-{value}` (`text-primary`, `text-success`, `text-purple`, …).
  Follows the active MoonShine palette and light/dark theme.
- **Plain string** → inline CSS `style="color: …"`. Any CSS color works.

```php
use MoonShine\Support\Enums\Color;

FontAwesome::make('fa-brands fa-telegram');              // inherits theme/parent color
FontAwesome::make('fa-brands fa-telegram', Color::BLUE); // palette-aware
FontAwesome::make('fa-brands fa-telegram', 'tomato');    // any CSS color
```

## Usage

Example of usage:

* `FontAwesome::make('<i class="fa-brands fa-telegram"></i>', 'blue')`
* `FontAwesome::make('fa-brands fa-telegram', Color::BLUE)`

For out:

```php
    echo FontAwesome::make('fa-brands fa-telegram')->toString();
    echo FontAwesome::make('fa-brands fa-telegram', Color::BLUE)->render();
    echo (string) FontAwesome::make('fa-brands fa-telegram', Color::BLUE);
```

In Blade views:

```blade
<x-moonshine-fontawesome::fontawesome icon="fa-brands fa-telegram" :color="\MoonShine\Support\Enums\Color::BLUE" class="text-xl" />
<x-moonshine-fontawesome::fontawesome color="tomato">fa-brands fa-telegram</x-moonshine-fontawesome::fontawesome>
```

You can use `FontAwesome` component in your pages, resources, or badges:

```php
Badge::make(
    FontAwesome::make('fa-brands fa-telegram', Color::BLUE) . ' Telegram',
    Color::INFO
);
```

Use in Menu:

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

The package ships prebuilt Font Awesome 7.1.0 assets in `public/`
(CSS, woff2 webfonts, and Vite `manifest.json`), published by the service provider to
`public/vendor/moonshine-fontawesome`.

To update Font Awesome or rebuild assets:

```bash
npm install -D @fortawesome/fontawesome-free@7.1.0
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
