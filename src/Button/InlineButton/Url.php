<?php declare(strict_types=1);


namespace Reymon\Type\Button\InlineButton;

use Reymon\Type\Button\Color;
use Reymon\Type\Button\InlineButton;
use Reymon\Type\Button\Concerns\Url as ToolsUrl;

/**
 * Represents inline button with url.
 */
final class Url extends InlineButton
{
    use ToolsUrl;

    /**
     * @param string $text    Label text on the button
     * @param string $url     An HTTPS URL of a Web App to be opened with additional data as specified in [Initializing Web Apps](https://core.telegram.org/bots/webapps#initializing-mini-apps)
     * @param Color  $color   Style of the button.
     * @param ?int   $emojiId Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public function __construct(string $text, protected string $url, Color $color = Color::NONE, ?int $emojiId = null)
    {
        parent::__construct($text, $color, $emojiId);
    }

    /**
     * Create Inline button with url.
     *
     * @param string $text    Label text on the button
     * @param string $url     HTTP or tg:// URL to be opened when the button is pressed. Links `tg://user?id=<user_id>` can be used to mention a user by their ID without using a username, if this is allowed by their privacy settings.
     * @param Color  $color   Style of the button.
     * @param ?int   $emojiId Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public static function make(string $text, string $url, Color $color = Color::NONE, ?int $emojiId = null): self
    {
        return new static($text, $url, $color, $emojiId);
    }

    #[\Override]
    public function toApi(): array
    {
        return \array_merge(
            parent::toApi(),
            ['url' => $this->url],
        );
    }

    #[\Override]
    public function toMtproto(): array
    {
        return \array_merge(
            parent::toMtproto(),
            ['_' => 'keyboardButtonUrl', 'url' => $this->url],
        );
    }
}
