# Examples

Each example starts from [`bot.php`](bot.php): a DiscordPHP bot that defines `$discord` and hands it to a ReactSh prompt in the same terminal, on the same event loop.

```sh
composer require team-reflex/discord-php discord-php/reactsh
DISCORD_TOKEN=your-bot-token php examples/bot.php
```

Then try the sessions at the `>>` prompt:

| File | Shows |
| --- | --- |
| [discordphp.md](discordphp.md) | Reading the cache, fetching and sending through Parts and repositories |
| [http.md](http.md) | Calling any REST endpoint with DiscordPHP-Http, the client `$discord` already holds |
| [voice.md](voice.md) | Joining a voice channel, playing, pausing and recording with DiscordPHP-Voice |

## How the prompt works

- Each line is one PHP expression. There are no `use` imports, so write class names in full (`\Discord\Http\Endpoint`).
- Assignments stick: `$guild = $discord->guilds->first()` keeps `$guild` for later lines.
- `$_` holds the last result.
- Most DiscordPHP calls return a promise. Put `await` in front to print what it resolves to without blocking the bot. A rejection prints as `Rejected: Class: message`.
- `ls` lists the variables in scope, `clear` or `cls` clears the screen, and `exit` stops the bot.
