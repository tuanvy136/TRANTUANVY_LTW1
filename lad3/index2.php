<?php
require_once __DIR__ . "/functions/common.php";

// Danh sách Laptop (tối thiểu 10 sản phẩm)
$products_C1 = [
    ["id" => "LT001", "proname" => "Dell Inspiron 15", "quantity" => 10, "price" => 16500000, "image" => "dell.jpg"],
    ["id" => "LT002", "proname" => "HP Pavilion 14", "quantity" => 8, "price" => 17200000, "image" => "hp.jpg"],
    ["id" => "LT003", "proname" => "Asus Vivobook 15", "quantity" => 12, "price" => 14900000, "image" => "asus.jpg"],
    ["id" => "LT004", "proname" => "Lenovo IdeaPad Slim 5", "quantity" => 6, "price" => 18500000, "image" => "lenovo.jpg"],
    ["id" => "LT005", "proname" => "Acer Aspire 5", "quantity" => 9, "price" => 13800000, "image" => "acer.jpg"],
    ["id" => "LT006", "proname" => "MacBook Air M2 13", "quantity" => 5, "price" => 24500000, "image" => "macbook.jpg"],
    ["id" => "LT007", "proname" => "MSI Modern 14", "quantity" => 7, "price" => 15400000, "image" => "msi.jpg"],
    ["id" => "LT008", "proname" => "Dell Latitude 3440", "quantity" => 11, "price" => 16900000, "image" => "dell3440.jpg"],
    ["id" => "LT009", "proname" => "HP Envy x360", "quantity" => 4, "price" => 22800000, "image" => "hpenvy.jpg"],
    ["id" => "LT010", "proname" => "Lenovo Legion 5", "quantity" => 3, "price" => 27900000, "image" => "legion5.jpg"],
];

// Danh sách Phụ kiện máy tính (tối thiểu 10 sản phẩm)
$products_C2 = [
    ["id" => "PK001", "proname" => "Chuột Logitech M331", "quantity" => 30, "price" => 320000, "image" => "m331.jpg"],
    ["id" => "PK002", "proname" => "Bàn phím DareU EK87", "quantity" => 20, "price" => 690000, "image" => "ek87.jpg"],
    ["id" => "PK003", "proname" => "Tai nghe HyperX Cloud Stinger 2", "quantity" => 15, "price" => 1150000, "image" => "hyperx.jpg"],
    ["id" => "PK004", "proname" => "Lót chuột Razer Gigantus V2 L", "quantity" => 40, "price" => 250000, "image" => "razerpad.jpg"],
    ["id" => "PK005", "proname" => "Hub chuyển đổi USB-C 6 trong 1", "quantity" => 18, "price" => 580000, "image" => "hub6in1.jpg"],
    ["id" => "PK006", "proname" => "Webcam Logitech C270 HD", "quantity" => 14, "price" => 750000, "image" => "c270.jpg"],
    ["id" => "PK007", "proname" => "Giá đỡ laptop nhôm gấp gọn", "quantity" => 25, "price" => 220000, "image" => "stand.jpg"],
    ["id" => "PK008", "proname" => "Ổ cứng di động SSD Kingston 1TB", "quantity" => 12, "price" => 2150000, "image" => "ssd1tb.jpg"],
    ["id" => "PK009", "proname" => "Dây cáp HDMI 2.1 dài 2m", "quantity" => 35, "price" => 160000, "image" => "hdmi.jpg"],
    ["id" => "PK010", "proname" => "Balo chống sốc laptop 15.6 inch", "quantity" => 22, "price" => 490000, "image" => "balo.jpg"],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 3 - PHP & MySQL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- main -->
    <main class="container my-5">
        <section class="mb-5">
            <?php showProductTable($products_C1, "Danh sách Loại C1"); ?>
        </section>

        <section class="mb-5">
            <?php showProductTable($products_C2, "Danh sách Loại C2"); ?>
        </section>

        <section class="mb-5">
            <h2>Lorem ipsum dolor sit amet.</h2>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquam id quasi voluptas saepe!</p>
        </section>
    </main>
</body>
</html>
```[cite: 3, 4]

---

### 2. Đối chiếu các yêu cầu trong đề Lab 3

* Nhúng file `functions/common.php` bằng `require_once __DIR__ . "/functions/common.php";` ở đầu `index.php`[cite: 4].
* Khai báo 2 mảng hai chiều `$products_C1` và `$products_C2` với đủ 10 phần tử mỗi mảng và các key `id`, `proname`, `quantity`, `price`[cite: 3, 4].
* Tạo 2 thẻ `<section class="mb-5">` trong `<main class="container my-5">` và gọi `showProductTable(...)` cho từng mảng[cite: 3, 4].
* Lưu ý nhỏ ở ảnh minh họa giao diện cuối đề: tiêu đề bảng thứ hai bị gõ nhầm thành `"Danh sách Loại C1"`, bạn nên đặt là `"Danh sách Loại C2"` như trong đoạn code ở ảnh trước đó[cite: 3, 4].

---

Bạn có cần mình viết thêm phần `header` / `footer` (như ảnh giao diện cuối trang) hoặc chỉnh sửa logic của hàm nào trong `functions/common.php` không?