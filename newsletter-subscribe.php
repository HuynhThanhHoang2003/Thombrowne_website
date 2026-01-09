<?php
require_once 'config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // In real application, save to database or send to email service
        $_SESSION['success'] = 'Đã đăng ký nhận thông tin thành công!';
    } else {
        $_SESSION['error'] = 'Email không hợp lệ';
    }
}

header('Location: index.php');
exit;
?>
