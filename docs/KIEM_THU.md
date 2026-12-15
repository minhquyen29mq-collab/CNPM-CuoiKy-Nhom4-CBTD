# Hồ sơ kiểm thử · So sánh đầu ra

[README](../README.md#unit-test) · [Hàm trong hệ thống](../judge/utils.php) · [PHPUnit](../tests/OutputsMatchTest.php) · [Dữ liệu gốc](../tests/cases.json) · [Kết quả chạy](ket-qua/52-ca.txt)

## 1. Câu hỏi kiểm thử

Khi chương trình thực thi xong, hệ thống có chấp nhận đúng chuỗi đầu ra theo quy tắc của đề hay không? Đơn vị cần kiểm tra là hàm `outputs_match($actual, $expected)`. Cả hai đối số truyền vào hàm đều là chuỗi. Kết quả cần quan sát là một giá trị boolean.

- [Bài nộp của học sinh](../student/view_assignment.php) được lưu rồi chuyển sang `judge_submission()` đối với bài tự động.
- Trong [judge/judge.php](../judge/judge.php), tìm `outputs_match($actual, $expected)` để xem vị trí bộ chấm quyết định đầu ra có khớp đáp án sau khi chạy hay không.
- [student/run_sample.php](../student/run_sample.php) cũng gọi `outputs_match()` cho bài chạy thử trên test mẫu khi kết quả có thể được đối chiếu.
- [tests/OutputsMatchTest.php](../tests/OutputsMatchTest.php) nạp chính tệp `judge/utils.php` bằng `require_once`. Có thể dùng **Ctrl+Shift+F** trong VS Code, tìm `function outputs_match(` để xem nơi định nghĩa và tìm `outputs_match(` để xem các điểm gọi.

## 2. Quy tắc cần kiểm chứng

1. Chuẩn hóa CRLF và CR thành LF, bỏ ký tự trắng cuối từng dòng và các dòng rỗng cuối văn bản.
2. Nếu hai chuỗi sau chuẩn hóa giống hệt nhau, trả `true`.
3. Nếu còn khác, tách thành dãy phần tử theo khoảng trắng. Từ chối khi số phần tử khác nhau.
4. Duyệt từng cặp theo thứ tự. Hai phần tử trùng nhau được chấp nhận. Nếu cả hai đều là số, tiếp tục khi trị tuyệt đối của hiệu nhỏ hơn hoặc bằng `0.00001`.
5. Gặp một cặp sai thì trả `false`. Hết các cặp mà không có sai khác vượt quy tắc thì trả `true`.

Đây là ngưỡng tuyệt đối, có cả điểm biên. Dữ liệu số được chuyển sang `float` trong PHP. Ví dụ ở biên dùng mốc 0 để hạn chế nhầm lẫn do biểu diễn dấu phẩy động. Hàm phân biệt hoa thường, dấu tiếng Việt và thứ tự phần tử. Không có bước chuẩn hóa các cách mã hóa Unicode tương đương.

## 3. Dữ liệu và phương pháp

Mỗi bản ghi có `id`, `name`, `actual`, `reference` và `expected`. Tên `expected` trong **hàm ứng dụng** chỉ chuỗi đáp án, còn `expected` trong **dữ liệu test** chỉ dự đoán boolean. PHPUnit truyền `actual` và `reference` cho hàm rồi so kết quả trả về với dự đoán bằng `assertSame`.

| Nhóm | Số ca | Phạm vi | Mã đáng thử |
|---|---:|---|---|
| A | 10 | Chuỗi rỗng, thiếu dữ liệu, CRLF, ký tự trắng cuối dòng | A01, A03, A05, A06 |
| B | 10 | Khoảng trắng, thứ tự, số lượng phần tử, lỗi cuối chuỗi | B05, B10 |
| C | 10 | Văn bản, chữ hoa, tiếng Việt, dấu câu, trường hợp một vế là số | C01, C02, C08 |
| D | 10 | Sai số dương và âm, trong ngưỡng, đúng biên, vượt biên | D01–D05 |
| E | 10 | Cách biểu diễn số, ký hiệu khoa học, dãy số xen chữ | E03, E06, E08 |
| F | 2 | 1.024 phần tử, phân biệt đúng và sai ở phần tử cuối | F01, F02 |
| **Tổng** | **52** | **27 ca kỳ vọng true và 25 ca kỳ vọng false** | |

Các nhóm A–E nằm trong [cases.json](../tests/cases.json). [data.php](../tests/data.php) kiểm tra kiểu dữ liệu, mã trùng, ca bắt buộc rồi sinh hai ca dài F01 và F02. Mỗi ca dài dùng 1.023 phần tử giống nhau để buộc chương trình xét đến phần tử cuối.

## 4. Tái hiện bằng lệnh

Chạy trong thư mục chứa `index.php`. Ví dụ dưới đây giả định PHP đã có trong `PATH`. Nếu chưa, thay `php` bằng `& 'C:\xampp\php\php.exe'` trong PowerShell.

```powershell
php tests/run.php
php tests/run.php --id D02
php tests/run.php --try "0.00001" "0" true
php tests/run.php --try "0.00002" "0" true
$LASTEXITCODE
php tests/run.php --try "0.00002" "0" false
php tests/run.php --grid
php tests/mutations.php
```

| Đầu ra học sinh | Đáp án đề | Dự đoán | Kết quả hàm | Kết luận |
|---|---|---|---|---|
| `0.00001` | `0` | true | true | PASS ở biên |
| `0.00002` | `0` | true | false | FAIL có chủ đích khi đổi đầu vào |
| `0.00002` | `0` | false | false | PASS vì hệ thống từ chối đúng |
| `Hello` | `Hello` | true | true | PASS |
| `hello` | `Hello` | true | false | FAIL vì khác chữ hoa |
| `Hello` | `hello` | true | false | FAIL khi chỉ đổi đáp án |
| `5.0` | `5` | true | true | PASS vì hai biểu diễn tương đương |

Mã thoát của `tests/run.php` là `0` nếu tất cả ca đạt, `1` nếu có ca thất bại và `2` nếu tham số hoặc dữ liệu không hợp lệ. Xem [nhật ký thử trực tiếp](ket-qua/thu-truc-tiep.txt).

### PHPUnit

Cài Composer và dùng PHP 8.2 trở lên có các phần mở rộng mà Composer yêu cầu, trong đó có `dom`, `mbstring`, `xml` và `xmlwriter`. Giữ nguyên [composer.lock](../composer.lock).

```powershell
composer install
php vendor/bin/phpunit tests/OutputsMatchTest.php --testdox
```

Lệnh này chọn đúng chức năng cần trình bày. [Kết quả 52 ca PHPUnit](ket-qua/phpunit.txt) dùng cùng bộ dữ liệu với lệnh nhanh. Lệnh `php vendor/bin/phpunit` chạy thêm [UtilsTest](../tests/UtilsTest.php) và [JudgeConfigTest](../tests/JudgeConfigTest.php). Xem [kết quả toàn bộ kho](ket-qua/phpunit-toan-bo.txt).

### Kiểm tra khả năng phát hiện lỗi

- `php tests/run.php --grid` so sánh 64 cặp được tạo từ 8 chuỗi đã phân nhóm trước. Xem [kết quả 64 cặp](ket-qua/luoi.txt).
- `php tests/mutations.php` tạo bản sao tạm rồi lần lượt thay đổi 10 biểu thức. Ví dụ, M03 thay `<=` thành `<` ở ngưỡng sai số. D02, D05 và D07 phải phát hiện việc loại sai hai đầu biên. M01 và M02 mô phỏng hàm luôn trả về cùng một kết quả. [Nhật ký đột biến](ket-qua/dot-bien.txt) ghi số ca thất bại của mỗi bản sao.
- Nếu có Xdebug 3 hỗ trợ coverage, dùng `php -d xdebug.mode=coverage tests/coverage.php` để xem độ phủ. Đợt kiểm tra này không công bố tỷ lệ bao phủ. Phát hiện đủ 10 lỗi mô phỏng không đồng nghĩa đã loại trừ mọi lỗi có thể xảy ra.

## 5. Kết quả kiểm tra tích hợp

Môi trường kiểm tra gồm PHP 8.4.27, MariaDB 11.8.9, PHPUnit 11.5.57 và PHP web server cục bộ trên Linux. Các kiểm tra website dùng CSDL tạm, gọi trang PHP qua HTTP và đối chiếu dữ liệu lưu thực tế. Tệp đăng nhập riêng của máy không đi kèm kho.

| Thao tác đã thử | Kết quả quan sát |
|---|---|
| Nhập SQL trên CSDL trống | 10 bảng, có OLE, 2 lớp, 3 tài khoản, 0 đề |
| Đăng nhập lần đầu bằng admin, giaovien, hs001 | Cả 3 yêu cầu đổi mật khẩu. Từ chối hai ô mật khẩu mới không khớp, chấp nhận khi nhập đúng |
| Nhập tệp ZIP thiếu một đáp án, sau đó nhập bộ đủ cặp | Lần đầu 0 test được lưu. Lần sau có đủ 10 test |
| Chạy thử `2 3` trước khi nộp | Trả `5.0`, chưa tạo bản ghi trong `submissions` |
| Nộp Python hai lần trên cùng đề | Phép trừ 2/10 AC, phép cộng 10/10 AC. Có 1 bài nộp hiện tại và 2 mục lịch sử |
| Nộp C++ tính tổng với cùng bộ test | 10/10 AC |
| Nộp HTML và chấm tay | Lưu được điểm 8,5 và thao tác gửi nhận xét |
| Nhập danh sách CSV mẫu có 80 tên đăng nhập | CSDL có 80 học sinh trong 4 lớp sau khi nhập, không nhân đôi `hs001` |
| Sửa A05 trên giao diện kiểm thử qua HTTP | Đạt → đúng một ca thất bại → khôi phục và đạt |
| Lớp báo cáo 5 test mặc định | 16/20, 80%, TB 7,0. Sau khi thêm 4 bài, 20/20, 100%, TB 7,6 |
| Chọn bản sao đề tổng hai số 10 test | 16/20, 80%, TB 6,56 |
| CSV và Excel của lớp mẫu | Đối chiếu được số dòng, điểm 0, các ô trống và các điểm khác giữa hai định dạng |
| Dọn lớp mẫu sau từng kịch bản | Đối chiếu toàn bộ hàng dữ liệu và nội dung tệp test trước và sau, khớp trên CSDL thử |

Thư viện đọc XLSX trong môi trường kiểm tra có cảnh báo thiếu kiểu mặc định. Dữ liệu các ô được đọc và đối chiếu thành công. Cần mở tệp trên Excel của máy báo cáo nếu muốn kiểm tra trực quan định dạng.

## 6. Giải thích khi bảo vệ

**Thay một giá trị chứng minh được gì?** Khi đổi `Hello` thành `hello` và giữ hai giá trị còn lại, hàm thật trả về khác. Test phát hiện sự khác biệt. Thay đổi tương đương như `5` thành `5.0` vẫn có thể PASS theo quy tắc.

**Vì sao phải so sánh ở ngoài hàm?** Hàm ứng dụng thực hiện nghiệp vụ đối chiếu hai chuỗi. Lệnh `assertSame` chỉ đối chiếu giá trị boolean trả về với dự đoán do người viết test đặt trước. Nếu dùng chính hàm cần kiểm thử để tính cả hai vế của phép khẳng định thì một lỗi trong hàm có thể làm cả hai vế sai giống nhau.

**Có thể kết luận toàn bộ hệ thống đúng không?** Kết quả 52 ca chỉ mô tả hành vi của một hàm trên bộ dữ liệu đã chọn. Các bước tạo lớp, chấm bài, xuất điểm và lưu dữ liệu phải được kiểm tra riêng. Chưa kiểm tra tải đồng thời, mọi trường hợp phân quyền, mọi phiên bản Windows hoặc mọi dạng chương trình học sinh.
