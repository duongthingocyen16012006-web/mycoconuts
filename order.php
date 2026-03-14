<style>

body{
background:#f5f5f5;
font-family:Arial;
}

.success-box{
width:400px;
margin:120px auto;
padding:30px;
background:white;
text-align:center;
border-radius:10px;
box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.success-box h2{
color:#28a745;
}

.btn-home{
display:inline-block;
margin-top:15px;
padding:10px 20px;
background:#28a745;
color:white;
text-decoration:none;
border-radius:5px;
}

</style>
<?php
include "connect.php";
$product = $_POST['product_name'];
$qty = $_POST['quantity'];
$total = $_POST['total'];
$city = $_POST['noichon'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$name = $_POST['username'];
$sql = "INSERT INTO thongtin
(username, phone, email, noichon, product_name, quantity, total)
VALUES
('$name','$phone','$email','$city','$product','$qty','$total')";

if($conn->query($sql) === TRUE){
    echo'
    <div class= "success-box">
    <h2>🎉 Đặt hàng thành công!</h2>
    <p>Cảm ơn bạn đã đặt hàng tại cửa hàng của chúng tôi.</p>
    <a href="index.html" class="btn-home">Quay về trang chủ</a>
    </div> ';

    
}else{
    echo "Lỗi: " . $conn->error;
}
?>
