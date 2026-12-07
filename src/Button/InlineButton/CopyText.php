<?php declare(strict_types=1);

namespace Reymon\Type\Button\InlineButton;

use Reymon\Type\Button\Color;
use Reymon\Type\Button\InlineButton;

/**
 * Rrepresents an inline button that copies specified text to the clipboard.
 */
final class CopyText extends InlineButton
{
    protected string $copyText;

    /**
     * @param string $text     Label text on the button
     * @param string $copyText The text to be copied to the clipboard; 1-256 characters
     * @param Color  $color    Style of the button.
     * @param ?int   $emojiId  Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public function __construct(string $text, string $copyText, Color $color = Color::NONE, ?int $emojiId = null)
    {
        parent::__construct($text, $color, $emojiId);
        $this->copyText($copyText);
    }

    public function copyText(?string $text = null): static|string
    {
        if ($text == null) {
            return $this->copyText;
        }

        $length = \mb_strlen($text);

        if ($length >= 1 && $length <= 256) {
            $this->copyText = $text;
            return $this;
        }

        throw new \LengthException(\sprintf('Copy-text must be up to 1-256 characters. input has %d.', $length));
    }

    /**
     * Create inline button that copies specified text to the clipboard.
     *
     * @param string $text     Label text on the button
     * @param string $copyText The text to be copied to the clipboard; 1-256 characters
     * @param Color  $color    Style of the button.
     * @param ?int   $emojiId  Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public static function make(string $text, string $copyText, Color $color = Color::NONE, ?int $emojiId = null): static
    {
        return new static($text, $copyText, $color, $emojiId);
    }

    #[\Override]
    public function toApi(): array
    {
        return \array_merge(
            parent::toApi(),
            ['copy_text' => ['text' => $this->copyText]],
        );
    }

    #[\Override]
    public function toMtproto(): array
    {
        return \array_merge(
            parent::toMtproto(),
            ['_' => 'keyboardButtonCopy', 'copy_text' => $this->copyText],
        );
    }
}
