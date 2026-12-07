<?php declare(strict_types=1);

namespace Reymon\Type\Button\KeyboardButton;

use Reymon\Type\Button\Color;

/**
 * Represents button the criteria used to request suitable users. The identifiers of the selected users will be shared with the bot when the corresponding button is pressed.
 */
final class RequestUsers extends RequestPeer
{
    /**
     * @param string  $text        Label text on the button
     * @param int     $buttonId    Signed 32-bit identifier of the request
     * @param ?bool   $bot         Whether to request bots or users, If not specified, no additional restrictions are applied.
     * @param ?bool   $premium     Whether to request premium or non-premium users. If not specified, no additional restrictions are applied.
     * @param bool    $name        Whether to request the users' first and last name
     * @param bool    $username    Whether to request the users' username
     * @param bool    $photo       Whether to request the users' photo
     * @param int     $maxQuantity The maximum number of users to be selected; 1-10.
     * @param Color   $color       Style of the button.
     * @param ?int    $emojiId     Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public function __construct(string $text, int $buttonId, protected ?bool $bot = null, protected ?bool $premium = null, bool $name = false, bool $username = false, bool $photo = false, protected int $maxQuantity = 1, Color $color = Color::NONE, ?int $emojiId = null)
    {
        parent::__construct($text, $buttonId, $name, $username, $photo, $color, $emojiId);
    }

    public function bot(?bool $bot = null): static|bool|null
    {
        return $this->resolve('bot', $bot);
    }

    public function clearBot(): static
    {
        $this->bot = null;
        return $this;
    }

    public function premium(?bool $premium = null): static|bool|null
    {
        return $this->resolve('premium', $premium);
    }

    public function clearPremium(): static
    {
        $this->premium = null;
        return $this;
    }

    public function quantity(?int $maxQuantity = null): self|int
    {
        return $this->resolve('maxQuantity', $maxQuantity);
    }

    /**
     * Create button the criteria used to request suitable users. The identifiers of the selected users will be shared with the bot when the corresponding button is pressed.
     *
     * @param string  $text        Label text on the button
     * @param int     $buttonId    Signed 32-bit identifier of the request
     * @param ?bool   $bot         Whether to request bots or users, If not specified, no additional restrictions are applied.
     * @param ?bool   $premium     Whether to request premium or non-premium users. If not specified, no additional restrictions are applied.
     * @param bool    $name        Whether to request the users' first and last name
     * @param bool    $username    Whether to request the users' username
     * @param bool    $photo       Whether to request the users' photo
     * @param int     $maxQuantity The maximum number of users to be selected; 1-10.
     * @param Color   $color       Style of the button.
     * @param ?int    $emojiId     Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public static function make(string $text, $buttonId, ?bool $bot = null, ?bool $premium = null, bool $name = false, bool $username = false, bool $photo = false, int $maxQuantity = 1, Color $color = Color::NONE, ?int $emojiId = null): self
    {
        return new static($text, $buttonId, $bot, $premium, $name, $username, $photo, $maxQuantity, $color, $emojiId);
    }

    #[\Override]
    public function toApi(): array
    {
        return \array_merge(parent::toApi(), ['request_users' => array_filter_null([
                'request_id'       => $this->buttonId,
                'request_name'     => $this->name,
                'request_photo'    => $this->photo,
                'request_username' => $this->username,
                'user_is_bot'      => $this->bot,
                'user_is_premium'  => $this->premium,
                'max_quantity'     => $this->maxQuantity,
            ])
        ]);
    }

    #[\Override]
    public function toMtproto(): array
    {
        return \array_merge_recursive(parent::toMtproto(), [
            'max_quantity' => $this->maxQuantity,
            'peer_type' => array_filter_null([
                '_' => 'requestPeerTypeUser',
                'bot'     => $this->bot,
                'premium' => $this->premium,
            ])
        ]);
    }
}
