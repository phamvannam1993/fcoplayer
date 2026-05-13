<!DOCTYPE html>
<html lang="vi">
<?php $this->load->view('includes/head_v2')?>

<body>
<!-- Header -->
<?php $this->load->view('includes/header_v2')?>
<?php
    $position = $person->position;
    $person->name = $person->person_name;

    $positions = $person->positions;
   
    if (!is_array($positions)) {
        $positions = [];
    }
   
    // Nếu là 1 object đơn → convert thành array nhiều phần tử
    if (isset($person->positions['name'])) {
      $positions = [$person->positions];
      $person->positions = [$person->positions];
    }
    $propertie = $positions[0];
    $general_stats = json_decode($person->general_stats, true);
    $position_items = json_decode($person->position_items, true);
    $clb_infos = json_decode($person->clb_infos, true);
    $total_point = 0;
    $total_gk = 0;
    $attribute_values = [];
    foreach ($attributes as $attr) {
        if (isset($person->$attr) && is_numeric($person->$attr)) {
            if ($attr == 'gkdiving' || $attr == 'gkhandling' || $attr == 'gkkicking' || $attr == 'gkreflexes' || $attr == 'gkpositioning') {
                $total_gk += ($person->$attr + 3);
            }
            $attribute_values[$attr] = ($person->$attr + 3);
        }
    }

    arsort($attribute_values);
    $top3 = array_slice($attribute_values, 0, 3, true);

    foreach ($attr_names as $property => $label) {
      $base = isset($person->$property) ? $person->$property : 0;
      $level = 3; // mặc định level 3 khi load trang
      $total_point += $base + $level;
    }

    $position_items = json_decode($person->position_items, true); 
    $total_c = $total_w = $total_m = $total_gk = 0;
    $keywords_c = ['cdm', 'lm', 'rm', 'cm', 'cam'];
    $keywords_w = ['rw', 'lw', 'cff', 'st'];
    $keywords_m = ['lb', 'sw', 'rb', 'lwb', 'rwb', 'cb'];
    $keywords_gk = ['gk'];

    $max_item = $second_max_item = null;
    $min_item = $second_min_item = null;

    foreach ($position_items as $pitem) {
        $score = $pitem["text"];
        $classes = explode(' ', $pitem['class']);
        // Tìm 2 giá trị lớn nhất
        if ($max_item === null || $score > $max_item["text"]) {
            $second_max_item = $max_item;
            $max_item = ["text" => $score, "class" => $classes];
        } elseif ($second_max_item === null || $score > $second_max_item["text"]) {
            $second_max_item = ["text" => $score, "class" => $classes];
        }

        // Tìm 2 giá trị nhỏ nhất
        if ($min_item === null || $score < $min_item["text"]) {
            $second_min_item = $min_item;
            $min_item = ["text" => $score, "class" => $classes];
        } elseif ($second_min_item === null || $score < $second_min_item["text"]) {
            $second_min_item = ["text" => $score, "class" => $classes];
        }

        // Tính tổng theo nhóm từ khóa
        if (!empty(array_filter($keywords_c, fn($kw) => str_contains($pitem["class"], $kw)))) {
            $total_c += $score;
        }
        if (!empty(array_filter($keywords_w, fn($kw) => str_contains($pitem["class"], $kw)))) {
            $total_w += $score;
        }
        if (!empty(array_filter($keywords_m, fn($kw) => str_contains($pitem["class"], $kw)))) {
            $total_m += $score;
        }
        if (!empty(array_filter($keywords_gk, fn($kw) => str_contains($pitem["class"], $kw)))) {
            $total_gk += $score;
        }
    }
?>
<link rel="stylesheet" href="/assets/css/card_detail.css?v=<?=time()?>" />
<link rel="stylesheet" href="/assets/css/detail_v2.css?v=<?=time()?>" />
<main>
    <!-- Breadcrumb (SEO + a11y) -->
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <ol>
      <li><a href="/">Home</a><span class="breadcrumb-icon" aria-hidden="true"></span></li>
      <li><a href="/players">Players</a><span class="breadcrumb-icon" aria-hidden="true"></span></li>
      <?php if(!empty($person->pos_name_short)) { ?>
        <li><a href="/players?pos=<?=strtolower($person->pos_name_short)?>"><?= $person->pos_name_short ?></a><span class="breadcrumb-icon" aria-hidden="true"></span></li>
      <?php } ?>
      <li aria-current="page"><a href="/players?foot=<?=$foot?>"><?=$textFoot?></a><span class="breadcrumb-icon" aria-hidden="true"></span></li>
      <li aria-current="page"><a href="/players/<?= $person->slug ?>"><?= $person->short_name ?></a><span class="breadcrumb-icon" aria-hidden="true"></span></li>
      <li aria-current="page" class="current"><span><?= $tournament->short_name ?></span></li>
    </ol>
  </nav>

  <!-- Box profile -->
  <section class="player" aria-labelledby="player-title" itemscope>
    <meta itemprop="name" content="<?= $person->short_name ?>" />

    <!-- Left: Card image -->
    <figure class="player__panel player__panel--card">
      <article class="player-card"
              aria-labelledby="player-name-mbappe"
              itemscope
              >

        <div class="player-card__inner" style="--card-bg: url('https://cdn.fcoplayers.com/<?=$tournament->card?>')">

          <header class="player-card__top">
            <p class="player-card__rating" aria-label="Chỉ số cầu thủ">
            <?php 
                $index = 0;
                foreach ($position as $key => $value) { if($index == 0) {  $index ++; ?>
                  <span class="rating-number" itemprop="ratingValue"><?= $value + 3 ?></span>
                  <span class="rating-position" itemprop="jobTitle"><?= strtoupper($key) ?></span>
                <?php } }  ?>
            </p>
            <div id="select-fograde-gp" data-gradepoint="3">
                <button type="button" id="fo4PlayerGrade" title="FO4 Grade" class="dropdownbtn levelgradepopover box-item lv5">
                  <img src="/assets/images/blank.png" class="badgedgrade grade1">
                </button>
              </div>
            <img
              src="https://cdn.fcoplayers.com/assets/images/persons/<?=$person->image_url.'?v='.time()?>"
              alt="Ảnh minh họa cầu thủ <?= $person->short_name ?>"
              class="player-card__player"
              loading="lazy"
              decoding="async"
              width="320"
              height="320"
              itemprop="image"
            >
          </header>

          <div class="player-card__body mua-<?=$person->class_id?>">
            <h3 class="player-card__name class-<?=$person->class_id?>" id="player-name-mbappe" itemprop="name">
              <?= $person->short_name ?>
            </h3>

            <div class="player-card__meta" aria-label="Thông tin cầu thủ">
              <span class="player-card__meta-item" itemprop="nationality">
                <img src="https://cdn.fcoplayers.com/assets/images/country/<?=$country->country_id?>.png" alt="" class="meta-icon" aria-hidden="true">
              </span>

              <span class="meta-divider" aria-hidden="true"></span>

              
              <span class="player-card__meta-item" itemprop="affiliation" itemscope>
                <?php if($club) { ?>
                  <img src="https://cdn.fcoplayers.com/assets/images/country/<?=$club->country_id?>.png" alt="" class="meta-icon" aria-hidden="true">
                <?php } else { ?>
                  <img src="https://cdn.fcoplayers.com/assets/images/tournaments/<?=$person->class_id?>.png" alt="" class="meta-icon" aria-hidden="true">
                <?php }?>
              </span>
            </div>
          </div>

          <footer class="player-card__footer">
            <p class="player-card__pay">
              <span class="sr-only">Lương: </span>
              <span itemprop="age"><?=$person->pay?></span>
            </p>
          </footer>

        </div>
      </article>
    </figure>

    <!-- Right: Info -->
    <article class="player__panel player__panel--info">
      <header class="player__header">
        <h1 class="player__name">
          Review <?= $person->short_name ?>
          <span class="season-highlight">Mùa <?= $tournament->short_name ?></span>
          - Chỉ Số & Giá BP
        </h1>

     
        <ul class="player__badges" aria-label="Thông tin nhanh">
          <li><img src="https://cdn.fcoplayers.com/assets/images/tournaments/<?= $person->class_id ?>.png" alt="Mùa thẻ <?= $tournament->name ?>" loading="lazy"></li>
          <li><span class="badge badge--ghost" title="Vị trí phụ">
            <?php 
              $index = 0;
                foreach ($position as $key => $value) { if($index == 0) {  $index++;?>
                  <?= strtoupper($key) ?> <?= $value + 3 ?>
                <?php } } ?>
          </span></li>
          <li class="tab-pill"><div class="pill pill-left" title="Chỉ số 1"><span><?= $person->l_foot ?></span></div> <div class="pill pill-right" title="Chỉ số 2"><span><?= $person->r_foot ?></span></div></li>
        </ul>
      </header>
      <div class="player__grid" aria-label="Thông tin chi tiết">
        <!-- Cột trái -->
        <dl class="kv">
          <div class="kv__row">
            <dt>Năm sinh:</dt>
            <dd><time datetime="2021-11-29" itemprop="birthDate"><?= $person->bt_day ?>.<?= $person->bt_month ?>.<?= $person->bt_year ?></time></dd>
          </div>

          <div class="kv__row">
            <dt>Kỹ thuật:</dt>
            <dd>
              <span class="stars" role="img" aria-label="Kỹ thuật: <?=$person->skill?> trên 6 sao">
                <?php for($i = 1; $i <= 6; $i++) { ?>
                  <?php if($i <= $person->skill) { ?>
                    <img src="/images/icon_star_1.svg">
                  <?php } else { ?>
                    <img src="/images/icon_star_2.svg">
                  <?php } ?>
                <?php } ?>
              </span>
            </dd>
          </div>

          <div class="kv__row">
            <dt>Vị trí:</dt>
            <dd><?=$person->pos_name?></dd>
          </div>

          <div class="kv__row">
            <dt>Cân nặng:</dt>
            <dd><span itemprop="weight"><?= $person->weight ?></span> kg</dd>
          </div>
        </dl>

        <!-- Cột phải -->
        <dl class="kv">
          <div class="kv__row">
            <dt>Chiều cao:</dt>
            <dd><span itemprop="height"><?= $person->height ?></span> cm</dd>
          </div>

          <div class="kv__row">
            <dt>Thể hình:</dt>
            <dd><?= $person->build ?></dd>
          </div>

          <div class="kv__row">
            <dt>Danh tiếng:</dt>
            <dd><?= $person->fame ?></dd>
          </div>

          <div class="kv__row">
            <dt>Đào tạo:</dt>
            <dd class="counter">
              <button class="counter-btn minus" aria-label="Giảm">−</button>
              <span class="chip" aria-label="Cấp đào tạo">1</span>
              <button class="counter-btn plus" aria-label="Tăng">+</button>
            </dd>
          </div>
        </dl>
      </div>

      <a class="btn" href="/players/<?=$person->slug?>" aria-label="Xem tất cả các mùa của <?= $person->short_name ?>">
        Xem tất cả các mùa của <?= $person->short_name ?>
      </a>
    </article>
  </section>
  <section class="box-grid" aria-label="Khối chấm điểm và tín hiệu cộng đồng">
  <!-- Box: Chấm điểm -->
  <section class="box box--review" aria-labelledby="review-title" itemscope>
    <meta itemprop="datePublished" content="2026-01-15" />

    <!-- itemReviewed (có thể đổi sang Player/Item của bạn) -->
    <div itemprop="itemReviewed" itemscope class="sr-only">
      <meta itemprop="name" content="<?= $person->short_name ?>" />
    </div>

    <header class="box__head box__head--review">
      <div>
        <h2 id="review-title" class="box__title">Chấm điểm</h2>
      </div>

      <div class="score" aria-label="Điểm đánh giá <?=$point?> trên 10">
        <span class="score__value"><?=$point?></span><span class="score__sep">/</span><span class="score__max">10</span>

        <span itemprop="reviewRating" itemscope  class="sr-only">
          <meta itemprop="ratingValue" content="<?=$point?>" />
          <meta itemprop="bestRating" content="10" />
          <meta itemprop="worstRating" content="0" />
        </span>
      </div>
    </header>

    <div class="pc">
      <section class="pc__col" aria-labelledby="pros-title">
        <h3 id="pros-title" class="pc__title">Ưu điểm</h3>
        <ul class="pc__list">
          <?php foreach($top3 as $key => $value) { ?>
          <li><?=$attr_names[$key]?> (<?=$value?>)</li>
          <?php }?>
        </ul>
      </section>
      <section class="pc__col pc__col-right" aria-labelledby="cons-title">
        <h3 id="cons-title" class="pc__title">Nhược điểm</h3>
        <?php
          asort($attribute_values);
          $topMin3 = array_slice($attribute_values, 0, 3, true);        
        ?>
          <?php if(!isset($show)) { ?>
          <p style="color: #fff;">Đang cập nhật...! </p>
          <?php } else { ?>
            <ul class="pc__list">
          <?php foreach($topMin3 as $key => $value) { ?>
            <li><?=$attr_names[$key]?> (<?=$value?>)</li>
          <?php  }?>
          </ul>
          <?php  }?>
      </section>
    </div>

    <p class="box__text" itemprop="reviewBody">
      <?=$person->person_name?> mùa <?= $tournament->short_name ?> là <?=$comment?>
    </p>

  
    <p class="box__sub">
      Reviews chấm điểm bởi:
      <span itemprop="author" itemscope>
        <span itemprop="name"><a class="box__link" href="/author/han-tieu-minh-nhi">Hàn Tiêu Minh Nhi</a></span>
      </span>
    </p>
  </section>

  <!-- Box: Tín hiệu cộng đồng -->
  <section class="box box--community" aria-labelledby="community-title">
    <header class="box__head">
      <h2 id="community-title" class="box__title box__title--center">Tín hiệu cộng đồng</h2>
    </header>

    <div class="bar-head" aria-hidden="true">
      <span>Đáng tiền</span>
      <span>Phí tiền</span>
    </div>

    <!-- chỉnh --good và --bad theo % -->
    <div class="splitbar" style="--good:80; --bad:20;" role="img" aria-label="Đáng tiền 80%, Phí tiền 20%">
      <div class="splitbar__good"><span>80%</span></div>
      <div class="splitbar__bad"><span>20%</span></div>
    </div>

    <div class="meta-2">
      <p class="meta-2__item">1.200 người đang dùng</p>
      <p class="meta-2__item meta-2__item--right">Xếp hạng #3 vị trí ST</p>
    </div>

    <form class="community-form" action="/danh-gia" method="post">
      <label class="sr-only" for="user-review">Viết đánh giá của bạn</label>
      <input
        id="user-review"
        name="review"
        class="community-form__input"
        type="text"
        placeholder="Viết đánh giá của bạn"
        autocomplete="off"
      />
      <button class="community-form__btn" type="submit">Gửi</button>
    </form>
  </section>
</section>
<section class="stats" aria-labelledby="stats-title">
  <h2 id="stats-title" class="stats__title">Chỉ số cầu thủ <?= $person->short_name ?></h2>

  <div class="stats__panel">
    <!-- Top 6 nhóm chỉ số -->
    <div class="stats-top" role="list" aria-label="Nhóm chỉ số chính">
    <?php
  $stat_labels = [
      1443 => 'Tốc độ',
      1444 => 'Sút bóng',
      1445 => 'Chuyền bóng', 
      1446 => 'Rê bóng',
      1447 => 'Phòng thủ',
      1448 => 'Thể chất',
      1449 => 'TM Đổ người',
      1450 => 'TM Bắt bóng',
      1451 => 'TM Phát bóng',
      1452 => 'TM Phản xạ',
      1453 => 'TM Chọn vị trí'
  ];
  $index = 0;
  $stat_order = [1443, 1444, 1445, 1446, 1447, 1448, 1449, 1450, 1451, 1452, 1453]; // 6 stats
  foreach ($stat_order as $key):
    if (isset($general_stats[$key]) && isset($stat_labels[$key])):
      $value = $general_stats[$key] + 3;
      $base_value = $general_stats[$key];
      $index++;
      // Determine color class
      $color_class = '';
      if ($value >= 160) $color_class = 'over160';
      elseif ($value >= 150) $color_class = 'over150';
      elseif ($value >= 140) $color_class = 'over140';
      elseif ($value >= 130) $color_class = 'over130';
      elseif ($value >= 120) $color_class = 'over120';
      elseif ($value >= 110) $color_class = 'over110';
      elseif ($value >= 100) $color_class = 'over100';
      elseif ($value >= 90) $color_class = 'over90';
      elseif ($value >= 80) $color_class = 'over80';
      elseif ($value >= 70) $color_class = 'over70';
      elseif ($value >= 60) $color_class = 'over60';
      elseif ($value >= 50) $color_class = 'over50';
      elseif ($value >= 40) $color_class = 'over40';
      elseif ($value >= 30) $color_class = 'over30';
      elseif ($value >= 20) $color_class = 'over20';
      elseif ($value >= 10) $color_class = 'over10';
      else $color_class = 'over0';
  ?>
      <article class="stats-top__item class-<?=$index?>" role="listitem">
        <div class="stats-top__num <?= $color_class ?>" data-base="<?= $value ?>"><?= $value ?></div>
        <div class="stats-top__label"><?= $stat_labels[$key] ?></div>
      </article>
      <?php 
        else:
      ?>
      <?php 
        endif;
      endforeach;
      ?>
    </div>

    <!-- Dòng OVR theo vị trí -->
    <!-- Dòng OVR theo vị trí -->
<ul class="ovr-row" aria-label="Chỉ số tổng theo vị trí" role="tablist">
  <li class="ovr-row__cell">
    <div class="ovr-row__k">
      <button class="pos-tabs__tab is-muted" type="button" aria-selected="false">OVR</button>
    </div>
    <?php $ovrBoosted = (int)$person->ovr + 3; ?>
    <div class="ovr-row__v" data-base="<?= $ovrBoosted ?>"><?= $ovrBoosted ?></div>
  </li>

  <?php
    $pos_all = json_decode($person->pos_all ?? "{}", true);
    if (!is_array($pos_all)) $pos_all = [];

    $LAYOUT = [
      ["label" => "ST",     "keys" => ["st"]],
      ["label" => "L/RW",   "keys" => ["lw","rw"]],
      ["label" => "CF",     "keys" => ["cf"]],
      ["label" => "CAM",    "keys" => ["cam"]],
      ["label" => "L/RM",   "keys" => ["lm","rm"]],
      ["label" => "CM",     "keys" => ["cm"]],
      ["label" => "CDM",    "keys" => ["cdm"]],
      ["label" => "L/RWB",  "keys" => ["lwb","rwb"]],
      ["label" => "L/RB",   "keys" => ["lb","rb"]],
      ["label" => "CB",     "keys" => ["cb"]],
      ["label" => "GK",     "keys" => ["gk"]],
    ];

    $POS_COLOR = [
      "is-red"    => ["ST","CF","LW","RW"],
      "is-green"  => ["CAM","CM","CDM","LM","RM"],
      "is-blue"   => ["LWB","RWB","LB","RB","CB","SW"],
      "is-yellow" => ["GK"],
    ];

    $labelToParts = function(string $label): array {
      $label = strtoupper(str_replace(" ", "", trim($label)));
      switch ($label) {
        case "L/RW":  return ["LW","RW"];
        case "L/RM":  return ["LM","RM"];
        case "L/RWB": return ["LWB","RWB"];
        case "L/RB":  return ["LB","RB"];
        default:      return [$label];
      }
    };

    $getColorClass = function(string $label) use ($POS_COLOR, $labelToParts): string {
      $parts  = $labelToParts($label);
      $joined = implode(" ", $parts);
      foreach ($POS_COLOR as $class => $list) {
        foreach ($list as $pos) {
          if (strpos($joined, $pos) !== false) return $class;
        }
      }
      return "";
    };

    $getRating = function(array $data, array $keys): int {
      $max = 0;
      foreach ($keys as $k) {
        $v = isset($data[$k]) ? (int)$data[$k] : 0;
        if ($v > $max) $max = $v;
      }
      return $max;
    };

    // Auto chọn vị trí mạnh nhất để active + gắn ★
    $bestLabel = "ST";
    $bestVal   = -1;
    foreach ($LAYOUT as $it) {
      $val = $getRating($pos_all, $it["keys"]);
      if ($val > $bestVal) { $bestVal = $val; $bestLabel = $it["label"]; }
    }

    // Nếu bạn muốn cố định ST thì bật 2 dòng dưới và comment 2 dòng sau:
    // $activeLabel = "ST";
    // $starLabel   = "ST";
    $activeLabel = $bestLabel;
    $starLabel   = $bestLabel;

    // helper tạo id “sạch” (không ảnh hưởng CSS)
    $slugify = function(string $s): string {
      $s = strtolower($s);
      $s = preg_replace('/[^a-z0-9]+/i', '-', $s);
      return trim($s, '-');
    };
  ?>

  <?php foreach ($LAYOUT as $item): ?>
    <?php
      $label      = $item["label"];
      $rating     = $getRating($pos_all, $item["keys"]);
      $isActive   = ($label === $activeLabel) ? "true" : "false";
      $colorClass = $getColorClass($label);
      $safeLabel  = htmlspecialchars($label, ENT_QUOTES, "UTF-8");
      $tabId      = "pos-tab-" . $slugify($label) . "-" . (int)$person->id;
      $value = $rating;
      $color_class = '';
      if ($value >= 160) $color_class = 'over160';
      elseif ($value >= 150) $color_class = 'over150';
      elseif ($value >= 140) $color_class = 'over140';
      elseif ($value >= 130) $color_class = 'over130';
      elseif ($value >= 120) $color_class = 'over120';
      elseif ($value >= 110) $color_class = 'over110';
      elseif ($value >= 100) $color_class = 'over100';
      elseif ($value >= 90) $color_class = 'over90';
      elseif ($value >= 80) $color_class = 'over80';
      elseif ($value >= 70) $color_class = 'over70';
      elseif ($value >= 60) $color_class = 'over60';
      elseif ($value >= 50) $color_class = 'over50';
      elseif ($value >= 40) $color_class = 'over40';
      elseif ($value >= 30) $color_class = 'over30';
      elseif ($value >= 20) $color_class = 'over20';
      elseif ($value >= 10) $color_class = 'over10';
      else $color_class = 'over0';
    ?>
    <li class="ovr-row__cell">
      <div class="ovr-row__k">
        <button
          id="<?= $tabId ?>"
          class="pos-tabs__tab <?= $colorClass ?>"
          type="button"
          role="tab"
          aria-selected="<?= $isActive ?>"
        >
          <?= $safeLabel ?>
          <?php if ($label === $starLabel): ?>
            <span class="pos-tabs__star" aria-hidden="true">★</span>
          <?php endif; ?>
        </button>
      </div>
      <div class="ovr-row__v <?=$color_class?>" data-base="<?= $rating+3 ?>"><?= $rating+3 ?></div>
    </li>
  <?php endforeach; ?>
</ul>

 
<div class="stats-table" role="table" aria-label="Bảng chỉ số chi tiết">
  <?php
    $level = 3;         // mặc định level 3 khi load trang
    $cols  = 4;

    // hàm màu (dùng closure để tránh redeclare)
    $getStatColorClass = function(int $adjusted): string {
      if ($adjusted >= 160) return 'over160';
      if ($adjusted >= 150) return 'over150';
      if ($adjusted >= 140) return 'over140';
      if ($adjusted >= 130) return 'over130';
      if ($adjusted >= 120) return 'over120';
      if ($adjusted >= 110) return 'over110';
      if ($adjusted >= 100) return 'over100';
      if ($adjusted >= 90)  return 'over90';
      if ($adjusted >= 80)  return 'over80';
      if ($adjusted >= 70)  return 'over70';
      if ($adjusted >= 60)  return 'over60';
      if ($adjusted >= 50)  return 'over50';
      if ($adjusted >= 40)  return 'over40';
      if ($adjusted >= 30)  return 'over30';
      if ($adjusted >= 20)  return 'over20';
      if ($adjusted >= 10)  return 'over10';
      return 'over0';
    };

    // Build danh sách cell + tính tổng
    $statCells = [];
    $sumTotal  = 0;

    foreach ($attr_names as $property => $label) {
      $base     = isset($person->$property) ? (int)$person->$property : 0;
      $value    = $base + $level;                 // hiển thị base + level
      $sumTotal += $value;

      $colorClass = $getStatColorClass($value);
      $safeLabel  = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');

      // Giữ class overXXX và thêm stat-number để CSS cũ vẫn dùng được
      $statCells[] = '
        <div class="stats-table__cell" role="cell">
          <dt>'.$safeLabel.'</dt>
          <dd class="stat-number '.$colorClass.'" data-base="'.$value.'">'.$value.'</dd>
        </div>';
    }

    $N          = count($statCells);
    $rows       = (int)ceil(($N + 1) / $cols);   // +1 vì có ô "Tổng"
    $totalCells = $rows * $cols;

    for ($i = 0; $i < $totalCells; $i++) {
      if ($i % $cols === 0) echo '<div class="stats-table__row" role="row">';

      if ($i < $N) {
        echo $statCells[$i];
      } elseif ($i === $totalCells - 1) {
        // ô cuối cùng là "Tổng"
        echo '
          <div class="stats-table__cell stats-table__cell--sum" role="cell">
            <dt>Tổng</dt>
            <dd class="sum total-all" data-sum="'.$sumTotal.'">'.$sumTotal.'</dd>
          </div>';
      } else {
        // ô trống để đủ 4 cột
        echo '
          <div class="stats-table__cell" role="cell">
            <span>&nbsp;</span><strong>&nbsp;</strong>
          </div>';
      }

      if ($i % $cols === $cols - 1) echo '</div>';
    }
  ?>
</div>


    <!-- Chỉ số ẩn -->
    <section class="hidden" aria-labelledby="hidden-title">
      <h3 id="hidden-title" class="hidden__title">Chỉ số ẩn</h3>
      <ul class="hidden__icons" aria-label="Danh sách chỉ số ẩn">
        <?php foreach ($traitPersons as $key => $traitPer) { ?>
          <li class="hidden__icon" aria-label="Chỉ số ẩn <?=$key+1?>"><img src="<?= $traitPer["trait"]->icon ?>" alt="<?= $traitPer["trait"]->name ?>" title=""
            data-toggle="tooltip" class="img-fluid" data-original-title="<?= $traitPer["trait"]->name ?>">
          </li>
        <?php } ?>
      </ul>
    </section>
  </div>
</section>

<section class="club-history" aria-labelledby="club-history-title">
  <h2 id="club-history-title" class="club-history__title">Câu lạc bộ đã từng tham gia</h2>

  <div class="club-history__panel">
    <table class="club-table">
      <thead>
        <tr>
          <th scope="col">Năm</th>
          <th scope="col">Câu lạc bộ</th>
        </tr>
      </thead>

      <tbody>
        <?php
          $clb_infos = json_decode($person->clb_infos, true);
          $unique_clb_infos = [];
          foreach ($clb_infos as $info) {
              $key = $info['year'] . '|' . $info['clb'];
              $unique_clb_infos[$key] = $info; // key trùng sẽ bị ghi đè
          }
          
          // Chuyển về mảng thường
          $clb_infos = array_values($unique_clb_infos);
        ?>
        <?php foreach ($clb_infos as $clb_info) { ?>
          <tr>
            <td><?= $clb_info["year"] ?></td>
            <td>
              <?php if (!empty($clb_info["img_url"])) { ?>
                <a class="club">
                  <img class="club__logo" src="<?= $clb_info["img_url"] ?>" loading="lazy" width="22" height="22" alt="Logo <?= $clb_info["clb"] ?>"/>
                  <span class="club__name"><?= $clb_info["clb"] ?></span>
                </a>
              <?php } else { ?>
                <a class="club">
                  <span class="club__name"><?= $clb_info["clb"] ?></span>
                </a>
              <?php } ?>
            </td>
          </tr>
        <?php } ?>  
      </tbody>
    </table>
  </div>
</section>

<section class="rec" aria-labelledby="rec-title">
  <h2 id="rec-title" class="rec__title">Có thể bạn cũng thích</h2>

  <div class="meta-grid">
      <?php foreach($persons as $person) { ?>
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
            foreach ($position as $key => $value) { if($index == 0) { $index++; ?>
                <span class="rating-number"><?= $value + 3 ?></span>
                <span class="rating-position"><?= strtoupper($key) ?></span>
            <?php } } ?>
              
            </div>

            <img
              src="https://cdn.fcoplayers.com/assets/images/persons/<?=$person['image_url'].'?v=1236' ?>"
              alt="<?=$person['short_name']?>"
              class="player-card__player"
              loading="lazy"
            />
          </div>
        </a>
          <a href="<?=$redirectUrl?>">
          <div class="player-card__body">
            <h3 class="player-card__name class-<?=$person['class_id']?>"><?=$person['short_name']?></h3>

            <div class="player-card__meta">
              <img src="https://cdn.fcoplayers.com<?=$person['country_icon']?>"
                            alt="<?=$person['country_name']?>" class="meta-icon" />
              <span class="meta-divider"></span>
              <?php if(isset($person['icon_clb']) && !empty($person['icon_clb'])) { ?>
                <img  src="https://cdn.fcoplayers.com<?=$person['icon_clb']?>" alt="Câu lạc bộ" class="meta-icon" />
                <?php } else { ?>
                  <img  src="https://cdn.fcoplayers.com/assets/images/tournaments/<?=$person['class_id']?>.png" alt="Câu lạc bộ" class="meta-icon" />
                  <?php } ?>
            </div>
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

<section class="cmt" aria-labelledby="cmt-title">
  <!-- Top: login + editor -->
  <div class="cmt-top">
    <aside class="cmt-login" aria-label="Đăng nhập nhanh">
      <button class="btn-login" type="button">Đăng nhập nhanh</button>

      <ul class="social" aria-label="Chọn phương thức đăng nhập">
        <li><button class="social__btn" type="button" aria-label="Đăng nhập Google"><img src="/images/icon_gg.svg"></button></li>
        <li><button class="social__btn" type="button" aria-label="Đăng nhập Facebook"><img src="/images/icon_fb.svg"></button></li>
        <li><button class="social__btn" type="button" aria-label="Đăng nhập line"><img src="/images/icon_line.svg"></button></li>
        <li><button class="social__btn" type="button" aria-label="Đăng nhập chat"><img src="/images/icon_chat.svg"></button></li>
      </ul>
    </aside>

    <form class="cmt-editor" action="/binh-luan" method="post" aria-label="Thêm bình luận">
      <label class="sr-only" for="comment">Nội dung bình luận</label>
      <textarea id="comment" name="comment" class="cmt-editor__textarea" placeholder="Add comment..." rows="3"></textarea>

      <div class="cmt-editor__bar">
        <div class="cmt-tools" aria-label="Công cụ soạn thảo">
          <button type="button" class="tool" aria-label="In đậm"><strong>B</strong></button>
          <button type="button" class="tool" aria-label="In nghiêng"><em>I</em></button>
          <button type="button" class="tool" aria-label="Gạch chân"><u>U</u></button>
          <button type="button" class="tool" aria-label="Chèn liên kết">🔗</button>
          <button type="button" class="tool" aria-label="Chèn emoji">☺</button>
          <button type="button" class="tool" aria-label="Gắn thẻ">@</button>
        </div>

        <button class="btn-send" type="submit">Gửi</button>
      </div>
    </form>
  </div>

  <!-- Box: comment list -->
  <section class="cmt-box" aria-label="Danh sách bình luận">
    <header class="cmt-head">
      <div class="cmt-head__left">
        <h2 id="cmt-title" class="cmt-title">
          Bình luận <span class="badge-count" aria-label="Tổng số bình luận">66</span>
        </h2>
      </div>

      <div class="cmt-head__right">
        <label class="sr-only" for="sort">Sắp xếp bình luận</label>
        <select id="sort" name="sort" class="cmt-sort" aria-label="Sắp xếp">
          <option value="new" selected>Mới nhất</option>
          <option value="top">Nổi bật</option>
          <option value="old">Cũ nhất</option>
        </select>
      </div>
    </header>

    <ol class="cmt-list">
      <!-- Comment 1 -->
      <li class="cmt-item" id="cmt-1">
        <article class="comment">
          <img class="comment__ava" src="/images/av1.svg" alt="Ảnh đại diện của Huy Hoàng" loading="lazy" width="44" height="44" />

          <div class="comment__main">
            <header class="comment__meta">
              <h3 class="comment__name">Huy Hoàng</h3>
              <p class="comment__time">
                <time datetime="2026-12-12T11:54:00+07:00">12.12.2026</time>
                <span class="dot" aria-hidden="true">·</span>
                <span>AT 11:54 AM</span>
              </p>
            </header>

            <p class="comment__text">
              Cập nhật dữ liệu cầu thủ nhiều mùa thẻ mới cầu thủ FC Online Cập nhật dữ liệu cầu thủ nhiều mùa thẻ mới
            </p>

            <footer class="comment__actions" aria-label="Hành động bình luận">
              <button type="button" class="act" aria-label="Thích">👍 <span>99</span></button>
              <button type="button" class="act" aria-label="Không thích">👎 <span>01</span></button>
              <a class="act act--link" href="#reply-1" aria-label="Trả lời bình luận">Reply</a>
            </footer>

            <!-- Reply list -->
            <ol class="reply-list" aria-label="Trả lời">
              <li class="reply-item" id="reply-1">
                <article class="comment comment--reply">
                  <img class="comment__ava" src="/images/ava2.svg" alt="Ảnh đại diện của Liam Rubicorn" loading="lazy" width="38" height="38" />
                  <div class="comment__main">
                    <header class="comment__meta">
                      <h3 class="comment__name">Liam Rubicorn</h3>
                      <p class="comment__time">
                        <time datetime="2026-12-12T11:54:00+07:00">12.12.2026</time>
                        <span class="dot" aria-hidden="true">·</span>
                        <span>AT 11:54 AM</span>
                      </p>
                    </header>

                    <p class="comment__text">
                      Cập nhật dữ liệu cầu thủ nhiều mùa thẻ mới cầu thủ FC Online Cập nhật dữ liệu cầu thủ nhiều mùa
                    </p>

                    <footer class="comment__actions" aria-label="Hành động trả lời">
                      <button type="button" class="act" aria-label="Thích">👍 <span>99</span></button>
                      <button type="button" class="act" aria-label="Không thích">👎 <span>01</span></button>
                      <a class="act act--link" href="#reply-1" aria-label="Trả lời">Reply</a>
                    </footer>
                  </div>
                </article>
              </li>
            </ol>
          </div>
        </article>
      </li>

      <!-- Comment 2 -->
      <li class="cmt-item" id="cmt-2">
        <article class="comment">
          <img class="comment__ava" src="/images/ava2.svg" alt="Ảnh đại diện của Thanh Trương" loading="lazy" width="44" height="44" />
          <div class="comment__main">
            <header class="comment__meta">
              <h3 class="comment__name">Thanh Trương</h3>
              <p class="comment__time">
                <time datetime="2026-12-12T11:54:00+07:00">12.12.2026</time>
                <span class="dot" aria-hidden="true">·</span>
                <span>AT 11:54 AM</span>
              </p>
            </header>

            <p class="comment__text">
              Cập nhật dữ liệu cầu thủ nhiều mùa thẻ mới cầu thủ FC Online Cập nhật dữ liệu cầu thủ nhiều mùa thẻ mới
            </p>

            <footer class="comment__actions" aria-label="Hành động bình luận">
              <button type="button" class="act" aria-label="Thích">👍 <span>99</span></button>
              <button type="button" class="act" aria-label="Không thích">👎 <span>01</span></button>
              <a class="act act--link" href="#cmt-2" aria-label="Trả lời bình luận">Reply</a>
            </footer>
          </div>
        </article>
      </li>
    </ol>
  </section>
</section>

<section class="faq-section" aria-labelledby="faq-title">
  <h2 id="faq-title" class="faq-heading">
    HỎI ĐÁP NHANH
  </h2>

  <div class="faq-list">
    <?php foreach($question2 as $question) { ?>
    <details class="faq-item">
      <summary class="faq-question">
        <?=$question['question']?>
        <span class="faq-icon" aria-hidden="true"><img src="/images/faq-icon-2.svg"></span>
      </summary>
      <div class="faq-answer">
        <p>
          <?=$question['answer']?>
        </p>
      </div>
    </details>
    <?php } ?>
  </div>
</section>

</main>
<aside id="grade-tooltip" class="grade-tooltip" role="dialog" aria-labelledby="grade-tooltip-title" aria-hidden="true">
      <header class="tooltip-header">
          <h2 id="grade-tooltip-title">FO4 Grade Level</h2>
          <button class="tooltip-close" aria-label="Đóng">&times;</button>
      </header>
      <div class="line"></div>
      <div class="tooltip-grid box-level" role="menu">
          <button class="grade g1 title" role="menuitem" aria-label="Cấp độ 1">Level</button>
          <button class="grade g1 active" data-id="1"  data-level-type="1"role="menuitem" aria-label="Cấp độ 1">1</button>
          <button class="grade g2" data-id="2" data-level-type="1" role="menuitem" aria-label="Cấp độ 2">2</button>
          <button class="grade g3" data-id="3" data-level-type="1" role="menuitem" aria-label="Cấp độ 3">3</button>
          <button class="grade g4" data-id="4" data-level-type="1" role="menuitem" aria-label="Cấp độ 4">4</button>
          <button class="grade g5" data-id="5" data-level-type="1" role="menuitem" aria-label="Cấp độ 5">5</button>
      </div>
      <div class="tooltip-grid box-grade" role="menu">
          <button class="grade g1 title" role="menuitem" aria-label="Cấp độ 1">Grade</button>
          <button class="grade g1 active" data-id="1" role="menuitem" aria-label="Cấp độ 1">+1</button>
          <button class="grade g2" data-id="2" role="menuitem" aria-label="Cấp độ 2">+2</button>
          <button class="grade g3" data-id="3" role="menuitem" aria-label="Cấp độ 3">+3</button>
          <button class="grade g4" data-id="4" role="menuitem" aria-label="Cấp độ 4">+4</button>
          <button class="grade g5" data-id="5" role="menuitem" aria-label="Cấp độ 5">+5</button>
          <button class="bg-unset"></button>
          <button class="grade g6" data-id="6" role="menuitem" aria-label="Cấp độ 6">+6</button>
          <button class="grade g7" data-id="7" role="menuitem" aria-label="Cấp độ 7">+7</button>
          <button class="grade g8" data-id="8" role="menuitem" aria-label="Cấp độ 8">+8</button>
          <button class="grade g9"  data-id="9" role="menuitem" aria-label="Cấp độ 9">+9</button>
          <button class="grade g10"  data-id="10" role="menuitem" aria-label="Cấp độ 10">+10</button>
          <button class="bg-unset"></button>
          <button class="grade g11"  data-id="11" role="menuitem" aria-label="Cấp độ 11">+11</button>
          <button class="grade g12"  data-id="12" role="menuitem" aria-label="Cấp độ 12">+12</button>
          <button class="grade g13"  data-id="13" role="menuitem" aria-label="Cấp độ 13">+13</button>
      </div>
    
      <!-- <div class="tooltip-arrow" aria-hidden="true"></div> -->
  </aside>
  <script>
     const levelType1 = <?= json_encode($levelType1) ?>;
    var level_type = 1
    var level_all = 1
    var level_person = 1
  $(document).ready(function() {
    function updateStats() {
      let total = 0;
      var level = level_person
      console.log(level, level_all)
      const maxStat = 125;

      // Cập nhật các chỉ số chi tiết (nếu có)
      $('.stat-number').not('.total-all').each(function() {
        const base = parseInt($(this).data('base')) || 0;
  
        var updated = base + levelType1[level]
        if(level_all > 1) {
          updated = updated + level_all - 1
        }
        // Remove all color classes and add new one
        $(this).removeClass(
          'over0 over10 over20 over30 over40 over50 over60 over70 over80 over90 over100 over110 over120 over130 over140 over150 over160'
        );
        $(this).addClass(getColorClass(updated));
        $(this).text(updated);
        total += updated;
      });

      $('.position-badge').each(function() { 
        var name = $(this).attr('data-pos')
        var base = parseInt($(this).attr('data-base')) || 0;
        var updated = base + levelType1[level]
        if(level_all > 1) {
          updated = updated + level_all - 1
        }
        var text = name+' '+updated
        $(this).text(text);
      })

       $('.ovr-row__v, .stats-top__num').each(function() {
          const base = parseInt($(this).data('base')) || 0;
          var updated = base + levelType1[level]
          if(level_all > 1) {
            updated = updated + level_all - 1
          }
          // Remove all color classes
          $(this).removeClass(
            'over0 over10 over20 over30 over40 over50 over60 over70 over80 over90 over100 over110 over120 over130 over140 over150 over160'
          );

          // Add new color class based on value
          $(this).addClass(getColorClass(updated));

          // Update text
          $(this).text(updated);
        });

      $('span.RM[data-base][data-pos]').each(function() {
        const base = parseInt($(this).data('base')) || 0;
        const pos = $(this).data('pos') || '';
        var updated = base + levelType1[level]
        if(level_all > 1) {
          updated = updated + level_all - 1
        }
        $(this).text(`${pos} ${updated}`);
      });

      // Cập nhật 6 chỉ số tổng quan trong legend
      $('.legend-value[data-base]').each(function() {
        const base = parseInt($(this).data('base')) || 0;
        var updated = base + levelType1[level]
        if(level_all > 1) {
          updated = updated + level_all - 1
        }
        $(this).text(updated);
      });

      // Cập nhật main stats table
      if (typeof updateMainStats === 'function') {
        updateMainStats(level);
      }

      $('.position-image .val').each(function() {
        var base = parseFloat($(this).data('base'));
        if (isNaN(base)) base = 0;
        var newValue = base + levelType1[level]
        if(level_all > 1) {
          newValue = newValue + level_all - 1
        }
        // Cập nhật giá trị trong div
        $(this).find('.pos-val').text(newValue);
      });
      // Cập nhật chiều dài thanh
      $('.stat-fill[data-type="bar"]').each(function() {
        const base = parseInt($(this).data('base')) || 0;
        var updated = base + levelType1[level]
        if(level_all > 1) {
          updated = updated + level_all - 1
        }
        const percent = (updated * 100 / maxStat).toFixed(1);
        $(this).css('width', percent + '%');
      });

      // Cập nhật tổng nếu cần
      $('.total-all').text(total);
    }

    // Gọi lần đầu khi trang load
    updateStats();


  $(document).on('click', '.box-item', function (e) {
    e.preventDefault();
    // Vị trí phần tử được click
    const btn = $(this);
    const offset = btn.offset();
    
    // Hiển thị tooltip tại vị trí đó
    const tooltip = $('#grade-tooltip');
    tooltip.css({
        top: offset.top + btn.outerHeight() + 8,
        left: offset.left - tooltip.outerWidth()/2 + btn.outerWidth()/2
    }).fadeIn(150);
    
      tooltip.attr('data-level', btn.text().trim()); // Lưu level hiện tại
  });

  $(document).on('click', '.tooltip-close', function () {
    $('#grade-tooltip').fadeOut(150);
  });

  $(document).on('click', '.grade', function () {
    const level_type = $(this).attr('data-level-type');
    const grade = $(this).text();
    const num = parseInt(grade.replace('+', ''), 10);
    if(parseInt(level_type) == 1) {
      for(var i = 0; i <= 5; i++) {
        $('.levelcircle').removeClass('lv'+i)
        $('.levelgradepopover').removeClass('lv'+i)
      }
      $('.levelcircle, .levelgradepopover').addClass('lv'+num)
      $(".box-level .grade").removeClass('active')
      $(this).addClass('active')
      level_all = parseInt(num)
      $(".chip").text(num);
    } else {
      for(var i = 0; i <= 13; i++) {
        $('.badgedgrade').removeClass('grade'+i)
      }
      $('.badgedgrade').addClass('grade'+num)
      level_person = parseInt(num)
      $(".box-grade .grade").removeClass('active')
      $(this).addClass('active')
    }
    updateStats();
    // $('#grade-tooltip').fadeOut(150);
  });
  const tooltip = document.getElementById('grade-tooltip');
  document.addEventListener('click', function (e) {
    const trigger = e.target.closest('.box-item'); // kiểm tra có click vào nút .box-item không

    if (trigger) {
      e.stopPropagation();
      // Hiện tooltip
      tooltip.style.display = 'block';
      tooltip.setAttribute('aria-hidden', 'false');

      // Đặt tooltip gần nút được click (tuỳ chọn)
      const rect = trigger.getBoundingClientRect();
      tooltip.style.top = rect.bottom + window.scrollY + 'px';
      tooltip.style.left = rect.left + window.scrollX + 'px';
      return; // dừng lại, không chạy đoạn ẩn bên dưới
    }

    // Nếu click ra ngoài tooltip => ẩn tooltip
    if (tooltip.style.display === 'block' && !tooltip.contains(e.target)) {
      tooltip.style.display = 'none';
      tooltip.setAttribute('aria-hidden', 'true');
    }
  });
  var total = 0;
  $(".stat-number").each(function() {
    total = total + parseInt($(this).text())
  })
  $(".total-all").text(total)

  // Function to get color class based on value
  function getColorClass(value) {
    if (value >= 160) return 'over160';
    if (value >= 150) return 'over150';
    if (value >= 140) return 'over140';
    if (value >= 130) return 'over130';
    if (value >= 120) return 'over120';
    if (value >= 110) return 'over110';
    if (value >= 100) return 'over100';
    if (value >= 90) return 'over90';
    if (value >= 80) return 'over80';
    if (value >= 70) return 'over70';
    if (value >= 60) return 'over60';
    if (value >= 50) return 'over50';
    if (value >= 40) return 'over40';
    if (value >= 30) return 'over30';
    if (value >= 20) return 'over20';
    if (value >= 10) return 'over10';
    return 'over0';
  }

    $(".counter-btn.minus").click(function() {
      var chip = parseInt($(".chip").text());
      if(chip <= 1) {
        return false
      }
      $(".chip").text(chip-1);
      triggerClick()
    })

    $(".counter-btn.plus").click(function() {
      var chip = parseInt($(".chip").text());
      if(chip >= 5) {
        return false
      }
      $(".chip").text(chip+1);
      triggerClick()
    })

    function triggerClick() {
      var chip = $(".chip").text();
      $(".box-level .grade").each(function() {
        var id = $(this).attr('data-id')
        if(chip == id) {
          $(this).trigger('click')
        }
      })
    }
  });
  </script>
<?php $this->load->view('includes/footer_v2')?>
</body>
</html>