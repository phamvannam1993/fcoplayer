<!DOCTYPE html>
<html lang="vi">
<?php $this->load->view('includes/head_v2')?>
<body>
<?php $this->load->view('includes/header_v2')?>
<link rel="stylesheet" href="/assets/css/detail_v2.css?v=<?=time()?>" />
<link rel="stylesheet" href="/assets/css/list_card.css?v=<?=time()?>" />
<link rel="stylesheet" href="/assets/css/card_detail.css?v=<?=time()?>" />
<link rel="stylesheet" href="/assets/css/player_list.css?v=<?=time()?>" />
<!-- Main -->
<main>
            <!-- Breadcrumb (SEO + a11y) -->
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <ol>
      <li><a href="/">Trang chủ</a><span class="breadcrumb-icon" aria-hidden="true"></span></li>
      <li aria-current="page" class="current"><span>Players</span></li>
    </ol>
  </nav>

  <header class="tier-hero">
  <div class="tier-hero__container">

    <h1 class="tier-hero__title">
     <?= isset($title_h1) ? $title_h1 : 'Cơ Sở Dữ Liệu Cầu Thủ FC Online & Tra Cứu Chỉ Số' ?>
    </h1>
    <p class="tier-hero__desc">
      <?= isset($des) ? $des : 'Tra cứu chỉ số ẩn, Soi giá cầu thủ FO4, Top cầu thủ Meta.' ?>
    </p>
  </div>
</header>

<section class="player-filter gradient-box-bottom" aria-labelledby="player-filter-title">
  <h2 id="player-filter-title" class="sr-only">
    Bộ lọc và tìm kiếm cầu thủ
  </h2>

  <form class="filter-form" role="search" method="get" action="">
  
    <div class="filter-group">
      <label for="position" class="sr-only">Chọn vị trí</label>
      <select id="pos" class="filter-select">
        <option value="0">Vị trí</option>
        <?php foreach($positionList as $item) { ?>
          <option value="<?=$item['id']?>" <?= isset($_GET['pos']) && strtolower($_GET['pos']) == strtolower($item['name']) ? 'selected' : ''?>><?=$item['name']?></option>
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

</section>

<section class="player-list show-list-person" aria-label="Danh sách cầu thủ">
  <?php $this->load->view("front-end/ajax/show_list_player"); ?>       
</section>
<input type="hidden" id="foot" value="<?=isset($_GET['foot']) ? $_GET['foot'] : ''?>">
<div class="container" style="display:none">
    <p class="title-fco">Hướng dẫn sử dụng cơ sở dữ liệu FCO Players</p>
</div>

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
      Làm sao lọc cầu thủ lương thấp chỉ số cao?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
        Dùng bộ lọc Advanced Filter để giới hạn lương và sắp xếp theo Total Stats. Cách này giúp bạn tránh bẫy OVR, tập trung vào hiệu năng thực tế trên sân.
        </p>
      </div>
    </details>

    <details class="faq-item">
      <summary class="faq-question">
      Tìm hàng ngon giá rẻ kiểu gì?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
        Lọc theo Total Stats thay vì OVR để tìm Hidden Gem. Nhiều cầu thủ OVR thấp nhưng AI tốt – chỉ số ẩn cao – đá vượt giá tiền.
        </p>
      </div>
    </details>

    <details class="faq-item">
      <summary class="faq-question">
      Build team Real Madrid nên chọn những ai?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
        Ưu tiên các trụ cột như Ronaldo, Modrić, Kroos, Ramos, Casillas để kích team color mạnh.
        </p>
      </div>
    </details>

    <details class="faq-item">
      <summary class="faq-question">
      Tìm thủ môn ném xa kiểu thì làm sao?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
        Dùng bộ lọc theo Trait để tìm GK có khả năng ném xa chính xác. Rất hữu ích cho lối chơi phản công nhanh từ tuyến dưới.
        </p>
      </div>
    </details>

    <details class="faq-item">
      <summary class="faq-question">
      Tìm tiền vệ to con, tranh chấp khỏe kiểu Vieira?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
        Dùng bộ lọc Body Type để chọn tiền vệ có thể hình lớn và sức mạnh cao. Cách này giúp bạn build tuyến giữa đè người – cắt bóng – chống phản công hiệu quả.
      </p>
      </div>
    </details>

    <details class="faq-item">
      <summary class="faq-question">
      Khi chọn cầu thủ nên ưu tiên chỉ số hay AI?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
        Nên ưu tiên AI vì AI quyết định vị trí đứng, chạy chỗ và phản ứng trong trận. Chỉ số cao nhưng AI kém vẫn đá “ngu người”.
        </p>
      </div>
    </details>

    <details class="faq-item">
      <summary class="faq-question">
      Làm sao build team dưới 200 lương mà vẫn đá ổn?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
        Kết hợp cầu thủ lương thấp AI tốt và kích team color hợp lý. FCO Players hỗ trợ lọc lương + total stats để làm việc này nhanh hơn.
        </p>
      </div>
    </details>

    <details class="faq-item">
      <summary class="faq-question">
      Hậu vệ cánh nên ưu tiên tốc độ hay phòng ngự?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
        Nên ưu tiên tốc độ và stamina vì meta hiện tại yêu cầu lên công về thủ liên tục. Đặc biệt quan trọng với LB/RB trong sơ đồ pressing.
        </p>
      </div>
    </details>


    <details class="faq-item">
      <summary class="faq-question">
      Thủ môn OVR cao có bắt hay hơn không?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
        Không hẳn, quan trọng là chiều cao, sải tay và AI bắt bóng. Nhiều GK OVR thấp nhưng bắt rất ổn nhờ body và trait phù hợp.
        </p>
      </div>
    </details>

    <details class="faq-item">
      <summary class="faq-question">
      Người mới chơi FCO nên dùng FCO Players như thế nào cho hiệu quả?
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
        Dùng để tra cứu cầu thủ, so sánh mùa thẻ và tránh mua nhầm giá cao. Giúp người mới tiết kiệm BP ngay từ đầu, không phải “đóng học phí”.
        </p>
      </div>
    </details>

  </div>
</section>

</main>
<!-- End Main -->

<script>
    var page = 1;
    $("body").on('click', '.page-link',function() {
        page = $(this).attr('data-page')
        var foot = $("#foot").val()
        var pos = $("#pos").val()
        search();
    })
    $(".gradient-box-bottom select, #search").change(function() {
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
        var foot = $("#foot").val()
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
        data.append("foot", foot);
        data.append("weight", weight);
        data.append("build_id", build_id);
        data.append("fame_id", fame_id);
        data.append("is_list_player", true);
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
<?php $this->load->view("includes/footer_v2"); ?>
</body>
</html>