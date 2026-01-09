<?php
require_once '../config/config.php';
requireAdmin();

$order_id = intval($_GET['id'] ?? 0);
if (!$order_id) {
    header('Location: orders.php');
    exit;
}

$conn = getDBConnection();
$order = $conn->query("SELECT * FROM orders WHERE id = $order_id")->fetch_assoc();
$order_items = $conn->query("SELECT * FROM order_items WHERE order_id = $order_id")->fetch_all(MYSQLI_ASSOC);
$conn->close();

$page_title = "Chi Tiết Đơn Hàng";
include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Đơn hàng #<?php echo htmlspecialchars($order['order_number']); ?></h4>
    <a href="orders.php" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Quay lại
    </a>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="bi bi-cart"></i> Sản phẩm</h5>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Tổng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order_items as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                            <td><?php echo formatPrice($item['product_price']); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><strong><?php echo formatPrice($item['subtotal']); ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Tổng cộng:</strong></td>
                            <td><strong><?php echo formatPrice($order['total_amount']); ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="bi bi-info-circle"></i> Thông tin đơn hàng</h5>
            </div>
            <div class="mb-3">
                <strong>Mã đơn hàng:</strong><br>
                <?php echo htmlspecialchars($order['order_number']); ?>
            </div>
            <div class="mb-3">
                <strong>Ngày đặt:</strong><br>
                <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?>
            </div>
            <div class="mb-3">
                <strong>Trạng thái:</strong><br>
                <span class="badge bg-<?php echo $order['order_status'] === 'delivered' ? 'success' : 'warning'; ?>">
                    <?php echo $order['order_status']; ?>
                </span>
            </div>
            <div class="mb-3">
                <strong>Thanh toán:</strong><br>
                <span class="badge bg-<?php echo $order['payment_status'] === 'paid' ? 'success' : 'warning'; ?>">
                    <?php echo $order['payment_status']; ?>
                </span>
            </div>
            <hr>
            <div class="mb-3">
                <strong>Địa chỉ giao hàng:</strong><br>
                <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?>
            </div>
            <div class="mb-3">
                <strong>Số điện thoại:</strong><br>
                <?php echo htmlspecialchars($order['phone']); ?>
            </div>
            <div class="mb-3">
                <strong>Email:</strong><br>
                <?php echo htmlspecialchars($order['email']); ?>
            </div>
            <?php if ($order['notes']): ?>
            <div class="mb-3">
                <strong>Ghi chú:</strong><br>
                <?php echo nl2br(htmlspecialchars($order['notes'])); ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
