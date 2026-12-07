<!DOCTYPE html>
<html lang="vi">
<?php $this->load->view('includes/head_v2')?>
<link rel="stylesheet" href="/assets/css/home.css?v=<?=time()?>">
<body style="background: #0F212E;">
  <?php $this->load->view('includes/header_v2')?>
  <div class="overlay"></div>
  <style>
    .section-bg {
      display:none;
    }
  </style>
  <main>
    <section class="hero">
        <div class="hero-center">
          <h1 id="main-heading">Dữ liệu cầu thủ FC Online</h1>
          <p class="hero-sub">Nền tảng tra cứu dữ liệu cầu thủ FC Online hàng đầu Việt Nam, đồng bộ Realtime 24/7 từ máy chủ Nexon/Garena.</p>

          <!-- SEARCH BAR -->
          <div class="hero-search">
            <div class="hero-search__inner">
              <div class="hs-dropdown" id="hsDropdown">
                <button class="hs-dropdown__btn" id="hsDropdownBtn" aria-haspopup="listbox" aria-expanded="false">
                  <span id="hsDropdownLabel">Mùa thẻ</span>
                  <svg xmlns="http://www.w3.org/2000/svg" width="9" height="5" viewBox="0 0 9 5" fill="none">
                  <path d="M0.5 0.5L4.5 4.00037L8.5 0.5" stroke="#000" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>

                </button>
                <div class="hs-dropdown__panel" id="hsDropdownList" role="listbox">
                  <div class="hs-panel__header">
                    <span class="hs-panel__title">Chọn mùa thẻ</span>
                    <input type="text" id="hsSeasonSearch" placeholder="24ucl 24ty..." autocomplete="off" class="hs-panel__search" />
                    <button type="button" class="hs-panel__all" id="hsSelectAll">Tất cả</button>
                  </div>
                  <div class="hs-panel__grid">
                    <?php foreach($tournaments as $t): ?>
                    <div class="hs-card" data-value="<?=htmlspecialchars($t['name'].' '.$t['short_name'])?>" data-slug="<?=htmlspecialchars($t['slug'])?>" role="option" aria-selected="false" title="<?=htmlspecialchars($t['short_name'])?>">
                      <?php if(!empty($t['icon'])): ?>
                        <img src="https://cdn.fcoplayers.com/<?=htmlspecialchars($t['icon'])?>" loading="lazy" alt="<?=htmlspecialchars($t['short_name'] ?: $t['short_name'])?>">
                      <?php else: ?>
                        <span class="hs-card__label"><?=htmlspecialchars($t['short_name'] ?: $t['short_name'])?></span>
                      <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                  </div>
                </div>
              </div>
              <div class="hs-divider"></div>
              <input type="text" placeholder="Tìm kiếm cầu thủ...." id="search_name_home" aria-label="Tìm kiếm cầu thủ FO4" autocomplete="off" />
            </div>
            <div class="km-card" id="kmCard">
              <div class="km-list"></div>
            </div>
          </div>
        </div>
    </section>
    <section class="season-section">
      <div class="season-container">

        <!-- Header -->
        <div class="season-header">
          <h2>MÙA THẺ FC ONLINE</h2>
          <!-- <span class="season-updated">Last Updated: <?=date('d.m.Y')?></span> -->
                  <p style="margin-bottom:2%" class="sge-bait">
            Tra cứu OVR (Raw Data) & phân tích biến động giá (Live Price BP) toàn hệ thống thẻ FO4 (25TOTY, ICON TM...). Bộ lọc thông minh giúp săn 'con bài quốc dân', tính toán tỷ lệ p/p tốt nhất cho mọi Team Color.
        </p>
        </div>

                    <div class="season-stats-bar">
  <div class="season-stat-box">
    <span class="season-stat-label">Tổng số mùa thẻ:</span>
    <strong class="season-stat-number season-stat-number--orange">
      <?=$total?>
    </strong>
  </div>

  <div class="season-stat-box season-stat-box-2">
    <span class="season-stat-label">Mùa mới nhất:</span>
    <a href="/mua-the/<?=htmlspecialchars($tournamentNew->slug)?>" class="season-stat-link season-stat-link--blue">
      <?=$tournamentNew->name?>
    </a>
  </div>

  <div class="season-stat-box season-stat-box-3">
    <span class="season-stat-label">Mùa đắt giá nhất:</span>
    <a href="/mua-the/<?=htmlspecialchars($tournaments[0]['slug'])?>" class="season-stat-link season-stat-link--pink">
        <?= $tournaments[0]['name'] ?>
    </a>
  </div>
    <label class="season-search-toggle">
      <svg class="season-search-icon" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
      <circle cx="11" cy="11" r="7.5" stroke="currentColor" stroke-width="2.4"/>
      <path d="M16.6 16.6L21 21" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
    </svg>
      <input
        type="text"
        placeholder="24ucl 24ty..."
        class="season-search"
        aria-label="Tìm mùa thẻ FC Online"
      />
  </label>
</div>

        <!-- Season grid -->
        <div class="season-grid-wrap" id="home-season-grid">
          <?php $featuredSeasonCount = 0; ?>
          <?php foreach ($tournaments as $tournament) {
              $featured = (int) $tournament['type'] === 1 && $featuredSeasonCount < 14;
              $featuredSeasonCount += (int) $featured;
          ?>
          <a href="/mua-the/<?=htmlspecialchars($tournament['slug'])?>" class="season-card" aria-label="Xem mùa thẻ <?=htmlspecialchars($tournament['name'])?>" data-name="<?=html_escape($tournament['name'] . ' ' . $tournament['short_name'] . ' ' . $tournament['slug'])?>"<?= $featured ? '' : ' data-extra-season hidden' ?>>
            <div class="season-card__content">
              <div class="season-card__icon">
                  <img src="<?=$tournament['image_url'] ? htmlspecialchars($tournament['image_url']) : 'https://cdn.fcoplayers.com/'.$tournament['icon']?>" alt="<?=htmlspecialchars($tournament['name'])?>" width="80" height="80" loading="lazy" />
              </div>
              <div class="season-card__name"><?=htmlspecialchars($tournament['short_name'] ?: $tournament['name'])?></div>
              <div class="season-card__meta">
                <span class="season-card__pos">Best for ST</span>
                <span class="season-card__ovr">OVR &nbsp;<em>~<?= $tournament['ovr_min'] ?>+</em></span>
              </div>
            </div>
            <span class="season-card__btn">Xem Review</span>
          </a>
          <?php } ?>
        </div>
        <?php if (count($tournaments) > $featuredSeasonCount) { ?>
          <button type="button" class="season-more" aria-controls="home-season-grid" aria-expanded="false">Xem thêm</button>
        <?php } ?>

      </div>
    </section>

    <section class="meta-section">
      <div class="meta-container">

        <!-- Header -->
        <header class="meta-header">
          <h2>CẦU THỦ FC ONLINE ĐÁNG DÙNG TRONG CHIẾN ĐẤU</h2>
          <p style="color:#9fb0c3;font-size:14px;margin-bottom:16px;">Radar dò tìm bến đỗ của những Cầu thủ META FO4 đang có Pick-rate (tỷ lệ chọn) cao nhất server . Phân tích tường tận hệ
          thống chỉ số ẩn (Trait), thông số thể hình, và xu hướng AI di chuyển (Work Rate). Dù triết lý của bạn là Taca-dada tạt
          cánh đánh đầu, ban bật trung lộ (Tiki-taka) hay phản công chớp nhoáng, danh sách Top Tier Players này sẽ gợi ý những mắt
          xích hoàn hảo để hoàn thiện sơ đồ chiến thuật 4-2-3-1, 4-2-2-2..</p>
        </header>

        <!-- Grid cards -->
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

      </div>
    </section>


    <section class="trust-stats" aria-label="Thống kê độ tin cậy dịch vụ">
      <ul class="trust-stats__list">
        <li class="trust-stats__item">
          <div class="trust-stats__top">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
              <path d="M12 2C17.523 2 22 6.477 22 12C22 17.523 17.523 22 12 22C6.477 22 2 17.523 2 12C2 6.477 6.477 2 12 2ZM12 4C9.87827 4 7.84344 4.84285 6.34315 6.34315C4.84285 7.84344 4 9.87827 4 12C4 14.1217 4.84285 16.1566 6.34315 17.6569C7.84344 19.1571 9.87827 20 12 20C14.1217 20 16.1566 19.1571 17.6569 17.6569C19.1571 16.1566 20 14.1217 20 12C20 9.87827 19.1571 7.84344 17.6569 6.34315C16.1566 4.84285 14.1217 4 12 4ZM12 6C12.2449 6.00003 12.4813 6.08996 12.6644 6.25272C12.8474 6.41547 12.9643 6.63975 12.993 6.883L13 7V11.586L15.707 14.293C15.8863 14.473 15.9905 14.7144 15.9982 14.9684C16.006 15.2223 15.9168 15.4697 15.7488 15.6603C15.5807 15.8508 15.3464 15.9703 15.0935 15.9944C14.8406 16.0185 14.588 15.9454 14.387 15.79L14.293 15.707L11.293 12.707C11.1376 12.5514 11.0378 12.349 11.009 12.131L11 12V7C11 6.73478 11.1054 6.48043 11.2929 6.29289C11.4804 6.10536 11.7348 6 12 6Z" fill="#3B9BFE"/>
            </svg>
            <strong class="trust-stats__number">Realtime</strong>
          </div>
          <span class="trust-stats__text">Cập nhật giá 24/7</span>
        </li>

        <li class="trust-stats__item trust-stats__item--top">
          <div class="trust-stats__top">
            <svg xmlns="http://www.w3.org/2000/svg" width="23" height="24" viewBox="0 0 23 24" fill="none">
              <path d="M11.5001 10.5C10.4834 10.5 9.50839 10.1049 8.78951 9.40165C8.07062 8.69839 7.66675 7.74456 7.66675 6.75C7.66675 5.75544 8.07062 4.80161 8.78951 4.09835C9.50839 3.39509 10.4834 3 11.5001 3C12.5167 3 13.4918 3.39509 14.2107 4.09835C14.9295 4.80161 15.3334 5.75544 15.3334 6.75C15.3334 7.74456 14.9295 8.69839 14.2107 9.40165C13.4918 10.1049 12.5167 10.5 11.5001 10.5ZM11.5001 4.5C10.2274 4.5 9.20008 5.505 9.20008 6.75C9.20008 7.995 10.2274 9 11.5001 9C12.7727 9 13.8001 7.995 13.8001 6.75C13.8001 5.505 12.7727 4.5 11.5001 4.5Z" fill="#3B9BFE"/>
              <path d="M20.7 16.5C20.2707 16.5 19.9333 16.17 19.9333 15.75C19.9333 15.33 20.2707 15 20.7 15C21.1293 15 21.4667 14.67 21.4667 14.25C21.4667 13.2554 21.0628 12.3016 20.3439 11.5983C19.625 10.8951 18.65 10.5 17.6333 10.5H16.1C15.6707 10.5 15.3333 10.17 15.3333 9.75C15.3333 9.33 15.6707 9 16.1 9C17.3727 9 18.4 7.995 18.4 6.75C18.4 5.505 17.3727 4.5 16.1 4.5C15.6707 4.5 15.3333 4.17 15.3333 3.75C15.3333 3.33 15.6707 3 16.1 3C17.1167 3 18.0917 3.39509 18.8106 4.09835C19.5295 4.80161 19.9333 5.75544 19.9333 6.75C19.9333 7.68 19.596 8.52 19.0133 9.18C21.298 9.78 23 11.82 23 14.25C23 15.495 21.9727 16.5 20.7 16.5ZM2.3 16.5C1.02733 16.5 0 15.495 0 14.25C0 11.82 1.68667 9.78 3.98667 9.18C3.41933 8.52 3.06667 7.68 3.06667 6.75C3.06667 5.75544 3.47053 4.80161 4.18942 4.09835C4.90831 3.39509 5.88334 3 6.9 3C7.32933 3 7.66667 3.33 7.66667 3.75C7.66667 4.17 7.32933 4.5 6.9 4.5C5.62733 4.5 4.6 5.505 4.6 6.75C4.6 7.995 5.62733 9 6.9 9C7.32933 9 7.66667 9.33 7.66667 9.75C7.66667 10.17 7.32933 10.5 6.9 10.5H5.36667C4.35 10.5 3.37498 10.8951 2.65609 11.5983C1.9372 12.3016 1.53333 13.2554 1.53333 14.25C1.53333 14.67 1.87067 15 2.3 15C2.72933 15 3.06667 15.33 3.06667 15.75C3.06667 16.17 2.72933 16.5 2.3 16.5ZM16.1 21H6.9C5.62733 21 4.6 19.995 4.6 18.75V17.25C4.6 14.355 7.00733 12 9.96667 12H13.0333C15.9927 12 18.4 14.355 18.4 17.25V18.75C18.4 19.995 17.3727 21 16.1 21ZM9.96667 13.5C8.95 13.5 7.97498 13.8951 7.25609 14.5983C6.5372 15.3016 6.13333 16.2554 6.13333 17.25V18.75C6.13333 19.17 6.47067 19.5 6.9 19.5H16.1C16.5293 19.5 16.8667 19.17 16.8667 18.75V17.25C16.8667 16.2554 16.4628 15.3016 15.7439 14.5983C15.025 13.8951 14.05 13.5 13.0333 13.5H9.96667Z" fill="#3B9BFE"/>
            </svg>
            <strong class="trust-stats__number"><?= number_format($visitor_total + 509681, 0, ',', '.') ?></strong>
          </div>
          <span class="trust-stats__text">Người dùng sử dụng</span>
        </li>

        <li class="trust-stats__item">
          <div class="trust-stats__top">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
              <path d="M21 10V19.5C21 19.8978 20.842 20.2794 20.5607 20.5607C20.2794 20.842 19.8978 21 19.5 21H4.5C4.10218 21 3.72064 20.842 3.43934 20.5607C3.15804 20.2794 3 19.8978 3 19.5V4.5C3 4.10218 3.15804 3.72064 3.43934 3.43934C3.72064 3.15804 4.10218 3 4.5 3H15" stroke="#3B9BFE" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M8 10L13 14L20.5 3.5" stroke="#3B9BFE" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <strong class="trust-stats__number">100%</strong>
          </div>
          <span class="trust-stats__text">Thông tin chính xác</span>
        </li>
      </ul>
    </section>

      <section class="fco-section">
        <div class="fco-container">
          <h2 class="fco-title">
            DỮ LIỆU CẦU THỦ, TOOL CÂN LƯƠNG, TÍNH THUẾ FC ONLINE - FC ONLINE PLAYERS
          </h2>

          <p class="fco-subtitle">
            Chào mừng bạn đến với FC ONLINE Players, với nền tảng dữ liệu toàn diện được phát triển bởi CEO Hàn Tiêu Minh Nhi, mang
            đến cho cộng đồng
            FC Online (FO4) Việt Nam có được nhiều thông tin trong FC Online chi tiết. Chúng tôi cung cấp giải pháp "All - in - one"
            giúp HLV nắm bắt thị trường,
            tối ưu đội hình và leo Rank hiệu quả.
          </p>

          <div class="fco-grid">
  <div class="fco-card" style="background: #11202E; padding: 24px; border-radius: 8px; border: 1px solid #1f2937;">
    <h3 style="color: #ffffff; font-size: 1.25rem; font-weight: 700; margin-bottom: 12px; text-transform: uppercase;">DỮ LIỆU CẦU THỦ</h3>
    <div class="fco-line" style="height: 2px; background: #10b981; width: 50px; margin-bottom: 16px;"></div>
    <ul style="list-style-type: none; padding: 0; margin: 0 0 20px 0; color: #9ca3af; font-size: 0.95rem; line-height: 1.6;">
      <li style="margin-bottom: 12px;">
        <strong style="color: #ffffff;">Soi giò cầu thủ chuyên sâu:</strong> Phân tích mọi thông số qua lăng kính <span style="color: #2ecc71; font-weight: 600;">Raw Data</span> tinh khiết, không qua bộ lọc làm tròn.
      </li>
      <li style="margin-bottom: 12px;">
        <strong style="color: #ffffff;">Bóc trần Chỉ số ẩn:</strong> Hiển thị đầy đủ <span style="color: #2ecc71; font-weight: 600;">Hidden Traits</span> bị ẩn trong game, đánh giá chính xác độ nảy và khả năng tì đè dựa trên <span style="color: #2ecc71; font-weight: 600;">Thể hình/Cân nặng</span> thực tế.
      </li>
      <li style="margin-bottom: 0;">
        <strong style="color: #ffffff;">Đo lường giá trị thực chiến:</strong> So sánh sự khác biệt tại <span style="color: #2ecc71; font-weight: 600;">Best Position</span> (Vị trí sở trường) để tránh bị đánh lừa bởi hệ số <span style="color: #2ecc71; font-weight: 600;">OVR ảo</span>.
      </li>
    </ul>
    <a href="/players" class="fco-btn" style="color: #2ecc71; text-decoration: none; font-size: 0.9rem; font-weight: 600;">Chi tiết →</a>
  </div>

  <div class="fco-card" style="background: #11202E; padding: 24px; border-radius: 8px; border: 1px solid #1f2937;">
    <h3 style="color: #ffffff; font-size: 1.25rem; font-weight: 700; margin-bottom: 12px; text-transform: uppercase;">CÂN LƯƠNG FC ONLINE</h3>
    <div class="fco-line" style="height: 2px; background: #10b981; width: 50px; margin-bottom: 16px;"></div>
    <ul style="list-style-type: none; padding: 0; margin: 0 0 20px 0; color: #9ca3af; font-size: 0.95rem; line-height: 1.6;">
      <li style="margin-bottom: 12px;">
        <strong style="color: #ffffff;">Phòng giả lập chiến thuật:</strong> Giải quyết triệt để bài toán hóc búa nhất — <span style="color: #2ecc71; font-weight: 600;">Giới hạn Lương (Salary Cap)</span>.
      </li>
      <li style="margin-bottom: 12px;">
        <strong style="color: #ffffff;">Lắp ráp đội hình:</strong> Tự do sắp xếp <span style="color: #2ecc71; font-weight: 600;">11 vị trí</span> chính thức, hệ thống tự động tính toán tổng lương toàn đội theo thời gian thực.
      </li>
      <li style="margin-bottom: 0;">
        <strong style="color: #ffffff;">Kích hoạt Buff sức mạnh:</strong> Mô phỏng chính xác các chỉ số cộng thêm từ <span style="color: #2ecc71; font-weight: 600;">Team Color</span> (Câu lạc bộ, Quốc gia, Mùa thẻ) và đo lường trước <span style="color: #2ecc71; font-weight: 600;">tổng quỹ BP</span> cần đầu tư.
      </li>
    </ul>
    <a href="/squad-builder" class="fco-btn" style="color: #2ecc71; text-decoration: none; font-size: 0.9rem; font-weight: 600;">Chi tiết →</a>
  </div>

  <div class="fco-card" style="background: #11202E; padding: 24px; border-radius: 8px; border: 1px solid #1f2937;">
    <h3 style="color: #ffffff; font-size: 1.25rem; font-weight: 700; margin-bottom: 12px; text-transform: uppercase;">GIẢ LẬP TÍNH THUẾ</h3>
    <div class="fco-line" style="height: 2px; background: #10b981; width: 50px; margin-bottom: 16px;"></div>
    <ul style="list-style-type: none; padding: 0; margin: 0 0 20px 0; color: #9ca3af; font-size: 0.95rem; line-height: 1.6;">
      <li style="margin-bottom: 12px;">
        <strong style="color: #ffffff;">Giả lập định giá TTCN:</strong> Phản ánh chính xác cơ chế vận hành và khấu trừ thuế từ Garena.
      </li>
      <li style="margin-bottom: 12px;">
        <strong style="color: #ffffff;">Tối ưu hóa lợi nhuận:</strong> Tự động áp dụng triệt để các biến số giảm trừ như <span style="color: #2ecc71; font-weight: 600;">VIP (10%)</span>, <span style="color: #2ecc71; font-weight: 600;">SVIP (30%)</span>, <span style="color: #2ecc71; font-weight: 600;">PC Bang (30%)</span> và các loại Coupon giảm phí.
      </li>
      <li style="margin-bottom: 0;">
        <strong style="color: #ffffff;">Quản trị rủi ro:</strong> Tính toán chính xác <span style="color: #2ecc71; font-weight: 600;">Net Profit</span> (Mức BP thực nhận), giúp HLV làm chủ dòng tiền và tự tin lướt sóng thị trường mà không lo <span style="color: #2ecc71; font-weight: 600;">"gãy vốn"</span>.
      </li>
    </ul>
    <span class="fco-btn" style="color: #2ecc71; text-decoration: none; font-size: 0.9rem; font-weight: 600;">Chi tiết →</span>
  </div>
</div>
        </div>
      </section>
    <section class="faq-section">
        <div class="faq-container">
          <h2>Câu hỏi thường gặp</h2>

          <div class="faq-list">

            <!-- Item active -->
            <article class="faq-item active">
              <button class="faq-question">
              Dữ liệu FCO Players update nhanh cỡ nào so với In-game?
                <span class="faq-icon"><img src="/images/faq-icon-1.svg"></span>
              </button>
              <div class="faq-answer">
              Dữ liệu trên FCO Players được đồng bộ gần như real-time, với chu kỳ Sync API 5 phút/lần. Điều này có nghĩa là khi giá cầu thủ, chỉ số, hoặc biến động thị trường thay đổi trong game, web FCO Players sẽ cập nhật rất nhanh, đủ để bạn đầu tư – mua bán – check giá trước khi ra quyết định, hạn chế lệch giá gây mất BP.
              </div>
            </article>

            <article class="faq-item">
              <button class="faq-question">
              Tính thuế trên web có chuẩn từng đơn vị BP không?
                <span class="faq-icon"><img src="/images/faq-icon-2.svg"></span>
              </button>
              <div class="faq-answer">
              Chuẩn 100% từng đơn vị BP nhờ thuật toán thuế VIP/SVIP độc quyền. FCO Players không làm tròn số ước lượng mà mô phỏng chính xác cơ chế trừ thuế trong game, giúp bạn biết trước lãi/lỗ thật sự trước khi niêm yết cầu thủ.
              </div>
            </article>

            <article class="faq-item">
              <button class="faq-question">
              Tại sao chỉ số ẩn trên web khác trong game?
                <span class="faq-icon"><img src="/images/faq-icon-2.svg"></span>
              </button>
              <div class="faq-answer">
              Vì FCO Players hiển thị Raw Data (dữ liệu gốc), còn In-game chỉ hiển thị UI đã bị filter. Game thường làm tròn hoặc ẩn bớt một số thông số để dễ nhìn, trong khi FCO Players cho bạn toàn bộ chỉ số thật, đặc biệt quan trọng khi soi AI, phản ứng và độ mượt của cầu thủ.
              </div>
            </article>

            <article class="faq-item">
              <button class="faq-question">
              Xây đội hình xong có link chia sẻ để hỏi ý kiến bạn bè không?
                <span class="faq-icon"><img src="/images/faq-icon-2.svg"></span>
              </button>
              <div class="faq-answer">
              Có, Squad Builder trên FCO Players hỗ trợ tạo Share Link ngay sau khi build xong đội hình. Bạn có thể gửi link cho bạn bè, group Discord hoặc hội nhóm để xin góp ý chiến thuật, lương, team color rất tiện.
              </div>
            </article>

            <article class="faq-item">
              <button class="faq-question">
                Tra cứu trên điện thoại có mượt không?
                <span class="faq-icon"><img src="/images/faq-icon-2.svg"></span>
              </button>
              <div class="faq-answer">
              Rất mượt, vì FCO Players được tối ưu dưới dạng PWA siêu nhẹ. Web load nhanh, cuộn mượt, dùng tốt trên cả Android lẫn iOS, phù hợp để check cầu thủ nhanh khi đang đá hoặc canh chợ.
              </div>
            </article>

            <article class="faq-item">
              <button class="faq-question">
              Giá cầu thủ trên FCO Players có phản ánh đúng biến động chợ trong game không?
                <span class="faq-icon"><img src="/images/faq-icon-2.svg"></span>
              </button>
              <div class="faq-answer">
              Có, vì dữ liệu giá được lấy trực tiếp từ API thị trường và cập nhật 5 phút/lần. Nhờ vậy, người chơi có thể bắt sóng tăng/giảm giá nhanh, đặc biệt khi có SBC, sự kiện hoặc meta mới.
              </div>
            </article>

            <article class="faq-item">
              <button class="faq-question">
              Dữ liệu trên FCO Players có bị “buff tay” hay chỉnh sửa không?
                <span class="faq-icon"><img src="/images/faq-icon-2.svg"></span>
              </button>
              <div class="faq-answer">
                Không, toàn bộ dữ liệu đều là dữ liệu gốc (Raw Data) lấy từ hệ thống, không can thiệp chủ quan. Điều này giúp người chơi đánh giá cầu thủ khách quan, không bị cảm tính hay quảng cáo dẫn dắt.
              </div>
            </article>


            <article class="faq-item">
              <button class="faq-question">
                Có so sánh trực tiếp 2 cầu thủ cùng vị trí được không?
                <span class="faq-icon"><img src="/images/faq-icon-2.svg"></span>
              </button>
              <div class="faq-answer">
                Có, FCO Players cho phép so sánh chi tiết chỉ số, AI và chỉ số ẩn giữa các cầu thủ. Tính năng này rất hữu ích khi phân vân giữa 2 mùa thẻ hoặc 2 mức BP gần nhau.
              </div>
            </article>

          </div>
        </div>
  </section>
    <?php $this->load->view('includes/footer_v2')?>
  </main>
</body>
<script>
$('.faq-question').on('click', function () {
  const $item = $(this).closest('.faq-item');

  // đóng tất cả item khác
  $('.faq-item').not($item)
    .removeClass('active')
    .find('.faq-icon img')
    .attr('src', '/images/faq-icon-2.svg');

  // toggle item hiện tại
  const isActive = $item.hasClass('active');
  $item.toggleClass('active');

  $item.find('.faq-icon img').attr(
    'src',
    isActive
      ? '/images/faq-icon-2.svg'
      : '/images/faq-icon-1.svg'
  );
});
$("#search_name_home").on("keyup", function () {
    searchPerson(2)
  })

  document.addEventListener('DOMContentLoaded', function () {
    const seasonSearch = document.querySelector('.season-search');
    const cards = document.querySelectorAll('#home-season-grid .season-card');
    const moreButton = document.querySelector('.season-more');
    let expanded = false;

    function updateSeasons() {
      const keywords = seasonSearch.value.trim().toLowerCase().split(/\s+/).filter(Boolean);
      cards.forEach(card => {
        card.hidden = keywords.length
          ? !keywords.some(keyword => card.dataset.name.toLowerCase().includes(keyword))
          : !expanded && card.hasAttribute('data-extra-season');
      });
      if (moreButton) {
        moreButton.hidden = keywords.length > 0;
      }
    }

    seasonSearch.addEventListener('input', updateSeasons);
    if (moreButton) {
      moreButton.addEventListener('click', function () {
        expanded = !expanded;
        moreButton.setAttribute('aria-expanded', String(expanded));
        moreButton.textContent = expanded ? 'Thu gọn' : 'Xem thêm';
        updateSeasons();
        if (!expanded) {
          moreButton.scrollIntoView({ block: 'nearest' });
        }
      });
    }
    updateSeasons();
  });

  // Close km-card on outside click
  const kmCard = document.getElementById("kmCard");
  const searchInput = document.getElementById("search_name_home");
  document.addEventListener("click", function (event) {
    const dropdown = document.getElementById("hsDropdown");
    // close km-card
    if (kmCard && !kmCard.contains(event.target) && !searchInput.contains(event.target)) {
      kmCard.style.display = "none";
      $("#search_name_home").val('');
    }
    // close season dropdown
    if (dropdown && !dropdown.contains(event.target)) {
      dropdown.classList.remove('open');
      document.getElementById('hsDropdownBtn').setAttribute('aria-expanded', 'false');
    }
  });

  // Custom dropdown logic — season card grid
  (function() {
    const btn      = document.getElementById('hsDropdownBtn');
    const panel    = document.getElementById('hsDropdownList');
    const label    = document.getElementById('hsDropdownLabel');
    const dropdown = document.getElementById('hsDropdown');
    const selectAllBtn = document.getElementById('hsSelectAll');
    let selectedValue = '';
    let selectedSlug  = '';

    btn.addEventListener('click', function(e) {
      e.stopPropagation();
      const isOpen = dropdown.classList.toggle('open');
      btn.setAttribute('aria-expanded', isOpen);
      if (isOpen) { setTimeout(() => { const s = document.getElementById('hsSeasonSearch'); if(s) s.focus(); }, 50); }
    });

    const seasonSearchEl = document.getElementById('hsSeasonSearch');
    if (seasonSearchEl) {
      seasonSearchEl.addEventListener('input', function(e) {
        e.stopPropagation();
        const kws = this.value.trim().toLowerCase().split(/\s+/).filter(Boolean);
        panel.querySelectorAll('.hs-card').forEach(function(card) {
          const name = (card.dataset.value || '').toLowerCase();
          const show = kws.length === 0 || kws.some(k => name.includes(k));
          card.style.display = show ? '' : 'none';
        });
      });
      seasonSearchEl.addEventListener('click', function(e) { e.stopPropagation(); });
      seasonSearchEl.addEventListener('keydown', function(e) { e.stopPropagation(); });
    }

    panel.querySelectorAll('.hs-card').forEach(function(card) {
      card.addEventListener('click', function() {
        panel.querySelectorAll('.hs-card').forEach(c => {
          c.classList.remove('active');
          c.setAttribute('aria-selected', 'false');
        });
        this.classList.add('active');
        this.setAttribute('aria-selected', 'true');
        selectedValue = this.dataset.value || '';
        selectedSlug  = this.dataset.slug  || '';

        if (!selectedValue) {
          label.textContent = 'Mùa thẻ';
        } else {
          const img = this.querySelector('img');
          label.textContent = img
            ? (this.title || selectedValue.split(' ').pop())
            : (this.querySelector('.hs-card__label')?.textContent.trim() || 'Mùa thẻ');
        }

        dropdown.classList.remove('open');
        btn.setAttribute('aria-expanded', 'false');
        const q = document.getElementById('search_name_home').value.trim();
        if (q) searchPerson(2);
      });
    });

    if (selectAllBtn) {
      selectAllBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        panel.querySelectorAll('.hs-card').forEach(c => {
          c.classList.remove('active');
          c.setAttribute('aria-selected', 'false');
        });
        const allCard = panel.querySelector('.hs-card[data-value=""]');
        if (allCard) { allCard.classList.add('active'); allCard.setAttribute('aria-selected','true'); }
        selectedValue = '';
        selectedSlug  = '';
        label.textContent = 'Mùa thẻ';
        dropdown.classList.remove('open');
        btn.setAttribute('aria-expanded', 'false');
        const q = document.getElementById('search_name_home').value.trim();
        if (q) searchPerson(2);
      });
    }

    window.getSelectedSeason     = function() { return selectedValue; };
    window.getSelectedSeasonSlug = function() { return selectedSlug; };
  })();
function showFullText2() {
    document.getElementById("more-text-2").style.display = "inline"; // Hiện nội dung ẩn
    document.getElementById("dots-2").style.display = "none";        // Mất dấu ba chấm (...)
    document.getElementById("read-more-link-2").style.display = "none"; // Mất chữ Xem thêm
}
function showFullText3() {
    document.getElementById("more-text-3").style.display = "inline"; // Hiện nội dung ẩn
    document.getElementById("dots-3").style.display = "none";        // Mất dấu ba chấm (...)
    document.getElementById("read-more-link-3").style.display = "none"; // Mất chữ Xem thêm
}

// Đổi từ 'click' thành 'mousedown'
document.querySelector('.icon-btn[aria-label="Reset"]').addEventListener('mousedown', function(e) {
    // Ngăn chặn sự kiện blur của input làm gián đoạn
    e.preventDefault(); 

    const input = document.querySelector('.season-search');
    
    // Xóa nội dung
    input.value = '';

    // Kích hoạt sự kiện input để bộ lọc nhận diện
    const event = new Event('input', { bubbles: true });
    input.dispatchEvent(event);

    // Vẫn giữ focus ở ô input sau khi xóa
    input.focus();
});
</script>

</html>