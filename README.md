# Chấm điểm Tin học · CBTĐ

**Hệ thống nộp và chấm bài tập lập trình tự động**<br>
Học phần Công nghệ phần mềm · Nhóm 4 · Lớp 23SPT · Thứ Hai, tiết 1–4<br>
Khoa Toán – Tin · Trường Đại học Sư phạm, Đại học Đà Nẵng

Giáo viên giao bài cho từng lớp, đặt hạn và giới hạn số lần nộp. Học sinh viết hoặc tải mã nguồn lên, chạy thử và xem kết quả từng lần làm bài. Hệ thống chấm **Python, C++** bằng bộ test. Với **HTML, CSS**, học sinh xem trước giao diện, giáo viên cho điểm và nhận xét. Giáo viên có thể đối chiếu kết quả của cả lớp trên báo cáo hoặc xuất bảng điểm Excel và CSV.

[Dành cho người mới](#lan-dau) · [Chạy nhanh](#chay-nhanh) · [Cài website](#cai-dat) · [Thử bài a + b](#bai-mau) · [Unit Test](#unit-test) · [Báo cáo 20 học sinh](#bao-cao) · [Xử lý lỗi](#loi) · [Thành viên](#nhom)

> [!IMPORTANT]
> Đây là bản thực hành trên máy cá nhân. Chỉ chạy chương trình mẫu hoặc mã nguồn đã kiểm tra. Không mở máy chấm ra Internet. Nếu máy đã có dữ liệu `chamdiem`, giữ nguyên dữ liệu và đọc [hướng dẫn cho máy đã cài](docs/CAI_DAT.md#da-cai) trước khi nhập SQL.

<a id="lan-dau"></a>

## Lần đầu tải từ GitHub? Bắt đầu ở đây

**[Mở hướng dẫn từng bước trên Windows](docs/CAI_DAT.md#nguoi-moi)** · [Tải mã nguồn nhánh main](https://github.com/minhquyen29mq-collab/CNPM-CuoiKy-Nhom4-CBTD/archive/refs/heads/main.zip)

Bạn có thể chạy website bằng XAMPP và trình duyệt mà không cần biết Git. Muốn chấm thử bài Python, cài thêm Python 3. Nếu chỉ muốn xem Unit Test, sau khi giải nén và cài PHP 8.2+ hãy chuyển thẳng đến [mục 5](#unit-test).

| Bước | Thao tác | Dấu hiệu làm đúng |
|---|---|---|
| 1. Tải | Mở [GitHub của nhóm](https://github.com/minhquyen29mq-collab/CNPM-CuoiKy-Nhom4-CBTD), chọn nhánh có `index.php` rồi bấm **Code → Download ZIP**. Giải nén. | Cùng cấp với `index.php` có `config`, `SQL` và `teacher`. |
| 2. Đặt thư mục | Đổi tên thư mục chứa trực tiếp `index.php` thành `chamdiem`, đặt vào `htdocs` của XAMPP. | Nếu XAMPP nằm trên ổ D, đường dẫn là `D:\Xampp\htdocs\chamdiem\index.php`. |
| 3. Bật máy chủ | Mở XAMPP Control Panel, chọn **Start** cho Apache và MySQL. | Mở được [phpMyAdmin](http://localhost/phpmyadmin/). |
| 4. Cài dữ liệu | **Chỉ trên máy chưa có CSDL `chamdiem`**, nhập một lần `SQL/CBTD_CO_SO_DU_LIEU_TONG_HOP.sql` từ trang chủ phpMyAdmin. | Có 10 bảng, 2 lớp và 3 tài khoản. |
| 5. Kết nối | [Tạo người dùng MySQL nếu cần](docs/CAI_DAT.md#tai-khoan-csdl). Sao chép `config/database.example.php` thành `config/database.local.php`, điền thông tin MySQL trên máy. | Mở `bao-cao-ab\0-KIEM-TRA.bat` thấy **Kết nối OK**. |
| 6. Đăng nhập | Mở [trang đăng nhập](http://localhost/chamdiem/login.php), dùng `giaovien` và mật khẩu tạm `123456` rồi đổi mật khẩu. | Thấy lớp 10A1 và 10A2. Hãy [tạo đề đầu tiên](#bai-mau) vì bản cài mới chưa có bài tập. |

Nếu ZIP chỉ chứa README, kiểm tra nhánh đang chọn. Khi nhóm chưa gộp mã vào `main`, chọn `dat/ban-cuoi-ky` nếu nhánh đó đã được đẩy lên GitHub. Sau khi gộp, ưu tiên nhánh `main`.

**Từ lần thứ hai**, bật lại Apache và MySQL rồi mở trang đăng nhập bằng mật khẩu đã đổi. Không nhập lại SQL.

## Bốn thành phần của bài cuối kỳ

| Thành phần | Nội dung có thể kiểm tra | Tệp chính |
|---|---|---|
| 1. Requirement & Design | 30 yêu cầu chức năng, 23 quy tắc nghiệp vụ, 9 yêu cầu phi chức năng, sơ đồ ca sử dụng, kiến trúc, ERD và truy vết yêu cầu | [Yêu cầu và thiết kế](docs/REQUIREMENT_DESIGN.md) · [ERD](docs/anh/erd.png) |
| 2. Source Code | Ứng dụng PHP, kết nối dữ liệu, bộ chấm, trang giáo viên và học sinh | [Điểm vào](index.php) · [Phân quyền](includes/auth.php) · [Bộ chấm](judge/judge.php) · [SQL cài mới](SQL/CBTD_CO_SO_DU_LIEU_TONG_HOP.sql) |
| 3. Unit Test | Một chức năng được chọn để bảo vệ, so sánh đầu ra của chương trình với đáp án bằng `outputs_match()` | [Hàm thật](judge/utils.php) · [Lớp kiểm thử](tests/OutputsMatchTest.php) · [Hồ sơ kiểm thử](docs/KIEM_THU.md) |
| 4. Release Notes | Thành viên, tỷ lệ đóng góp, phạm vi phát hành, hướng dẫn chạy và giới hạn | [Thông tin phát hành](RELEASE_NOTES.md) |

<a id="chay-nhanh"></a>

## 1. Chọn cách chạy

Mở thư mục có `index.php` trong VS Code. Chọn **Terminal → New Terminal**. Các ví dụ Windows bên dưới dùng **PowerShell** và XAMPP tại `C:\xampp`.

| Muốn kiểm tra | Cách nhanh nhất | Cần chuẩn bị |
|---|---|---|
| Hàm so sánh đầu ra | Nhấp đúp [CHAY-TEST.bat](CHAY-TEST.bat) | PHP CLI 8.2 trở lên |
| Đổi dữ liệu và thấy PASS chuyển thành FAIL | Mở [MO-DEMO.bat](MO-DEMO.bat), chọn A05 | PHP CLI, trình duyệt, cổng 8765 trống |
| Chạy đúng lớp PHPUnit của bài bảo vệ | `composer install` rồi `php vendor/bin/phpunit tests/OutputsMatchTest.php --testdox` | PHP CLI 8.2+, Composer và các phần mở rộng của PHPUnit |
| Đăng nhập, giao bài, chấm và xuất điểm | [Cài website](#cai-dat) rồi mở [trang đăng nhập](http://localhost/chamdiem/login.php) | Apache, PHP, MySQL hoặc MariaDB, Python 3. C++ cần thêm `g++` |
| Xem thống kê thay đổi mà không nhập từng học sinh | [Thử lớp DEMO-TONG-AB](#bao-cao) | Website đã kết nối CSDL thực hành và chạy được Python |

Hai lệnh đầu tiên hoạt động độc lập với website. Bạn có thể trình diễn Unit Test ngay khi chưa cài MySQL.

```powershell
& 'C:\xampp\php\php.exe' tests/run.php
```

Khi chưa thay dữ liệu, dòng cuối phải là `TOTAL=52 PASS=52 FAIL=0`. Nếu đã thêm PHP vào `PATH`, có thể dùng `php tests/run.php`. Trên macOS hoặc Linux, dùng các lệnh PHP tương đương trong [hồ sơ kiểm thử](docs/KIEM_THU.md).

## 2. Người dùng và phạm vi làm việc

| Người dùng | Việc có thể thực hiện | Phạm vi cần lưu ý |
|---|---|---|
| Quản trị viên gốc | Quản lý tài khoản giáo viên, phân công lớp, cấp hoặc gỡ quyền quản trị, quản lý lớp và kết quả | Tài khoản giáo viên đang hoạt động, có quyền quản trị và tên đăng nhập `admin` |
| Quản trị viên được ủy quyền | Xem dữ liệu toàn hệ thống và danh sách giáo viên | Không thay đổi tài khoản hay phân công giáo viên. Quyền sửa lớp, đề, test và điểm còn phụ thuộc lớp được giao |
| Giáo viên | Quản lý lớp, nhập học sinh, tạo đề, giao bài, xem bài nộp, chấm lại, nhận xét và xuất bảng điểm | Theo lớp phụ trách và bài do mình tạo. Khi xem bài nộp, hệ thống kiểm tra cả hai điều kiện |
| Học sinh | Xem đề được giao, chạy thử, nộp bài, xem điểm, nhận xét và mã nguồn các lần nộp | Chỉ thao tác trên bài và dữ liệu của mình. Hết hạn, khóa bài hoặc hết lượt sẽ chặn việc nộp tiếp |

CSDL lưu hai giá trị `role` là `teacher` và `student`. Giáo viên có cờ `is_admin` được cấp thêm quyền. Quyền xem và quyền sửa được kiểm tra riêng tại [includes/auth.php](includes/auth.php) và các trang xử lý.

<details>
<summary>Xem sơ đồ điều hướng theo vai trò</summary>

![Các trang người dùng có thể mở sau khi đăng nhập](docs/anh/dieu-huong.png)

</details>

<a id="cai-dat"></a>

## 3. Cài website trên Windows với XAMPP

### 3.1. Chuẩn bị môi trường

| Thành phần | Cách kiểm tra | Mục đích |
|---|---|---|
| PHP 8.2 trở lên | `& 'C:\xampp\php\php.exe' -v` | Dùng chung cho website, công cụ báo cáo và PHPUnit 11.5 |
| Apache và MySQL/MariaDB | XAMPP Control Panel hoặc dịch vụ đã cài trên máy | Phục vụ trang PHP và lưu dữ liệu trong các bảng InnoDB |
| `pdo_mysql`, `mbstring`, `ctype`, `fileinfo`, `zip` | `& 'C:\xampp\php\php.exe' -m` | Kết nối, xử lý văn bản, tải tệp, nhập ZIP và xuất XLSX |
| Python 3 | `python --version` | Chấm Python, kiểm tra mã và chạy bộ giới hạn tài nguyên cho cả Python/C++ |
| Trình biên dịch C++ | `g++ --version` | Biên dịch bài C++ theo cờ mặc định `-O2 -std=c++17` |
| Composer | `composer --version` | Cài các thư viện để chạy PHPUnit. Website và bộ kiểm thử nhanh hoạt động độc lập với Composer |

PHP cần được phép gọi `proc_open` khi chấm chương trình. Một số thành phần soạn đề, hiển thị công thức và biểu đồ tải tài nguyên từ CDN. Nên thử với mạng của phòng trình bày. Nếu lệnh chạy được trong terminal nhưng chấm trên web bị lỗi, xem [cách cấu hình đường dẫn thực thi](docs/CAI_DAT.md#bo-cham).

### 3.2. Đặt đúng thư mục

Nếu máy **chưa có** thư mục `C:\xampp\htdocs\chamdiem`, có thể tải dự án bằng Git.

```powershell
Set-Location C:\xampp\htdocs
git clone https://github.com/minhquyen29mq-collab/CNPM-CuoiKy-Nhom4-CBTD.git chamdiem
Set-Location .\chamdiem
Test-Path .\index.php
```

Nếu dùng **Code → Download ZIP**, giải nén rồi đặt thư mục chứa trực tiếp `index.php` thành `C:\xampp\htdocs\chamdiem`. Lệnh `Test-Path` ở trên phải trả về `True`. Một số đường dẫn PHP dùng cố định `/chamdiem/`. Tránh lồng thêm một thư mục `chamdiem` bên trong.

### 3.3. Khởi tạo cơ sở dữ liệu một lần

1. Bật **Apache** và **MySQL**. Mở [phpMyAdmin](http://localhost/phpmyadmin/).
2. Kiểm tra danh sách bên trái. Nếu đã thấy `chamdiem`, **dừng bước nhập**. Xem [kiểm tra CSDL hiện có](docs/CAI_DAT.md#da-cai).
3. Trên máy trống, từ trang chủ phpMyAdmin chọn **Import / Nhập**, chọn [SQL/CBTD_CO_SO_DU_LIEU_TONG_HOP.sql](SQL/CBTD_CO_SO_DU_LIEU_TONG_HOP.sql) và chạy một lần. Tệp tự tạo CSDL. Không cần tạo trước, chạy thêm seed hay nhập các tệp SQL còn lại.
4. Kiểm tra kết quả bằng [CBTD_04_verify_readonly.sql](SQL/CBTD_04_verify_readonly.sql). Bản cài mới có **10 bảng**, **2 lớp**, **3 tài khoản**, **2 phân công giáo viên**, **0 bài nộp** và có trạng thái `OLE`.

SQL khởi tạo chưa có đề bài. Sau lần đăng nhập đầu, giáo viên tạo đề theo [mục 4](#bai-mau) hoặc dùng [công cụ báo cáo](#bao-cao).

### 3.4. Cấu hình kết nối riêng cho máy

Trong thư mục dự án, chạy lệnh sau một lần để tạo tệp cục bộ nếu chưa có.

```powershell
if (-not (Test-Path .\config\database.local.php)) {
    Copy-Item .\config\database.example.php .\config\database.local.php
}
```

Mở `config/database.local.php` và điền đúng thông tin MySQL trên máy. Tệp mẫu dùng `localhost`, cổng `3306`, tên CSDL `chamdiem` và người dùng `chamdiem_user`. Nếu chưa có người dùng MySQL này, làm theo [bước cấp quyền trên CSDL thực hành](docs/CAI_DAT.md#tai-khoan-csdl).

- `config/database.php` đọc cấu hình rồi tạo kết nối PDO. Tệp có thể chia sẻ trong phiên bản này.
- `config/database.local.php` chứa mật khẩu của máy. Git bỏ qua tệp này. Kiểm tra bằng `git check-ignore config/database.local.php`.
- Nếu giữ bản cũ đang khai báo trực tiếp `DB_HOST`, `DB_USER` và `DB_PASS`, xem [cách chuyển cấu hình](docs/CAI_DAT.md#da-cai). Không đưa tệp cũ chứa mật khẩu lên kho công khai.

Mở `bao-cao-ab\0-KIEM-TRA.bat` hoặc dùng lệnh sau để kiểm tra kết nối và các bảng trước khi tạo dữ liệu.

```powershell
& 'C:\xampp\php\php.exe' bao-cao-ab/demo.php check
```

### 3.5. Đăng nhập lần đầu

Mở **[http://localhost/chamdiem/login.php](http://localhost/chamdiem/login.php)**. Ba tài khoản dưới đây chỉ có trên CSDL mới khởi tạo bằng tệp tổng hợp. Mật khẩu tạm của **website** là `123456`. Hệ thống yêu cầu đổi mật khẩu khi đăng nhập lần đầu. Mỗi tài khoản có mật khẩu riêng sau khi đổi.

| Tài khoản | Vai trò | Việc nên thử đầu tiên |
|---|---|---|
| `admin` | Quản trị viên gốc | Vào **Quản lý giáo viên**, kiểm tra phân công lớp |
| `giaovien` | Giáo viên phụ trách 10A1 và 10A2, năm học 2026–2027 | Tạo đề Python và chọn lớp 10A1 |
| `hs001` | Học sinh 10A1 | Vào **Bài tập của tôi** và mở đề vừa giao |

Dùng một cửa sổ thường và một cửa sổ riêng tư để giữ phiên giáo viên và học sinh tách biệt. Mật khẩu website và mật khẩu tài khoản MySQL được quản lý riêng.

<a id="bai-mau"></a>

## 4. Thử từ lúc giao bài đến khi xuất điểm

### Bước 1 · Giáo viên giao đề

Vào **Quản lý bài tập**, tạo đề với các giá trị gợi ý sau.

| Trường | Giá trị dùng để thử |
|---|---|
| Tiêu đề | Tính tổng hai số a và b |
| Đề bài | Đọc hai số thực trên cùng một dòng, cách nhau bằng khoảng trắng. Chỉ in ra tổng của hai số. |
| Ngôn ngữ và chế độ | Python, chấm tự động |
| Lớp | 10A1 |
| Hạn nộp | Chọn ngày giờ trong tương lai, theo giờ Việt Nam |
| Giới hạn | 5 giây, 256 MB, 3 lần nộp |

Sau khi lưu, mở **Test case → Nhập nhiều test case từ ZIP**. Chọn [Test case/Test case.zip](Test%20case/Test%20case.zip), giữ **1 điểm/test** và bấm **Nhập ZIP hàng loạt**. Kiểm tra danh sách có 10 test và tổng điểm là 10. Nếu muốn học sinh chạy thử trên một test mẫu, chỉ đánh dấu **HS được xem** cho test được phép công khai.

> Mỗi lần nhập sẽ **thêm** test vào đề. Không nhập hai lần cùng một bộ. Nếu thay test hoặc trọng số sau khi có bài nộp, giáo viên cần dùng **Chấm lại** để cập nhật kết quả.

### Bước 2 · Học sinh chạy thử và nộp

Đăng nhập `hs001`, mở **Bài tập của tôi → Tính tổng hai số a và b**. Dán đoạn mã sau.

```python
a, b = map(float, input().split())
print(a + b)
```

Trong **Chạy thử**, nhập `2 3`. Chương trình in `5.0`. Kiểm tra số lượt còn lại, sau đó chọn **Nộp bài** để lưu và chấm toàn bộ test. Tránh thêm lời nhắc như `Nhập a:` vì nội dung này cũng đi vào đầu ra.

| Đầu vào | Đáp án | Điều cần kiểm tra |
|---|---|---|
| `2 3` | `5.0` | Hai số dương |
| `-5 -7` | `-12.0` | Tổng âm |
| `15 -15` | `0.0` | Hai số đối nhau |
| `1.5 2.25` | `3.75` | Số thập phân |
| `0.000001 0.000002` | `0.000003` | Kết quả nhỏ hơn ngưỡng sai số tuyệt đối của bộ so sánh |

### Bước 3 · Đối chiếu hai lần nộp

Để trình diễn sự thay đổi trên một đề mới, lần đầu thay dòng cuối bằng `print(a - b)`. Lần thứ hai sửa lại thành `print(a + b)`. Kết quả dưới đây đã được kiểm tra với đúng 10 cặp dữ liệu, mỗi cặp 1 điểm.

| Lần nộp | Biểu thức | Số test AC | Điểm |
|---|---|---:|---:|
| 1 | `a - b` | 2/10 | 2/10 |
| 2 | `a + b` | 10/10 | 10/10 |

**Vì sao phép trừ vẫn đúng hai test?** Với `0 0`, cả hai biểu thức đều cho 0. Với cặp số rất nhỏ ở test 10, phép trừ cho `-0.000001`, lệch đáp án `0.000003` đúng `0.000004`. Mức lệch đó nằm trong ngưỡng `0.00001` mà hàm so sánh chấp nhận. Khi thiết kế đề cần phân biệt các kết quả nhỏ hơn ngưỡng này, giáo viên cần cân nhắc bộ dữ liệu và tiêu chí chấm.

Sau hai lần nộp, `submissions` vẫn có một bản ghi hiện tại của học sinh cho đề này. `submission_history` có hai lần nộp. Vào **Kết quả** để xem lịch sử. Báo cáo dùng bài nộp hiện tại, kể cả khi điểm lần mới thấp hơn lần trước.

### Bước 4 · Giáo viên xem kết quả

Vào **Xem bài nộp**, mở bài của `hs001`, kiểm tra từng test và lịch sử. Tiếp theo chọn **Thống kê báo cáo → 10A1 → Xuất bảng điểm**. Chọn **Microsoft Excel (.xlsx)** hoặc **CSV**. Hãy đối chiếu đúng cột đề và đúng lớp.

### Thử thêm một bài HTML hoặc CSS

Chọn **HTML** hoặc **CSS** và **chấm tay**. Bài CSS có thể dùng một trang HTML mẫu do giáo viên cung cấp. Học sinh xem trước rồi nộp. Giáo viên mở bài, nhập điểm từ 0 đến 10 và nhận xét. Ví dụ, sau khi lưu `8.5` và nhận xét “Bố cục rõ ràng”, học sinh mở **Kết quả** để kiểm tra cả hai thông tin.

<details>
<summary>Nhập học sinh bằng CSV và chuẩn bị ZIP test cho một đề khác</summary>

**Nhập học sinh.** Tại **Quản lý lớp**, mở trang nhập danh sách. [Tệp CSV đi kèm](teacher/mau_import.csv) có 80 dòng học sinh từ 10A1 đến 10A4. Dùng UTF-8, giữ thứ tự cột như ví dụ.

```csv
username,hoten,tenlop,nam_hoc
hs101,Nguyễn Minh An,10A1,2026-2027
hs102,Trần Thu Hà,10A1,2026-2027
```

- Tài khoản trùng tên đăng nhập được bỏ qua. CSDL mẫu đã có `hs001` nên số học sinh thêm mới có thể ít hơn số dòng.
- Cột năm học có thể để trống. Chọn **Tự tạo lớp nếu chưa có** khi cần và tài khoản có quyền. Kiểm tra kết quả từng dòng sau khi nhập.
- Giới hạn theo giao diện là 2 MB và 2.000 học sinh mỗi lần. Tên đăng nhập dài 3–50 ký tự, dùng chữ không dấu, số, dấu chấm, gạch dưới hoặc gạch nối.

**Bộ test.** Mỗi cặp có cùng tên gốc, ví dụ `test01.inp` đi với `test01.out`. Tên gốc dài 1–70 ký tự ASCII gồm chữ, số, `_` hoặc `-`. Chọn các tệp rồi nén ngay tại gốc ZIP. Giữ thư mục con và tệp phụ bên ngoài ZIP.

- Tối đa 100 cặp mỗi ZIP, 1 MB mỗi tệp, 16 MB tệp ZIP và 32 MB sau giải nén. PHP có thể áp giới hạn tải lên thấp hơn.
- Điểm mỗi test từ 0 đến 100. Phải có tổng điểm dương để báo cáo quy đổi được về thang 10.
- Muốn tự dựng lại ZIP từ [đầu vào](Test%20case/input) và [đáp án](Test%20case/output), chạy trong PowerShell tại gốc dự án. Lệnh tạo một ZIP mới trong thư mục tạm.

```powershell
Compress-Archive -Path '.\Test case\input\*.inp','.\Test case\output\*.out' -DestinationPath "$env:TEMP\Tong-AB-10-test.zip"
```

</details>

<a id="unit-test"></a>

## 5. Unit Test cho một chức năng duy nhất

Chức năng nhóm chọn là **đối chiếu đầu ra chương trình của học sinh với đáp án của một test**. Hàm [`outputs_match($actual, $expected)`](judge/utils.php) trả về `true` hoặc `false`. [Bộ chấm](judge/judge.php) gọi hàm này sau khi chương trình thực thi thành công để xét AC hoặc WA. [Trang chạy thử](student/run_sample.php) cũng dùng hàm đó khi đối chiếu test mẫu có đáp án.

[OutputsMatchTest.php](tests/OutputsMatchTest.php) nạp trực tiếp `judge/utils.php`. Mỗi ca có hai chuỗi đầu vào và một dự đoán kiểu boolean đã xác định trước. Phép so sánh trong PHPUnit chỉ kiểm tra xem **kết quả quan sát được từ hàm thật** có bằng dự đoán cả về giá trị lẫn kiểu dữ liệu hay không.

```php
$observed = outputs_match($actual, $reference);
self::assertSame($expected, $observed);
```

| Tên trong dữ liệu test | Ý nghĩa | Ví dụ A05 |
|---|---|---|
| `actual` | Chuỗi học sinh in ra | `Hello` |
| `reference` | Chuỗi đáp án của đề, đi vào tham số thứ hai của hàm | `Hello` |
| `expected` | Kết quả boolean mà người viết test dự đoán | `true` |
| `observed` | Giá trị hàm trả về sau khi chạy | `true` |

### Trình diễn PASS → FAIL → PASS

1. Mở [MO-DEMO.bat](MO-DEMO.bat). Nếu trình duyệt chưa tự bật, vào [http://127.0.0.1:8765/](http://127.0.0.1:8765/). Giữ cửa sổ lệnh đang chạy.
2. Chọn **A05**. Hai ô đều là `Hello`, kỳ vọng `true`. Bộ chuẩn đạt 52/52.
3. Chỉ sửa **Đầu ra học sinh** thành `hello`. Giữ **Đáp án của đề** là `Hello` và kỳ vọng `true`. Bấm **Chạy lại 52 ca**. Hàm trả `false`, A05 thất bại và còn 51/52 ca đạt.
4. Bấm **Khôi phục**. A05 trở về dữ liệu gốc và 52/52 ca đạt. Thao tác thử trên trang không ghi đè tệp JSON. Dừng máy chủ bằng `Ctrl+C`.

### Thử ngay trong VS Code

```powershell
$php = 'C:\xampp\php\php.exe'
& $php tests/run.php --id A05
& $php tests/run.php --try "0.00001" "0" true
& $php tests/run.php --try "0.00002" "0" true
$LASTEXITCODE
& $php tests/run.php
```

Lệnh thử đầu tiên ở đúng ngưỡng nên PASS. Lệnh thử tiếp theo cố ý giữ kỳ vọng `true` để tạo FAIL, mã thoát `1`. Lệnh cuối chạy lại dữ liệu chuẩn. Nếu đổi cả dự đoán thành `false` cho trường hợp vượt ngưỡng, test sẽ PASS vì hàm đã từ chối đúng đầu ra sai. **PASS của unit test và AC của bài nộp có ý nghĩa khác nhau.**

| Phạm vi | Cách chạy khi PHP có trong PATH | Kết quả đối chiếu |
|---|---|---|
| 50 ca trong JSON và 2 ca dài sinh bằng PHP | `php tests/run.php` | 52/52 |
| Đúng một lớp PHPUnit để báo cáo | `php vendor/bin/phpunit tests/OutputsMatchTest.php --testdox` | 52 tests, 52 assertions |
| Lưới 8 × 8 xét các cặp chuỗi | `php tests/run.php --grid` | 64/64 |
| Tạo lỗi có chủ đích trên bản sao tạm | `php tests/mutations.php` | Phát hiện 10/10 thay đổi đã định nghĩa |
| Tất cả lớp PHPUnit trong kho, gồm kiểm thử phụ trợ | `php vendor/bin/phpunit` | 110 tests, 229 assertions |

Chạy `composer install` tại thư mục dự án trước khi dùng PHPUnit. Nhấp đúp [CHAY-PHPUNIT.bat](CHAY-PHPUNIT.bat) sẽ chạy cả bộ theo [phpunit.xml](phpunit.xml). Khi bảo vệ **một chức năng**, dùng lệnh chỉ định `tests/OutputsMatchTest.php`. Trình chạy nhanh và lớp PHPUnit dùng chung dữ liệu nên không cộng hai lần 52 ca.

Xem [quy tắc chuẩn hóa, ca biên, phân nhóm và phạm vi chứng minh](docs/KIEM_THU.md).

<a id="bao-cao"></a>

## 6. Thử thống kê bằng 20 học sinh mẫu

[Tiện ích báo cáo](bao-cao-ab/DOC-TRUOC.txt) tạo một lớp và một đề riêng, sinh mã Python rồi gọi `judge_submission()` của dự án. Trang báo cáo đọc các bản ghi đã chấm. Đây là kiểm thử tích hợp, tách khỏi phần Unit Test ở trên.

> [!WARNING]
> Sau khi xác nhận `TAO`, dữ liệu được ghi vào chính CSDL website đang dùng. Trong lúc thử, bộ lọc **Tất cả lớp** sẽ tính cả lớp mẫu. Chỉ thực hiện trên CSDL thực hành. Giữ `bao-cao-ab/du-lieu-mau.json` trên máy cho đến khi dọn xong.

| Thứ tự | Mở trong thư mục `bao-cao-ab` | Việc cần làm |
|---|---|---|
| 0 | [0-KIEM-TRA.bat](bao-cao-ab/0-KIEM-TRA.bat) | Kiểm tra đúng đường dẫn, tên CSDL và 10 bảng. Bước này chỉ đọc dữ liệu. |
| 1 | [1-TAO-LOP.bat](bao-cao-ab/1-TAO-LOP.bat) | Nhấn Enter để dùng đề 5 test. Chọn `giaovien` hoặc nhấn Enter nếu đúng mặc định. Gõ `TAO`. |
| 2 | Website của giáo viên | Mở **Thống kê báo cáo**, lọc `DEMO-TONG-AB`, xem dòng `[DEMO AB]` và xuất bảng điểm. |
| 3 | [2-NOP-THEM-4.bat](bao-cao-ab/2-NOP-THEM-4.bat) | Chờ chấm 4 bài còn lại rồi nhấn F5 trên trang báo cáo. |
| 4 | [3-DON-MAU.bat](bao-cao-ab/3-DON-MAU.bat) | Khi đã đối chiếu xong, gõ `XOA` để dọn đợt mẫu. Nếu dữ liệu bị sửa bằng tay, công cụ có thể dừng để tránh xóa nhầm. |

**Kết quả với đề mặc định 5 test**

| Chỉ số | [Trước khi nộp thêm](bao-cao-ab/doi-chieu/16-bai-da-nop.xlsx) | [Sau khi nộp thêm](bao-cao-ab/doi-chieu/20-bai-da-nop.xlsx) |
|---|---:|---:|
| Sĩ số | 20 | 20 |
| Đã nộp | 16 | 20 |
| Chưa nộp | 4 | 0 |
| Tỷ lệ nộp | 80% | 100% |
| Tổng điểm | 112 | 152 |
| Điểm trung bình | 112 / 16 = **7,0** | 152 / 20 = **7,6** |

Điểm 0 của học sinh mẫu 16 vẫn được tính. Bốn học sinh chưa nộp chưa có điểm nên không tham gia phép chia lần đầu. Hai tệp Excel là mẫu đối chiếu, không cần nhập vào hệ thống.

**Muốn thử chính đề đã tạo ở mục 4?** Dọn đợt mẫu trước. Chạy lại bước 1, nhập ID đề Python thay vì nhấn Enter. Công cụ sao chép đề và bộ test của bạn. Khi chọn đúng bộ **10 test** đi kèm, lần thử 16 bài cho trung bình **6,56**. Số liệu thay đổi theo dữ liệu đề.

### Công thức trên báo cáo

- **Tỷ lệ nộp theo đề** bằng số học sinh đã nộp chia cho số học sinh thuộc phạm vi của đề, nhân 100. Hệ thống xét cả học sinh đã nộp nhưng lớp hiện tại không còn được giao đề.
- **Điểm bài tự động** bằng tổng điểm đạt được chia tổng trọng số các test, nhân 10. Nếu giáo viên ghi đè điểm, báo cáo dùng điểm đã ghi đè trên thang gốc trước khi quy đổi.
- **Điểm HTML/CSS** dùng trực tiếp điểm giáo viên nhập trên thang 10.
- **Điểm trung bình** chỉ tính các bài có điểm trong phạm vi đang lọc. Bảng xuất phân biệt ô trống khi chưa nộp với trạng thái **Chưa chấm** khi đã nộp nhưng chưa có điểm.

Xem [mã tổng hợp báo cáo](teacher/reports.php) và [mã xuất bảng điểm](teacher/export_grades.php).

## 7. Kiến trúc và cách đọc mã nguồn

![Kiến trúc ứng dụng web, kết nối PDO, tệp test và bộ thực thi](docs/anh/kien-truc.png)

### Luồng xử lý một bài nộp

```mermaid
flowchart TD
    A["Học sinh nộp mã"] --> B{"Đúng lớp, còn hạn, còn lượt và bài đang mở?"}
    B -->|Không| C["Từ chối lượt nộp"]
    B -->|Có| D["Lưu bài hiện tại và lịch sử"]
    D --> E{"Chế độ chấm"}
    E -->|Python hoặc C++| F["Thực thi và ghi kết quả từng test"]
    E -->|HTML hoặc CSS| G["Giáo viên xem trước, cho điểm và nhận xét"]
    F --> H["Kết quả học sinh và báo cáo lớp"]
    G --> H
```

### Thư mục và tệp thường tra cứu

| Đường dẫn | Trách nhiệm |
|---|---|
| [index.php](index.php), [login.php](login.php), [change_password.php](change_password.php), [logout.php](logout.php) | Điều hướng, đăng nhập, đổi mật khẩu và kết thúc phiên |
| [config](config) | Kết nối PDO, lệnh Python và g++, giới hạn khi chạy bài |
| [includes](includes) | Phiên, phân quyền, CSRF, điều hướng, thành phần dùng chung và xem trước HTML/CSS |
| [teacher](teacher) | Quản lý giáo viên, lớp, học sinh, bài tập, dữ liệu test, chấm và báo cáo |
| [student](student) | Danh sách đề, chạy thử, nộp bài, xem lịch sử và kết quả |
| [judge](judge) | Điều phối chấm, đối chiếu đầu ra, kiểm tra mã và chạy tiến trình có giới hạn |
| [assets](assets) và [img](img) | Bootstrap, CSS, phông chữ, biểu tượng và hình ảnh |
| [SQL](SQL) | Tạo mới, dữ liệu mẫu, kiểm tra cấu trúc và các tệp nâng cấp riêng |
| [Test case](Test%20case) | Dữ liệu bài tổng hai số để giáo viên nhập |
| [tests](tests) | Mã kiểm thử phần mềm, bộ dữ liệu, giao diện trình diễn và công cụ kiểm tra bổ sung |
| [bao-cao-ab](bao-cao-ab) | Tạo, bổ sung và dọn dữ liệu mẫu để thử báo cáo |
| [uploads](uploads) | Dữ liệu phát sinh trên máy chạy ứng dụng. PHP cần quyền ghi tại đây |
| [docs](docs) | Yêu cầu, thiết kế, sơ đồ và hướng dẫn kỹ thuật |

### 10 bảng dữ liệu

| Nhóm | Bảng | Ý nghĩa |
|---|---|---|
| Tài khoản và lớp | `users`, `classes`, `teacher_classes` | Học sinh thuộc lớp, giáo viên được phân công nhiều lớp |
| Đề và dữ liệu chấm | `assignments`, `assignment_classes`, `testcases` | Cấu hình đề, quan hệ giao bài theo lớp, đường dẫn tệp, trọng số, quyền xem mẫu |
| Bài nộp | `submissions`, `submission_history` | Một bài hiện tại cho mỗi cặp học sinh–đề và lịch sử các lần nộp |
| Điểm | `submission_results`, `manual_grades` | Kết quả từng test và điểm, nhận xét do giáo viên nhập |

Xem [sơ đồ quan hệ 10 bảng và 15 khóa ngoại](docs/anh/erd.png). Dữ liệu tệp test và bản ghi trong CSDL cần được sao lưu cùng nhau để có thể chấm lại.

### Trạng thái của một test

| Mã | Ý nghĩa | Việc nên kiểm tra |
|---|---|---|
| `AC` | Đầu ra được chấp nhận | Đối chiếu trọng số của test |
| `WA` | Đầu ra khác đáp án | Định dạng, số lượng giá trị, thứ tự, sai số, chữ hoa và chữ thường |
| `CE` | Lỗi chuẩn bị hoặc biên dịch | Cú pháp và thông báo của trình kiểm tra hoặc trình biên dịch |
| `RE` | Lỗi khi chạy | Dữ liệu nhập, chia cho 0, chỉ số ngoài phạm vi |
| `TLE` | Vượt giới hạn thời gian | Vòng lặp và độ phức tạp |
| `MLE` | Vượt giới hạn bộ nhớ | Kích thước dữ liệu cấp phát |
| `OLE` | Vượt giới hạn đầu ra | In quá nhiều dữ liệu hoặc in lặp |

<a id="loi"></a>

## 8. Khắc phục lỗi thường gặp

| Hiện tượng | Cách kiểm tra |
|---|---|
| Trang trả 404 hoặc mất CSS | Kiểm tra `C:\xampp\htdocs\chamdiem\index.php` và URL `/chamdiem/`. Nếu đổi cổng Apache, thêm cổng vào URL. |
| Thiếu `database.local.php` | Sao chép tệp mẫu theo mục 3.4, chỉnh thông tin kết nối trên máy. |
| MySQL 1045, 1044, 1049 hoặc 2002 | Lần lượt kiểm tra đăng nhập, quyền truy cập, tên CSDL, dịch vụ và cổng. [Hướng dẫn kết nối](docs/CAI_DAT.md#loi-mysql). |
| Đăng nhập xong không thấy bài | Kiểm tra học sinh thuộc đúng lớp, đề đã giao lớp đó và giáo viên có phân công phù hợp. |
| Nút nộp bị ẩn | Kiểm tra hạn theo giờ Việt Nam, trạng thái khóa, lượt còn lại và quyền truy cập. |
| Không nhập được ZIP hoặc không xuất được Excel | Bật `extension=zip` trong `php.ini` của Apache, khởi động lại Apache. Kiểm tra đủ từng cặp tệp ở gốc ZIP. |
| Điểm chưa đổi sau khi sửa test | Dùng **Chấm lại**, kiểm tra điểm ghi đè và bộ lọc lớp. |
| Chạy Python/C++ lỗi dù terminal nhận lệnh | Kiểm tra `PYTHON_CMD`, `GPP_CMD`, `proc_open`, quyền ghi `uploads` và thử lại sau khi khởi động lại Apache. |
| Bảng số liệu có nhưng biểu đồ trống | Trang báo cáo tải Chart.js từ CDN. Kiểm tra kết nối mạng, dùng bảng chi tiết và tệp xuất để đối chiếu khi ngoại tuyến. |
| Không chạy được PHPUnit | Kiểm tra phiên bản PHP CLI, chạy `composer install` với `composer.lock` đi kèm. Có thể dùng `php tests/run.php` để kiểm tra nhanh. |

<a id="nhom"></a>

## 9. Thành viên Nhóm 4

| Thành viên | Phần việc của từng thành viên | Đóng góp |
|---|---|---:|
| Nguyễn Thị Minh Quyên · Trưởng nhóm | Đề xuất ý tưởng, xác định yêu cầu hệ thống. Thiết kế quy trình nghiệp vụ, bố cục giao diện và luồng điều hướng. Rà soát, đề xuất hoàn thiện sản phẩm. Điều phối tiến độ và hoàn thiện tài liệu Requirement & Design. | 17% |
| Bùi Đình Đạt | Lập trình chức năng tạo, thiết lập và giao bài tập. Thực hành lập trình, nộp bài và quản lý lịch sử nộp bài. Tích hợp bộ chấm, cấu hình và triển khai hệ thống. | 17% |
| Trần Phạm Phương Trinh | Phân tích, thiết kế nghiệp vụ và kiểm thử chức năng đăng nhập, đăng xuất, đổi mật khẩu, quản lý tài khoản giáo viên và phân quyền truy cập. | 16,5% |
| Ngô Thị Phương Thảo | Phân tích, thiết kế nghiệp vụ và kiểm thử chức năng quản lý lớp học, học sinh, phân công giáo viên và nhập danh sách học sinh từ CSV. | 16,5% |
| Trần Thị Diệu Huyền | Phân tích, thiết kế nghiệp vụ và kiểm thử chức năng quản lý test case, nhập bộ test, thiết lập trọng số và đánh giá kết quả chấm tự động. | 16,5% |
| Lê Thị Hương Giang | Phân tích, thiết kế nghiệp vụ và kiểm thử chức năng quản lý kết quả bài nộp, chấm điểm thủ công, nhận xét, thống kê và xuất bảng điểm. | 16,5% |
| **Tổng** | | **100%** |

[Kho GitHub của Nhóm 4](https://github.com/minhquyen29mq-collab/CNPM-CuoiKy-Nhom4-CBTD) · [Release Notes](RELEASE_NOTES.md) · [Cài đặt chi tiết](docs/CAI_DAT.md) · [Hồ sơ kiểm thử](docs/KIEM_THU.md)
