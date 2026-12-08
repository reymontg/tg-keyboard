# tg-keyboard

A keyboard builder for Telegram Bot API & MTProto (MadelineProto) syntax.

Build, modify, convert and serialize Telegram keyboards with a fluent,
object-oriented API — one codebase, two output formats.

<div id="top"></div>

<!-- TABLE OF CONTENTS -->
<details>
  <summary>Table of Contents</summary>
  <ol>
    <li><a href="#requirements">Requirements</a></li>
    <li><a href="#installation">Installation</a></li>
    <li><a href="#usage">Usage</a>
        <ol>
            <li><a href="#defining-a-keyboard">Defining a Keyboard</a></li>
            <li><a href="#defining-buttons">Defining Buttons</a></li>
            <li>
                <a href="#bind-buttons-to-a-keyboard">Bind Buttons to a Keyboard</a>
                <ol>
                    <li><a href="#by-row">By Row</a></li>
                    <li><a href="#by-button">By Button</a></li>
                    <li><a href="#by-coordinates">By Coordinates</a></li>
                    <li><a href="#as-stack">As Stack</a></li>
                </ol>
            </li>
            <li><a href="#conditional-buttons">Conditional Buttons</a></li>
            <li><a href="#keyboardforcereply-and-keyboardhide">KeyboardForceReply and KeyboardHide</a></li>
            <li><a href="#keyboard-peer-type">Keyboard Peer Type</a></li>
            <li><a href="#buttons-color-and-emoji">Buttons Color & Emoji</a></li>
            <li>
                <a href="#convert-keyboards">Convert Keyboards (Bot API ↔ MTProto)</a>
                <ol>
                    <li><a href="#telegram-api">Telegram API</a></li>
                    <li><a href="#mtproto">MTProto</a></li>
                </ol>
            </li>
            <li><a href="#iterating-a-keyboard">Iterating a Keyboard</a></li>
        </ol>
    </li>
    <li><a href="#testing">Testing</a></li>
    <li><a href="#contributing">Contributing</a></li>
    <li><a href="#license">License</a></li>
  </ol>
</details>

## Requirements

- PHP 8.3+
- Composer

## Installation

Install the package using composer:

```shell
composer require reymon/tg-keyboard
```

<p align="right">(<a href="#top">back to top</a>)</p>

## Usage

If you need to create a keyboard you can use the classes provided by this
package as a drop-in replacement for raw arrays.

This is best explained with an example:

```php
use Reymon\Type\Button\KeyboardButton;
use Reymon\Type\Keyboard\KeyboardMarkup;

KeyboardMarkup::make()
    ->singleUse()
    ->button(KeyboardButton::makeText('Cancel'))
    ->button(KeyboardButton::makeText('OK'));
```

A `ReplyKeyboardMarkup` is created by calling the static `make()` method on
`KeyboardMarkup`. After that every field, like `singleUse()`, adds some
extras. Buttons are added with `button()`. We take a detailed look at that
later.

<p align="right">(<a href="#top">back to top</a>)</p>

### Defining a Keyboard

There are four keyboard types:

| Class | Bot API type | MTProto type |
|---|---|---|
| `KeyboardMarkup` | `ReplyKeyboardMarkup` | `replyKeyboardMarkup` |
| `KeyboardInline` | `InlineKeyboardMarkup` | `replyInlineMarkup` |
| `KeyboardForceReply` | `ForceReply` | `replyKeyboardForceReply` |
| `KeyboardHide` | `ReplyKeyboardRemove` | `replyKeyboardHide` |

Create a keyboard by calling the static `make()` method on its class, then
chain methods to set the fields available in the Bot API:

```php
KeyboardMarkup::make()
    ->placeholder('Type here...')
    ->alwaysShow()
    ->selective();
```

Every setter is fluent — it returns the same instance, so calls can be
chained freely. The equivalent plain constructor is also available:

```php
new KeyboardMarkup(
    resize:      true,   // resize_keyboard / resize
    singleUse:   true,   // one_time_keyboard / single_use
    alwaysShow:  true,   // is_persistent / persistent
    selective:   false,  // selective
    placeholder: null,   // input_field_placeholder / placeholder
);
```

<p align="right">(<a href="#top">back to top</a>)</p>

### Defining Buttons

Buttons are created through named constructors on `KeyboardButton` (reply
keyboards) or `InlineButton` (inline keyboards):

```php
use Reymon\Type\Button\KeyboardButton;
use Reymon\Type\Button\InlineButton;

$button = KeyboardButton::makePhone('Send my Contact');
$button->text(); // 'Send my Contact'
$button->text('Give me contact');
```

The same works for `InlineButton`:

```php
$button = InlineButton::makeUrl('hello', 'https://example.com');
$button->url(); // 'https://example.com'
$button->url('https://github.com');
```

All setters are fluent, so you can build a button inline inside the
keyboard call.

**Available reply keyboard buttons** (`KeyboardButton`):

| Factory | Bot API output |
|---|---|
| `makeText($text)` | `text` |
| `makePhone($text)` | `request_contact` |
| `makeLocation($text)` | `request_location` |
| `makePoll($text, PollType $type)` | `request_poll` |
| `makeWebapp($text, $url)` | `web_app` |
| `makeRequestUsers(...)` / `makeRequestGroup(...)` / `makeRequestChannel(...)` / `makeRequestBot(...)` | `request_users` / `request_chat` / `request_managed_bot` |

**Available inline keyboard buttons** (`InlineButton`):

| Factory | Bot API output |
|---|---|
| `makeUrl($text, $url)` | `url` |
| `makeCallback($text, $data)` | `callback_data` |
| `makeCopyText($text, $text)` | `copy_text` |
| `makeWebapp($text, $url)` | `web_app` |
| `makeLoginUrl($text, $url, ...)` | `login_url` |
| `makeGame($text)` | `callback_game` |
| `makeBuy($text)` | `pay` |
| `makeSwitchInline(...)` | `switch_inline_query` |
| `makeSwitchInlineCurrent($text, $query)` | `switch_inline_query_current_chat` |
| `makeSwitchInlineFilter(...)` | `switch_inline_query_chosen_chat` |

<p align="right">(<a href="#top">back to top</a>)</p>

### Bind Buttons to a Keyboard

The keyboard does not work without any buttons, so you need to pass the
buttons to the keyboard. There are a few ways to do this.

#### By Row

```php
KeyboardMarkup::make()
    ->row(
        KeyboardButton::makeText('Cancel'),
        KeyboardButton::makeText('OK')
    );
```

If you need more than one row, call `row()` multiple times:

```php
KeyboardInline::make()
    ->row(
        InlineButton::makeCallback('1', 'page-1'),
        InlineButton::makeCallback('2', 'page-2'),
        InlineButton::makeCallback('3', 'page-3')
    )
    ->row(
        InlineButton::makeCallback('prev', 'page-prev'),
        InlineButton::makeCallback('next', 'page-next')
    );
```

You can also add rows of buttons from arrays in one call:

```php
KeyboardInline::make()->callbacks(
    ['1' => 'page-1', '2' => 'page-2', '3' => 'page-3'],
    ['prev' => 'page-prev', 'next' => 'page-next'],
);
```

```php
KeyboardMarkup::make()->texts([
    'Cancel',
    'Ok',
]);
```

Convenience builders are also available directly on the keyboards:

For inline keyboards:

* `callback()` / `callbacks()`
* `url()` / `urls()`
* `copyText()`
* `webapp()`
* `loginUrl()`
* `game()`
* `buy()`
* `switchInline()` / `switchInlineCurrent()` / `switchInlineFilter()`

and for reply keyboards:

* `text()` / `texts()`
* `webapp()`
* `poll()` (and `pollQuiz()` / `pollRegular()`)
* `phone()` / `location()`
* `requestUsers()` / `requestGroup()` / `requestChannel()` / `requestBot()`

#### By Button

```php
KeyboardMarkup::make()
    ->button(KeyboardButton::makeText('First Button'))
    ->button(KeyboardButton::makeText('Second Button'));
```

If you need more than one row, call `row()` without arguments and continue
adding buttons:

```php
KeyboardInline::make()
    ->button(
        InlineButton::makeCallback('A', 'answer-a'),
        InlineButton::makeCallback('B', 'answer-b')
    )
    ->row()
    ->button(
        InlineButton::makeCallback('C', 'answer-c'),
        InlineButton::makeCallback('D', 'answer-d')
    );
```

It's up to you whether you define your buttons inline like in these
examples, or generate a whole row beforehand and pass the variable to the
`row()` method.

You can remove the last button with the `remove()` method:

```php
KeyboardInline::make()
    ->button(InlineButton::makeCallback('A', 'answer-a'))
    ->button(InlineButton::makeCallback('B', 'answer-b'))
    ->row()
    ->button(InlineButton::makeCallback('C', 'answer-c'))
    ->button(InlineButton::makeCallback('D', 'answer-d'))
    ->remove();
```

In this example the button `D` is removed. When the last row becomes empty
by removing its buttons, the row itself is removed as well.

#### By Coordinates

You can manipulate buttons at any coordinate you want. Note that
coordinates start from `0`, just like array indexes.

Imagine we have this keyboard:

```php
$keyboard = KeyboardInline::make()
    ->button(InlineButton::makeCallback('Numbers', 'Numbers'))
    ->button(InlineButton::makeCallback('Status', 'Status'))
    ->row()
    ->button(InlineButton::makeCallback('Add', 'Add'))
    ->button(InlineButton::makeCallback('Remove', 'Remove'));
```

`addToCoordinates(row, column, $button)` inserts a new button at the given
coordinate and shifts the following buttons of that row to the right:

![addToCoordinates](./assets/add-to-coordinates.png)

```php
$keyboard->addToCoordinates(0, 1, InlineButton::makeCallback('Middle', 'Middle'));
```

The result looks like this:

![addToCoordinatesResult](./assets/add-to-coordinates-result.png)

Unlike `addToCoordinates()`, `replaceIntoCoordinates(row, column, $button)`
replaces the button at the given coordinate. To replace `Add`:

```php
$keyboard->replaceIntoCoordinates(1, 0, InlineButton::makeCallback('Replaced Add', 'Add'));
```

![replaceIntoCoordinatesResult](./assets/replace-Into-coordinates-result.png)

You can also remove a button — and optionally the following `count` buttons
— by its coordinates:

```php
$keyboard->removeFromCoordinates(1, 0);      // remove a single button
$keyboard->removeFromCoordinates(0, 0, 2);   // remove two buttons from the start of row 0
```

When a row becomes empty by removal, the row itself is removed from the
keyboard.

<p align="right">(<a href="#top">back to top</a>)</p>

#### As Stack

If you want to add a bunch of buttons that each get a row of their own, use
the `stack()` method:

```php
KeyboardInline::make()
    ->stack(
        InlineButton::makeLoginUrl('Login', 'https://example.com/login'),
        InlineButton::makeUrl('Visit Homepage', 'https://example.com'),
    );
```

**You can mix and match the `row()`, `stack()` and `button()` methods as it
fits your needs.**

<p align="right">(<a href="#top">back to top</a>)</p>

### Conditional Buttons

Sometimes a button should only exist when a condition holds. The `when()`
and `whenButton()` methods keep that logic declarative and fluent:

```php
$isAdmin = /* ... */;

KeyboardInline::make()
    // Applies the callable only when the condition is truthy
    ->when($isAdmin, static fn (KeyboardInline $kb) => $kb->callback('Admin panel', 'admin'))
    // Adds a button when truthy — or a fallback button when falsy
    ->whenButton($isAdmin,
        InlineButton::makeCallback('Delete', 'delete'),
        InlineButton::makeCallback('Report', 'report'),
    );
```

- `when($condition, ?callable $then = null, ?callable $else = null)` runs
  `$then` or `$else` on the keyboard and returns the keyboard for chaining.
- `whenButton($condition, ?Button $button = null, ?Button $default = null, bool $row = false)`
  adds one of the two buttons (pass `row: true` to start a fresh row first).

<p align="right">(<a href="#top">back to top</a>)</p>

### KeyboardForceReply and KeyboardHide

`KeyboardForceReply` and `KeyboardHide` are used like a normal keyboard,
but they do not accept any buttons (calling `button()` throws a
`KeyboardException`):

```php
$keyboard = KeyboardHide::make();                 // ReplyKeyboardRemove
$keyboard = KeyboardHide::make(selective: true);
```

```php
KeyboardForceReply::make()                        // ForceReply
    ->placeholder('Reply here...')
    ->singleUse();                                // single_use (MTProto)
```

Both still support `selective()` and — for `KeyboardForceReply` — the
validated `placeholder()` (1–64 characters, throws `LengthException`
otherwise).

<p align="right">(<a href="#top">back to top</a>)</p>

### Keyboard Peer Type

Bots can request three kinds of peer: users, groups and channels.

```php
KeyboardMarkup::make()
    ->button(KeyboardButton::makeRequestUsers('Request for user', 0, bot: false));
```

```php
KeyboardMarkup::make()
    ->button(KeyboardButton::makeRequestGroup('Request for chat', 1));
```

```php
KeyboardMarkup::make()
    ->button(KeyboardButton::makeRequestChannel('Request for channel', 2));
```

**Or use the shorter keyboard syntax:**

```php
KeyboardMarkup::make()->requestUsers('Request for user', 0);
KeyboardMarkup::make()->requestGroup('Request for chat', 1);
KeyboardMarkup::make()->requestChannel('Request for broadcast', 2);
```

There is also `requestBot()` for requesting a managed bot:

```php
KeyboardMarkup::make()->requestBot('Create bot', 3, 'SuggestedName', 'suggested_username');
```

<p align="right">(<a href="#top">back to top</a>)</p>

### Buttons Color & Emoji

Every button supports an optional color and emoji id. These are extra
fields provided by this library (they are kept in the JSON representation
and dropped automatically where the target API does not support them):

```php
$button = KeyboardButton::makeText('Hello')
    ->setColor('red')      // enum Reymon\Type\Button\Color
    ->setEmojiId('42');

$button->clearEmojiId();   // reset back to null
```

Poll type buttons accept the `Reymon\Type\Button\PollType` enum:

```php
KeyboardMarkup::make()->poll('Make a poll', PollType::QUIZ);
```

<p align="right">(<a href="#top">back to top</a>)</p>

### Convert Keyboards

You can easily convert Telegram keyboards for further modification using
`fromBotApi()` or `fromMtproto()` (for
[MadelineProto](https://docs.madelineProto.xyz/)).

Both parsers are available on every keyboard class; the generic
`Keyboard::fromBotApi()` / `Keyboard::fromMtproto()` entry points detect
the keyboard type automatically.

#### Telegram API

```php
use Reymon\Type\Button\InlineButton;
use Reymon\Type\Keyboard\Keyboard;

$keyboard = Keyboard::fromBotApi([
    'inline_keyboard' => [
        [
            ['text' => 'Callback data', 'callback_data' => 'Some data'],
        ],
        [
            ['text' => 'Hide keyboard', 'callback_data' => 'HIDE'],
        ],
    ],
]);
$keyboard->button(InlineButton::makeCallback('End', 'End'));
// Convert to MTProto syntax:
$keyboard->toMtproto();
```

#### MTProto

```php
$keyboard = Keyboard::fromMtproto([
    '_' => 'replyInlineMarkup',
    'rows' => [
        [
            '_' => 'keyboardButtonRow',
            'buttons' => [
                ['_' => 'keyboardButtonCallback', 'text' => '1',  'data' => '0'],
                ['_' => 'keyboardButtonCallback', 'text' => '2',  'data' => '1'],
                ['_' => 'keyboardButtonCallback', 'text' => '🟢', 'data' => 'stat'],
                ['_' => 'keyboardButtonCallback', 'text' => '3',  'data' => '2'],
                ['_' => 'keyboardButtonCallback', 'text' => '4',  'data' => '3'],
            ],
        ],
    ],
]);
$keyboard->button(InlineButton::makeCallback('15', '14'));
// Convert to Bot API syntax:
$keyboard->toApi();

// Or serialize straight to JSON (Bot API format):
json_encode($keyboard);
```

### Iterating a Keyboard

`$keyboard` is a real object — you can modify it, and you can also iterate
over it, row by row:

```php
foreach ($keyboard as $row) {
    foreach ($row as $button) {
        printf("Text: %s Callback: %s\n", $button->text(), $button->callback());
    }
}
```

`count($keyboard)` returns the number of (non-empty) rows.

<p align="right">(<a href="#top">back to top</a>)</p>

## Testing

The package ships with a PHPUnit test suite compatible with PHPUnit 12 and
13. Run it with:

```shell
composer test
```

<p align="right">(<a href="#top">back to top</a>)</p>

## Contributing

Bug reports and pull requests are welcome. Please make sure `composer test`
passes and that new features come with tests. Bot API behavior should
always match the
[official Telegram Bot API documentation](https://core.telegram.org/bots/api),
and MTProto output should match the
[MadelineProto `ReplyMarkup` types](https://docs.madelineproto.xyz/API_docs/constructors/replyKeyboardMarkup.html).

<p align="right">(<a href="#top">back to top</a>)</p>

## License

Released under the MIT license. See [LICENSE](LICENSE) for details.
