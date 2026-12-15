<?php
require_once __DIR__ . "/dao/studentDAO.php";

$studentDAO = new studentDAO();
$students = $studentDAO->getAll();

require_once __DIR__ . "/includes/header.php";
?>

<main class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Danh sách sinh viên</h2>
        <a href="student_add.php" class="btn btn-primary">Thêm sinh viên</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>STT</th>
                    <th>Mã SV</th>
                    <th>Họ và tên</th>
                    <th>Điện thoại</th>
                    <th>Giới tính</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($students)): ?>
                    <?php foreach ($students as $index => $student): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($student->studentCode) ?></td>
                            <td><?= htmlspecialchars($student->fullName) ?></td>
                            <td><?= htmlspecialchars($student->phone ?? '') ?></td>
                            <td><?= htmlspecialchars($student->gender) ?></td>
                            <td>
                                <a href="student_detail.php?id=<?= $student->id ?>" class="btn btn-info btn-sm text-white">Chi tiết</a>
                                <a href="student_edit.php?id=<?= $student->id ?>" class="btn btn-warning btn-sm">Sửa</a>
                                <a href="student_delete.php?id=<?= $student->id ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Bạn có chắc muốn xóa sinh viên này?');">Xóa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">Chưa có sinh viên nào.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php
if (file_exists(__DIR__ . "/includes/footer.php")) {
    require_once __DIR__ . "/includes/footer.php";
}
?>