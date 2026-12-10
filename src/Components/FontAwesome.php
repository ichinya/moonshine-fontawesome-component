<?php

declare(strict_types=1);

namespace Ichinya\FontAwesome\Components;

use MoonShine\AssetManager\Css;
use MoonShine\Contracts\AssetManager\AssetElementContract;
use MoonShine\Support\Enums\Color;
use MoonShine\UI\Components\MoonShineComponent;
use Throwable;

/**
 * @method static static make(string $icon = '', string|Color $color = '', string $class = '')
 */
class FontAwesome extends MoonShineComponent
{
    protected string $view = 'moonshine-fontawesome::components.fontawesome';

    public function __construct(
        public string $icon = '',
        public string|Color $color = '',
        public string $class = '',
    ) {
        $this->icon = $this->sanitizeIcon($icon);

        parent::__construct();
    }

    protected function sanitizeIcon(string $icon): string
    {
        $icon = trim($icon);

        if (preg_match('/^<i\b[^>]*\sclass\s*=\s*(["\'])([^"\']*)\1[^>]*>(?:\s*<\/i>)?$/i', $icon, $matches)) {
            return trim($matches[2]);
        }

        return $icon;
    }

    /**
     * @return list<AssetElementContract>
     */
    protected function assets(): array
    {
        return [
            Css::make('vendor/moonshine-fontawesome/css/moonshine-fontawesome.css'),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function prepareViewData(array $data): array
    {
        $colorClass = $this->color instanceof Color
            ? 'text-' . $this->color->value
            : '';

        $inlineColor = $this->color instanceof Color ? '' : trim($this->color);

        $classes = array_filter([
            $this->class,
            $colorClass,
        ]);

        $wrapperAttributes = $this->getAttributes()
            ->except(['icon', 'color']);

        if ($classes !== []) {
            $wrapperAttributes = $wrapperAttributes->class($classes);
        }

        if ($inlineColor !== '') {
            $wrapperAttributes = $wrapperAttributes->style([
                "color: $inlineColor",
            ]);
        }

        return [
            'wrapperAttributes' => $wrapperAttributes,
            'sanitizeSlot' => $this->sanitizeIcon(...),
        ];
    }

    public function toString(): string
    {
        try {
            return (string) $this;
        } catch (Throwable) {
            return '';
        }
    }
}
