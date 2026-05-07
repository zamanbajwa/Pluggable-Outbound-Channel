<?php

namespace App\Contracts;

use App\Models\Message;

interface MessageProvider
{
    public function send(Message $message): void;
}