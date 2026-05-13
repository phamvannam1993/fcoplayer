<!DOCTYPE html>
<html lang="vi">
<?php $this->load->view('includes/head_v2')?>

<body style="background-color: #000">
  <!-- Header -->
  <?php $this->load->view('includes/header_v2')?>
  <link rel="stylesheet" href="/assets/css/detail_v2.css?v=<?=time()?>" />
  <?php
    $position = $person->position;
    $person->name = $person->person_name;
    $propertie = $person->positions[0];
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
  <main id="main-content">
  <!-- Breadcrumb -->
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <div class="container">
      <ol class="breadcrumb-nav">
        <li class="breadcrumb-group">
          <a href="/" class="breadcrumb-link breadcrumb-home">Trang chủ</a>
          <span class="breadcrumb-icon" aria-hidden="true"></span>
        </li>
        <li class="breadcrumb-group">
          <a href="/players" class="breadcrumb-link breadcrumb-player">Cầu thủ</a>
          <span class="breadcrumb-icon" aria-hidden="true"></span>
        </li>
        <li class="breadcrumb-group">
          <span class="breadcrumb-current" aria-current="page">Chi tiết cầu thủ</span>
        </li>
      </ol>
    </div>
  </nav>
  <!-- Hero Section -->
  <section class="hero" aria-labelledby="hero-title">
    <div class="container">
      <div class="hero-content">
        <h1 id="hero-title" class="hero-title">
          <?=$title?>
        </h1>

        <article class="player-card">
          <!-- Player Name -->

          <!-- Main Content -->
          <div class="player-content">
            <!-- Left: Player Image -->
            <figure class="player-image">
              <!-- Position badges inside image box -->
              <div class="position-badges">
                <?php 
                foreach ($person->positions as $proper) { ?>
                <span class="position-badge" data-pos="<?= $proper["name"] ?>"
                  data-base="<?= $position[$proper["slug"]] + 3 ?>"><?= $proper["name"] ?>
                  <?= $position[$proper["slug"]] + 3 ?></span>
                <?php } ?>
              </div>
              <img src="https://cdn.fcoplayers.com/assets/players-banner/<?=$person->id?>.jpg?v=<?=time()?>"
                alt="<?= $person->short_name ?> - Nghiền FC Online" />
            </figure>

            <!-- Right: Player Info -->
            <div class="player-info">
              <div class="play-info-heading d-flex justify-content-between align-items-center">
                <h2 class="player-name"><?= $person->short_name ?></h2>
                <div class="play-info__level-selector">
                  <div id="select-folevel-gp" data-level="1">
                    <button type="button" id="fo4PlayerLevel" title="FO4 Level" class="btn dropdownbtn levelgradepopover box-item lv1">
                      <img src="/assets/images/blank.png" class="levelcircle lv1">
                    </button>
                  </div>
                  <div id="select-fograde-gp" data-gradepoint="3">
                    <button type="button" id="fo4PlayerGrade" title="FO4 Grade" class="btn dropdownbtn levelgradepopover box-item lv5">
                      <img src="/assets/images/blank.png" class="badgedgrade grade1">
                    </button>
                  </div>
                </div>
              </div>
              <dl class="info-grid">
                <div class="info-item">
                  <dt class="label">Ngày sinh:</dt>
                  <dd class="value"><?= $person->bt_day ?>.<?= $person->bt_month ?>.<?= $person->bt_year ?></dd>
                </div>
                <div class="info-item">
                  <dt class="label">Giá:</dt>
                  <dd class="value price-value"><?= number_format($person->price, 0, '', '.') ?>đ</dd>
                </div>
                <div class="info-item">
                  <dt class="label">Loại thẻ:</dt>
                  <dd class="value card-type"><?= $tournament->short_name ?></dd>
                </div>
                <div class="info-item">
                  <dt class="label">Vị trí:</dt>
                  <dd class="value card-type"><?=$person->pos_name?></dd>
                </div>

                <div class="info-item">
                  <dt class="label">CLB:</dt>
                  <dd class="value position-name">
                    <?php if(isset($club) && !empty($club)) { ?>
                    <img src="/assets/images/country/<?=$club->country_id?>.png" alt="club-img" width="20" height="20">
                    <?php } else { ?>
                      Chưa có
                    <?php } ?>
                  </dd>
                </div>
                <div class="info-item">
                  <dt class="label">Cân nặng:</dt>
                  <dd class="value"><?= $person->weight ?> kg</dd>
                </div>
                <div class="info-item">
                  <dt class="label">Chiều cao:</dt>
                  <dd class="value"><?= $person->height ?> cm</dd>
                </div>
                <div class="info-item">
                  <dt class="label">Thể hình:</dt>
                  <dd class="value"><?= $person->build ?></dd>
                </div>
                <div class="info-item">
                  <dt class="label">Danh tiếng:</dt>
                  <dd class="value fame-level"><?= $person->fame ?></dd>
                </div>
                <div class="info-item">
                  <dt class="label">Số lượng:</dt>
                  <div class="quantity-controls" role="group" aria-label="Điều chỉnh số lượng">
                    <button type="button" class="quantity-btn minus" aria-label="Giảm số lượng">−</button>
                    <dd class="quantity-value" aria-live="polite">1</dd>
                    <button type="button" class="quantity-btn plus" aria-label="Tăng số lượng">+</button>
                  </div>
                </div>
              </dl>
              <div class="play-info__action-buttons">
                <button type="button" class="play-info__btn play-info__btn--primary btn-buy-now"
                  data-person-id="<?=$person->person_id?>" data-type="1" aria-label="Mua ngay <?= $person->short_name ?>">
                  <span>MUA NGAY</span>
                </button>
                <button type="button" class="play-info__btn play-info__btn--secondary btn-add-cart" data-type="0"
                  data-person-id="<?=$person->person_id?>" aria-label="Thêm <?= $person->short_name ?> vào giỏ hàng">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="25" viewBox="0 0 24 25" fill="none" aria-hidden="true">
                    <path
                      d="M7.77504 22.2182C8.31175 22.2182 8.74685 21.7831 8.74685 21.2463C8.74685 20.7096 8.31175 20.2745 7.77504 20.2745C7.23832 20.2745 6.80322 20.7096 6.80322 21.2463C6.80322 21.7831 7.23832 22.2182 7.77504 22.2182Z"
                      stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path
                      d="M18.4645 22.2182C19.0012 22.2182 19.4363 21.7831 19.4363 21.2463C19.4363 20.7096 19.0012 20.2745 18.4645 20.2745C17.9278 20.2745 17.4927 20.7096 17.4927 21.2463C17.4927 21.7831 17.9278 22.2182 18.4645 22.2182Z"
                      stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path
                      d="M1.99219 2.83044H3.93582L6.52084 14.9004C6.61567 15.3424 6.86163 15.7376 7.21638 16.0178C7.57113 16.2981 8.01248 16.4459 8.46447 16.4358H17.9688C18.4111 16.4351 18.84 16.2835 19.1846 16.0061C19.5291 15.7287 19.7687 15.3421 19.8638 14.9101L21.4673 7.68951H4.97566"
                      stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                  <span>Giỏ hàng</span>
                </button>
              </div>
            </div>
          </div>
        </article>
        <nav class="accordion" role="navigation" aria-label="Điều hướng thông tin cầu thủ">
          <div class="container">
            <div class="horizontal-accordion-container">
              <button type="button" class="accordion-item" data-target="#chisocauthu" aria-controls="chisocauthu">Chỉ số cầu thủ</button>
              <div class="divider" aria-hidden="true"></div>
              <button type="button" class="accordion-item" data-target="#vitri" aria-controls="vitri">Vị trí phù hợp</button>
              <div class="divider" aria-hidden="true"></div>
              <button type="button" class="accordion-item" data-target="#chiSoAn" aria-controls="chiSoAn">Chỉ số ẩn</button>
              <div class="divider" aria-hidden="true"></div>
              <button type="button" class="accordion-item" data-target="#muathe" aria-controls="muathe">Mùa thẻ cầu thủ</button>
              <div class="divider" aria-hidden="true"></div>
              <button type="button" class="accordion-item" data-target="#clb" aria-controls="clb">CLB thi đấu</button>
              <div class="divider" aria-hidden="true"></div>
              <button type="button" class="accordion-item" data-target="#faqs" aria-controls="faqs">FAQs</button>
            </div>
          </div>
        </nav>
        <div class="sale-banner" role="region" aria-label="Thông tin khuyến mãi">
          <span class="sale-text">
            Giảm giá nếu thêm ≥ X cầu thủ. Cho tới ngày 01.12.2025 Sale ...
          </span>
          <button type="button" class="btn-upsell">Upsell</button>
        </div>
      </div>
    </div>
  </section>
  <?php  $version = isset($person->version) ?  $person->version : 0;?>
  <?php if(!empty($person->content)) { ?>
    <section class="player-description" aria-labelledby="description-title">
      <div class="container">
        <div class="description-content">
          <h2 id="description-title" class="sr-only">Mô tả cầu thủ <?= $person->name ?></h2>
          <div class="description-text">
              <?=$person->content?>
          </div>
        </div>
      </div>
    </section>
  <?php } else if($version == 0) { ?>
  <!-- Player Description -->
  <section class="player-description" aria-labelledby="description-title">
    <div class="container">
      <div class="description-content">
        <h2 id="description-title" class="sr-only">Mô tả cầu thủ <?= $person->name ?></h2>
        <div class="description-text">
          <?php 
          $y_last = explode('~', $clb_infos[0]['year']);
                        $y_first = explode('~', $clb_infos[count($clb_infos) - 1]['year']);
                        $clb_last = $clb_infos[0]['clb'];
                        $clb_first = $clb_infos[count($clb_infos) - 1]['clb'] ?>
          <p><?= $person->name ?> mùa thẻ <?= $tournament->short_name ?>  mang quốc tịch <?= $country->name ?>, sinh ngày
            <?= $person->bt_day ?>.<?= $person->bt_month ?>.<?= $person->bt_year ?>, cao <?= $person->height ?>, nặng
            <?= $person->weight ?>kg. <?= $person->name ?> mùa <?= $tournament->name ?> ở level 1 sở hữu tổng chỉ số <strong
              style="color:#479ce2;font-weight: 700;"><?= $total_point ?></strong> với các điểm mạnh
            <?php $tam = 1; foreach ($top3 as $key => $val) { ++$tam; echo $attr_names[$key] . ' (<strong style="color:#479ce2;font-weight: 700;">' . ($val) . '</strong>)' . (($tam == 3) ? ', và ' : ', ');} ?>.
            Vị trí phù hợp nhất của <?= $person->name ?>: <strong
              style="color:#42d99e;font-weight: 700;"><?= $propertie["name"] ?></strong>. <?= $person->name ?> FC Online mùa
            <?= $tournament->short_name ?> có các chỉ số ẩn
            <?php foreach ($traitPersons as $key => $traitPer) {if ($key < 3) {echo (($key == 0) ? '' : (($key == 2) ? ', và ' : ', ')) . $traitPer["trait"]->name; }} ?>.
            <?= $person->name ?> FC Online góp mặt trong <strong
              style="color:#479ce2;font-weight: 700;"><?= count($listPerson) + 1 ?></strong> mùa thẻ, nổi bật nhất là <?= count($listPerson) == 0 ? $tournament->short_name : '' ?>
            <?php foreach ($listPerson as $key => $pesionItem) {if ($key < 3) {echo (($key == 0) ? '' : (($key == 2) ? ', và ' : ', ')) . $pesionItem["tournament"]->name; } } ?>.
            <?= $person->name ?> đã tham gia <strong
              style="color:#479ce2;font-weight: 700;"><?= count($clb_infos) ?></strong> CLB, gần nhất là
            <?= $clb_last ?>.</p>

          <ul class="custom-list">
            <li><strong>Thông tin cơ bản:</strong> <?= $person->name ?> mùa thẻ <?= $tournament->short_name ?> sinh ngày
              <?= $person->bt_day ?>.<?= $person->bt_month ?>.<?= $person->bt_year ?>, quốc tịch <?= $country->name ?>,
              cao <?= $person->height ?>cm và nặng <?= $person->weight ?>kg. Trong game FO4, anh được xếp thể hình
              <?php if ($person->height > 180) { ?>cao
              lớn<?php } elseif ($person->height >= 160 && $person->height <= 180) { ?>nhỏ gọn<?php } else { ?>khiêm
              tốn<?php } ?> với mức danh tiếng <?= $person->fame ?>.</li>
            <li><strong>Chỉ số nổi bật:</strong> Trong mùa <?= $tournament->name ?> FO4, <?= $person->name ?> sở hữu
              <?php $tam = 1; foreach ($top3 as $key => $val) {++$tam;echo $attr_names[$key] . ' (<strong style="color:#479ce2;font-weight: 700;">' . ($val) . '</strong>)' . (($tam == 3) ? ', và ' : ', ');  } ?>,
              cùng tổng chỉ số <strong style="color:#479ce2;font-weight: 700;"><?= $total_point ?></strong>. Đây là các
              chỉ số nền tảng tạo nên lối chơi đặc trưng FC Online.</li>
            <li><strong>Vị trí thi đấu:</strong> <?= $person->name ?> mùa <?= $tournament->name ?> chơi hiệu quả nhất ở
              vị trí <?= $positions[$propertie["name"]] ?>, khá tròn vai khi đá <strong
                style="color: #42d99e;font-weight: 700;"><?= strtoupper($second_max_item['class'][1] . ', ' . $max_item['class'][1]) ?></strong>,
              nhưng kém hiệu quả ở <strong
                style="color: #42d99e;font-weight: 700;"><?= strtoupper($second_min_item['class'][1] . ', ' . $min_item['class'][1]) ?></strong>.
            </li>
            <li><strong>Chỉ số ẩn:</strong> <?= $person->name ?> FC Online mùa <?= $tournament->name ?> có các chỉ số ẩn quan
              trọng như
              <?php foreach ($traitPersons as $key => $traitPer) { if ($key < 3) { echo(($key == 0) ? '' : (($key == 2) ? ', và ' : ', ')) . $traitPer["trait"]->name; }} ?>,
              giúp gia tăng hiệu quả trong các tình huống cụ thể.</li>
            <li><strong>Mùa thẻ FC Online:</strong> <?= $person->name ?> góp mặt trong <strong
                style="color:#479ce2;font-weight: 700;"><?= count($listPerson) + 1 ?></strong> mùa thẻ khác nhau, nổi bật
              nhất là <?= count($listPerson) == 0 ? $tournament->name : '' ?> <?= $listPerson[0]['tournament']->name ?>, thường được cộng đồng đánh giá cao về hiệu suất.</li>
            <li><strong>Câu lạc bộ thi đấu:</strong> Trong FC Online, <?= $person->name ?> từng khoác áo <strong
                style="color:#479ce2;font-weight: 700;"><?= count($clb_infos) ?></strong> CLB, gần nhất là
              <?= $clb_last ?>. Đây là một phần lịch sử được tái hiện trong FC Online.</li>
          </ul>
        </div>
      </div>
    </div>
  </section>
  <?php } else { ?>
  <?php 
      $this->load->view('front-end/person/version/version_'.$version);
    }
  ?>

  <!-- Player Stats CSS -->
  <!-- Player Stats -->
  <section class="player-stats section" id="chisocauthu">
    <div class="container">
      <div class="stats-content">
        <h2 class="section-title">
          Chỉ số cầu thủ <?= $person->name ?> FC Online mùa thẻ <?= $tournament->short_name ?>
        </h2>
        <div class="content-body">
          <div class="stats-overview">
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

            $stat_order = [1443, 1444, 1445, 1446, 1447, 1448, 1449, 1450, 1451, 1452, 1453]; // 6 stats
            foreach ($stat_order as $key):
              if (isset($general_stats[$key]) && isset($stat_labels[$key])):
                $value = $general_stats[$key] + 3;
                $base_value = $general_stats[$key];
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
            <div class="main-stat-cell">
              <span class="stat-header"><?= $stat_labels[$key] ?></span>
              <span class="stat-value <?= $color_class ?>" data-base="<?= $value ?>"><?= $value ?></span>
            </div>
            <?php 
              else:
            ?>
            <?php 
              endif;
            endforeach;
            ?>
          </div>
        </div>
        <div class="hr" style="height: 1px; background: rgba(0, 0, 0, 1); margin: 0 0 20px ;"></div>
        <div class="content-body box2">
          <h3 class="detailed-stats-title">
            Các chỉ số của cầu thủ <?=$person->name?> FC Online đầy đủ nhất:
          </h3>
          <dl class="detailed-stats-grid">
            <?php foreach ($attr_names as $property => $label): ?>
            <?php 
                            $base = isset($person->$property) ? $person->$property : 0;
                            $level = 3; // mặc định level 3 khi load trang
                            $adjusted = $base + $level;
                            // Determine color class based on adjusted value
                            $stat_color_class = '';
                            if ($adjusted >= 160) $stat_color_class = 'over160';
                            elseif ($adjusted >= 150) $stat_color_class = 'over150';
                            elseif ($adjusted >= 140) $stat_color_class = 'over140';
                            elseif ($adjusted >= 130) $stat_color_class = 'over130';
                            elseif ($adjusted >= 120) $stat_color_class = 'over120';
                            elseif ($adjusted >= 110) $stat_color_class = 'over110';
                            elseif ($adjusted >= 100) $stat_color_class = 'over100';
                            elseif ($adjusted >= 90) $stat_color_class = 'over90';
                            elseif ($adjusted >= 80) $stat_color_class = 'over80';
                            elseif ($adjusted >= 70) $stat_color_class = 'over70';
                            elseif ($adjusted >= 60) $stat_color_class = 'over60';
                            elseif ($adjusted >= 50) $stat_color_class = 'over50';
                            elseif ($adjusted >= 40) $stat_color_class = 'over40';
                            elseif ($adjusted >= 30) $stat_color_class = 'over30';
                            elseif ($adjusted >= 20) $stat_color_class = 'over20';
                            elseif ($adjusted >= 10) $stat_color_class = 'over10';
                            else $stat_color_class = 'over0';
                        ?>
            <div class="stat-item">
              <dt class="stat-name"><?= $label ?></dt>
              <dd class="stat-number <?= $stat_color_class ?>" data-base="<?= $base+3 ?>"><?= $base+3 ?></dd>
            </div>
            <?php endforeach; ?>

            <div class="stat-item">
              <dd class="stat-number total-all">0</dd>
            </div>
          </dl>
        </div>
      </div>

    </div>
    </div>
  </section>

  <!-- Position Info CSS -->

  <!-- Position Info -->
  <section class="position-info section" id="vitri" aria-labelledby="position-title">
    <div class="container">
      <div class="position-content">
        <h2 id="position-title" class="section-title">
          Vị trí cầu thủ <?= $person->name ?> FC Online mùa <?= $tournament->short_name ?>
        </h2>
        <div class="position-image">
          <img src="/assets/images/bg_position.png" alt="Vị trí cầu thủ <?= $person->name ?> FC Online mùa <?= $tournament->short_name ?>" />
          <?php foreach($pos_all as $key => $val): ?>
        <?php if($key != 'id' && $key != 'player_id'): ?>
          <div o-val="47" class="val position <?= $key ?>" data-base="<?= (int)$val + 3 ?>">
            <span class="pos-label"><?= $key ?></span>
            <span class="pos-val"><?= (int)$val + 3 ?><span>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- Hidden Stats CSS -->

  <!-- Hidden Stats -->
  <section class="hidden-stats section" id="chiSoAn" aria-labelledby="hidden-stats-title">
    <div class="container">
      <div class="hidden-stats-content-wrapper">
        <h2 id="hidden-stats-title" class="section-title">
          Chỉ số ẩn <?= $person->name ?> mùa <?= $tournament->short_name ?> FC Online
        </h2>
        <div class="des">
          <?php if ($traitPersons != null) { ?> <p><?= $person->name ?> FC Online mùa <?= $tournament->name ?> sở hữu các chỉ
            số ẩn:
            <?php foreach ($traitPersons as $key=> $traitPer) {echo ($key == 0) ? '' : (($key == count($traitPersons) - 1) ? ' và ' : ', '); echo $traitPer["trait"]->name;} ?>
            <?php } else { ?>
          <p>Cẩu thủ <?= $person->name ?> mùa thẻ <?= $tournament->name ?> không có chỉ số ẩn.</p>
          <?php } ?>
        </div>
        <div class="hidden-stats-content">
          <div class="skill-box">
          <?php foreach ($traitPersons as $traitPer) { ?>
              <div class="skill-item">
                  <div class="icon"><img src="<?= $traitPer["trait"]->icon ?>" alt="<?= $traitPer["trait"]->name ?>" title=""
                data-toggle="tooltip" class="img-fluid" data-original-title="<?= $traitPer["trait"]->name ?>"></div>
                  <div class="text">
                      <h3><?= $traitPer["trait"]->name ?></h3>
                      <p><?= $traitPer["trait"]->description ?></p>
                  </div>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Card Seasons CSS -->

  <!-- Card Seasons -->
  <section class="card-season section" id="muathe" aria-labelledby="seasons-title">
    <div class="container">
      <div class="card-seasons-content">
        <h2 id="seasons-title" class="section-title">
          Mùa thẻ cầu thủ <?= $person->name ?> FO4 Nghiền FC Online
        </h2>
        <div class="des">
          <?php if(count($listPerson) == 0) { ?>
          <p>Căn cứ theo kho dữ liệu mùa thẻ của Nghiền FC Online, <?= $person->name ?> FC Online mùa
            <?= $tournament->name?> được đánh giá là hiệu quả nhất với Chỉ số tổng <span
              class="total-all">0</span>.</p>
          <?php } else { ?>
          <?php
                            $text = '';
                            $name_tournament = '';
                            foreach ($listPerson as $key => $itemPerson) { 
                                if($key > 0) {
                                    if(empty($text)) {
                                        $text = $itemPerson["tournament"]->name;
                                    } else {
                                        $text = $text .', '.$itemPerson["tournament"]->name;
                                    }
                                }
                                if($itemPerson['tongChiSo'] == $tongChiSo) {
                                  $name_tournament = $itemPerson["tournament"]->name;
                                }
                            }
                            if($tongChiSoMuaHienTai > $tongChiSo) {
                              $name_tournament = $tournament->name;
                              $tongChiSo = $tongChiSoMuaHienTai;
                            }
                        ?>
          <p>Căn cứ theo kho dữ liệu mùa thẻ của Nghiền FC Online, <?= $person->name ?> FC Online mùa
            <?= $name_tournament ?> được đánh giá là hiệu quả nhất với Chỉ số tổng <span
              ><?=$tongChiSo?></span>. Ngoài ra <?= $person->name ?> trong FO4 còn tham gia các mùa thẻ: <?=$text?>
          </p>
          <?php } ?>
        </div>
        <?php if(!empty($listPerson)) {?>
        <div class="season-cards">
          <?php foreach ($listPerson as $pesionItem) { if($pesionItem["tournament"]->icon) { ?>
          <a title="<?= $pesionItem["tournament"]->icon ?>"
            href="/players/<?= $pesionItem['slug'] ?>-mua-<?= $pesionItem['tournament']->slug ?>.html"
            class="foinputcheck <?= $person->person_id == $pesionItem['person_id'] ? 'active' : '' ?>">
            <img src="<?= isset($pesionItem["tournament"]) ? "/" . $pesionItem["tournament"]->icon : "" ?>"
              class="img-fluid" data-toggle="tooltip" alt="<?= $pesionItem["tournament"]->name ?>">
          </a>
          <?php } } ?>
        </div>
        <?php } ?>
      </div>
    </div>
  </section>

  <!-- Club History CSS -->

  <!-- Club History -->
  <section class="club-history section" id="clb" aria-labelledby="club-history-title">
    <div class="container">
      <div class="club-history-content">
        <h2 id="club-history-title" class="section-title">
          CLB <?= $person->name ?> FC Online đã từng thi đấu
        </h2>
        <div class="club-table">
          <table>
            <thead>
              <tr>
                <th>NĂM</th>
                <th>CÂU LẠC BỘ</th>
              </tr>
            </thead>
            <tbody>
              <?php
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
                  <td class="club-name">
                    <?php if (!empty($clb_info["img_url"])) { ?>
                      <img src="<?= $clb_info["img_url"] ?>" class="img-fluid me-1" style="width: 20px;" alt="Logo <?= $clb_info["clb"] ?>">
                    <?php } ?>
                    <span><?= $clb_info["clb"] ?></span>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>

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

  <!-- FAQ Section CSS -->
  </main>
  <!-- FAQ Section -->
  <!-- Chart.js Library -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <!-- Footer CSS -->
  <script>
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
  </script>
  <!-- Khám phá css -->

  <script>
    const levelType1 = <?= json_encode($levelType1) ?>;
    var level_type = 1
    var level_all = 1
    var level_person = 1
  $(document).ready(function() {
    function updateStats() {
      let total = 0;
      var level = level_person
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

       $('.stats-overview .stat-value[data-base]').each(function() {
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

  });

  // Quantity Controls
  document.querySelector('.quantity-btn.plus')?.addEventListener('click', function() {
    const quantityValue = document.querySelector('.quantity-value');
    let currentValue = parseInt(quantityValue.textContent) || 1;
    if (currentValue < 99) {
      quantityValue.textContent = currentValue + 1;
    }
  });

  document.querySelector('.quantity-btn.minus')?.addEventListener('click', function() {
    const quantityValue = document.querySelector('.quantity-value');
    let currentValue = parseInt(quantityValue.textContent) || 1;
    if (currentValue > 1) {
      quantityValue.textContent = currentValue - 1;
    }
  });

  document.querySelectorAll(".accordion-item").forEach(item => {
    item.addEventListener("click", function() {
      const target = document.querySelector(this.dataset.target);
      if (target) {
        target.scrollIntoView({
          behavior: "smooth"
        });
      }
    });
  });

  </script>
<div style="background-color: #000;display: flex;flex-direction: column;align-items: center;">
    <?php $this->load->view("includes/footer_v2"); ?>
</div>
</body>

</html>