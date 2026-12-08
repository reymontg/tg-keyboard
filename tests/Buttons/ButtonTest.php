<?php declare(strict_types=1);

namespace Reymon\Type\Keyboard\Test\Buttons;

use PHPUnit\Framework\TestCase;
use Reymon\Type\Button\Color;
use Reymon\Type\Button\KeyboardButton;

final class ButtonTest extends TestCase
{
    public function testMakeTextCreatesButtonWithText(): void
    {
        $button = KeyboardButton::makeText('Hello');

        $this->assertSame('Hello', $button->text());
    }

    public function testGettersReturnNullDefaults(): void
    {
        $button = KeyboardButton::makeText('Hello');

        $this->assertSame(Color::NONE, $button->color());
        $this->assertNull($button->emojiId());
    }

    public function testSettersReturnSameInstance(): void
    {
        $button = KeyboardButton::makeText('Hello');

        $this->assertSame($button, $button->text('Hi'));
        $this->assertSame($button, $button->color(Color::RED));
        $this->assertSame($button, $button->emojiId(1));
    }

    public function testSettersUpdateValues(): void
    {
        $button = KeyboardButton::makeText('Hello')
            ->text('Hi')
            ->color(Color::RED)
            ->emojiId(42);

        $this->assertSame(42, $button->emojiId());
        $this->assertSame('Hi', $button->text());
        $this->assertSame('danger', $button->color()->value);
    }

    public function testClearEmojiIdResetsEmojiId(): void
    {
        $button = KeyboardButton::makeText('Hello', emojiId: 42);
        $button->clearEmojiId();

        $this->assertNull($button->emojiId());
    }
}
