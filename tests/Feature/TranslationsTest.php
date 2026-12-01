<?php

namespace Wikigods\LaravelAssertions\Tests\Feature;

use Illuminate\Container\Container;
use Wikigods\LaravelAssertions\Support\Message;
use Wikigods\LaravelAssertions\Tests\Fixtures\Models\Post;
use Wikigods\LaravelAssertions\Tests\Fixtures\Models\User;
use Wikigods\LaravelAssertions\Tests\TestCase;

class TranslationsTest extends TestCase
{
    public function test_messages_follow_the_application_locale(): void
    {
        $this->app->setLocale('es');

        $this->assertFailsWith(
            'La ruta [admin] debería estar registrada.',
            fn () => $this->assertRouteRegistered('admin'),
        );

        $this->assertFailsWith(
            'La clave foránea de Post::author() debe ser [author_id], se obtuvo [user_id].',
            fn () => $this->assertBelongsTo(Post::class, 'author', User::class, 'author_id'),
        );
    }

    public function test_english_is_used_without_a_laravel_application(): void
    {
        $container = Container::getInstance();
        Container::setInstance(new Container);

        try {
            $this->assertSame(
                'The [admin] route should be registered.',
                Message::get('route.registered', ['route' => 'admin']),
            );
        } finally {
            Container::setInstance($container);
        }
    }
}
