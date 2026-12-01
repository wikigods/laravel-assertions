<?php

namespace Wikigods\LaravelAssertions;

use Illuminate\Support\ServiceProvider;

class AssertionsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'assertions');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../resources/lang' => $this->app->langPath('vendor/assertions'),
            ], 'assertions-translations');
        }
    }
}
