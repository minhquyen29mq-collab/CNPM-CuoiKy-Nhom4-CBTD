# Release Notes · Chấm điểm Tin học

**Nhóm 4 · CNPM 23SPT · Thứ Hai, tiết 1–4 · Bản bàn giao ngày 15/12/2026**

[README](README.md) · [Requirement & Design](docs/REQUIREMENT_DESIGN.md) · [Cài đặt](docs/CAI_DAT.md) · [Unit Test](docs/KIEM_THU.md)

## Thành viên và phân công

Giảng viên phụ trách là TS. Vũ Thị Trà. Nhóm đề xuất tỷ lệ đóng góp dựa trên trách nhiệm, khối lượng và kết quả công việc.

| Thành viên | Phần việc của từng thành viên | Tỷ lệ |
|---|---|---:|
| Nguyễn Thị Minh Quyên · Trưởng nhóm | Đề xuất ý tưởng, xác định yêu cầu hệ thống. Thiết kế quy trình nghiệp vụ, bố cục giao diện và luồng điều hướng. Rà soát, đề xuất hoàn thiện sản phẩm. Điều phối tiến độ và hoàn thiện tài liệu Requirement & Design. | 17% |
| Bùi Đình Đạt | Lập trình chức năng tạo, thiết lập và giao bài tập. Thực hành lập trình, nộp bài và quản lý lịch sử nộp bài. Tích hợp bộ chấm, cấu hình và triển khai hệ thống. | 17% |
| Trần Phạm Phương Trinh | Phân tích, thiết kế nghiệp vụ và kiểm thử chức năng đăng nhập, đăng xuất, đổi mật khẩu, quản lý tài khoản giáo viên và phân quyền truy cập. | 16,5% |
| Ngô Thị Phương Thảo | Phân tích, thiết kế nghiệp vụ và kiểm thử chức năng quản lý lớp học, học sinh, phân công giáo viên và nhập danh sách học sinh từ CSV. | 16,5% |
| Trần Thị Diệu Huyền | Phân tích, thiết kế nghiệp vụ và kiểm thử chức năng quản lý test case, nhập bộ test, thiết lập trọng số và đánh giá kết quả chấm tự động. | 16,5% |
| Lê Thị Hương Giang | Phân tích, thiết kế nghiệp vụ và kiểm thử chức năng quản lý kết quả bài nộp, chấm điểm thủ công, nhận xét, thống kê và xuất bảng điểm. | 16,5% |
| **Tổng** | | **100%** |

## Phạm vi

Giáo viên quản lý lớp, giao bài và đánh giá kết quả. Học sinh chạy thử, nộp bài, xem lịch sử và nhận xét. Python/C++ dùng bộ chấm tự động. HTML/CSS dùng xem trước và chấm tay. Báo cáo theo lớp hoặc đề hỗ trợ tải XLSX và CSV.

<a id="chay-source-code"></a>

## Chú giải cách chạy Source Code cho người mới

[Hướng dẫn cài đặt từng bước, có cách xử lý lỗi](docs/CAI_DAT.md#nguoi-moi) · [Mở kho GitHub](https://github.com/minhquyen29mq-collab/CNPM-CuoiKy-Nhom4-CBTD)

**Mục tiêu** là mở được website trên máy Windows, đăng nhập với hai vai trò và xem điểm của bài Python đầu tiên. Người tải ZIP không cần cài Git hoặc Composer để chạy website.

### Lần đầu tiên

1. Trên GitHub, chọn nhánh đã có `index.php` và thư mục `SQL`. Bấm **Code → Download ZIP**, sau đó **Extract All**. Nếu nhánh `main` mới có README, kiểm tra nhánh `dat/ban-cuoi-ky` đã được nhóm đẩy lên hay chưa.
2. Cài [XAMPP cho Windows](https://www.apachefriends.org/download.html) có PHP 8.2 trở lên và [Python 3](https://www.python.org/downloads/windows/). Để chấm C++ cần thêm `g++`. Có thể bỏ qua C++ khi thử bài Python đầu tiên.
3. Đặt thư mục chứa trực tiếp `index.php` vào `htdocs` và đổi tên thành `chamdiem`. Ví dụ trên ổ D là `D:\Xampp\htdocs\chamdiem\index.php`. Giữ nguyên bản cài cũ nếu đã có. Xem [cách xử lý máy đã cài](docs/CAI_DAT.md#da-cai).
4. Trong **XAMPP Control Panel**, bật Apache và MySQL. Mở [phpMyAdmin](http://localhost/phpmyadmin/). Chỉ khi chưa có CSDL `chamdiem`, chọn **Import → Choose File**, chọn [SQL tổng hợp](SQL/CBTD_CO_SO_DU_LIEU_TONG_HOP.sql) trên máy và bấm **Import**. Kiểm tra đã có 10 bảng. Tệp này tự tạo CSDL và tài khoản website.
5. [Tạo người dùng MySQL cục bộ nếu chưa có](docs/CAI_DAT.md#tai-khoan-csdl). Trong `config`, sao chép `database.example.php` thành `database.local.php`. Điền host, cổng, tên CSDL, tài khoản và mật khẩu MySQL. Giữ tệp cục bộ ngoài Git. Mở `bao-cao-ab\0-KIEM-TRA.bat` để kiểm tra.
6. Mở [http://localhost/chamdiem/login.php](http://localhost/chamdiem/login.php). Các tài khoản web mẫu là `admin`, `giaovien` và `hs001`. Mật khẩu tạm `123456` cần đổi ngay lần đăng nhập đầu. Dùng mật khẩu mới cho các lần sau.
7. Với `giaovien`, [tạo đề Python tính tổng hai số](README.md#bai-mau) cho 10A1, nhập [bộ 10 test](Test%20case/Test%20case.zip). Trong cửa sổ riêng tư, đăng nhập `hs001`, mở **Bài tập của tôi**, nộp lời giải và xem **Kết quả**. Giáo viên mở **Thống kê báo cáo**, lọc 10A1 để đối chiếu.

### Những lần sử dụng tiếp theo

Bật Apache và MySQL nếu đã tắt, mở lại địa chỉ website rồi đăng nhập. Giữ nguyên CSDL, cấu hình và thư mục `uploads/testcases`. Không cần tải lại dự án hay nhập lại SQL. Đóng phiên đăng nhập và dừng các dịch vụ do bạn mở sau khi sử dụng nếu không còn ứng dụng nào cần đến chúng.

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
