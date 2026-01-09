<?php
require_once 'config/config.php';
requireLogin();

$order_id = $_SESSION['order_id'] ?? 0;
if (!$order_id) {
    header('Location: cart.php');
    exit;
}

$conn = getDBConnection();
$order = $conn->query("SELECT * FROM orders WHERE id = $order_id AND user_id = {$_SESSION['user_id']}")->fetch_assoc();

if (!$order) {
    header('Location: cart.php');
    exit;
}

// Simulate payment processing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In real application, integrate with payment gateway (VNPay, MoMo, PayPal, etc.)
    // For demo, we'll just mark as paid
    $conn->query("UPDATE orders SET payment_status = 'paid', order_status = 'processing' WHERE id = $order_id");
    $conn->close();
    
    unset($_SESSION['order_id']);
    $_SESSION['success'] = 'Thanh toán thành công!';
    header('Location: order-success.php?order=' . $order_id);
    exit;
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
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body p-5">
                        <h3 class="text-center mb-4">Thanh Toán Trực Tuyến</h3>
                        <div class="text-center mb-4">
                            <h4 class="text-primary"><?php echo formatPrice($order['total_amount']); ?></h4>
                            <p class="text-muted">Mã đơn hàng: <?php echo htmlspecialchars($order['order_number']); ?></p>
                        </div>
                        
                        <div class="alert alert-info">
                            <strong>Lưu ý:</strong> Đây là trang thanh toán demo. Trong thực tế, bạn sẽ được chuyển đến cổng thanh toán (VNPay, MoMo, PayPal, v.v.)
                        </div>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Số thẻ (Demo)</label>
                                <input type="text" class="form-control" value="1234 5678 9012 3456" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tên chủ thẻ</label>
                                <input type="text" class="form-control" value="NGUYEN VAN A" readonly>
                            </div>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label class="form-label">Ngày hết hạn</label>
                                    <input type="text" class="form-control" value="12/25" readonly>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">CVV</label>
                                    <input type="text" class="form-control" value="123" readonly>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-dark w-100 btn-lg">Xác nhận thanh toán</button>
                        </form>
                        
                        <div class="text-center mt-3">
                            <a href="checkout.php" class="text-decoration-none">← Quay lại</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
