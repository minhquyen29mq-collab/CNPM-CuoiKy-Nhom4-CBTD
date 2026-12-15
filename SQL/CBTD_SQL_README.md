# Chọn tệp SQL

[Quay về hướng dẫn cài đặt](../docs/CAI_DAT.md)

**Cài mới để trình diễn** — Chỉ nhập [CBTD_CO_SO_DU_LIEU_TONG_HOP.sql](CBTD_CO_SO_DU_LIEU_TONG_HOP.sql) một lần khi chưa có CSDL tên `chamdiem`. Trong bản GitHub, [chamdiem.sql](../chamdiem.sql) ở gốc là bản sao cùng nội dung để giữ đường dẫn quen thuộc. Không nhập cả hai.

| Tệp khác | Khi nào cần |
|---|---|
| [CBTD_04_verify_readonly.sql](CBTD_04_verify_readonly.sql) | Xem bảng, các cột quan trọng và số bản ghi. Tệp chỉ đọc dữ liệu. |
| [CBTD_P2-01_fresh_install.sql](CBTD_P2-01_fresh_install.sql) | Lựa chọn thay thế cho máy trống khi cần tạo riêng cấu trúc có OLE. Chưa có tài khoản đăng nhập mẫu. |
| [CBTD_02_seed_demo.sql](CBTD_02_seed_demo.sql) | Chỉ thêm dữ liệu mẫu vào cấu trúc tương thích chưa có dữ liệu. Tệp tổng hợp đã có phần này. |
| [CBTD_01_fresh_install.sql](CBTD_01_fresh_install.sql) | Phiên bản cấu trúc cũ, thiếu trạng thái OLE. Giữ để đối chiếu. |
| [CBTD_03_migration_structure_safe.sql](CBTD_03_migration_structure_safe.sql) | Nâng cấp một số cột và bảng của phiên bản cũ. Cần so cấu trúc trước vì tệp không bao quát mọi phiên bản. |
| [CBTD_P2-01_migration_OLE.sql](CBTD_P2-01_migration_OLE.sql) | Bổ sung OLE khi cột trạng thái của bản cũ còn thiếu và lược đồ tương thích. |

**Đang có dữ liệu** — Xuất bản sao lưu, lưu kèm `uploads/testcases` và thử trên bản sao biệt lập trước khi thay đổi. Các tệp có thể chỉ định `USE chamdiem`. Kiểm tra đúng máy chủ và tên CSDL. Không chạy đồng loạt các tệp trong thư mục này.

**Dữ liệu sau cài mới** — 10 bảng InnoDB, 15 khóa ngoại, 2 lớp, 3 tài khoản, 2 phân công, chưa có đề và bài nộp. Dùng [hướng dẫn bài tổng hai số](../README.md#bai-mau) để tạo đề đầu tiên.
