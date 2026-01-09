<?php
require_once '../config/config.php';
requireAdmin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $slug = sanitize($_POST['slug'] ?? '');
    $content = sanitize($_POST['content'] ?? '');
    $excerpt = sanitize($_POST['excerpt'] ?? '');
    $category = sanitize($_POST['category'] ?? 'general');
    $status = sanitize($_POST['status'] ?? 'draft');
    
    if (empty($title) || empty($content)) {
        $error = 'Vui lòng điền đầy đủ thông tin';
    } else {
        $conn = getDBConnection();
        $author_id = $_SESSION['user_id'];
        
        // Handle image upload
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $upload_dir = '../assets/images/posts/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
                $image = 'assets/images/posts/' . $filename;
            }
        }
        
        if (empty($slug)) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
        }
        
        $stmt = $conn->prepare("INSERT INTO posts (title, slug, content, excerpt, image, author_id, category, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssiss", $title, $slug, $content, $excerpt, $image, $author_id, $category, $status);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = 'Thêm bài viết thành công';
            header('Location: posts.php');
            exit;
        } else {
            $error = 'Có lỗi xảy ra';
        }
        $conn->close();
    }
}

$page_title = "Thêm Bài Viết";
include 'includes/header.php';
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h5>Thêm bài viết mới</h5>
    </div>
    
    <?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Tiêu đề *</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" placeholder="Tự động tạo nếu để trống">
        </div>
        <div class="mb-3">
            <label class="form-label">Mô tả ngắn</label>
            <textarea name="excerpt" class="form-control" rows="2"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Nội dung *</label>
            <textarea name="content" class="form-control" rows="10" required></textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Danh mục</label>
                <input type="text" name="category" class="form-control" value="general">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                </select>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Hình ảnh</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>
        
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Lưu
            </button>
            <a href="posts.php" class="btn btn-outline-secondary">Hủy</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
