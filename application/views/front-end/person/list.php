<!DOCTYPE html>
<html lang="vi">
<?php
$this->load->helper('season_image');
$defaultSeasonImage = '/assets/images/cards/no-image.png';
?>
<?php $this->load->view('includes/head_v2')?>
<link rel="stylesheet" href="/assets/css/detail_v2.css?v=<?=time()?>" />
<link rel="stylesheet" href="/assets/css/list_card.css?v=<?=time()?>" />
<link rel="stylesheet" href="/assets/css/card_detail.css?v=<?=time()?>" />
<link
  rel="preconnect"
  href="https://fonts.googleapis.com"
/>
<link
  rel="preconnect"
  href="https://fonts.gstatic.com"
  crossorigin
/>
<link
  href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap"
  rel="stylesheet"
/>
<body style="background: #0F212E;">
  <?php $this->load->view('includes/header_v2')?>
  <div class="overlay"></div>
  <main>
        <!-- Breadcrumb (SEO + a11y) -->
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <ol>
      <li><a href="/">Trang Chủ</a><span class="breadcrumb-icon" aria-hidden="true"></span></li>
      <li aria-current="page"><a href="/mua-the">Mùa thẻ</a><span class="breadcrumb-icon" aria-hidden="true"></span></li>
      <li aria-current="page" class="current"><span><?=$tournament->short_name?></span></li>
    </ol>
  </nav>

  
  <header class="tier-hero">
  <div class="tier-hero__container">

    <h1 class="tier-hero__title">
      Danh sách Cầu Thủ Mùa <?=$tournament->short_name?> & Đánh Giá Chi Tiết <?=date('Y')?>
    </h1>

    <p class="last-update">  
      Last Updated: <?= date('d.m.Y', strtotime($tournament->updated_at))?>
    </p>
   <p class="desc">
      Đánh giá đội hình <?=$tournament->short_name?> năm nay
   </p>
  </div>
</header>

<section class="meta-card" aria-label="Phân tích meta mùa thẻ">
  <div class="meta-card-inner">

    <!-- LEFT -->
    <div class="meta-left">
      <div class="meta-logo">
        <?php $localSeasonImage = local_season_image((array) $tournament, $defaultSeasonImage); ?>
        <img
          src="<?=html_escape(trim($tournament->image_url ?? '') ?: $localSeasonImage)?>"
          data-fallback="<?=html_escape($localSeasonImage)?>"
          alt="Logo mùa thẻ <?=html_escape($tournament->short_name)?>"
          onerror="if (this.dataset.fallback &amp;&amp; this.getAttribute('src') !== this.dataset.fallback) { this.src = this.dataset.fallback; delete this.dataset.fallback; } else { this.onerror = null; this.src = '<?=$defaultSeasonImage?>'; }"
        />
      </div>
     
      <div class="meta-info">
      
        <h3 class="meta-season">Mùa thẻ <?=$tournament->short_name?></h3>
        <div class="line-card"></div>
        <div class="meta-score">
          <span class="meta-score-label">Meta Score:</span>
          <span class="meta-score-value"><?=isset($reviewMua['cham_diem']) ? $reviewMua['cham_diem'] : 9 ?>/10</span>
        </div>

        <div class="meta-criteria">
          <span class="meta-criteria-label">Tiêu chí chấm:</span>
          <p>Giá trị sử dụng (P/P), AI di chuyển, Độ phổ biến.</p>
        </div>
      </div>
    </div>

    <!-- RIGHT -->
    <div class="meta-right">
      <div class="content-desc">
         <div class="meta-col">
         <h4 class="meta-title strong">Điểm mạnh</h4>
         <ul>
           <?php if(isset($reviewMua['uu_diem'])) { foreach($reviewMua['uu_diem'] as $uu_diem) { ?>
              <li><?=$uu_diem?></li>
            <?php } } ?>
         </ul>
         </div>

         <div class="meta-col tab-2">
         <h4 class="meta-title weak">Điểm yếu</h4>
         <ul>
            <?php if(isset($reviewMua['nhuoc_diem'])) { foreach($reviewMua['nhuoc_diem'] as $nhuoc_diem) { ?>
              <li><?=$nhuoc_diem?></li>
            <?php } } ?>
         </ul>
         </div>
      </div>
      <div class="meta-advice">
      <div class="line-card"></div>
        <span class="meta-advice-label">Lời khuyên:</span>
        <p>
          <?=isset($reviewMua['loi_khuyen']) ? $reviewMua['loi_khuyen'] : ''?>
        </p>
      </div>
    </div>

  </div>
</section>
<?php
    $stat_labels = [
      1443 => 'PAC',
      1444 => 'SHO',
      1445 => 'PAS', 
      1446 => 'DRI',
      1447 => 'DEF',
      1448 => 'PHY',
      1449 => 'DIV',
      1450 => 'HAN',
      1451 => 'KIC',
      1452 => 'REF',
      1453 => 'POS'
    ];
    $stat_order = [1443, 1444, 1445, 1446, 1447, 1448, 1449, 1450, 1451, 1452, 1453];
?>
<section class="rec" aria-labelledby="rec-title">
  <h2 id="rec-title" class="rec__title">Cầu thủ đáng mua nhất mùa <?=$tournament->short_name?></h2>

  <div class="meta-grid">
      <?php foreach($person2 as $person) { ?>
      <?php $redirectUrl = '/players/'.$person["slug"].'-mua-'.$person["tournament"]->slug.'';?>
      <!-- Card -->
      <article class="player-card" aria-label="<?=$person['person_name']?>">
      
        <div class="player-card__inner mua-<?=$person["tournament"]->tournament_id?>"  style="--card-bg: url('https://cdn.fcoplayers.com/<?=$person['tournament']->card?>')">
        <a href="<?=$redirectUrl?>">
          <div class="player-card__top">
          
            <div class="player-card__rating">
            <?php 
            $position = json_decode($person['position'], true);
            $positions = json_decode($person['positions'], true);
            if (!is_array($positions)) {
                $positions = [];
            }
            
            // Nếu là 1 object đơn → convert thành array nhiều phần tử
            if (isset($positions['name'])) {
                $positions = [$positions];
            }
            $index = 0;
            foreach ($position as $key => $value) { if($index == 0) { $index ++;?>
                <span class="rating-number"><?= $value + 3 ?></span>
                <span class="rating-position"><?= strtoupper($key) ?></span>
            <?php } } ?>
            </div>

            <img
              src="https://cdn.fcoplayers.com/assets/images/persons/<?=$person['image_url'].'?v=1236'?>"
              alt="<?=$person['short_name']?>"
              class="player-card__player"
              loading="lazy"
            />
          </div>
        </a>
          <a href="<?=$redirectUrl?>">
          <div class="player-card__body">
            <h3 class="player-card__name class-<?=$person['class_id']?>"><?=$person['short_name']?></h3>
            <ul class="player-stats" aria-label="Chỉ số cầu thủ">
              <?php 
               $general_stats = json_decode($person['general_stats'], true);
              foreach ($stat_order as $key) {
                if (isset($general_stats[$key]) && isset($stat_labels[$key])) {
                  $value = $general_stats[$key] + 3;
                  $base_value = $general_stats[$key];
                ?>
              <li class="stat-item">
                  <span class="stat-value"><?= $value ?></span>
                  <span class="stat-label"><?= $stat_labels[$key] ?></span>
               </li>
              <?php 
                } }
              ?>
               </ul>  
          </div>
          </a>
          <div class="player-card__footer">
            <span class="player-card__age"><?=$person['pay']?></span>
          </div>
        </div>
      
      </article>
      <?php } ?>
      <!-- render bằng map sau -->
    </div>
</section>

<section class="player-filter" aria-labelledby="player-filter-title">
  <h2 id="player-filter-title" class="sr-only">
    Bộ lọc và tìm kiếm cầu thủ
  </h2>

  <form class="filter-form" role="search" method="get" action="">
  
    <div class="filter-group">
      <label for="position" class="sr-only">Chọn vị trí</label>
      <select id="pos" class="filter-select">
        <option value="0">Vị trí</option>
        <?php foreach($positionList as $item) { ?>
          <option value="<?=$item['id']?>"><?=$item['name']?></option>
        <?php } ?>
      </select>
    </div>

    <div class="filter-group">
      <label for="team_color" class="sr-only">Chọn mùa thẻ</label>
      <select  id="tournament_id" class="filter-select">
        <?php if(isset($class_id)) { ?>
                <option value="0">Mùa thẻ</option>
                <?php foreach($tournaments as $item) { if($class_id == $item['tournament_id']) { ?>
                    <option value="<?=$item['tournament_id']?>" selected><?=$item['short_name']?></option>
                <?php }}  ?>
            <?php } else { ?>
            <option value="0" >Mùa thẻ</option>
            <?php foreach($tournaments as $item) { ?>
                    <option value="<?=$item['tournament_id']?>"><?=$item['short_name']?></option>
                <?php } ?>
        <?php } ?>
      </select>
    </div>

    <div class="filter-group">
      <label for="ovr" class="sr-only">Chọn OVR range</label>
        <select id="ovr" aria-label="Phạm vi OVR" class="filter-select"> 
            <option value="0">OVR range</option>
            <option value="1">0-50</option>
            <option value="2">51-70</option>
            <option value="3">71-99</option>
            <option value="4">Trên 99</option>
        </select>
    </div>


    <div class="filter-group">
      <label for="height" class="sr-only">Chọn chiều cao</label>
      <select id="height" aria-label="Chiều cao cầu thủ" class="filter-select">
          <option value="0">Chiều cao</option>
          <option value="1">Dưới 1m70</option>
          <option value="2">1m70-1m90</option>
          <option value="3">Trên 1m90</option>
      </select>
    </div>

    <div class="filter-group">
      <label for="weight" class="sr-only">Chọn cân nặng</label>
        <select id="weight" aria-label="Cân nặng cầu thủ" class="filter-select">
            <option value="0">Cân nặng</option>
            <option value="1">Dưới 70kg</option>
            <option value="2">70-90kg</option>
            <option value="3">Trên 90kg</option>
        </select>
    </div>

    <div class="filter-group">
      <label for="build_id" class="sr-only">Chọn thể hình</label>
      <select id="build_id" aria-label="Chỉ thể hình" class="filter-select">
          <option value="0">Thể hình</option>
          <?php foreach($buildList as $key => $build) {?>
              <option value="<?=$key?>"><?=$build?></option>
          <?php } ?>
      </select>
    </div>

    <div class="filter-group">
      <label for="fame_id" class="sr-only">Chọn danh tiếng</label>
      <select id="fame_id" aria-label="Danh tiếng" class="filter-select">
          <option value="0">Danh tiếng</option>
          <?php foreach($fameList as $key => $fame) {?>
              <option value="<?=$key?>"><?=$fame?></option>
          <?php } ?>
      </select>
    </div>

    <div class="filter-group filter-search">
      <input
        type="search"
        id="search"
        name="q"
        class="filter-input"
        placeholder="Tìm theo tên cầu thủ..."
        aria-label="Tìm theo tên cầu thủ"
      />
    </div>

    <button type="button" class="filter-add" aria-label="Thêm bộ lọc">
      <img src="/images/icon_search.svg">
    </button>

  </form>

  <!-- <p class="filter-result">
    Số lượng kết quả:
    <strong>125</strong> cầu thủ
  </p> -->
</section>

<section class="rec show-list-person" aria-labelledby="rec-title">
<?php $this->load->view('front-end/ajax/show_list_person')?>
</section>
<section class="guide-section" aria-labelledby="guide-title">
  <div class="guide-container">

    <h2 id="guide-title" class="guide-title">
      Phân tích Team Color & Chiến thuật mùa <?=$tournament->short_name?>
    </h2>
    <?php if(!empty($tournament->content)) { ?>
      <article class="guide-box">
        <?=$tournament->content?>
      </article>
    <?php } ?>
  </div>
</section>

<section class="faq-section" aria-labelledby="faq-title">
  <h2 id="faq-title" class="faq-heading">
    HỎI ĐÁP NHANH
  </h2>

  <div class="faq-list">

    <details class="faq-item">
      <summary class="faq-question">
        Có nên mua cầu thủ mùa <?=$tournament->short_name?>?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
        Nên mua nếu bạn cần đúng vai trò mà cầu thủ mùa <?=$tournament->short_name?> đảm nhiệm trong meta hiện tại.
        Cầu thủ mùa <?=$tournament->short_name?> phát huy tốt nhất khi được dùng ở đúng vị trí sở trường, đúng chiến thuật và đúng team color; nếu mua chỉ vì OVR hoặc theo trend thì hiệu quả sẽ không tối ưu.
        </p>
      </div>
    </details>

    <details class="faq-item">
      <summary class="faq-question">
      Cầu thủ mùa <?=$tournament->short_name?> có bị “chỉ số ảo” (Fake Stats) không?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
        Không, cầu thủ mùa <?=$tournament->short_name?> không phải dạng chỉ số ảo nếu xét theo hiệu năng ingame.
        So với OVR hiển thị, các chỉ số quan trọng như AI di chuyển, thăng bằng, tranh chấp hoặc dứt điểm của cầu thủ mùa <?=$tournament->short_name?> thể hiện khá sát thực tế khi vào trận, đặc biệt ở các tình huống quyết định.
        </p>
      </div>
    </details>

    <details class="faq-item">
      <summary class="faq-question">
      Giá của cầu thủ mùa <?=$tournament->short_name?> đang là giá thực hay bong bóng?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
        Hiện tại, giá của cầu thủ mùa <?=$tournament->short_name?> phản ánh đúng nhu cầu sử dụng hơn là bong bóng ngắn hạn.
        Dòng tiền tập trung vào mùa <?=$tournament->short_name?> do khả năng gánh team color và hiệu suất ổn định, tuy nhiên giá có thể điều chỉnh nếu xuất hiện mùa thẻ mới cùng vị trí và cùng phân khúc.
        </p>
      </div>
    </details>

    <details class="faq-item">
      <summary class="faq-question">
        Cầu thủ mùa <?=$tournament->short_name?> có bị nerf hoặc fix AI chưa?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
        hông, AI của cầu thủ mùa <?=$tournament->short_name?> chưa bị fix và các trait là vĩnh viễn.
        Các chỉ số ẩn và trait đặc trưng của cầu thủ mùa <?=$tournament->short_name?> không bị chỉnh âm thầm theo thời gian; cảm giác “yếu đi” thường đến từ thay đổi meta hoặc chiến thuật người chơi.
        </p>
      </div>
    </details>

    <details class="faq-item">
      <summary class="faq-question">
        Cầu thủ mùa <?=$tournament->short_name?> phù hợp với lối chơi nào?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
        Cầu thủ mùa <?=$tournament->short_name?> phù hợp nhất với lối chơi khai thác đúng AI và không phụ thuộc quá nhiều vào skill spam.
        </p>
      </div>
    </details>
  </div>
</section>

    <?php $this->load->view('includes/footer_v2')?>
  </main>
<script>
    var page = 1;
    $("body").on('click', '.page-link',function() {
        page = $(this).attr('data-page')
        search();
    })
    $(".filter-form select, #search").change(function() {
        search()
    })
    const input = document.getElementById('search');

    input.addEventListener('keydown', function(event) {
        if (event.key === 'Enter') {
            event.preventDefault(); // Ngăn form submit
            input.blur(); // Bỏ focus khỏi input
        }
    });
    function search() {
        var pos = $("#pos").val()
        var tournament_id = $("#tournament_id").val()
        var ovr = $("#ovr").val()
        var height = $("#height").val()
        var weight = $("#weight").val()
        var build_id = $("#build_id").val()
        var fame_id = $("#fame_id").val()
        var data = new FormData();
        var search = $("#search").val()
        data.append("pos", pos);
        data.append("page", page);
        data.append("class_id", tournament_id);
        data.append("ovr", ovr);
        data.append("height", height);
        data.append("weight", weight);
        data.append("build_id", build_id);
        data.append("fame_id", fame_id);
        data.append("q", search);
        var url = '/api/ajax/search-person'
        $.ajax({
            url: url,
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "html",
            data: data,
            success: function(response) {
                $(".show-list-person").html(response)
            },
            error: function() {
                toastr.error('Có lỗi xảy ra khi thêm vào giỏ hàng.');
            }
        });
    }
</script>
</body>
</html>