<?php declare(strict_types=1);

namespace Reymon\Type\Keyboard\Concerns;

/**
 * @internal
 */
trait Placeholder
{
    private ?string $placeholder = null;

    /**
     * The placeholder to be shown in the input field when the keyboard is active; 1-64 characters.
     */
    public function placeholder(?string $placeholder = null): self
    {
        $length = \mb_strlen($placeholder ?? '');
        if (\is_null($placeholder) || ($length >= 1 && $length <= 64)) {
            $this->placeholder = $placeholder;
            return $this;
        }
        throw new \LengthException(\sprintf('Placeholder must be up to 1-256 characters. input has %d.', $length));
    }
}
