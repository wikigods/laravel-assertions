<?php

namespace Wikigods\LaravelAssertions\Tests\Feature;

use Wikigods\LaravelAssertions\Tests\TestCase;

class AssertsViewsTest extends TestCase
{
    public function test_view_exists(): void
    {
        $this->assertViewExists('posts.index');
        $this->assertViewNotExists('posts.show');
    }

    public function test_view_exists_fails(): void
    {
        $this->assertFailsWith(
            'The [posts.show] view should exist.',
            fn () => $this->assertViewExists('posts.show'),
        );

        $this->assertFailsWith(
            'The [posts.index] view should not exist.',
            fn () => $this->assertViewNotExists('posts.index'),
        );
    }
}
