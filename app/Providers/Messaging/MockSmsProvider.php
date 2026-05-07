<?php

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Contracts\MessageProvider;
use App\Models\Message;

class MockSmsProvider implements MessageProvider
{
    public function send(Message $message): void
    {
        Log::channel('stack')->info('Mock SMS Sent', [
            'message_id' => $message->id,
        ]);

        $message->update([
            'status' => 'sent',
            'sent_at' => now(),
            'provider_message_id' => Str::uuid(),
        ]);
    }
}