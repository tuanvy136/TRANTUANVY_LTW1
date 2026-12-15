<?php

class database
{
    private string $host = "localhost";
    private string $username = "root";
    private string $password = "";
    private string $database = "trantuanvy_mydb1"; // Đổi thành tên CSDL của bạn

    public function getConnection(): mysqli
    {
        $conn = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->database
        );

        if ($conn->connect_errno) {
            die("Kết nối CSDL thất bại: " . $conn->connect_error);
        }

        $conn->set_charset("utf8mb4");
        return $conn;
    }
}
