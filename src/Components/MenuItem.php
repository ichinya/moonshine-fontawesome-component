<?php

declare(strict_types=1);

namespace Ichinya\FontAwesome\Components;

use Ichinya\FontAwesome\Traits\WithAwesomeIcon;

class MenuItem extends \MoonShine\MenuManager\MenuItem
{
    use WithAwesomeIcon;

    public function icon(string $icon, bool $custom = false, ?string $path = null): static
    {
        $this->awesomeIcon = null;

        return parent::icon($icon, $custom, $path);
    }

    public function getIconValue(): string
    {
        return $this->awesomeIcon ?? parent::getIconValue();
    }
}
