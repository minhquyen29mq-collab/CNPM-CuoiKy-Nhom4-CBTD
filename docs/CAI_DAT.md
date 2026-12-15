# Cài đặt và kiểm tra kết nối

[Quay về README](../README.md) · [Chọn tệp SQL](../SQL/CBTD_SQL_README.md) · [Kiểm thử](KIEM_THU.md)

<a id="nguoi-moi"></a>

## Từ GitHub đến bài nộp đầu tiên trên Windows

Bạn có thể làm theo hướng dẫn bằng chuột. Các lệnh cuối phần này chỉ dùng khi cần kiểm tra thêm. Ví dụ sử dụng XAMPP đặt ở `D:\Xampp`. Nếu bạn cài ở `C:\xampp`, thay phần đầu đường dẫn tương ứng. Địa chỉ trên trình duyệt vẫn giữ nguyên khi đổi ổ đĩa.

### A. Cần cài gì?

| Công cụ | Dùng để làm gì? | Cần khi nào? |
|---|---|---|
| [XAMPP cho Windows](https://www.apachefriends.org/download.html) có PHP 8.2 trở lên | Apache phục vụ trang web, PHP chạy mã nguồn, MySQL/MariaDB lưu dữ liệu, phpMyAdmin quản lý CSDL | Mở website theo hướng dẫn này |
| [Python 3 cho Windows](https://www.python.org/downloads/windows/) | Chạy lời giải Python và công cụ giới hạn tài nguyên | Khi chấm Python và C++ |
| [VS Code](https://code.visualstudio.com/) hoặc trình soạn thảo văn bản | Sửa tệp cấu hình trên máy | Chỉ cần một trình soạn thảo |
| Trình biên dịch `g++` | Biên dịch bài C++ | Có thể cài sau khi đã thử xong Python |

Tải ZIP qua trình duyệt không đòi hỏi cài Git. Composer chỉ cần khi chạy PHPUnit. Không cần cài riêng một máy chủ MySQL thứ hai nếu đã dùng MySQL của XAMPP.

**Cài đặt trên máy mới.** Mở bộ cài XAMPP, giữ các thành phần Apache, MySQL, PHP và phpMyAdmin. Chọn thư mục cài đặt, bấm **Next** theo hướng dẫn đến **Finish**. Khi cài Python, chọn **Add python.exe to PATH** nếu bộ cài có tùy chọn này. Sau khi cài, đóng rồi mở lại Terminal. Chỉ chạy mã đã kiểm tra trên máy cá nhân, không mở máy chấm ra Internet.

### B. Tải đúng mã nguồn

1. Mở [kho GitHub Nhóm 4](https://github.com/minhquyen29mq-collab/CNPM-CuoiKy-Nhom4-CBTD) và chọn thẻ **Code**.
2. Nhìn bộ chọn nhánh bên trái danh sách tệp. Ưu tiên `main` sau khi nhóm gộp mã. Nếu chỉ có README, chọn `dat/ban-cuoi-ky` nếu nhánh này đã được đẩy lên. Chỉ tải khi thấy `index.php`, `teacher`, `student`, `config` và `SQL`. Nếu chưa có nhánh nào chứa mã, liên hệ nhóm để lấy đúng bản phát hành.
3. Bấm nút **Code** màu xanh phía trên danh sách tệp → **Download ZIP**. Mở thư mục **Downloads**. Nhấp phải ZIP → **Extract All… / Giải nén tất cả** → **Extract**.
4. Mở từng cấp thư mục đến khi nhìn thấy `index.php` nằm cạnh `README.md`. Thư mục này thường có tên `CNPM-CuoiKy-Nhom4-CBTD-main` nếu tải nhánh `main`. Giữ nguyên tệp `Test case\Test case.zip` bên trong dự án để nhập bộ test sau.

### C. Đặt dự án vào XAMPP

Sau khi cài XAMPP, mở thư mục `D:\Xampp\htdocs` trong File Explorer. `htdocs` là nơi Apache tìm các website cục bộ.

- **Nếu đã có thư mục `chamdiem`**, không chép đè hoặc xóa. Chuyển đến [hướng dẫn cho máy đã có dữ liệu](#da-cai).
- **Nếu chưa có**, sao chép thư mục chứa trực tiếp `index.php` vào `htdocs` rồi đổi tên bản sao thành `chamdiem`. Đổi tên thư mục, giữ nguyên tên `index.php`.

| Kiểm tra bằng File Explorer | Kết luận |
|---|---|
| `D:\Xampp\htdocs\chamdiem\index.php` | Đúng vị trí |
| `D:\Xampp\htdocs\chamdiem\CNPM-CuoiKy-Nhom4-CBTD-main\index.php` | Bị lồng thêm một cấp |
| `D:\Xampp\htdocs\chamdiem\chamdiem\index.php` | Bị lồng thêm một thư mục `chamdiem` |
| `D:\Xampp\htdocs\chamdiem\config\database.example.php` | Đúng phiên bản có cấu hình mẫu |

### D. Bật máy chủ và nhập dữ liệu

1. Mở **XAMPP Control Panel** từ Start hoặc chạy `D:\Xampp\xampp-control.exe`. Bấm **Start** ở hai dòng **Apache** và **MySQL** nếu chúng chưa chạy. Khi dịch vụ chạy, nút chuyển thành **Stop** và thường hiện màu xanh.
2. Mở Chrome hoặc Edge. Nhập [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/) vào thanh địa chỉ. `localhost` là máy tính bạn đang sử dụng. Nếu Apache chạy cổng 8080, dùng `http://localhost:8080/phpmyadmin/`.
3. Kiểm tra danh sách CSDL bên trái. Nếu đã có `chamdiem`, **không nhập lại**. Nếu chưa có, bấm biểu tượng trang chủ của phpMyAdmin rồi chọn **Import / Nhập**.
4. Bấm **Choose File / Chọn tệp**. Chọn `D:\Xampp\htdocs\chamdiem\SQL\CBTD_CO_SO_DU_LIEU_TONG_HOP.sql`. Cuộn xuống cuối và bấm **Import / Nhập**. Chỉ chọn tệp này một lần. Tệp tự tạo CSDL và các bảng cần thiết.
5. Bấm `chamdiem` trong cột trái → **Structure / Cấu trúc**. Kiểm tra **10 bảng**, trong đó có `users`, `classes`, `assignments`. Mở `users` → **Browse / Duyệt** để kiểm tra ba tên đăng nhập `admin`, `giaovien`, `hs001`. Giữ nguyên các giá trị mật khẩu đã băm.

Nếu quá trình nhập bị ngắt hoặc báo trùng bảng, dừng lại và kiểm tra CSDL trước khi tiếp tục. Không chạy lại toàn bộ tệp.

<a id="tai-khoan-csdl"></a>

### E. Tạo kết nối giữa PHP và MySQL

Có hai loại tài khoản cần phân biệt ngay từ đầu.

| Tài khoản | Dùng ở đâu? | Ai đặt mật khẩu? |
|---|---|---|
| `chamdiem_user` hoặc người dùng MySQL có sẵn | Trong `config/database.local.php` để PHP đọc và ghi dữ liệu | Người cài MySQL tự đặt |
| `admin`, `giaovien`, `hs001` | Trang đăng nhập Chấm điểm Tin học | SQL tạo mật khẩu tạm `123456`, sau đó người dùng đổi |

**Nếu chưa có tài khoản MySQL cho ứng dụng**, mở thẻ **SQL** ở phpMyAdmin bằng tài khoản có quyền quản trị. Sao chép lệnh bên dưới vào ô nhập. Thay `THAY_BANG_MAT_KHAU_RIENG_TREN_MAY` bằng mật khẩu riêng trước khi bấm **Go / Thực hiện**. Ví dụ áp dụng cho dịch vụ trên `localhost`. Nếu tài khoản đã tồn tại, bỏ qua lệnh tạo mới và sử dụng thông tin tương ứng trên máy.

```sql
CREATE USER 'chamdiem_user'@'localhost'
  IDENTIFIED BY 'THAY_BANG_MAT_KHAU_RIENG_TREN_MAY';
GRANT SELECT, INSERT, UPDATE, DELETE
  ON chamdiem.* TO 'chamdiem_user'@'localhost';
```

**Tạo tệp cấu hình riêng trên máy.**

1. Trong File Explorer chọn **View → Show → File name extensions** để thấy phần mở rộng tệp. Mở `D:\Xampp\htdocs\chamdiem\config`.
2. Nếu chưa có `database.local.php`, chọn `database.example.php`, bấm **Ctrl+C**, **Ctrl+V** ngay trong cùng thư mục. Đổi tên **bản sao** thành `database.local.php`. Giữ nguyên `database.php` và `database.example.php`.
3. Nhấp phải `database.local.php` → **Open with → Visual Studio Code** hoặc **Notepad**. Điền thông tin ở giữa các dấu nháy đơn. Dòng `password` phải trùng mật khẩu MySQL vừa đặt ở bước trước. Bấm **Ctrl+S** để lưu.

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

Nếu dòng MySQL trong XAMPP ghi cổng khác 3306, thay số ở dòng `port`. Kiểm tra tên tệp không có đuôi `.txt` và không có hai đuôi `.php.php`. Không chia sẻ tệp này.

4. Mở thư mục `bao-cao-ab` và nhấp đúp `0-KIEM-TRA.bat`. **Kết nối OK** cùng tên `chamdiem` và 10 bảng là dấu hiệu kết nối thành công. Dòng **Đề Python có thể chọn: 0** là kết quả bình thường trên máy mới. Nếu gặp lỗi, xem [bảng mã lỗi MySQL](#loi-mysql).

### F. Mở website

Vào [http://localhost/chamdiem/login.php](http://localhost/chamdiem/login.php). Nếu dùng Apache cổng 8080, vào `http://localhost:8080/chamdiem/login.php`. Truy cập qua trình duyệt bằng địa chỉ HTTP để Apache xử lý PHP. Mở tệp `index.php` bằng cách nhấp đúp hoặc dùng Live Server dành cho trang tĩnh sẽ không chạy đúng ứng dụng.

| Muốn thử | Tên đăng nhập | Mật khẩu ban đầu | Dấu hiệu sau khi đổi mật khẩu |
|---|---|---|---|
| Quản lý giáo viên | `admin` | `123456` | Có mục Quản lý giáo viên |
| Giao bài | `giaovien` | `123456` | Có hai lớp 10A1 và 10A2 |
| Nộp bài | `hs001` | `123456` | Có mục Bài tập của tôi, thuộc 10A1 |

Khi được yêu cầu đổi mật khẩu, ô mật khẩu hiện tại dùng `123456` cho lần đầu trên CSDL mới. Tự chọn mật khẩu mới, nhập lại giống hệt rồi lưu. Mật khẩu mới phải khác mật khẩu cũ, dài ít nhất 6 ký tự và không quá 72 byte. Ghi nhớ mật khẩu đã đổi của từng tài khoản. Nếu chỉ cần kiểm tra đăng nhập, bạn có thể dừng ở đây.

### G. Chấm thử một bài Python

**Chuẩn bị.** Mở Command Prompt và chạy `python --version`. Cần hiện Python 3. Nếu cài Python sau khi Apache đã chạy, khởi động lại Apache. Khi nhập ZIP cần có phần mở rộng PHP `zip`. Nếu thiếu, trong XAMPP chọn **Apache → Config → PHP (php.ini)**, tìm `extension=zip`, bỏ dấu chấm phẩy ở đầu dòng nếu có, lưu rồi dừng và bật lại Apache.

**Ở cửa sổ giáo viên**

1. Đăng nhập `giaovien`, vào **Quản lý bài tập**. Tạo đề **Tính tổng hai số a và b**, chọn **Python**, **chấm tự động**, lớp **10A1**. Chọn hạn trong tương lai và 3 lượt nộp. Đề yêu cầu nhập hai số trên cùng một dòng, cách nhau bằng dấu cách. Lưu đề.
2. Mở **Test case → Nhập nhiều test case từ ZIP**. Chọn `D:\Xampp\htdocs\chamdiem\Test case\Test case.zip`, để 1 điểm/test, bấm **Nhập ZIP hàng loạt** rồi xác nhận. Kiểm tra đủ 10 test. Tránh nhập lần hai vì mỗi lần nhập sẽ thêm test.

**Ở cửa sổ học sinh**

3. Mở cửa sổ riêng tư bằng **Ctrl+Shift+N** trên Chrome hoặc Edge. Vào lại địa chỉ website, đăng nhập `hs001`, đổi mật khẩu nếu cần, chọn **Bài tập của tôi** và mở đề vừa tạo.
4. Dán mã dưới đây vào ô nhập mã nguồn.

```python
a, b = map(float, input().split())
print(a + b)
```

5. Chọn **Chạy thử**, nhập `2 3` vào ô dữ liệu tự nhập. Đầu ra dự kiến là `5.0`. Chạy thử không tiêu hao lượt nộp. Chọn **Nộp bài** để chấm toàn bộ 10 test.
6. Kiểm tra **10/10** với đúng bộ test trên. Quay về cửa sổ giáo viên, mở **Xem bài nộp** và **Thống kê báo cáo**, chọn **10A1**. Với lớp chỉ có một học sinh và một bài đã nộp, dòng của đề này cần hiển thị **1/1 và 100%**.

Muốn thử thay đổi kết quả, xem [kịch bản hai lần nộp](../README.md#bai-mau). Muốn xem số liệu trước và sau khi 4 học sinh nộp thêm, xem [kịch bản báo cáo 20 học sinh](../README.md#bao-cao).

### H. Lần sau mở lại thế nào?

1. Bật **Apache** và **MySQL** nếu hai dịch vụ đã tắt.
2. Mở [trang đăng nhập](http://localhost/chamdiem/login.php) và dùng mật khẩu đã đổi. Có thể nhấn **Ctrl+D** để lưu địa chỉ.
3. Không cần tải lại mã, nhập lại SQL, tạo lại tài khoản MySQL hay tạo lại đề. Sau khi sử dụng, đăng xuất. Chỉ dừng dịch vụ nếu không có ứng dụng khác đang dùng.

### I. Kiểm tra nhanh bằng Terminal nếu cần

Nhìn dòng nhắc lệnh trong VS Code. Nếu có chữ **MINGW64**, dùng khối **Git Bash**. Nếu bắt đầu bằng **PS**, dùng khối **PowerShell**. Chỉ chọn một khối. Hai khối cùng kiểm tra vị trí mã, PHP, kết nối CSDL và 52 ca Unit Test.

**Git Bash · MINGW64**

```bash
cd /d/Xampp/htdocs/chamdiem
ls index.php config/database.example.php
/d/Xampp/php/php.exe -v
/d/Xampp/php/php.exe bao-cao-ab/demo.php check
/d/Xampp/php/php.exe tests/run.php
```

**PowerShell**

```powershell
Set-Location 'D:\Xampp\htdocs\chamdiem'
Test-Path .\index.php
& 'D:\Xampp\php\php.exe' -v
& 'D:\Xampp\php\php.exe' bao-cao-ab/demo.php check
& 'D:\Xampp\php\php.exe' tests/run.php
```

Nếu cài trên ổ C, thay `/d/Xampp` bằng `/c/xampp` trong Git Bash, hoặc `D:\Xampp` bằng `C:\xampp` trong PowerShell. Kết quả `TOTAL=52 PASS=52 FAIL=0` xác nhận hàm so sánh đầu ra vượt qua 52 ca. Để xác nhận cả kết nối CSDL và bộ chấm, cần kiểm tra riêng bước E và G.

---

## Phụ lục kỹ thuật

Các ví dụ PowerShell bên dưới dùng ổ C. Nếu đã làm xong phần A–I, bạn chỉ cần tra cứu khi gặp lỗi.

### 1. Xác định đúng thư mục và phiên bản PHP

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

<a id="da-cai"></a>

### 2. Máy đã có website hoặc cơ sở dữ liệu

- Nếu chỉ muốn đưa dự án lên GitHub, hãy làm trong bản clone riêng và giữ nguyên website đang chạy. Không cần nhập SQL để commit mã nguồn.
- Nếu muốn chạy phiên bản mới, xuất bản sao lưu và lưu kèm thư mục chứa các tệp test. Trước khi đổi phiên bản, xác minh bản sao có thể khôi phục.
- Nếu bản cũ có các hằng `DB_HOST`, `DB_NAME`, `DB_USER` và `DB_PASS` trong `config/database.php`, chuyển đúng bốn giá trị này vào các khóa `host`, `name`, `user`, `password` ở `database.local.php` trên máy. Bổ sung `port` theo dịch vụ MySQL đang hoạt động. Mật khẩu đã từng chia sẻ cần được thay trước khi tiếp tục sử dụng.
- Nếu hai máy dùng chung mã nguồn, mỗi máy giữ tệp cục bộ riêng. Không dùng `mysql.php` của gói trình diễn độc lập cho dự án này.
- [Tệp kiểm tra chỉ đọc](../SQL/CBTD_04_verify_readonly.sql) giúp xem cấu trúc hiện có. Các lệnh nâng cấp cần được xem lại rồi thử trên bản sao. Không nhập tệp cài mới đè lên CSDL hiện tại.
- Nếu đã có bài tập trong CSDL cũ, cần các tệp `uploads/testcases` tương ứng của chính bản đó. Gói GitHub chỉ chứa bộ test mẫu, không chứa kho dữ liệu phát sinh của máy cũ.

<a id="bo-cham"></a>

### 3. Kiểm tra Python, C++ và thư mục ghi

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

### 4. Phân biệt lỗi kết nối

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

### 5. Kiểm tra trước khi trình diễn

- [ ] Mở website, đăng nhập và đổi mật khẩu thành công.
- [ ] Tạo đề cho 10A1, nhập 10 test và thử với `hs001`.
- [ ] Xác nhận chạy thử không tạo bài nộp. Nộp hai lần và kiểm tra lịch sử.
- [ ] Chấm thử bài HTML hoặc CSS, lưu điểm và nhận xét.
- [ ] Xem báo cáo đúng lớp, kiểm tra Excel và CSV.
- [ ] Mở bản trình diễn Unit Test và thử thay A05.
- [ ] Nếu đã tạo lớp mẫu, dọn đúng đợt sau buổi thử.
