<?php

return [

    'default' => env('MESSAGE_DRIVER', 'null'),

    'drivers' => [

        'mock' => MockSmsProvider::class,

        'null' => NullSmsProvider::class,
    ],
];