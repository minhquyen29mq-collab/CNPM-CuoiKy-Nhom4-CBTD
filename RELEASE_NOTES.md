# Release Notes · Chấm điểm Tin học

**Nhóm 4 · CNPM 23SPT · Thứ Hai, tiết 1–4 · Bản bàn giao ngày 15/12/2026**

[README](README.md) · [Requirement & Design](docs/REQUIREMENT_DESIGN.md) · [Cài đặt](docs/CAI_DAT.md) · [Unit Test](docs/KIEM_THU.md)

## Thành viên và phân công

| Thành viên | Phần việc theo hồ sơ nhóm | Tỷ lệ |
|---|---|---:|
| Nguyễn Thị Minh Quyên · Trưởng nhóm | Điều phối, phân tích yêu cầu, thiết kế CSDL và tổng hợp báo cáo. | 17% |
| Bùi Đình Đạt | Tích hợp nộp bài, chấm Python/C++ và kiểm thử. | 17% |
| Ngô Thị Phương Thảo | Quản lý lớp, học sinh, phân công giáo viên và nhập danh sách CSV. | 16,5% |
| Trần Thị Diệu Huyền | Tạo, chỉnh sửa, giao đề, đặt thời hạn, lượt nộp và quản lý bộ test. | 16,5% |
| Trần Phạm Phương Trinh | Xác thực, đổi mật khẩu, phân quyền và quản lý tài khoản. | 16,5% |
| Lê Thị Hương Giang | Quản lý bài nộp, kết quả, chấm thủ công, thống kê và xuất bảng điểm. | 16,5% |
| **Tổng** | | **100%** |

## Phạm vi

Giáo viên quản lý lớp, giao bài và đánh giá kết quả. Học sinh chạy thử, nộp bài, xem lịch sử và nhận xét. Python/C++ dùng bộ chấm tự động. HTML/CSS dùng xem trước và chấm tay. Báo cáo theo lớp hoặc đề hỗ trợ tải XLSX và CSV.

## Chạy mã nguồn

1. Dùng PHP 8.2+, Apache và MySQL/MariaDB. Trên Windows, đặt `index.php` ở `C:\xampp\htdocs\chamdiem\index.php`. Bật Apache và MySQL.
2. Khi chưa có CSDL `chamdiem`, nhập [SQL tổng hợp](SQL/CBTD_CO_SO_DU_LIEU_TONG_HOP.sql) từ trang chủ phpMyAdmin. Nếu đã có dữ liệu, kiểm tra và sao lưu trước. Không nhập lại.
3. Sao chép `config/database.example.php` thành `config/database.local.php` trên máy và điền thông tin tài khoản MySQL của máy. Xem [cách tạo người dùng có quyền giới hạn](docs/CAI_DAT.md#tai-khoan-csdl).
4. Cài Python 3, thêm `g++` khi chấm C++. Cấu hình [judge_config.php](config/judge_config.php) nếu Apache không nhận các lệnh. Bật PHP ZipArchive khi nhập bộ test hoặc xuất Excel.
5. Vào [đăng nhập](http://localhost/chamdiem/login.php). Dùng `admin`, `giaovien` hoặc `hs001` với mật khẩu tạm `123456` và đổi khi được yêu cầu. Bản cài mới có hai lớp, chưa có đề.
6. Tạo [bài tổng hai số](README.md#bai-mau) hoặc [lớp báo cáo mẫu](README.md#bao-cao). Chỉ chạy tiện ích tạo lớp trên CSDL thực hành vì nó thêm dữ liệu vào website.

## Chạy Unit Test

Từ thư mục gốc, chạy `php tests/run.php` hoặc nhấp đúp `CHAY-TEST.bat`. Dùng `MO-DEMO.bat` để thử thay đổi A05. Khi đã chạy `composer install`, dùng `php vendor/bin/phpunit tests/OutputsMatchTest.php --testdox` để trình bày đúng 52 ca của một hàm.

## Thay đổi trong bản đưa lên GitHub

- Tách tài khoản kết nối thật khỏi các tệp chia sẻ. Bổ sung cấu hình mẫu và quy tắc Git để bỏ qua thông tin máy cá nhân, bộ nhớ tạm và dữ liệu chấm phát sinh.
- Đồng bộ `chamdiem.sql` với tệp SQL tổng hợp của nhóm. Giữ 10 bảng và trạng thái OLE. Bỏ các thao tác khởi tạo tài khoản MySQL kèm mật khẩu cứng và phân quyền hàng loạt của tệp gốc cũ.
- Đóng gói lại bộ test từ 10 tệp đầu vào và 10 tệp đáp án, bổ sung `test1.out` còn thiếu trong ZIP cũ.
- Chuyển nội dung báo cáo yêu cầu và thiết kế sang Markdown để đọc trực tiếp trên GitHub, giữ các sơ đồ và bảng. Bản Word có mã sinh viên được giữ riêng.
- Giữ mã nghiệp vụ chấm, giao diện, các lớp kiểm thử và tiện ích tạo lớp của nhóm. Không đưa tệp chẩn đoán, danh sách đường dẫn máy, tệp giới hạn lượt chạy hay dữ liệu của các đợt chấm cũ lên kho.

## Kết quả và giới hạn

Bản kiểm tra cục bộ dùng Linux, PHP 8.4.27, MariaDB 11.8.9 và PHPUnit 11.5.57. [Hồ sơ kiểm thử](docs/KIEM_THU.md) ghi phạm vi đã chạy, đầu vào và kết quả. Các tệp BAT là lối tắt dành cho Windows. Cần kiểm tra trực tiếp chúng và cấu hình XAMPP trên máy trình bày. Các trang soạn và xem đề dùng một số tài nguyên từ CDN.

Bộ chấm chạy mã nguồn trên máy chủ. Sử dụng môi trường thực hành cô lập và bài làm đã kiểm tra. Chưa đánh giá khả năng phục vụ đồng thời nhiều lớp hay mức cô lập mã không tin cậy. Biểu đồ có thể cần mạng để tải Chart.js. Khi đổi điểm hoặc bộ test, giáo viên cần chấm lại và đối chiếu dữ liệu.
