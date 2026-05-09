<?php

// DATABASE (XAMPP defaults) 
define('DB_HOST',    'localhost');
define('DB_NAME',    'waeast_db');
define('DB_USER',    'root');  
define('DB_PASS',    '');      
define('DB_CHARSET', 'utf8mb4');

//  BASE PATH
define('BASE_PATH', '/waeast-v2');

//  DERIVED SETTINGS (do not change) 
define('SITE_URL',   'http://localhost' . BASE_PATH);
define('SITE_ROOT',  __DIR__);
define('UPLOAD_PATH', SITE_ROOT . '/uploads/');
define('DOC_PATH',    UPLOAD_PATH . 'documents/');
define('MEDIA_PATH',  UPLOAD_PATH . 'media/');
define('AVATAR_PATH', UPLOAD_PATH . 'avatars/');

//  UPLOAD LIMITS 
define('MAX_DOC_SIZE',   20 * 1024 * 1024); // 20MB
define('MAX_MEDIA_SIZE', 50 * 1024 * 1024); // 50MB
define('ALLOWED_DOC_TYPES', [
    'application/pdf',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'application/vnd.ms-excel',
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
]);
define('ALLOWED_MEDIA_TYPES', [
    'image/jpeg','image/png','image/webp','image/gif','video/mp4'
]);

// SESSION 
define('SESSION_NAME',     'waeast_admin');
define('SESSION_LIFETIME', 7200);
