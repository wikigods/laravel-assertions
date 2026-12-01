<?php

namespace Wikigods\LaravelAssertions\Constraints\Broadcasting;

use Wikigods\LaravelAssertions\Support\ChannelType;

/**
 * The event ($other) broadcasts on at least one channel of the given type. The
 * class is compared exactly: a private channel is not a public one.
 */
final class BroadcastsOnChannelType extends BroadcastConstraint
{
    private readonly ChannelType $type;

    public function __construct(ChannelType|string $type)
    {
        $this->type = $type instanceof ChannelType ? $type : ChannelType::from($type);
    }

    public function toString(): string
    {
        return 'broadcasts on a '.$this->type->value.' channel';
    }

    protected function matches(mixed $other): bool
    {
        if (! $this->broadcasts($other)) {
            return false;
        }

        foreach ($this->channels($other) as $channel) {
            if ($channel::class === $this->type->channelClass()) {
                return true;
            }
        }

        return false;
    }

    protected function message(mixed $other): string
    {
        if (! $this->broadcasts($other)) {
            return $this->notBroadcastMessage($other);
        }

        return $this->trans('broadcast.channel_type', [
            'event' => $other::class,
            'type' => $this->type->value,
        ]);
    }
}
