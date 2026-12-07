<?php declare(strict_types=1);

namespace Reymon\Type\Keyboard;

use Reymon\Exception\KeyboardException;
use Reymon\Type\Button;
use Reymon\Type\Keyboard;
use Reymon\Type\Keyboard\Concerns\Selective;

/**
 * Requests clients to remove the custom keyboard (user will not be able to summon this keyboard; if you want to hide the keyboard from sight but keep it accessible, use one_time_keyboard.
 */
final class KeyboardHide extends Keyboard
{
    use Selective;

    /**
     * @param bool $selective Whether to show the keyboard to specific users only. Targets: 1- users that are @mentioned in the text of the [Message](https://core.telegram.org/bots/api#message) object 2- if the bot's message is a reply to a message in the same chat and forum topic, sender of the original message.
     */
    public function __construct(bool $selective = false)
    {
        $this->selective = $selective;
    }

    /**
     * @param bool $selective Whether to show the keyboard to specific users only. Targets: 1- users that are @mentioned in the text of the [Message](https://core.telegram.org/bots/api#message) object 2- if the bot's message is a reply to a message in the same chat and forum topic, sender of the original message.
     */
    public static function make(bool $selective = false): self
    {
        return new static($selective);
    }

    public static function fromMtproto(array $replyMarkup): ?static
    {
        return new static($replyMarkup['selective'] ?? false);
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
        return [
            'remove_keyboard' => true,
            'selective' => $this->selective,
        ];
    }

    #[\Override]
    public function toMtproto(): array
    {
        return [
            '_' => 'replyKeyboardHide',
            'selective' => $this->selective,
        ];
    }

    /**
     * @internal
     */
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
