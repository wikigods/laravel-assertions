<?php

namespace Wikigods\LaravelAssertions\Constraints\Broadcasting;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Wikigods\LaravelAssertions\Constraints\Constraint;

/**
 * Base of the constraints that inspect a broadcast event ($other).
 */
abstract class BroadcastConstraint extends Constraint
{
    protected function broadcasts(mixed $other): bool
    {
        return $other instanceof ShouldBroadcast;
    }

    /**
     * Channels returned by broadcastOn(): one channel, several, or channel names
     * (Laravel treats plain strings as public channels).
     *
     * @return list<Channel>
     */
    protected function channels(ShouldBroadcast $event): array
    {
        $channels = $event->broadcastOn();

        return array_map(
            fn ($channel) => $channel instanceof Channel ? $channel : new Channel($channel),
            is_array($channels) ? array_values($channels) : [$channels],
        );
    }

    protected function notBroadcastMessage(mixed $other): string
    {
        return $this->trans('broadcast.should_broadcast', [
            'event' => is_object($other) ? $other::class : get_debug_type($other),
        ]);
    }
}
