<?php

namespace Wikigods\LaravelAssertions\Concerns;

use Wikigods\LaravelAssertions\Constraints\Not;
use Wikigods\LaravelAssertions\Constraints\Views\ViewExists;

trait AssertsViews
{
    public static function assertViewExists(string $view, string $message = ''): void
    {
        static::assertThat($view, new ViewExists, $message);
    }

    public static function assertViewNotExists(string $view, string $message = ''): void
    {
        static::assertThat($view, new Not(new ViewExists), $message);
    }
}
