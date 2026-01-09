-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping data for table thombrowne_db.cart: ~0 rows (approximately)

-- Dumping data for table thombrowne_db.categories: ~3 rows (approximately)
INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `description`, `image`, `sort_order`, `created_at`) VALUES
	(1, 'MEN', 'men', NULL, 'Men Collection', NULL, 0, '2026-01-09 14:18:32'),
	(2, 'WOMEN', 'women', NULL, 'Women Collection', NULL, 0, '2026-01-09 14:18:32'),
	(3, 'CHILDREN', 'children', NULL, 'Children Collection', NULL, 0, '2026-01-09 14:18:32');

-- Dumping data for table thombrowne_db.orders: ~0 rows (approximately)
INSERT INTO `orders` (`id`, `order_number`, `user_id`, `total_amount`, `shipping_address`, `billing_address`, `phone`, `email`, `payment_method`, `payment_status`, `order_status`, `notes`, `created_at`, `updated_at`) VALUES
	(1, 'TB20260109AC1072', 2, 149.00, 'ăddawda', NULL, '365737998', 'khaonienhoang2003@gmail.com', 'online', 'paid', 'delivered', '', '2026-01-09 15:41:30', '2026-01-09 15:42:34');

-- Dumping data for table thombrowne_db.order_items: ~0 rows (approximately)
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `product_price`, `quantity`, `subtotal`) VALUES
	(1, 1, 9, 'Quần 2', 149.00, 1, 149.00);

-- Dumping data for table thombrowne_db.posts: ~0 rows (approximately)
INSERT INTO `posts` (`id`, `title`, `slug`, `content`, `excerpt`, `image`, `author_id`, `category`, `status`, `views`, `created_at`, `updated_at`) VALUES
	(1, 'Quần thombrowne thời trang tương lai', 'qu-n-thombrowne-th-i-trang-t-ng-lai', 'Quần Thom Browne không chỉ là một món đồ thời trang, mà còn là biểu tượng của sự lịch lãm mang hơi thở đương đại. Điểm nhận diện đặc trưng chính là dải sọc ba màu Red-White-Blue và bốn vòng trắng (4-Bar) tinh tế ở bắp đùi, tạo nên một &quot;ngôn ngữ thiết kế&quot; không thể nhầm lẫn.\r\n\r\nDù là quần tây may đo chuẩn chỉnh hay quần nỉ (sweatpants) năng động, Thom Browne luôn giữ được phom dáng gọn gàng, tôn vinh đường nét cơ thể. Chất liệu vải cao cấp kết hợp cùng đường may tỉ mỉ giúp người mặc toát lên vẻ tri thức, sang trọng nhưng vẫn rất trẻ trung. Đây chính là lựa chọn hoàn hảo cho những quý ông muốn khẳng định đẳng cấp riêng biệt.', 'Thời gian Thombrowne đẳng cấp thế giới', 'assets/images/posts/6961214a6210c.webp', 1, '', 'published', 4, '2026-01-09 15:39:54', '2026-01-09 15:49:30');

-- Dumping data for table thombrowne_db.products: ~1 rows (approximately)
INSERT INTO `products` (`id`, `name`, `slug`, `description`, `short_description`, `price`, `sale_price`, `sku`, `category_id`, `image`, `gallery`, `stock`, `status`, `featured`, `best_seller`, `views`, `created_at`, `updated_at`) VALUES
	(4, 'Cardigan 01', 'cardigan-01', '', NULL, 150.00, 100.00, '', 1, 'assets/images/products/69611ab43c940.webp', NULL, 10, 'active', 1, 1, 0, '2026-01-09 15:11:48', '2026-01-09 15:11:48'),
	(6, 'Cardigan 02', 'cardigan-02', '', NULL, 200.00, 150.00, NULL, 1, 'assets/images/products/6961201bc249d.webp', NULL, 15, 'active', 1, 1, 0, '2026-01-09 15:34:51', '2026-01-09 15:34:51'),
	(7, 'Giày 01', 'gi-y-01', '', NULL, 200.00, 150.00, NULL, 1, 'assets/images/products/696120588bd2c.webp', NULL, 10, 'active', 1, 1, 0, '2026-01-09 15:35:52', '2026-01-09 15:35:52'),
	(8, 'Quan 01', 'quan-01', '', NULL, 150.00, 100.00, NULL, 1, 'assets/images/products/696120875a49c.webp', NULL, 15, 'active', 0, 0, 0, '2026-01-09 15:36:39', '2026-01-09 15:36:39'),
	(9, 'Quần 2', 'qu-n-2', '', NULL, 199.00, 149.00, NULL, 1, 'assets/images/products/6961209d9a7e0.webp', NULL, 14, 'active', 1, 1, 5, '2026-01-09 15:37:01', '2026-01-09 15:49:41');

-- Dumping data for table thombrowne_db.users: ~1 rows (approximately)
INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `phone`, `address`, `role`, `created_at`, `updated_at`) VALUES
	(1, 'admin', 'admin@thombrowne.com', '$2y$10$pvHREamMGzWDI49100Cu8u.lUJx6zqg/nFm8yar1Vf4JZeDu8mJki', 'Administrator', NULL, NULL, 'admin', '2026-01-09 14:18:32', '2026-01-09 14:26:21'),
	(2, 'hoang', 'khaonienhoang2003@gmail.com', '$2y$10$tGt63u8GWdipG7u3CtLg5.ZLyFZFWNrFA/jyh9ZoWWix5gy.2oPB6', 'HOANG HUYNH THANH', NULL, NULL, 'customer', '2026-01-09 15:40:55', '2026-01-09 15:40:55');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
