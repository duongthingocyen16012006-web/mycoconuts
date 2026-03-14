<?php
// Bật báo lỗi đầy đủ để dễ kiểm tra
error_reporting(E_ALL);
ini_set('display',1);
// Kết nối với xampp 
$sever="localhost";
$user="root";
$pass="";
$conn= new mysqLi($sever,$user,$pass);

$db=" CREATE DATABASE  IF NOT EXISTS  webcoconut";

// Chọn database để create
$conn->select_db("webcoconut");
// Tạo table cho db
$table=" CREATE TABLE IF NOT EXISTS  thongtin(
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(100),
phone VARCHAR(20),
email VARCHAR(100),
noichon VARCHAR(100),
product_name VARCHAR(255),
quantity INT,
total INT,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

?>