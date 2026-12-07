<?php declare(strict_types=1);

namespace Reymon\Type\Button\KeyboardButton;

use Reymon\Type\Button\Color;

abstract class RequestPeer extends RequestButton
{
    public function __construct(string $text, int $buttonId, protected bool $name = false, protected bool $username = false, protected bool $photo = false, Color $color = Color::NONE, ?int $emojiId = null)
    {
        parent::__construct($text, $buttonId, $color, $emojiId);
    }

    public function requestName(bool $name = false): self|bool
    {
        return $this->resolve('name', $name);
    }

    public function requestUsername(bool $username = false): self|bool
    {
        return $this->resolve('username', $username);
    }

    public function requestPhoto(bool $photo = false): self|bool
    {
        return $this->resolve('photo', $photo);
    }

    #[\Override]
    public function toMtproto(): array
    {
        return \array_merge_recursive(parent::toMtproto(), [
            '_' => 'inputKeyboardButtonRequestPeer',
            'button_id' => $this->buttonId,
            'name_requested'  => $this->name,
            'photo_requested' => $this->photo,
            'username_requested' => $this->username,
        ]);
    }
}
