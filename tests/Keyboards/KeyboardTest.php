<?php declare(strict_types=1);

namespace Reymon\Type\Keyboard\Test\Keyboards;

use PHPUnit\Framework\TestCase;
use Reymon\Type\Button\InlineButton;
use Reymon\Type\Keyboard\KeyboardInline;

/**
 * Tests for the abstract Keyboard base behaviors, exercised through the concrete KeyboardInline implementation.
 */
final class KeyboardTest extends TestCase
{

    public function testWhenAppliesCallbackForTruthyValue(): void
    {
        $keyboard = KeyboardInline::make();
        $keyboard->when(true, static fn (KeyboardInline $k) => $k->callback('A', 'a'));

        $expected = [
            'inline_keyboard' => [
                [['text' => 'A', 'callback_data' => 'a']],
            ]
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
    }

    public function testWhenAppliesDefaultForFalsyValue(): void
    {
        $keyboard = KeyboardInline::make();
        $keyboard->when(
            false,
            static fn (KeyboardInline $k) => $k->callback('A', 'a'),
            static fn (KeyboardInline $k) => $k->callback('D', 'd'),
        );

        $expected = [
            'inline_keyboard' => [
                [['text' => 'D', 'callback_data' => 'd']],
            ]
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
    }

    public function testWhenWithoutDefaultDoesNothingForFalsyValue(): void
    {
        $keyboard = KeyboardInline::make();
        $keyboard->when(false, static fn (KeyboardInline $k) => $k->callback('A', 'a'));

        $this->assertEqualsCanonicalizing(['inline_keyboard' => []], $keyboard->toApi());
    }

    public function testWhenReturnsSameInstanceForFluentChaining(): void
    {
        $keyboard = KeyboardInline::make();

        $this->assertSame($keyboard, $keyboard->when(true, null));
    }

    public function testWhenButtonAddsButtonForTruthyValue(): void
    {
        $keyboard = KeyboardInline::make()
            ->whenButton(true, InlineButton::makeCallback('A', 'a'));

        $expected = [
            'inline_keyboard' => [
                [['text' => 'A', 'callback_data' => 'a']],
            ]
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
    }

    public function testWhenButtonAddsDefaultButtonForFalsyValue(): void
    {
        $keyboard = KeyboardInline::make()->whenButton(
            false,
            InlineButton::makeCallback('A', 'a'),
            InlineButton::makeCallback('D', 'd'),
        );

        $expected = [
            'inline_keyboard' => [
                [['text' => 'D', 'callback_data' => 'd']],
            ]
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
    }

    public function testWhenButtonAddsNothingForFalsyValueWithoutDefault(): void
    {
        $keyboard = KeyboardInline::make()
            ->whenButton(false, InlineButton::makeCallback('A', 'a'));

        $this->assertEqualsCanonicalizing(['inline_keyboard' => []], $keyboard->toApi());
    }

    public function testWhenButtonWithRowTrueStartsNewRow(): void
    {
        $keyboard = KeyboardInline::make()
            ->whenButton(true, InlineButton::makeCallback('A', 'a'), row: true)
            ->callback('B', 'b');

        $expected = [
            'inline_keyboard' => [
                [['text' => 'A', 'callback_data' => 'a']],
                [['text' => 'B', 'callback_data' => 'b']],
            ]
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
    }

    public function testAddToCoordinatesInsertsButtonAtPosition(): void
    {
        $keyboard = KeyboardInline::make()
            ->callback('A', 'a')
            ->callback('B', 'b')
            ->addToCoordinates(0, 1, InlineButton::makeCallback('C', 'c'));

        $expected = [
            'inline_keyboard' => [
                [
                    ['text' => 'A', 'callback_data' => 'a'],
                    ['text' => 'C', 'callback_data' => 'c'],
                    ['text' => 'B', 'callback_data' => 'b'],
                ],
            ]
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
    }

    public function testAddToCoordinatesAppendsAtEndOfRow(): void
    {
        $keyboard = KeyboardInline::make()
            ->callback('A', 'a')
            ->addToCoordinates(0, 1, InlineButton::makeCallback('C', 'c'));

        $expected = [
            'inline_keyboard' => [
                [
                    ['text' => 'A', 'callback_data' => 'a'],
                    ['text' => 'C', 'callback_data' => 'c'],
                ],
            ]
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
    }

    public function testReplaceIntoCoordinatesReplacesExistingButton(): void
    {
        $keyboard = KeyboardInline::make()
            ->callback('A', 'a')
            ->callback('B', 'b')
            ->replaceIntoCoordinates(0, 0, InlineButton::makeCallback('C', 'c'));

        $expected = [
            'inline_keyboard' => [
                [
                    ['text' => 'C', 'callback_data' => 'c'],
                    ['text' => 'B', 'callback_data' => 'b'],
                ],
            ]
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
    }

    public function testReplaceIntoCoordinatesThrowsForInvalidCoordinates(): void
    {
        $keyboard = KeyboardInline::make()->callback('A', 'a');

        $this->expectException(\OutOfBoundsException::class);
        $this->expectExceptionMessage("Coordinate 3:0 doesn't exists");
        $keyboard->replaceIntoCoordinates(3, 0, InlineButton::makeCallback('C', 'c'));
    }

    public function testRemoveFromCoordinatesRemovesMiddleButton(): void
    {
        $keyboard = KeyboardInline::make()
            ->callback('A', 'a')
            ->callback('B', 'b')
            ->callback('C', 'c')
            ->removeFromCoordinates(0, 1);

        $expected = [
            'inline_keyboard' => [
                [
                    ['text' => 'A', 'callback_data' => 'a'],
                    ['text' => 'C', 'callback_data' => 'c'],
                ],
            ]
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
    }

    public function testRemoveFromCoordinatesRemovesWholeRowWhenEmpty(): void
    {
        $keyboard = KeyboardInline::make()
            ->callback('A', 'a')
            ->row()
            ->callback('B', 'b')
            ->removeFromCoordinates(1, 0);

        $expected = [
            'inline_keyboard' => [
                [['text' => 'A', 'callback_data' => 'a']],
            ]
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
        $this->assertSame(1, $keyboard->count());
    }

    public function testRemoveFromCoordinatesRemovesMultipleButtonsWithCount(): void
    {
        $keyboard = KeyboardInline::make()
            ->callback('A', 'a')
            ->callback('B', 'b')
            ->callback('C', 'c')
            ->removeFromCoordinates(0, 0, 2);

        $expected = [
            'inline_keyboard' => [
                [['text' => 'C', 'callback_data' => 'c']],
            ]
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
    }

    public function testRemoveFromCoordinatesThrowsForInvalidCoordinates(): void
    {
        $keyboard = KeyboardInline::make()->callback('A', 'a');

        $this->expectException(\OutOfBoundsException::class);
        $this->expectExceptionMessage("Coordinate 5:2 doesn't exists");
        $keyboard->removeFromCoordinates(5, 2);
    }

    public function testRowWithButtonsStartsNewRowAfterAdding(): void
    {
        $keyboard = KeyboardInline::make()
            ->row(InlineButton::makeCallback('A', 'a'))
            ->callback('B', 'b');

        $expected = [
            'inline_keyboard' => [
                [['text' => 'A', 'callback_data' => 'a']],
                [['text' => 'B', 'callback_data' => 'b']],
            ]
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
    }

    public function testStackPlacesEachButtonInItsOwnRow(): void
    {
        $keyboard = KeyboardInline::make()->stack(
            InlineButton::makeCallback('A', 'a'),
            InlineButton::makeCallback('B', 'b'),
            InlineButton::makeCallback('C', 'c'),
        );

        $expected = [
            'inline_keyboard' => [
                [['text' => 'A', 'callback_data' => 'a']],
                [['text' => 'B', 'callback_data' => 'b']],
                [['text' => 'C', 'callback_data' => 'c']],
            ]
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
    }

    public function testButtonAddsMultipleButtonsToCurrentRow(): void
    {
        $keyboard = KeyboardInline::make()->button(
            InlineButton::makeCallback('A', 'a'),
            InlineButton::makeCallback('B', 'b'),
        );

        $expected = [
            'inline_keyboard' => [
                [
                    ['text' => 'A', 'callback_data' => 'a'],
                    ['text' => 'B', 'callback_data' => 'b'],
                ],
            ]
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
    }

    public function testRemoveThrowsRangeExceptionOnEmptyKeyboard(): void
    {
        $this->expectException(\RangeException::class);
        $this->expectExceptionMessage('Keyboard array is empty');
        KeyboardInline::make()->remove();
    }

    public function testRemoveDeletesLastButtonOfLastRow(): void
    {
        $keyboard = KeyboardInline::make()
            ->callback('A', 'a')
            ->callback('B', 'b');

        $keyboard->remove();

        $expected = [
            'inline_keyboard' => [
                [['text' => 'A', 'callback_data' => 'a']],
            ]
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
    }

    public function testRemoveDeletesRowWhenItBecomesEmpty(): void
    {
        $keyboard = KeyboardInline::make()
            ->callback('A', 'a')
            ->row()
            ->callback('B', 'b');

        $keyboard->remove();

        $expected = [
            'inline_keyboard' => [
                [['text' => 'A', 'callback_data' => 'a']],
            ]
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
        $this->assertSame(1, $keyboard->count());
    }

    public function testRemoveOnSingleButtonKeyboardLeavesEmptyKeyboard(): void
    {
        $keyboard = KeyboardInline::make()->callback('A', 'a');

        $keyboard->remove();

        $this->assertEqualsCanonicalizing(['inline_keyboard' => []], $keyboard->toApi());
        $this->assertSame(0, $keyboard->count());
    }

    public function testRemoveCanStripAllButtonsOneByOne(): void
    {
        $keyboard = KeyboardInline::make()
            ->callback('A', 'a')
            ->row()
            ->callback('B', 'b')
            ->callback('C', 'c');

        $keyboard->remove(); // C
        $keyboard->remove(); // B -> Remove
        $keyboard->remove(); // A

        $this->assertEqualsCanonicalizing(['inline_keyboard' => []], $keyboard->toApi());
        $this->assertSame(0, $keyboard->count());
    }

    public function testCountReturnsNumberOfNonEmptyRows(): void
    {
        $keyboard = KeyboardInline::make()
            ->callback('A', 'a')
            ->callback('B', 'b')
            ->row()
            ->callback('C', 'c');

        $this->assertSame(2, $keyboard->count());
    }

    public function testCountIsZeroForEmptyKeyboard(): void
    {
        $this->assertSame(0, KeyboardInline::make()->count());
    }

    public function testGetIteratorYieldsRowsOfButtons(): void
    {
        $keyboard = KeyboardInline::make()
            ->callback('A', 'a')
            ->row()
            ->callback('B', 'b');

        $rows = \iterator_to_array($keyboard->getIterator());

        $this->assertCount(2, $rows);
        $this->assertContainsOnlyInstancesOf(InlineButton::class, $rows[0]);
        $this->assertContainsOnlyInstancesOf(InlineButton::class, $rows[1]);
    }
}
