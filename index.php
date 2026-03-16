<?php

use Slim\Factory\AppFactory;
use App\Core\AuthMiddleware;

require __DIR__ . '/vendor/autoload.php';

// Nạp file cấu hình chung của cả app
require __DIR__ . '/config.php';

// Cấu hình biến global cho danh sách Non-Secure chạy xuyên suốt các module
global $globalNonSecureList;
$globalNonSecureList = [];

// Khởi tạo App
$app = AppFactory::create();

// 1. Phân tích nội dung JSON hoặc request payload
$app->addBodyParsingMiddleware();

// 2. Import các module (Sẽ tự động gom function chạy bằng bootstrap)
require __DIR__ . '/user/index.php';

// Ví dụ sau này có module salary thì bạn gọi thêm:
// require __DIR__ . '/salary/index.php';

// 3. Middleware xác thực Auth (Dùng biến globalNonSecureList lưu được sau các index.php module)
$app->add(new AuthMiddleware($globalNonSecureList));

// Khởi chạy App
$app->run();
