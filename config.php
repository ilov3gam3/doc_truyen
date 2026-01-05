<?php
// config.php - chứa thông tin kết nối DB
$host = 'mysql-a943150-tranquangminh050802-8c52.g.aivencloud.com';
$user = 'avnadmin';
$password = 'AVNS_aKeOgaBsPidcv6PHRUx';
$dbname = 'defaultdb';
$port = 24719;

$conn = new mysqli($host, $user, $password, $dbname, $port);
$conn->set_charset("utf8");

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

