<?php
require_once __DIR__ . '/models/Student.php';
require_once __DIR__ . '/config/database.php';

$keyword = isset($_GET['q']) ? trim((string)$_GET['q']) : '';
/** @var Student[] $students */
$students = [];
$errorMessage = null;
$pdo = null;

try {
    $pdo = getPdoConnection();

    if ($keyword !== '') {
        $sql = 'SELECT id, studentcode, fullname, phone, gender, created_at
                FROM students
                WHERE fullname LIKE :name
                ORDER BY id ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => '%' . $keyword . '%',
        ]);
    } else {
        $sql = 'SELECT id, studentcode, fullname, phone, gender, created_at
                FROM students
                ORDER BY id ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
    }

    $rows = $stmt->fetchAll();

    // Chuyển kết quả truy vấn thành mảng các đối tượng Student
    foreach ($rows as $row) {
        $students[] = new Student($row);
    }
} catch (PDOException $e) {
    $errorMessage = 'Lỗi truy vấn cơ sở dữ liệu: ' . $e->getMessage();
} finally {
    // Đóng kết nối PDO
    $stmt = null;
    $pdo = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-4">
<div class="container" style="max-width: 900px;">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h4 class="fw-bold mb-3">DANH SÁCH SINH VIÊN</h4>

            <form method="GET" action="" class="row g-2 mb-3">
                <div class="col">
                    <input
                        type="text"
                        name="q"
                        class="form-control"
                        placeholder="Nhập họ tên cần tìm..."
                        value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>"
                    >
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary px-4">Tìm kiếm</button>
                </div>
            </form>

            <?php if ($errorMessage !== null): ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-2">
                    <?php if ($keyword !== ''): ?>
                        Tìm thấy <?= count($students) ?> sinh viên
                    <?php else: ?>
                        Tổng cộng <?= count($students) ?> sinh viên
                    <?php endif; ?>
                </p>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 70px;">STT</th>
                                <th style="width: 120px;">Mã SV</th>
                                <th>Họ tên</th>
                                <th style="width: 160px;">Điện thoại</th>
                                <th style="width: 120px;">Giới tính</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($students)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Không tìm thấy sinh viên phù hợp.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($students as $index => $student): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= htmlspecialchars($student->studentcode, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($student->fullname, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($student->phone ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($student->gender, ENT_QUOTES, 'UTF-8') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>