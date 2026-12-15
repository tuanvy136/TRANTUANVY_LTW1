<?php

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../models/Student.php";

class studentDAO
{
    private mysqli $conn;

    public function __construct()
    {
        $database = new database();
        $this->conn = $database->getConnection();
    }

    /**
     * Lấy danh sách sinh viên
     * @return student[]
     */
    public function getAll(): array
    {
        $students = [];
        $sql = "SELECT id, studentcode, fullname, phone, gender, created_at FROM students ORDER BY id DESC";
        $result = $this->conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $student = new student(
                    $row['studentcode'],
                    $row['fullname'],
                    $row['phone'],
                    $row['gender']
                );
                $student->id = (int) $row['id'];
                $student->createdAt = $row['created_at'];

                $students[] = $student;
            }
        }

        return $students;
    }
    public function getById(int $id): ?student
    {
        $sql = "SELECT * FROM students WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if (!$row) {
            return null;
        }

        $student = new student(
            $row["studentcode"],
            $row["fullname"],
            $row["phone"],
            $row["gender"]
        );
        $student->id = (int) $row["id"];
        $student->createdAt = $row["created_at"];

        return $student;
    }
}
