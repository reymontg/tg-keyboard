<?php declare(strict_types=1);

namespace Reymon\Type\Keyboard\Concerns;

/**
 * @internal
 */
trait Selective
{
    private bool $selective = false;

    /**
     * Whether to show the keyboard to specific users only. Targets: 1- users that are @mentioned in the text of the [Message](https://core.telegram.org/bots/api#message) object 2- if the bot's message is a reply to a message in the same chat and forum topic, sender of the original message.
     */
    public function selective(bool $selective = true): self
    {
        $this->selective = $selective;
        return $this;
    }
}
