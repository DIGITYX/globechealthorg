<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    // Google reviews on the home page (Places API, New). The key is restricted to the Places API
    // in Google Cloud. GOOGLE_PLACE_ID is optional: it is looked up once from the name if empty.
    // Website developer's credit pop-up: WhatsApp number (with country code) for "WhatsApp us".
    'digityx' => [
        'whatsapp' => env('DIGITYX_WHATSAPP'),
    ],

    // AI lectures for the study material (App\Support\LmsMedia): free, offline voice on our own server.
    'lms_media' => [
        'python' => env('LMS_MEDIA_PYTHON', '/opt/gahsc-media/venv/bin/python'),
        'voice' => env('LMS_MEDIA_VOICE', '/opt/gahsc-media/voices/en_US-lessac-medium.onnx'),
    ],

    'lms_translate' => [
        'python' => env('LMS_TRANSLATE_PYTHON', '/opt/gahsc-translate/venv/bin/python'),
        'packages' => env('LMS_TRANSLATE_PACKAGES', '/opt/gahsc-translate/packages'),
        // The model store is read-only to the web user, but Argos insists on a
        // writable HOME, so it gets one inside the app rather than in /opt.
        'home' => env('LMS_TRANSLATE_HOME', storage_path('app/lms-translate')),
        'threads' => env('LMS_TRANSLATE_THREADS', '2'),
        // Which translator makes each language. NLLB is the default because it
        // is the one that leaves the healthcare terms alone in Bengali too.
        'engine' => env('LMS_TRANSLATE_ENGINE', 'nllb'),
        'engine_for' => ['bn' => env('LMS_TRANSLATE_ENGINE_BN', 'nllb'), 'hi' => env('LMS_TRANSLATE_ENGINE_HI', 'nllb')],
        'nllb_python' => env('LMS_TRANSLATE_NLLB_PYTHON', '/opt/gahsc-nllb/venv/bin/python'),
        'nllb_model' => env('LMS_TRANSLATE_NLLB_MODEL', '/opt/gahsc-nllb/nllb-600m-int8'),
        'nllb_beam' => env('LMS_TRANSLATE_NLLB_BEAM', '4'),
    ],

    'google_places' => [
        'key' => env('GOOGLE_PLACES_KEY'),
        'place_id' => env('GOOGLE_PLACE_ID'),
        'search' => env('GOOGLE_PLACE_SEARCH', 'Globe Allied Healthcare Skill Council, Kolkata'),
        'cid' => env('GOOGLE_PLACE_CID', '9877722740814289760'),
    ],

];
