<?php declare(strict_types=1);

namespace Reymon\Type\Button\KeyboardButton;

use Reymon\Type\Button\Color;
use Reymon\Type\Button\Concerns\Url;
use Reymon\Type\Button\KeyboardButton;

/**
 * Represents text button that open web app without requiring user information.
 */
final class Webapp extends KeyboardButton
{
    use Url;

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
     * Create text button that open web app without requiring user information.
     *
     * @param string $text    Label text on the button
     * @param string $url     An HTTPS URL of a Web App to be opened with additional data as specified in [Initializing Web Apps](https://core.telegram.org/bots/webapps#initializing-mini-apps)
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
            ['web_app' => ['url' => $this->url]],
        );
    }

    #[\Override]
    public function toMtproto(): array
    {
        return \array_merge(
            parent::toMtproto(),
            ['_' => 'keyboardButtonSimpleWebView', 'url' => $this->url],
        );
    }
}
