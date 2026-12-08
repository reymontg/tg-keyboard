<?php declare(strict_types=1);

namespace Reymon\Type\Keyboard\Test\Keyboards;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Reymon\Type\Keyboard\KeyboardInline;

final class KeyboardInlineTest extends TestCase
{
    public function testDefaultSerializationMatchesBotApiInlineKeyboardMarkup(): void
    {
        $keyboard = KeyboardInline::make();
        $expected = ['inline_keyboard' => []];

        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
        $this->assertEqualsCanonicalizing($expected, $keyboard->jsonSerialize());
    }

    public function testDefaultSerializationMatchesMtprotoReplyInlineMarkup(): void
    {
        $expected = ['_' => 'replyInlineMarkup', 'rows' => []];

        $this->assertEqualsCanonicalizing($expected, KeyboardInline::make()->toMtproto());
    }

    public static function buttonProvider(): \Generator
    {
        yield 'url button' => [
            'url',
            ['Google', 'https://google.com'],
            ['text' => 'Google', 'url' => 'https://google.com'],
        ];

        yield 'callback button' => [
            'callback',
            ['Press', 'action=press'],
            ['text' => 'Press', 'callback_data' => 'action=press'],
        ];

        yield 'buy button' => [
            'buy',
            ['Buy now'],
            ['text' => 'Buy now', 'pay' => true],
        ];

        yield 'game button' => [
            'game',
            ['Play'],
            ['text' => 'Play', 'callback_game' => ''],
        ];

        yield 'copy text button' => [
            'copyText',
            ['Copy me', 'Some text'],
            ['text' => 'Copy me', 'copy_text' => ['text' => 'Some text']],
        ];

        yield 'webapp button' => [
            'webapp',
            ['Open app', 'https://app.example.com'],
            ['text' => 'Open app', 'web_app' => ['url' => 'https://app.example.com']],
        ];

        yield 'switch inline current chat button' => [
            'switchInlineCurrent',
            ['Switch', 'query=hi'],
            ['text' => 'Switch', 'switch_inline_query_current_chat' => 'query=hi'],
        ];

        yield 'switch inline other chats button' => [
            'switchInline',
            ['Choose chat', 'query=hi'],
            ['text' => 'Choose chat', 'switch_inline_query' => 'query=hi'],
        ];

        yield 'login url button' => [
            'loginUrl',
            ['Login', 'https://login.example.com'],
            ['text' => 'Login', 'login_url' => ['url' => 'https://login.example.com', 'request_write_access' => false]],
        ];
    }

    #[DataProvider('buttonProvider')]
    public function testButtonBuildersProduceExpectedApiShape(string $method, array $args, array $expectedButton): void
    {
        $keyboard = KeyboardInline::make()->{$method}(...$args);
        $expected = ['inline_keyboard' => [[$expectedButton]]];

        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
    }

    public function testCallbacksCreatesRowsFromArrays(): void
    {
        $keyboard = KeyboardInline::make()->callbacks(
            ['A' => 'a'],
            ['B' => 'b', 'C' => 'c'],
        );

        $expected = [
            'inline_keyboard' => [
                [['text' => 'A', 'callback_data' => 'a']],
                [['text' => 'B', 'callback_data' => 'b'], ['text' => 'C', 'callback_data' => 'c']],
            ]
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
    }

    public function testUrlsCreatesRowPerPair(): void
    {
        $keyboard = KeyboardInline::make()->urls(
            ['Google' => 'https://google.com'],
            ['Bing' => 'https://bing.com'],
        );

        $expected = [
            'inline_keyboard' => [
                [['text' => 'Google', 'url' => 'https://google.com']],
                [['text' => 'Bing', 'url' => 'https://bing.com']],
            ]
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
    }

    public function testMixedButtonsProduceNestedRows(): void
    {
        $keyboard = KeyboardInline::make()
            ->url('Site', 'https://example.com')
            ->callback('Do it', 'do')
            ->row()
            ->buy('Buy');

        $expected = [
            'inline_keyboard' => [
                [
                    ['text' => 'Site', 'url' => 'https://example.com'],
                    ['text' => 'Do it', 'callback_data' => 'do'],
                ],
                [['text' => 'Buy', 'pay' => true]],
            ]
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
    }

    public function testFromBotApiReconstructsKeyboard(): void
    {
        $botApi = [
            'inline_keyboard' => [
                [
                    ['text' => 'A', 'callback_data' => 'a'],
                    ['text' => 'B', 'url' => 'https://example.com'],
                ],
            ],
        ];

        $keyboard = KeyboardInline::fromBotApi($botApi);

        $this->assertInstanceOf(KeyboardInline::class, $keyboard);
        $this->assertEqualsCanonicalizing($botApi, $keyboard->toApi());
    }

    public function testToMtprotoProducesReplyInlineMarkupStructure(): void
    {
        $keyboard = KeyboardInline::make()
            ->url('Site', 'https://example.com')
            ->callback('Do it', 'do');

        $expected = [
            '_' => 'replyInlineMarkup',
            'rows' => [
                [
                    '_' => 'keyboardButtonRow',
                    'buttons' => [
                        ['_' => 'keyboardButtonUrl', 'text' => 'Site', 'url' => 'https://example.com'],
                        ['_' => 'keyboardButtonCallback', 'text' => 'Do it', 'data' => 'do'],
                    ],
                ],
            ],
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toMtproto());
    }

    public function testFromMtprotoReconstructsKeyboard(): void
    {
        $mtproto = [
            '_' => 'replyInlineMarkup',
            'rows' => [
                [
                    '_' => 'keyboardButtonRow',
                    'buttons' => [
                        ['_' => 'keyboardButtonCallback', 'text' => 'Do it', 'data' => 'do'],
                    ],
                ],
            ],
        ];

        $keyboard = KeyboardInline::fromMtproto($mtproto);

        $this->assertInstanceOf(KeyboardInline::class, $keyboard);
        $expected = [
            'inline_keyboard' => [
                [['text' => 'Do it', 'callback_data' => 'do']],
            ]
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
    }
}
