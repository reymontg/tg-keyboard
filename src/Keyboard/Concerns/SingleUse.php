<?php declare(strict_types=1);

namespace Reymon\Type\Keyboard\Concerns;

/**
 * @internal
 */
trait SingleUse
{
    private bool $singleUse = true;

    /**
     * Whether to hide the keyboard as soon as it's been used. The keyboard will still be available, but clients will automatically display the usual letter-keyboard in the chat - the user can press a special button in the input field to see the custom keyboard again. Defaults to false.
     */
    public function singleUse(bool $singleUse = true): self
    {
        $this->singleUse = $singleUse;
        return $this;
    }
}
