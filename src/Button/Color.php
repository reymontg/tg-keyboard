<?php declare(strict_types=1);

namespace Reymon\Type\Button;

use Reymon\Mtproto\Type;

enum Color: string implements Type
{
    case NONE = '';
    case RED    = 'danger';
    case GREEN  = 'success';
    case PURPLE = 'primary';

    public static function fromMtproto(array $style): static
    {
        return match (true) {
            isset($style['bg_danger'])  => Color::RED,
            isset($style['bg_success']) => Color::GREEN,
            isset($style['bg_primary']) => Color::PURPLE,
            default => Color::NONE,
        };
    }

    #[\Override]
    public function toApi(): string
    {
        return $this->value;
    }

    #[\Override]
    public function toMtproto(): string
    {
        return match ($this) {
            Color::NONE   => '',
            Color::RED    => 'bg_danger',
            Color::GREEN  => 'bg_success',
            Color::PURPLE => 'bg_primary',
        };
    }

    /**
     * @internal
     */
    #[\Override]
    public function jsonSerialize(): string
    {
        return $this->toApi();
    }
}
