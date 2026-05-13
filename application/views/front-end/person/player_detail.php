<!DOCTYPE html>
<html lang="vi">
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
      <li><a href="/">Trang chủ</a><span class="breadcrumb-icon" aria-hidden="true"></span></li>
      <li aria-current="page"><a href="/players">Players</a><span class="breadcrumb-icon" aria-hidden="true"></span></li>
      <li aria-current="page"><a href="/players?pos=<?=strtolower($pos_short_name)?>"><?=$pos_short_name?></a><span class="breadcrumb-icon" aria-hidden="true"></span></li>
      <li aria-current="page"><a href="/players?foot=<?=$foot?>"><?=$textFoot?></a><span class="breadcrumb-icon" aria-hidden="true"></span></li>
      <li aria-current="page" class="current"><span><?=$person_max['short_name']?></span></li>
    </ol>
  </nav>

  
  <header class="tier-hero">
  <div class="tier-hero__container">
    <h1 class="tier-hero__title">
    <?=$person_max['short_name']?> FC Online: Cơ Sở Dữ Liệu Toàn Diện & Phân Tích Meta (Cập Nhật 2026)
    </h1>
  </div>
</header>
<section class="box-player-card">
  <div class="player-card-avatar">
    <img 
      src="https://cdn.fcoplayers.com/assets/images/persons/<?=$persons[0]['image_url']?>"
      alt="<?=$person_max['short_name']?>" 
      itemprop="image"
      loading="lazy"
    />
  </div>

  <div class="player-card__content">
    <header class="player-card-header">
      <h2 class="player-card-name" itemprop="name"><?=$person_max['short_name']?></h2>
    </header>
    <div class="divider"></div>
    <div class="player-card-info">
      <div class="player-card-rating">
          <div class="info-index">
            <img src="https://cdn.fcoplayers.com/<?=$person_max['tournament']->icon?>">
             <?php 
            $position = json_decode($person_max['position'], true);
            $positions = json_decode($person_max['positions'], true);

            $index = 0;
            foreach ($position as $key => $value) { if($index == 0) { $index ++;?>
              <span><?= strtoupper($key) ?>  <?= $value + 3 ?></span>
            <?php }}  ?>
            <div class="box-pill">
              <div class="pill pill-left" title="Chỉ số 1"><span>5</span></div> <div class="pill pill-right" title="Chỉ số 2"><span>5</span></div>
            </div>
          </div>
          <div class="star">
            <?php for($i = 1; $i <= 6; $i++) {?>
              <?php if($i <= $person_max['skill']) { ?>
            <svg width="13" height="12" viewBox="0 0 13 12" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M6.18164 0L7.64098 4.49139H12.3635L8.5429 7.26722L10.0022 11.7586L6.18164 8.98278L2.36104 11.7586L3.82038 7.26722L-0.000226498 4.49139H4.7223L6.18164 0Z" fill="#E0CD8A"/>
            </svg>
            <?php } else { ?>
            <svg width="13" height="12" viewBox="0 0 13 12" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M7.40332 4.56836L7.45898 4.74121H11.5947L8.39551 7.06543L8.24902 7.17188L8.30469 7.34473L9.52637 11.1035L6.32812 8.78027L6.18164 8.67383L6.03516 8.78027L2.83594 11.1035L4.05859 7.34473L4.11426 7.17188L3.96777 7.06543L0.768555 4.74121H4.9043L4.95996 4.56836L6.18164 0.807617L7.40332 4.56836Z" stroke="#E0CD8A" stroke-width="0.5"/>
            </svg>
            <?php }} ?>
          </div>
      </div>
      <div class="user-info">
      <ul>
        <li>
          <strong>Năm sinh:</strong>
          <span><time datetime="<?=$persons[0]['bt_day']?>.<?=$persons[0]['bt_month']?>.<?=$persons[0]['bt_year']?>"><?=$persons[0]['bt_day']?>.<?=$persons[0]['bt_month']?>.<?=$persons[0]['bt_year']?></time></span>
        </li>
        <li>
          <strong>Quốc tịch:</strong>
          <span itemprop="nationality">Pháp</span>
        </li>
        <li>
          <strong>Số lượng thẻ:</strong>
          <span><?=count($persons)?> mùa giải</span>
        </li>
        <li>
          <strong>OVR cao nhất:</strong>
          <span class="highlight"><?=$person_max['ovr'] + 3?> (<?=$person_max['tournament']->short_name?>)</span>
        </li>
        <li>
          <strong>Vị trí sở trường:</strong>
          <?php 
            $position = json_decode($person_max['position'], true);
            $positions = json_decode($person_max['positions'], true);
            $index = 0;
            foreach ($position as $key => $value) { if($index == 0) { $index ++;?>
              <span><?= strtoupper($key) ?></span>
            <?php } } ?>
        </li>
        <li>
          <?php $count = count($teamColor);?>
          <strong>Team Color nổi bật:</strong>
          <?php if ($count === 1): ?>

          <span><?= htmlspecialchars($teamColor[0]) ?></span>

          <?php elseif ($count > 1): ?>

          <details class="team-color-details">
              <summary><?= htmlspecialchars($teamColor[0]) ?></summary>
              <div class="team-color-more">
                  <?php foreach (array_slice($teamColor, 1) as $color): ?>
                      <span><?= htmlspecialchars($color) ?></span>
                  <?php endforeach; ?>
              </div>
          </details>

          <?php endif; ?>
        </li>
      </ul>
      </div>
    </div>
  </div>
</section>
<style>
  .team-color-details {
    text-align: right;
  }
  .player-card-info {
    list-style: none;
    padding: 0;
    margin: 16px 0 0;
    display: grid;
    gap: 10px 20px;
    grid-template-columns: 160px minmax(0, 1fr);
  }
.box-player-card {
  display: flex;
  gap: 24px;
  padding: 24px;
  color: #fff;
  max-width: 1200px;
  margin: 0 auto;
  border-radius: 10px;
  border: 1px solid #2C414F;
  background: rgba(26, 44, 56, 0.47);
  box-shadow: 0 4px 4px 0 rgba(0, 0, 0, 0.25);
}
.box-pill {
  display: flex;
}
.info-index img {
  height: 16px;
}
.info-index {
  display: flex;
  color: #3B9CFF;
  font-family: "Noto Sans Georgian";
  font-size: 16px;
  font-style: normal;
  font-weight: 700;
  line-height: normal;
  gap: 10px;
}
.box-player-card .player-card-avatar img {
  width: 140px;
  height: auto;
  border-radius: 8px;
  object-fit: cover;
}

.box-player-card .player-card-info li {
  font-size: 0.9rem;
  line-height: 1.5;
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
}
.box-player-card .player-card-content {
  flex: 1;
}

.box-player-card .player-card-header {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}
.divider {
  height: 1px;
  background: rgba(255,255,255,0.3);
  margin: 14px 0 10px;
}
.player-card__content {
    width: 100%;
}
.box-player-card .player-card-name {
  margin: 0;
  color: #FFF;
  font-family: "Noto Sans Georgian";
  font-size: 25px;
  font-style: normal;
  font-weight: 700;
  line-height: normal;
}

.box-player-card .player-card-rating {
  align-items: flex-start;
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.box-player-card .badge-card {
  padding: 4px 8px;
  font-size: 0.75rem;
  border-radius: 4px;
  background: #1e3a8a;
}

.box-player-card .badge--highlight {
  background: #2563eb;
}

.box-player-card .stars {
  color: #facc15;
  font-size: 0.9rem;
}

.box-player-card .player-card-info ul {
  list-style: none;
  padding: 0;
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 10px 60px;
}
.box-player-card li span {
    text-align: right;
}
.box-player-card .player-card-info li {
  color: #3B9CFF;
  font-family: "Noto Sans Georgian";
  font-size: 16px;
  font-style: normal;
  font-weight: 700;
  line-height: normal;
}

.box-player-card .player-card-info strong {
  color: #FFF;
  font-family: "Noto Sans Georgian";
  font-size: 16px;
  font-style: normal;
  font-weight: 300;
  line-height: normal;
}

.box-player-card .highlight {
  color: #38bdf8;
  font-weight: 600;
}

/* 📱 Responsive */
@media (max-width: 767px) {
  .user-info {
    position: absolute;
    left: 5%;
    top: 200px;
    width: 90%;
  }
  .box-player-card { 
    position: relative;
    height: 400px;
    margin: 0 20px;
    gap:10px;
  }
  .box-player-card .player-card-info ul {
    display: block;
  }
  .box-player-card .player-card-name {
    font-size: 15px;
  }
  .guide-title {
    font-size: 15px;
  }
  .tier-hero {
    padding: 20px;
  }
  h2#player-filter-title {
    font-size: 15px;
    margin-left: 20px;
  }
  .box-player-card .player-card-info li {
    line-height: 30px
  }
  .tier-hero__title {
    font-size: 15px;
  }
}

</style>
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
<div class="box-player-nav">
<nav class="player-nav" aria-label="Điều hướng thông tin cầu thủ">
  <ul class="player-nav__list">
    <li class="player-nav__item">
      <a href="#mua-the" title="Tất cả mùa thẻ">Tất cả mùa thẻ</a>
    </li>
    <li class="player-nav__item">
      <a href="#thong-tin" title="Thông tin">Thông tin</a>
    </li>
    <li class="player-nav__item">
      <a href="#top-mua-giai" title="Top mùa giải">Top mùa giải</a>
    </li>
    <li class="player-nav__item">
      <a href="#top-mua-giai" title="Top mùa giải">Top mùa giải</a>
    </li>
    <li class="player-nav__item">
      <a href="#so-sanh" title="So sánh">So sánh</a>
    </li>
    <li class="player-nav__item">
      <a href="#gameplay" title="Gameplay">Gameplay</a>
    </li>
    <li class="player-nav__item">
      <a href="#gia-va-trend" title="Giá & trend">Giá & trend</a>
    </li>
  </ul>
</nav>
  </div>
<style>
  .box-player-nav {
    max-width: 1200px;
    margin: 0 auto;
    margin-top: 20px;
}
  .player-nav {
  max-width: 100%;
  background: #0e2639;
  border-radius: 10px;
  padding: 14px 20px;
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.4);
}

.player-nav__list {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 18px;
  list-style: none;
  margin: 0;
  padding: 0;
}

.player-nav__item {
  position: relative;
}

.player-nav__item:not(:last-child)::after {
  content: "|";
  color: #6b7280;
  margin-left: 18px;
}

.player-nav__item a {
  font-size: 15px;
  font-weight: 500;
  color: #e5e7eb;
  text-decoration: none;
  transition: color 0.2s ease;
  white-space: nowrap;
}

.player-nav__item a:hover,
.player-nav__item a:focus {
  color: #38bdf8;
}

/* Responsive */
@media (max-width: 768px) {
  .player-nav__list {
    gap: 12px;
  }

  .player-nav__item:not(:last-child)::after {
    margin-left: 12px;
  }

  .player-nav__item a {
    font-size: 14px;
  }
}
</style>

<section class="player-filter" aria-labelledby="player-filter-title" id="mua-the">
  <h2 id="player-filter-title">
    Tất cả mùa thẻ của <?=$person_max['short_name']?>
  </h2>
</section>

<section class="rec show-list-person" aria-labelledby="rec-title">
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
            $index = 0;
            foreach ($position as $key => $value) { if($index == 0) { $index ++;?>
                <span class="rating-number"><?= $value + 3 ?></span>
                <span class="rating-position"><?= strtoupper($key) ?></span>
            <?php } } ?>
              
            </div>

            <img
              src="https://cdn.fcoplayers.com/assets/images/persons/<?=$person['image_url'].'?v='.time()?>"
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
<section class="guide-section" aria-labelledby="guide-title" id="thong-tin">
  <div class="guide-container">

    <h2 id="guide-title" class="guide-title">
      Thông tin thẻ cầu thủ <?=$person_max['short_name']?> trong FC Online
    </h2>
      <article class="guide-box">
        <p>Tổng hợp hồ sơ cầu thủ <?=$person_max['short_name']?> trong FC Online với <?=count($persons)?>  mùa giải khác nhau. Thẻ mùa giải mạnh nhất hiện tại là <?=$person_max['tournament']->short_name?> với chỉ số tổng quát <?=$person_max['ovr'] + 3?>  ở vị trí           <?php 
            $position = json_decode($person_max['position'], true);
            $positions = json_decode($person_max['positions'], true);
            $index = 0;
            foreach ($position as $key => $value) { if($index == 0) { $index ++;?>
              <?= strtoupper($key) ?>
            <?php } } ?>. Các huấn luyện viên có thể xây dựng <?=$person_max['short_name']?> trong các Team Color mạnh như <?=$teamColor?></p>
        <p>Tùy vào quỹ lương và tài chính, bạn có thể lựa chọn giữa các phiên bản từ phân khúc giá rẻ đến cao cấp để tối ưu đội hình. Với sự đa dạng về mùa thẻ, cầu thủ này luôn là sự lựa chọn ưu tiên hàng đầu để nâng cấp sức mạnh cho đội bóng của bạn trong các trận đấu xếp hạng.</p>
      </article>
  </div>
</section>

<section class="guide-section" id="top-mua-giai" aria-labelledby="guide-title">
  <div class="guide-container">

    <h2 id="guide-title" class="guide-title">
      TOP MÙA GIẢI
    </h2>
      <article class="guide-box">

      </article>
  </div>
</section>

<section class="guide-section" id="so-sanh" aria-labelledby="guide-title">
  <div class="guide-container">

    <h2 id="guide-title" class="guide-title">
      SO SÁNH
    </h2>
      <article class="guide-box">

      </article>
  </div>
</section>

<section class="guide-section" id="gameplay" aria-labelledby="guide-title">
  <div class="guide-container">

    <h2 id="guide-title" class="guide-title">
      GAMEPLAY  
    </h2>
      <article class="guide-box">

      </article>
  </div>
</section>

<section class="guide-section" id="gia-va-trend" aria-labelledby="guide-title">
  <div class="guide-container">

    <h2 id="guide-title" class="guide-title">
       GIÁ & TREND
    </h2>
      <article class="guide-box">

      </article>
  </div>
</section>
<script>
  document.querySelectorAll('.player-nav a').forEach(link => {
    link.addEventListener('click', function (e) {
      e.preventDefault();

      const targetId = this.getAttribute('href').substring(1);
      const targetEl = document.getElementById(targetId);
      if (!targetEl) return;

      const headerOffset = 80; // chiều cao header fixed (px)
      const elementPosition = targetEl.getBoundingClientRect().top;
      const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

      window.scrollTo({
        top: offsetPosition,
        behavior: 'smooth'
      });
    });
  });
</script>

    <?php $this->load->view('includes/footer_v2')?>
  </main>
</body>
</html>