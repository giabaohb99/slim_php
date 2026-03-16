<?php
// Tương đương với đoạn check cấu hình bootstrap trong hình của bạn
define('BOOTSTRAP_FILE', __DIR__ . '/../src/Core/bootstrap.php');

// Tương đương $classmapList trong hình
$classmapList = array(
    'v1\users' => \User\Controller\UserController::class, // Sử dụng OOP Namespace đúng chuẩn
);

// Tương đương $nonSecureList trong hình
$nonSecureList = array(
    '/users' => array('GET') // Cho phép gọi API danh sách GET /users mà không bị đòi Token (Ví dụ)
);

// Khởi động application cho module user
if (file_exists(BOOTSTRAP_FILE)) {
    require(BOOTSTRAP_FILE);
} else {
    die('bootstrap.php Not Found.');
}
