<?php declare(strict_types=1);

namespace Reymon\Type;

use Reymon\Concerns\Accessor;
use Reymon\Mtproto\Type;
use Reymon\Type\Button\Color;

abstract class Button implements Type
{
    use Accessor;

    /**
     * @param string $text    Label text on the button
     * @param Color  $color   Style of the button.
     * @param ?int   $emojiId Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public function __construct(protected string $text, protected Color $color = Color::NONE, protected ?int $emojiId = null)
    {
    }

    public function text(?string $text = null): static|string
    {
        return $this->resolve('text', $text);
    }

    public function color(?Color $color = null): static|Color
    {
        return $this->resolve('color', $color);
    }

    public function emojiId(?int $emojiId = null): static|int|null
    {
        return $this->resolve('emojiId', $emojiId);
    }

    public function clearEmojiId(): static
    {
        $this->emojiId = null;
        return $this;
    }

    #[\Override]
    public function toApi(): array
    {
        $button['text'] = $this->text;

        if ($this->emojiId !== null) {
            $button['icon_custom_emoji_id'] = $this->emojiId;
        }

        if ($this->color !== Color::NONE) {
            $button['style'] = $this->color->toApi();
        }

        return $button;
    }

    #[\Override]
    public function toMtproto(): array
    {
        $button['text'] = $this->text;

        if ($this->emojiId) {
            $button['style']['icon'] = $this->emojiId;
        }

        if ($this->color !== Color::NONE) {
            $button['style'][$this->color->toMtproto()] = true;
        }

        if (isset($button['style'])) {
            $button['style']['_'] = 'keyboardButtonStyle';
        }

        return $button;
    }

    /**
     * @internal
     */
    #[\Override]
    public function jsonSerialize(): array
    {
        return $this->toApi();
    }
}
