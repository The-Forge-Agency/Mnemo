<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Mnemo
    |--------------------------------------------------------------------------
    |
    | Public links shown in the UI. Both the hosted instance and self-hosted
    | forks share this codebase — everything is driven by environment vars.
    |
    */

    'github_repo_url' => env('MNEMO_GITHUB_REPO_URL', 'https://github.com/the-forge-agency/mnemo'),

    'coffee_url' => env('MNEMO_COFFEE_URL', 'https://buymeacoffee.com/tfa.the.forge.agency'),

];
