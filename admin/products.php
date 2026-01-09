<?php
require_once '../config/config.php';
requireAdmin();

$conn = getDBConnection();

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM products WHERE id = $id");
    $_SESSION['success'] = 'Đã xóa sản phẩm';
    header('Location: products.php');
    exit;
}

$products = $conn->query("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    ORDER BY p.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

$conn->close();

$page_title = "Quản Lý Sản Phẩm";
include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Danh sách sản phẩm</h4>
    <a href="product-add.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Thêm sản phẩm
    </a>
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
                    <th>ID</th>
                    <th>Hình ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Danh mục</th>
                    <th>Giá</th>
                    <th>Tồn kho</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">Chưa có sản phẩm nào</td>
                </tr>
                <?php else: ?>
                <?php foreach ($products as $product): ?>
                <tr>
                    <td><?php echo $product['id']; ?></td>
                    <td>
                        <img src="../<?php echo htmlspecialchars($product['image'] ?: 'assets/images/placeholder.jpg'); ?>" 
                             style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                    </td>
                    <td>
                        <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                        <?php if ($product['featured']): ?>
                        <span class="badge bg-primary ms-1">Nổi bật</span>
                        <?php endif; ?>
                        <?php if ($product['best_seller']): ?>
                        <span class="badge bg-success ms-1">Bán chạy</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($product['category_name'] ?? 'N/A'); ?></td>
                    <td>
                        <?php echo formatPrice($product['sale_price'] ?: $product['price']); ?>
                        <?php if ($product['sale_price']): ?>
                        <br><small class="text-muted text-decoration-line-through"><?php echo formatPrice($product['price']); ?></small>
                        <?php endif; ?>
                    </td>
                    <td><?php echo $product['stock']; ?></td>
                    <td>
                        <span class="badge bg-<?php echo $product['status'] === 'active' ? 'success' : 'secondary'; ?>">
                            <?php echo $product['status']; ?>
                        </span>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="product-edit.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="?delete=<?php echo $product['id']; ?>" 
                               class="btn btn-outline-danger" 
                               onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
