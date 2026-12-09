<?php
require __DIR__ . "/includes/hearders.php";
require_once __DIR__ . "/classes/student.php";

$students = [
    new student("SV001", "Nguyễn Văn An", "Nam", 2005, 9.5, 9.0, 7.5, "CNTT1"),
    new student("SV002", "Trần Thị Bích", "Nữ", 2004, 5.5, 9.0, 9.2, "CNTT1"),
    new student("SV003", "Lê Văn Cường", "Nam", 2005, 4.5, 8.0, 8.5, "CNTT2"),
    new student("SV004", "Phạm Thị Dung", "Nữ", 2006, 6.5, 7.0, 6.0, "KTPM1"),
    new student("SV005", "Hoàng Minh Đăng", "Nam", 2004, 5.0, 5.5, 4.5, "CNTT2"),
    new student("SV006", "Vũ Thu Giang", "Nữ", 2005, 8.0, 8.2, 8.1, "HTTT1"),
    new student("SV007", "Đặng Quốc Huy", "Nam", 2003, 9.0, 8.8, 9.2, "CNTT1"),
    new student("SV008", "Nguyễn Thị Huyền Trang", "Nữ", 2007, 8.0, 6.5, 7.5, "CNTT"),
    new student("SV009", "Ngô Thành Nam", "Nam", 2005, 4.0, 5.0, 4.5, "HTTT1"),
    new student("SV010", "Phung Thi My Duyen", "Nữ", 2004, 8.8, 8.6, 8.7, "CNTT2"),
    new student("SV011", "Tran Tuan Vy", "Nam", 2006, 9.0, 5.8, 6.2, "KTPM1"),
];
?>
<main class="container my-5">
    <section class="mb-4">
        <h2 class="h4 mb-3">Danh sách sinh viên</h2>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle mb-0 bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>Mã SV</th>
                        <th>Họ và tên</th>
                        <th>Giới tính</th>
                        <th>Năm sinh</th>
                        <th>Tuổi</th>
                        <th class="text-end">Điểm HTML</th>
                        <th class="text-end">Điểm CSS</th>
                        <th class="text-end">Điểm PHP</th>
                        <th class="text-end">Tổng điểm</th>
                        <th>Xếp loại</th>
                        <th>Học bổng</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <?php $student->showInfo(); ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>