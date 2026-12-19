# DiscordPHP-Voice

Voice needs [DiscordPHP-Voice](https://github.com/discord-php/DiscordPHP-Voice) and its system requirements (ffmpeg, libopus, libdave, and the FFI and sodium extensions):

```sh
composer require discord-php-helpers/voice
```

Add `Intents::GUILD_VOICE_STATES` to the intents in [`bot.php`](bot.php) if your intents don't already include it, start the bot, then:

## Join and play

```php
>> $channel = $discord->getChannel('123456789012345678')
>> await $discord->joinVoiceChannel($channel)
>> $vc = $_
>> $vc->playFile('/path/to/song.mp3')
```

`playFile()` returns a promise that resolves when the track ends. Leave off `await` to keep using the prompt while it plays:

```php
>> $vc->pause()
>> $vc->unpause()
>> $vc->stop()
```

Volume can only change between tracks:

```php
>> $vc->setVolume(50)
>> await $vc->playFile('/path/to/song.mp3')
```

## Record

Each speaker gets their own file. The callback names it from their user id:

```php
>> $vc->record(\Discord\Voice\Recording\RecordingFormat::WAV, fn (string $userId) => sys_get_temp_dir()."/voice-{$userId}.wav")
>> $vc->stopRecording()
```

## Leave

```php
>> $discord->getVoiceClient($channel->guild_id) === $vc
>> $vc->close()
```
