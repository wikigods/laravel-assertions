<?php

namespace Wikigods\LaravelAssertions\Constraints\Broadcasting;

/**
 * The event ($other) called dontBroadcastToCurrentUser(), so its socket is the
 * one returned by Broadcast::socket() in the test:
 *
 *     Broadcast::shouldReceive('socket')->andReturn('socket-id');
 */
final class DoesNotBroadcastToCurrentUser extends BroadcastConstraint
{
    public function __construct(private readonly string $socketId = 'socket-id') {}

    public function toString(): string
    {
        return 'does not broadcast to the current user';
    }

    protected function matches(mixed $other): bool
    {
        return $this->broadcasts($other) && ($other->socket ?? null) === $this->socketId;
    }

    protected function message(mixed $other): string
    {
        if (! $this->broadcasts($other)) {
            return $this->notBroadcastMessage($other);
        }

        return $this->trans('broadcast.dont_broadcast_to_current_user', ['event' => $other::class]);
    }
}
