<?php declare(strict_types=1);

namespace Reymon\Type\Keyboard;

use Reymon\Exception\KeyboardException;
use Reymon\Type\Button;
use Reymon\Type\Keyboard;
use Reymon\Type\Keyboard\Concerns\Placeholder;
use Reymon\Type\Keyboard\Concerns\Selective;
use Reymon\Type\Keyboard\Concerns\SingleUse;

/**
 * Shows reply interface to the user, as if they manually selected the bot's message and tapped 'Reply'.
 */
final class KeyboardForceReply extends Keyboard
{
    use Selective, Placeholder, SingleUse;

    /**
     * @param bool    $selective   Whether to show the keyboard to specific users only. Targets: 1- users that are @mentioned in the text of the [Message](https://core.telegram.org/bots/api#message) object 2- if the bot's message is a reply to a message in the same chat and forum topic, sender of the original message.
     * @param ?string $placeholder The placeholder to be shown in the input field when the keyboard is active; 1-64 characters.
     */
    public function __construct(bool $selective = false, ?string $placeholder = null)
    {
        $this->selective = $selective;
        $this->placeholder = $placeholder;
    }

    /**
     * @param bool    $selective   Whether to show the keyboard to specific users only. Targets: 1- users that are @mentioned in the text of the [Message](https://core.telegram.org/bots/api#message) object 2- if the bot's message is a reply to a message in the same chat and forum topic, sender of the original message.
     * @param ?string $placeholder The placeholder to be shown in the input field when the keyboard is active; 1-64 characters.
     */
    public static function make(bool $selective = false, ?string $placeholder = null): self
    {
        return new static($selective, $placeholder);
    }

    public static function fromMtproto(array $replyMarkup): static
    {
        return new static($replyMarkup['selective'] ?? false, $replyMarkup['placeholder'] ?? null);
    }

    /**
     * @throws KeyboardException
     */
    #[\Override]
    public function button(Button ...$button): static
    {
        throw new KeyboardException(\sprintf('%s cannot use %s', __CLASS__, __METHOD__));
    }

    #[\Override]
    public function toApi(): array
    {
        return array_filter_null([
            'force_reply' => true,
            'selective'   => $this->selective,
            'input_field_placeholder' => $this->placeholder // todo: add one time keyboard?
        ]);
    }

    #[\Override]
    public function toMtproto(): array
    {
        return array_filter_null([
            '_' => 'replyKeyboardForceReply',
            'single_use'  => $this->singleUse,
            'selective'   => $this->selective,
            'placeholder' => $this->placeholder
        ]);
    }

    #[\Override]
    public function jsonSerialize(): array
    {
        return $this->toApi();
    }

    /**
     * @internal
     */
    #[\Override]
    public function count(): int
    {
        return 0;
    }

    /**
     * @internal
     */
    #[\Override]
    public function getIterator(): \EmptyIterator
    {
        return new \EmptyIterator;
    }
}
