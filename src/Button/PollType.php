<?php declare(strict_types=1);

namespace Reymon\Type\Button;

use Reymon\Type;

enum PollType: string implements Type
{
    /**
     * Create a poll of any type.
     */
    case ALL = '';

    /**
     * Create only polls in the quiz mode.
     */
    case QUIZ = 'quiz';

    /**
     * Create regular polls.
     */
    case REGULAR = 'regular';

    public static function fromMtproto(array $poll): static
    {
        return match (true) {
            !isset($poll['quiz']) => PollType::ALL,
            $poll['quiz'] => PollType::QUIZ,
            default => PollType::REGULAR,
        };
    }

    #[\Override]
    public function toApi(): string
    {
        return $this->value;
    }

    /**
     * @internal
     */
    #[\Override]
    public function jsonSerialize(): string
    {
        return $this->toApi();
    }
}
