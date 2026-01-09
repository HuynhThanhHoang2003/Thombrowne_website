# Thom Browne E-commerce Website

Website thương mại điện tử clone layout của Thom Browne, được xây dựng bằng PHP và Bootstrap.

## Tính năng

### 1. Trang chủ
- Hiển thị sản phẩm nổi bật
- Sản phẩm bán chạy
- Quick links đến các danh mục
- Newsletter subscription

### 2. Hệ thống đăng nhập/đăng ký
- Đăng ký tài khoản mới
- Đăng nhập/đăng xuất
- Phân quyền (Customer/Admin)

### 3. Quản lý sản phẩm
- Xem danh sách sản phẩm
- Tìm kiếm và lọc theo danh mục
- Chi tiết sản phẩm
- Thêm vào giỏ hàng (yêu cầu đăng nhập)

### 4. Giỏ hàng và đặt hàng
- Quản lý giỏ hàng
- Cập nhật số lượng
- Thanh toán (COD hoặc Online)
- Xem lịch sử đơn hàng

### 5. Blog
- Xem danh sách bài viết
- Chi tiết bài viết
- Phân loại bài viết

### 6. Admin Panel
- Dashboard với thống kê
- Quản lý sản phẩm (Thêm/Sửa/Xóa)
- Quản lý đơn hàng (Xem/Cập nhật trạng thái)
- Quản lý bài viết (Thêm/Sửa/Xóa)
- Thống kê doanh thu và đơn hàng

## Cài đặt

### 1. Database
- Import file `database/schema.sql` vào MySQL
- Cập nhật thông tin database trong `config/database.php`

### 2. Cấu hình
- Cập nhật `BASE_URL` trong `config/config.php` nếu cần

### 3. Tài khoản Admin mặc định
- Username: `admin`
- Password: `admin123` (cần đổi sau khi đăng nhập)

## Cấu trúc thư mục

```
Thombrowne_Php/
├── admin/              # Trang quản trị
├── assets/             # CSS, JS, Images
├── auth/               # Đăng nhập/Đăng ký
├── config/             # Cấu hình
├── database/           # SQL schema
├── includes/           # Header, Footer, Functions
├── index.php           # Trang chủ
├── products.php        # Danh sách sản phẩm
├── product-detail.php  # Chi tiết sản phẩm
├── cart.php            # Giỏ hàng
├── checkout.php        # Thanh toán
├── orders.php          # Đơn hàng của tôi
├── blog.php            # Blog
└── ...
```

## Yêu cầu hệ thống

- PHP 7.4+
- MySQL 5.7+
- Apache/Nginx
- Bootstrap 5 (CDN)

## Lưu ý

- Thanh toán trực tuyến hiện tại là demo, cần tích hợp gateway thực tế (VNPay, MoMo, PayPal, etc.)
- Cần cấu hình upload cho phép upload hình ảnh
- Đảm bảo quyền ghi cho thư mục `assets/images/`
