<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    | Keep your existing services here. If you already have this file,
    | merge the "openai" block below into your existing array.
    */

    'openai' => [
        'key' => env('OPENAI_API_KEY_DEFAULT'),
        'organization' => env('OPENAI_ORG_ID_DEFAULT'),
    ],

];
