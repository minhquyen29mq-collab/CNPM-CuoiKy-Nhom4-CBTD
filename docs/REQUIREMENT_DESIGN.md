# Yêu cầu và thiết kế hệ thống chấm bài tập lập trình

**Nhóm 4 · Công nghệ phần mềm · 23SPT · Trường Đại học Sư phạm, Đại học Đà Nẵng**

[Trang dự án](../README.md) · [Hướng dẫn cài đặt](CAI_DAT.md) · [Thông tin phát hành](../RELEASE_NOTES.md)

Bản đọc trên GitHub giữ 5 chương, 20 bảng và 9 sơ đồ từ báo cáo của nhóm. Trang bìa có mã sinh viên được giữ trong bản Word nộp riêng. Thông tin kiểm thử ở mục 5.2 được đối chiếu với bộ mã bàn giao.

## CHƯƠNG 1. TỔNG QUAN ĐỀ TÀI

### 1.1. Bài toán đặt ra

Trong dạy học lập trình, giáo viên cần giao bài theo lớp, kiểm tra chương trình với nhiều bộ dữ liệu và theo dõi kết quả qua các lần nộp. Khác với trắc nghiệm, bài lập trình cần xem xét kết quả thực thi, lỗi và giới hạn tài nguyên. Hệ thống Chấm điểm Tin học hỗ trợ các nhiệm vụ này trên môi trường web.

Python và C++ được đánh giá bằng dữ liệu kiểm thử. HTML và CSS được xem trước để giáo viên đánh giá trực quan. Điểm tự động phản ánh kết quả trên bộ test, không thay thế toàn bộ việc đánh giá năng lực lập trình.

### 1.2. Mục tiêu xây dựng hệ thống

Hệ thống hỗ trợ tổ chức và đánh giá bài thực hành Tin học theo lớp, cung cấp phản hồi để học sinh tự điều chỉnh bài làm, đồng thời tạo dữ liệu phục vụ giáo viên quản lý kết quả. Nhóm đặt ra bốn mục tiêu cụ thể.

- Bảo đảm nhiệm vụ và dữ liệu học tập được tiếp cận đúng đối tượng, đúng phạm vi trách nhiệm.
- Thống nhất yêu cầu thực hành, thời hạn, số cơ hội nộp và tiêu chí đánh giá của mỗi bài.
- Hỗ trợ phản hồi theo kết quả thực thi hoặc đánh giá của giáo viên và theo dõi quá trình nộp bài.
- Giảm thao tác tổng hợp điểm thủ công thông qua dữ liệu kết quả có thể tra cứu và xuất tệp.

### 1.3. Đối tượng và phạm vi

Đối tượng sử dụng gồm quản trị viên, giáo viên và học sinh. Quyền của từng nhóm được đặc tả ở mục 2.1. Phạm vi bao gồm quản lý tài khoản và lớp, tổ chức bài tập, nộp và đánh giá bài làm, thống kê và xuất kết quả. Hệ thống không quản lý học bạ, phát hiện đạo văn hay tổ chức dạy học trực tuyến đồng bộ.

Phạm vi đặc tả dựa trên các chức năng quản lý, giao bài, chấm và báo cáo trong phiên bản cuối kỳ của nhóm.

*Bảng 1.1. Tương tác với hệ thống*

| Đối tượng | Dữ liệu cung cấp | Kết quả nhận được |
| --- | --- | --- |
| Quản trị viên | Tài khoản, lớp, phân công và quyền. | Danh sách, trạng thái và phạm vi quản lý. |
| Giáo viên | Đề bài, lớp nhận, test, điểm, nhận xét. | Bài tập, bài nộp, kết quả và bảng điểm. |
| Học sinh | Thông tin xác thực, mã nguồn, input. | Bài được giao, phản hồi, điểm và lịch sử. |

## CHƯƠNG 2. ĐẶC TẢ YÊU CẦU

### 2.1. Tác nhân và quyền hạn

Cột `role` trong CSDL nhận giá trị `teacher` (giáo viên) hoặc `student` (học sinh). Tài khoản teacher đang hoạt động có is_admin = 1 thuộc nhóm quản trị. Quản trị viên gốc còn phải có username = admin. Ba nhóm đối tượng sử dụng tương ứng bốn nhóm quyền nghiệp vụ trong Bảng 2.1.

*Bảng 2.1. Phạm vi quyền theo tác nhân*

| Nhóm quyền | Quyền xem | Quyền thay đổi |
| --- | --- | --- |
| Quản trị viên gốc | Toàn bộ lớp, học sinh, giáo viên, bài tập và bài nộp. | Quản lý giáo viên, phân công, cấp quyền. Quản lý các lớp, bài và điểm toàn hệ thống. |
| Quản trị viên được ủy quyền | Xem toàn hệ thống, kể cả danh sách giáo viên. | Không thay đổi tài khoản giáo viên, không tự tạo lớp. Thao tác lớp, học sinh và điểm theo phân công. Sửa bài có điều kiện. |
| Giáo viên thường | Lớp được phân công. Bài do mình tạo. Bài nộp thỏa cả hai điều kiện. | Tạo lớp và được phân công. Quản lý lớp, học sinh trong phạm vi. Quản lý bài của mình và chấm điểm đủ quyền. |
| Học sinh | Bài được giao theo lớp hiện tại. Bài đã nộp và kết quả cá nhân. | Chạy thử, nộp bài của bản thân khi đủ điều kiện. Đổi mật khẩu cá nhân. |

Quyền xem và quyền thay đổi dữ liệu được kiểm tra riêng. Quản trị viên được ủy quyền chỉ sửa bài nếu tất cả lớp được giao và lớp hiện tại của học sinh đã nộp đều thuộc phạm vi phân công. Nếu bài chưa có lớp, tài khoản đó còn phải là người tạo bài. Giáo viên thường sửa bài do mình tạo, nhưng chỉ thay đổi liên kết lớp thuộc phạm vi phụ trách. Khi chấm điểm, quản trị viên gốc có quyền toàn hệ thống. Quản trị viên được ủy quyền cần phụ trách lớp của học sinh. Giáo viên thường cần thêm điều kiện sở hữu bài.

### 2.2. Sơ đồ ca sử dụng tổng thể

Sơ đồ thể hiện các nhóm ca sử dụng ở mức tổng quan. Quản trị viên gốc và quản trị viên được ủy quyền chuyên biệt hóa tác nhân tài khoản giáo viên, do đó có thể thực hiện các nhóm chức năng chung trong phạm vi được cấp. Cả hai nhóm quản trị được xem danh sách giáo viên. Chỉ quản trị viên gốc được thay đổi tài khoản và phân công. Điều kiện cụ thể của từng thao tác được xác định tại Bảng 2.1 và mục 2.3.

![Hình 2.1. Sơ đồ ca sử dụng tổng thể](anh/ca-su-dung.png)

*Hình 2.1. Sơ đồ ca sử dụng tổng thể*

### 2.3. Yêu cầu chức năng

FR (Functional Requirement) là mã yêu cầu chức năng. BR (Business Rule) là mã quy tắc nghiệp vụ. NFR (Non-functional Requirement) là mã yêu cầu phi chức năng. Mỗi yêu cầu nêu đối tượng thực hiện và điều kiện chấp nhận. Các yêu cầu cùng nhóm được tổ chức theo phân hệ nghiệp vụ.

#### 2.3.1. Xác thực và quản lý tài khoản

##### FR01. Đăng nhập

**Người thực hiện** · Người dùng

- Đăng nhập khi tài khoản tồn tại, đang hoạt động và mật khẩu đúng. Điều hướng theo vai trò và yêu cầu đổi mật khẩu. Sau 5 lần xác thực sai trong cùng phiên, tạm khóa 60 giây. Thiếu thông tin hoặc tài khoản vô hiệu hóa có mật khẩu đúng không tăng bộ đếm sai.

##### FR02. Đổi mật khẩu

**Người thực hiện** · Người dùng

- Mật khẩu hiện tại phải đúng. Mật khẩu mới có ít nhất 6 ký tự và không vượt 72 byte, khác mật khẩu cũ, không thuộc danh sách dễ đoán hoặc trùng tên đăng nhập (không phân biệt hoa thường), khớp xác nhận. Lưu giá trị băm mới, bỏ yêu cầu đổi mật khẩu và cập nhật phiên hiện tại.

##### FR03. Đăng xuất

**Người thực hiện** · Người dùng

- Kết thúc phiên và yêu cầu đăng nhập lại khi truy cập trang được bảo vệ.

##### FR04. Tạo tài khoản giáo viên

**Người thực hiện** · Quản trị viên gốc

- Tên đăng nhập gồm 3–50 ký tự chữ không dấu, số, dấu chấm, gạch dưới hoặc gạch ngang và không trùng. Họ tên không rỗng, tối đa 100 ký tự. Tạo tài khoản hoạt động, băm mật khẩu khởi tạo, yêu cầu đổi mật khẩu. Danh sách lớp được phép để trống hoặc gồm các lớp tồn tại.

##### FR05. Quản lý trạng thái và quyền giáo viên

**Người thực hiện** · Quản trị viên gốc

- Sửa họ tên. Đặt lại mật khẩu và yêu cầu đổi ở lần đăng nhập sau. Kích hoạt hoặc vô hiệu hóa. Cấp hoặc thu hồi quyền quản trị. Không tự đặt lại mật khẩu tại trang quản lý, tự vô hiệu hóa hoặc tự thu hồi quyền. Không cấp quyền quản trị cho tài khoản bị vô hiệu hóa và không làm mất quản trị viên hoạt động cuối cùng.

##### FR06. Phân công lớp

**Người thực hiện** · Quản trị viên gốc

- Chỉ chọn lớp tồn tại. Lưu lại các quan hệ phân công trong một giao dịch.

#### 2.3.2. Quản lý lớp và học sinh

##### FR07. Tạo và sửa lớp

**Người thực hiện** · Giáo viên (theo quyền tạo hoặc sửa lớp)

- Tên lớp không rỗng, tối đa 100 ký tự. Năm học gồm hai năm liên tiếp. Cặp tên lớp và năm học không trùng. Khi tạo lớp, chỉ quản trị viên gốc hoặc giáo viên thường. Giáo viên thường được phân công lớp mới. Sửa lớp: quản trị viên gốc được sửa mọi lớp, quản trị viên được ủy quyền và giáo viên thường chỉ sửa lớp được phân công.

##### FR08. Xóa lớp

**Người thực hiện** · Giáo viên có quyền ghi

- Từ chối khi còn người dùng thuộc lớp. Xóa lớp không còn người dùng và các liên kết phụ thuộc.

##### FR09. Thêm học sinh

**Người thực hiện** · Giáo viên có quyền ghi

- Tên đăng nhập gồm 3–50 ký tự theo quy tắc FR04 và không trùng. Họ tên không rỗng, tối đa 100 ký tự. Lớp đích phải tồn tại và thuộc phạm vi được phép ghi. Tài khoản mới phải đổi mật khẩu khởi tạo.

##### FR10. Sửa thông tin và chuyển lớp

**Người thực hiện** · Giáo viên có quyền ghi

- Kiểm tra quyền ghi đối với lớp hiện tại và lớp đích. Họ tên không rỗng, tối đa 100 ký tự. Lưu họ tên và lớp mới.

##### FR11. Đặt lại mật khẩu hoặc xóa học sinh

**Người thực hiện** · Giáo viên có quyền ghi

- Khi đặt lại mật khẩu, hệ thống lưu giá trị băm của mật khẩu khởi tạo và yêu cầu đổi mật khẩu. Không xóa tài khoản hay bài nộp. Khi xóa học sinh, hệ thống xóa tài khoản và dữ liệu phụ thuộc theo khóa ngoại. Cả hai thao tác đều kiểm tra vai trò học sinh và quyền ghi lớp hiện tại.

##### FR12. Nhập danh sách CSV

**Người thực hiện** · Giáo viên có quyền ghi

- CSV UTF-8 tối đa 2 MiB. Thứ tự cột username, ho_ten, ten_lop, nam_hoc (tùy chọn). Tự nhận dấu phẩy, chấm phẩy hoặc Tab. Kiểm tra định dạng, độ dài và tên đăng nhập trùng. Giới hạn đọc 2.001 dòng, gồm dòng dành cho tiêu đề. Nếu thiếu năm học, hệ thống chọn lớp cùng tên mới nhất trong phạm vi ghi. Từ chối nếu chỉ có lớp ngoài phạm vi. Chỉ tạo lớp chưa tồn tại khi đủ quyền và bật tùy chọn. Báo số thành công, bỏ qua và lỗi.

#### 2.3.3. Quản lý bài tập và dữ liệu kiểm thử

##### FR13. Tạo và giao bài

**Người thực hiện** · Giáo viên

- Tiêu đề 1–200 ký tự, hạn nộp chuyển đổi được thành thời điểm, ít nhất một lớp hợp lệ và đủ quyền. Cặp ngôn ngữ và chế độ chấm phải đúng. Mỗi test có giới hạn thời gian 1–30 giây, bộ nhớ 32–1024 MB theo giao diện. Số lượt nộp 1–1000. Các giá trị số ngoài khoảng được đưa về biên. Lưu bài và liên kết lớp trong một giao dịch. Bài CSS hỗ trợ HTML mẫu tối đa 200 KiB. Bỏ trống sử dụng mẫu mặc định. Không lưu HTML mẫu cho ngôn ngữ khác.

##### FR14. Cập nhật bài tập và lớp nhận

**Người thực hiện** · Giáo viên đủ quyền

- Cập nhật nội dung, cấu hình và liên kết lớp trong giao dịch. Không đổi ngôn ngữ hoặc chế độ chấm khi đã có bài nộp. Giáo viên thường giữ nguyên liên kết lớp ngoài phạm vi phân công. Hủy giao không xóa bài nộp cũ.

##### FR15. Khóa, mở bài

**Người thực hiện** · Giáo viên đủ quyền

- Cập nhật trạng thái khóa. Học sinh không được nộp thêm nếu bài bị khóa hoặc thời điểm hiện tại lớn hơn hạn nộp. Mở khóa không tự gia hạn.

##### FR16. Xóa bài

**Người thực hiện** · Giáo viên đủ quyền

- Xóa bài tập theo quyền, đồng thời xóa các liên kết giao lớp, bộ test, bài nộp, kết quả, lịch sử và điểm liên quan theo khóa ngoại. Chương trình dọn các tệp liên quan. Đây là thao tác xóa vật lý, khác với khóa bài.

##### FR17. Giao các bài đang mở

**Người thực hiện** · Giáo viên có quyền ghi lớp

- Thêm liên kết cho các bài chưa khóa, có hạn nộp sau thời điểm hiện tại và thuộc phạm vi được xem. Kiểm tra quyền ghi đối với lớp đích. Không lặp cặp bài tập và lớp.

##### FR18. Thêm, sửa, xóa test

**Người thực hiện** · Giáo viên đủ quyền

- Chỉ quản lý test của bài chấm tự động. Input dạng .inp hoặc .txt, output dạng .out hoặc .txt. Tối đa 1 MiB mỗi tệp, trọng số trong khoảng 0–100. Nhãn gồm sample, normal, corner, boundary, subtask1, subtask2, subtask3. Nhãn hỗ trợ phân loại, không tự quyết định điểm hoặc mức tối ưu. Trạng thái công khai độc lập với nhãn. Test phải thuộc đúng bài khi sửa hoặc xóa.

##### FR19. Nhập test từ ZIP

**Người thực hiện** · Giáo viên đủ quyền

- Nhận ZIP tối đa 16 MiB, 1–100 cặp .inp/.out cùng tên ở thư mục gốc. Mỗi tệp tối đa 1 MiB, tổng dữ liệu giải nén tối đa 32 MiB. Kiểm tra tên, cặp tệp và kích thước trước khi ghi. Nếu ghi thất bại, rollback bản ghi mới và dọn tệp đã tạo.

#### 2.3.4. Thực hành, nộp bài và đánh giá

##### FR20. Tiếp nhận bài và xem đề

**Người thực hiện** · Học sinh

- Danh sách bài được giao dựa vào lớp hiện tại. Khi mở bài, học sinh phải đang được giao hoặc đã từng nộp. Dữ liệu input và output mẫu chỉ hiển thị đối với test được công khai.

##### FR21. Chạy thử Python/C++

**Người thực hiện** · Học sinh

- Chạy test công khai hoặc input tự nhập, trả kết quả JSON, không lưu bài nộp và không trừ lượt. Mã nguồn tối đa 200 KiB. Input tự nhập tối đa 4 KiB. Giới hạn 10 lần/60 giây theo học sinh và cơ chế hạn chế chạy đồng thời. Máy chủ kiểm tra quyền giao bài, hạn, khóa và ngôn ngữ. Điều kiện hết lượt hiện chỉ được áp dụng tại giao diện. Phạm vi nghiệm thu được xác định tại mục 5.2.

##### FR22. Xem trước HTML/CSS

**Người thực hiện** · Học sinh, giáo viên

- Hiển thị HTML hoặc CSS áp lên HTML mẫu trong iframe có hạn chế thực thi. Không dùng kết quả này làm điểm tự động.

##### FR23. Nộp bài và nộp lại

**Người thực hiện** · Học sinh

- Học sinh phải đang được giao bài, bài chưa khóa, chưa quá hạn và còn lượt. Mã nguồn sau chuẩn hóa UTF-8 không rỗng, tối đa 200 KiB. Tệp tải lên được ưu tiên nếu có. Đuôi tệp được chấp nhận tùy theo ngôn ngữ, gồm Python (.py, .txt). C/C++ (.cpp, .c, .txt). HTML (.html, .htm, .txt). CSS (.css, .txt). Lưu bài hiện tại và lịch sử. Kiểm tra số lượt ngay khi cập nhật SQL.

##### FR24. Chấm tự động

Quá trình bắt đầu khi học sinh nộp bài tự động hoặc giáo viên yêu cầu chấm lại.

- Đọc bộ test, chuẩn bị chương trình, thực thi và so sánh kết quả đầu ra. Lưu trạng thái và điểm từng test. Bộ chấm từ chối nếu không có test hoặc tệp kiểm thử không hợp lệ. Khi xử lý chấm phát sinh ngoại lệ, bài nộp đã lưu vẫn được bảo toàn. Tính nhất quán giữa kết quả và lần nộp phải được xác minh theo mục 5.2.

##### FR25. Chấm thủ công và điều chỉnh điểm

**Người thực hiện** · Giáo viên đủ quyền

- Xem mã nguồn hoặc sản phẩm. Nhập điểm và nhận xét theo quyền. Bài thủ công dùng thang 10. Bài tự động cho phép ghi đè theo tổng trọng số test, giới hạn nhập thay thế là 100 khi tổng không dương. Thêm hoặc cập nhật điểm của cặp bài tập và học sinh. Cho phép bỏ điểm ghi đè đối với bài tự động.

##### FR26. Chấm lại

**Người thực hiện** · Giáo viên đủ quyền

- Chấm lại bài tự động hiện tại, riêng lẻ hoặc hàng loạt theo phạm vi. Không tạo lượt nộp mới. Giữ điểm thủ công.

##### FR27. Xem kết quả và lịch sử

**Người thực hiện** · Học sinh, giáo viên

- Xem điểm, phản hồi và mã nguồn các lần nộp theo quyền. Chỉ chấm lại hoặc sửa điểm bài hiện tại.

#### 2.3.5. Theo dõi và tổng hợp

##### FR28. Theo dõi tổng quan

**Người thực hiện** · Giáo viên, học sinh

- Giáo viên xem số lớp, học sinh, bài tập, bài đã nộp. Bài chờ chấm tay, bài sắp hết hạn, bài tự động thiếu test và bài nộp gần đây theo quyền. Học sinh xem số bài được giao, đã nộp, cần nộp, quá hạn và kết quả gần đây của mình.

##### FR29. Tra cứu và thống kê

**Người thực hiện** · Giáo viên

- Lọc danh sách bài nộp và thống kê theo lớp, bài tập. Hiển thị số bài nộp hiện hành, số học sinh thuộc phạm vi đánh giá, tỷ lệ nộp và điểm trung bình. Quy đổi điểm tự động về thang 10. Loại các bài chưa có điểm hoặc không có tổng trọng số dương khỏi trung bình.

##### FR30. Xuất bảng điểm

**Người thực hiện** · Giáo viên

- Xuất CSV hoặc XLSX theo phạm vi quyền và lớp lọc. Phân biệt chưa nộp, chưa có điểm và không được giao.

### 2.4. Quy tắc nghiệp vụ

*Bảng 2.2. Các quy tắc nghiệp vụ*

| Mã | Quy tắc |
| --- | --- |
| BR01 | Tài khoản được cấp hoặc đặt lại mật khẩu với cờ must_change_password phải đổi mật khẩu trước khi vào chức năng được bảo vệ. |
| BR02 | Kiểm tra quyền phía máy chủ. Quyền xem và quyền ghi được xét riêng. |
| BR03 | Tên lớp duy nhất trong cùng năm học. Username duy nhất toàn hệ thống. |
| BR04 | Tài khoản học sinh được thêm qua chức năng quản lý phải thuộc một lớp hợp lệ. Ở mức CSDL, class_id có thể NULL. Giáo viên được phân công nhiều lớp qua teacher_classes. |
| BR05 | Python/C++ tương ứng auto. HTML/CSS tương ứng manual. HTML mẫu chỉ lưu cho CSS. |
| BR06 | Giao bài theo lớp, không lặp cặp assignment_id và class_id. |
| BR07 | Sau khi có bài nộp, không đổi ngôn ngữ hoặc chế độ chấm. |
| BR08 | Học sinh chỉ nộp nếu đang được giao bài, chưa khóa, chưa quá hạn và còn lượt. |
| BR09 | Một cặp bài tập–học sinh có tối đa một bài nộp hiện hành. Lần nộp lưu theo thứ tự. |
| BR10 | Cờ is_visible xác định test công khai, độc lập với nhãn test. |
| BR11 | Mỗi test AC nhận trọng số của test. Trạng thái khác nhận 0 điểm. |
| BR12 | Điểm thủ công ưu tiên hơn điểm tự động. Bài auto dùng thang tổng test, bài manual dùng thang 10. |
| BR13 | Nộp lại lưu kết quả và nhận xét cũ vào lịch sử, xóa điểm thủ công của lần cũ. |
| BR14 | Hủy giao lớp không xóa bài nộp đã có. Học sinh không còn được giao không thể nộp tiếp. |
| BR15 | Chấm lại sử dụng bộ test hiện tại, áp dụng cho bài nộp hiện hành, không tăng lượt. |
| BR16 | Xóa học sinh hoặc bài tập là xóa vật lý. Khóa bài không xóa kết quả. |
| BR17 | Quản trị viên gốc quản lý tài khoản giáo viên. Không tự vô hiệu hóa, tự thu hồi quyền hoặc tự đặt lại mật khẩu qua trang quản lý. Không cấp quyền quản trị cho tài khoản bị vô hiệu hóa. |
| BR18 | Không xóa lớp khi còn người dùng thuộc lớp. Chuyển lớp phải kiểm tra quyền trên lớp hiện tại và lớp đích. |
| BR19 | Giao bài đang mở kiểm tra quyền ghi lớp đích và quyền xem bài. Không đồng nghĩa quyền sửa nội dung bài. |
| BR20 | Chạy thử không tăng lượt nộp. Giới hạn 10 lần/60 giây theo học sinh. Giao diện hiện chỉ cho chạy thử khi còn lượt. Máy chủ chưa kiểm tra điều kiện hết lượt. |
| BR21 | Bộ chấm không chấm bài tự động nếu thiếu test hoặc tệp kiểm thử không đọc được. Bài đã giao không tự bị ẩn khi chưa có test. |
| BR22 | Thay đổi bộ test cần chấm lại các bài đã nộp để điểm tương ứng với tiêu chí mới. Chấm lại không xóa điểm thủ công. |
| BR23 | Mỗi cặp tệp nhập ZIP phải có cùng tên gốc, đủ .inp và .out, tên hợp lệ và không trùng. Nếu ghi lỗi, hoàn tác bản ghi và dọn tệp mới. |

### 2.5. Yêu cầu phi chức năng

Các tiêu chí dưới đây là điều kiện xác minh chất lượng. Không biểu thị kết quả nghiệm thu đã đạt.

*Bảng 2.3. Yêu cầu chất lượng và tiêu chí kiểm tra*

| Mã / thuộc tính | Tiêu chí xác minh |
| --- | --- |
| NFR01 – Xác thực | Không tạo phiên cho tài khoản sai mật khẩu hoặc bị vô hiệu hóa. Lưu mật khẩu dạng băm. Đổi mã phiên sau đăng nhập. |
| NFR02 – Phân quyền | Yêu cầu xem dữ liệu trái quyền phải bị từ chối. Yêu cầu thay đổi trái quyền phải bị từ chối và không làm thay đổi dữ liệu. Kiểm tra trạng thái và quyền ở máy chủ. |
| NFR03 – Toàn vẹn | Tạo/sửa bài và liên kết lớp phải thành công cùng nhau hoặc rollback. Nhập ZIP lỗi phải dọn tệp mới. Kiểm tra thêm xóa tệp, xóa dữ liệu và chấm lại để xác minh tính nhất quán. |
| NFR04 – Giới hạn tài nguyên | Giới hạn thời gian 1–30 giây, bộ nhớ 32–1024 MB mỗi test và output tối đa 1 MiB được cấu hình tại bộ chấm. Xác minh bằng các chương trình vượt giới hạn trên môi trường hỗ trợ. Đây không phải ngưỡng tải đồng thời của website. |
| NFR05 – Tính dễ sử dụng | Các màn hình theo vai trò có điều hướng nhất quán. Biểu mẫu báo lỗi/thành công và xác nhận thao tác xóa. Xác minh bằng các tác vụ tạo bài, nộp bài và truy xuất kết quả. |
| NFR06 – Khả năng triển khai | Cài schema trên CSDL trống, khởi tạo tài khoản quản trị, cấu hình PDO và môi trường chấm theo mục 5.3. Kiểm tra mở ứng dụng, đăng nhập, chạy thử và chấm bài trên môi trường hỗ trợ. |
| NFR07 – Khả năng kiểm thử | Các hàm tiện ích độc lập có thể chạy bằng PHPUnit. Nghiệp vụ phụ thuộc CSDL cần kiểm thử tích hợp có dữ liệu xác định. |
| NFR08 – Tương thích dữ liệu | Lưu và đọc đúng tiếng Việt trong tài khoản, đề bài, CSV và kết quả xuất. Xác minh tệp UTF-8, dữ liệu có dấu và định dạng CSV/XLSX. |
| NFR09 – Bảo trì | Tách cấu hình kết nối, cấu hình chấm, xác thực dùng chung và các phân hệ. Kiểm tra vị trí cấu hình và khả năng chạy bộ kiểm thử khi cài lại. |

Giới hạn thực thi ở NFR04 không phải chỉ tiêu chịu tải website. Đánh giá thời gian phản hồi, số người dùng đồng thời và mức độ dễ sử dụng trên môi trường triển khai cần thực hiện riêng. Chưa xác lập ngưỡng định lượng.

## CHƯƠNG 3. THIẾT KẾ HỆ THỐNG

### 3.1. Kiến trúc và tổ chức thành phần

Ứng dụng sử dụng mô hình máy khách – máy chủ (client–server). Trình duyệt hiển thị và tiếp nhận tương tác. PHP xử lý xác thực, nghiệp vụ và truy cập dữ liệu. Mã nguồn được tổ chức theo phân hệ chức năng. Trong Hình 3.1, các đường nối biểu thị quan hệ trao đổi dữ liệu hoặc gọi xử lý, không biểu thị thứ tự thực hiện.

![Hình 3.1. Kiến trúc logic của ứng dụng](anh/kien-truc.png)

*Hình 3.1. Kiến trúc logic của ứng dụng*

- `teacher/` và `student/` chứa các trang theo vai trò.
- `includes/` xử lý phiên, quyền, giao diện dùng chung và xem trước HTML/CSS.
- `config/` quản lý kết nối và môi trường chấm.
- `judge/` kiểm tra, thực thi mã, đối chiếu đầu ra và ghi kết quả.
- `tests/` chứa bộ kiểm thử. `SQL/` chứa các tệp cài đặt, dữ liệu mẫu, nâng cấp và kiểm tra.

Cơ chế xử lý phía máy chủ được sử dụng để kiểm tra quyền và duy trì tính nhất quán, không phụ thuộc vào JavaScript trên trình duyệt. MySQL lưu dữ liệu có cấu trúc và các quan hệ. Tệp input/output được lưu riêng để thuận tiện đưa dữ liệu vào tiến trình chấm. Việc tách bộ chấm thành nhóm mô-đun riêng giúp phân biệt nghiệp vụ web với chuẩn bị, thực thi và so sánh chương trình, nhưng bộ chấm vẫn là thành phần của ứng dụng, không phải một dịch vụ độc lập.

### 3.2. Sơ đồ ERD và quan hệ dữ liệu

Cơ sở dữ liệu chamdiem gồm 10 bảng và 15 khóa ngoại. Lược đồ thiết kế sử dụng SQL/CBTD_P2-01_fresh_install.sql trong gói cuối kỳ, tương thích danh sách trạng thái chấm có OLE. Danh mục bảng và mô hình quan hệ trình bày dưới đây căn cứ vào lược đồ này.

Theo quy ước Min–Max, cặp (min,max) đặt cạnh một bảng biểu thị số lần một bản ghi của chính bảng đó tham gia quan hệ đang xét. N biểu thị nhiều. PK là khóa chính, FK là khóa ngoại. Các đường nối không biểu thị hướng xử lý. Đường có cầu vượt không tạo điểm nối. Mã R01–R15 tương ứng từng khóa ngoại tại Bảng 3.2, giúp xác định chính xác quan hệ trong sơ đồ tổng thể. Các thuộc tính đầy đủ được trình bày tại mục 3.3.

![Hình 3.2. Sơ đồ ERD tổng thể của cơ sở dữ liệu chamdiem](anh/erd.png)

*Hình 3.2. Sơ đồ ERD tổng thể của cơ sở dữ liệu chamdiem*

*Bảng 3.1. Danh mục các bảng trong cơ sở dữ liệu*

| Tên bảng | Chức năng |
| --- | --- |
| classes | Lưu thông tin lớp học. |
| users | Lưu tài khoản và thông tin người dùng. |
| teacher_classes | Lưu quan hệ phân công giáo viên theo lớp. |
| assignments | Lưu nội dung và cấu hình bài tập. |
| assignment_classes | Lưu quan hệ giao bài tập theo lớp. |
| testcases | Lưu thông tin bộ dữ liệu kiểm thử và trọng số. |
| submissions | Lưu bài nộp hiện hành của học sinh. |
| submission_results | Lưu kết quả chấm theo từng test case. |
| submission_history | Lưu lịch sử các lần nộp bài. |
| manual_grades | Lưu điểm và nhận xét của giáo viên. |

#### 3.2.1. Quan hệ tài khoản và lớp

![Hình 3.3. Quan hệ tài khoản, lớp và phân công giáo viên](anh/nguoi-dung.png)

*Hình 3.3. Quan hệ tài khoản, lớp và phân công giáo viên*

Một bản ghi users có thể không thuộc lớp hoặc thuộc tối đa một lớp vì users.class_id cho phép NULL. Một lớp có thể có từ không đến nhiều người dùng. Đây là lực lượng theo lược đồ vật lý. Chức năng thêm học sinh yêu cầu lớp hợp lệ. Hai khóa ngoại của teacher_classes đều bắt buộc. Khóa chính ghép (teacher_id, class_id) ngăn phân công trùng. Ứng dụng kiểm tra vai trò giáo viên khi phân công.

#### 3.2.2. Quan hệ bài tập và lớp

![Hình 3.4. Quan hệ bài tập, lớp và bộ dữ liệu kiểm thử](anh/bai-tap.png)

*Hình 3.4. Quan hệ bài tập, lớp và bộ dữ liệu kiểm thử*

Mỗi bài có đúng một người tạo. Bài tập và lớp liên kết nhiều–nhiều qua assignment_classes, với khóa chính ghép (assignment_id, class_id). Bài chấm tự động có thể có nhiều test. Lược đồ cho phép bài chưa có test hoặc không còn lớp được giao. Quy tắc tạo bài yêu cầu ít nhất một lớp hợp lệ được kiểm soát ở tầng ứng dụng.

#### 3.2.3. Quan hệ bài nộp

![Hình 3.5. Quan hệ bài nộp với bài tập và học sinh](anh/bai-nop.png)

*Hình 3.5. Quan hệ bài nộp với bài tập và học sinh*

Mỗi bài nộp tham chiếu một bài tập và một người dùng. Ràng buộc UNIQUE (assignment_id, student_id) giới hạn một bản ghi hiện hành cho mỗi cặp. Lần nộp lại cập nhật bản ghi này.

#### 3.2.4. Quan hệ kết quả và lịch sử

![Hình 3.6. Quan hệ kết quả theo test và lịch sử bài nộp](anh/ket-qua.png)

*Hình 3.6. Quan hệ kết quả theo test và lịch sử bài nộp*

Mỗi kết quả tham chiếu một bài nộp và một test. CSDL chưa có ràng buộc duy nhất cho cặp (submission_id, testcase_id), cũng chưa bảo đảm hai bản ghi này cùng thuộc một bài tập. Bộ chấm thay thế kết quả hiện hành theo bài nộp. Mỗi dòng lịch sử tham chiếu một bài nộp. UNIQUE (submission_id, attempt_no) phân biệt các lần nộp. Hai trường assignment_id và student_id không có khóa ngoại riêng. PHP ghi giá trị theo bài nộp gốc.

#### 3.2.5. Quan hệ điểm thủ công

![Hình 3.7. Quan hệ điểm thủ công với bài tập và người dùng](anh/diem-thu-cong.png)

*Hình 3.7. Quan hệ điểm thủ công với bài tập và người dùng*

Bảng manual_grades có hai quan hệ độc lập với users. Trường student_id xác định người nhận điểm, graded_by xác định người chấm. Cặp (assignment_id, student_id) là duy nhất. Điểm liên kết với bài nộp thông qua cặp này, không có khóa ngoại trực tiếp đến submissions.

### 3.3. Từ điển dữ liệu

Kiểu dữ liệu và ràng buộc căn cứ vào câu lệnh CREATE TABLE của lược đồ. PK là khóa chính. FK là khóa ngoại. UNIQUE quy định tính duy nhất. NOT NULL yêu cầu có giá trị. Các khóa ghép và hành vi xóa được trình bày riêng.

#### 3.3.1. Bảng classes

| Tên trường | Kiểu dữ liệu | Ý nghĩa và ràng buộc |
| --- | --- | --- |
| id | INT | Mã lớp. PK. AUTO_INCREMENT |
| name | VARCHAR(100) | Tên lớp. NOT NULL |
| school_year | VARCHAR(20) | Năm học. NOT NULL |
| created_at | TIMESTAMP | Thời điểm tạo. Mặc định thời điểm hiện tại |
| **Ràng buộc** | Cấp bảng | UNIQUE (name, school_year). |

#### 3.3.2. Bảng users

| Tên trường | Kiểu dữ liệu | Ý nghĩa và ràng buộc |
| --- | --- | --- |
| id | INT | Mã tài khoản. PK. AUTO_INCREMENT |
| username | VARCHAR(50) | Tên đăng nhập. NOT NULL. UNIQUE |
| password | VARCHAR(255) | Giá trị băm mật khẩu. NOT NULL |
| fullname | VARCHAR(100) | Họ và tên. NOT NULL |
| role | ENUM | Vai trò · teacher, student. NOT NULL |
| class_id | INT | Lớp hiện tại. FK, cho phép NULL |
| must_change_password | TINYINT(1) | Yêu cầu đổi mật khẩu · 1 = bắt buộc, 0 = không. NOT NULL. Mặc định 0 |
| is_admin | TINYINT(1) | Quyền quản trị · 1 = có quyền, 0 = không. NOT NULL. Mặc định 0 |
| is_active | TINYINT(1) | Trạng thái tài khoản · 1 = hoạt động, 0 = vô hiệu hóa. NOT NULL. Mặc định 1 |
| created_at | TIMESTAMP | Thời điểm tạo. Mặc định thời điểm hiện tại |
| **Ràng buộc** | Cấp bảng | UNIQUE (username). |

#### 3.3.3. Bảng assignments

| Tên trường | Kiểu dữ liệu | Ý nghĩa và ràng buộc |
| --- | --- | --- |
| id | INT | Mã bài tập. PK. AUTO_INCREMENT |
| title | VARCHAR(200) | Tiêu đề. NOT NULL |
| description | TEXT | Nội dung đề. Cho phép NULL |
| html_template | MEDIUMTEXT | HTML mẫu của bài CSS. Cho phép NULL |
| language | ENUM | Ngôn ngữ · python, cpp, html, css. NOT NULL, Mặc định 'python' |
| grading_mode | ENUM | Chế độ chấm · auto, manual. NOT NULL, Mặc định 'auto' |
| deadline | DATETIME | Hạn nộp. NOT NULL |
| time_limit | INT | Giới hạn giây/test. NOT NULL, Mặc định 5 |
| memory_limit | INT | Giới hạn MB/test. NOT NULL, Mặc định 256 |
| max_attempts | INT | Số lượt tối đa. NOT NULL, Mặc định 3 |
| is_locked | TINYINT(1) | Trạng thái bài · 1 = khóa, 0 = chưa khóa. NOT NULL. Mặc định 0 |
| created_by | INT | Người tạo. FK. NOT NULL |
| created_at | TIMESTAMP | Thời điểm tạo. Mặc định thời điểm hiện tại |
| Khóa ngoại created_by tham chiếu users.id. | Khóa ngoại created_by tham chiếu users.id. | Khóa ngoại created_by tham chiếu users.id. |

#### 3.3.4. Bảng testcases

| Tên trường | Kiểu dữ liệu | Ý nghĩa và ràng buộc |
| --- | --- | --- |
| id | INT | Mã test. PK. AUTO_INCREMENT |
| assignment_id | INT | Bài tập. FK. NOT NULL |
| input_file | VARCHAR(255) | Đường dẫn input. NOT NULL |
| output_file | VARCHAR(255) | Đường dẫn output. NOT NULL |
| label | ENUM | Nhãn phân loại · sample, normal, corner, boundary, subtask1, subtask2, subtask3. NOT NULL, Mặc định 'normal' |
| points | DECIMAL(5,2) | Trọng số. NOT NULL, Mặc định 1 |
| is_visible | TINYINT(1) | Công khai test · 1 = công khai, 0 = ẩn. NOT NULL. Mặc định 0 |
| Khóa ngoại assignment_id tham chiếu assignments.id. | Khóa ngoại assignment_id tham chiếu assignments.id. | Khóa ngoại assignment_id tham chiếu assignments.id. |

#### 3.3.5. Bảng submissions

| Tên trường | Kiểu dữ liệu | Ý nghĩa và ràng buộc |
| --- | --- | --- |
| id | INT | Mã bài nộp. PK. AUTO_INCREMENT |
| assignment_id | INT | Bài tập. FK. NOT NULL |
| student_id | INT | Học sinh. FK. NOT NULL |
| source_code | MEDIUMTEXT | Mã nguồn hiện tại. Cho phép NULL |
| file_path | VARCHAR(255) | Đường dẫn bài nộp cũ. Cho phép NULL |
| attempts | INT | Số lần đã nộp. NOT NULL, Mặc định 1 |
| submitted_at | TIMESTAMP | Thời điểm nộp/cập nhật. Mặc định thời điểm hiện tại, cập nhật dấu thời gian khi sửa |
| **Ràng buộc** | Cấp bảng | UNIQUE (assignment_id, student_id). |

#### 3.3.6. Bảng submission_results

| Tên trường | Kiểu dữ liệu | Ý nghĩa và ràng buộc |
| --- | --- | --- |
| id | INT | Mã kết quả. PK. AUTO_INCREMENT |
| submission_id | INT | Bài nộp. FK. NOT NULL |
| testcase_id | INT | Test được chấm. FK. NOT NULL |
| status | ENUM | Trạng thái chấm · AC, WA, TLE, RE, CE, MLE, OLE. NOT NULL |
| actual_output | MEDIUMTEXT | Kết quả đầu ra thực tế. Cho phép NULL |
| earned_points | DECIMAL(5,2) | Điểm đạt của test. Mặc định 0 |
| judged_at | TIMESTAMP | Thời điểm chấm. Mặc định thời điểm hiện tại |
| **Ràng buộc** | Cấp bảng | INDEX (submission_id). Chưa có UNIQUE (submission_id, testcase_id). |

#### 3.3.7. Bảng manual_grades

| Tên trường | Kiểu dữ liệu | Ý nghĩa và ràng buộc |
| --- | --- | --- |
| id | INT | Mã điểm. PK. AUTO_INCREMENT |
| assignment_id | INT | Bài tập. FK. NOT NULL |
| student_id | INT | Học sinh. FK. NOT NULL |
| score | DECIMAL(5,2) | Điểm thủ công. NOT NULL |
| comment | TEXT | Nhận xét. Cho phép NULL |
| graded_by | INT | Người chấm. FK. NOT NULL |
| graded_at | TIMESTAMP | Thời điểm ghi ban đầu. Mặc định thời điểm hiện tại |
| **Ràng buộc** | Cấp bảng | UNIQUE (assignment_id, student_id). |

#### 3.3.8. Bảng assignment_classes

| Tên trường | Kiểu dữ liệu | Ý nghĩa và ràng buộc |
| --- | --- | --- |
| assignment_id | INT | Bài tập. PK, FK. NOT NULL |
| class_id | INT | Lớp nhận bài. PK, FK. NOT NULL |
| **Ràng buộc** | Cấp bảng | PK (assignment_id, class_id). INDEX (class_id). |

#### 3.3.9. Bảng submission_history

| Tên trường | Kiểu dữ liệu | Ý nghĩa và ràng buộc |
| --- | --- | --- |
| id | INT | Mã lịch sử. PK. AUTO_INCREMENT |
| submission_id | INT | Bài nộp gốc. FK. NOT NULL |
| assignment_id | INT | Mã bài tập (bản sao). NOT NULL |
| student_id | INT | Mã học sinh (bản sao). NOT NULL |
| attempt_no | INT | Thứ tự lần nộp. NOT NULL |
| source_code | MEDIUMTEXT | Mã nguồn lần nộp. Cho phép NULL |
| auto_score | DECIMAL(6,2) | Điểm tự động lưu lại. Cho phép NULL |
| max_score | DECIMAL(6,2) | Tổng điểm test lưu lại. Cho phép NULL |
| summary | VARCHAR(100) | Tóm tắt trạng thái. Cho phép NULL |
| manual_score | DECIMAL(5,2) | Điểm thủ công lưu lại. Cho phép NULL |
| manual_comment | TEXT | Nhận xét lưu lại. Cho phép NULL |
| submitted_at | TIMESTAMP | Thời điểm lần nộp. Mặc định thời điểm hiện tại |
| **Ràng buộc** | Cấp bảng | UNIQUE (submission_id, attempt_no). INDEX (assignment_id, student_id). |

#### 3.3.10. Bảng teacher_classes

| Tên trường | Kiểu dữ liệu | Ý nghĩa và ràng buộc |
| --- | --- | --- |
| teacher_id | INT | Giáo viên. PK, FK. NOT NULL |
| class_id | INT | Lớp phụ trách. PK, FK. NOT NULL |
| **Ràng buộc** | Cấp bảng | PK (teacher_id, class_id). INDEX (class_id). |

### 3.4. Ràng buộc và quyết định thiết kế dữ liệu

*Bảng 3.2. Ràng buộc khóa ngoại*

| Khóa ngoại | Tham chiếu | Khi xóa bản ghi cha |
| --- | --- | --- |
| R01. Users.class_id | classes.id | SET NULL |
| R02. Assignments.created_by | users.id | RESTRICT / NO ACTION |
| R03. Testcases.assignment_id | assignments.id | CASCADE |
| R04. Submissions.assignment_id | assignments.id | CASCADE |
| R05. Submissions.student_id | users.id | CASCADE |
| R06. Submission_results.submission_id | submissions.id | CASCADE |
| R07. Submission_results.testcase_id | testcases.id | CASCADE |
| R08. Manual_grades.assignment_id | assignments.id | CASCADE |
| R09. Manual_grades.student_id | users.id | CASCADE |
| R10. Manual_grades.graded_by | users.id | RESTRICT / NO ACTION |
| R11. Assignment_classes.assignment_id | assignments.id | CASCADE |
| R12. Assignment_classes.class_id | classes.id | CASCADE |
| R13. Submission_history.submission_id | submissions.id | CASCADE |
| R14. Teacher_classes.teacher_id | users.id | CASCADE |
| R15. Teacher_classes.class_id | classes.id | CASCADE |

Tách bảng lớp và người dùng tránh lưu lặp tên lớp. Hai bảng nối biểu diễn quan hệ nhiều–nhiều, không lưu danh sách mã trong một ô. Tách bài nộp hiện hành, kết quả từng test và lịch sử nhằm đáp ứng truy vấn điểm hiện tại và xem lại quá trình nộp.

Khóa ngoại bảo đảm bản ghi tham chiếu tồn tại nhưng không tự xác nhận vai trò, quyền chấm, test thuộc đúng bài tập của bài nộp hoặc tính nhất quán của các trường bản sao trong lịch sử. Cụ thể, submission_results chưa có UNIQUE (submission_id, testcase_id). Chương trình thay kết quả hiện hành theo bài nộp. Hai thuộc tính assignment_id và student_id trong submission_history được lấy từ bài nộp gốc khi lưu lịch sử. Những bất biến này được xử lý tại tầng ứng dụng và cần được xác minh bằng kiểm thử tích hợp. Việc tách bảng không đủ để kết luận toàn bộ lược đồ đạt chuẩn 3NF.

### 3.5. Thiết kế giao diện

#### 3.5.1. Nguyên tắc thiết kế

- Tổ chức thanh điều hướng theo vai trò. Các trang cùng nhóm dùng chung bố cục, tên chức năng và kiểu biểu mẫu. Menu quản lý giáo viên chỉ xuất hiện đối với tài khoản quản trị.
- Danh sách dùng bảng và bộ lọc. Thao tác thêm, sửa hoặc nộp bài dùng biểu mẫu. Thông báo thành công hoặc lỗi giúp người dùng biết trạng thái xử lý. Thao tác xóa cần xác nhận.
- Màn hình thực hành kết hợp đề bài, mã nguồn và phản hồi. HTML/CSS có khung xem trước. Kiểm tra quyền và dữ liệu được thực hiện lại tại máy chủ, không dựa vào việc ẩn nút.

#### 3.5.2. Sơ đồ điều hướng

![Hình 3.8. Sơ đồ điều hướng giao diện](anh/dieu-huong.png)

*Hình 3.8. Sơ đồ điều hướng giao diện*

#### 3.5.3. Danh mục màn hình

*Bảng 3.3. Danh mục màn hình*

| Màn hình / đối tượng | Nội dung và thao tác chính |
| --- | --- |
| Đăng nhập, đổi mật khẩu / mọi tài khoản | Xác thực. Đổi mật khẩu khi bắt buộc. Chuyển đến trang chủ theo vai trò. |
| Trang chủ / giáo viên, quản trị | Số liệu theo quyền, bài sắp hết hạn, bài chờ chấm và lối vào các phân hệ. |
| Quản lý giáo viên / quản trị | Xem danh sách, trạng thái và lớp phân công. Chỉ quản trị viên gốc được thay đổi tài khoản hoặc phân công. |
| Quản lý lớp / giáo viên, quản trị | Danh sách lớp, học sinh, biểu mẫu quản lý và nhập CSV. Quyền ghi theo phạm vi. |
| Quản lý bài tập / giáo viên, quản trị | Tạo, sửa, giao lớp, khóa bài. Quản lý test và nhập ZIP theo quyền. |
| Xem bài nộp / giáo viên, quản trị | Lọc bài nộp. Xem mã nguồn, kết quả, lịch sử. Chấm điểm và chấm lại khi đủ quyền. |
| Thống kê báo cáo / giáo viên, quản trị | Chọn lớp, xem tỷ lệ nộp và điểm. Xuất CSV/XLSX. |
| Trang chủ, bài tập của tôi / học sinh | Xem bài được giao, đọc đề, viết hoặc tải mã nguồn, chạy thử, xem trước và nộp. |
| Kết quả / học sinh | Tra cứu điểm, phản hồi và lịch sử nộp cá nhân. |

### 3.6. Thiết kế bảo mật

Thiết kế bảo mật gồm xác thực, kiểm soát truy cập, bảo vệ dữ liệu và giảm rủi ro khi thực thi chương trình. Kiểm tra được đặt phía máy chủ. Các thao tác ghi thành công thường dùng Post/Redirect/Get để hạn chế gửi lại biểu mẫu khi tải lại trang.

- Mật khẩu được băm bằng password_hash() và đối chiếu bằng password_verify(). Cờ hoạt động và dấu vết băm mật khẩu được kiểm tra lại tại các trang được bảo vệ.
- Các biểu mẫu POST được bảo vệ bằng mã chống giả mạo yêu cầu (CSRF). Truy vấn dữ liệu sử dụng PDO, tham số hoặc danh sách ID đã chuyển thành số nguyên.
- Hệ thống xử lý nội dung hiển thị theo ngữ cảnh. Hệ thống dùng htmlspecialchars đối với văn bản, DOMPurify tại phần đề Markdown của học sinh, iframe sandbox và CSP khi xem trước HTML/CSS. Phần xem trước Markdown của giáo viên sử dụng marked.parse() và innerHTML, chưa có cùng bước làm sạch như phía học sinh.
- Tệp test được quản lý qua đường dẫn lưu trong CSDL và kiểm tra quyền. Thư mục uploads có cấu hình .htaccess khi Apache áp dụng.

Các lớp kiểm tra mã nguồn và giới hạn tiến trình của bộ chấm giảm rủi ro thực thi, nhưng chưa tạo môi trường cách ly hoàn chỉnh cho mã không tin cậy. Cần triển khai cách ly phù hợp trước khi cho phép người dùng Internet thực thi mã tùy ý.

## CHƯƠNG 4. THIẾT KẾ XỬ LÝ NGHIỆP VỤ

Các mô tả dưới đây trình bày đầu vào, luồng thành công, nhánh từ chối và dữ liệu đầu ra của những nghiệp vụ chính. Mỗi nghiệp vụ có phạm vi riêng. Không coi tất cả là một chuỗi bắt buộc.

### 4.1. Xác thực và phân quyền

Đăng nhập và quản lý phiên (FR01–FR03). Đầu vào gồm tên đăng nhập, mật khẩu và phiên hiện tại. Điều kiện áp dụng là tài khoản tồn tại, đang hoạt động, thông tin xác thực hợp lệ.

- Kiểm tra CSRF, trạng thái khóa tạm theo phiên và dữ liệu đầu vào. Truy vấn users, xác minh mật khẩu và trạng thái hoạt động.
- Nếu đúng mật khẩu và tài khoản hoạt động, đổi mã phiên, lưu định danh và dấu vết mật khẩu. Điều hướng theo trạng thái yêu cầu đổi mật khẩu và vai trò. Nếu xác thực sai, tăng bộ đếm. Đạt ngưỡng thì khóa tạm phiên. Thiếu thông tin hoặc tài khoản vô hiệu hóa có mật khẩu đúng không được tính vào bộ đếm sai.
- Trang được bảo vệ kiểm tra lại tài khoản và trạng thái. Đăng xuất hủy phiên hiện tại. Khi đặt lại mật khẩu, các phiên dùng dấu vết mật khẩu cũ bị vô hiệu tại lần truy cập được bảo vệ tiếp theo. Khi tự đổi mật khẩu, hệ thống làm mới phiên hiện tại và vô hiệu các phiên còn dùng dấu vết cũ. Tài khoản bị vô hiệu hóa hoặc quyền đã thay đổi được kiểm tra lại tại các yêu cầu được bảo vệ. Không dựa vào quyền cũ trong phiên.

### 4.2. Quản lý người dùng và lớp học

Tạo và phân công giáo viên (FR04–FR06). Đầu vào gồm thông tin tài khoản, quyền và danh sách lớp. Điều kiện áp dụng là chỉ quản trị viên gốc được thực hiện thao tác ghi. Đầu ra gồm tài khoản và quan hệ phân công hoặc thông báo lỗi.

- Kiểm tra định dạng username, họ tên, tên trùng và danh sách lớp tồn tại. Băm mật khẩu khởi tạo, lưu users và teacher_classes trong transaction. Lỗi thì rollback.
- Cập nhật phân công bằng xóa liên kết cũ và thêm liên kết mới trong cùng giao dịch. Vô hiệu hóa giáo viên thay cho xóa để giữ liên kết với bài tập và điểm. Khi cấp hoặc thu hồi quyền, kiểm tra trạng thái và các quy tắc BR17. Thao tác trái quyền không được cập nhật.

Quản lý lớp, học sinh (FR07–FR11). Đầu vào gồm tên lớp, năm học, thông tin học sinh và lớp đích. Kiểm tra quyền ghi và tính hợp lệ của đối tượng. Khi chuyển lớp kiểm tra cả lớp hiện tại và lớp đích. Đầu ra gồm dữ liệu lớp/tài khoản được cập nhật hoặc yêu cầu bị từ chối.

- Tạo lớp kiểm tra trùng tên–năm học. Giáo viên thường được gán phân công sau tạo. Xóa lớp từ chối nếu còn người dùng thuộc lớp. Việc tạo lớp và gán người tạo hiện chưa được gói chung trong một giao dịch. Cần kiểm thử trường hợp ghi phân công thất bại.
- Thêm, sửa, chuyển lớp, đặt lại mật khẩu và xóa học sinh theo quyền. Chuyển lớp thay class_id. Bài nộp cũ giữ nguyên, quyền nộp tiếp căn cứ lớp mới. Đặt lại mật khẩu không xóa bài. Xóa tài khoản xóa dữ liệu phụ thuộc theo khóa ngoại.

Nhập CSV (FR12). Nhập theo từng dòng, không phải transaction cho toàn bộ tệp.

- Kiểm tra tệp tối đa 2 MiB, giới hạn đọc theo IMPORT_MAX_ROWS = 2.000 và một dòng dành cho tiêu đề. Kiểm tra UTF-8, tên đăng nhập, họ tên, tên lớp, năm học, trùng tên đăng nhập và quyền ghi lớp. Nếu thiếu năm học, tìm lớp cùng tên có năm học mới nhất trong phạm vi. Nếu không tìm thấy trong phạm vi nhưng đã có lớp tương ứng ngoài phạm vi thì từ chối. Khi tạo lớp mới mà không cung cấp năm học, hệ thống chọn năm học hiện tại theo mốc tháng 8.
- Ghi tài khoản hợp lệ. Bỏ qua dòng trùng, báo dòng lỗi. Kết quả gồm số thành công, bỏ qua và lỗi.

### 4.3. Quản lý và giao bài tập

Tạo bài và giao lớp (FR13). Đầu vào gồm tiêu đề, đề, ngôn ngữ, chế độ chấm, HTML mẫu (đối với CSS), hạn nộp, giới hạn và lớp nhận. Đầu ra gồm bài tập và liên kết lớp hoặc thông báo lỗi.

- Kiểm tra quyền, CSRF. Chuẩn hóa ID lớp và giá trị số. Kiểm tra tiêu đề, hạn nộp phân tích được, lớp tồn tại và cặp ngôn ngữ/chế độ.
- Bắt đầu transaction. INSERT assignments, lấy ID vừa tạo, INSERT các cặp vào assignment_classes.
- Nếu ghi thất bại, rollback và báo lỗi. Nếu thành công, commit, chuyển về danh sách. Bài auto được nhắc thêm test. Học sinh có thể thấy bài sau khi giao, không phụ thuộc bước thêm test.

Cập nhật, khóa, xóa và giao bài đang mở (FR14–FR17). Kiểm tra quyền theo từng thao tác. Khi có bài nộp, giữ nguyên ngôn ngữ và chế độ chấm. Cập nhật thông tin và liên kết lớp trong giao dịch. Khóa và hạn nộp là hai điều kiện độc lập. Giao bài đang mở chỉ bổ sung liên kết dựa trên quyền ghi lớp đích và quyền xem bài. Khác với quyền sửa nội dung bài. Xóa bài loại bỏ dữ liệu phụ thuộc và tệp liên quan. Thứ tự xóa tệp trước bản ghi tạo rủi ro thiếu nhất quán nếu thao tác CSDL thất bại.

Thiết lập test (FR18–FR19). Đầu vào là tệp input/output hoặc ZIP, nhãn, trọng số và trạng thái công khai. Điều kiện áp dụng là bài chấm tự động và người thao tác đủ quyền. Đầu ra là các bản ghi test, tệp dữ liệu hoặc thông báo từ chối.

- Khi thêm từng test, hệ thống kiểm tra định dạng input .inp/.txt, output .out/.txt, mỗi tệp tối đa 1 MiB. Trọng số 0–100. Tên tệp do máy chủ sinh. Nếu ghi CSDL thất bại, dọn tệp mới. Thêm và sửa riêng hiện ép kiểu điểm trước khi kiểm tra miền. Nhập ZIP còn kiểm tra dữ liệu số hữu hạn.
- Tệp ZIP được nhập có kích thước tối đa 16 MiB, chứa 1–100 cặp .inp/.out cùng tên ở thư mục gốc, mỗi tệp tối đa 1 MiB và tổng dữ liệu giải nén tối đa 32 MiB. Kiểm tra danh sách trước khi ghi, đọc từng tệp, tạo tên mới, ghi trong transaction. Lỗi thì rollback và dọn tệp đã tạo.
- Chỉnh nhãn, trọng số hoặc cờ công khai và xóa test theo quyền. Sau khi thay đổi bộ test, giáo viên được nhắc chấm lại các bài đã nộp.

### 4.4. Thực hành và nộp bài

Tiếp nhận (FR20). Đầu vào gồm phiên học sinh và mã bài cần xem. Truy vấn assignment_classes theo class_id hiện tại. Khi mở chi tiết kiểm tra lại quyền. Bài không được giao và chưa từng nộp bị từ chối. Nếu không còn được giao nhưng có bài nộp cũ, cho xem lại, không cho nộp thêm.

Chạy thử và xem trước (FR21–FR22). JavaScript gửi yêu cầu POST tới run_sample.php. Máy chủ kiểm tra quyền, ngôn ngữ, hạn nộp, trạng thái khóa, kích thước mã nguồn và dữ liệu nhập. Giới hạn 10 lần/60 giây và không cho chạy đồng thời theo ID học sinh. Kết quả JSON không thay đổi submissions. Test công khai phải có is_visible = 1, dữ liệu tự nhập không có đáp án đối chiếu. HTML/CSS được xem trước trong iframe. Giao diện ẩn chạy thử khi hết lượt nộp, nhưng endpoint hiện chưa kiểm tra điều kiện này. Cần thống nhất quy tắc giữa hai tầng.

Nộp bài (FR23). Đầu vào gồm mã bài, mã nguồn hoặc tệp. Kiểm tra còn được giao, còn hạn, chưa khóa và còn lượt. Mã nguồn không rỗng, không vượt 200 KiB. Kiểm tra phần mở rộng theo FR23 và ưu tiên nội dung tệp nếu đã chọn. Nếu không hợp lệ, không ghi bài. Đầu ra gồm bài nộp hiện hành, lịch sử và kết quả hoặc thông báo lỗi.

- Lần đầu, hệ thống ghi submissions với attempts = 1 và một dòng submission_history. Khóa duy nhất ngăn hai bản ghi hiện hành trùng cặp.
- Khi nộp lại, lệnh UPDATE có điều kiện attempts bằng giá trị đã đọc và nhỏ hơn max_attempts. Nếu không cập nhật được thì từ chối. Lưu kết quả/nhận xét lần cũ, thêm dòng lịch sử mới, xóa điểm thủ công cũ.
- Commit thay đổi lưu bài trước khi gọi bộ chấm. Bài manual chờ giáo viên đánh giá. Bài auto gọi judge_submission(). Khi chấm lỗi, bài đã lưu vẫn được giữ và hệ thống báo cần chấm lại. Kết quả tự động trước đó có thể còn tồn tại vì việc thay kết quả diễn ra trong giao dịch chấm. Không được coi điểm cũ là kết quả đã xác minh của lần nộp mới.

### 4.5. Chấm điểm và quản lý kết quả

Chấm tự động (FR24). Đầu vào là mã bài nộp, cấu hình bài và các test. Điều kiện là quyền kích hoạt hợp lệ, bài chấm tự động và dữ liệu test tồn tại. Đầu ra là kết quả từng test, tổng điểm và phản hồi lỗi nếu không chấm được.

1. Đọc bài nộp, xác định ngôn ngữ và kiểm tra bộ test/đường dẫn dữ liệu.

2. Chuẩn bị thư mục tạm. Kiểm tra mã Python hoặc lọc và biên dịch C++. Lỗi chuẩn bị được phân loại CE.

3. Mở giao dịch chấm, khóa bản ghi bằng SELECT ... FOR UPDATE. So sánh số lượt, mã nguồn và đường dẫn với dữ liệu đã đọc. Nếu bài nộp thay đổi thì hủy lượt chấm. Nếu không thì xóa kết quả hiện hành và bắt đầu ghi bộ kết quả mới.

4. Chạy chương trình cho từng test với input, giới hạn thời gian/bộ nhớ/output. Thu stdout, stderr và trạng thái.

5. Đối chiếu output bằng outputs_match(). Mỗi test AC nhận trọng số, trạng thái khác nhận 0. Ghi kết quả từng test, tính tổng và cập nhật lịch sử của lần nộp. Nếu chương trình bị lỗi chuẩn bị, các test được ghi CE. Không thực thi chương trình đó.

6. Commit khi xử lý hoàn tất. Ngoại lệ của giao dịch dẫn đến rollback. Dọn thư mục tạm trong finally. Nhánh cập nhật lịch sử hiện bắt riêng ngoại lệ, nên cần xác minh lịch sử cùng kết quả hiện hành trước khi kết luận lượt chấm hoàn chỉnh.

*Bảng 4.1. Trạng thái của bộ chấm*

| Mã | Ý nghĩa |
| --- | --- |
| AC | Kết quả được chấp nhận |
| WA | Output không khớp đáp án |
| CE | Lỗi chuẩn bị/cú pháp/biên dịch hoặc bị bộ lọc từ chối |
| RE | Lỗi khi thực thi |
| TLE | Vượt giới hạn thời gian |
| MLE | Vượt giới hạn bộ nhớ |
| OLE | Vượt giới hạn output |

Trước khi so sánh đầu ra, hệ thống chuẩn hóa xuống dòng, khoảng trắng cuối dòng và dòng rỗng cuối. Nếu chuỗi chưa khớp, so sánh token theo thứ tự. Token số được chấp nhận khi sai số tuyệt đối không vượt 10⁻⁵. Cơ chế này không phù hợp mọi đề bắt buộc định dạng tuyệt đối và không chứng minh đúng trên mọi input.

Chấm thủ công và chấm lại (FR25–FR27). Kiểm tra quyền ghi điểm theo bài nộp. Giáo viên xem mã nguồn hoặc sản phẩm, nhập điểm và nhận xét. Bài chấm thủ công dùng thang 10. Điểm ghi đè của bài tự động dùng thang tổng trọng số test (giới hạn nhập thay thế là 100 nếu tổng không dương). Thêm hoặc cập nhật một dòng điểm cho mỗi cặp bài tập và học sinh. Chấm lại dùng mã hiện tại, không tăng lượt. Giữ điểm thủ công. Lịch sử chỉ dùng xem lại.

### 4.6. Thống kê và xuất bảng điểm

Đầu vào là phạm vi quyền, lớp và bài tập được chọn. Hệ thống truy xuất bài nộp hiện hành, điểm và các liên kết giao bài. Đầu ra là số liệu tổng hợp và tệp xuất. Trường hợp không có dữ liệu phù hợp hiển thị trạng thái chưa có số liệu, không coi là điểm 0.

Điểm tự động là tổng earned_points của các test đã chấm. Điểm được sử dụng ưu tiên manual_grades.score nếu có, ngược lại lấy tổng điểm tự động. Với bài auto, quy đổi về thang 10 bằng công thức dưới đây khi tổng trọng số test hiện tại dương.

Điểm thang 10 = Điểm sử dụng × 10 / Tổng trọng số test

Bài manual sử dụng điểm thủ công trên thang 10. Bài chưa có điểm hoặc bài tự động có tổng trọng số không dương không được đưa vào tập tính điểm trung bình. Sau khi thay đổi bộ test, cần chấm lại để đồng bộ tử số với mẫu số. Việc chấm lại giữ điểm thủ công đã ghi đè.

- Số bài đã nộp được tính theo số bản ghi submissions hiện hành trong phạm vi lọc, không cộng các lần nộp lại. Mẫu số từng bài gồm học sinh thuộc lớp được giao trong phạm vi báo cáo và học sinh đã nộp nhưng lớp hiện tại không còn được giao. Tỷ lệ nộp bằng số đã nộp chia mẫu số, nhân 100%, làm tròn đến số nguyên khi hiển thị. Mẫu số bằng 0 thì hiển thị dấu gạch ngang.
- Điểm trung bình bằng tổng các điểm quy đổi hợp lệ chia số bài nộp có điểm hợp lệ. Điểm cao nhất và thấp nhất tính trên cùng tập điểm đó. Không có điểm hợp lệ thì hiển thị chưa có số liệu. Thống kê theo lớp căn cứ lớp hiện tại của học sinh.
- Xuất CSV/XLSX dùng cùng dữ liệu điểm quy đổi. Lọc theo lớp và quyền. Tệp xuất để trống nếu được giao nhưng chưa nộp. Ghi Chưa chấm nếu đã nộp mà chưa có điểm. Ghi Không giao nếu không được giao và chưa nộp. CSV có xử lý giá trị văn bản có thể bị hiểu là công thức.

## CHƯƠNG 5. XÁC MINH THIẾT KẾ

### 5.1. Truy vết yêu cầu và hiện thực

*Bảng 5.1. Truy vết yêu cầu, quy tắc, thiết kế và kiểm thử*

| FR / BR | Thiết kế (mục) | Tệp hiện thực | Kiểm tra |
| --- | --- | --- | --- |
| FR01–03 BR01, 02 | 4.1. Xác thực, phiên | login.php. Change_password.php. Logout.php. Includes/auth.php | KT01 |
| FR04–06 BR02, 17 | 4.2. Giáo viên, phân công | teacher/teachers.php | KT02 |
| FR07–12 BR02–04, 18 | 4.2. Lớp, học sinh, CSV | teacher/classes.php. Teacher/students.php. Teacher/import.php | KT03 |
| FR13–17 BR02, 05–07, 14, 16, 19 | 4.3. Bài tập và giao lớp | teacher/assignments.php. Teacher/classes.php | KT04 |
| FR18–19 BR02, 10, 22, 23 | 4.3. Test và ZIP | teacher/testcases.php | KT05 |
| FR20–23 BR05, 08–10, 13, 14, 20 | 4.4. Nhận bài, nộp bài | student/assignments.php. Student/view_assignment.php. Student/run_sample.php. Includes/preview.php | KT06 |
| FR24 BR11, 21 | 4.5. Chấm tự động | judge/judge.php. Judge/utils.php. Config/judge_config.php | KT07 |
| FR25–27 BR02, 12, 13, 15, 22 | 4.5. Điểm, chấm lại, lịch sử | teacher/view_submission.php. Teacher/assignment_submissions.php. Student/view_assignment.php. Student/results.php | KT08 |
| FR28–30 BR02, 09, 12, 14 | 4.6. Thống kê, xuất điểm | teacher/dashboard.php. Student/dashboard.php. Teacher/submissions.php. Teacher/reports.php. Teacher/export_grades.php | KT09 |

### 5.2. Phạm vi kiểm thử và tiêu chí nghiệm thu

Bộ kiểm thử trình bày tập trung vào hàm `outputs_match()` trong `judge/utils.php`. Lớp `OutputsMatchTest` có một phương thức dùng bộ cung cấp dữ liệu, chạy 52 ca. Hai lớp bổ sung `UtilsTest` và `JudgeConfigTest` kiểm tra các tiện ích và giới hạn cấu hình. Khi chạy cả ba lớp, PHPUnit 11.5 thực thi 110 ca. Xem [hướng dẫn và kết quả](KIEM_THU.md).

Bảng 5.2 liệt kê các tình huống cần nghiệm thu. Xem kết quả đã xác minh và phạm vi còn lại trong [hồ sơ kiểm thử](KIEM_THU.md).

*Bảng 5.2. Nhóm kiểm thử tích hợp cần xác minh*

| Mã / FR | Tình huống | Kết quả mong đợi |
| --- | --- | --- |
| KT01 / FR01–03 | Đăng nhập đúng/sai, tài khoản vô hiệu hóa. Đổi mật khẩu, đăng xuất. | Chỉ phiên hợp lệ được truy cập. Phiên dùng dấu vết mật khẩu cũ bị từ chối. |
| KT02 / FR04–06 | Tạo giáo viên trùng. Lớp không tồn tại. Thay đổi quyền trái phép. Cấp quyền cho tài khoản vô hiệu hóa. | Từ chối yêu cầu sai. Giao dịch tài khoản và phân công không lưu dở. |
| KT03 / FR07–12 | Trùng lớp–năm học. Xóa lớp còn học sinh. CSV sai UTF-8, trùng, trái quyền. Lỗi phân công. | Không xóa lớp còn người dùng. Phân loại đúng dòng CSV. Không tạo lớp hoặc phân công dở. |
| KT04 / FR13–17 | Giao hai lớp. Cặp ngôn ngữ sai. Hạn sai. Lớp trái quyền. Đổi ngôn ngữ sau nộp. Giao lại, xóa bài. | Không lưu dữ liệu sai. Lưu đúng liên kết, không trùng. Bảo toàn dữ liệu khi giao dịch lỗi. |
| KT05 / FR18–19 | Điểm test sai. ZIP thiếu cặp, quá giới hạn. Tổng điểm 0 hoặc vượt miền. Lỗi ghi. | Điểm hữu hạn, tổng phù hợp miền lưu trữ. Không quy đổi khi mẫu số 0. Rollback và dọn tệp mới. |
| KT06 / FR20–23 | Sai lớp. Khóa, hết hạn/lượt. Tệp sai đuôi, quá 200 KiB. Nộp đồng thời. Chấm lỗi. | Từ chối nộp sai. Quy tắc chạy thử nhất quán. Giữ lịch sử, không gán điểm cũ cho mã mới. |
| KT07 / FR24 | Đúng/sai output. Lỗi cú pháp/thực thi. Vượt giờ, bộ nhớ, output. Thiếu test. Lỗi ghi lịch sử. | Trạng thái và điểm đúng. Thiếu test hoặc lỗi ghi không được báo chấm hoàn chỉnh. |
| KT08 / FR25–27 | Sửa điểm trái quyền. Chấm lại. Nộp lại sau ghi đè. | Từ chối trái quyền. Chấm lại không tăng lượt. Giữ lịch sử cũ. |
| KT09 / FR28–30 | Bài đạt 8/10. Chưa có điểm. Hủy giao sau nộp. Lọc lớp. CSV/XLSX. | Điểm, mẫu số tỷ lệ, phạm vi lọc và tệp xuất đúng với dữ liệu. |

### 5.3. Điều kiện triển khai

Bản triển khai cần đáp ứng các điều kiện sau.

- Bản trình diễn dùng PHP 8.2 trở lên, Apache, PDO MySQL, mbstring, ZipArchive và MySQL hoặc MariaDB. Xem [các bước cài mới](CAI_DAT.md).
- Python từ 3.8, g++ và quyền tạo tiến trình, đọc/ghi tệp test và thư mục tạm. Composer và PHP từ 8.2 để chạy PHPUnit 11.5. Xác minh khả năng vận hành bộ chấm trên môi trường triển khai.
- Tách thông tin xác thực CSDL khỏi gói công khai. Thay mật khẩu mẫu, giới hạn quyền thực thi và bảo vệ thư mục dữ liệu.
- Xác minh môi trường cách ly và giới hạn tài nguyên trước khi cho phép thực thi mã không tin cậy trên Internet.
- Cài đặt, khởi tạo và chạy kiểm thử được hướng dẫn trong Release Notes và hồ sơ Unit Test.

Các tiêu chí cần đánh giá thêm trên môi trường triển khai gồm biên thời gian nộp, giới hạn tài nguyên, đồng bộ sau khi đổi bộ test, tình huống chấm lỗi, ghi lịch sử và dọn tệp.

## KẾT LUẬN

Tài liệu xác định yêu cầu, quyền hạn, kiến trúc, mô hình dữ liệu, giao diện và xử lý của toàn bộ hệ thống Chấm điểm Tin học. Thiết kế giao bài theo lớp, tách bài nộp hiện hành với lịch sử, phân biệt điểm tự động và thủ công tạo cơ sở quản lý bài thực hành. Ma trận truy vết liên kết yêu cầu với mã nguồn và tiêu chí nghiệm thu. Mức đáp ứng được xác nhận bằng hồ sơ kiểm thử.

## TÀI LIỆU ĐỐI CHIẾU

- [Mã nguồn dự án](../README.md) gồm ứng dụng PHP, công cụ Python và bộ kiểm thử.
- [Lược đồ cài mới và dữ liệu mẫu](../SQL/CBTD_CO_SO_DU_LIEU_TONG_HOP.sql) cùng [các lựa chọn SQL](../SQL/CBTD_SQL_README.md).
- Video Trang chủ – Chấm điểm Tin học, ngày 12/12/2026.
- [Cài đặt](CAI_DAT.md) và [giao diện](GIAO_DIEN_1.md).
