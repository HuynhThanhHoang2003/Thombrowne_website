<?php
require_once '../config/config.php';
requireAdmin();

$error = '';
$success = '';

// Get product ID
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($product_id <= 0) {
    header('Location: products.php');
    exit;
}

$conn = getDBConnection();
$product = $conn->query("SELECT * FROM products WHERE id = $product_id")->fetch_assoc();
if (!$product) {
    header('Location: products.php');
    exit;
}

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
        // Handle image upload
        $image = $product['image']; // Keep old image by default
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $upload_dir = '../assets/images/products/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
                // Delete old image if exists
                if ($product['image'] && file_exists('../' . $product['image'])) {
                    @unlink('../' . $product['image']);
                }
                $image = 'assets/images/products/' . $filename;
            }
        }
        
        if (empty($slug)) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        }
        
        // Escape status value to ensure it matches ENUM exactly
        $status_escaped = $conn->real_escape_string($status);
        
        // Handle NULL values - use direct SQL for status and sku to avoid bind_param issues
        $sku_sql = $sku === null ? 'NULL' : "'" . $conn->real_escape_string($sku) . "'";
        
        // Build UPDATE query
        if ($sale_price === null || $sale_price === '' || $sale_price == 0) {
            $sql = "UPDATE products SET name = ?, slug = ?, description = ?, price = ?, sale_price = NULL, category_id = ?, image = ?, stock = ?, status = '$status_escaped', featured = ?, best_seller = ?, sku = $sku_sql WHERE id = ?";
            $stmt = $conn->prepare($sql);
            if ($stmt) {
                // 10 tham số: name(s), slug(s), description(s), price(d), category_id(i), image(s), stock(i), featured(i), best_seller(i), id(i)
                $types = str_repeat('s', 3) . 'd' . 'i' . 's' . str_repeat('i', 3) . 'i'; // "sssdisiisi" = 10 ký tự
                $params = array_merge([$types], [$name, $slug, $description, $price, $category_id, $image, $stock, $featured, $best_seller, $product_id]);
                call_user_func_array([$stmt, 'bind_param'], $params);
            }
        } else {
            $sql = "UPDATE products SET name = ?, slug = ?, description = ?, price = ?, sale_price = ?, category_id = ?, image = ?, stock = ?, status = '$status_escaped', featured = ?, best_seller = ?, sku = $sku_sql WHERE id = ?";
            $stmt = $conn->prepare($sql);
            if ($stmt) {
                // 11 tham số: name(s), slug(s), description(s), price(d), sale_price(d), category_id(i), image(s), stock(i), featured(i), best_seller(i), id(i)
                $types = str_repeat('s', 3) . str_repeat('d', 2) . 'i' . 's' . str_repeat('i', 3) . 'i'; // "sssddissiisi" = 11 ký tự
                $params = array_merge([$types], [$name, $slug, $description, $price, $sale_price, $category_id, $image, $stock, $featured, $best_seller, $product_id]);
                call_user_func_array([$stmt, 'bind_param'], $params);
            }
        }
        
        if (isset($stmt) && $stmt && $stmt->execute()) {
            $_SESSION['success'] = 'Cập nhật sản phẩm thành công';
            header('Location: products.php');
            exit;
        } else {
            $error = 'Có lỗi xảy ra: ' . ($stmt->error ?? $conn->error);
        }
    }
}

// Reload product data if there was an error (to show updated values)
if (isset($error) && $error) {
    $product = $conn->query("SELECT * FROM products WHERE id = $product_id")->fetch_assoc();
}

$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$conn->close();

$page_title = "Sửa Sản Phẩm";
include 'includes/header.php';
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h5>Sửa sản phẩm</h5>
    </div>
    
    <?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label">Tên sản phẩm *</label>
                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control" value="<?php echo htmlspecialchars($product['slug']); ?>" placeholder="Tự động tạo nếu để trống">
                </div>
                <div class="mb-3">
                    <label class="form-label">Mô tả</label>
                    <textarea name="description" class="form-control" rows="5"><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Giá *</label>
                        <input type="number" name="price" class="form-control" step="0.01" value="<?php echo $product['price']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Giá sale</label>
                        <input type="number" name="sale_price" class="form-control" step="0.01" value="<?php echo $product['sale_price'] ?: ''; ?>">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Danh mục *</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Chọn danh mục</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo $cat['id'] == $product['category_id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">SKU</label>
                        <input type="text" name="sku" class="form-control" value="<?php echo htmlspecialchars($product['sku'] ?: ''); ?>">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tồn kho</label>
                        <input type="number" name="stock" class="form-control" value="<?php echo $product['stock']; ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Trạng thái</label>
                        <select name="status" class="form-select">
                            <option value="active" <?php echo $product['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $product['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            <option value="out_of_stock" <?php echo $product['status'] === 'out_of_stock' ? 'selected' : ''; ?>>Out of Stock</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="featured" id="featured" <?php echo $product['featured'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="featured">Sản phẩm nổi bật</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="best_seller" id="best_seller" <?php echo $product['best_seller'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="best_seller">Sản phẩm bán chạy</label>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="admin-card">
                    <h6 class="mb-3">Hình ảnh</h6>
                    <?php if ($product['image']): ?>
                    <div class="mb-3">
                        <img src="../<?php echo htmlspecialchars($product['image']); ?>" 
                             class="img-fluid rounded mb-2" 
                             style="max-height: 200px; object-fit: cover;">
                        <p class="text-muted small">Hình ảnh hiện tại</p>
                    </div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">Upload hình mới (để trống nếu giữ nguyên)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                </div>
            </div>
        </div>
        
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Cập nhật
            </button>
            <a href="products.php" class="btn btn-outline-secondary">Hủy</a>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
