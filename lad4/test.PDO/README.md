### Giống nhau

- **API thống nhất:** Dùng chung lớp `PDO`, `PDOStatement`, cơ chế prepared statements (`prepare()`, `execute()`), binding tham số (`?`, `:name`) và chế độ báo lỗi (`PDO::ERRMODE_EXCEPTION`).
- **Xử lý kết quả & transaction tương tự:** Hỗ trợ các kiểu fetch (`FETCH_ASSOC`, `FETCH_OBJ`...), `lastInsertId()`, `rowCount()`, `beginTransaction()`, `commit()`, `rollBack()`.
- **Giảm rủi ro SQL Injection:** Đều tách biệt câu lệnh SQL và dữ liệu khi dùng prepared statements.

### Khác nhau

- **DSN & cách kết nối:**
  - **MySQL:** Kết nối qua TCP/IP/socket, cần host, port, tên DB, user, password (`mysql:host=...;dbname=...;charset=utf8mb4`).
  - **SQLite:** Kết nối trực tiếp tới file cục bộ (hoặc `:memory:`), không cần user/password (`sqlite:/path/to/student_db.sqlite`).
- **Kiến trúc & triển khai:**
  - **MySQL:** Mô hình client–server, phù hợp hệ thống nhiều người dùng, ghi đồng thời cao.
  - **SQLite:** Embedded database (serverless), gọn nhẹ, dễ mang theo/test, nhưng hạn chế hơn khi ghi đồng thời lớn.
- **Cú pháp SQL & kiểu dữ liệu:**
  - **MySQL:** Khóa chính tự tăng thường dùng `AUTO_INCREMENT`, phân biệt chặt hơn về kiểu dữ liệu/charset/colation.
  - **SQLite:** Dùng `AUTOINCREMENT` (với `INTEGER PRIMARY KEY`), cơ chế dynamic typing (affinity), một số hàm ngày/giờ và ràng buộc khác biệt.
- **Quản lý thời gian & cấu hình:** `DEFAULT CURRENT_TIMESTAMP` ở MySQL thường theo timezone cấu hình server/session, còn ở SQLite mặc định là UTC dạng chuỗi `TEXT` (như cột `created_at` trong bảng `students`).
