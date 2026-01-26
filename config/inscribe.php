<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Templates Directory
    |--------------------------------------------------------------------------
    |
    | The directory where template files are stored. Template names use
    | dot notation that maps to the directory structure:
    |
    | 'email.welcome' => resources/inscribe/email/welcome.md
    | 'notifications.alert' => resources/inscribe/notifications/alert.md
    |
    */

    'path' => resource_path('inscribe'),

    /*
    |--------------------------------------------------------------------------
    | File Extension
    |--------------------------------------------------------------------------
    |
    | The file extension for templates. Markdown is recommended for
    | readability and syntax highlighting in editors.
    |
    */

    'extension' => '.md',

    /*
    |--------------------------------------------------------------------------
    | Default Separator
    |--------------------------------------------------------------------------
    |
    | The default separator used between template parts when building.
    | Can be overridden per-build using ->separator() method.
    |
    | Examples:
    | '\n'   - single newline (default)
    | '\n\n' - double newline (paragraph break)
    | ''     - no separator (concatenate directly)
    | ' | '  - custom delimiter
    |
    */

    'separator' => '\n',

    /*
    |--------------------------------------------------------------------------
    | List Command Settings
    |--------------------------------------------------------------------------
    |
    | Settings for the inscribe:list artisan command.
    |
    | max_display: Maximum number of templates to show by default.
    |              Use --all flag to bypass this limit.
    |
    */

    'list' => [
        'max_display' => 100,
    ],

];
