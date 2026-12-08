<?php declare(strict_types=1);

namespace Reymon\Type\Button;

use Reymon\Type\Button;
use Reymon\Type\Button\InlineButton\Buy;
use Reymon\Type\Button\InlineButton\Callback;
use Reymon\Type\Button\InlineButton\CopyText;
use Reymon\Type\Button\InlineButton\Game;
use Reymon\Type\Button\InlineButton\LoginUrl;
use Reymon\Type\Button\InlineButton\SwitchInline;
use Reymon\Type\Button\InlineButton\SwitchInlineCurrent;
use Reymon\Type\Button\InlineButton\SwitchInlineFilter;
use Reymon\Type\Button\InlineButton\Url;
use Reymon\Type\Button\InlineButton\Webapp;

abstract class InlineButton extends Button
{
    /**
     * Create inline button with callback data.
     *
     * @param string $text     Label text on the button
     * @param string $callback Data to be sent in a callback query to the bot when button is pressed, 1-64 bytes
     * @param Color  $color    Style of the button.
     * @param ?int   $emojiId  Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public static function makeCallback(string $text, string $callback, Color $color = Color::NONE, ?int $emojiId = null): Callback
    {
        return new Callback($text, $callback, $color, $emojiId);
    }

    /**
     * Create inline button that copies specified text to the clipboard.
     *
     * @param string $text     Label text on the button
     * @param string $copyText The text to be copied to the clipboard; 1-256 characters
     * @param Color  $color    Style of the button.
     * @param ?int   $emojiId  Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public static function makeCopyText(string $text, string $copyText, Color $color = Color::NONE, ?int $emojiId = null): CopyText
    {
        return new CopyText($text, $copyText, $color, $emojiId);
    }

    /**
     * Create Inline button with url.
     *
     * @param string $text    Label text on the button
     * @param string $url     HTTP or tg:// URL to be opened when the button is pressed. Links `tg://user?id=<user_id>` can be used to mention a user by their ID without using a username, if this is allowed by their privacy settings.
     * @param Color  $color   Style of the button.
     * @param ?int   $emojiId Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public static function makeUrl(string $text, string $url, Color $color = Color::NONE, ?int $emojiId = null): Url
    {
        return new Url($text, $url, $color, $emojiId);
    }

    /**
     * Create Inline webapp button.
     *
     * @param string $text    Label text on the button
     * @param string $url     An HTTPS URL of a Web App to be opened with additional data as specified in [Initializing Web Apps](https://core.telegram.org/bots/webapps#initializing-mini-apps)
     * @param Color  $color   Style of the button.
     * @param ?int   $emojiId Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public static function makeWebapp(string $text, string $url, Color $color = Color::NONE, ?int $emojiId = null): Webapp
    {
        return new Webapp($text, $url, $color, $emojiId);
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
    public static function makeLoginUrl(string $text, string $url, ?string $forwardText = null, ?string $username = null, bool $writeAccess = false, Color $color = Color::NONE, ?int $emojiId = null): LoginUrl
    {
        return new LoginUrl($text, $url, $forwardText, $username, $writeAccess, $color, $emojiId);
    }

    /**
     * Create game button for your inline game.
     *
     * @param string $text    Label text on the button
     * @param Color  $color   Style of the button.
     * @param ?int   $emojiId Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public static function makeGame(string $text, Color $color = Color::NONE, ?int $emojiId = null): Game
    {
        return new Game($text, $color, $emojiId);
    }

    /**
     * Create a buy button for your inline buy request(similar to webapps).
     *
     * @param string $text    Label text on the button
     * @param Color  $color   Style of the button.
     * @param ?int   $emojiId Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public static function makeBuy(string $text, Color $color = Color::NONE, ?int $emojiId = null): Buy
    {
        return new Buy($text, $color, $emojiId);
    }
    /**
     * Create inline button that switches the current user to inline mode in a chat.
     *
     * @param string $text    Label text on the button
     * @param string $query   Data to be sent in a [callback query](https://core.telegram.org/bots/api#callbackquery) to the bot when button is pressed, 1-64 bytes
     * @param Color  $color   Style of the button.
     * @param ?int   $emojiId Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public static function makeSwitchInline(string $text, string $query, Color $color = Color::NONE, ?int $emojiId = null): SwitchInline
    {
        return new SwitchInline($text, $query, $color, $emojiId);
    }

    /**
     * Create inline button will insert the bot's username and the specified inline query in the current chat's input field. May be empty, in which case only the bot's username will be inserted.
     *
     * @param string $text    Label text on the button
     * @param string $query   Data to be sent in a [callback query](https://core.telegram.org/bots/api#callbackquery) to the bot when button is pressed, 1-64 bytes
     * @param Color  $color   Style of the button.
     * @param ?int   $emojiId Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public static function makeSwitchInlineCurrent(string $text, string $query, Color $color = Color::NONE, ?int $emojiId = null): SwitchInlineCurrent
    {
        return new SwitchInlineCurrent($text, $query, $color, $emojiId);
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
    public static function makeSwitchInlineFilter(string $text, string $query = '', Color $color = Color::NONE, ?int $emojiId = null, bool $allowUsers = true, ?bool $allowBots = null, ?bool $allowGroups = null, ?bool $allowChannels = null): SwitchInlineFilter
    {
        return new SwitchInlineFilter($text, $query, $allowUsers, $allowBots, $allowGroups, $allowChannels, $color, $emojiId);
    }
}
