<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Maximum Upload Size (in Kilobytes)
    |--------------------------------------------------------------------------
    | Effective limit will always be min(max_kb, php_ini_upload_max, php_ini_post_max).
    */
    'max_kb' => (int) env('UPLOAD_MAX_KB', 5120),

    /*
    |--------------------------------------------------------------------------
    | Allowed Extensions & Expected MIME Types
    |--------------------------------------------------------------------------
    */
    'allowed_mimes' => [
        // Documents
        'pdf' => ['application/pdf', 'application/x-pdf'],
        'doc' => ['application/msword', 'application/octet-stream', 'application/x-ole-storage'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
        'xls' => ['application/vnd.ms-excel', 'application/octet-stream', 'application/x-ole-storage'],
        'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip'],
        'ppt' => ['application/vnd.ms-powerpoint', 'application/octet-stream', 'application/x-ole-storage'],
        'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation', 'application/zip'],
        'txt' => ['text/plain'],
        'csv' => ['text/csv', 'text/plain', 'application/csv'],
        'rtf' => ['application/rtf', 'text/rtf'],
        'odt' => ['application/vnd.oasis.opendocument.text', 'application/zip'],
        'ods' => ['application/vnd.oasis.opendocument.spreadsheet', 'application/zip'],
        'odp' => ['application/vnd.oasis.opendocument.presentation', 'application/zip'],
        // Images
        'jpg' => ['image/jpeg', 'image/pjpeg'],
        'jpeg' => ['image/jpeg', 'image/pjpeg'],
        'png' => ['image/png'],
        'webp' => ['image/webp'],
        // Archives
        'zip' => ['application/zip', 'application/x-zip-compressed'],
    ],

    'blocked_extensions' => [
        'php', 'php3', 'php4', 'php5', 'phtml', 'phar',
        'exe', 'msi', 'bat', 'cmd', 'com', 'sh', 'bash',
        'js', 'mjs', 'vbs', 'ps1', 'html', 'htm', 'svg',
    ],

    'blocked_mimes' => [
        'application/x-php',
        'text/x-php',
        'application/x-httpd-php',
        'application/x-executable',
        'application/x-dosexec',
        'application/x-msdownload',
        'application/x-sh',
        'text/x-shellscript',
        'text/html',
        'application/javascript',
        'text/javascript',
    ],
];
