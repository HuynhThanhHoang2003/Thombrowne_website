<?php
require_once 'config/config.php';

$post_id = intval($_GET['id'] ?? 0);
if (!$post_id) {
    header('Location: blog.php');
    exit;
}

$conn = getDBConnection();
$post = $conn->query("
    SELECT p.*, u.full_name as author_name 
    FROM posts p 
    LEFT JOIN users u ON p.author_id = u.id 
    WHERE p.id = $post_id AND p.status = 'published'
")->fetch_assoc();

if (!$post) {
    header('Location: blog.php');
    exit;
}

// Update views
$conn->query("UPDATE posts SET views = views + 1 WHERE id = $post_id");

// Get related posts
$related = $conn->query("SELECT * FROM posts WHERE category = '{$post['category']}' AND id != $post_id AND status = 'published' LIMIT 3")->fetch_all(MYSQLI_ASSOC);

$conn->close();

$page_title = htmlspecialchars($post['title']) . " - " . SITE_NAME;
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
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <nav aria-label="breadcrumb" class="mb-4">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
                            <li class="breadcrumb-item"><a href="blog.php">Blog</a></li>
                            <li class="breadcrumb-item active"><?php echo htmlspecialchars($post['title']); ?></li>
                        </ol>
                    </nav>
                    
                    <article>
                        <h1 class="mb-3"><?php echo htmlspecialchars($post['title']); ?></h1>
                        <p class="text-muted mb-4">
                            <i class="bi bi-calendar"></i> <?php echo date('d/m/Y H:i', strtotime($post['created_at'])); ?>
                            <?php if ($post['author_name']): ?>
                            | <i class="bi bi-person"></i> <?php echo htmlspecialchars($post['author_name']); ?>
                            <?php endif; ?>
                        </p>
                        
                        <?php if ($post['image']): ?>
                        <img src="<?php echo htmlspecialchars($post['image']); ?>" 
                             class="img-fluid mb-4" alt="<?php echo htmlspecialchars($post['title']); ?>">
                        <?php endif; ?>
                        
                        <div class="post-content">
                            <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                        </div>
                    </article>
                    
                    <?php if (!empty($related)): ?>
                    <div class="mt-5">
                        <h3>Bài viết liên quan</h3>
                        <div class="row g-4 mt-2">
                            <?php foreach ($related as $item): ?>
                            <div class="col-md-4">
                                <div class="card border-0">
                                    <?php if ($item['image']): ?>
                                    <a href="post-detail.php?id=<?php echo $item['id']; ?>">
                                        <img src="<?php echo htmlspecialchars($item['image']); ?>" 
                                             class="card-img-top" alt="<?php echo htmlspecialchars($item['title']); ?>"
                                             style="height: 200px; object-fit: cover;">
                                    </a>
                                    <?php endif; ?>
                                    <div class="card-body px-0">
                                        <h6>
                                            <a href="post-detail.php?id=<?php echo $item['id']; ?>" class="text-dark text-decoration-none">
                                                <?php echo htmlspecialchars($item['title']); ?>
                                            </a>
                                        </h6>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
