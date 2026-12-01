<?php

namespace Wikigods\LaravelAssertions\Concerns;

use Wikigods\LaravelAssertions\Constraints\Classes\UsesTrait;
use Wikigods\LaravelAssertions\Constraints\Not;

trait AssertsClasses
{
    public static function assertClassUsesTrait(string $trait, object|string $class, string $message = ''): void
    {
        static::assertThat($class, new UsesTrait($trait), $message);
    }

    public static function assertClassNotUsesTrait(string $trait, object|string $class, string $message = ''): void
    {
        static::assertThat($class, new Not(new UsesTrait($trait)), $message);
    }
}
