<?php
require_once 'config/config.php';

$product_id = intval($_GET['id'] ?? 0);
if (!$product_id) {
    header('Location: products.php');
    exit;
}

$conn = getDBConnection();
$product = $conn->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = $product_id AND p.status = 'active'")->fetch_assoc();

if (!$product) {
    header('Location: products.php');
    exit;
}

// Update views
$conn->query("UPDATE products SET views = views + 1 WHERE id = $product_id");

// Get gallery images
$gallery = [];
if ($product['gallery']) {
    $gallery = json_decode($product['gallery'], true);
}
if ($product['image']) {
    array_unshift($gallery, $product['image']);
}

// Get related products
$related = $conn->query("SELECT * FROM products WHERE category_id = {$product['category_id']} AND id != $product_id AND status = 'active' LIMIT 4")->fetch_all(MYSQLI_ASSOC);

$conn->close();

$page_title = htmlspecialchars($product['name']) . " - " . SITE_NAME;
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
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
                    <li class="breadcrumb-item"><a href="products.php">Sản phẩm</a></li>
                    <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['name']); ?></li>
                </ol>
            </nav>
            
            <div class="row">
                <!-- Product Images -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <img id="mainImage" src="<?php echo htmlspecialchars($gallery[0] ?? 'https://via.placeholder.com/600x800'); ?>" 
                             class="img-fluid w-100" alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             style="height: 600px; object-fit: cover;">
                    </div>
                    <?php if (count($gallery) > 1): ?>
                    <div class="row g-2">
                        <?php foreach (array_slice($gallery, 0, 4) as $img): ?>
                        <div class="col-3">
                            <img src="<?php echo htmlspecialchars($img); ?>" 
                                 class="img-fluid cursor-pointer" 
                                 onclick="document.getElementById('mainImage').src = this.src"
                                 style="height: 100px; object-fit: cover; cursor: pointer;">
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Product Info -->
                <div class="col-md-6">
                    <h1 class="mb-3"><?php echo htmlspecialchars($product['name']); ?></h1>
                    <p class="text-muted mb-3">SKU: <?php echo htmlspecialchars($product['sku'] ?: 'N/A'); ?></p>
                    
                    <div class="mb-4">
                        <h3 class="fw-bold">
                            <?php echo formatPrice($product['sale_price'] ?: $product['price']); ?>
                            <?php if ($product['sale_price']): ?>
                            <span class="text-muted text-decoration-line-through ms-2 fs-5"><?php echo formatPrice($product['price']); ?></span>
                            <?php endif; ?>
                        </h3>
                    </div>
                    
                    <div class="mb-4">
                        <p><?php echo nl2br(htmlspecialchars($product['description'] ?: $product['short_description'])); ?></p>
                    </div>
                    
                    <?php if ($product['stock'] > 0): ?>
                    <form method="POST" action="cart-add.php" class="mb-4">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <div class="mb-3">
                            <label class="form-label">Số lượng</label>
                            <input type="number" name="quantity" class="form-control" value="1" min="1" max="<?php echo $product['stock']; ?>" style="max-width: 150px;">
                            <small class="text-muted">Còn <?php echo $product['stock']; ?> sản phẩm</small>
                        </div>
                        <?php if (isLoggedIn()): ?>
                        <button type="submit" class="btn btn-dark btn-lg w-100">Thêm vào giỏ hàng</button>
                        <?php else: ?>
                        <a href="auth/login.php" class="btn btn-dark btn-lg w-100">Đăng nhập để mua hàng</a>
                        <?php endif; ?>
                    </form>
                    <?php else: ?>
                    <div class="alert alert-warning">Sản phẩm đã hết hàng</div>
                    <?php endif; ?>
                    
                    <div class="border-top pt-4">
                        <h6 class="mb-3">Thông tin sản phẩm</h6>
                        <ul class="list-unstyled">
                            <li><strong>Danh mục:</strong> <?php echo htmlspecialchars($product['category_name']); ?></li>
                            <li><strong>Tình trạng:</strong> <?php echo $product['stock'] > 0 ? 'Còn hàng' : 'Hết hàng'; ?></li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Related Products -->
            <?php if (!empty($related)): ?>
            <div class="mt-5">
                <h3 class="mb-4">Sản phẩm liên quan</h3>
                <div class="row g-4">
                    <?php foreach ($related as $item): ?>
                    <div class="col-md-3">
                        <div class="card border-0">
                            <a href="product-detail.php?id=<?php echo $item['id']; ?>">
                                <div style="height: 300px; overflow: hidden;">
                                    <img src="<?php echo htmlspecialchars($item['image'] ?: 'https://via.placeholder.com/400x500'); ?>" 
                                         class="card-img-top w-100 h-100" alt="<?php echo htmlspecialchars($item['name']); ?>"
                                         style="object-fit: cover;">
                                </div>
                            </a>
                            <div class="card-body px-0">
                                <h6 class="card-title">
                                    <a href="product-detail.php?id=<?php echo $item['id']; ?>" class="text-dark text-decoration-none">
                                        <?php echo htmlspecialchars($item['name']); ?>
                                    </a>
                                </h6>
                                <p class="card-text fw-bold"><?php echo formatPrice($item['sale_price'] ?: $item['price']); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
