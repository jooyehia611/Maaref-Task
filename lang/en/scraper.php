<?php

return [

    'meta' => [
        'title' => 'YouTube Course Scraper',
    ],

    'nav' => [
        'brand' => 'YouTube Course Scraper',
        'language_label' => 'Language',
        'lang_en' => 'English',
        'lang_ar' => 'العربية',
    ],

    'hero' => [
        'title' => 'Collect educational courses from YouTube',
        'lead' => 'Enter categories (one per line), then start fetching.',
    ],

    'alert' => [
        'close' => 'Close',
        'error_title' => 'Request could not be sent',
    ],

    'queue' => [
        'note_title' => 'Queue worker reminder',
        'note_before' => 'In your project folder run',
        'note_after' => 'then refresh the page after the job finishes.',
    ],

    'form' => [
        'categories' => 'Categories',
        'placeholder' => "Marketing\nProgramming\nGraphic Design",
        'help' => 'One line = one category. Do not use commas on the same line. Remove empty lines before submitting.',
        'start' => 'Start fetching',
        'sending' => 'Sending…',
    ],

    'help' => [
        'title' => 'Runbook & reducing errors',
        'items' => [
            '<strong>Keys:</strong> Set <code>GROQ_API_KEY</code> and <code>YOUTUBE_DATA_API_KEY</code> in <code>.env</code> then run <code>php artisan config:clear</code>.',
            '<strong>Folder:</strong> Run commands from the same project folder as <code>php artisan serve</code>.',
            '<strong>Queue:</strong> When <code>QUEUE_CONNECTION=database</code>, keep <code>php artisan queue:work</code> running while fetching.',
            '<strong>No queue:</strong> For quick tests set <code>QUEUE_CONNECTION=sync</code> in <code>.env</code> then <code>config:clear</code>.',
            '<strong>After run:</strong> Refresh the page. If the count stays 0, check <code>storage/logs/laravel.log</code> or <code>php artisan queue:failed</code>.',
            '<strong>Limits:</strong> At most 8 fetch requests per minute (rate limit).',
        ],
    ],

    'courses' => [
        'title' => 'Discovered courses',
        'filter_hint' => 'Use tabs to filter results',
        'all' => 'All (:count)',
        'lessons' => ':count lessons',
        'playlist' => 'Playlist',
        'empty_title' => 'No courses yet',
        'empty_body' => 'Submit categories above. If you use the database queue, keep the worker running, then refresh the page.',
    ],

    'footer' => [
        'env' => 'Environment',
    ],

    'flash' => [
        'sync_done' => 'Fetch completed (sync). Refresh the page if results are not visible yet.',
    ],

    'validation' => [
        'categories_required' => 'Enter at least one non-empty category line.',
        'too_many_categories' => 'Too many categories (maximum: :max).',
        'line_too_long' => 'Category on line :line exceeds :max characters.',
        'groq_missing' => 'GROQ_API_KEY is not set in .env — create a key at console.groq.com then run: php artisan config:clear',
        'groq_prefix' => 'Groq keys must start with gsk_ — copy the full key from the Groq console (Keys).',
        'youtube_missing' => 'YOUTUBE_DATA_API_KEY is not set in .env — Google Cloud → Credentials → Create credentials → API key, then: php artisan config:clear',
        'youtube_short' => 'YouTube API key looks too short — copy the full key.',
    ],

];
