<?php
session_start();

// Base URL
define('BASE_URL', 'http://localhost/Thombrowne_Php/');

// Site Configuration
define('SITE_NAME', 'Thom Browne');
define('SITE_EMAIL', 'info@thombrowne.com');

// Paths
define('UPLOAD_PATH', __DIR__ . '/../assets/images/');
define('UPLOAD_URL', BASE_URL . 'assets/images/');

// Pagination
define('PRODUCTS_PER_PAGE', 12);
define('POSTS_PER_PAGE', 10);

// Include database
require_once __DIR__ . '/database.php';

// Helper Functions
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . 'auth/login.php');
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: ' . BASE_URL . 'index.php');
        exit;
    }
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function formatPrice($price) {
    return number_format($price, 2) . ' $';
}

function generateOrderNumber() {
    return 'TB' . date('Ymd') . strtoupper(substr(uniqid(), -6));
}
?>
