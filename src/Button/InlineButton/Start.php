<?php declare(strict_types=1);

namespace Reymon\Type\Button\InlineButton;

use Reymon\Type\Button\Color;
use Reymon\Type\Button\InlineButton;

/**
 * Represents button to be shown above inline query results.
 */
final class Start extends InlineButton
{
    /**
     * @param string $text      Label text on the button
     * @param string $parameter [Deep-linking](https://core.telegram.org/bots/features#deep-linking) parameter for the /start message sent to the bot when a user presses the button. 1-64 characters, only A-Z, a-z, 0-9, _ and - are allowed.
     * @param Color  $color     Style of the button.
     * @param ?int   $emojiId   Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public function __construct(string $text, protected string $parameter, Color $color = Color::NONE, ?int $emojiId = null)
    {
        parent::__construct($text, $color, $emojiId);
    }

    public function parameter(?string $parameter = null): static|string
    {
        return $this->resolve('parameter', $parameter);
    }

    /**
     * Create Button to be shown above inline query results.
     *
     * @param string $text      Label text on the button
     * @param string $parameter [Deep-linking](https://core.telegram.org/bots/features#deep-linking) parameter for the /start message sent to the bot when a user presses the button. 1-64 characters, only A-Z, a-z, 0-9, _ and - are allowed.
     * @param Color  $color     Style of the button.
     * @param ?int   $emojiId   Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public static function make(string $text, string $parameter, Color $color = Color::NONE, ?int $emojiId = null): static
    {
        return new static($text, $parameter, $color, $emojiId);
    }

    #[\Override]
    public function toApi(): array
    {
        return \array_merge(
            parent::toApi(),
            ['start_parameter' => $this->parameter],
        );
    }

    #[\Override]
    public function toMtproto(): array
    {
        return \array_merge(
            parent::toMtproto(),
            ['_' => 'inlineBotSwitchPM', 'start_param' => $this->parameter],
        );
    }
}
