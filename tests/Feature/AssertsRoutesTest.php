<?php

namespace Wikigods\LaravelAssertions\Tests\Feature;

use PHPUnit\Framework\Constraint\LogicalNot;
use Wikigods\LaravelAssertions\Constraints\Routes\RouteIsRegistered;
use Wikigods\LaravelAssertions\Tests\TestCase;

class AssertsRoutesTest extends TestCase
{
    public function test_route_registered(): void
    {
        $this->assertRouteRegistered('posts.index');
        $this->assertRouteNotRegistered('posts.destroy');
    }

    public function test_route_registered_fails(): void
    {
        $this->assertFailsWith(
            'The [posts.destroy] route should be registered.',
            fn () => $this->assertRouteRegistered('posts.destroy'),
        );
    }

    public function test_route_not_registered_fails(): void
    {
        $this->assertFailsWith(
            'The [posts.index] route should not be registered.',
            fn () => $this->assertRouteNotRegistered('posts.index'),
        );
    }

    public function test_custom_message_goes_first(): void
    {
        $this->assertFailsWith(
            "Admin routes\nThe [admin] route should be registered.",
            fn () => $this->assertRouteRegistered('admin', 'Admin routes'),
        );
    }

    public function test_constraint_works_with_phpunit_logical_not(): void
    {
        $this->assertThat('posts.destroy', new LogicalNot(new RouteIsRegistered));

        $this->assertFailsWith(
            'Failed asserting that The [posts.index] route should not be registered.',
            fn () => $this->assertThat('posts.index', new LogicalNot(new RouteIsRegistered)),
        );
    }
}
