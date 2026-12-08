<?php declare(strict_types=1);

namespace Reymon\Type\Keyboard\Test\Keyboards;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Reymon\Exception\KeyboardException;
use Reymon\Type\Button\KeyboardButton;
use Reymon\Type\Keyboard\KeyboardForceReply;

final class KeyboardForceReplyTest extends TestCase
{
    public function testMakeReturnsKeyboardForceReplyInstance(): void
    {
        $this->assertInstanceOf(KeyboardForceReply::class, KeyboardForceReply::make());
    }

    public function testDefaultSerializationMatchesBotApiForceReply(): void
    {
        $keyboard = KeyboardForceReply::make();
        $expected = ['force_reply' => true, 'selective' => false];

        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
        $this->assertEqualsCanonicalizing($expected, $keyboard->jsonSerialize());
    }

    public function testDefaultSerializationMatchesMtprotoReplyKeyboardForceReply(): void
    {
        $expected = [
            '_' => 'replyKeyboardForceReply',
            'single_use' => true,
            'selective'  => false,
        ];
        $this->assertEqualsCanonicalizing($expected, KeyboardForceReply::make()->toMtproto());
    }

    public function testPlaceholderIsOmittedWhenNull(): void
    {
        $keyboard = KeyboardForceReply::make();

        $this->assertArrayNotHasKey('placeholder', $keyboard->toMtproto());
        $this->assertArrayNotHasKey('input_field_placeholder', $keyboard->toApi());
    }

    public function testPlaceholderIsIncludedInBothSerializationsWhenSet(): void
    {
        $keyboard = KeyboardForceReply::make()->placeholder('Enter value');

        $this->assertSame('Enter value', $keyboard->toApi()['input_field_placeholder']);
        $this->assertSame('Enter value', $keyboard->toMtproto()['placeholder']);
    }

    public function testConstructorAcceptsPlaceholder(): void
    {
        $keyboard = new KeyboardForceReply(false, 'Reply here');

        $this->assertSame('Reply here', $keyboard->toApi()['input_field_placeholder']);
    }

    public function testPlaceholderCanBeClearedWithNull(): void
    {
        $keyboard = KeyboardForceReply::make()->placeholder('temp')->placeholder(null);

        $this->assertArrayNotHasKey('input_field_placeholder', $keyboard->toApi());
    }

    public static function invalidPlaceholderProvider(): \Generator
    {
        yield 'empty string' => [''];
        yield '65 characters' => [\str_repeat('a', 65)];
    }

    #[DataProvider('invalidPlaceholderProvider')]
    public function testInvalidPlaceholderThrowsLengthException(string $placeholder): void
    {
        $keyboard = KeyboardForceReply::make();

        $this->expectException(\LengthException::class);
        $keyboard->placeholder($placeholder);
    }

    public function testPlaceholderOfMaximumLengthIsAccepted(): void
    {
        $placeholder = \str_repeat('a', 64);

        $keyboard = KeyboardForceReply::make()->placeholder($placeholder);

        $this->assertSame($placeholder, $keyboard->toApi()['input_field_placeholder']);
    }

    public static function selectiveFlagProvider(): \Generator
    {
        yield 'selective true' => [true];
        yield 'selective false' => [false];
    }

    #[DataProvider('selectiveFlagProvider')]
    public function testSelectiveFlagIsRespectedInBothSerializations(bool $selective): void
    {
        $keyboard = KeyboardForceReply::make($selective);

        $this->assertSame($selective, $keyboard->toApi()['selective']);
        $this->assertSame($selective, $keyboard->toMtproto()['selective']);
    }

    public function testSingleUseCanBeDisabled(): void
    {
        $keyboard = KeyboardForceReply::make()->singleUse(false);

        $this->assertFalse($keyboard->toMtproto()['single_use']);
    }

    public function testButtonThrowsKeyboardException(): void
    {
        $this->expectException(KeyboardException::class);
        KeyboardForceReply::make()->button(KeyboardButton::makeText('hello'));
    }

    public function testCountIsAlwaysZero(): void
    {
        $this->assertSame(0, KeyboardForceReply::make()->count());
    }

    public function testIterationIsEmpty(): void
    {
        $this->assertSame([], \iterator_to_array(KeyboardForceReply::make()->getIterator()));
    }

    public static function mtprotoReplyMarkupProvider(): \Generator
    {
        yield 'defaults' => [
            ['_' => 'replyKeyboardForceReply'],
            ['force_reply' => true, 'selective' => false,],
        ];
        yield 'selective and placeholder' => [
            ['_' => 'replyKeyboardForceReply', 'selective' => true, 'placeholder' => 'Say something'],
            ['selective' => true, 'force_reply' => true, 'input_field_placeholder' => 'Say something'],
        ];
    }

    #[DataProvider('mtprotoReplyMarkupProvider')]
    public function testFromMtprotoReconstructsKeyboard(array $replyMarkup, array $expectedApi): void
    {
        $keyboard = KeyboardForceReply::fromMtproto($replyMarkup);

        $this->assertInstanceOf(KeyboardForceReply::class, $keyboard);
        $this->assertEqualsCanonicalizing($expectedApi, $keyboard->toApi());
    }
}
