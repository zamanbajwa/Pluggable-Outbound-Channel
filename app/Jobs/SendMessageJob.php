<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Message;
use App\Services\MessageDispatcher;

class SendMessageJob implements ShouldQueue
{
    use Queueable;
    public $tries = 3;
    /**
     * Create a new job instance.
     */
    public function __construct(public Message $message)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(MessageDispatcher $dispatcher): void
    {
        if ($this->message->status === 'sent') {
            return;
        }

        $dispatcher->driver()->send($this->message);
    }
}
