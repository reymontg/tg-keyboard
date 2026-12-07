<?php declare(strict_types=1);

namespace Reymon\Type\Button\InlineButton;

use Reymon\Type\Button\Color;

/**
 * Represents an inline button that switches the current user to inline mode in a chosen chat, with an optional default inline query.
 */
final class SwitchInlineFilter extends SwitchInline
{
    /**
     * @param string    $text          Label text on the button
     * @param string    $query         The default inline query to be inserted in the input field. If left empty, only the bot's username will be inserted
     * @param Color     $color         Style of the button.
     * @param ?int      $emojiId       Unique identifier of the custom emoji shown before the text of the button. Can only be used by bots that purchased additional usernames on [Fragment](https://fragment.com/) or in the messages directly sent by the bot to private, group and supergroup chats if the owner of the bot has a Telegram Premium subscription.
     * @param bool      $allowUsers    Whether private chats with users can be chosen
     * @param bool|null $allowBots     Whether private chats with bots can be chosen
     * @param bool|null $allowGroups   Whether group and supergroup chats can be chosen
     * @param bool|null $allowChannels Whether channel chats can be chosen
     */
    public function __construct(string $text, string $query = '', protected bool $allowUsers = true, protected ?bool $allowBots = null, protected ?bool $allowGroups = null, protected ?bool $allowChannels = null, Color $color = Color::NONE, ?int $emojiId = null)
    {
        parent::__construct($text, $query, $color, $emojiId);
    }

    public function allowUsers(?bool $allow = null): static|bool
    {
        return $this->resolve('allowUsers', $allow);
    }

    public function allowBots(?bool $allow = null): static|bool
    {
        return $this->resolve('allowBots', $allow);
    }

    public function allowGroups(?bool $allow = null): static|bool
    {
        return $this->resolve('allowBots', $allow);
    }

    public function allowChannels(?bool $allow = null): static|bool
    {
        return $this->resolve('allowChannels', $allow);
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
    public static function make(string $text, string $query = '', Color $color = Color::NONE, ?int $emojiId = null, bool $allowUsers = true, ?bool $allowBots = null, ?bool $allowGroups = null, ?bool $allowChannels = null): static
    {
        return new static($text, $query, $allowUsers, $allowBots, $allowGroups, $allowChannels, $color, $emojiId);
    }

    #[\Override]
    public function toApi(): array
    {
        return [
            'text' => $this->text,
            'switch_inline_query_chosen_chat' => array_filter_null([
                'query' => $this->query,
                'allow_user_chats'    => $this->allowUsers,
                'allow_bot_chats'     => $this->allowBots,
                'allow_group_chats'   => $this->allowGroups,
                'allow_channel_chats' => $this->allowChannels,
            ])
        ];
    }

    #[\Override]
    public function toMtproto(): array
    {
        $filter = [];

        if ($this->allowUsers) {
            $filter[] = ['_' => 'inlineQueryPeerTypePM'];
        }
        if ($this->allowBots) {
            $filter[] = ['_' => 'inlineQueryPeerTypeBotPM'];
        }
        if ($this->allowGroups) {
            $filter[] = ['_' => 'inlineQueryPeerTypeChat'];
            $filter[] = ['_' => 'inlineQueryPeerTypeMegagroup'];
        }
        if ($this->allowChannels) {
            $filter[] = ['_' => 'inlineQueryPeerTypeBroadcast'];
        }

        return \array_merge(
            parent::toMtproto(),
            ['_' => 'keyboardButtonSwitchInline', 'query' => $this->query, 'peer_types' => $filter],
        );
    }
}
