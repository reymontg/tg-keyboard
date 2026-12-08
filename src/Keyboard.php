<?php declare(strict_types=1);

namespace Reymon\Type;

use Reymon\Mtproto\Type;
use Reymon\Type\Button\Color;
use Reymon\Type\Button\InlineButton;
use Reymon\Type\Button\KeyboardButton;
use Reymon\Type\Button\KeyboardButton\RequestBot;
use Reymon\Type\Button\PollType;
use Reymon\Type\Chat\AdministratorRights;
use Reymon\Type\Keyboard\KeyboardForceReply;
use Reymon\Type\Keyboard\KeyboardHide;
use Reymon\Type\Keyboard\KeyboardInline;
use Reymon\Type\Keyboard\KeyboardMarkup;

/**
 * @template TButton
 * @implements \IteratorAggregate<array<TButton>>
 */
abstract class Keyboard implements Type, \IteratorAggregate, \Countable
{
    private int $index = 0;

    /**
     * @var list<list<Button>>
     */
    private array $rows = [];

    /**
     * Add button(s) to keyboard.
     */
    public function button(Button ...$button): static
    {
        $row = &$this->rows[$this->index];
        $row = \array_merge($row ?? [], $button);
        return $this;
    }

    /**
     * Apply the callback if the given "value" is (or resolves to) truthy.
     *
     * @param \Closure(static)|null $callback
     * @param \Closure(static)|null $default
     */
    public function when($value, ?\Closure $callback = null, ?\Closure $default = null): static
    {
        $callback ??= static fn ($k) => null;
        $default  ??= static fn ($k) => null;

        if ($value) {
            $callback($this);
        } elseif ($default) {
            $default($this);
        }

        return $this;
    }

    public function whenButton($value, Button $button, ?Button $default = null, bool $row = false): static
    {
        $default = $default ? [$default]: [];

        $this->when(
            $value,
            static fn ($k) => $k->button($button),
            static fn ($k) => $k->button(...$default),
        );

        return $row ? $this->row() : $this;
    }

    /**
     * To add a button by it coordinates to keyboard (Note that coordinates start from 0 look like arrays indexes).
     */
    public function addToCoordinates(int $row, int $column, Button ...$button): static
    {
        \array_splice($this->rows[$row], $column, 0, $button);
        return $this;
    }

    /**
     * To replace a button by it coordinates to keyboard (Note that coordinates start from 0 look like arrays indexes).
     *
     * @throws \OutOfBoundsException
     */
    public function replaceIntoCoordinates(int $row, int $column, Button ...$button): static
    {
        if (\array_key_exists($row, $this->rows) && \array_key_exists($column, $this->rows[$row])) {
            \array_splice($this->rows[$row], $column, \count($button), $button);
            return $this;
        }
        throw new \OutOfBoundsException("Coordinate $row:$column doesn't exists");
    }

    /**
     * To remove button by it coordinates to keyboard (Note that coordinates start from 0 look like arrays indexes).
     *
     * @throws \OutOfBoundsException
     */
    public function removeFromCoordinates(int $row, int $column, int $count = 1): static
    {
        if (\array_key_exists($row, $this->rows) && \array_key_exists($column, $this->rows[$row])) {
            \array_splice($this->rows[$row], $column, $count);
            $currentRow = $this->rows[$row];
            if (\count($currentRow) == 0) {
                \array_splice($this->rows, $row, 1);
            }
            return $this;
        }
        throw new \OutOfBoundsException("Coordinate $row:$column doesn't exists");
    }

    /**
     * Remove the last button from keyboard.
     *
     * @throws \RangeException
     */
    public function remove(): static
    {
        $rows = $this->rows();

        if ($rows === []) {
            throw new \RangeException("Keyboard array is empty");
        }

        $endRowIndex = \array_key_last($rows);
        $endRow = $this->rows[$endRowIndex];

        if ($endRow === []) {
            unset($this->rows[$endRowIndex]);
            return $this;
        }

        $endButtonIndex = \array_key_last($endRow);
        unset($this->rows[$endRowIndex][$endButtonIndex]);

        if ($this->rows[$endRowIndex] === []) {
            unset($this->rows[$endRowIndex]);
        }

        return $this;
    }

    /**
     * Add a new raw with specified button ( pass null to only add new row).
     */
    public function row(?Button ...$button): static
    {
        $row = &$this->rows[$this->index];

        if (!empty($row)) {
            $this->rows[]= [];
            $this->index++;
        }

        if (!empty($button)) {
            $this->button(... $button);
            $this->row();
        }

        return $this;
    }

    /**
     * Add specified buttons to keyboard (each button will add to new row).
     */
    public function stack(?Button ...$button): static
    {
        \array_map($this->row(...), $button);
        return $this;
    }

    /**
     * Convert Telegram api keyboard.
     *
     * @return KeyboardInline|KeyboardHide|KeyboardForceReply|KeyboardMarkup|null
     */
    public static function fromMtproto(array $replyMarkup): ?static
    {
        $keyboard = match ($replyMarkup['_']) {
            'replyInlineMarkup' => KeyboardInline::make(),
            'replyKeyboardHide' => KeyboardHide::make($replyMarkup['selective'] ?? false),
            'replyKeyboardMarkup' => KeyboardMarkup::make(
                $replyMarkup['resize'] ?? false,
                $replyMarkup['single_use'] ?? false,
                $replyMarkup['persistent'] ?? false,
                $replyMarkup['selective'] ?? false,
                $replyMarkup['placeholder'] ?? null
            ),
            'replyKeyboardForceReply' => KeyboardForceReply::make(
                $replyMarkup['selective'] ?? false,
                $replyMarkup['placeholder'] ?? null
            ),
            default => null,
        };

        static $array_key_get = static fn (array $array, string $key) => isset($array[$key]) ? $array[$key] : null;

        foreach ($replyMarkup['rows'] ?? [] as ['buttons' => $buttons]) {
            foreach ($buttons as $button) {
                $text    = $button['text'];
                $emojiId = $button['style']['icon'] ?? null;
                $color   = Color::fromMtproto($button['style'] ?? []);

                if ($button['_'] === 'keyboardButtonSwitchInline') {
                    $query = $button['query'];
                    if ($button['same_peer']) {
                        $button = InlineButton::SwitchInlineCurrent($text, $query);
                    } elseif (isset($button['peer_types']) && !empty($button['peer_types'])) {
                        $types  = \array_column($button['peer_types'], '_');
                        $button = InlineButton::SwitchInlineFilter(
                            $text,
                            $query,
                            allowBots : \in_array('inlineQueryPeerTypeBotPM', $types) ?: null,
                            allowUsers: \in_array('inlineQueryPeerTypePM', $types) ?: null,
                            allowChannels: \in_array('inlineQueryPeerTypeBroadcast', $types) ?: null,
                            allowGroups  : \in_array('inlineQueryPeerTypeChat', $types) || \in_array('inlineQueryPeerTypeMegagroup', $types) ?: null,
                        );
                    } else {
                        $button = InlineButton::SwitchInline($text, $query);
                    }
                } elseif ($button['_'] === 'inputKeyboardButtonRequestPeer' || $button['_'] === 'buttonTypeRequestPeer') {
                    $peerType = $button['peer_type'];
                    $buttonId = $button['button_id'];
                    $name = isset($button['name_requested']);
                    $photo = isset($button['photo_requested']);
                    $username = isset($button['username_requested']);

                    if ($peerType['_'] === 'requestPerTypeChat' || $peerType['_'] === 'requestPeerTypeBroadcast') {
                        $botAdminRights  = $array_key_get($peerType, 'bot_admin_rights');
                        $userAdminRights = $array_key_get($peerType, 'user_admin_rights');
                        $botAdminRights  = $botAdminRights  ? AdministratorRights::fromMtproto($botAdminRights) : null;
                        $userAdminRights = $userAdminRights ? AdministratorRights::fromMtproto($userAdminRights) : null;
                        $args = [
                            'text' => $text,
                            'buttonId' => $buttonId,
                            'creator' => $array_key_get($peerType, 'creator'),
                            'hasUsername' => $array_key_get($peerType, 'has_username'),
                            'botAdminRights'  => $botAdminRights,
                            'userAdminRights' => $botAdminRights,
                        ];

                        if ($peerType['_'] === 'requestPerTypeChat') {
                            $args['forum'] = $array_key_get($peerType, 'forum');
                            $args['member'] = $array_key_get($peerType, 'bot_participant');
                            $button = KeyboardButton::RequestGroup(...$args);
                        } else {
                            $button = KeyboardButton::RequestChannel(...$args);
                        }
                    } else {
                        $button = match ($peerType['_']) {
                            'requestPeerTypeCreateBot', => KeyboardButton::RequestBot(
                                $text,
                                $buttonId,
                                $peerType['suggested_name'] ?? null,
                                $peerType['suggested_username'] ?? null,
                            ),
                            'requestPeerTypeUser' => KeyboardButton::RequestUsers(
                                $text,
                                $buttonId,
                                $array_key_get($peerType, 'bot'),
                                $array_key_get($peerType, 'premium'),
                                max: $button['max_quantity'] ?? 1
                            ),
                        };
                    }

                    if (!$button instanceof RequestBot) {
                        $button->requestName($name)
                            ->requestPhoto($photo)
                            ->requestUsername($username);
                    }
                } else {
                    $button = match ($button['_']) {
                        // Reply markup
                        'keyboardButton' => KeyboardButton::makeText($text),
                        'keyboardButtonRequestPhone'  => KeyboardButton::Phone($text),
                        'keyboardButtonSimpleWebView' => KeyboardButton::Webapp($text, $button['url']),
                        'keyboardButtonRequestPoll'   => KeyboardButton::Poll($text, PollType::fromMtproto($button)),
                        'keyboardButtonRequestGeoLocation' => KeyboardButton::Location($text),
                        // Inline markup
                        'keyboardButtonBuy'  => InlineButton::Buy($text),
                        'keyboardButtonUrl'  => InlineButton::makeUrl($text, $button['url']),
                        'keyboardButtonGame' => InlineButton::Game($text),
                        'keyboardButtonCopy' => InlineButton::makeCopyText($text, $button['copy_text']),
                        'keyboardButtonWebView'  => InlineButton::webapp($text, $button['url']),
                        'keyboardButtonCallback' => InlineButton::makeCallback($text, $button['data']),
                        'keyboardButtonUrlAuth',
                        'inputKeyboardButtonUrlAuth' => InlineButton::LoginUrl(
                            $text,
                            $button['url'],
                            $button['fwd_text'] ?? null,
                            $button['bot'] ?? null,
                            isset($button['request_write_access']),
                        ),
                    };
                }

                $button->emojiId($emojiId);
                $button->color($color);
                $keyboard->button($button);
            }
            $keyboard->row();
        }
        return $keyboard;
    }

    /**
     * Convert Telegram api keyboard.
     *
     * @param array $replyMarkup array of Telegram api keyboard
     */
    public static function fromBotApi(array $replyMarkup): ?KeyboardInline
    {
        if (!isset($replyMarkup['inline_keyboard'])) {
            return null;
        }
        $keyboard = new KeyboardInline;

        foreach ($replyMarkup['inline_keyboard'] as $row) {
            foreach ($row as $button) {
                $text   = $button['text'];
                $query  = $button['switch_inline_query'] ?? $button['switch_inline_query_current_chat'] ?? $button['switch_inline_query_chosen_chat']['query'] ?? '';
                $btn = match (true) {
                    isset($button['pay']) => InlineButton::Buy($text),
                    isset($button['url']) => InlineButton::makeUrl($text, $button['url']),
                    isset($button['web_app']) => InlineButton::Webapp($text, $button['url']),
                    isset($button['callback_game']) => InlineButton::Game($text),
                    isset($button['callback_data']) => InlineButton::makeCallback($text, $button['callback_data']),
                    isset($button['switch_inline_query']) => InlineButton::SwitchInline($text, $query),
                    isset($button['switch_inline_query_current_chat']) => InlineButton::SwitchInlineCurrent($text, $query),
                    isset($button['switch_inline_query_chosen_chat'])  => InlineButton::SwitchInlineFilter(
                        $text,
                        $query,
                        $button['switch_inline_query_chosen_chat']['allow_user_chats']    ?? null,
                        $button['switch_inline_query_chosen_chat']['allow_bot_chats']     ?? null,
                        $button['switch_inline_query_chosen_chat']['allow_group_chats']   ?? null,
                        $button['switch_inline_query_chosen_chat']['allow_channel_chats'] ?? null,
                    ),
                    isset($button['login_url']) => InlineButton::LoginUrl(
                        $text,
                        $button['login_url']['url'],
                        $button['login_url']['forward_text'] ?? null,
                        $button['login_url']['bot_username'] ?? null,
                        isset($button['login_url']['request_write_access'])
                    ),
                };

                if (isset($button['icon_custom_emoji_id'])) {
                    $btn->emojiId($button['icon_custom_emoji_id']);
                }

                if (isset($button['style'])) {
                    $btn->color($button['style']);
                }
                $keyboard->button($btn);
            }
            $keyboard->row();
        }
        return $keyboard;
    }

    /**
     * @return list<Button>
     */
    private function rows(): array
    {
        $rows = $this->rows;
        if (empty($rows[$this->index])) {
            unset($rows[$this->index]);
        }
        return $rows;
    }

    #[\Override]
    public function toApi(): array
    {
        return \array_map(
            fn (array $buttons) => \array_map(
                fn (Button $button): array => $button->toApi(),
                $buttons
            ),
            $this->rows()
        );
    }

    #[\Override]
    public function toMtproto(): array
    {
        return \array_map(
            fn (array $buttons) => [
                '_' => 'keyboardButtonRow',
                'buttons' => \array_map(
                    fn (Button $button): array => $button->toMtproto(),
                    $buttons
                )
            ],
            $this->rows()
        );
    }

    /**
     * @internal
     */
    public function count(): int
    {
        return \count($this->rows());
    }

    /**
     * @internal
     */
    public function getIterator(): \Traversable
    {
        yield from $this->rows();
    }
}
