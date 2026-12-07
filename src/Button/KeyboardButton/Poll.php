<?php declare(strict_types=1);

namespace Reymon\Type\Button\KeyboardButton;

use Reymon\Type\Button\Color;
use Reymon\Type\Button\KeyboardButton;
use Reymon\Type\Button\PollType;

/**
 * Represents text button that request poll from user.
 */
final class Poll extends KeyboardButton
{
    /**
     * @param string $text    Label text on the button
     * @param Color  $color   Style of the button.
     * @param ?int   $emojiId Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public function __construct(string $text, protected PollType $type = PollType::ALL, Color $color = Color::NONE, ?int $emojiId = null)
    {
        parent::__construct($text, $color, $emojiId);
    }

    public function type(?PollType $type = null): self|PollType
    {
        return $this->resolve('type', $type);
    }

    /**
     * Create text button that request poll from user.
     *
     * @param string   $text    Label text on the button
     * @param PollType $type    Type of a poll, which is allowed to be created and sent when the corresponding button is pressed.
     * @param Color    $color   Style of the button.
     * @param ?int     $emojiId Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     */
    public static function make(string $text, PollType $type = PollType::ALL, Color $color = Color::NONE, ?int $emojiId = null): self
    {
        return new static($text, $type, $color, $emojiId);
    }

    #[\Override]
    public function toApi(): array
    {
        return \array_merge(
            parent::toApi(),
            ['request_poll' => $this->type->toApi()],
        );
    }

    #[\Override]
    public function toMtproto(): array
    {
        $data = ['_' => 'keyboardButtonRequestPoll'];

        if ($this->type === PollType::QUIZ) {
            $data['quiz'] = true;
        }

        return \array_merge(
            parent::toMtproto(),
            $data,
        );
    }
}
