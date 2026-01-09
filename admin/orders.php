<?php
require_once '../config/config.php';
requireAdmin();

$conn = getDBConnection();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $status = sanitize($_POST['status']);
    $conn->query("UPDATE orders SET order_status = '$status' WHERE id = $order_id");
    $_SESSION['success'] = 'Đã cập nhật trạng thái đơn hàng';
    header('Location: orders.php');
    exit;
}

$status_filter = $_GET['status'] ?? '';
$where = '';
if ($status_filter) {
    $where = "WHERE order_status = '" . $conn->real_escape_string($status_filter) . "'";
}

$orders = $conn->query("SELECT * FROM orders $where ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
$conn->close();

$page_title = "Quản Lý Đơn Hàng";
include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Danh sách đơn hàng</h4>
    <div class="btn-group">
        <a href="?status=" class="btn btn-sm btn-outline-dark">Tất cả</a>
        <a href="?status=pending" class="btn btn-sm btn-outline-warning">Chờ xử lý</a>
        <a href="?status=processing" class="btn btn-sm btn-outline-info">Đang xử lý</a>
        <a href="?status=shipped" class="btn btn-sm btn-outline-primary">Đã gửi</a>
        <a href="?status=delivered" class="btn btn-sm btn-outline-success">Đã giao</a>
    </div>
</div>

<?php if (isset($_SESSION['success'])): ?>
<div class="alert alert-success alert-dismissible fade show">
    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Ngày</th>
                    <th>Khách hàng</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Thanh toán</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Chưa có đơn hàng nào</td>
                </tr>
                <?php else: ?>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($order['order_number']); ?></strong></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                    <td><?php echo htmlspecialchars($order['email']); ?></td>
                    <td><strong><?php echo formatPrice($order['total_amount']); ?></strong></td>
                    <td>
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="width: auto; display: inline-block;">
                                <option value="pending" <?php echo $order['order_status'] === 'pending' ? 'selected' : ''; ?>>Chờ xử lý</option>
                                <option value="processing" <?php echo $order['order_status'] === 'processing' ? 'selected' : ''; ?>>Đang xử lý</option>
                                <option value="shipped" <?php echo $order['order_status'] === 'shipped' ? 'selected' : ''; ?>>Đã gửi</option>
                                <option value="delivered" <?php echo $order['order_status'] === 'delivered' ? 'selected' : ''; ?>>Đã giao</option>
                                <option value="cancelled" <?php echo $order['order_status'] === 'cancelled' ? 'selected' : ''; ?>>Đã hủy</option>
                            </select>
                            <input type="hidden" name="update_status" value="1">
                        </form>
                    </td>
                    <td>
                        <span class="badge bg-<?php echo $order['payment_status'] === 'paid' ? 'success' : 'warning'; ?>">
                            <?php echo $order['payment_status']; ?>
                        </span>
                    </td>
                    <td>
                        <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> Chi tiết
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
