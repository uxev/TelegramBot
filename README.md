# TelegramBot

Library for easy creation of telegram bots

# Requirements

- PHP 7.25+

# Install

Add in your composer.json:

```php
"repositories": [
    {
        "type": "path",
        "url": "../TelegramBot"
    }
]
```

In the url, specify the relative or full path to the folder with the library

And run:

```
composer require "uxev/telegrambot @dev"
```

# The simplest bot

Example:

```php
<?php

require 'vendor/autoload.php';

$bot_token = 'YOUR_BOT_TOKEN';

$bot = new TelegramBot\Bot($bot_token);
$r = $bot->getRouter();

$r->command('start', static function($update) {
    $update->answer("Welcome, {$update->message->from->first_name}!");
});

$r->message('hi', static function($update) {
    $update->answer('Hello!');
});

$bot->polling();
```

With webhook:

Read our [documentation about webhooks](docs/05_WEBHOOK.md)

# Documentation

[Documentation](docs/00_MAIN.md)

# Live development

Make a script **dev.sh**:

```bash
#!/bin/sh
while true; do
    php bot.php
done
```

And replace **bot.php** with the file with the bot entry point

Make the file executable

And process requests using this function:

```php
$bot->handleUpdatesAndDrop();
```

Run **dev.sh** and develop

If you plan to run production, then it is better to use $bot->polling() for better performance

# Donate

In future

# Testing

Run command:
```
composer run tests
```

# Contributing

Use this library and report bugs in issues