<?php

namespace Wikigods\LaravelAssertions\Support;

use Illuminate\Container\Container;
use Illuminate\Support\Arr;

/**
 * Failure messages of the constraints.
 *
 * Inside a Laravel application they come from the translator (namespace
 * "assertions", publishable). Without an application (plain PHPUnit) the English
 * file of the package is used.
 */
final class Message
{
    private static ?array $fallback = null;

    public static function get(string $key, array $replace = []): string
    {
        $container = Container::getInstance();

        if ($container->bound('translator')) {
            $translator = $container->make('translator');

            if ($translator->has($line = "assertions::messages.{$key}")) {
                return $translator->get($line, $replace);
            }
        }

        self::$fallback ??= require __DIR__.'/../../resources/lang/en/messages.php';

        return self::replace(Arr::get(self::$fallback, $key, $key), $replace);
    }

    private static function replace(string $line, array $replace): string
    {
        // Longest keys first, so ":class" does not break ":classname".
        uksort($replace, fn ($a, $b) => mb_strlen($b) <=> mb_strlen($a));

        foreach ($replace as $key => $value) {
            $line = str_replace(':'.$key, (string) $value, $line);
        }

        return $line;
    }
}
