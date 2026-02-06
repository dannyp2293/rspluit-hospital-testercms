<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AskDoctorSubmit
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $patientQuestion;
    public $marketingMail;

    /**
     * Create a new event instance.
     */
    public function __construct($patientQuestion, $marketingMail)
    {
        $this->patientQuestion = $patientQuestion;
        $this->marketingMail = $marketingMail;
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
