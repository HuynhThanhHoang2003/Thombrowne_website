<?php
require_once 'config/config.php';

$page_title = "Sản Phẩm - " . SITE_NAME;

// Get filter parameters
$category_slug = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$sale = isset($_GET['sale']) ? 1 : 0;
$page = max(1, intval($_GET['page'] ?? 1));
$offset = ($page - 1) * PRODUCTS_PER_PAGE;

$conn = getDBConnection();

// Build query
$where = ["p.status = 'active'"];
$params = [];
$types = '';

if ($category_slug) {
    $where[] = "c.slug = ?";
    $params[] = $category_slug;
    $types .= 's';
}

if ($search) {
    $where[] = "(p.name LIKE ? OR p.description LIKE ?)";
    $search_term = "%$search%";
    $params[] = $search_term;
    $params[] = $search_term;
    $types .= 'ss';
}

if ($sale) {
    $where[] = "p.sale_price IS NOT NULL AND p.sale_price > 0";
}

$where_clause = implode(' AND ', $where);

// Get total count first (without LIMIT)
$count_sql = "SELECT COUNT(*) as total FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE $where_clause";
$count_params = $params;
$count_types = $types;

if (!empty($count_params)) {
    $count_stmt = $conn->prepare($count_sql);
    $count_stmt->bind_param($count_types, ...$count_params);
    $count_stmt->execute();
    $total = $count_stmt->get_result()->fetch_assoc()['total'];
} else {
    $result = $conn->query($count_sql);
    $total = $result->fetch_assoc()['total'];
}
$total_pages = ceil($total / PRODUCTS_PER_PAGE);

// Get products with pagination
$sql = "SELECT p.*, c.name as category_name, c.slug as category_slug
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE $where_clause 
        ORDER BY p.created_at DESC 
        LIMIT ? OFFSET ?";

$params[] = PRODUCTS_PER_PAGE;
$params[] = $offset;
$types .= 'ii';

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
} else {
    // Fallback if no params (shouldn't happen but just in case)
    $stmt->bind_param('ii', PRODUCTS_PER_PAGE, $offset);
}
$stmt->execute();
$products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get categories
$categories = $conn->query("SELECT * FROM categories WHERE parent_id IS NULL ORDER BY sort_order")->fetch_all(MYSQLI_ASSOC);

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
    
    <main class="py-5">
        <div class="container">
            <div class="row">
                <!-- Sidebar Filters -->
                <div class="col-md-3 mb-4">
                    <h5 class="mb-3">Danh Mục</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="products.php" class="text-decoration-none text-dark">Tất cả</a></li>
                        <?php foreach ($categories as $cat): ?>
                        <li class="mb-2">
                            <a href="products.php?category=<?php echo $cat['slug']; ?>" 
                               class="text-decoration-none text-dark <?php echo ($category_slug === $cat['slug']) ? 'fw-bold' : ''; ?>">
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    
                    <div class="mt-4">
                        <a href="products.php?sale=1" class="btn btn-outline-danger w-100">Sản Phẩm Sale</a>
                    </div>
                </div>
                
                <!-- Products Grid -->
                <div class="col-md-9">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="text-uppercase">
                            <?php 
                            if ($sale) {
                                echo 'Sản Phẩm Sale';
                            } elseif ($category_slug) {
                                // Get category name from categories list
                                $selected_category = null;
                                foreach ($categories as $cat) {
                                    if ($cat['slug'] === $category_slug) {
                                        $selected_category = $cat;
                                        break;
                                    }
                                }
                                echo 'Danh Mục: ' . htmlspecialchars($selected_category['name'] ?? $category_slug);
                            } elseif ($search) {
                                echo 'Kết quả tìm kiếm: ' . htmlspecialchars($search);
                            } else {
                                echo 'Tất Cả Sản Phẩm';
                            }
                            ?>
                        </h2>
                        <span class="text-muted"><?php echo $total; ?> sản phẩm</span>
                    </div>
                    
                    <?php if (empty($products)): ?>
                    <div class="alert alert-info">Không tìm thấy sản phẩm nào.</div>
                    <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($products as $product): ?>
                        <div class="col-lg-4 col-md-6">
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
                    
                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                    <nav class="mt-5">
                        <ul class="pagination justify-content-center">
                            <?php if ($page > 1): ?>
                            <li class="page-item"><a class="page-link" href="?page=<?php echo $page-1; ?><?php echo $category_slug ? '&category='.$category_slug : ''; ?><?php echo $search ? '&search='.$search : ''; ?>">Trước</a></li>
                            <?php endif; ?>
                            
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?><?php echo $category_slug ? '&category='.$category_slug : ''; ?><?php echo $search ? '&search='.$search : ''; ?>"><?php echo $i; ?></a>
                            </li>
                            <?php endfor; ?>
                            
                            <?php if ($page < $total_pages): ?>
                            <li class="page-item"><a class="page-link" href="?page=<?php echo $page+1; ?><?php echo $category_slug ? '&category='.$category_slug : ''; ?><?php echo $search ? '&search='.$search : ''; ?>">Sau</a></li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
