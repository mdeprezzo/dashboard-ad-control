<?php

return [
    'reminder' => [
        'expires_in' => env('REMINDER_EXPIRES_IN'),

        'max_attempt' => env('REMINDER_MAX_ATTEMPT', 3)
    ]
];