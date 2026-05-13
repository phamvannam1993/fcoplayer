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
    background: #1976d2;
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
.list-info-item dt {
    float: left;
    color: #000000;
    font-size: 1rem;
    font-weight: bold;
    margin-right: 10px;
}
.list-info-item dd {
    margin: 0;
    color: #000000;
    font-size: 1rem;
}
.list-info {
    margin: 0;
    padding: 0;
}
.summary-details dt {
    font-weight: normal;
}
.summary-details dd {
    margin: 0;
}
.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border-width: 0;
}
@media only screen and (max-width: 600px) {
  .btn {
    font-size: 12px;
  }
  .discount-code input {
    max-width: 160px;
  }
}
 </style>
<main id="main-content">
    <div class="container-2">
        <nav class="checkout-steps" aria-label="Bước thanh toán">
            <ol style="display: flex; justify-content: space-between; list-style: none; padding: 0; margin: 0;">
                <li class="step">1. Giỏ hàng</li>
                <li class="step">2. Chi tiết thanh toán</li>
                <li class="step active" aria-current="step">3. Xác nhận thông tin</li>
                <li class="step">4. Hoàn thành đơn hàng</li>
            </ol>
        </nav>
        <div class="checkout-wrapper">
        <section class="checkout-left" aria-labelledby="contact-title">
            <div class="section contact-info">
            <h2 id="contact-title">Thông tin liên hệ</h2>
            <div class="info-form">
                    <dl class="list-info">
                        <div class="list-info-item">
                            <dt>Họ tên:</dt>
                            <dd id="names"><?=$userInfo['name']?></dd>
                        </div>
                        <div class="list-info-item">
                            <dt>Số điện thoại:</dt>
                            <dd id="phones"><?=$userInfo['phone_number']?></dd>
                        </div>
                        <div class="list-info-item">
                            <dt>Email:</dt>
                            <dd id="emails"><?=$userInfo['email']?></dd>
                        </div>
                    </dl>
                </div>
            </div>
            <div class="section agreement">
            <label class="checkbox">
                <input type="checkbox" checked disabled aria-label="Đồng ý với điều khoản"> Tôi đồng ý với <a href="/terms">Điều khoản của Nghiền FC Online</a>
            </label>
            </div>

            <div class="section buttons">
            <button type="button" class="btn btn-back" onclick="redirect('/thanh-toan-don-hang')" aria-label="Quay lại trang thanh toán">Quay lại</button>
            <button type="button" class="btn btn-primary" onclick="redirect('/hoan-thanh-don-hang')" aria-label="Hoàn tất đặt hàng">Hoàn tất đặt hàng</button>
            </div>
        </section>

        <aside class="checkout-right" aria-labelledby="order-summary-title">
            <section class="section order-summary">
            <h2 id="order-summary-title">Tóm tắt đơn hàng</h2>
            <ul style="list-style: none; padding: 0; margin: 0;">
            <?php foreach($persons as $person) { ?>
            <li class="product">
                <img src="https://cdn.fcoplayers.com/assets/images/persons/<?=$person['item']['person_id']?>.png" alt="Cầu thủ <?=$person['item']['person_name']?>" width="64" height="64" loading="lazy" />
                <div class="details">
                <div class="title"> <strong><?=$person['item']['person_name']?></strong></div>
                <div class="qty">Số lượng: <?=$person['quantity']?></div>
                </div>
                <div class="price" aria-label="Giá <?=number_format($person['item']['price']);?> đồng"><?=number_format($person['item']['price']);?>đ</div>
            </li>
            <?php } ?>
            </ul>

                        </ul>
            

            <form class="discount-code" onsubmit="return false;" role="search" aria-label="Áp dụng mã giảm giá">
                <label for="discount-input" class="sr-only">Mã giảm giá</label>
                <input type="text" id="discount-input" placeholder="Thêm mã giảm giá" aria-label="Nhập mã giảm giá">
                <button type="submit" class="btn-apply">Áp dụng</button>
            </form>

            <dl class="summary-details" style="margin: 0; padding: 0;">
                <div class="summary-row">
                    <dt>Phí vận chuyển</dt>
                    <dd><strong>Miễn phí</strong></dd>
                </div>
                <div class="summary-row">
                    <dt>Tạm tính</dt>
                    <dd><strong><?=number_format($total)?>đ</strong></dd>
                </div>
                <div class="summary-row">
                    <dt>Giảm giá</dt>
                    <dd><strong><?=number_format($discount)?>đ</strong></dd>
                </div>
                <div class="summary-total">
                    <dt>Tổng tiền</dt>
                    <dd><strong><?=number_format($total_all)?>đ</strong></dd>
                </div>
            </dl>
            </section>
        </aside>
        </div>
    </div>
</main>
<?php $this->load->view('includes/footer_v2')?>
</body>
</html>