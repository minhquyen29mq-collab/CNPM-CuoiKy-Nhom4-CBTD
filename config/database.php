<?php
// Chỉ đọc thông tin kết nối từ cấu hình trên máy triển khai.
if (!is_file(__DIR__ . '/database.local.php')) {
    http_response_code(500);
    exit('Thiếu config/database.local.php. Sao chép config/database.example.php thành config/database.local.php và điền thông tin MySQL trên máy.');
}
$settings = require __DIR__ . '/database.example.php';
$localFile = __DIR__ . '/database.local.php';
if (is_file($localFile)) {
    $settings = array_replace($settings, require $localFile);
}
define('DB_HOST', $settings['host']);
define('DB_PORT', (int)$settings['port']);
define('DB_NAME', $settings['name']);
define('DB_USER', $settings['user']);
define('DB_PASS', $settings['password']);
unset($settings, $localFile);

// Múi giờ PHP được đặt trong includes/auth.php trước khi kết nối.
$offset = (new DateTime('now'))->format('P');
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER, DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone = '" . $offset . "'",
        ]
    );
} catch (PDOException $e) {
    error_log('Chamdiem: PDO ' . $e->getCode());
    http_response_code(500);
    exit('Không kết nối được CSDL. Kiểm tra MySQL, pdo_mysql, tên CSDL, cổng và config/database.local.php.');
}
