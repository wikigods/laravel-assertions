<?php

namespace Wikigods\LaravelAssertions\Tests\Feature;

use Illuminate\Support\Facades\Broadcast;
use Wikigods\LaravelAssertions\Support\ChannelType;
use Wikigods\LaravelAssertions\Tests\Fixtures\Events\NewsPublished;
use Wikigods\LaravelAssertions\Tests\Fixtures\Events\OrderShipped;
use Wikigods\LaravelAssertions\Tests\Fixtures\Events\PlainEvent;
use Wikigods\LaravelAssertions\Tests\TestCase;

class AssertsBroadcastingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Broadcast::shouldReceive('socket')->andReturn('socket-id');
    }

    public function test_dont_broadcast_to_current_user(): void
    {
        $this->assertDontBroadcastToCurrentUser(new OrderShipped);
    }

    public function test_dont_broadcast_to_current_user_fails(): void
    {
        $this->assertFailsWith(
            'The '.NewsPublished::class.' event must call dontBroadcastToCurrentUser() in the constructor.',
            fn () => $this->assertDontBroadcastToCurrentUser(new NewsPublished),
        );

        $this->assertFailsWith(
            PlainEvent::class.' must implement ShouldBroadcast.',
            fn () => $this->assertDontBroadcastToCurrentUser(new PlainEvent),
        );
    }

    public function test_channel_type(): void
    {
        $this->assertEventChannelType('private', new OrderShipped);
        $this->assertEventChannelType(ChannelType::Private, new OrderShipped);
        $this->assertEventChannelType('public', new NewsPublished);
        $this->assertEventChannelType('presence', new NewsPublished);
    }

    public function test_channel_type_fails(): void
    {
        $this->assertFailsWith(
            'The '.OrderShipped::class.' event must broadcast on a public channel.',
            fn () => $this->assertEventChannelType('public', new OrderShipped),
        );
    }

    public function test_channel_name(): void
    {
        $this->assertEventChannelName('private-orders.1', new OrderShipped);
        $this->assertEventChannelName('orders.1', new OrderShipped);
        $this->assertEventChannelName('chat', new NewsPublished);
        $this->assertEventChannelName('alerts', new NewsPublished);
    }

    public function test_channel_name_fails(): void
    {
        $this->assertFailsWith(
            'The '.OrderShipped::class.' event must broadcast on the [orders.2] channel, it broadcasts on [private-orders.1].',
            fn () => $this->assertEventChannelName('orders.2', new OrderShipped),
        );
    }
}
