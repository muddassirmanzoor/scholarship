<?php

namespace App\Events;

use App\Models\Application;
use App\Models\ReviewLog;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ApplicationReviewed
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $application;
    public $reviewLog;

    /**
     * Create a new event instance.
     */
    public function __construct(Application $application, ReviewLog $reviewLog)
    {
        $this->application = $application;
        $this->reviewLog = $reviewLog;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }
} 