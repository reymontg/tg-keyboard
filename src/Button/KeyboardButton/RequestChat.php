<?php declare(strict_types=1);

namespace Reymon\Type\Button\KeyboardButton;

use Reymon\Type\Button\Color;
use Reymon\Type\Chat\AdministratorRights;

abstract class RequestChat extends RequestPeer
{
    /**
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
    public function __construct(string $text, int $buttonId, protected ?bool $creator = null, protected ?bool $hasUsername = null, protected ?bool $member = null, bool $name = false, bool $username = false, bool $photo = false, protected ?AdministratorRights $userAdminRights = null, protected ?AdministratorRights $botAdminRights = null, Color $color = Color::NONE, ?int $emojiId = null)
    {
        parent::__construct($text, $buttonId, $name, $username, $photo, $color, $emojiId);
    }

    public function member(?bool $member = null): static|bool|null
    {
        return $this->resolve('member', $member);
    }

    public function clearMember(): static
    {
        $this->member = null;
        return $this;
    }

    public function creator(?bool $creator = null): static|bool|null
    {
        return $this->resolve('creator', $creator);
    }

    public function clearCreator(): static
    {
        $this->creator = null;
        return $this;
    }

    public function hasUsername(?bool $hasUsername = null): static|bool|null
    {
        return $this->resolve('hasUsername', $hasUsername);
    }

    public function clearHasUsername(): static
    {
        $this->hasUsername = null;
        return $this;
    }

    public function userAdminRights(?AdministratorRights $rights = null): static|AdministratorRights|null
    {
        return $this->resolve('userAdminRights', $rights);
    }

    public function clearUserAdminRights(): static
    {
        $this->userAdminRights = null;
        return $this;
    }

    public function botAdminRights(?AdministratorRights $rights = null): static|AdministratorRights|null
    {
        return $this->resolve('botAdminRights', $rights);
    }

    public function clearBotAdminRights(): static
    {
        $this->botAdminRights = null;
        return $this;
    }

    #[\Override]
    public function toApi(): array
    {
        return \array_merge(
            parent::toApi(),
            [
                'request_chat' => array_filter_null([
                    'request_id'        => $this->buttonId,
                    'request_title'     => $this->name,
                    'request_photo'     => $this->photo,
                    'request_username'  => $this->username,
                    'chat_has_username' => $this->hasUsername,
                    'chat_is_created'   => $this->creator,
                    'bot_is_member'     => $this->member,
                    'user_admin_rights' => $this->userAdminRights?->toApi(),
                    'bot_admin_rights'  => $this->botAdminRights?->toApi(),
                ])
            ],
        );
    }

    #[\Override]
    public function toMtproto(): array
    {
        return \array_merge_recursive(
            parent::toMtproto(),
            [
                'peer_type' => array_filter_null([
                    'creator'           => $this->creator,
                    'has_username'      => $this->hasUsername,
                    'bot_participant'   => $this->member,
                    'user_admin_rights' => $this->userAdminRights?->toMtproto(),
                    'bot_admin_rights'  => $this->botAdminRights?->toMtproto()
                ]),
        ]
        );
    }
}
