<?php

/*
 * A DiscordPHP bot with a ReactSh prompt in its terminal.
 *
 *     composer require team-reflex/discord-php discord-php/reactsh
 *     DISCORD_TOKEN=... php examples/bot.php
 *
 * Once the bot is ready, `$discord` is in scope at the `>>` prompt. The other
 * files in this folder are sessions to try at that prompt.
 */

declare(strict_types=1);

use Discord\Discord;
use Discord\WebSockets\Intents;
use Monolog\Level;
use Monolog\Logger;
use React\Sh\Shell;
use React\Sh\StdioHandler;

require __DIR__.'/../vendor/autoload.php';

// The shell takes the global ReactPHP loop, the same one Discord runs on, so the bot keeps
// handling events while you type.
$shell = new Shell();

// Log through the shell, so log lines don't break up the prompt. Info and up keeps it readable.
$logger = new Logger('bot', [new StdioHandler($shell->getStdio(), Level::Info)]);

$discord = new Discord([
    'token' => getenv('DISCORD_TOKEN'),
    'intents' => Intents::getDefaultIntents(),
    'logger' => $logger,
]);

$discord->on('init', function (Discord $discord) use ($shell) {
    // Everything defined here is a variable at the prompt: `$discord` for now.
    $shell->setScope(get_defined_vars());
    $shell->getStdio()->write("Connected as {$discord->username}. Try `ls`, or open the examples.".PHP_EOL);
});

$discord->run();
