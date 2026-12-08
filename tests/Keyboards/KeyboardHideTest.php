<?php declare(strict_types=1);

namespace Reymon\Type\Keyboard\Test\Keyboards;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Reymon\Exception\KeyboardException;
use Reymon\Type\Button\KeyboardButton;
use Reymon\Type\Keyboard\KeyboardHide;

final class KeyboardHideTest extends TestCase
{

    public function testMakeReturnsKeyboardHideInstance(): void
    {
        $this->assertInstanceOf(KeyboardHide::class, KeyboardHide::make());
    }

    public function testDefaultSerializationMatchesBotApiReplyKeyboardRemove(): void
    {
        $keyboard = KeyboardHide::make();
        $expected = ['selective' => false, 'remove_keyboard' => true];

        $this->assertEqualsCanonicalizing($expected, $keyboard ->toApi());
        $this->assertEqualsCanonicalizing($expected, $keyboard ->jsonSerialize());
    }

    public function testDefaultSerializationMatchesMtprotoReplyKeyboardHide(): void
    {
        $expected = [
            '_' => 'replyKeyboardHide',
            'selective' => false,
        ];
        $this->assertEqualsCanonicalizing($expected, KeyboardHide::make()->toMtproto());
    }


    public static function selectiveFlagProvider(): \Generator
    {
        yield 'selective true' => [true];
        yield 'selective false' => [false];
    }

    #[DataProvider('selectiveFlagProvider')]
    public function testSelectiveFlagIsRespectedInBothSerializations(bool $selective): void
    {
        $keyboard = KeyboardHide::make($selective);

        $this->assertSame($selective, $keyboard->toApi()['selective']);
        $this->assertSame($selective, $keyboard->toMtproto()['selective']);
    }

    public function testSelectiveFluentSetterDefaultsToTrue(): void
    {
        $keyboard = KeyboardHide::make()->selective();

        $this->assertTrue($keyboard->toApi()['selective']);
    }

    public function testSelectiveFluentSetterCanDisableSelective(): void
    {
        $keyboard = KeyboardHide::make(true)->selective(false);

        $this->assertFalse($keyboard->toApi()['selective']);
    }

    public function testConstructorAcceptsSelective(): void
    {
        $keyboard = new KeyboardHide(true);

        $this->assertTrue($keyboard->toApi()['selective']);
    }

    public function testButtonThrowsKeyboardException(): void
    {
        $keyboard = KeyboardHide::make();
        $button   = KeyboardButton::makeText('hello');

        $this->expectException(KeyboardException::class);
        $keyboard->button($button);
    }

    public function testCountIsAlwaysZero(): void
    {
        $this->assertSame(0, KeyboardHide::make()->count());
    }

    public function testIterationIsEmpty(): void
    {
        $this->assertSame([], \iterator_to_array(KeyboardHide::make()->getIterator()));
    }

    public static function mtprotoReplyMarkupProvider(): \Generator
    {
        yield 'without selective' => [
            ['_' => 'replyKeyboardHide'],
            ['remove_keyboard' => true, 'selective' => false],
        ];
        yield 'with selective true' => [
            ['_' => 'replyKeyboardHide', 'selective' => true],
            ['remove_keyboard' => true, 'selective' => true],
        ];
    }

    #[DataProvider('mtprotoReplyMarkupProvider')]
    public function testFromMtprotoReconstructsKeyboard(array $replyMarkup, array $expectedApi): void
    {
        $keyboard = KeyboardHide::fromMtproto($replyMarkup);

        $this->assertInstanceOf(KeyboardHide::class, $keyboard);
        $this->assertEqualsCanonicalizing($expectedApi, $keyboard->toApi());
    }
}
