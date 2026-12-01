<?php

namespace Wikigods\LaravelAssertions\Tests\Fixtures\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class NewsPublished implements ShouldBroadcast
{
    use InteractsWithSockets;

    public function broadcastOn(): array
    {
        return [new Channel('news'), new PresenceChannel('chat'), 'alerts'];
    }
}
