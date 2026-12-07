<?php declare(strict_types=1);

namespace Reymon\Type\Button\KeyboardButton;

use Reymon\Type\Button\Color;

/**
 * Represents button for the creation of a managed bot. Information about the created bot will be shared with the bot using the update _managed_bot_ and a [Message](https://core.telegram.org/bots/api#message) with the field _managed_bot_created_.
 */
final class RequestBot extends RequestButton
{
    /**
     * @param string  $text     Label text on the button
     * @param int     $buttonId Signed 32-bit identifier of the request
     * @param ?string $name     Suggested name for the bot
     * @param ?string $username Suggested username for the bot
     * @param Color   $color    Style of the button.
     * @param ?int    $emojiId  Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public function __construct(string $text, int $buttonId, protected ?string $name = null, protected ?string $username = null, Color $color = Color::NONE, ?int $emojiId = null)
    {
        parent::__construct($text, $buttonId, $color, $emojiId);
    }

    public function name(?string $name = null): self|string|null
    {
        return $this->resolve('name', $name);
    }

    public function clearName(): static
    {
        $this->name = null;
        return $this;
    }

    public function username(?string $username = null): self|string|null
    {
        return $this->resolve('username', $username);
    }

    public function clearUsername(): static
    {
        $this->username = null;
        return $this;
    }

    public static function make(string $text, int $buttonId, ?string $name = null, ?string $username = null, Color $color = Color::NONE, ?int $emojiId = null): self
    {
        return new static($text, $buttonId, $name, $username, $color, $emojiId);
    }

    #[\Override]
    public function toApi(): array
    {
        return \array_merge(parent::toApi(), [
            'request_managed_bot' => array_filter_null([
                'request_id'     => $this->buttonId,
                'suggested_name' => $this->name,
                'suggested_username' => $this->username,
            ])
        ]);
    }

    #[\Override]
    public function toMtproto(): array
    {
        return \array_merge(parent::toMtproto(), [
            '_' => 'inputKeyboardButtonRequest',
            'button_id' => $this->buttonId,
            'peer_type' => array_filter_null([
                '_' => 'requestPeerTypeCreateBot',
                'bot_managed'    => true, // todo check more
                'suggested_name' => $this->name,
                'suggested_username' => $this->username,
            ])
        ]);
    }
}
