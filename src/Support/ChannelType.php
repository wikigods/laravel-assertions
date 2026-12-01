<?php

namespace Wikigods\LaravelAssertions\Support;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\EncryptedPrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;

enum ChannelType: string
{
    case Public = 'public';
    case Private = 'private';
    case Presence = 'presence';
    case Encrypted = 'encrypted';

    /**
     * @return class-string<Channel>
     */
    public function channelClass(): string
    {
        return match ($this) {
            self::Public => Channel::class,
            self::Private => PrivateChannel::class,
            self::Presence => PresenceChannel::class,
            self::Encrypted => EncryptedPrivateChannel::class,
        };
    }
}
