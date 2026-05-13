<!DOCTYPE html>
<html lang="vi">
<?php $this->load->view('includes/head_v2')?>

<body style="background-color: #000">
  <?php $this->load->view('includes/header_v2')?>
  <link rel="stylesheet" href="/assets/css/home.css" />
  <main id="main-content">
    <style>
    body {
      color: #fff;
      /* Chữ trắng */
    }

    .cart-wrapper {
      max-width: 1200px;
      margin: 100px auto;
      padding: 0 20px;
    }

    /* .checkout-steps {
      display: flex;
      justify-content: space-between;
      margin-bottom: 40px;
      font-weight: 500;
    } */

    .checkout-steps .step {
      color: #888;
    }

    .checkout-steps .step.active {
      color: #ff9800;
      border-bottom: 2px solid #ff9800;
      padding-bottom: 5px;
    }

    .cart-content {
      display: flex;
      gap: 40px;
    }

    .cart-left {
      flex: 2;
    }

    .cart-summary {
      flex: 1;
      background: #1e1e1e;
      /* Nền xám đen */
      padding: 20px;
      border-radius: 10px;
      max-height: 400px;
    }

    .cart-item {
      display: flex;
      align-items: center;
      gap: 20px;
      border-bottom: 1px solid #333;
      padding: 20px 0;
    }

    .item-image img {
      width: 100px;
      border-radius: 6px;
    }

    .item-details {
      flex: 2;
    }

    .item-details h3 {
      margin: 0 0 6px;
      color: #fff;
    }

    .remove-item {
      color: #ff4d4f;
      text-decoration: none;
      font-size: 14px;
      background: none;
      border: none;
      cursor: pointer;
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

    .item-quantity {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .qty-btn {
      padding: 1px 10px;
      font-size: 16px;
      background: #333;
      color: #fff;
      border: 1px solid #555;
      cursor: pointer;
      margin-left: -10px;
      margin-right: -10px;
    }

    .qty-input {
      width: 40px;
      text-align: center;
      background: #1e1e1e;
      border: 1px solid #555;
      color: #fff;
    }

    .item-price,
    .item-total {
      flex: 1;
      text-align: right;
      font-weight: bold;
      color: #fff;
    }

    .continue-shopping {
      display: inline-block;
      margin-top: 20px;
      color: #4dabf7;
      text-decoration: underline;
    }

    .cart-summary h3 {
      margin-top: 0;
      color: #fff;
    }

    .summary-row {
      display: flex;
      justify-content: space-between;
      margin: 10px 0;
      color: #ccc;
    }

    .summary-total {
      display: flex;
      justify-content: space-between;
      margin-top: 20px;
      font-size: 18px;
      font-weight: bold;
      color: #fff;
    }

    .discount-code {
      display: flex;
      margin-top: 20px;
    }

    .discount-code input {
      flex: 1;
      padding: 10px;
      border: 1px solid #444;
      background: #1e1e1e;
      color: #fff;
      border-radius: 4px 0 0 4px;
    }

    .apply-btn {
      padding: 10px 20px;
      background: #ff9800;
      color: #fff;
      border: none;
      border-radius: 0 4px 4px 0;
      cursor: pointer;
    }

    .checkout-btn {
      margin-top: 20px;
      width: 100%;
      padding: 15px;
      background: #1976d2;
      color: white;
      border: none;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
    }

    @media only screen and (max-width: 600px) {
      .cart-content {
        display: block
      }

      .continue-shopping {
        display: none
      }

      .item-price,
      .item-total {
        font-size: 10px;
      }

      .discount-code input {
        max-width: 240px;
      }

      .qty-btn {
        padding: 1px 5px;
        font-size: 12px;
        margin-left: -10px;
        margin-right: -10px;
      }

      .qty-input {
        width: 30px;
      }

      .remove-item {
        font-size: 12px;
      }
    }
    </style>
    <div class="cart-wrapper">
      <nav class="checkout-steps" aria-label="Bước thanh toán">
        <ol
          style="display: flex; justify-content: space-between; margin-bottom: 40px; font-weight: 500; list-style: none; padding: 0;">
          <li class="step active" aria-current="step">1. Giỏ hàng</li>
          <li class="step">2. Chi tiết thanh toán</li>
          <li class="step">3. Xác nhận thông tin</li>
          <li class="step">4. Hoàn thành đơn hàng</li>
        </ol>
      </nav>

      <div class="cart-content">
        <section class="cart-left" aria-labelledby="cart-title">
          <h2 id="cart-title">Giỏ hàng</h2>
          <ul style="list-style: none; padding: 0; margin: 0;">
            <?php foreach($persons as $person) { ?>
            <li class="cart-item">
              <div class="item-image">
                <img src="https://cdn.fcoplayers.com/assets/images/persons/<?=$person['item']['person_id'];?>.png"
                  alt="Cầu thủ <?=$person['item']['person_name'];?>" width="100" height="100" loading="lazy">
              </div>
              <div class="item-details">
                <h3><?=$person['item']['person_name'];?></h3>
                <button type="button" class="remove-item" data-id="<?=$person['item']['person_id'];?>"
                  aria-label="Xóa <?=$person['item']['person_name'];?> khỏi giỏ hàng">❌ Bỏ chọn</button>
              </div>
              <div class="item-quantity" role="group" aria-label="Số lượng <?=$person['item']['person_name'];?>">
                <button type="button" class="qty-btn" aria-label="Giảm số lượng">-</button>
                <input type="number" value="<?=$person['quantity']?>" class="qty-input" aria-label="Số lượng" min="1">
                <button type="button" class="qty-btn" aria-label="Tăng số lượng">+</button>
              </div>
              <div class="item-price" aria-label="Giá <?=number_format($person['item']['price']);?> đồng">
                <?=number_format($person['item']['price']);?>đ</div>
              <div class="item-total"
                aria-label="Tổng <?=number_format($person['item']['price']*$person['quantity']);?> đồng">
                <?=number_format($person['item']['price']*$person['quantity']);?>đ</div>
            </li>
            <?php } ?>
          </ul>
          <a href="/" class="continue-shopping">Tiếp tục mua hàng</a>
        </section>

        <aside class="cart-summary" aria-labelledby="summary-title">
          <h3 id="summary-title">Tóm tắt đơn hàng</h3>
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
          </dl>
          <dl class="summary-total"
            style="display: flex; justify-content: space-between; font-size: 18px; font-weight: bold; margin-top: 20px; color: #fff; padding: 0;">
            <dt>Tổng tiền</dt>
            <dd style="margin: 0;"><strong><?=number_format($total_all)?>đ</strong></dd>
          </dl>

          <form class="discount-code" onsubmit="return false;" role="search" aria-label="Áp dụng mã giảm giá">
            <label for="discount-input" class="sr-only">Mã giảm giá</label>
            <input type="text" id="discount-input" placeholder="Thêm mã giảm giá" aria-label="Nhập mã giảm giá">
            <button type="submit" class="apply-btn">Áp dụng</button>
          </form>

          <button type="button" class="checkout-btn" onclick="redirect('/thanh-toan-don-hang')"
            aria-label="Tiếp tục đến trang thanh toán">Thanh toán →</button>
        </aside>
      </div>
    </div>
    <?php $this->load->view('includes/footer_v2')?>
  </main>
</body>

</html>