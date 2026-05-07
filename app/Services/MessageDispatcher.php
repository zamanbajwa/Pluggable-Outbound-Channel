<?php

namespace App\Services;

use App\Contracts\MessageProvider;
class MessageDispatcher
{
    public function driver(): MessageProvider
    {
        $driver = config('messaging.default');

        $class = config("messaging.drivers.$driver");

        return app($class);
    }
}