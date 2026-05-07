<?php

use Illuminate\Support\Facades\Log;
use App\Contracts\MessageProvider;
use App\Models\Message;

class NullSmsProvider implements MessageProvider
{
    public function send(Message $message): void
    {
        Log::info('No-op provider used', [
            'message_id' => $message->id,
        ]);
    }
}