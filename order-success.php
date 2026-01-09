<?php
require_once 'config/config.php';
requireLogin();

$order_id = intval($_GET['order'] ?? 0);
if (!$order_id) {
    header('Location: index.php');
    exit;
}

$conn = getDBConnection();
$order = $conn->query("SELECT * FROM orders WHERE id = $order_id AND user_id = {$_SESSION['user_id']}")->fetch_assoc();

if (!$order) {
    header('Location: index.php');
    exit;
}

$order_items = $conn->query("SELECT * FROM order_items WHERE order_id = $order_id")->fetch_all(MYSQLI_ASSOC);
$conn->close();

$page_title = "Đặt Hàng Thành Công - " . SITE_NAME;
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
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card border-success">
                        <div class="card-body text-center p-5">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                            <h2 class="mt-3 mb-3">Đặt Hàng Thành Công!</h2>
                            <p class="text-muted mb-4">Cảm ơn bạn đã mua sắm tại <?php echo SITE_NAME; ?></p>
                            
                            <div class="alert alert-info text-start">
                                <h5>Thông tin đơn hàng:</h5>
                                <p class="mb-1"><strong>Mã đơn hàng:</strong> <?php echo htmlspecialchars($order['order_number']); ?></p>
                                <p class="mb-1"><strong>Tổng tiền:</strong> <?php echo formatPrice($order['total_amount']); ?></p>
                                <p class="mb-1"><strong>Trạng thái:</strong> 
                                    <?php 
                                    $status_text = [
                                        'pending' => 'Chờ xử lý',
                                        'processing' => 'Đang xử lý',
                                        'shipped' => 'Đã gửi hàng',
                                        'delivered' => 'Đã giao hàng',
                                        'cancelled' => 'Đã hủy'
                                    ];
                                    echo $status_text[$order['order_status']] ?? $order['order_status'];
                                    ?>
                                </p>
                                <p class="mb-0"><strong>Phương thức thanh toán:</strong> 
                                    <?php echo $order['payment_method'] === 'cod' ? 'Thanh toán khi nhận hàng' : 'Thanh toán trực tuyến'; ?>
                                </p>
                            </div>
                            
                            <div class="mt-4">
                                <a href="orders.php" class="btn btn-dark me-2">Xem đơn hàng của tôi</a>
                                <a href="products.php" class="btn btn-outline-dark">Tiếp tục mua sắm</a>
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
