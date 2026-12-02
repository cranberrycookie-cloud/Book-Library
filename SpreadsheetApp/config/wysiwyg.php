<?php

return [
    /*
    |--------------------------------------------------------------------------
    | WYSIWYG Editor Configuration
    |--------------------------------------------------------------------------
    |
    | Mengatur editor rich-text untuk kolom catatan pada form peminjaman
    | dan halaman management system. Default menggunakan Quill (open-source).
    |
    */

    'enabled' => filter_var(env('WYSIWYG_ENABLED', true), FILTER_VALIDATE_BOOLEAN),

    'driver' => env('WYSIWYG_DRIVER', 'quill'),

    'max_length' => (int) env('WYSIWYG_MAX_LENGTH', 5000),

    'allowed_tags' => env(
        'WYSIWYG_ALLOWED_TAGS',
        '<p><br><strong><b><em><i><u><s><ul><ol><li><a><blockquote>'
    ),
];
