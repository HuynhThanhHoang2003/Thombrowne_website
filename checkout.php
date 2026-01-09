<?php
require_once 'config/config.php';
requireLogin();

$conn = getDBConnection();
$user_id = $_SESSION['user_id'];

// Get cart items
$cart_items = $conn->query("
    SELECT c.*, p.name, p.price, p.sale_price, p.image, p.stock 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = $user_id
")->fetch_all(MYSQLI_ASSOC);

if (empty($cart_items)) {
    header('Location: cart.php');
    exit;
}

// Get user info
$user = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();

$total = 0;
foreach ($cart_items as $item) {
    $price = $item['sale_price'] ?: $item['price'];
    $total += $price * $item['quantity'];
}

// Handle order submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shipping_address = sanitize($_POST['shipping_address'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $payment_method = sanitize($_POST['payment_method'] ?? 'cod');
    $notes = sanitize($_POST['notes'] ?? '');
    
    if (empty($shipping_address) || empty($phone) || empty($email)) {
        $error = 'Vui lòng điền đầy đủ thông tin';
    } else {
        // Create order
        $order_number = generateOrderNumber();
        $stmt = $conn->prepare("INSERT INTO orders (order_number, user_id, total_amount, shipping_address, phone, email, payment_method, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sidsdsss", $order_number, $user_id, $total, $shipping_address, $phone, $email, $payment_method, $notes);
        
        if ($stmt->execute()) {
            $order_id = $conn->insert_id;
            
            // Create order items
            foreach ($cart_items as $item) {
                $price = $item['sale_price'] ?: $item['price'];
                $subtotal = $price * $item['quantity'];
                
                $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("iisidi", $order_id, $item['product_id'], $item['name'], $price, $item['quantity'], $subtotal);
                $stmt->execute();
                
                // Update stock
                $conn->query("UPDATE products SET stock = stock - {$item['quantity']} WHERE id = {$item['product_id']}");
            }
            
            // Clear cart
            $conn->query("DELETE FROM cart WHERE user_id = $user_id");
            
            // Handle payment
            if ($payment_method === 'online') {
                // Redirect to payment gateway (demo)
                $_SESSION['order_id'] = $order_id;
                header('Location: payment.php');
                exit;
            } else {
                $_SESSION['success'] = 'Đặt hàng thành công! Mã đơn hàng: ' . $order_number;
                header('Location: order-success.php?order=' . $order_id);
                exit;
            }
        } else {
            $error = 'Có lỗi xảy ra, vui lòng thử lại';
        }
    }
}

$conn->close();

$page_title = "Thanh Toán - " . SITE_NAME;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="py-5">
        <div class="container">
            <h2 class="mb-4">Thanh Toán</h2>
            
            <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="row">
                <div class="col-md-8">
                    <form method="POST">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5>Thông tin giao hàng</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Họ và tên</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Số điện thoại</label>
                                    <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Địa chỉ giao hàng</label>
                                    <textarea name="shipping_address" class="form-control" rows="3" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Ghi chú</label>
                                    <textarea name="notes" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card">
                            <div class="card-header">
                                <h5>Phương thức thanh toán</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="payment_method" value="cod" id="cod" checked>
                                    <label class="form-check-label" for="cod">
                                        Thanh toán khi nhận hàng (COD)
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" value="online" id="online">
                                    <label class="form-check-label" for="online">
                                        Thanh toán trực tuyến
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-dark btn-lg w-100 mt-4">Đặt hàng</button>
                    </form>
                </div>
                
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>Đơn hàng của bạn</h5>
                        </div>
                        <div class="card-body">
                            <?php foreach ($cart_items as $item): 
                                $price = $item['sale_price'] ?: $item['price'];
                                $subtotal = $price * $item['quantity'];
                            ?>
                            <div class="d-flex justify-content-between mb-3">
                                <div>
                                    <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                    <br><small class="text-muted">x<?php echo $item['quantity']; ?></small>
                                </div>
                                <div><?php echo formatPrice($subtotal); ?></div>
                            </div>
                            <?php endforeach; ?>
                            
                            <hr>
                            <div class="d-flex justify-content-between">
                                <strong>Tổng cộng:</strong>
                                <strong><?php echo formatPrice($total); ?></strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
