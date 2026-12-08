<?php declare(strict_types=1);

namespace Reymon\Type\Keyboard\Test\Buttons;

use PHPUnit\Framework\TestCase;
use Reymon\Type\Button\KeyboardButton;
use Reymon\Type\Button\PollType;

class KeyboardButtonTest extends TestCase
{
    public function testPeer(): void
    {
        $button0 = KeyboardButton::makeRequestBot('hello', 0);
        $button1 = KeyboardButton::makeRequestUsers('hello', 0);
        $button2 = KeyboardButton::makeRequestGroup('hello', 0);
        $button3 = KeyboardButton::makeRequestChannel('hello', 0);
        $rawButton0 = [
            'text' => 'hello',
            'request_managed_bot' => [
                'request_id' => 0,
            ]
        ];
        $rawButton1 = [
            'text' => 'hello',
            'request_users' => [
                'max_quantity' => 1,
                'request_id'   => 0,
                'request_name'  => false,
                'request_photo' => false,
                'request_username' => false,
            ]
        ];
        $rawButton2 = [
            'text' => 'hello',
            'request_chat' => [
                'request_id' => 0,
                'request_title' => false,
                'request_photo' => false,
                'request_username' => false,
                'chat_is_channel'  => false,
            ]
        ];
        $rawButton3 = [
            'text' => 'hello',
            'request_chat' => [
                'request_id' => 0,
                'request_photo' => false,
                'request_title' => false,
                'request_username' => false,
                'chat_is_channel'  => true,
            ]
        ];

        $this->assertEqualsCanonicalizing($button0->toApi(), $rawButton0);
        $this->assertEqualsCanonicalizing($button1->toApi(), $rawButton1);
        $this->assertEqualsCanonicalizing($button2->toApi(), $rawButton2);
        $this->assertEqualsCanonicalizing($button3->toApi(), $rawButton3);
    }

    public function testWebApp(): void
    {
        $button = KeyboardButton::makeWebApp('hello', 'https://example.com');
        $expected = [
            'text' => 'hello',
            'web_app' => [
                'url' => 'https://example.com'
            ],
        ];

        $this->assertEqualsCanonicalizing($button->toApi(), $expected);
    }

    public function testText(): void
    {
        $button = KeyboardButton::makeText('hello');
        $expected = [
            'text' => 'hello'
        ];

        $this->assertEqualsCanonicalizing($button->toApi(), $expected);
    }

    public function testPhone(): void
    {
        $button = KeyboardButton::makePhone('send-phone');
        $expected = [
            'text' => 'send-phone',
            'request_contact' => true,
        ];

        $this->assertEqualsCanonicalizing($button->toApi(), $expected);
    }

    public function testLocation(): void
    {
        $button = KeyboardButton::makeLocation('send-location');
        $expected = [
            'text' => 'send-location',
            'request_location' => true,
        ];

        $this->assertEqualsCanonicalizing($button->toApi(), $expected);
    }

    public function testPoll(): void
    {
        $button = KeyboardButton::makePoll('send-poll', PollType::QUIZ);
        $expected = [
            'text' => 'send-poll',
            'request_poll' => 'quiz',
        ];

        $this->assertJsonStringEqualsJsonString(\json_encode($button), \json_encode($expected));
    }

    // public function testProfile(): void
    // {
    //     $button = KeyboardButton::Profile('send-profile', 777000);
    //     $rawButton = [
    //         'text' => 'send-profile',
    //         'url' => "tg://user?id=777000",
    //     ];
    //     $this->assertJsonStringEqualsJsonString(\json_encode($button), \json_encode($rawButton));
    // }
}
