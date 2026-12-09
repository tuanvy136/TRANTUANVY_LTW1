### 1. Mục đích và lợi ích của Function
- Gom nhóm code thực hiện một nhiệm vụ cụ thể thành khối độc lập.
- Tránh lặp code (DRY), dễ đọc, dễ bảo trì và tái sử dụng.

### 2. Các loại Function đã sử dụng
- Hàm có sẵn của PHP: `number_format()`, `htmlspecialchars()`, `isset()`, `empty()`.
- Hàm tự định nghĩa:
  - Có `return`: `formatPrice()`, `getTotalQuantity()`, `getTotalPrice()`.
  - Không có `return`: `showProductTable()`.

### 3. Phân biệt Parameter và Argument
- Parameter (Tham số):** Biến khai báo khi định nghĩa hàm 
(vd: `$price`, `$currency`, `$decimals` trong `formatPrice($price, $currency = 'đ', $decimals = 0)`).
- Argument (Đối số):** Giá trị truyền vào khi gọi hàm 
(vd: `$accessories`, `'VNĐ'`, `2` trong `showProductTable($accessories, 'VNĐ', 2)`).

### 4. Hàm sử dụng tham số mặc định
- `formatPrice($price, $currency = 'đ', $decimals = 0)`
- `showProductTable($products, $currency = 'đ', $decimals = 0)`

### 5. Phân biệt `return` và `echo`
- **`return`:** Trả giá trị về nơi gọi hàm để gán biến/tính toán tiếp và kết thúc hàm ngay tại đó.
- **`echo`:** In trực tiếp chuỗi/HTML ra màn hình, không trả giá trị để gán biến.

### 6. Lợi ích của việc tổ chức hàm dùng chung trong file riêng (`functions/common.php`)
- Tách logic xử lý khỏi giao diện (`index.php`), code gọn và dễ quản lý.
- Dễ nhúng (`require_once`) và tái sử dụng cho nhiều trang trong dự án.




### 1. Khi nào nên dùng Function, khi nào nên dùng Class và Object trong PHP
- **Function:** Phù hợp khi viết các hàm xử lý độc lập, đơn giản, ít trạng thái đi kèm (như định dạng tiền tệ, tính tổng).
- **Class và Object:** Phù hợp khi mô hình hóa đối tượng có nhiều thuộc tính và hành vi gắn liền với nhau (như `Student`, `Product`, `Order`) để dễ quản lý dữ liệu và mở rộng.

### 2. Ý nghĩa của từ khóa `$this` trong lớp
- `$this` đại diện cho **chính đối tượng hiện tại** đang gọi phương thức hoặc truy cập thuộc tính của lớp.

### 3. Ý nghĩa của toán tử mũi tên (`->`)
- Toán tử `->` dùng để **truy cập thuộc tính hoặc gọi phương thức** của một đối tượng (`$object->property`, `$object->method()`).

### 4. Lợi ích của việc tái sử dụng phương thức (Method Reuse) trong OOP
- Tránh viết lặp lại cùng một logic ở nhiều nơi (ví dụ `getAverage()` được tái sử dụng cho `getRank()` và `getScholarship()`).
- Dễ sửa lỗi và cập nhật: khi chỉnh sửa logic trong một phương thức, các chỗ gọi phương thức đó đều tự động cập nhật theo.




### Phân biệt cách thức truyền dữ liệu của GET và POST
- GET: Gửi dữ liệu kèm theo tham số trên URL (`?key=value`), đọc qua `$_GET`.
- POST: Gửi dữ liệu ẩn trong phần thân của HTTP request (Request Body), không hiển thị trên thanh địa chỉ URL, đọc qua `$_POST`.

### Vị trí dữ liệu được truyền
- GET: Truyền qua **URL (Query String)**.
- POST: Truyền qua **Request Body**.

### Các trường hợp nên sử dụng GET và POST
- Nên dùng GET: Tìm kiếm, lọc dữ liệu, phân trang, chia sẻ đường dẫn có tham số và không chứa dữ liệu nhạy cảm.
- Nên dùng POST: Gửi form đăng nhập/đăng ký, tạo/cập nhật dữ liệu, gửi thông tin nhạy cảm hoặc dữ liệu có kích thước lớn.




### Phân biệt cách thức truyền dữ liệu của GET và POST
- GET: Truyền dữ liệu qua tham số trên URL (`?key=value`), truy xuất bằng `$_GET`.
- POST: Truyền dữ liệu trong phần thân HTTP Request (Request Body), không hiển thị trên URL, truy xuất bằng `$_POST`.

### Vị trí dữ liệu được truyền
- GET: URL (Query String).
- POST: Request Body.

### Các trường hợp nên sử dụng GET và POST
- Nên dùng GET: Tìm kiếm, lọc dữ liệu, phân trang, liên kết có thể chia sẻ hoặc bookmark.
- Nên dùng POST: Gửi dữ liệu nhạy cảm (mật khẩu, thông tin cá nhân), thêm/sửa/xóa dữ liệu, gửi dữ liệu lớn.