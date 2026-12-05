<?php

return [
    'scheduled_publishing' => [
        'per_minute' => (int) env('SCHEDULED_POSTS_PER_MINUTE', 30),
        'batch_size' => (int) env('SCHEDULED_POSTS_BATCH_SIZE', 500),
    ],

    /*
    |--------------------------------------------------------------------------
    | Maximum scheduling window
    |--------------------------------------------------------------------------
    |
    | How many days ahead a user may schedule a post. This value is shared by
    | the validation rule and the browser date picker constraints.
    |
    */
    'max_schedule_days' => (int) env('SCHEDULED_POSTS_MAX_DAYS', 30),

    'notifications' => [
        'chunk_size' => (int) env('POST_CREATED_NOTIFICATION_CHUNK', 100),
        'email_sample_size' => (int) env('POST_CREATED_EMAIL_SAMPLE', 10),
        'bento_monthly_limit' => (int) env('BENTO_MONTHLY_LIMIT', 300),
    ],
];
