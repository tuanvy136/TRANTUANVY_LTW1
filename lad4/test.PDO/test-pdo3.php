<?php

function getPdoConnection(): PDO
{
    $host = '127.0.0.1';
    $dbName = 'student_db.sqlite'; // Đổi theo tên database MySQL của bạn
    $charset = 'utf8mb4';
    $dsn = "mysql:host={$host};dbname={$dbName};charset={$charset}";

    $username = 'root';
    $password = '';

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    return new PDO($dsn, $username, $password, $options);
}