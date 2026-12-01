<?php

namespace Wikigods\LaravelAssertions\Concerns;

use Illuminate\Database\Eloquent\Model;
use Wikigods\LaravelAssertions\Constraints\Models\HasAppends;
use Wikigods\LaravelAssertions\Constraints\Models\HasCasts;
use Wikigods\LaravelAssertions\Constraints\Models\HasRouteKeyName;
use Wikigods\LaravelAssertions\Constraints\Models\HasUuidKey;

trait AssertsModels
{
    /**
     * @param  class-string<Model>|Model  $model
     */
    public static function assertRouteKeyName(string $expected, Model|string $model, string $message = ''): void
    {
        static::assertThat($model, new HasRouteKeyName($expected), $message);
    }

    /**
     * @param  class-string<Model>|Model  $model
     */
    public static function assertCasts(array $expected, Model|string $model, string $message = ''): void
    {
        static::assertThat($model, new HasCasts($expected), $message);
    }

    /**
     * @param  class-string<Model>|Model  $model
     */
    public static function assertAppends(array $expected, Model|string $model, string $message = ''): void
    {
        static::assertThat($model, new HasAppends($expected), $message);
    }

    public static function assertIsUuid(Model $model, string $message = ''): void
    {
        static::assertThat($model, new HasUuidKey, $message);
    }
}
