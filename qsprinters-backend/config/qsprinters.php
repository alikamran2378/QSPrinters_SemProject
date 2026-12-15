<?php

// Admin panel login. Set these two values in your .env file.
return [
    'admin_email'    => env('ADMIN_EMAIL', 'admin@qsprinters.com'),
    'admin_password' => env('ADMIN_PASSWORD'),   // login is disabled until you set this
];
