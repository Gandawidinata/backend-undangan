<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UcapanCreated implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public $ucapan;

    public function __construct($ucapan)
    {
        $this->ucapan = $ucapan;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('ucapan-channel'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'ucapan.created';
    }
}