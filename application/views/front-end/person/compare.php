<!DOCTYPE html>
<html lang="vi">
<?php $this->load->view('includes/head_v2')?>
<link rel="stylesheet" href="/assets/css/detail_v2.css?v=<?=time()?>" />
<link rel="stylesheet" href="/assets/css/card_detail.css?v=<?=time()?>" />
<link rel="stylesheet" href="/assets/css/compare.css?v=<?=time()?>" />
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
  <nav class="breadcrumb" aria-label="Breadcrumb">
    <ol>
      <li><a href="/">Trang chủ</a><span class="breadcrumb-icon" aria-hidden="true"></span></li>
      <li aria-current="page">PLAYER COMPARE</li>
    </ol>
  </nav>

  <header class="tier-hero">
    <div class="tier-hero__container">
        <h1 class="tier-hero__title">
        PLAYER COMPARE
        </h1>
    </header>

    <main class="compare-section">
    <div class="players-visual">
      <div class="player-card-compare player-card--left">
        <img
          class="player-image"
          src="https://cdn.fcoplayers.com/assets/images/persons/<?=$person1->image_url.'?v=1.0.0' ?>"
          alt=""
        />
      </div>

      <span class="vs-text">VS</span>

      <div class="player-card-compare player-card--right">
        <img
          class="player-image"
          src="https://cdn.fcoplayers.com/assets/images/persons/<?=$person2->image_url.'?v=1.0.0' ?>"
          alt=""
        />
      </div>
    </div>
    <section class="compare-card" aria-label="So sánh cầu thủ">

      <article class="player-box player-box--left">
        <p class="tournament"><?= $person1->tournament->name ?></p>
        <h2 class="player-name"><?=$person1->short_name?></h2>

        <div class="player-meta-top">
          <span class="badge-cap"><img src="https://cdn.fcoplayers.com/assets/images/tournaments/<?= $person1->class_id ?>.png" alt="Mùa thẻ <?= $person1->tournament->name ?>" loading="lazy"></span>
          <span class="nation">
          <img src="https://cdn.fcoplayers.com<?=$person1->country_icon?>"
                            alt="<?=$person1->country_name?>" class="meta-icon" />
          </span>
          <span class="club">
              <?php $index = 0;
                $position1 = json_decode( $person1->position, true);
                foreach ($position1 as $key => $value) { if($index == 0) { 
                $index++;
              ?>
                  <?= strtoupper($key) ?> <?= $value + 3 ?>
                <?php } } ?>
          </span>
        </div>

        <div class="rating" aria-label="Đánh giá <?=$person1->skill?> trên 6 sao">
          <?php for($i = 1; $i <= 6; $i++) { ?>
            <span class="star">
              <?php if($i <= $person1->skill) { ?>
                <img src="/images/icon_star_1.svg">
              <?php } else { ?>
                <img src="/images/icon_star_2.svg">
              <?php } ?>
              </span>
            <?php } ?>
        </div>

        <div class="player-meta-bottom left">
          <div class="player-card__footer">
              <span class="player-card__age"><?= $person1->pay?></span>
            </div>
          <span class="meta-inline cm"><?= (int)($person1->height ?? 0) ?><span>cm</span></span>
          <span class="meta-inline"><?= (int)($person1->weight ?? 0) ?><span>kg</span></span>
          <span class="coin-group" aria-label="Thông số bổ sung">
             <span class="foot foot-left">
                <img src="/assets/images/icon_left_c.svg">
              <span class="i-left"><?= $person1->l_foot?></span></span>
              <span class="foot foot-right">
                <img src="/assets/images/icon_right_c.svg">
              <span class="i-right"><?= $person1->r_foot?></span></span>
          </span>
        </div>
      </article>

      <div class="center-box" aria-hidden="true">
        <div class="action-row">
          <div class="action-group">
            <button class="action-btn">+1</button>
            <button class="action-btn">B.O</button>
            <button class="action-btn">LV.1</button>
          </div>

          <button class="action-btn action-btn--blue" type="button">
          <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3.42394 4.42336L4.75227 4.01669C4.85695 3.98468 4.9669 3.9736 5.07586 3.98409C5.18481 3.99457 5.29064 4.02641 5.38729 4.07779C5.48394 4.12918 5.56952 4.19909 5.63915 4.28355C5.70878 4.36801 5.76109 4.46535 5.7931 4.57002C5.82511 4.6747 5.83619 4.78465 5.82571 4.89361C5.81522 5.00257 5.78338 5.10839 5.732 5.20504C5.68062 5.30169 5.6107 5.38727 5.52625 5.4569C5.44179 5.52653 5.34445 5.57885 5.23977 5.61086L2.05227 6.58586C1.94754 6.61788 1.83753 6.62894 1.72852 6.61841C1.61952 6.60788 1.51366 6.57597 1.41699 6.52451C1.32033 6.47304 1.23475 6.40302 1.16517 6.31846C1.09558 6.2339 1.04334 6.13645 1.01144 6.03169L0.0364369 2.84419C0.0044272 2.73952 -0.0066519 2.62956 0.00383218 2.52061C0.0143163 2.41165 0.0461582 2.30583 0.0975399 2.20918C0.148922 2.11252 0.218837 2.02694 0.303294 1.95731C0.387751 1.88768 0.485096 1.83537 0.58977 1.80336C0.80117 1.73871 1.02959 1.76069 1.22479 1.86446C1.41998 1.96823 1.56596 2.14529 1.6306 2.35669L1.99727 3.55752C4.00394 0.466691 7.98477 -0.862476 11.5189 0.585858C12.5759 1.01903 13.5251 1.67858 14.2996 2.5181C15.0742 3.35762 15.6554 4.3567 16.0023 5.44502C16.0378 5.54986 16.0522 5.66073 16.0444 5.77116C16.0366 5.8816 16.0069 5.98938 15.9571 6.08821C15.9072 6.18704 15.8381 6.27494 15.7539 6.34678C15.6696 6.41861 15.5719 6.47295 15.4665 6.50661C15.361 6.54027 15.2499 6.55258 15.1396 6.54282C15.0294 6.53306 14.9221 6.50142 14.8242 6.44976C14.7263 6.3981 14.6397 6.32745 14.5694 6.24193C14.4991 6.15641 14.4465 6.05775 14.4148 5.95169C14.0627 4.84617 13.4051 3.86276 12.518 3.11502C11.6309 2.36728 10.5503 1.88571 9.40116 1.7259C8.252 1.56609 7.08106 1.73456 6.02356 2.21187C4.96606 2.68917 4.06429 3.45584 3.42394 4.42336ZM13.6964 11.2525L12.2173 11.6217C12.1102 11.6511 11.9983 11.6587 11.8882 11.6442C11.7781 11.6297 11.672 11.5934 11.5761 11.5373C11.4802 11.4812 11.3965 11.4066 11.33 11.3177C11.2634 11.2288 11.2152 11.1275 11.1883 11.0197C11.1615 10.912 11.1564 10.8 11.1734 10.6902C11.1904 10.5805 11.2292 10.4752 11.2875 10.3807C11.3458 10.2862 11.4224 10.2042 11.5128 10.1397C11.6032 10.0752 11.7056 10.0294 11.8139 10.005L14.8498 9.24752C15.008 9.17244 15.1859 9.14911 15.3581 9.18086C15.5241 9.20269 15.6796 9.27398 15.8044 9.38546C15.9293 9.49694 16.0177 9.64343 16.0581 9.80586L16.8648 13.0392C16.9126 13.2516 16.8754 13.4742 16.7611 13.6595C16.6469 13.8448 16.4647 13.978 16.2535 14.0307C16.0423 14.0834 15.8189 14.0513 15.631 13.9414C15.4431 13.8315 15.3057 13.6524 15.2481 13.4425L14.9731 12.3409C14.1707 13.4955 13.0718 14.4124 11.7921 14.9949C10.5124 15.5774 9.09926 15.804 7.70158 15.6508C6.3039 15.4975 4.97341 14.9702 3.85028 14.1243C2.72714 13.2784 1.85294 12.1452 1.31977 10.8442L1.1031 10.3159C1.06163 10.2146 1.04051 10.1061 1.04095 9.99667C1.04139 9.88723 1.06338 9.77894 1.10567 9.678C1.14796 9.57705 1.20972 9.48542 1.28742 9.40835C1.36512 9.33127 1.45724 9.27025 1.55852 9.22877C1.76307 9.14501 1.99251 9.14593 2.19638 9.23134C2.29733 9.27363 2.38895 9.33539 2.46603 9.41309C2.54311 9.49079 2.60413 9.58291 2.6456 9.68419L2.86227 10.2117C3.28706 11.2482 3.98685 12.149 4.88611 12.817C5.78538 13.4849 6.84998 13.8946 7.96502 14.0018C9.08007 14.109 10.2032 13.9097 11.2133 13.4253C12.2233 12.941 13.0819 12.1891 13.6964 11.2525Z" fill="white"/>
          </svg>

          </button>

          <div class="action-group">
            <button class="action-btn">+1</button>
            <button class="action-btn">B.O</button>
            <button class="action-btn">LV.1</button>
          </div>
        </div>
      </div>

      <article class="player-box player-box--right">
        <p class="tournament"><?= $person2->tournament->name ?></p>
        <h2 class="player-name"><?=$person2->short_name?></h2>

        <div class="player-meta-top">
          <span class="badge-cap"><img src="https://cdn.fcoplayers.com/assets/images/tournaments/<?= $person2->class_id ?>.png" alt="Mùa thẻ <?= $person2->tournament->name ?>" loading="lazy"></span>
          <span class="nation">
          <img src="https://cdn.fcoplayers.com<?=$person2->country_icon?>"
                            alt="<?=$person2->country_name?>" class="meta-icon" />
          </span>
          <span class="club">
              <?php $index = 0;
                $position2 = json_decode( $person2->position, true);
                foreach ($position2 as $key => $value) { if($index == 0) { 
                $index++;
              ?>
                  <?= strtoupper($key) ?> <?= $value + 3 ?>
                <?php } } ?>
          </span>
        </div>

        <div class="rating" aria-label="Đánh giá <?=$person2->skill?> trên 6 sao">
          <?php for($i = 1; $i <= 6; $i++) { ?>
            <span class="star">
              <?php if($i <= $person2->skill) { ?>
                <img src="/images/icon_star_1.svg">
              <?php } else { ?>
                <img src="/images/icon_star_2.svg">
              <?php } ?>
              </span>
            <?php } ?>
        </div>

        <div class="player-meta-bottom">
          <div class="player-card__footer">
              <span class="player-card__age"><?= $person2->pay?></span>
            </div>
          <span class="meta-inline cm"><?= (int)($person2->height ?? 0) ?><span>cm</span></span>
          <span class="meta-inline"><?= (int)($person2->weight ?? 0) ?><span>kg</span></span>
          <span class="coin-group" aria-label="Thông số bổ sung">
             <span class="foot foot-left">
                <img src="/assets/images/icon_left_c.svg">
              <span class="i-left"><?= $person2->l_foot?></span></span>
              <span class="foot foot-right">
                <img src="/assets/images/icon_right_c.svg">
              <span class="i-right"><?= $person2->r_foot?></span></span>
          </span>
        </div>
      </article>

    </section>

    <section class="player-attribute-box" aria-label="Bảng chỉ số cầu thủ">
    <?php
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

      $stat_labels = [
          1443 => 'Tốc độ',
          1444 => 'Sút bóng',
          1445 => 'Chuyền bóng',
          1446 => 'Rê bóng',
          1447 => 'Phòng thủ',
          1448 => 'Thể chất'
      ];
      $general_stats_1 = json_decode($person1->general_stats, true);
      $general_stats_2 = json_decode($person2->general_stats, true);
      $stat_order = [1443, 1444, 1445, 1446, 1447, 1448];
    ?>

    <div class="attribute-top-stats">
      <?php foreach ($stat_order as $key): ?>
        <?php
          $value1 = isset($general_stats_1[$key]) ? $general_stats_1[$key] + 3 : 0;
          $value2 = isset($general_stats_2[$key]) ? $general_stats_2[$key] + 3 : 0;
        ?>
        <article class="summary-stat-card">
          <h3 class="summary-stat-score">
            <span class="current <?=$getStatColorClass($value1)?>"><?= $value1 ?></span>
            <span class="divider">|</span>
            <span class="max <?=$getStatColorClass($value2)?>"><?= $value2 ?></span>
          </h3>
          <p class="summary-stat-label"><?= $stat_labels[$key] ?></p>
        </article>
      <?php endforeach; ?>
    </div>

    <?php
    
  $pos_all_1 = json_decode($person1->pos_all ?? "{}", true);
  $pos_all_2 = json_decode($person2->pos_all ?? "{}", true);

  if (!is_array($pos_all_1)) $pos_all_1 = [];
  if (!is_array($pos_all_2)) $pos_all_2 = [];

  if (!isset($pos_all_1['ovr']) && isset($person1->ovr)) {
    $pos_all_1['ovr'] = (int)$person1->ovr;
  }

  if (!isset($pos_all_2['ovr']) && isset($person2->ovr)) {
    $pos_all_2['ovr'] = (int)$person2->ovr;
  }

  $LAYOUT = [
    ["label" => "OVR",    "keys" => ["ovr"]],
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
    "position-tag--red"    => ["ST","CF","LW","RW"],
    "position-tag--green"  => ["CAM","CM","CDM","LM","RM"],
    "position-tag--blue"   => ["LWB","RWB","LB","RB","CB","SW"],
    "position-tag--yellow" => ["GK"],
    "position-tag--gray"   => ["OVR"],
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
    return "position-tag--gray";
  };

  $getRating = function(array $data, array $keys): int {
    $max = 0;
    foreach ($keys as $k) {
      $v = isset($data[$k]) ? (int)$data[$k] : 0;
      if ($v > $max) $max = $v;
    }
    return $max;
  };

  // Tìm vị trí mạnh nhất của player 1
  $bestLabel1 = "ST";
  $bestVal1   = -1;
  foreach ($LAYOUT as $it) {
    if ($it["label"] === "OVR") continue;
    $val = $getRating($pos_all_1, $it["keys"]);
    if ($val > $bestVal1) {
      $bestVal1 = $val;
      $bestLabel1 = $it["label"];
    }
  }

  // Tìm vị trí mạnh nhất của player 2
  $bestLabel2 = "ST";
  $bestVal2   = -1;
  foreach ($LAYOUT as $it) {
    if ($it["label"] === "OVR") continue;
    $val = $getRating($pos_all_2, $it["keys"]);
    if ($val > $bestVal2) {
      $bestVal2 = $val;
      $bestLabel2 = $it["label"];
    }
  }
?>

<div class="position-rating-grid">
  <?php foreach ($LAYOUT as $item): ?>
    <?php
      $label      = $item["label"];
      $rating1    = $getRating($pos_all_1, $item["keys"]);
      $rating2    = $getRating($pos_all_2, $item["keys"]);
      $showValue1 = $rating1 + 3;
      $showValue2 = $rating2 + 3;
      $colorClass = $getColorClass($label);
    ?>
    <article class="position-card">
      <div class="position-tag <?= $colorClass ?>">
        <?php if ($label === "OVR"): ?>
          <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
          <?php elseif ($label === $bestLabel1): ?>
          <?php if (in_array($label, ['L/RW','L/RM','L/RWB','L/RB'])): ?>
            <span class="position-star">★</span> <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
          <?php else: ?>
            <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?> <span class="position-star">★</span>
          <?php endif; ?>
        <?php else: ?>
          <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
        <?php endif; ?>
      </div>

      <div class="position-score">
       <span class="<?=$getStatColorClass($showValue1)?>"> <?= $showValue1 ?></span><span class="ml-10">|</span> <span class="<?=$getStatColorClass($showValue2)?>"> <?= $showValue2 ?></span>
      </div>
    </article>
  <?php endforeach; ?>
</div>


<?php
$bestPosText1 = strtoupper($bestLabel1);
$bestPosText2 = strtoupper($bestLabel2);

$bestScore1 = $bestVal1 + 3;
$bestScore2 = $bestVal2 + 3;

$sum1 = 0;
$sum2 = 0;

foreach ($attr_names as $key => $label) {
  $sum1 += ($person1->$key ?? 0) + 3;
  $sum2 += ($person2->$key ?? 0) + 3;
}

$sumDelta = abs($sum1 - $sum2);
$sumIcon = $sum2 >= $sum1 ? '/assets/images/icon_increase.svg' : '/assets/images/icon_decrease.svg';
$sumClass = $sum2 >= $sum1 ? 'delta-up' : 'delta-down';
?>

<div class="compare-attribute-frame">

  <div class="compare-side compare-side--left">
    <div class="compare-position"><?= $bestPosText1 ?></div>
    <div class="compare-position-score <?= $getStatColorClass($bestScore1) ?>">
      <?= $bestScore1 ?>
    </div>
  </div>

  <div class="compare-attribute-center">

    <?php  $i = 0; foreach ($attr_names as $key => $label): ?>
      <?php if ($i++ >= 12) break; ?>
      <?php
        $val1 = ($person1->$key ?? 0) + 3;
        $val2 = ($person2->$key ?? 0) + 3;
        $delta = $val2 - $val1;
      ?>

      <div class="compare-attr-row">

        <div class="compare-delta compare-delta--left">
          <?php if ($delta < 0): ?>
            <span class="delta delta-up">
              <img src="/assets/images/icon_increase.svg" alt="">
              <?= abs($delta) ?>
            </span>
          <?php endif; ?>
        </div>

        <strong class="compare-value compare-value--left <?= $getStatColorClass($val1) ?>">
          <?= $val1 ?>
        </strong>

        <span class="compare-attr-name">
          <?= $label ?>
        </span>

        <strong class="compare-value compare-value--right <?= $getStatColorClass($val2) ?>">
          <?= $val2 ?>
        </strong>

        <div class="compare-delta compare-delta--right">
          <?php if ($delta > 0): ?>
            <span class="delta delta-up">
              <img src="/assets/images/icon_increase.svg" alt="">
              <?= abs($delta) ?>
            </span>
          <?php endif; ?>
        </div>

      </div>
    <?php endforeach; ?>

    <div class="compare-attribute-point">
      <p>Attributes Point</p>

      <div class="compare-point-value">
        <?php if ($sum1 >= $sum2): ?>
          <span><?= $sum1 ?></span>/<?= $sum2 ?>
        <?php else: ?>
          <?= $sum1 ?>/<span><?= $sum2 ?></span>
        <?php endif; ?>

        <small class="delta <?= $sumClass ?>">
          <img src="<?= $sumIcon ?>" alt="">
          <?= $sumDelta ?>
        </small>
      </div>
    </div>

  </div>

  <div class="compare-side compare-side--right">
    <div class="compare-position"><?= $bestPosText2 ?></div>
    <div class="compare-position-score <?= $getStatColorClass($bestScore2) ?>">
      <?= $bestScore2 ?>
    </div>
  </div>

</div>


  <div class="player-skill-box">
    <div class="skill-column">
      <ul class="skill-list">
        <?php foreach($person1->traitPersons as $item) { ?>
        <li><?=$item->name?></li>
        <?php } ?>
      </ul>
    </div>

    <div class="skill-column">
      <ul class="skill-list skill-list--arrow">
        <?php foreach($person2->traitPersons as $item) { ?>
        <li><?=$item->name?></li>
        <?php } ?>
      </ul>
    </div>
  </div>
</section>

  </main>
    <?php $this->load->view('includes/footer_v2')?>

<script>
   
</script>
</body>
</html>