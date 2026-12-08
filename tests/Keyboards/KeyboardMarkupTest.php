<?php declare(strict_types=1);

namespace Reymon\Type\Keyboard\Test\Keyboards;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Reymon\Type\Button\PollType;
use Reymon\Type\Keyboard\KeyboardMarkup;

final class KeyboardMarkupTest extends TestCase
{
    public function testDefaultSerializationMatchesBotApiReplyKeyboardMarkup(): void
    {
        $keyboard = new KeyboardMarkup();
        $expected = [
            'keyboard' => [],
            'is_persistent'   => true,
            'resize_keyboard' => true,
            'one_time_keyboard' => true,
        ];

        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
        $this->assertEqualsCanonicalizing($expected, $keyboard->jsonSerialize());
    }

    public function testDefaultSerializationMatchesMtprotoReplyKeyboardMarkup(): void
    {
        $keyboard = new KeyboardMarkup();
        $expected = [
            '_' => 'replyKeyboardMarkup',
            'rows' => [],
            'resize' => true,
            'single_use' => true,
            'persistent' => true,
            'selective'  => false,
        ];

        $this->assertEqualsCanonicalizing($expected, $keyboard->toMtproto());
    }

    public static function constructorFlagProvider(): \Generator
    {
        yield 'all enabled' => [
            true, true, true,
            [
                'is_persistent' => true,
                'resize_keyboard'   => true,
                'one_time_keyboard' => true,
            ]
        ];

        yield 'all disabled' => [
            false, false, false,
            [
                'is_persistent' => false,
                'resize_keyboard'   => false,
                'one_time_keyboard' => false,
            ]
        ];

        yield 'mixed' => [
            true, false, true,
            [
                'is_persistent' => true,
                'resize_keyboard'   => true,
                'one_time_keyboard' => false,
            ]
        ];
    }

    #[DataProvider('constructorFlagProvider')]
    public function testConstructorFlagsAreReflectedInApiOutput(bool $resize, bool $singleUse, bool $alwaysShow, array $expectedSubset): void
    {
        $keyboard = new KeyboardMarkup($resize, $singleUse, $alwaysShow);
        $api = $keyboard->toApi();

        foreach ($expectedSubset as $key => $value) {
            $this->assertSame($value, $api[$key]);
        }
    }

    public function testFluentSettersChangeApiOutput(): void
    {
        $keyboard = (new KeyboardMarkup())
            ->resize(false)
            ->singleUse(false)
            ->alwaysShow(false);
        $api = $keyboard->toApi();

        $this->assertFalse($api['resize_keyboard']);
        $this->assertFalse($api['one_time_keyboard']);
        $this->assertFalse($api['is_persistent']);
    }

    public function testPlaceholderIsIncludedInMtprotoWhenSet(): void
    {
        $keyboard = (new KeyboardMarkup())->placeholder('Enter value');

        $this->assertSame('Enter value', $keyboard->toMtproto()['placeholder']);
    }

    public static function buttonProvider(): \Generator
    {
        yield 'text button' => [
            'text',
            ['A'],
            [['text' => 'A']],
        ];

        yield 'phone button' => [
            'phone',
            ['share-phone'],
            [['text' => 'share-phone', 'request_contact' => true]],
        ];

        yield 'location button' => [
            'location',
            ['share-location'],
            [['text' => 'share-location', 'request_location' => true]],
        ];

        yield 'poll quiz button' => [
            'poll',
            ['make-poll', PollType::QUIZ],
            [['text' => 'make-poll', 'request_poll' => 'quiz']],
        ];

        yield 'poll regular button' => [
            'poll',
            ['make-poll', PollType::REGULAR],
            [['text' => 'make-poll', 'request_poll' => 'regular']],
        ];

        yield 'webapp button' => [
            'webapp',
            ['open-app', 'https://example.com'],
            [['text' => 'open-app', 'web_app' => ['url' => 'https://example.com']]],
        ];

        yield 'request users with defaults' => [
            'requestUsers',
            ['pick-user', 1],
            [
                [
                    'text' => 'pick-user',
                    'request_users' => [
                        'request_id'   => 1,
                        'max_quantity' => 1,
                        'request_name'  => false,
                        'request_photo' => false,
                        'request_username' => false,
                    ],
                ]
            ],
        ];
        yield 'request users with restrictions' => [
            'requestUsers',
            ['pick-users', 2, true, false, true, true, true, 5],
            [
                [
                    'text' => 'pick-users',
                    'request_users' => [
                        'request_id'   => 2,
                        'max_quantity' => 5,
                        'request_name'  => true,
                        'request_photo' => true,
                        'request_username' => true,
                        'user_is_bot'      => true,
                        'user_is_premium'  => false,
                    ],
                ]
            ],
        ];
        yield 'request group with defaults' => [
            'requestGroup',
            ['pick-group', 3],
            [
                [
                    'text' => 'pick-group',
                    'request_chat' => [
                        'request_id' => 3,
                        'request_title' => false,
                        'request_photo' => false,
                        'request_username' => false,
                        'chat_is_channel'  => false,
                    ],
                ]
            ],
        ];
        yield 'request group with creator and forum' => [
            'requestGroup',
            ['pick-group', 4, true, null, true],
            [
                [
                    'text' => 'pick-group',
                    'request_chat' => [
                        'request_id' => 4,
                        'request_title' => false,
                        'request_photo' => false,
                        'request_username' => false,
                        'chat_is_forum'   => true,
                        'chat_is_channel' => false,
                        'chat_is_created' => true,
                    ],
                ]
            ],
        ];
        yield 'request channel with defaults' => [
            'requestChannel',
            ['pick-channel', 5],
            [
                [
                    'text' => 'pick-channel',
                    'request_chat' => [
                        'request_id' => 5,
                        'request_title' => false,
                        'request_photo' => false,
                        'request_username' => false,
                        'chat_is_channel'  => true,
                    ],
                ]
            ],
        ];
        yield 'request channel with has username' => [
            'requestChannel',
            ['pick-channel', 6, null, true],
            [
                [
                    'text' => 'pick-channel',
                    'request_chat' => [
                        'request_id' => 6,
                        'request_title' => false,
                        'request_photo' => false,
                        'request_username'  => false,
                        'chat_is_channel'   => true,
                        'chat_has_username' => true,
                    ],
                ]
            ],
        ];
        yield 'request bot with suggestions' => [
            'requestBot',
            ['new-bot', 7, 'BotName', 'botname'],
            [
                [
                    'text' => 'new-bot',
                    'request_managed_bot' => [
                        'request_id' => 7,
                        'suggested_name' => 'BotName',
                        'suggested_username' => 'botname',
                    ],
                ]
            ],
        ];
        yield 'request bot without suggestions' => [
            'requestBot',
            ['new-bot', 8],
            [
                [
                    'text' => 'new-bot',
                    'request_managed_bot' => ['request_id' => 8],
                ]
            ],
        ];
    }

    #[DataProvider('buttonProvider')]
    public function testButtonBuildersProduceExpectedApiShape(string $method, array $args, array $expectedRow): void
    {
        $keyboard = (new KeyboardMarkup())->{$method}(...$args);
        $expected = [
            'keyboard'          => [$expectedRow],
            'is_persistent'     => true,
            'resize_keyboard'   => true,
            'one_time_keyboard' => true,
        ];

        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
    }

    public function testTextButtonsProduceNestedRows(): void
    {
        $keyboard = (new KeyboardMarkup())
            ->text('A')
            ->text('B')
            ->row()
            ->text('C');

        $expected = [
            'keyboard' => [
                [['text' => 'A'], ['text' => 'B']],
                [['text' => 'C']],
            ],
            'is_persistent'     => true,
            'resize_keyboard'   => true,
            'one_time_keyboard' => true,
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
    }

    public function testTextsCreatesOneRowPerArray(): void
    {
        $keyboard = (new KeyboardMarkup())->texts(['A', 'B'], ['C']);

        $expected = [
            'keyboard' => [
                [['text' => 'A'], ['text' => 'B']],
                [['text' => 'C']],
            ],
            'is_persistent'     => true,
            'resize_keyboard'   => true,
            'one_time_keyboard' => true,
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toApi());
    }

    public function testToMtprotoProducesKeyboardButtonRowStructure(): void
    {
        $keyboard = (new KeyboardMarkup())->texts(['A', 'B']);

        $expected = [
            '_' => 'replyKeyboardMarkup',
            'rows' => [
                [
                    '_' => 'keyboardButtonRow',
                    'buttons' => [
                        ['_' => 'keyboardButton', 'text' => 'A'],
                        ['_' => 'keyboardButton', 'text' => 'B'],
                    ],
                ],
            ],
            'resize' => true,
            'selective' => false,
            'single_use' => true,
            'persistent' => true,
        ];
        $this->assertEqualsCanonicalizing($expected, $keyboard->toMtproto());
    }

    public function testFromMtprotoReconstructsKeyboard(): void
    {
        $mtproto = [
            '_' => 'replyKeyboardMarkup',
            'rows' => [
                [
                    '_' => 'keyboardButtonRow',
                    'buttons' => [
                        ['_' => 'keyboardButton', 'text' => 'A'],
                        ['_' => 'keyboardButton', 'text' => 'B'],
                    ],
                ],
            ],
            'resize' => false,
            'selective' => true,
            'single_use' => false,
            'persistent' => false,
        ];

        $keyboard = KeyboardMarkup::fromMtproto($mtproto);

        $this->assertInstanceOf(KeyboardMarkup::class, $keyboard);
        $api = $keyboard->toApi();
        $this->assertSame(false, $api['resize_keyboard']);
        $this->assertSame(false, $api['one_time_keyboard']);
        $this->assertSame(false, $api['is_persistent']);
        $this->assertEqualsCanonicalizing(
            [[['text' => 'A'], ['text' => 'B']]],
            $api['keyboard']
        );
    }
}
