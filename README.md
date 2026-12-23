# Website Nguyễn Khánh Toàn – bản thiết kế lại

Website cá nhân phục vụ môn học Khai phá dữ liệu, tập trung vào hồ sơ học tập, môn đã học, sản phẩm thực hành và góc chia sẻ. Đây là bản PHP + MySQL để chạy trên XAMPP hoặc hosting hỗ trợ PHP/MySQL.

## 1. Chạy thử trên máy bằng XAMPP
1. Cài XAMPP, bật Apache và MySQL.
2. Giải nén thư mục vào `C:\xampp\htdocs\nguyen-khanh-toan-6107-v2`.
3. Mở phpMyAdmin, tạo database tên `khanhtoan_website` (collation `utf8mb4_unicode_ci`).
4. Import `database/schema.sql`.
5. Sao chép `config/config.example.php` thành `config/config.php`, điền thông tin database.
6. Mở `http://localhost/nguyen-khanh-toan-6107-v2/install.php`.
7. Tạo tài khoản Admin bằng mật khẩu mới dài ít nhất 12 ký tự.
8. XÓA file `install.php` sau khi tạo tài khoản.
9. Mở `http://localhost/nguyen-khanh-toan-6107-v2/`.

## 2. Quản trị
- Đường dẫn: `/admin/login.php`
- Đăng nhập bằng tài khoản vừa tạo.
- Quản lý bài viết: thêm, sửa, xóa; chọn bản nháp hoặc công khai.
- Quản lý dự án: thêm và xóa dự án.
- Nội dung được lưu trong MySQL; không cần sửa code để đăng bài.

## 3. Đưa lên hosting
1. Đăng ký hosting có PHP 8.1+ và MySQL.
2. Tạo database/user trong hosting.
3. Upload source lên thư mục web (thường là `public_html`).
4. Import `database/schema.sql` vào database hosting.
5. Tạo `config/config.php` từ file mẫu và điền thông tin database hosting.
6. Truy cập `/install.php`, tạo Admin mới rồi xóa `install.php`.
7. Kiểm tra website, trang Admin và các chức năng trước khi gửi link.

## 4. Lưu ý bảo mật
- Không đưa mật khẩu Admin lên GitHub hoặc gửi trong chat.
- Dùng mật khẩu mới, riêng biệt, tối thiểu 12 ký tự.
- Không để `install.php` tồn tại sau khi cài.
- `config/config.php` không được commit lên GitHub.
- Bản hiện tại là MVP học tập; trước khi dùng công khai nên bổ sung CSRF protection, giới hạn đăng nhập, kiểm tra URL dự án và sao lưu database.

## 5. Thông tin hiện có
- Nguyễn Khánh Toàn / Enochisa
- Cao đẳng Kỹ thuật Cao Thắng
- Công nghệ thông tin – Ứng dụng trí tuệ nhân tạo
- Định hướng: Game AI Engineer
- Sở thích: AI và phát triển trò chơi điện tử
- Email: khanhtoan061007@gmail.com
- GitHub: https://github.com/KhanhToan610
- Các môn đã học được liệt kê ở trang Học tập; không hiển thị điểm.
