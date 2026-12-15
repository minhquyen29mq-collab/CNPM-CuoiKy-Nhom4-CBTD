# Cài đặt và kiểm tra kết nối

[Quay về README](../README.md) · [Chọn tệp SQL](../SQL/CBTD_SQL_README.md) · [Kiểm thử](KIEM_THU.md)

## 1. Xác định đúng thư mục và phiên bản PHP

Đặt mã nguồn ở `C:\xampp\htdocs\chamdiem`. Mở thư mục này trong VS Code, chọn **Terminal → New Terminal → PowerShell**. Giữ nguyên cấu trúc `config`, `teacher`, `student`, `judge` và `includes` cạnh `index.php`.

```powershell
Get-Location
Test-Path .\index.php
$php = 'C:\xampp\php\php.exe'
& $php -v
& $php --ini
& $php -m
& $php -r "var_dump(function_exists('proc_open'), class_exists('ZipArchive'));"
python --version
g++ --version
```

Dùng PHP 8.2 trở lên cho trọn bộ. Hai kết quả của `var_dump` đều cần là `bool(true)` để chạy tiến trình và xử lý ZIP. Cần Python 3 khi dùng bộ chấm. Chỉ cần cài `g++` nếu chấm C++.

Nếu thiếu `zip`, `mbstring` hoặc `pdo_mysql`, mở đúng `php.ini` đang dùng. Tìm dòng `extension=zip`, `extension=mbstring` và `extension=pdo_mysql`, bật phần còn thiếu bằng cách bỏ dấu chấm phẩy ở đầu dòng. Khởi động lại Apache, chạy lại kiểm tra. Không thêm trùng dòng đã được bật. PHP dòng lệnh và PHP của Apache có thể đọc hai tệp cấu hình khác nhau.

## 2. Máy mới chưa có CSDL

1. Trong XAMPP bật Apache và MySQL. Máy dùng dịch vụ MySQL riêng chỉ cần dịch vụ hiện có. Kiểm tra cổng thực tế trước khi chỉnh cấu hình.
2. Mở [phpMyAdmin](http://localhost/phpmyadmin/) bằng tài khoản có quyền tạo CSDL. Kiểm tra chưa có CSDL `chamdiem`.
3. Từ trang chủ, chọn **Import → Choose File**, chọn [CBTD_CO_SO_DU_LIEU_TONG_HOP.sql](../SQL/CBTD_CO_SO_DU_LIEU_TONG_HOP.sql), bấm **Import**. Chỉ chạy một lần.
4. Kiểm tra đủ 10 bảng và có `OLE` trong `submission_results.status`. Hai lớp là `10A1`, `10A2`. Giáo viên `giaovien` phụ trách cả hai, học sinh `hs001` thuộc `10A1`. Chưa có đề hoặc bài nộp.
5. Nếu phpMyAdmin báo trùng tên hoặc nhập bị ngắt, dừng và kiểm tra CSDL. Không chạy lặp toàn bộ tệp.

<a id="tai-khoan-csdl"></a>

## 3. Kết nối bằng tài khoản MySQL cục bộ

Nếu dự án đã có tài khoản MySQL dùng được trên máy, dùng lại tài khoản đó và chuyển sang bước tạo tệp cục bộ. Các tên `admin`, `giaovien`, `hs001` chỉ dùng ở trang đăng nhập website.

**Khi chưa có tài khoản MySQL riêng**, mở tab SQL của phpMyAdmin bằng tài khoản quản trị MySQL. Thay chuỗi giữ chỗ bằng mật khẩu mới, riêng cho máy. Chỉ chạy khối này khi tài khoản chưa tồn tại và CSDL đã được tạo.

```sql
CREATE USER 'chamdiem_user'@'localhost'
  IDENTIFIED BY 'THAY_BANG_MAT_KHAU_RIENG_TREN_MAY';
GRANT SELECT, INSERT, UPDATE, DELETE
  ON chamdiem.* TO 'chamdiem_user'@'localhost';
```

Tài khoản ứng dụng thao tác trên 10 bảng đã tạo. Người cài đặt dùng tài khoản quản trị riêng khi cần tạo CSDL hay nâng cấp cấu trúc. Không cấp quyền toàn máy chủ cho tài khoản chạy website.

**Tạo tệp cấu hình trên máy** từ thư mục gốc của website.

```powershell
if (-not (Test-Path .\config\database.local.php)) {
    Copy-Item .\config\database.example.php .\config\database.local.php
}
```

Mở `config/database.local.php`. Ví dụ dưới đây minh họa cấu trúc, thay giá trị giữ chỗ trước khi lưu.

```php
<?php
return [
    'host' => 'localhost',
    'port' => 3306,
    'name' => 'chamdiem',
    'user' => 'chamdiem_user',
    'password' => 'THAY_BANG_MAT_KHAU_RIENG_TREN_MAY',
];
```

Để tệp mẫu trong kho ở trạng thái không chứa mật khẩu thật. Nếu dùng cổng khác, chỉnh trường `port`. Với cấu hình kết nối TCP, dùng đúng host và tài khoản MySQL đã cấp cho host đó. Cổng HTTP của Apache và cổng MySQL là hai thiết lập độc lập.

```powershell
& 'C:\xampp\php\php.exe' bao-cao-ab/demo.php check
```

Khi thấy **Kết nối OK** và đúng tên CSDL, mở [website](http://localhost/chamdiem/login.php). Đăng nhập với từng tài khoản cần dùng bằng mật khẩu tạm `123456` và thay ngay ở lần đầu. Mật khẩu mới phải khác mật khẩu cũ, dài ít nhất 6 ký tự và không quá 72 byte. Tránh tên đăng nhập và các mật khẩu dễ đoán. Nên dùng mật khẩu dài, riêng biệt.

<a id="da-cai"></a>

## 4. Máy đã có website hoặc cơ sở dữ liệu

- Nếu chỉ muốn đưa dự án lên GitHub, hãy làm trong bản clone riêng và giữ nguyên website đang chạy. Không cần nhập SQL để commit mã nguồn.
- Nếu muốn chạy phiên bản mới, xuất bản sao lưu và lưu kèm thư mục chứa các tệp test. Trước khi đổi phiên bản, xác minh bản sao có thể khôi phục.
- Nếu bản cũ có các hằng `DB_HOST`, `DB_NAME`, `DB_USER` và `DB_PASS` trong `config/database.php`, chuyển đúng bốn giá trị này vào các khóa `host`, `name`, `user`, `password` ở `database.local.php` trên máy. Bổ sung `port` theo dịch vụ MySQL đang hoạt động. Mật khẩu đã từng chia sẻ cần được thay trước khi tiếp tục sử dụng.
- Nếu hai máy dùng chung mã nguồn, mỗi máy giữ tệp cục bộ riêng. Không dùng `mysql.php` của gói trình diễn độc lập cho dự án này.
- [Tệp kiểm tra chỉ đọc](../SQL/CBTD_04_verify_readonly.sql) giúp xem cấu trúc hiện có. Các lệnh nâng cấp cần được xem lại rồi thử trên bản sao. Không nhập tệp cài mới đè lên CSDL hiện tại.
- Nếu đã có bài tập trong CSDL cũ, cần các tệp `uploads/testcases` tương ứng của chính bản đó. Gói GitHub chỉ chứa bộ test mẫu, không chứa kho dữ liệu phát sinh của máy cũ.

<a id="bo-cham"></a>

## 5. Kiểm tra Python, C++ và thư mục ghi

Trên Windows, kiểm tra vị trí bằng PowerShell.

```powershell
Get-Command python -All
Get-Command g++ -All
Test-Path .\judge\sandbox_run.py
Test-Path .\judge\security_check.py
```

Nếu Apache không nhận được `PATH`, mở [judge_config.php](../config/judge_config.php), thay **giá trị trên dòng đang có** bằng đường dẫn thực tế đến chương trình trên máy. Ví dụ minh họa dưới đây chỉ phù hợp khi hai tệp thực sự nằm ở các vị trí này.

```php
defined('PYTHON_CMD') || define('PYTHON_CMD', 'C:/Python312/python.exe');
defined('GPP_CMD') || define('GPP_CMD', 'C:/mingw64/bin/g++.exe');
```

Không thêm các dòng trùng sau khi hằng đã được khai báo. Giữ cấu hình giới hạn tài nguyên. Không commit các đường dẫn riêng của máy. Khởi động lại Apache, thử chương trình mẫu bằng chính giao diện web.

| Thiết lập trên bản mặc định | Giá trị |
|---|---|
| Thời gian mỗi test | 5 giây, cho phép đặt từ 1 đến 30 |
| Bộ nhớ mỗi test | 256 MB, cho phép đặt từ 32 đến 1.024 |
| Dung lượng mã nguồn | 200 KB khi dán hoặc tải tệp |
| Dữ liệu chạy thử tự nhập | 4 KB, hiển thị tối đa 10.000 ký tự đầu ra |
| Hạn mức chạy thử | 10 lần trong 60 giây cho một học sinh |
| Giới hạn đầu ra khi chấm | 1.048.576 byte |
| Lượt nộp tối đa của đề | Giáo viên cấu hình từ 1 đến 1.000 |

Bảo đảm tài khoản chạy Apache và PHP ghi được vào `uploads/testcases`, `uploads/tmp`. Công cụ báo cáo còn cần ghi tệp trạng thái trong `bao-cao-ab`. Chỉ cấp quyền cần thiết tại các thư mục này. Hệ thống dùng giờ `Asia/Ho_Chi_Minh`. Nếu thời hạn hiển thị sai, kiểm tra giờ hệ điều hành và cấu hình kết nối.

<a id="loi-mysql"></a>

## 6. Phân biệt lỗi kết nối

| Mã hoặc hiện tượng | Việc nên làm |
|---|---|
| `2002`, `2003` | Xác nhận dịch vụ MySQL đang chạy. So cổng, host hoặc socket của PHP CLI và Apache. Không bật hai máy chủ cùng cổng. |
| `1045`, `1698` | Máy chủ đã nhận kết nối nhưng từ chối xác thực. So đúng tên tài khoản, host và mật khẩu cục bộ. |
| `1044`, `1142`, `1143` | Kiểm tra quyền truy cập CSDL hoặc bảng theo thao tác đang thực hiện. |
| `1049` | Kiểm tra tên CSDL và dịch vụ đang kết nối. Không chạy lại SQL chỉ vì sai tên. |
| `could not find driver` | Kiểm tra `pdo_mysql` trên đúng bản PHP đang chạy. |
| `0-KIEM-TRA.bat` thành công nhưng trang lỗi | Đối chiếu đường dẫn dự án, PHP CLI, PHP của Apache và nhật ký Apache trên máy. Bước kiểm tra chỉ đọc, chưa kiểm chứng đủ quyền ghi hay trình Python. |
| Cửa sổ nhắc `mysql.php` | Bạn đang mở gói riêng. Đối với website này hãy mở `bao-cao-ab\0-KIEM-TRA.bat` trong thư mục có `index.php`. |

Chỉ gửi mã lỗi và triệu chứng sau khi đã che thông tin riêng. Không gửi nội dung tệp cấu hình có mật khẩu.

## 7. Kiểm tra trước khi trình diễn

- [ ] Mở website, đăng nhập và đổi mật khẩu thành công.
- [ ] Tạo đề cho 10A1, nhập 10 test và thử với `hs001`.
- [ ] Xác nhận chạy thử không tạo bài nộp. Nộp hai lần và kiểm tra lịch sử.
- [ ] Chấm thử bài HTML hoặc CSS, lưu điểm và nhận xét.
- [ ] Xem báo cáo đúng lớp, kiểm tra Excel và CSV.
- [ ] Mở bản trình diễn Unit Test và thử thay A05.
- [ ] Nếu đã tạo lớp mẫu, dọn đúng đợt sau buổi thử.
