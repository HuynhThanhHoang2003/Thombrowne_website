<?php
require_once '../config/config.php';
requireAdmin();

$conn = getDBConnection();

// Get statistics
$stats = [
    'total_orders' => $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'],
    'total_revenue' => $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE payment_status = 'paid'")->fetch_assoc()['total'] ?? 0,
    'total_products' => $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'],
    'total_customers' => $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'customer'")->fetch_assoc()['total'],
];

// Get orders by status
$orders_by_status = $conn->query("
    SELECT order_status, COUNT(*) as count 
    FROM orders 
    GROUP BY order_status
")->fetch_all(MYSQLI_ASSOC);

// Get monthly revenue (last 6 months)
$monthly_revenue = $conn->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total_amount) as revenue
    FROM orders 
    WHERE payment_status = 'paid' AND created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY month
    ORDER BY month
")->fetch_all(MYSQLI_ASSOC);

// Get top products
$top_products = $conn->query("
    SELECT p.name, SUM(oi.quantity) as total_sold, SUM(oi.subtotal) as revenue
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    GROUP BY p.id
    ORDER BY total_sold DESC
    LIMIT 10
")->fetch_all(MYSQLI_ASSOC);

$conn->close();

$page_title = "Thống Kê";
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
    <div class="col-md-3">
        <div class="stats-card">
            <div class="icon bg-warning text-white">
                <i class="bi bi-people"></i>
            </div>
            <h3><?php echo $stats['total_customers']; ?></h3>
            <p>Khách hàng</p>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="bi bi-pie-chart"></i> Đơn hàng theo trạng thái</h5>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Trạng thái</th>
                            <th>Số lượng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders_by_status as $stat): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($stat['order_status']); ?></td>
                            <td><strong><?php echo $stat['count']; ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="admin-card">
            <div class="admin-card-header">
                <h5><i class="bi bi-graph-up"></i> Doanh thu theo tháng (6 tháng gần nhất)</h5>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Tháng</th>
                            <th>Doanh thu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($monthly_revenue)): ?>
                        <tr>
                            <td colspan="2" class="text-center text-muted">Chưa có dữ liệu</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($monthly_revenue as $month): ?>
                        <tr>
                            <td><?php echo date('m/Y', strtotime($month['month'] . '-01')); ?></td>
                            <td><strong><?php echo formatPrice($month['revenue']); ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="admin-card mt-4">
    <div class="admin-card-header">
        <h5><i class="bi bi-trophy"></i> Sản phẩm bán chạy</h5>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Sản phẩm</th>
                    <th>Số lượng bán</th>
                    <th>Doanh thu</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($top_products)): ?>
                <tr>
                    <td colspan="4" class="text-center text-muted">Chưa có dữ liệu</td>
                </tr>
                <?php else: ?>
                <?php foreach ($top_products as $index => $product): ?>
                <tr>
                    <td><?php echo $index + 1; ?></td>
                    <td><strong><?php echo htmlspecialchars($product['name']); ?></strong></td>
                    <td><?php echo $product['total_sold']; ?></td>
                    <td><strong><?php echo formatPrice($product['revenue']); ?></strong></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
