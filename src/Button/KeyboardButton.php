<?php declare(strict_types=1);

namespace Reymon\Type\Button;

use Reymon\Type\Button;
use Reymon\Type\Button\KeyboardButton\Location;
use Reymon\Type\Button\KeyboardButton\Phone;
use Reymon\Type\Button\KeyboardButton\Poll;
use Reymon\Type\Button\KeyboardButton\RequestBot;
use Reymon\Type\Button\KeyboardButton\RequestChannel;
use Reymon\Type\Button\KeyboardButton\RequestGroup;
use Reymon\Type\Button\KeyboardButton\RequestUsers;
use Reymon\Type\Button\KeyboardButton\Text;
use Reymon\Type\Button\KeyboardButton\Webapp;
use Reymon\Type\Chat\AdministratorRights;

abstract class KeyboardButton extends Button
{
    /**
     * create simple text keyboard.
     *
     * @param string $text    Label text on the button
     * @param Color  $color   Style of the button.
     * @param ?int   $emojiId Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public static function makeText(string $text, Color $color = Color::NONE, ?int $emojiId = null): Text
    {
        return new Text($text, $color, $emojiId);
    }

    /**
     * Create text button that open web app without requiring user information.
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
     * Create text button that request poll from user.
     *
     * @param string   $text    Label text on the button
     * @param PollType $type    Type of the poll, which is allowed to be created and sent when the corresponding button is pressed.
     * @param Color    $color   Style of the button.
     * @param ?int     $emojiId Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public static function makePoll(string $text, PollType $type = PollType::ALL, Color $color = Color::NONE, ?int $emojiId = null): Poll
    {
        return new Poll($text, $type, $color, $emojiId);
    }

    /**
     * Create text button that request location from user.
     *
     * @param string $text    Label text on the button
     * @param Color  $color   Style of the button.
     * @param ?int   $emojiId Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public static function makeLocation(string $text, Color $color = Color::NONE, ?int $emojiId = null): Location
    {
        return new Location($text, $color, $emojiId);
    }

    /**
     * Create text button that request contact info from user.
     *
     * @param string $text    Label text on the button
     * @param Color  $color   Style of the button.
     * @param ?int   $emojiId Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public static function makePhone(string $text, Color $color = Color::NONE, ?int $emojiId = null): Phone
    {
        return new Phone($text, $color, $emojiId);
    }

    /**
     * Create button the criteria used to request suitable users. The identifiers of the selected users will be shared with the bot when the corresponding button is pressed.
     *
     * @param string  $text     Label text on the button
     * @param int     $buttonId Signed 32-bit identifier of the request
     * @param ?bool   $bot      Whether to request bots or users, If not specified, no additional restrictions are applied.
     * @param ?bool   $premium  Whether to request premium or non-premium users. If not specified, no additional restrictions are applied.
     * @param bool    $name     Whether to request the users' first and last name
     * @param bool    $username Whether to request the users' username
     * @param bool    $photo    Whether to request the users' photo
     * @param int     $max      The maximum number of users to be selected; 1-10.
     * @param Color   $color    Style of the button.
     * @param ?int    $emojiId  Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public static function makeRequestUsers(string $text, int $buttonId, ?bool $bot = null, ?bool $premium = null, bool $name = false, bool $username = false, bool $photo = false, int $max = 1, Color $color = Color::NONE, ?int $emojiId = null): RequestUsers
    {
        return new RequestUsers($text, $buttonId, $bot, $premium, $name, $username, $photo, $max, $color, $emojiId);
    }

    /**
     * Create button the criteria used to request a suitable group/supergroup. The identifier of the selected chat will be shared with the bot when the corresponding button is pressed.
     *
     * @param string               $text            Label text on the button
     * @param int                  $buttonId        Signed 32-bit identifier of the request
     * @param ?bool                $creator         Whether to request a chat owned by the user.
     * @param ?bool                $hasUsername     Whether to request a supergroup or a channel with (or without) a username. If not specified, no additional restrictions are applied.
     * @param ?bool                $forum           Whether to request a forum (or non-forum) supergroup.
     * @param ?bool                $member          Whether to request a chat with the bot as a member. Otherwise, no additional restrictions are applied.
     * @param bool                 $name            Whether to request the chat's title
     * @param bool                 $username        Whether to request the chat's username
     * @param bool                 $photo           Whether to request the chat's photo
     * @param ?AdministratorRights $userAdminRights The required administrator rights of the user in the chat. If not specified, no additional restrictions are applied.
     * @param ?AdministratorRights $botAdminRights  The required administrator rights of the bot in the chat. If not specified, no additional restrictions are applied.
     * @param Color                $color           Style of the button.
     * @param ?int                 $emojiId         Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public static function makeRequestGroup(string $text, int $buttonId, ?bool $creator = null, ?bool $hasUsername = null, ?bool $forum = null, ?bool $member = null, bool $name = false, bool $username = false, bool $photo = false, ?AdministratorRights $userAdminRights = null, ?AdministratorRights $botAdminRights = null, Color $color = Color::NONE, ?int $emojiId = null): RequestGroup
    {
        return new RequestGroup($text, $buttonId, $creator, $hasUsername, $forum, $member, $name, $username, $photo, $userAdminRights, $botAdminRights, $color, $emojiId);
    }

    /**
     * Create button the criteria used to request a suitable channel. The identifier of the selected channel will be shared with the bot when the corresponding button is pressed.
     *
     * @param string               $text            Label text on the button
     * @param int                  $buttonId        Signed 32-bit identifier of the request
     * @param ?bool                $creator         Whether to request a chat owned by the user.
     * @param ?bool                $hasUsername     Whether to request a supergroup or a channel with (or without) a username. If not specified, no additional restrictions are applied.
     * @param ?bool                $member          Whether to request a chat with the bot as a member. Otherwise, no additional restrictions are applied.
     * @param bool                 $name            Whether to request the chat's title
     * @param bool                 $username        Whether to request the chat's username
     * @param bool                 $photo           Whether to request the chat's photo
     * @param ?AdministratorRights $userAdminRights The required administrator rights of the user in the chat. If not specified, no additional restrictions are applied.
     * @param ?AdministratorRights $botAdminRights  The required administrator rights of the bot in the chat. If not specified, no additional restrictions are applied.
     * @param Color                $color           Style of the button.
     * @param ?int                 $emojiId         Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public static function makeRequestChannel(string $text, int $buttonId, ?bool $creator = null, ?bool $hasUsername = null, ?bool $member = null, bool $name = false, bool $username = false, bool $photo = false, ?AdministratorRights $userAdminRights = null, ?AdministratorRights $botAdminRights = null, Color $color = Color::NONE, ?int $emojiId = null): RequestChannel
    {
        return new RequestChannel($text, $buttonId, $creator, $hasUsername, $member, $name, $username, $photo, $userAdminRights, $botAdminRights, $color, $emojiId);
    }

    /**
     * Create button for the creation of a managed bot. Information about the created bot will be shared with the bot using the update _managed_bot_ and a [Message](https://core.telegram.org/bots/api#message) with the field _managed_bot_created_.
     *
     * @param string  $text     Label text on the button
     * @param int     $buttonId Signed 32-bit identifier of the request
     * @param ?string $name     Suggested name for the bot
     * @param ?string $username Suggested username for the bot
     * @param Color   $color    Style of the button.
     * @param ?int    $emojiId  Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public static function makeRequestBot(string $text, int $buttonId, ?string $name = null, ?string $username = null, Color $color = Color::NONE, ?int $emojiId = null): RequestBot
    {
        return new RequestBot($text, $buttonId, $name, $username, $color, $emojiId);
    }
}
