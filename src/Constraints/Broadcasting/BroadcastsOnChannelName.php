<?php

namespace Wikigods\LaravelAssertions\Constraints\Broadcasting;

/**
 * The event ($other) broadcasts on a channel with the given name. The name can be
 * written with or without the prefix Laravel adds: "private-orders.1" or "orders.1".
 */
final class BroadcastsOnChannelName extends BroadcastConstraint
{
    private const PREFIXES = '/^(private-encrypted-|private-|presence-)/';

    public function __construct(private readonly string $name) {}

    public function toString(): string
    {
        return 'broadcasts on the '.$this->name.' channel';
    }

    protected function matches(mixed $other): bool
    {
        if (! $this->broadcasts($other)) {
            return false;
        }

        foreach ($this->channels($other) as $channel) {
            if ($channel->name === $this->name || preg_replace(self::PREFIXES, '', $channel->name) === $this->name) {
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

        return $this->trans('broadcast.channel_name', [
            'event' => $other::class,
            'channel' => $this->name,
            'actual' => implode(', ', array_map(fn ($channel) => $channel->name, $this->channels($other))),
        ]);
    }
}
