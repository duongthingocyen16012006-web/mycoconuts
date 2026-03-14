
<?php
$sp = isset($_GET['sp']) ? $_GET['sp'] : 1;
if ($sp == '2') {
    $ten_sp = "Kẹo Dừa Hương Lá Dứa Tươi";
    $gia_sp = "135.000₫";
    $anh_sp = "kd la dua.png";
    $tong_cong = "165.000₫";

} elseif ($sp == '3') {
    $ten_sp = "Hộp Quà Cao Cấp";
    $gia_sp = "450.000₫";
    $anh_sp = "hopqua caocap.png";
    $tong_cong = "480.000₫";

} elseif ($sp == '4') {
    $ten_sp = "Kẹo Dừa Sầu Riêng";
    $gia_sp = "150.000₫";
    $anh_sp = "keoduasaurieng.png";
    $tong_cong = "180.000₫";

} elseif ($sp == '5') {
    $ten_sp = "Kẹo Dừa Cacao";
    $gia_sp = "140.000₫";
    $anh_sp = "keoduacacao.png";
    $tong_cong = "170.000₫";

} elseif ($sp == '6') {
    $ten_sp = "Kẹo Dừa Khoai Môn ";
    $gia_sp = "145.000₫";
    $anh_sp = "keoduakhoaimon.png";
    $tong_cong = "175.000₫";

} else {
    $ten_sp = "Kẹo Dừa Nguyên Bản Truyền Thống";
    $gia_sp = "125.000₫";
    $anh_sp = "kd nguyen ban.png";
    $tong_cong = "155.000₫";
}
// 1. Lấy số lượng người dùng nhập (mặc định là 1)
   $sl = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
if ($sl < 1) $sl = 1; // Đảm bảo số lượng không nhỏ hơn 1

// 2. Chuyển giá từ chuỗi "125.000₫" thành số 125000 để tính toán
    $gia_so = (int)str_replace(['.', '₫'], '', $gia_sp);

// 3. Tính tiền
    $tam_tinh = $gia_so * $sl;
   $phi_ship = 30000;
   $tong_cong_moi = $tam_tinh + $phi_ship;
?><!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh Toán | DYCoconut</title>
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="checkout.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <header>
        <div class="container nav-container">
            <a href="index.html" class="logo">DY<span>Coconut</span></a>
            <a href="index.html" class="back-link"><i class="fas fa-arrow-left"></i> Quay lại trang chủ</a>
        </div>
    </header>

    <main class="checkout-main container section-padding">
        <h1 class="checkout-title">Thông Tin Thanh Toán</h1>

        <div class="checkout-grid">
            <!-- Form Section -->
            <div class="checkout-form-container">
                    <div class="form-section">
                    <form action="order.php" method="POST">
                        <h3>Thông tin khách hàng</h3>
                        <div class="form-group">
                            <label for="checkoutName">Họ và tên</label>
                            <input type="text" id="checkoutName" name="username" placeholder="Nhập họ và tên của bạn" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="checkoutPhone">Số điện thoại</label>
                                <input type="tel" id="checkoutPhone" name="phone"placeholder="Nhập số điện thoại" required>
                            </div>
                            <div class="form-group">
                                <label for="checkoutEmail">Email</label>
                                <input type="email" id="checkoutEmail" name="email" placeholder="Nhập địa chỉ email" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3>Địa chỉ giao hàng</h3>
                        <div class="form-group">
                            <label for="checkoutAddress">Địa chỉ chi tiết</label>
                            <input type="text" id="checkoutAddress" name="diachi"placeholder="Số nhà, tên đường, phường/xã..." required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="checkoutCity">Tỉnh/Thành phố</label>
                                <select id="checkoutCity" name ="noichon"required>
                                    <option value="">Chọn Tỉnh/Thành phố</option>
                                    <option value="Bến Tre">Bến Tre</option>
                                    <option value="Hồ Chí Minh">TP. Hồ Chí Minh</option>
                                    <option value="Hà Nội">Hà Nội</option>
                                    <!-- Add more as needed -->
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="checkoutNote">Ghi chú (tùy chọn)</label>
                                <input type="text" id="checkoutNote" name="note"placeholder="Ghi chú thêm cho người giao hàng">
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3>Phương thức thanh toán</h3>
                        <div class="payment-options">
                            <label class="payment-option active">
                                <input type="radio" name="payment" value="cod" checked>
                                <div class="payment-info">
                                    <i class="fas fa-truck"></i>
                                    <span>Thanh toán khi nhận hàng (COD)</span>
                                </div>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment" value="bank">
                                <div class="payment-info">
                                    <i class="fas fa-university"></i>
                                    <span>Chuyển khoản ngân hàng</span>
                                </div>
                            </label>
                            <input type="hidden" name="product_name" value="<?php echo $ten_sp; ?>">
                            <input type="hidden" name="quantity" value="<?php echo $sl; ?>">
                            <input type="hidden" name="total" value="<?php echo $tong_cong_moi; ?>">

                            <button type="submit"  class="place-order-btn">Thanh Toán Ngay</button>  
            
                        </div>
                    </div>
                    </form>
            </div>
          

            <!-- Summary Section -->
            <div class="order-summary-container">
            <div class="summary-card">
        <h3>Chi tiết đơn hàng</h3>
            <div class="order-item">
                <img src="<?php echo $anh_sp; ?>" alt="Product">
                <div class="item-info">
                    <h4><?php echo $ten_sp; ?></h4>

                    <form method="POST" action="">
                    <p>Số lượng:</p>
                        <input type="number" name="quantity" value="<?php echo $sl; ?>" min="1" 
                        onchange="this.form.submit()" 
                           style="width: 60px; padding: 5px; border-radius: 5px; border: 1px solid #ccc;">
                </div>
                <span class="item-price"><?php echo number_format($tam_tinh, 0, ',', '.'); ?>₫</span>
            </div>
            </form>

        <div class="summary-divider"></div>

        <div class="summary-row">
            <span>Tạm tính</span>
            <span><?php echo number_format($tam_tinh, 0, ',', '.'); ?>₫</span>
        </div>
        <div class="summary-row">
            <span>Phí vận chuyển</span>
            <span>30.000₫</span>
        </div>
        <div class="summary-row total">
            <span>Tổng cộng</span>
            <span><?php echo number_format($tong_cong_moi, 0, ',', '.'); ?>₫</span>
        </div>
    </div>
</div>
    <!-- Success Modal -->
    <div class="modal-overlay" id="checkoutSuccessModal">
        <div class="modal-content text-center">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2>Đặt Hàng Thành Công!</h2>
            <p>Cảm ơn bạn đã tin tưởng DYCoconut. Chúng tôi sẽ sớm giao sản phẩm đến tay bạn.</p>
            <p>Mã đơn hàng: <strong>#DYC-2026-888</strong></p>
            <a href="index.html" class="submit-btn">Quay lại trang chủ</a>
        </div>
    </div>

    <script>

  

    

        // Payment option toggle style
        const paymentOptions = document.querySelectorAll('.payment-option');
        paymentOptions.forEach(option => {
            option.addEventListener('click', () => {
                paymentOptions.forEach(opt => opt.classList.remove('active'));
                option.classList.add('active');
            });
        });
    </script>
</body>

</html>
