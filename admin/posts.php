<?php
require_once '../config/config.php';
requireAdmin();

$conn = getDBConnection();

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM posts WHERE id = $id");
    $_SESSION['success'] = 'Đã xóa bài viết';
    header('Location: posts.php');
    exit;
}

$posts = $conn->query("
    SELECT p.*, u.full_name as author_name 
    FROM posts p 
    LEFT JOIN users u ON p.author_id = u.id 
    ORDER BY p.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

$conn->close();

$page_title = "Quản Lý Bài Viết";
include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Danh sách bài viết</h4>
    <a href="post-add.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Thêm bài viết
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
                    <th>Tiêu đề</th>
                    <th>Tác giả</th>
                    <th>Danh mục</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($posts)): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Chưa có bài viết nào</td>
                </tr>
                <?php else: ?>
                <?php foreach ($posts as $post): ?>
                <tr>
                    <td><?php echo $post['id']; ?></td>
                    <td>
                        <strong><?php echo htmlspecialchars($post['title']); ?></strong>
                    </td>
                    <td><?php echo htmlspecialchars($post['author_name'] ?? 'N/A'); ?></td>
                    <td><span class="badge bg-secondary"><?php echo htmlspecialchars($post['category']); ?></span></td>
                    <td>
                        <span class="badge bg-<?php echo $post['status'] === 'published' ? 'success' : 'secondary'; ?>">
                            <?php echo $post['status']; ?>
                        </span>
                    </td>
                    <td><?php echo date('d/m/Y', strtotime($post['created_at'])); ?></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="post-edit.php?id=<?php echo $post['id']; ?>" class="btn btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="?delete=<?php echo $post['id']; ?>" 
                               class="btn btn-outline-danger" 
                               onclick="return confirm('Bạn có chắc muốn xóa bài viết này?')">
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
