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

    /*
    |--------------------------------------------------------------------------
    | Rich text editor images
    |--------------------------------------------------------------------------
    |
    | Constraints applied to images uploaded through TinyMCE. Files that
    | exceed the configured width or height are rejected by validation while
    | the upload trait still scales down as a defensive fallback.
    |
    */
    'editor_images' => [
        'directory' => 'images',
        'max_width' => (int) env('EDITOR_IMAGE_MAX_WIDTH', 1920),
        'max_height' => (int) env('EDITOR_IMAGE_MAX_HEIGHT', 1920),
        'source_max_width' => (int) env('EDITOR_IMAGE_SOURCE_MAX_WIDTH', 6000),
        'source_max_height' => (int) env('EDITOR_IMAGE_SOURCE_MAX_HEIGHT', 6000),
    ],

    'notifications' => [
        'chunk_size' => (int) env('POST_CREATED_NOTIFICATION_CHUNK', 100),
        'email_sample_size' => (int) env('POST_CREATED_EMAIL_SAMPLE', 10),
        'bento_monthly_limit' => (int) env('BENTO_MONTHLY_LIMIT', 300),
    ],
];
