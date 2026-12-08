<?php declare(strict_types=1);

namespace Reymon\Type\Keyboard;

use Reymon\Type\Button\Color;
use Reymon\Type\Button\InlineButton;
use Reymon\Type\Keyboard;

/**
 * Represents an inline keyboard that appears right next to the message it belongs to.
 *
 * @template TButton of InlineButton
 */
final class KeyboardInline extends Keyboard
{
    public static function make(): self
    {
        return new self;
    }

    /**
     * Create inline button with callback data.
     *
     * @param string $text     Label text on the button
     * @param string $callback Data to be sent in a callback query to the bot when button is pressed, 1-64 bytes
     * @param Color  $color    Style of the button.
     * @param ?int   $emojiId  Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public function callback(string $text, string $callback, Color $color = Color::NONE, ?int $emojiId = null): self
    {
        return $this->button(InlineButton::makeCallback($text, $callback, $color, $emojiId));
    }

    /**
     * Create inline buttons with callback data.
     */
    public function callbacks(array ... $rows): self
    {
        \array_walk($rows, function ($row) {
            \array_map($this->callback(...), \array_keys($row), $row);
            $this->row();
        });
        return $this;
    }

    /**
     * Create inline button that copies specified text to the clipboard.
     *
     * @param string $text     Label text on the button
     * @param string $copyText The text to be copied to the clipboard; 1-256 characters
     * @param Color  $color    Style of the button.
     * @param ?int   $emojiId  Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public function copyText(string $text, string $copyText, Color $color = Color::NONE, ?int $emojiId = null): self
    {
        return $this->button(InlineButton::makeCopyText($text, $copyText, $color, $emojiId));
    }

    /**
     * Create Inline button with url.
     *
     * @param string $text    Label text on the button
     * @param string $url     HTTP or tg:// URL to be opened when the button is pressed. Links `tg://user?id=<user_id>` can be used to mention a user by their ID without using a username, if this is allowed by their privacy settings.
     * @param Color  $color   Style of the button.
     * @param ?int   $emojiId Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public function url(string $text, string $url, Color $color = Color::NONE, ?int $emojiId = null): self
    {
        return $this->button(InlineButton::makeUrl($text, $url, $color, $emojiId));
    }

    /**
     * Create Inline buttons with url.
     */
    public function urls(array ... $rows): self
    {
        \array_walk($rows, function ($row) {
            \array_map($this->url(...), \array_keys($row), $row);
            $this->row();
        });
        return $this;
    }

    /**
     * Create Inline webapp button.
     *
     * @param string $text    Label text on the button
     * @param string $url     An HTTPS URL of a Web App to be opened with additional data as specified in [Initializing Web Apps](https://core.telegram.org/bots/webapps#initializing-mini-apps)
     * @param Color  $color   Style of the button.
     * @param ?int   $emojiId Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public function webapp(string $text, string $url, Color $color = Color::NONE, ?int $emojiId = null): self
    {
        return $this->button(InlineButton::makeWebApp($text, $url, $color, $emojiId));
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
    public function loginUrl(string $text, string $url, ?string $forwardText = null, ?string $username = null, bool $writeAccess = false, Color $color = Color::NONE, ?int $emojiId = null): self
    {
        return $this->button(InlineButton::makeLoginUrl($text, $url, $forwardText, $username, $writeAccess, $color, $emojiId));
    }

    /**
     * Create game button for your inline game.
     *
     * @param string $text    Label text on the button
     * @param Color  $color   Style of the button.
     * @param ?int   $emojiId Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public function game(string $text, Color $color = Color::NONE, ?int $emojiId = null): self
    {
        return $this->button(InlineButton::makeGame($text, $color, $emojiId));
    }

    /**
     * Create a buy button for your inline buy request(similar to webapps).
     *
     * @param string $text    Label text on the button
     * @param Color  $color   Style of the button.
     * @param ?int   $emojiId Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public function buy(string $text, Color $color = Color::NONE, ?int $emojiId = null): self
    {
        return $this->button(InlineButton::makeBuy($text, $color, $emojiId));
    }

    /**
     * Create inline button that switches the current user to inline mode in a chat.
     *
     * @param string $text    Label text on the button
     * @param string $query   Data to be sent in a [callback query](https://core.telegram.org/bots/api#callbackquery) to the bot when button is pressed, 1-64 bytes
     * @param Color  $color   Style of the button.
     * @param ?int   $emojiId Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public function switchInline(string $text, string $query, Color $color = Color::NONE, ?int $emojiId = null): self
    {
        return $this->button(InlineButton::makeSwitchInline($text, $query, $color, $emojiId));
    }

    /**
     * Create inline buttons that switches the current user to inline mode in a chat.
     */
    public function switchInlines(array ... $rows): self
    {
        \array_walk($rows, function ($row) {
            \array_map($this->switchInline(...), \array_keys($row), $row);
            $this->row();
        });
        return $this;
    }

    /**
     * Create inline button will insert the bot's username and the specified inline query in the current chat's input field. May be empty, in which case only the bot's username will be inserted.
     *
     * @param string $text    Label text on the button
     * @param string $query   Data to be sent in a [callback query](https://core.telegram.org/bots/api#callbackquery) to the bot when button is pressed, 1-64 bytes
     * @param Color  $color   Style of the button.
     * @param ?int   $emojiId Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public function switchInlineCurrent(string $text, string $query, Color $color = Color::NONE, ?int $emojiId = null): self
    {
        return $this->button(InlineButton::makeSwitchInlineCurrent($text, $query, $color, $emojiId));
    }

    public function switchInlinesCurrent(array ... $rows): self
    {
        \array_walk($rows, function ($row) {
            \array_map($this->switchInlineCurrent(...), \array_keys($row), $row);
            $this->row();
        });
        return $this;
    }

    /**
     * Create an inline button that switches the current user to inline mode in a chosen chat, with an optional default inline query.
     *
     * @param string    $text          Label text on the button
     * @param string    $query         The default inline query to be inserted in the input field. If left empty, only the bot's username will be inserted
     * @param Color     $color         Style of the button.
     * @param ?int      $emojiId       Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     * @param bool      $allowUsers    Whether private chats with users can be chosen
     * @param bool|null $allowBots     Whether private chats with bots can be chosen
     * @param bool|null $allowGroups   Whether group and supergroup chats can be chosen
     * @param bool|null $allowChannels Whether channel chats can be chosen
     */
    public function switchInlineFilter(string $text, string $query = '', Color $color = Color::NONE, ?int $emojiId = null, bool $allowUsers = true, ?bool $allowBots = null, ?bool $allowGroups = null, ?bool $allowChannels = null): self
    {
        return $this->button(InlineButton::makeSwitchInlineFilter($text, $query, $color, $emojiId, $allowUsers, $allowBots, $allowGroups, $allowChannels));
    }

    #[\Override]
    public function toApi(): array
    {
        return ['inline_keyboard' => parent::toApi()];
    }

    #[\Override]
    public function toMtproto(): array
    {
        return [
            '_' => 'replyInlineMarkup',
            'rows' => parent::toMtproto(),
        ];
    }

    #[\Override]
    public function jsonSerialize(): array
    {
        return $this->toApi();
    }
}
