<?php declare(strict_types=1);

namespace Reymon\Type\Keyboard\Test\Buttons;

use PHPUnit\Framework\TestCase;
use Reymon\Type\Button\InlineButton;

class InlineButtonsTest extends TestCase
{
    public function testBuy(): void
    {
        $button = InlineButton::makeBuy('hello');
        $expected = [
            'text' => 'hello',
            'pay' => true,
        ];

        $this->assertEqualsCanonicalizing($button->toApi(), $expected);
    }

    public function testGame(): void
    {
        $button = InlineButton::makeGame('hello');
        $expected = [
            'text' => 'hello',
            'callback_game' => '',
        ];

        $this->assertEqualsCanonicalizing($button->toApi(), $expected);
    }

    public function testUrl(): void
    {
        $button = InlineButton::makeUrl('hello', 'https://example.com');
        $expected = [
            'text' => 'hello',
            'url' => 'https://example.com',
        ];

        $this->assertEqualsCanonicalizing($button->toApi(), $expected);
    }

    public function testCallbackData(): void
    {
        $button = InlineButton::makeCallback('hello', 'hello-callback');
        $expected = [
            'text' => 'hello',
            'callback_data' => 'hello-callback',
        ];

        $this->assertEqualsCanonicalizing($button->toApi(), $expected);
    }

    public function testCopyText(): void
    {
        $button = InlineButton::makeCopyText('hello', 'hello-copy');
        $expected = [
            'text' => 'hello',
            'copy_text' => ['text' => 'hello-copy'],
        ];

        $this->assertEqualsCanonicalizing($button->toApi(), $expected);
    }

    public function testLoginUrl(): void
    {
        $button1 = InlineButton::makeLoginUrl('please-login', 'https://example.com');
        $button2 = InlineButton::makeLoginUrl('please-login', 'https://example.com', 'bye');
        $button3 = InlineButton::makeLoginUrl('please-login', 'https://example.com', 'bye', 'mahdi', true);
        $rawButton1 = [
            'login_url' => [
                'url' => 'https://example.com',
                'request_write_access' => false,
            ],
            'text' => 'please-login',
        ];
        $rawButton2 = [
            'login_url' => [
                'url' => 'https://example.com',
                'forward_text' => 'bye',
                'request_write_access' => false,
            ],
            'text' => 'please-login',
        ];
        $rawButton3 = [
            'login_url' => [
                'url' => 'https://example.com',
                'forward_text' => 'bye',
                'bot_username' => 'mahdi',
                'request_write_access' => true,
            ],
            'text' => 'please-login',
        ];

        $this->assertEqualsCanonicalizing($button1->toApi(), $rawButton1);
        $this->assertEqualsCanonicalizing($button2->toApi(), $rawButton2);
        $this->assertEqualsCanonicalizing($button3->toApi(), $rawButton3);
    }

    public function testSwitchInline(): void
    {
        $button1 = InlineButton::makeSwitchInline('hello', 'test');
        $button2 = InlineButton::makeSwitchInlineCurrent('hello', 'test');
        $button3 = InlineButton::makeSwitchInlineFilter('hello', 'test');
        $rawButton1 = [
            'switch_inline_query' => 'test',
            'text' => 'hello'
        ];
        $rawButton2 = [
            'switch_inline_query_current_chat' => 'test',
            'text' => 'hello'
        ];
        $rawButton3 = [
            'switch_inline_query_chosen_chat' => ['allow_user_chats' => true, 'query' => 'test'],
            'text' => 'hello'
        ];

        $this->assertEqualsCanonicalizing($button1->toApi(), $rawButton1);
        $this->assertEqualsCanonicalizing($button2->toApi(), $rawButton2);
        $this->assertEqualsCanonicalizing($button3->toApi(), $rawButton3);
    }
}
