# DiscordPHP

Start the bot with [`bot.php`](bot.php). Once it prints `Connected as ...`, `$discord` is ready. Replace the ids with ones from your server; turn on Developer Mode in Discord to copy them.

## Look at the cache

These read what the gateway has already sent, so they return right away:

```php
>> $discord->username
>> $discord->guilds->count()
>> $guild = $discord->guilds->get('id', '123456789012345678')
>> $guild->name
>> $guild->channels->map(fn ($channel) => $channel->name)->toArray()
>> $guild->roles->find(fn ($role) => $role->name === 'Moderator')
```

## Fetch from Discord

Fetching sends a request, so it returns a promise. `await` prints the result once it arrives and stores it in `$_`:

```php
>> await $discord->users->fetch('123456789012345678')
>> $user = $_
>> $user->username
>> await $guild->members->fetch($user->id)
```

## Send a message

```php
>> $channel = $discord->getChannel('123456789012345678')
>> await $channel->sendMessage('Hello from the terminal')
>> $message = $_
>> await $message->react('👋')
>> await $message->edit(\Discord\Builders\MessageBuilder::new()->setContent('Edited from the terminal'))
```

## Listen to an event while you work

A listener added at the prompt runs on the same loop as the rest of the bot. Logging from it goes through the shell's `StdioHandler`, so it doesn't break up the prompt:

```php
>> $discord->on(\Discord\WebSockets\Event::MESSAGE_CREATE, fn ($message) => $discord->getLogger()->info("{$message->author->username}: {$message->content}"))
```
