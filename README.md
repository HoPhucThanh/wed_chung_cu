# Chung cư Management (PHP)

Đây là khung ứng dụng quản lý chung cư bằng PHP (plain PHP, PDO). Cách dùng nhanh:

1. Sao chép project vào `c:/xampp/htdocs/chungcu-management`.
2. Chỉnh `config/db.php` nếu cần (user/password/database).
3. Tạo database `chungcu_management` và các bảng theo mô tả của bạn (users, apartments, residents, fees, feedbacks, notifications).
4. Mở trình duyệt: `http://localhost/chungcu-management/public/index.php`.

Account mẫu: tạo user bằng SQL với `password` đã hash bằng `password_hash()`.
