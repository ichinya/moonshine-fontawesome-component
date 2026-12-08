# MoonShine FontAwesomeIcon Component for [MoonShine Laravel admin panel](https://moonshine-laravel.com)

![PHP](https://img.shields.io/badge/PHP-^8.3-blue.svg?style=flat)

### Requirements

- MoonShine v4.0+ / v5.0+
- PHP ^8.3
- Font Awesome Free 7.1.0 (bundled, no CDN required)

### Version compatibility

| MoonShine | FontAwesomeIcon | Font Awesome | Comment |
|-----------|-----------------|--------------|---------|
| 2.0+      | 1.0             | 6.7.1        |         |
| 3.0+      | 1.1+            | 6.7.2        | Color::Blue |
| 4.0+      | 1.4+            | 6.7.2        | Color::BLUE |
| 5.0+      | 1.7+            | **7.1.0**    | Palette-aware colors |

## Installation

```bash
composer require ichinya/moonshine-fontawesome-component
```

## Colors

The `color` argument accepts both a MoonShine `Color` enum and a plain string:

- **`Color` enum** → Tailwind class `text-{value}` (`text-primary`, `text-success`, `text-purple`, …).
  Follows the active MoonShine palette and light/dark theme.
- **Plain string** → inline CSS `style="color: …"`. Any CSS color works.

```php
use MoonShine\Support\Enums\Color;

FontAwesome::make('fa-brands fa-telegram', Color::BLUE); // palette-aware
FontAwesome::make('fa-brands fa-telegram', 'tomato');    // any CSS color
```

## Usage

Example of usage:

* `FontAwesome::make('<i class="fa-brands fa-telegram"></i>' , 'blue')`
* `FontAwesome::make('fa-brands fa-telegram' , Color::BLUE)`

For out:

```php
    echo FontAwesome::make('fa-brands fa-telegram')->toString();
    echo FontAwesome::make('fa-brands fa-telegram' , Color::BLUE)->render();
    echo (string) FontAwesome::make('fa-brands fa-telegram' , Color::BLUE);
```

You can use `FontAwesome` component in your resources:

```php
class CustomResource extends ModelResource
{
    public function fields(): array
    {
        return [
             Select::make('Тип', 'type')->options([
//                    TelegramBot::class => FontAwesome::make('<i class="fa-brands fa-telegram"></i>' , 'blue'),
                    TelegramBot::class =>  Badge::make(FontAwesome::make('<i class="fa-brands fa-telegram"></i>' , 'blue') . 'Telegram', 'blue'),

                ]),
        ];
    }
}
```

Use in Menu:

```php
use Ichinya\FontAwesome\Components\MenuItem;

protected function menu(): array
    {
        return [
            MenuItem::make('Файлы', FileResource::class)->fontAwesomeIcon('<i class="fa-solid fa-upload"></i>'),
        ];
    }
```

## Assets

The package ships prebuilt Font Awesome 7.1.0 assets in `public/`
(CSS + woff2 webfonts), published by the service provider to
`public/vendor/moonshine-fontawesome`.

To update Font Awesome or rebuild assets:

```bash
npm install -D @fortawesome/fontawesome-free@7.1.0
mkdir -p svgs-full
cp -r node_modules/@fortawesome/fontawesome-free/svgs/{brands,regular,solid} svgs-full/
php update-json.php   # regenerates resources/json/*.json icon lists
npm run build         # rebuilds public/css and public/webfonts
```

## Plans

* [ ] Macros to Fields.
* [ ] fa-brands fa-telegram => telegram
* [ ] Add more customization options for the FontAwesome Component.

## Contributing

Pull requests are welcome. For major changes, please open an issue first
to discuss what you would like to change.

Please make sure to update tests as appropriate.
