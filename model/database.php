<?php
// Thiết lập thông tin kết nối
$dsn = 'mysql:host=localhost:3307;dbname=my_guitar_shop';
$username = 'root'; // <-- Thay đổi username nếu cần
$password = ''; // <-- Thay đổi password nếu cần

try {
    // Tạo đối tượng PDO
    $db = new PDO($dsn, $username, $password);
} catch (PDOException $e) {
    // Hiển thị lỗi nếu kết nối thất bại
    $error_message = $e->getMessage();
    include(__DIR__ . '/../errors/error.php');
    exit();
}
?>