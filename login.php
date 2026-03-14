<?php
session_start();

$conn = new mysqli("localhost","root","","webcoconut");

if($conn->connect_error){
die("Kết nối thất bại");
}

$conn->set_charset("utf8");


// LOGIN
if(isset($_POST["login"])){

$email=$_POST["email"];
$password=$_POST["password"];

$sql="SELECT * FROM users WHERE email='$email'";
$result=$conn->query($sql);

if($result->num_rows>0){

$row=$result->fetch_assoc();

if(password_verify($password,$row["password"])){

$_SESSION["user"]=$email;

header("Location: index.html");
exit();

}else{

echo "Sai mật khẩu";

}

}else{

echo "Email không tồn tại";

}

}


// REGISTER
if(isset($_POST["register"])){

$fullname=$_POST["fullname"];
$phone=$_POST["phone"];
$email=$_POST["email"];
$password=password_hash($_POST["password"],PASSWORD_DEFAULT);

$check="SELECT * FROM users WHERE email='$email'";
$result=$conn->query($check);

if($result->num_rows>0){

echo "Email đã tồn tại";

}else{

$sql="INSERT INTO users(fullname,phone,email,password)
VALUES('$fullname','$phone','$email','$password')";

if($conn->query($sql)){

echo "
<div class='success-box'>
<h2>✔ Đăng ký thành công</h2>
<a href='index.html' class='btn-home'>Quay về trang chủ</a>
</div>
";

}else{

echo "Lỗi đăng ký";

}

}

}

?>