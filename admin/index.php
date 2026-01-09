<?php
require_once '../config/config.php';
requireAdmin();

$conn = getDBConnection();

// Get statistics
$stats = [
    'total_orders' => $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'],
    'pending_orders' => $conn->query("SELECT COUNT(*) as total FROM orders WHERE order_status = 'pending'")->fetch_assoc()['total'],
    'total_products' => $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'],
    'total_revenue' => $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE payment_status = 'paid'")->fetch_assoc()['total'] ?? 0,
    'total_posts' => $conn->query("SELECT COUNT(*) as total FROM posts")->fetch_assoc()['total'],
    'total_customers' => $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'customer'")->fetch_assoc()['total'],
];

// Get recent orders
$recent_orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

$conn->close();

$page_title = "Dashboard";
include 'includes/header.php';
?>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stats-card">
            <div class="icon bg-primary text-white">
                <i class="bi bi-cart-check"></i>
            </div>
            <h3><?php echo $stats['total_orders']; ?></h3>
            <p>Tổng đơn hàng</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="icon bg-warning text-white">
                <i class="bi bi-clock-history"></i>
            </div>
            <h3><?php echo $stats['pending_orders']; ?></h3>
            <p>Đơn chờ xử lý</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="icon bg-success text-white">
                <i class="bi bi-currency-dollar"></i>
            </div>
            <h3><?php echo formatPrice($stats['total_revenue']); ?></h3>
            <p>Tổng doanh thu</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="icon bg-info text-white">
                <i class="bi bi-box-seam"></i>
            </div>
            <h3><?php echo $stats['total_products']; ?></h3>
            <p>Sản phẩm</p>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="bi bi-cart-check"></i> Đơn hàng gần đây</h5>
            </div>
            <?php if (empty($recent_orders)): ?>
            <p class="text-muted">Chưa có đơn hàng nào.</p>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Ngày</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_orders as $order): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($order['created_at'])); ?></td>
                            <td><?php echo formatPrice($order['total_amount']); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $order['order_status'] === 'delivered' ? 'success' : 'warning'; ?>">
                                    <?php echo $order['order_status']; ?>
                                </span>
                            </td>
                            <td>
                                <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">Xem</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="text-end mt-3">
                <a href="orders.php" class="btn btn-sm btn-outline-dark">Xem tất cả →</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="bi bi-speedometer2"></i> Tổng quan</h5>
            </div>
            <div class="row g-3">
                <div class="col-6">
                    <div class="text-center p-3 bg-light rounded">
                        <h4 class="mb-0 text-primary"><?php echo $stats['total_customers']; ?></h4>
                        <small class="text-muted">Khách hàng</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="text-center p-3 bg-light rounded">
                        <h4 class="mb-0 text-info"><?php echo $stats['total_posts']; ?></h4>
                        <small class="text-muted">Bài viết</small>
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <a href="products.php" class="btn btn-primary w-100 mb-2">
                    <i class="bi bi-box-seam"></i> Quản lý sản phẩm
                </a>
                <a href="orders.php" class="btn btn-warning w-100 mb-2">
                    <i class="bi bi-cart-check"></i> Quản lý đơn hàng
                </a>
                <a href="statistics.php" class="btn btn-info w-100">
                    <i class="bi bi-bar-chart"></i> Xem thống kê
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
