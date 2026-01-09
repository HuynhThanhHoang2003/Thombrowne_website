<?php
require_once '../config/config.php';
requireAdmin();

$conn = getDBConnection();

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM categories WHERE id = $id");
    $_SESSION['success'] = 'Đã xóa danh mục';
    header('Location: categories.php');
    exit;
}

$categories = $conn->query("SELECT * FROM categories ORDER BY sort_order, name")->fetch_all(MYSQLI_ASSOC);
$conn->close();

$page_title = "Quản Lý Danh Mục";
include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Danh sách danh mục</h4>
    <a href="category-add.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Thêm danh mục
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
                    <th>Tên danh mục</th>
                    <th>Slug</th>
                    <th>Danh mục cha</th>
                    <th>Thứ tự</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categories)): ?>
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Chưa có danh mục nào</td>
                </tr>
                <?php else: ?>
                <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?php echo $cat['id']; ?></td>
                    <td><strong><?php echo htmlspecialchars($cat['name']); ?></strong></td>
                    <td><code><?php echo htmlspecialchars($cat['slug']); ?></code></td>
                    <td>
                        <?php 
                        if ($cat['parent_id']) {
                            $parent = array_filter($categories, function($c) use ($cat) { return $c['id'] == $cat['parent_id']; });
                            $parent = reset($parent);
                            echo htmlspecialchars($parent['name'] ?? 'N/A');
                        } else {
                            echo '<span class="text-muted">-</span>';
                        }
                        ?>
                    </td>
                    <td><?php echo $cat['sort_order']; ?></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="category-edit.php?id=<?php echo $cat['id']; ?>" class="btn btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="?delete=<?php echo $cat['id']; ?>" 
                               class="btn btn-outline-danger" 
                               onclick="return confirm('Bạn có chắc muốn xóa danh mục này?')">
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
