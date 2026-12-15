# Sử dụng phiên bản giao diện 1

Gói này chứa trọn mã nguồn của phiên bản xanh navy, dùng ảnh trang chủ từ bản “giao diện 1” và bộ phông tiếng Việt Noto của bản mới.

## Cài thử riêng

Giải nén để có thư mục `chamdiem`. Khi dùng XAMPP, ứng dụng cần được phục vụ ở đường dẫn `/chamdiem/`. Nếu đang chạy một bản khác, dùng một môi trường hoặc virtual host riêng cũng có đường dẫn này để thử song song. Xem `docs/CAI_DAT.md` trong cùng dự án về PHP và cơ sở dữ liệu.

## Đổi giao diện trên bản “giao diện + font chữ mới” đang chạy

Chép các tệp sau vào đúng vị trí tương ứng trong thư mục `chamdiem` của bản đó. Tạo thư mục `img` nếu cần.

- `assets/css/style.css`
- `assets/css/dashboard-theme.css`
- `assets/img/hoc-hieu.svg`
- `assets/img/icons.svg`
- `img/dashboard-study.jpg`
- `includes/ui_assets.php`
- `includes/sidebar.php`
- `includes/auth_cover.php`
- `includes/dashboard_intro.php`
- `teacher/dashboard.php`
- `teacher/reports.php`
- `student/dashboard.php`

Thay đổi giao diện chỉ cần các tệp trong danh sách trên. Có thể tải lại bằng Ctrl + F5 sau khi chép. Cấu hình kết nối, dữ liệu học sinh, bài đã nộp và bộ test tiếp tục dùng từ bản đang chạy.
