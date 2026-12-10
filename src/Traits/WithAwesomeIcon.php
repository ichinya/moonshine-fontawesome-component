<?php

declare(strict_types=1);

namespace Ichinya\FontAwesome\Traits;

use Ichinya\FontAwesome\Components\FontAwesome;
use MoonShine\Support\Enums\Color;

trait WithAwesomeIcon
{
    protected ?string $awesomeIcon = null;

    protected Color|string|null $awesomeColor = null;

    protected ?string $awesomeClass = null;

    public function fontAwesomeIcon(
        string $icon,
        Color|string|null $color = null,
        ?string $class = null,
    ): static {
        $this->awesomeIcon = $icon;
        $this->awesomeColor = $color;
        $this->awesomeClass = $class;

        return $this;
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function getIcon(
        ?int $size = null,
        Color|string $color = '',
        array $attributes = [],
    ): string {
        if ($this->awesomeIcon === null) {
            $parent = get_parent_class(self::class);

            if ($parent !== false && method_exists($parent, 'getIcon')) {
                return parent::getIcon($size, $color, $attributes);
            }

            return '';
        }

        if (trim($this->awesomeIcon) === '') {
            return '';
        }

        return (string) rescue(
            function () use ($size, $color, $attributes): string {
                $resolvedColor = $color !== '' ? $color : ($this->awesomeColor ?? $this->getCustomColor() ?? '');

                $icon = FontAwesome::make(
                    $this->awesomeIcon,
                    $resolvedColor,
                    $this->awesomeClass ?? '',
                )->customAttributes($attributes);

                if ($size !== null) {
                    $icon->style("font-size: calc(var(--spacing, 0.25rem) * $size)");
                }

                return (string) $icon;
            },
            rescue: static fn (): string => '',
            report: false,
        );
    }

    public function getCustomColor(): Color|string|null
    {
        return null;
    }
}
