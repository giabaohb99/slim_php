<?php
// Nạp các biến tham chiếu tới app và logic non-secure
global $app, $globalNonSecureList;

// Kết nối nonSecureList cho Middleware để bypass
if (isset($nonSecureList) && is_array($nonSecureList)) {
    foreach ($nonSecureList as $path => $methods) {
        $globalNonSecureList[$path] = $methods;
    }
}

// Khởi tạo các Class Controller được truyền
if (isset($classmapList) && is_array($classmapList)) {
    foreach ($classmapList as $alias => $className) {
        if (class_exists($className)) {
            $controller = new $className($app);
            // Kích hoạt run() để đăng ký routes cho Slim (Giống phương thức run() của class Companies)
            if (method_exists($controller, 'run')) {
                $controller->run();
            }
        }
    }
}
