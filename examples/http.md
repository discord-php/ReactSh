# DiscordPHP-Http

`$discord->getHttpClient()` is the [DiscordPHP-Http](https://github.com/discord-php/DiscordPHP-Http) client the bot already uses, with its token and rate limits. Use it for any endpoint DiscordPHP doesn't wrap yet. Responses are decoded JSON objects, not Parts.

Start the bot with [`bot.php`](bot.php), then:

```php
>> $http = $discord->getHttpClient()
>> await $http->get(\Discord\Http\Endpoint::USER_CURRENT)
>> $_->username
```

`Endpoint::bind()` fills in the route parameters:

```php
>> $route = \Discord\Http\Endpoint::bind(\Discord\Http\Endpoint::CHANNEL_MESSAGES, '123456789012345678')
>> await $http->get($route.'?limit=5')
>> array_map(fn ($message) => $message->content, $_)
```

Sending a body works the same way. The client encodes arrays as JSON:

```php
>> await $http->post($route, ['content' => 'Sent with DiscordPHP-Http'])
>> await $http->patch(\Discord\Http\Endpoint::bind(\Discord\Http\Endpoint::CHANNEL_MESSAGE, '123456789012345678', $_->id), ['content' => 'Edited'])
```

A failed request rejects, so `await` prints Discord's error instead of throwing:

```php
>> await $http->get(\Discord\Http\Endpoint::bind(\Discord\Http\Endpoint::CHANNEL, '1'))
Rejected: Discord\Http\Exceptions\NotFoundException: ...
```
