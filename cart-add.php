<?php
require_once 'config/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = intval($_POST['product_id'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 1);
    
    if ($product_id > 0 && $quantity > 0) {
        $conn = getDBConnection();
        $user_id = $_SESSION['user_id'];
        
        // Check if product exists and has stock
        $product = $conn->query("SELECT * FROM products WHERE id = $product_id AND status = 'active'")->fetch_assoc();
        
        if ($product && $product['stock'] >= $quantity) {
            // Check if item already in cart
            $existing = $conn->query("SELECT * FROM cart WHERE user_id = $user_id AND product_id = $product_id")->fetch_assoc();
            
            if ($existing) {
                $new_quantity = $existing['quantity'] + $quantity;
                if ($new_quantity <= $product['stock']) {
                    $conn->query("UPDATE cart SET quantity = $new_quantity WHERE id = {$existing['id']}");
                }
            } else {
                $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
                $stmt->bind_param("iii", $user_id, $product_id, $quantity);
                $stmt->execute();
            }
            
            $_SESSION['success'] = 'Đã thêm sản phẩm vào giỏ hàng';
        } else {
            $_SESSION['error'] = 'Sản phẩm không đủ số lượng';
        }
        
        $conn->close();
    }
}

header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'cart.php'));
exit;
?>
