<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Community
    |--------------------------------------------------------------------------
    |
    | The community this deployment serves and the blocks residents can pick
    | when they register or file a waste report.
    |
    */

    'community' => env('WASTEWISE_COMMUNITY', 'Desa Mentari'),

    'blocks' => range(1, 10),

    /*
    |--------------------------------------------------------------------------
    | Demo Mode
    |--------------------------------------------------------------------------
    |
    | When enabled, the interface labels all figures as demo data, the login
    | screen offers one-tap demo accounts and management can restore the
    | starting dataset. Disable this for a real pilot.
    |
    */

    'demo_mode' => (bool) env('WASTEWISE_DEMO_MODE', true),

    'demo_password' => 'password',

    /*
    |--------------------------------------------------------------------------
    | Recyclable Materials & Sample Reward Rates
    |--------------------------------------------------------------------------
    |
    | Rates are in RM per verified kilogram. They are SAMPLE rates used until
    | the reward arrangement with the recycling partner has been agreed.
    |
    */

    'currency' => 'RM',

    'materials' => [
        'paper' => ['label' => 'Paper & cardboard', 'rate' => 0.20],
        'plastic' => ['label' => 'Plastic', 'rate' => 0.30],
        'metal' => ['label' => 'Aluminium & metal', 'rate' => 1.50],
        'glass' => ['label' => 'Glass', 'rate' => 0.10],
        'e_waste' => ['label' => 'E-waste', 'rate' => 0.80],
        'cooking_oil' => ['label' => 'Used cooking oil', 'rate' => 1.00],
    ],

    /*
    |--------------------------------------------------------------------------
    | Waste Report Categories
    |--------------------------------------------------------------------------
    */

    'report_categories' => [
        'overflowing_bin' => ['label' => 'Overflowing bin', 'icon' => 'bin'],
        'illegal_dumping' => ['label' => 'Illegal dumping', 'icon' => 'truck'],
        'missed_collection' => ['label' => 'Missed collection', 'icon' => 'clock'],
        'bulky_waste' => ['label' => 'Bulky waste', 'icon' => 'sofa'],
        'other' => ['label' => 'Something else', 'icon' => 'more'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Photo Uploads
    |--------------------------------------------------------------------------
    |
    | Photos are resized in the browser and stored in the database, so they
    | work on serverless hosting. Limits are per photo, in kilobytes.
    |
    */

    'uploads' => [
        'max_photos' => 3,
        'max_kilobytes' => 3072,
    ],

    /*
    |--------------------------------------------------------------------------
    | AI Recycling Guide
    |--------------------------------------------------------------------------
    |
    | Any OpenAI-compatible chat completions endpoint can be used. When no key
    | is configured, or the service fails, the guide falls back to local
    | keyword matching and residents can still browse the full list.
    |
    */

    // Defaults to Google Gemini's free tier through its OpenAI-compatible API.
    // The key is a secret: set WASTEWISE_AI_API_KEY only as a host environment
    // variable (e.g. a Sensitive variable on Vercel), never in a committed file.
    'ai' => [
        'enabled' => (bool) env('WASTEWISE_AI_ENABLED', true),
        'base_url' => env('WASTEWISE_AI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta/openai'),
        'api_key' => env('WASTEWISE_AI_API_KEY'),
        'model' => env('WASTEWISE_AI_MODEL', 'gemini-3.5-flash-lite'),
        'timeout' => (int) env('WASTEWISE_AI_TIMEOUT', 8),
    ],

    /*
    |--------------------------------------------------------------------------
    | Languages
    |--------------------------------------------------------------------------
    |
    | Offered by the language switch. Translations live in lang/{code}.json;
    | English is the source text, so it needs no file.
    |
    */

    'locales' => [
        'en' => 'English',
        'ms' => 'Bahasa Melayu',
    ],
];
