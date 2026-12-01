<?php

namespace Wikigods\LaravelAssertions\Concerns;

use Wikigods\LaravelAssertions\Constraints\Not;
use Wikigods\LaravelAssertions\Constraints\Routes\RouteIsRegistered;

trait AssertsRoutes
{
    public static function assertRouteRegistered(string $name, string $message = ''): void
    {
        static::assertThat($name, new RouteIsRegistered, $message);
    }

    public static function assertRouteNotRegistered(string $name, string $message = ''): void
    {
        static::assertThat($name, new Not(new RouteIsRegistered), $message);
    }
}
