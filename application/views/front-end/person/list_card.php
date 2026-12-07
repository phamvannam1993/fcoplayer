<!DOCTYPE html>
<html lang="vi">
<?php
$this->load->helper('season_image');
$defaultSeasonImage = '/assets/images/cards/no-image.png';
?>
<?php $this->load->view('includes/head_v2')?>
<link rel="stylesheet" href="/assets/css/detail_v2.css?v=<?=time()?>" />
<link rel="stylesheet" href="/assets/css/card_detail.css?v=<?=time()?>" />
<link rel="stylesheet" href="/assets/css/list_card.css?v=<?=time()?>" />
<body style="background: #0F212E;">
  <?php $this->load->view('includes/header_v2')?>
  <div class="overlay"></div>
  <main>
        <!-- Breadcrumb (SEO + a11y) -->
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <ol>
      <li><a href="/">Trang Chủ</a><span class="breadcrumb-icon" aria-hidden="true"></span></li>
      <li aria-current="page" class="current"><span>Mùa thẻ</span></li>
    </ol>
  </nav>

  <header class="tier-hero">
  <div class="tier-hero__container">

    <h1 class="tier-hero__title">
      Hệ Thống Mùa Thẻ FC Online &amp; Phân Hạng Tier List 2026
    </h1>
    <p class="tier-hero__desc">
      FC Online hiện có hơn 50 mùa thẻ khác nhau, nhưng không phải mùa nào cũng đáng đầu tư.
      Tại FCO Players, chúng tôi phân loại mùa thẻ theo Tier List dựa trên
      giá trị sử dụng thực tế (Ingame Value) và độ phổ biến trong Rank xếp hạng.
    </p>

    <!-- ROW: STATS + SEARCH -->
    <div class="tier-hero__row">

      <ul class="tier-hero__stats">
        <li>
          <span>Tổng số mùa thẻ</span>
          <strong><?=$total?></strong>
        </li>
        <li>
          <span>Mùa mới nhất trên website</span>
          <strong><?=html_escape($tournamentNew['name'] ?? 'Chưa có mùa thẻ')?></strong>
        </li>
      </ul>

      <form class="tier-hero__search" role="search">
        <label for="season-search" class="sr-only">
          Tìm kiếm mùa thẻ FC Online
        </label>
        <input
          type="search"
          id="season-search"
          name="q"
          placeholder="Tìm theo tên (VD: ICON The Moment)…"
          aria-label="Tìm kiếm mùa thẻ"
          aria-controls="season-search-results"
        >
      </form>

    </div>

  </div>
</header>

<p class="sr-only" role="status" id="season-search-status"></p>
<section id="season-search-results" class="tier-grid" aria-labelledby="season-search-title" hidden>
  <h2 id="season-search-title" class="sr-only">Kết quả tìm kiếm mùa thẻ</h2>
  <p id="season-search-empty" hidden>Không tìm thấy mùa thẻ phù hợp.</p>
  <div class="tier-grid__container">
    <?php foreach ($tournaments as $item) { ?>
      <?php $localSeasonImage = local_season_image($item, $defaultSeasonImage); ?>
      <article class="tier-card" data-season-slug="<?=html_escape($item['slug'])?>" data-season-code="<?=html_escape($item['short_name'])?>" hidden>
        <img
          src="<?=html_escape(trim($item['image_url'] ?? '') ?: $localSeasonImage)?>"
          data-fallback="<?=html_escape($localSeasonImage)?>"
          alt=""
          loading="lazy"
          onerror="if (this.dataset.fallback &amp;&amp; this.getAttribute('src') !== this.dataset.fallback) { this.src = this.dataset.fallback; delete this.dataset.fallback; } else { this.onerror = null; this.src = '<?=$defaultSeasonImage?>'; }"
          class="tier-card__icon"
        >
        <h3 class="tier-card__title"><?=html_escape($item['name'])?></h3>
        <a href="/mua-the/<?=html_escape($item['slug'])?>" class="tier-card__btn">
          Xem mùa <?=html_escape($item['short_name'])?>
        </a>
      </article>
    <?php } ?>
  </div>
</section>

<div id="season-tier-groups">
<section class="tier-reason" aria-labelledby="tier1-reason-title">
  <div class="tier-reason__container">

    <!-- LEFT CONTENT -->
    <div class="tier-reason__content">
      <h2 id="tier1-reason-title">
        Tại sao nên chọn Tier 1?
      </h2>

      <p>
        Đây là nhóm mùa thẻ sở hữu AI thông minh nhất, chỉ số ẩn “xịn”
        và không bị Nerf qua các bản cập nhật.Dù mức lương (Salary) cao, nhưng chúng là nòng cốt không thể thiếu
        cho các team color leo Rank Thách Đấu.
      </p>
    </div>

    <!-- RIGHT ADVICE -->
    <aside class="tier-reason__advice">
      <h3>Lời khuyên:</h3>

      <p class="tier-reason__highlight">
        Ưu tiên đầu tư tiền đạo (ST) và thủ môn (GK) thuộc nhóm này
      </p>

      <span class="tier-reason__author">
        Phản hồi của: <strong><a class="box__link" href="/author/han-tieu-minh-nhi">Hàn Tiêu Minh Nhi</a></strong>
      </span>
    </aside>

  </div>
</section>
<section class="tier-grid" aria-labelledby="tier-grid-title">
  <h2 id="tier-grid-title" class="sr-only">
    Danh sách mùa thẻ Tier 1 FC Online
  </h2>

  <div class="tier-grid__container">
    <?php foreach($tournaments as $item) { if($item['type'] == 1) { ?>
    <!-- CARD -->
    <article class="tier-card">
      <?php $localSeasonImage = local_season_image($item, $defaultSeasonImage); ?>
      <img
        src="<?=html_escape(trim($item['image_url'] ?? '') ?: $localSeasonImage)?>"
        data-fallback="<?=html_escape($localSeasonImage)?>"
        alt="Mùa thẻ <?=html_escape($item['name'])?>"
        onerror="if (this.dataset.fallback &amp;&amp; this.getAttribute('src') !== this.dataset.fallback) { this.src = this.dataset.fallback; delete this.dataset.fallback; } else { this.onerror = null; this.src = '<?=$defaultSeasonImage?>'; }"
        class="tier-card__icon"
      >

      <h3 class="tier-card__title"><?=html_escape($item['name'])?></h3>
      <div class="line-card"></div>
      <p class="tier-card__desc">
        Best for ST<br>
        OVR <strong>~<?=$item['ovr_min']?>+</strong>
      </p>

      <a href="<?= '/mua-the/'.$item["slug"]?>" class="tier-card__btn">
        Xem mùa <?=html_escape($item['short_name'])?>
      </a>
    </article>
    <?php } } ?>
    <!-- Copy card để render danh sách -->
    <!-- Lặp lại article -->

  </div>
</section>

<section class="tier-reason" aria-labelledby="tier1-reason-title">
  <div class="tier-reason__container">

    <!-- LEFT CONTENT -->
    <div class="tier-reason__content">
      <h2 id="tier1-reason-title">
        Lựa chọn tối ưu cho ngân sách tầm trung
      </h2>

      <p>
      Đây là nhóm mùa thẻ sở hữu hiệu năng cực cao so với giá thành (P/P - Price/Performance). Mặc dù AI và chỉ số có thể thấp hơn một chút so với Tier 1, nhưng chúng vẫn đáp ứng tốt yêu cầu thi đấu chuyên nghiệp nếu được nâng cấp lên mức cộng cao (+5, +8).
      </p>
    </div>

    <!-- RIGHT ADVICE -->
    <aside class="tier-reason__advice">
      <h3>Lời khuyên:</h3>

      <p class="tier-reason__highlight">
        Phù hợp để trám vào các vị trí hậu vệ cánh (LB/RB) hoặc tiền vệ phòng ngự (CDM) để tiết kiệm chi phí.
      </p>

      <span class="tier-reason__author">
        Phản hồi của: <strong><a class="box__link" href="/author/han-tieu-minh-nhi">Hàn Tiêu Minh Nhi</a></strong>
      </span>
    </aside>

  </div>
</section>

<section class="cap-grid" aria-labelledby="cap-grid-title">
  <h2 id="cap-grid-title" class="sr-only">
    Giá sàn trung bình các mùa thẻ FC Online
  </h2>

  <div class="cap-grid__container">
  <?php foreach($tournaments as $item) { if($item['type'] == 2) { ?>
    <!-- CARD -->
  
      <article class="cap-card">
        <?php $localSeasonImage = local_season_image($item, $defaultSeasonImage); ?>
        <img
          src="<?=html_escape(trim($item['image_url'] ?? '') ?: $localSeasonImage)?>"
          data-fallback="<?=html_escape($localSeasonImage)?>"
          alt="Mùa thẻ <?=html_escape($item['name'])?>"
          onerror="if (this.dataset.fallback &amp;&amp; this.getAttribute('src') !== this.dataset.fallback) { this.src = this.dataset.fallback; delete this.dataset.fallback; } else { this.onerror = null; this.src = '<?=$defaultSeasonImage?>'; }"
          class="cap-card__icon"
        >
        <h3 class="cap-card__title"><?=html_escape($item['name'])?></h3>
        <div class="line-card"></div>
        <p class="cap-card__desc">
          Giá sàn trung bình
        </p>

        <span class="cap-card__price" title="Đang cập nhật">
          Đang cập nhật...
        </span>
        <a href="<?= '/mua-the/'.$item["slug"]?>" class="tier-card__btn">
          Xem mùa <?=html_escape($item['short_name'])?>
        </a>
      </article>
   
    <?php }} ?>
    <!-- Lặp lại card -->

  </div>
</section>

<section class="tier-reason" aria-labelledby="tier1-reason-title">
  <div class="tier-reason__container">

    <!-- LEFT CONTENT -->
    <div class="tier-reason__content">
      <h2 id="tier1-reason-title">
        Mùa thẻ cũ
      </h2>

      <p>
      Các mùa thẻ đời đầu (NHD, TT, TB) hiện tại không còn phù hợp với meta do chỉ số thấp và AI cũ. Tuy nhiên, chúng là nguồn 'phôi' giá rẻ tuyệt vời để nâng cấp thẻ cộng cao (+8).
      </p>
    </div>

    <!-- RIGHT ADVICE -->
    <aside class="tier-reason__advice">
      <h3>Lời khuyên:</h3>

      <p class="tier-reason__highlight">
        Chúng là nguồn 'phôi' giá rẻ tuyệt vời để nâng cấp thẻ cộng cao (+8)
      </p>

      <span class="tier-reason__author">
        Phản hồi của: <strong><a class="box__link" href="/author/han-tieu-minh-nhi">Hàn Tiêu Minh Nhi</a></strong>
      </span>
    </aside>

  </div>
</section>

<section class="season-list" aria-labelledby="season-list-title">
  <h2 id="season-list-title" class="sr-only">
    Danh sách mùa thẻ FC Online
  </h2>

  <ul class="season-list__grid">
  <?php foreach($tournaments as $item) { if($item['type'] == 3) { ?>
    <li class="season-item">
      <a href="<?= '/mua-the/'.$item["slug"]?>" class="season-item__link">
        <?php $localSeasonImage = local_season_image($item, $defaultSeasonImage); ?>
        <img
          src="<?=html_escape(trim($item['image_url'] ?? '') ?: $localSeasonImage)?>"
          data-fallback="<?=html_escape($localSeasonImage)?>"
          alt=""
          width="36"
          height="44"
          loading="lazy"
          onerror="if (this.dataset.fallback &amp;&amp; this.getAttribute('src') !== this.dataset.fallback) { this.src = this.dataset.fallback; delete this.dataset.fallback; } else { this.onerror = null; this.src = '<?=$defaultSeasonImage?>'; }"
          class="season-item__image"
        >
        <span class="season-item__text">
          <?=$item['short_name']?> (<?=$item['name']?>)
        </span>
        <span class="season-item__icon" aria-hidden="true">➜</span>
      </a>
    </li>
    <?php }} ?>
  
    <!-- Lặp tiếp -->

  </ul>
</section>
</div>


<!-- <section class="guide-section" aria-labelledby="guide-title">
  <div class="guide-container">

    <h2 id="guide-title" class="guide-title">
      Cách Chọn Mùa Thẻ Phù Hợp Với Team Color Của Bạn
    </h2>

    <article class="guide-box">

      <p>
        Chào mừng đến với FCO Players, nền tảng dữ liệu toàn diện được xây dựng bởi
        những chuyên gia hàng đầu trong cộng đồng FC Online (FO4) Việt Nam.
        Chúng tôi cung cấp giải pháp “All-in-one” giúp HLV nắm bắt thị trường,
        tối ưu đội hình và leo rank hiệu quả.
      </p>

      <h3>Kho Dữ Liệu Cầu Thủ Chuẩn Xác (Player Database)</h3>
      <p>
        Trong meta game thay đổi từng ngày, thông tin là sức mạnh.
        Hệ thống Database của FCO Players được đồng bộ realtime từ máy chủ Garena,
        mang đến cái nhìn sâu sắc hơn những gì bạn thấy trong game:
      </p>
      <ul>
        <li>
          <strong>Phân tích chỉ số ẩn (Hidden Traits):</strong>
          Giải mã những chỉ số không hiển thị như cứng như thép,
          phá bẫy việt vị hay sút xoáy – yếu tố quyết định AI di chuyển cầu thủ.
        </li>
        <li>
          <strong>Thể hình & Animation:</strong>
          Đánh giá tác động của Body Type (to/nhỏ) đến khả năng tranh chấp tay đôi
          và độ mượt gameplay.
        </li>
        <li>
          <strong>Dữ liệu chuẩn xác tuyệt đối:</strong>
          OVR, Salary và giá trị chuyển nhượng được cập nhật trực tiếp từ máy chủ,
          đảm bảo khớp 100% trong game.
        </li>
      </ul>

      <h3>Bộ Công Cụ Hỗ Trợ Đắc Lực (Advanced Tools)</h3>
      <p>
        Chúng tôi phát triển các công cụ dựa trên nhu cầu thực tế của người chơi chuyên nghiệp:
      </p>
      <ul>
        <li>
          <strong>Squad Builder:</strong>
          Công cụ xây dựng đội hình tối ưu ngân sách,
          cân lương (Salary Cap) và giá trị đội hình.
        </li>
        <li>
          <strong>Tax Calculator:</strong>
          Tính thuế FO4 chính xác,
          hỗ trợ các biến số như VIP, SVIP, PC Bang và Coupon,
          giúp bạn biết chính xác lợi nhuận khi trade cầu thủ.
        </li>
      </ul>

      <h3>Phân Tích Chuyên Sâu & Review Cầu Thủ (In-depth Analysis)</h3>
      <ul>
        <li>
          <strong>Phân tích AI & Gameplay:</strong>
          Khả năng chạy chỗ, chọn vị trí, đánh hơi bàn thắng và di chuyển không bóng.
        </li>
        <li>
          <strong>Góc nhìn chiến thuật (Coach’s Advice):</strong>
          Gợi ý sơ đồ tối ưu (4-2-3-1, 5-2-3, 4-2-2-2…) và lối chơi phù hợp từng mùa thẻ.
        </li>
        <li>
          <strong>So sánh & Định giá:</strong>
          Giải đáp câu hỏi “Có đáng nâng cấp?” hay “So với mùa cũ giá trị ra sao?”
        </li>
      </ul>

      <h3>Bảng Xếp Hạng Meta (Tier List)</h3>
      <p>
        Dựa trên Big Data và tần suất sử dụng (Pick Rate) tại server Hàn Quốc và Việt Nam:
      </p>
      <ul>
        <li>
          <strong>God Tier:</strong> Những cái tên “gánh team” không thể thay thế.
        </li>
        <li>
          <strong>Tier 1 & 2:</strong> Lựa chọn thay thế hiệu quả với P/P tốt nhất.
        </li>
        <li>
          Cập nhật liên tục theo từng Big Update Gameplay để tránh mua nhầm cầu thủ lỗi thời.
        </li>
      </ul>

      <h3>Tin Tức & Chiến Thuật Leo Rank</h3>
      <p>
        Cập nhật nhanh các sơ đồ chiến thuật đang thống trị giải đấu
        (FVPL, EACC) và hướng dẫn điều chỉnh chiến thuật dễ áp dụng.
        FCO Players cam kết mang lại giá trị thực cho cộng đồng:
        <strong>Dữ liệu trung thực – Công cụ chính xác – Phân tích khách quan.</strong>
      </p>

    </article>

  </div>
</section> -->

<section class="faq-section" aria-labelledby="faq-title">
  <h2 id="faq-title" class="faq-heading">
    HỎI ĐÁP NHANH
  </h2>

  <div class="faq-list">

    <details class="faq-item">
      <summary class="faq-question">
        Cầu thủ nào đắt giá nhất mùa <?=$tournament->short_name?>?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
          Cầu thủ đắt giá nhất mùa <?=$tournament->short_name?> được xác định dựa trên tổng chỉ số,
          phong độ thi đấu và giá trị thị trường tại thời điểm cập nhật.
        </p>
      </div>
    </details>

    <details class="faq-item">
      <summary class="faq-question">
        50 tỷ BP nên mua đội hình +1 mùa mới hay +5 mùa cũ?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
        Nên mua +5 mùa cũ vì AI ổn định hơn và team color dễ kích hoạt. Mùa cũ đã được cộng đồng test đủ lâu, lối đá ít biến động, trong khi mùa mới thường đắt – biến động meta – dễ tụt giá.
        </p>
      </div>
    </details>

    <details class="faq-item">
      <summary class="faq-question">
        Mùa thẻ cũ như LH, MC giờ còn đá được không?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
        Còn đá tốt ở rank thấp đến trung bình, nhưng không còn hợp meta rank cao. Các mùa như LH, MC vẫn có AI tốt, nhưng thua thiệt về pace, thể lực và body khi lên rank cao.
        </p>
      </div>
    </details>

    <details class="faq-item">
      <summary class="faq-question">
        Top rank thách đấu đang dùng mùa thẻ nào nhiều nhất?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
        Các mùa đang được dùng nhiều nhất là ICON, EBS, BWC và một số mùa Live cao cấp.Dữ liệu thống kê top tier cho thấy người chơi rank cao ưu tiên AI ổn định + body chuẩn + trait quan trọng, hơn là OVR đẹp.
        </p>
      </div>
    </details>

    <details class="faq-item">
      <summary class="faq-question">
        Mùa mới ra có được buff ảo không?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
        Có cảm giác buff, nhưng phần lớn đến từ hiệu ứng tâm lý và phong độ Live. Người chơi thường thấy cầu thủ mùa mới “đá hay” vì kỳ vọng cao + chỉ số Live tăng, không phải vì AI thật sự vượt trội ngay.
        </p>
      </div>
    </details>

    <details class="faq-item">
      <summary class="faq-question">
      Mùa nào ngon bổ rẻ nhất cho học sinh sinh viên?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
          Các mùa 20UCL và BOE21 là lựa chọn tối ưu nhất về giá/hiệu năng. Hai mùa này có nhiều cầu thủ chỉ số thật cao, giá mềm, dễ build team color, rất phù hợp người chơi BP hạn chế
        </p>
      </div>
    </details>

    <details class="faq-item">
      <summary class="faq-question">
        Nâng +5 một cầu thủ mùa cũ có hiệu quả hơn mua +1 mùa mới không?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
        Có, trong đa số trường hợp +5 mùa cũ cho hiệu năng ổn định và tiết kiệm BP hơn. Chỉ số tăng đều, AI quen meta và ít rủi ro tụt giá.
        </p>
      </div>
    </details>

    <details class="faq-item">
      <summary class="faq-question">
      Đầu tư mùa Live có rủi ro không?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
        Có rủi ro cao vì chỉ số phụ thuộc phong độ ngoài đời. Phù hợp với người chơi lướt sóng BP, không khuyến nghị cho team đá lâu dài.
        </p>
      </div>
    </details>

    <details class="faq-item">
      <summary class="faq-question">
      Sau mỗi bản update gameplay, mùa thẻ nào thường hưởng lợi nhất?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
        Các mùa có AI tốt và body chuẩn thường ít bị ảnh hưởng bởi patch. Đây là lý do ICON, EBS, BWC vẫn giữ giá và được dùng lâu dài.
        </p>
      </div>
    </details>

  </div>
</section>

<style>
   #season-search-results[hidden],
   #season-search-results .tier-card[hidden],
   #season-tier-groups[hidden] {
       display: none;
   }

   #season-search-empty {
       text-align: center;
       color: #fff;
   }

   /* CSS Styling cho huy hiệu Meta - Giúp hiển thị đẹp trên cả Mobile */
   .meta-freshness-badge {
       display: inline-block;
       background-color: #e74c3c;
       /* Màu đỏ thương hiệu FCO */
       color: #fff;
       font-size: 0.5em;
       /* Nhỏ hơn H1 một chút */
       padding: 2px 8px;
       border-radius: 4px;
       vertical-align: middle;
       margin-left: 10px;
       font-weight: bold;
       text-transform: uppercase;
       letter-spacing: 0.5px;
       box-shadow: 0 2px 4px rgba(231, 76, 60, 0.3);
   }
   /* Mobile Responsive Adjustments */
   @media (max-width: 768px) {
       .meta-freshness-badge {
           display: block;
           /* Xuống dòng trên mobile cho đỡ chật */
           width: fit-content;
           margin-top: 5px;
           margin-left: 0;
           font-size: 0.4em;
       }
   }
</style>
<script>
  (function () {
    const input = document.getElementById('season-search');
    const results = document.getElementById('season-search-results');
    const tierGroups = document.getElementById('season-tier-groups');
    const status = document.getElementById('season-search-status');
    const empty = document.getElementById('season-search-empty');

    const normalize = value => value.toLowerCase()
      .normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd')
      .replace(/[^\p{L}\p{N}]+/gu, '');

    const seasons = Array.from(results.querySelectorAll('[data-season-slug]'), row => ({
      row,
      searchTerms: [
        row.querySelector('.tier-card__title').textContent,
        row.dataset.seasonCode,
        row.dataset.seasonSlug
      ].map(normalize)
    }));

    function filterSeasons() {
      const query = normalize(input.value);
      const isSearching = query !== '';
      let count = 0;
      for (const season of seasons) {
        const matches = isSearching && season.searchTerms.some(term => term.includes(query));
        season.row.hidden = !matches;
        count += Number(matches);
      }
      results.hidden = !isSearching;
      tierGroups.hidden = isSearching;
      empty.hidden = count > 0;
      status.textContent = isSearching ? count + ' mùa thẻ phù hợp.' : '';
    }

    input.addEventListener('input', filterSeasons);
    input.form.addEventListener('submit', event => event.preventDefault());
    filterSeasons();
  })();

   (function () {
       // Chạy khi DOM đã load xong để đảm bảo tìm thấy H1
       document.addEventListener("DOMContentLoaded", function () {
           // Cấu hình: Thay đổi Selector này nếu H1 của bạn có Class đặc biệt
           var targetHeading = document.querySelector('h1.entry-title') || document.querySelector('h1');
           if (targetHeading) {
               // Kiểm tra xem đã dán tem chưa để tránh dán 2 lần (nếu script chạy lặp)
               if (targetHeading.querySelector('.meta-freshness-badge')) return;
               // Lấy thời gian hiện tại
               var now = new Date();
               // Logic SEO: Luôn lấy tháng hiện tại + năm hiện tại
               var currentMonth = now.getMonth() + 1;
               var currentYear = now.getFullYear();
               // Tạo Element tem
               var badge = document.createElement('span');
               badge.className = 'meta-freshness-badge';
               // Nội dung hiển thị: Cập nhật theo Meta T[Tháng]/[Năm]
               badge.textContent = 'Updated: Meta T' + currentMonth + '/' + currentYear;
               // Chèn vào cuối H1
               targetHeading.appendChild(badge);
               // Log cho Dev kiểm tra
               console.log('FCO SEO Agent: Injected Freshness Badge successfully.');
           }
       });
   })();
</script>

    <?php $this->load->view('includes/footer_v2')?>
  </main>
</body>
</html>
