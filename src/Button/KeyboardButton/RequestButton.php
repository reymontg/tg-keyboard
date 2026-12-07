<?php declare(strict_types=1);

namespace Reymon\Type\Button\KeyboardButton;

use Reymon\Type\Button\Color;
use Reymon\Type\Button\KeyboardButton;

abstract class RequestButton extends KeyboardButton
{
    public function __construct(string $text, protected int $buttonId, Color $color = Color::NONE, ?int $emojiId = null)
    {
        parent::__construct($text, $color, $emojiId);
    }

    public function buttonId(?int $id = null): self|int
    {
        return $this->resolve('buttonId', $id);
    }

    #[\Override]
    public function toMtproto(): array
    {
        return \array_merge_recursive(
            parent::toMtproto(),
            ['_' => 'inputKeyboardButtonRequest', 'button_id' => $this->buttonId]
        );
    }
}
