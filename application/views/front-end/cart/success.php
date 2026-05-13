<!DOCTYPE html>
<html lang="vi">
<?php $this->load->view('includes/head_v2')?>
<body style="background-color: #000">
<?php $this->load->view('includes/header_v2')?>
<link rel="stylesheet" href="/assets/css/home.css" />
 <style>
    .checkout-wrapper {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        padding:40px;
        background: #fff;
        color: #333;
        justify-content: center;
    }

.checkout-left {
  flex: 1;
  min-width: 300px;
}

.checkout-right {
  flex: 1;
  min-width: 300px;
}
.container-2 {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px; /* padding nhỏ cho mobile */
}
.section {
  background: #f8f9fb;
  padding: 20px 24px;
  border-radius: 12px;
  margin-bottom: 24px;
}

.section h2 {
  margin-bottom: 20px;
  font-size: 18px;
    font-weight: bold;
}

.input {
  width: 100%;
  padding: 12px 14px;
  margin-bottom: 16px;
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: 14px;
}

.row {
  display: flex;
  gap: 16px;
}

.input.half {
  flex: 1;
}

.checkbox {
  font-size: 14px;
}

.checkbox a {
  color: #1e88e5;
  text-decoration: underline;
}

.buttons {
  display: flex;
  gap: 16px;
  margin-top: 10px;
}

.btn {
  padding: 12px 20px;
  border: none;
  border-radius: 8px;
  font-size: 15px;
  cursor: pointer;
}

.btn-back {
  background: #fff;
  border: 1px solid #90a4ae;
  color: #37474f;
}

.btn-primary {
  background: #7f9cf5;
  color: white;
}

.order-summary h2 {
  margin-bottom: 20px;
  font-size: 18px;
}

.product {
  display: flex;
  gap: 16px;
  align-items: center;
  margin-bottom: 16px;
}

.product img {
  width: 64px;
  height: 64px;
  object-fit: cover;
  border-radius: 8px;
}

.details {
  flex: 1;
}

.price {
  font-weight: bold;
}

.discount-code {
  display: flex;
  margin: 20px 0;
}

.discount-code input {
  flex: 1;
  padding: 10px 12px;
  border: 1px solid #ccc;
  border-radius: 8px 0 0 8px;
}

.btn-apply {
  background: #ff9800;
  color: white;
  padding: 10px 18px;
  border: none;
  border-radius: 0 8px 8px 0;
  cursor: pointer;
}

.summary-row {
  display: flex;
  justify-content: space-between;
  margin-bottom: 10px;
  font-size: 14px;
}

.summary-total {
  display: flex;
  justify-content: space-between;
  font-size: 16px;
  font-weight: bold;
  margin-top: 16px;
}
/* .checkout-steps {
  display: flex;
  justify-content: space-between;
  margin-bottom: 40px;
  font-weight: 500;
  margin-top: 100px;
} */

.checkout-steps .step {
  color: #888;
}

.checkout-steps .step.active {
  color: #ff9800;
  border-bottom: 2px solid #ff9800;
  padding-bottom: 5px;
}
.list-info-item p {
    float: left;
    color: #000000;
    font-size: 1rem;
    font-weight: bold;
    margin-right: 10px;
}
.checkout-wrapper p {
    font-size: 30px;
    font-weight: bold;
    text-align: center;
    display: flex;
    justify-content: center;
    color: green;
    margin: 0;
}
.success-icon {
    font-size: 48px;
    color: green;
    text-align: center;
    margin-bottom: 20px;
}
 </style>   
    <main id="main-content">
    <div class="container-2">
        <nav class="checkout-steps" aria-label="Bước thanh toán">
            <ol style="display: flex; justify-content: space-between; margin-bottom: 40px; font-weight: 500; margin-top: 100px; list-style: none; padding: 0;">
                <li class="step">1. Giỏ hàng</li>
                <li class="step">2. Chi tiết thanh toán</li>
                <li class="step">3. Xác nhận thông tin</li>
                <li class="step active" aria-current="step">4. Hoàn thành đơn hàng</li>
            </ol>
        </nav>
        <article class="checkout-wrapper">
            <div class="success-icon" aria-hidden="true">✓</div>
            <h1>Chúc mừng bạn đã hoàn tất đặt hàng</h1>
        </article>
    </div>
    </main>
<?php $this->load->view('includes/footer_v2')?> 
</body>
</html>