<?php
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'admin';

require_once 'bootstrap.php';

$tmpFile = sys_get_temp_dir() . '/test_image.jpg';
file_put_contents($tmpFile, 'dummy image data');

$_FILES = [
    'media_file' => [
        'name' => 'test_image.jpg',
        'type' => 'image/jpeg',
        'tmp_name' => $tmpFile,
        'error' => 0,
        'size' => 16
    ]
];

$contMedia = createUserMediaController();
$contMedia->store($_FILES);
