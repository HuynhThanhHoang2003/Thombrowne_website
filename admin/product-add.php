<?php
require_once '../config/config.php';
requireAdmin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $slug = sanitize($_POST['slug'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $sale_price = !empty($_POST['sale_price']) ? floatval($_POST['sale_price']) : null;
    $category_id = intval($_POST['category_id'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    // Handle status - don't use sanitize as it may modify the value
    $status = trim($_POST['status'] ?? 'active');
    // Validate status value - must match ENUM exactly
    $valid_statuses = ['active', 'inactive', 'out_of_stock'];
    if (!in_array($status, $valid_statuses)) {
        $status = 'active';
    }
    $featured = isset($_POST['featured']) ? 1 : 0;
    $best_seller = isset($_POST['best_seller']) ? 1 : 0;
    $sku = trim($_POST['sku'] ?? '');
    // Set SKU to NULL if empty to avoid duplicate entry error (SKU is UNIQUE)
    if (empty($sku)) {
        $sku = null;
    } else {
        $sku = sanitize($sku);
    }
    
    if (empty($name) || empty($price) || $category_id <= 0) {
        $error = 'Vui lòng điền đầy đủ thông tin bắt buộc';
    } else {
        $conn = getDBConnection();
        
        // Handle image upload
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $upload_dir = '../assets/images/products/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
                $image = 'assets/images/products/' . $filename;
            }
        }
        
        if (empty($slug)) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        }
        
        // Escape status value to ensure it matches ENUM exactly
        $status_escaped = $conn->real_escape_string($status);
        
        // Handle NULL values - use direct SQL for status and sku to avoid bind_param issues
        // Thứ tự: name, slug, description, price, sale_price, category_id, image, stock, status, featured, best_seller, sku
        // Status và SKU được đưa trực tiếp vào SQL nếu cần NULL
        $sku_sql = $sku === null ? 'NULL' : "'" . $conn->real_escape_string($sku) . "'";
        
        if ($sale_price === null || $sale_price === '' || $sale_price == 0) {
            // 9 placeholders: name, slug, description, price, category_id, image, stock, featured, best_seller
            $sql = "INSERT INTO products (name, slug, description, price, sale_price, category_id, image, stock, status, featured, best_seller, sku) VALUES (?, ?, ?, ?, NULL, ?, ?, ?, '$status_escaped', ?, ?, $sku_sql)";
            $stmt = $conn->prepare($sql);
            if ($stmt) {
                // 9 tham số: name(s), slug(s), description(s), price(d), category_id(i), image(s), stock(i), featured(i), best_seller(i)
                // Sử dụng call_user_func_array để tránh lỗi đếm ký tự
                $types = str_repeat('s', 3) . 'd' . 'i' . 's' . str_repeat('i', 3); // "sssdisiis" = 9 ký tự
                $params = array_merge([$types], [$name, $slug, $description, $price, $category_id, $image, $stock, $featured, $best_seller]);
                call_user_func_array([$stmt, 'bind_param'], $params);
            }
        } else {
            // 10 placeholders: name, slug, description, price, sale_price, category_id, image, stock, featured, best_seller
            $sql = "INSERT INTO products (name, slug, description, price, sale_price, category_id, image, stock, status, featured, best_seller, sku) VALUES (?, ?, ?, ?, ?, ?, ?, ?, '$status_escaped', ?, ?, $sku_sql)";
            $stmt = $conn->prepare($sql);
            if ($stmt) {
                // 10 tham số: name(s), slug(s), description(s), price(d), sale_price(d), category_id(i), image(s), stock(i), featured(i), best_seller(i)
                // Sử dụng call_user_func_array để tránh lỗi đếm ký tự
                // Tạo chuỗi type string tự động: 3s + 2d + 1i + 1s + 3i = 10 ký tự
                $types = str_repeat('s', 3) . str_repeat('d', 2) . 'i' . 's' . str_repeat('i', 3);
                $params = array_merge([$types], [$name, $slug, $description, $price, $sale_price, $category_id, $image, $stock, $featured, $best_seller]);
                call_user_func_array([$stmt, 'bind_param'], $params);
            }
        }
        
        if (isset($stmt) && $stmt && $stmt->execute()) {
            $_SESSION['success'] = 'Thêm sản phẩm thành công';
            header('Location: products.php');
            exit;
        } else {
            $error = 'Có lỗi xảy ra: ' . ($stmt->error ?? $conn->error);
        }
        $conn->close();
    }
}

$conn = getDBConnection();
$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$conn->close();

$page_title = "Thêm Sản Phẩm";
include 'includes/header.php';
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h5>Thêm sản phẩm mới</h5>
    </div>
    
    <?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label">Tên sản phẩm *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control" placeholder="Tự động tạo nếu để trống">
                </div>
                <div class="mb-3">
                    <label class="form-label">Mô tả</label>
                    <textarea name="description" class="form-control" rows="5"></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Giá *</label>
                        <input type="number" name="price" class="form-control" step="0.01" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Giá sale</label>
                        <input type="number" name="sale_price" class="form-control" step="0.01">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Danh mục *</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Chọn danh mục</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">SKU</label>
                        <input type="text" name="sku" class="form-control">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tồn kho</label>
                        <input type="number" name="stock" class="form-control" value="0">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Trạng thái</label>
                        <select name="status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="out_of_stock">Out of Stock</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="featured" id="featured">
                        <label class="form-check-label" for="featured">Sản phẩm nổi bật</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="best_seller" id="best_seller">
                        <label class="form-check-label" for="best_seller">Sản phẩm bán chạy</label>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="admin-card">
                    <h6 class="mb-3">Hình ảnh</h6>
                    <div class="mb-3">
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                </div>
            </div>
        </div>
        
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Lưu
            </button>
            <a href="products.php" class="btn btn-outline-secondary">Hủy</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
