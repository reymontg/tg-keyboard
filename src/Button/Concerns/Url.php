<?php declare(strict_types=1);

namespace Reymon\Type\Button\Concerns;

use Reymon\Concerns\Accessor;

/**
 * @internal
 */
trait Url
{
    use Accessor;

    public function url(?string $url = null): static|string
    {
        return $this->resolve('url', $url);
    }
}
