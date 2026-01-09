<?php
require_once 'config/config.php';
require_once 'includes/functions.php';

// Auto redirect admin to admin panel
if (isLoggedIn() && isAdmin()) {
    header('Location: ' . BASE_URL . 'admin/index.php');
    exit;
}

$page_title = "Thom Browne - Official Website";

// Get categories for menu
$conn = getDBConnection();
$categories = $conn->query("SELECT * FROM categories WHERE parent_id IS NULL ORDER BY sort_order")->fetch_all(MYSQLI_ASSOC);

// Get featured products
$featured_products = $conn->query("SELECT * FROM products WHERE featured = 1 AND status = 'active' ORDER BY created_at DESC LIMIT 4")->fetch_all(MYSQLI_ASSOC);

// Get best seller products
$best_sellers = $conn->query("SELECT * FROM products WHERE best_seller = 1 AND status = 'active' ORDER BY views DESC LIMIT 4")->fetch_all(MYSQLI_ASSOC);

// Get hero image
$images = getImagesFromFolder('assets/images');
$heroImage = !empty($images) ? $images[0] : 'https://via.placeholder.com/1920x800/000000/FFFFFF?text=THOM+BROWNE';

$conn->close();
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
    
    <main>
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="container-fluid p-0">
                <div class="row g-0">
                    <div class="col-12">
                        <div class="hero-banner position-relative">
                            <img src="<?php echo htmlspecialchars($heroImage); ?>" 
                                 class="img-fluid w-100" alt="Thom Browne Hero" style="height: 80vh; object-fit: cover;">
                            <div class="position-absolute top-50 start-50 translate-middle text-center text-white">
                                <h1 class="display-1 fw-bold mb-4">THOM BROWNE</h1>
                                <p class="lead">DISCOVER SS26</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Quick Links Section -->
        <section class="quick-links py-5">
            <div class="container">
                <div class="row g-4 justify-content-center">
                    <?php
                    $quickLinks = [
                        ['title' => 'SHOP MENS', 'slug' => 'men'],
                        ['title' => 'SHOP WOMENS', 'slug' => 'women'],
                        ['title' => 'SHOP CHILDREN', 'slug' => 'children']
                    ];
                    $quickLinkImages = array_slice($images, 1, 4);
                    foreach ($quickLinks as $index => $link):
                        $image = isset($quickLinkImages[$index]) ? $quickLinkImages[$index] : 'https://via.placeholder.com/300x300';
                    ?>
                    <div class="col-md-4 col-6">
                        <a href="products.php?category=<?php echo $link['slug']; ?>" class="text-decoration-none text-dark">
                            <div class="text-center">
                                <div class="mb-3" style="height: 300px; overflow: hidden;">
                                    <img src="<?php echo htmlspecialchars($image); ?>" 
                                         class="img-fluid rounded w-100 h-100" alt="<?php echo $link['title']; ?>" 
                                         style="object-fit: cover;">
                                </div>
                                <h5 class="text-uppercase"><?php echo $link['title']; ?></h5>
                            </div>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Best Sellers Section -->
        <?php if (!empty($best_sellers)): ?>
        <section class="best-sellers py-5 bg-light">
            <div class="container">
                <h2 class="text-center text-uppercase mb-5">SẢN PHẨM BÁN CHẠY</h2>
                <div class="row g-4">
                    <?php foreach ($best_sellers as $product): ?>
                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="card border-0 h-100">
                            <a href="product-detail.php?id=<?php echo $product['id']; ?>">
                                <div style="height: 400px; overflow: hidden;">
                                    <img src="<?php echo htmlspecialchars($product['image'] ?: 'https://via.placeholder.com/400x500'); ?>" 
                                         class="card-img-top w-100 h-100" alt="<?php echo htmlspecialchars($product['name']); ?>"
                                         style="object-fit: cover;">
                                </div>
                            </a>
                            <div class="card-body px-0">
                                <h6 class="card-title mb-1">
                                    <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="text-dark text-decoration-none">
                                        <?php echo htmlspecialchars($product['name']); ?>
                                    </a>
                                </h6>
                                <p class="card-text fw-bold">
                                    <?php echo formatPrice($product['sale_price'] ?: $product['price']); ?>
                                    <?php if ($product['sale_price']): ?>
                                    <span class="text-muted text-decoration-line-through ms-2"><?php echo formatPrice($product['price']); ?></span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- Featured Products Section -->
        <?php if (!empty($featured_products)): ?>
        <section class="featured-products py-5">
            <div class="container">
                <h2 class="text-center text-uppercase mb-5">SẢN PHẨM NỔI BẬT</h2>
                <div class="row g-4">
                    <?php foreach ($featured_products as $product): ?>
                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="card border-0 h-100">
                            <a href="product-detail.php?id=<?php echo $product['id']; ?>">
                                <div style="height: 400px; overflow: hidden;">
                                    <img src="<?php echo htmlspecialchars($product['image'] ?: 'https://via.placeholder.com/400x500'); ?>" 
                                         class="card-img-top w-100 h-100" alt="<?php echo htmlspecialchars($product['name']); ?>"
                                         style="object-fit: cover;">
                                </div>
                            </a>
                            <div class="card-body px-0">
                                <h6 class="card-title mb-1">
                                    <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="text-dark text-decoration-none">
                                        <?php echo htmlspecialchars($product['name']); ?>
                                    </a>
                                </h6>
                                <p class="card-text fw-bold">
                                    <?php echo formatPrice($product['sale_price'] ?: $product['price']); ?>
                                    <?php if ($product['sale_price']): ?>
                                    <span class="text-muted text-decoration-line-through ms-2"><?php echo formatPrice($product['price']); ?></span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-center mt-4">
                    <a href="products.php" class="btn btn-outline-dark">Xem Tất Cả Sản Phẩm</a>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- Newsletter Section -->
        <section class="newsletter py-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8 text-center">
                        <h3 class="text-uppercase mb-3">ĐĂNG KÝ NHẬN THÔNG TIN</h3>
                        <p class="mb-4">Đăng ký để nhận thông tin sớm nhất về các bộ sưu tập và sự kiện độc quyền từ Thom Browne.</p>
                        <form class="d-flex gap-2 justify-content-center" method="POST" action="newsletter-subscribe.php">
                            <input type="email" name="email" class="form-control" style="max-width: 400px;" placeholder="Nhập email của bạn" required>
                            <button type="submit" class="btn btn-dark text-uppercase">Đăng Ký</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>

