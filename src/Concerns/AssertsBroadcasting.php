<?php

namespace Wikigods\LaravelAssertions\Concerns;

use Wikigods\LaravelAssertions\Constraints\Broadcasting\BroadcastsOnChannelName;
use Wikigods\LaravelAssertions\Constraints\Broadcasting\BroadcastsOnChannelType;
use Wikigods\LaravelAssertions\Constraints\Broadcasting\DoesNotBroadcastToCurrentUser;
use Wikigods\LaravelAssertions\Support\ChannelType;

trait AssertsBroadcasting
{
    /**
     * Requires Broadcast::shouldReceive('socket')->andReturn($socketId) before
     * creating the event.
     */
    public static function assertDontBroadcastToCurrentUser(object $event, string $socketId = 'socket-id', string $message = ''): void
    {
        static::assertThat($event, new DoesNotBroadcastToCurrentUser($socketId), $message);
    }

    /**
     * @param  ChannelType|'public'|'private'|'presence'|'encrypted'  $channelType
     */
    public static function assertEventChannelType(ChannelType|string $channelType, object $event, string $message = ''): void
    {
        static::assertThat($event, new BroadcastsOnChannelType($channelType), $message);
    }

    public static function assertEventChannelName(string $channelName, object $event, string $message = ''): void
    {
        static::assertThat($event, new BroadcastsOnChannelName($channelName), $message);
    }
}
