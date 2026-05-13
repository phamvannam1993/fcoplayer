<!DOCTYPE html>
<html lang="vi">
<?php $this->load->view('includes/head_v2')?>
<link rel="stylesheet" href="/assets/css/tax.css?v=<?=time()?>">
<body style="background-color: #000">
  <!-- Header -->
  <?php $this->load->view('includes/header_v2')?>
  <div class="box-header">
         <h1 class="upcase">Tính Thuế FIFA Online 4 - Tax Calculator - Nghiền FC Online</h1>
        <p class="des">Thuế TTCN trong FC Online là khoản khấu trừ 40% khi giao dịch cầu thủ trên TTCN. Giả lập tính thuế giúp bạn tính thuế phải trả và thu nhập thực nhận sau các ưu đãi VIP/SVIP/PC, coupon giảm thuế. Chỉ cần nhập giá bán, chọn mức ưu đãi, hệ thống sẽ hiển thị kết quả ngay kèm ví dụ minh hoạ</p>
   </div> 
  <div class="layout">
    <main class="content">
        <section class="tax-wrapper">
            <div class="box-bg">
            <form class="tax-box" id="taxCalc">
                <div class="form-group">
                    <label>Giá: </label>
                    <input type="number" id="price" placeholder="Nhập giá..." />
                </div>

                <div class="result-row">
                    <span>Thuế TTCN 40%</span>
                    <strong id="commission">0</strong>
                </div>

                <div class="discount-box">
                    <span>Giảm giá:</span>
                    <div class="content-right">
                    <div class="discount-list">
                        <button type="button" data-val="20" class="btn-discount svip-item">SVIP 20%</button>
                        <button type="button" data-val="10" class="btn-discount vip-item">VIP 10%</button>
                        <button type="button" data-val="10" class="btn-discount pc-item">PC 10%</button>
                    </div>
                    <div class="discount-list">
                        <button type="button" data-val="40" class="btn-discount cp-item">CP 40%</button>
                        <button type="button" data-val="35" class="btn-discount cp-item">CP 35%</button>
                        <button type="button" data-val="30" class="btn-discount cp-item">CP 30%</button>
                        <button type="button" data-val="20" class="btn-discount cp-item">CP 20%</button>
                        <button type="button" data-val="10" class="btn-discount cp-item">CP 10%</button>
                    </div>
                    <div id="discountDetail" class="discount-detail"></div>
                    </div>
                </div>

                <div class="result-final">
                <span>Thu nhập:</span>
                <div class="content-right">
                    <small id="originPrice">0</small>
                    <strong id="finalIncome">0</strong>
                </div>
               
                </div>
            </form>
            </div>
        </section>
    </main>
    <aside class="sidebar">
        <section class="box-bg">
        <div class="box">
            <h2 class="box-title">Follow us</h2>
            <ul class="social-list">
                <li><img src="/assets/images/icon-twitter.png" alt="Twitter" class="icon"><span>Twitter</span><b>51.000 <span class="arrow">↗</span></b></li>
                <li><img src="/assets/images/5968764.png" alt="Facebook"><span>Facebook</span><b>19.000 <span class="arrow">↗</span></b></li>
                <li><img src="/assets/images/2111463.png" alt="Instagram"><span>Instagram</span><b>11.000 <span class="arrow">↗</span></b></li>
                <li><img src="/assets/images/174857.png" alt="LinkedIn"><span> LinkedIn</span><b>7.800 <span class="arrow">↗</span></b></li>
                <li><img src="/assets/images/youtube.png?v=1" alt="Youtube"><span> Youtube</span><b>5.000 <span class="arrow">↗</span></b></li>
            </ul>
        </div>
        </section>
    </aside>
</div>
<div class="container"> 
    <div class="box-information">
        <div class="information-wrapper">
            <section class="information-section">
                <div class="uppercase">
                    <span class="title-content">
                    <?php if(empty($title_content)) { ?>
                    Nghiền FCO - Chỉ số cầu thủ, cân lương, <br />
                    tính thuế, nâng cấp, tạo thẻ, team color FC Online
                    <?php } else { ?>
                        <?=$title_content?>
                    <?php } ?>
                    </span>
                </div>
                <div class="information-section-content vertical-scrollbar">
                    <div class="information-section-content-scroll">
                        <?=$content?>
                    </div>
                    <div class="gradient-layer-bottom"></div>
                </div>
            </section>
        </div>
    </div>
</div>
<div style="background-color: #000;display: flex;flex-direction: column;align-items: center;">
    <?php $this->load->view("includes/footer_v2"); ?>
</div>
<script>
$(document).ready(function () {

let selectedDiscounts = [];

function formatNumber(n, p = '.') {
   return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, p);
}

function calc() {
    let price = parseFloat($("#price").val()) || 0;

    // 40% commission
    let commission = price * 0.4;
    $("#commission").text("- " + formatNumber(commission.toFixed(0)));

    // Tính giảm giá
    let detailHTML = "";
    let totalDiscount = 0;

    selectedDiscounts.forEach(dis => {
      let val = commission * (dis.val / 100);

      totalDiscount += val;

      let cleanLabel = dis.label.replace(/\s*\d+%?/, ""); // Xóa số + %

      detailHTML += `
         <span class="discount-tag">
               ${cleanLabel} <strong>+${formatNumber(val.toFixed(0))}</strong>
         </span>
      `;
   });

    $("#discountDetail").html(detailHTML);

    // Thu nhập
    let final = price - commission + totalDiscount;
    $("#originPrice").text(formatNumber(price));
    $("#finalIncome").text(formatNumber(final.toFixed(0)));
}
$(".btn-discount").click(function () {
    let val = parseFloat($(this).data("val"));
    let label = $(this).text();
    let isCP = $(this).hasClass("cp-item");
    let isSVIP = $(this).hasClass("svip-item");
    let isVIP = $(this).hasClass("vip-item");
    let isPC = $(this).hasClass("pc-item");

    if (isSVIP) {
        $(".vip-item, .pc-item").removeClass("active");
        selectedDiscounts = selectedDiscounts.filter(d => !d.isVIP && !d.isPC);
        $(".svip-item").addClass("active");
        selectedDiscounts = selectedDiscounts.filter(d => !d.isSVIP);
        selectedDiscounts.push({ val, label, isSVIP: true });

        calc();
        return;
    }

    if (isVIP || isPC) {
        if ($(this).hasClass("active")) {
            $(this).removeClass("active");
            selectedDiscounts = selectedDiscounts.filter(d => d.label !== label);
            calc();
            return;
        }
        $(this).addClass("active");
        selectedDiscounts.push({
            val,
            label,
            isVIP: isVIP,
            isPC: isPC
        });
        $(".svip-item").removeClass("active");
        selectedDiscounts = selectedDiscounts.filter(d => !d.isSVIP);

        calc();
        return;
    }

    if (isCP) {
         if ($(this).hasClass("active")) {
            $(this).removeClass("active");
            selectedDiscounts = selectedDiscounts.filter(d => d.label !== label);
            calc();
            return;
        }
        $(".cp-item").removeClass("active");
        selectedDiscounts = selectedDiscounts.filter(d => !d.isCP);

        $(this).addClass("active");
        selectedDiscounts.push({ val, label, isCP: true });

        calc();
        return;
    }
});

$("#price").on("input", calc);
});


</script>
</body>
</html>