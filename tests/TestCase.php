<?php

namespace Wikigods\LaravelAssertions\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use PHPUnit\Framework\ExpectationFailedException;
use Wikigods\LaravelAssertions\AssertionsServiceProvider;
use Wikigods\LaravelAssertions\LaravelAssertions;

abstract class TestCase extends Orchestra
{
    use LaravelAssertions;

    protected function getPackageProviders($app): array
    {
        return [AssertionsServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.locale', 'en');
        $app['config']->set('view.paths', [__DIR__.'/Fixtures/views']);
    }

    protected function defineRoutes($router): void
    {
        $router->get('posts', fn () => 'posts')->name('posts.index');
    }

    /**
     * Runs the callback and checks that it fails with exactly this message.
     */
    protected function assertFailsWith(string $message, callable $callback): void
    {
        try {
            $callback();
        } catch (ExpectationFailedException $e) {
            $this->assertSame($message, $e->getMessage());

            return;
        }

        $this->fail('The assertion should have failed.');
    }
}
