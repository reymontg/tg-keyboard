<?php declare(strict_types=1);

namespace Reymon\Type\Button\InlineButton;

use Reymon\Type\Button\Color;
use Reymon\Type\Button\Concerns\Url;
use Reymon\Type\Button\InlineButton;

/**
 * Represents inline button for login.
 */
final class LoginUrl extends InlineButton
{
    use Url;

    /**
     * @param string  $text        Label text on the button
     * @param string  $url         An HTTPS URL used to automatically authorize the user
     * @param ?string $forwardText New text of the button in forwarded messages
     * @param ?string $username    Username of a bot, which will be used for user authorization.
     * @param bool    $access      Whether to request the permission for your bot to send messages to the user
     * @param Color   $color       Style of the button.
     * @param ?int    $emojiId     Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public function __construct(string $text, protected string $url, protected ?string $forwardText = null, protected ?string $username = null, protected bool $access = false, Color $color = Color::NONE, ?int $emojiId = null)
    {
        parent::__construct($text, $color, $emojiId);
    }

    public function forwardText(?string $text = null): static|string|null
    {
        return $this->resolve('forwardText', $text);
    }

    public function clearForwardText(): static
    {
        $this->forwardText = null;
        return $this;
    }

    public function username(?string $username = null): static|string|null
    {
        return $this->resolve('username', $username);
    }

    public function clearUsername(): static
    {
        $this->username = null;
        return $this;
    }

    public function writeAccess(?bool $access = null): static|bool
    {
        return $this->resolve('access', $access);
    }

    /**
     * Create inline button for login.
     *
     * @param string  $text        Label text on the button
     * @param string  $url         An HTTPS URL used to automatically authorize the user
     * @param ?string $forwardText New text of the button in forwarded messages
     * @param ?string $username    Username of a bot, which will be used for user authorization.
     * @param bool    $writeAccess Whether to request the permission for your bot to send messages to the user
     * @param Color   $color       Style of the button.
     * @param ?int    $emojiId     Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public static function make(string $text, string $url, ?string $forwardText = null, ?string $username = null, bool $writeAccess = false, Color $color = Color::NONE, ?int $emojiId = null): static
    {
        return new static($text, $url, $forwardText, $username, $writeAccess, $color, $emojiId);
    }

    #[\Override]
    public function toApi(): array
    {
        return \array_merge(
            parent::toApi(),
            [
                'login_url' => array_filter_null([
                    'url' => $this->url,
                    'forward_text' => $this->forwardText,
                    'bot_username' => $this->username,
                    'request_write_access' => $this->access,
                ]),
            ],
        );
    }

    #[\Override]
    public function toMtproto(): array
    {
        return \array_merge(
            parent::toMtproto(),
            [
                '_' => 'inputKeyboardButtonUrlAuth',
                'url' => $this->url,
                'bot' => $this->username,
                'fwd_text' => $this->forwardText,
                'request_write_access' => $this->access,
            ],
        );
    }
}
