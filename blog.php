<?php
require_once 'config/config.php';

$page = max(1, intval($_GET['page'] ?? 1));
$offset = ($page - 1) * POSTS_PER_PAGE;
$category = $_GET['category'] ?? '';

$conn = getDBConnection();

$where = ["status = 'published'"];
if ($category) {
    $where[] = "category = '" . $conn->real_escape_string($category) . "'";
}
$where_clause = implode(' AND ', $where);

$posts = $conn->query("
    SELECT p.*, u.full_name as author_name 
    FROM posts p 
    LEFT JOIN users u ON p.author_id = u.id 
    WHERE $where_clause 
    ORDER BY p.created_at DESC 
    LIMIT " . POSTS_PER_PAGE . " OFFSET $offset
")->fetch_all(MYSQLI_ASSOC);

$total = $conn->query("SELECT COUNT(*) as total FROM posts WHERE $where_clause")->fetch_assoc()['total'];
$total_pages = ceil($total / POSTS_PER_PAGE);

$conn->close();

$page_title = "Blog - " . SITE_NAME;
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
            <h1 class="text-center mb-5 text-uppercase">JOURNAL</h1>
            
            <?php if (empty($posts)): ?>
            <div class="alert alert-info">Chưa có bài viết nào.</div>
            <?php else: ?>
            <div class="row g-4">
                <?php foreach ($posts as $post): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 h-100">
                        <?php if ($post['image']): ?>
                        <a href="post-detail.php?id=<?php echo $post['id']; ?>">
                            <img src="<?php echo htmlspecialchars($post['image']); ?>" 
                                 class="card-img-top" alt="<?php echo htmlspecialchars($post['title']); ?>"
                                 style="height: 250px; object-fit: cover;">
                        </a>
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="post-detail.php?id=<?php echo $post['id']; ?>" class="text-dark text-decoration-none">
                                    <?php echo htmlspecialchars($post['title']); ?>
                                </a>
                            </h5>
                            <p class="card-text text-muted small">
                                <?php echo htmlspecialchars($post['excerpt'] ?: substr(strip_tags($post['content']), 0, 150) . '...'); ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <?php echo date('d/m/Y', strtotime($post['created_at'])); ?>
                                </small>
                                <a href="post-detail.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-outline-dark">Đọc thêm</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <?php if ($total_pages > 1): ?>
            <nav class="mt-5">
                <ul class="pagination justify-content-center">
                    <?php if ($page > 1): ?>
                    <li class="page-item"><a class="page-link" href="?page=<?php echo $page-1; ?>">Trước</a></li>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                    <?php endfor; ?>
                    <?php if ($page < $total_pages): ?>
                    <li class="page-item"><a class="page-link" href="?page=<?php echo $page+1; ?>">Sau</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
