<?php declare(strict_types=1);

namespace Reymon\Type\Button\InlineButton;

use Reymon\Type\Button\Color;

/**
 * Represents inline button will insert the bot's username and the specified inline query in the current chat's input field. May be empty, in which case only the bot's username will be inserted.
 */
final class SwitchInlineCurrent extends SwitchInline
{
    #[\Override]
    public function toApi(): array
    {
        return ['switch_inline_query_current_chat' => $this->query, 'text' => $this->text];
    }

    #[\Override]
    public function toMtproto(): array
    {
        return \array_merge(
            parent::toMtproto(),
            ['_' => 'keyboardButtonSwitchInline', 'query' => $this->query, 'same_peer' => true],
        );
    }
}
