# ReactSh

ReactPHP event loop REPL. Inspired by PsySH but doesn't block any event loop.

## Usage

```php
$shell = new Shell();

$shell->run(get_defined_vars());
```

or share the loop of a running process, such as a DiscordPHP bot:

```php
use Discord\Discord;
use React\Sh\Shell;
use React\Sh\StdioHandler;

$shell = new Shell(); // uses the global ReactPHP loop, the same one Discord uses
$logger = new Monolog\Logger('bot', [new StdioHandler($shell->getStdio())]);
$discord = new Discord(['token' => '...', 'logger' => $logger]);

$discord->on('init', function (Discord $discord) use ($shell) {
    $shell->setScope(get_defined_vars());
});

$discord->run();
```

Type any PHP expression at the `>>` prompt. Variables you assign stay in scope, and `$_` holds the last result.

| Command | What it does |
| --- | --- |
| `await <expression>` | Waits for a promise without blocking the loop, then prints its result (or the rejection) |
| `ls` | Lists the variables in scope |
| `clear`, `cls` | Clears the screen |
| `exit`, `quit` | Stops the loop |

See [examples](examples) for sessions with DiscordPHP, DiscordPHP-Http and DiscordPHP-Voice.

Requires react/promise 2.8 or 3, and works with Monolog 2 or 3.

## License

MIT License. See [LICENSE](LICENSE).

## Credits

- [David Cole](mailto:david.cole1340@gmail.com)
