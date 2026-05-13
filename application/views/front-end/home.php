<!DOCTYPE html>
<html lang="vi">
<?php $this->load->view('includes/head_v2')?>
<link rel="stylesheet" href="/assets/css/home.css?v=<?=time()?>">
<body style="background: #0F212E;">
  <?php $this->load->view('includes/header_v2')?>
  <div class="overlay"></div>
  <main>
    <section class="hero">
        <div class="hero-container">

          <!-- LEFT CONTENT -->
          <div class="hero-content">
            <h1 id="main-heading">FCO Players - Nền tảng dữ liệu FC Online Top đầu Việt Nam</h1>
<p class="sge-bait">
    FCOplayers.Com là bách khoa toàn thư FC Online (FO4) hàng đầu Việt Nam<span id="dots">...</span>
    <span id="more-text" style="display: none;">
        , đồng bộ Real-time 24/7 từ máy chủ Nexon/Garena. Cung cấp bộ công cụ tối thượng cho mọi HLV: <strong>Squad Builder cân lương chuẩn Meta</strong>, <strong>Giả lập tính thuế chuyển nhượng BP</strong>, và từ điển soi <strong>Chỉ số ẩn (Hidden Traits)</strong>. Bệ phóng dữ liệu All-in-one giúp bạn phân tích thị trường thẻ, leo rank xếp hạng và tối ưu hóa 'Dream Team' bất bại.
    </span>
    <a href="javascript:void(0)" id="read-more-link" onclick="showFullText()" style="color: #007bff; text-decoration: none; font-weight: bold; margin-left: 5px;">Xem thêm</a>
</p>

            <div class="box-btn">
              <a href="/players" class="hero-cta">
                Chi tiết cầu thủ
              </a>
            </div>
            <div class="hero-login">
              <span>Đăng nhập nhanh</span>
              <div class="login-icons">
                <a href="#" aria-label="Login Google"><img src="/images/icon_google.svg"></a>
                <a href="#" aria-label="Login Facebook"><img src="/images/icon_facebook.svg"></a>
                <a href="#" aria-label="Login Line"><img src="/images/icon_line.svg"></a>
                <a href="#" aria-label="Login Discord"><img src="/images/icon_discord.svg"></a>
              </div>
            </div>
          </div>

          <!-- RIGHT CONTENT -->
          <div class="hero-cards">
            <article class="hero-card">
             
              <div class="image">
                <img src="/images/banner_luong.svg" alt="Cân lương FC Online tối ưu đội hình">
              </div>
              <div class="card-footer">
                <span>Cân lương FC Online</span>
                <a href="/squad-builder"><span class="arrow"><img src="/images/circle-arrow-right.svg" alt="arrow"></span>  </a>
              </div>
            
            </article>

            <article class="hero-card">
              <div class="image">
                <img src="/images/banner_thue.svg" alt="Đội hình tiêu biểu">
              </div>
              <div class="card-footer">
                <span>Đội hình tiêu biểu</span>
                <a href="/squads"> <span class="arrow"><img src="/images/circle-arrow-right.svg" alt="arrow"></span></a>
              </div>
            </article>
          </div>

        </div>

      <!-- SEARCH BAR -->
        <div class="hero-search">
          <!-- <select aria-label="Loại tìm kiếm">
            <option>Cầu thủ</option>
            <option>Đội bóng</option>
            <option>Meta</option>
          </select> -->

          <input
            type="text"
            placeholder="Tìm kiếm cầu thủ, chỉ số, mùa giải..."
            id="search_name_home"
            aria-label="Tìm kiếm cầu thủ FO4"
          />

          <button><img src="/images/icon_search.svg"> Tìm kiếm</button>

          <div class="km-card" id="kmCard">
        <div class="km-list">
          <!-- item -->
          
        </div>
      </div>
        </div>
       
    </section>
    <section class="season-section">
      <div class="season-container">

        <!-- Header -->
        <div class="season-header">
          <h2>MÙA THẺ FC ONLINE</h2>
            
          <div class="season-tools">
            <!--<button class="icon-btn" aria-label="Bộ lọc">-->
            <!--  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">-->
            <!--      <path d="M10 20C9.99992 20.1858 10.0516 20.368 10.1493 20.5261C10.247 20.6842 10.3868 20.8119 10.553 20.895L12.553 21.895C12.7055 21.9712 12.8749 22.0072 13.0452 21.9994C13.2156 21.9917 13.3811 21.9406 13.526 21.8509C13.671 21.7613 13.7907 21.636 13.8736 21.4871C13.9566 21.3381 14.0001 21.1705 14 21V14C14.0002 13.5044 14.1845 13.0265 14.517 12.659L21.74 4.67C21.8695 4.52656 21.9546 4.34868 21.9851 4.15788C22.0156 3.96708 21.9902 3.77153 21.9119 3.59487C21.8336 3.41822 21.7058 3.26802 21.544 3.16245C21.3822 3.05688 21.1932 3.00046 21 3H3.00001C2.80661 3.00007 2.61739 3.05622 2.45526 3.16164C2.29312 3.26706 2.16503 3.41723 2.08651 3.59396C2.00799 3.7707 1.98239 3.96641 2.01283 4.15739C2.04327 4.34837 2.12843 4.52643 2.25801 4.67L9.48301 12.659C9.81554 13.0265 9.99978 13.5044 10 14V20Z" stroke="#2C414F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>-->
            <!--  </svg>-->
            <!--</button>-->

            <input
              type="text"
              placeholder="24ucl 24ty..."
              class="season-search"
              aria-label="Tìm mùa thẻ FC Online"
            />

            <button class="search-btn"><img src="/images/icon_search.svg"> Tìm kiếm</button>
            <button class="icon-btn" aria-label="Reset">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
              <path d="M0.888916 8.8889C0.888916 10.4711 1.35811 12.0179 2.23716 13.3335C3.11621 14.649 4.36564 15.6744 5.82745 16.2799C7.28925 16.8854 8.89779 17.0439 10.4496 16.7352C12.0015 16.4265 13.4269 15.6646 14.5458 14.5457C15.6646 13.4269 16.4265 12.0015 16.7352 10.4496C17.0439 8.89777 16.8854 7.28924 16.2799 5.82743C15.6744 4.36562 14.6491 3.11619 13.3335 2.23714C12.0179 1.35809 10.4712 0.888901 8.88891 0.888901C6.65243 0.897314 4.50578 1.76999 2.8978 3.32445L0.888916 5.33334" stroke="#2C414F" stroke-width="1.77778" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M0.888916 0.888901V5.33334H5.33336" stroke="#2C414F" stroke-width="1.77778" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            </button>
          </div>
        </div>
<p style="margin-bottom:2%" class="sge-bait">
    Tra cứu OVR (Raw Data) & phân tích biến động giá (Live Price BP) toàn hệ thống thẻ FO4 (25TOTY, ICON TM...)<span id="dots-2">...</span>
    <span id="more-text-2" style="display: none;">
        . Bộ lọc thông minh giúp săn 'con bài quốc dân', tính toán tỷ lệ p/p tốt nhất cho mọi Team Color.
    </span>
    <a href="javascript:void(0)" id="read-more-link-2" onclick="showFullText2()" style="color: #007bff; text-decoration: none; font-weight: bold; margin-left: 5px;">Xem thêm</a>
</p>
        <!-- Season grid -->
        <div class="season-box">
          <ul class="season-grid">
          <?php foreach($tournaments as $tournament) {?>
              <li class="season-item">
                <a href="/mua-the/<?=$tournament['slug']?>" aria-label="Xem mùa thẻ <?=$tournament['name'] ?? 'tournament'?>" data-name="<?=strtolower($tournament['name'] . ' ' . $tournament['short_name'])?>">
                  <img src="https://cdn.fcoplayers.com/<?=$tournament['icon']?>" alt="Mùa thẻ <?=$tournament['name'] ?? 'tournament'?>" width="100" height="100" loading="lazy" />
                </a>
              </li>
              <?php } ?>
          </ul>
        </div>

      </div>
    </section>

    <section class="meta-section">
      <div class="meta-container">

        <!-- Header -->
        <header class="meta-header">
          <h2>CẦU THỦ FC ONLINE ĐÁNG DÙNG TRONG CHIẾN ĐẤU</h2>
          <p class="sge-bait" style="margin-bottom:2%">
    Radar dò tìm bến đỗ của những Cầu thủ META FO4 đang có Pick-rate (tỷ lệ chọn) cao nhất server<span id="dots-3">...</span>
    <span id="more-text-3" style="display: none;">
        . Phân tích tường tận hệ thống chỉ số ẩn (Trait), thông số thể hình, và xu hướng AI di chuyển (Work Rate). Dù triết lý của bạn là Taca-dada tạt cánh đánh đầu, ban bật trung lộ (Tiki-taka) hay phản công chớp nhoáng, danh sách Top Tier Players này sẽ gợi ý những mắt xích hoàn hảo để hoàn thiện sơ đồ chiến thuật 4-2-3-1, 4-2-2-2..
    </span>
    <a href="javascript:void(0)" id="read-more-link-3" onclick="showFullText3()" style="color: #007bff; text-decoration: none; font-weight: bold; margin-left: 5px;">Xem thêm</a>
</p>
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
          <strong class="trust-stats__number"><?=$visitor_total?>+</strong>
          <span class="trust-stats__text">Người dùng sử dụng</span>
        </li>

        <li class="trust-stats__item">
          <strong class="trust-stats__number">Realtime</strong>
          <span class="trust-stats__text">Cập nhật dữ liệu 24/7</span>
        </li>

        <li class="trust-stats__item">
          <strong class="trust-stats__number">100%</strong>
          <span class="trust-stats__text">Thông tin chính xác</span>
        </li>
      </ul>
    </section>
    
    <section class="feature-section">
      <div class="feature-container">

        <!-- LEFT: MAIN TOOL -->
        <article class="feature-main">
          <h2 class="section-title">CÂN LƯƠNG FC ONLINE</h2>

          <div class="feature-card">
            <img
              src="/images/can-luong-banner.svg"
              alt="Cân lương FC Online – công cụ tối ưu đội hình FO4"
              class="feature-image"
            />

            <div class="feature-info">
              <div class="feature-logo">
                <img src="/images/fc-online-logo.svg" alt="FC Online">
              </div>

              <div class="feature-text">
                
                <p>
                  Công cụ cân lương FC Online chính xác nhất. Hỗ trợ tính toán quỹ lương, tối ưu đội hình với các mùa thẻ mới nhất giúp bạn xây dựng team color chuẩn Meta dễ dàng.
                </p>
                <a href="/squad-builder" class="feature-btn">
                  Cân lương FC Online →
                </a>
              </div>
            </div>
          </div>
        </article>

        <!-- RIGHT: WEEKLY HIGHLIGHT -->
        <!--<aside class="feature-side">-->
        <!--  <h2 class="section-title">Tiêu điểm tuần</h2>-->
        <!--  <div class="box-card">-->
        <!--    <article class="highlight-card">-->
        <!--      <img-->
        <!--        src="/images/tieu_diem_1.svg"-->
        <!--        alt="Top 5 tiền đạo gánh team mùa 24TY"-->
        <!--      />-->

        <!--      <div class="highlight-content">-->
        <!--        <h3>-->
        <!--          Top 5 tiền đạo (ST) “gánh team” mùa 24TY đáng đầu tư nhất-->
        <!--        </h3>-->
        <!--        <p class="author"><a class="box__link" href="/author/han-tieu-minh-nhi">Hàn Tiêu Minh Nhi</a>  <span class="arrow"><img src="/images/circle-arrow-right.svg" alt="arrow"></span></p>-->
        <!--      </div>-->
        <!--    </article>-->

        <!--    <article class="highlight-card">-->
        <!--      <img-->
        <!--        src="/images/tieu_diem_2.svg"-->
        <!--        alt="Cyber Arena 2026 cập nhật shop quy đổi"-->
        <!--      />-->

        <!--      <div class="highlight-content">-->
        <!--        <h3>-->
        <!--          [Cyber Arena 2026] Cập nhật tính năng shop quy đổi mới-->
        <!--        </h3>-->
        <!--        <p class="author"><a class="box__link" href="/author/han-tieu-minh-nhi">Hàn Tiêu Minh Nhi</a> <span class="arrow"><img src="/images/circle-arrow-right.svg" alt="arrow"></span></p>-->
        <!--      </div>-->
        <!--    </article>-->
        <!--  </div>-->
        <!--</aside>-->
      </div>
    </section>


 

    <!--<section class="news-section">-->
    <!--  <div class="news-container">-->

        <!-- Header -->
    <!--    <header class="news-header">-->
    <!--      <h2>Tin tức &amp; Chiến thuật</h2>-->
    <!--    </header>-->

        <!-- Top featured -->
    <!--    <div class="news-top">-->
          <!-- Big featured -->
    <!--      <article class="news-feature news-feature--big">-->
    <!--        <a href="#">-->
    <!--          <img-->
    <!--            src="/images/news-big.svg"-->
    <!--            alt="Công bố giải đấu Cyber Cup 10.01 – sân loạt quà độc quyền"-->
    <!--            loading="lazy"-->
    <!--          />-->
    <!--          <div class="news-overlay">-->
    <!--            <h3>-->
    <!--              Công bố giải đấu Cyber Cup 10.01 và 11.01 – sân loạt quà hiện vật độc quyền của Cyber Arena-->
    <!--            </h3>-->
    <!--            <p class="news-author"><a class="box__link" href="/author/han-tieu-minh-nhi">Hàn Tiêu Minh Nhi</a></p>-->
    <!--          </div>-->
    <!--        </a>-->
    <!--      </article>-->

          <!-- Side featured -->
    <!--      <article class="news-feature news-feature--side">-->
    <!--        <a href="#">-->
    <!--          <img-->
    <!--            src="/images/news-side.svg"-->
    <!--            alt="Sự kiện Tỷ Phú 2.0 – săn dàn sao unexpected transfer"-->
    <!--            loading="lazy"-->
    <!--          />-->
    <!--          <div class="news-overlay">-->
    <!--            <h3>-->
    <!--              [Sự kiện Tỷ Phú 2.0] Săn ngay dàn sao unexpected transfer giá trị!-->
    <!--            </h3>-->
    <!--            <p class="news-author"><a class="box__link" href="/author/han-tieu-minh-nhi">Hàn Tiêu Minh Nhi</a></p>-->
    <!--            <span class="arrow"><img src="/images/circle-arrow-right.svg" alt="arrow"></span>-->
    <!--          </div>-->
    <!--        </a>-->
    <!--      </article>-->
    <!--    </div>-->

        <!-- Bottom list -->
    <!--    <div class="news-list">-->
    <!--      <article class="news-item">-->
    <!--        <a href="#">-->
    <!--          <img src="/images/news-1.svg" alt="Cập nhật roster FC Online 2025" loading="lazy" />-->
    <!--          <div class="content">-->
    <!--            <h4>[Bản tin] Cập nhật roster FC Online – mùa giải mới 2025</h4>-->
    <!--            <time datetime="2026-12-12"><img src="/images/icon_date.svg">12.12.2026</time>-->
    <!--          </div>-->
    <!--        </a>-->
    <!--      </article>-->

    <!--      <article class="news-item">-->
    <!--        <a href="#">-->
    <!--          <img src="/images/news-2.svg" alt="Học viện FC Online – giải đáp meta" loading="lazy" />-->
    <!--          <div class="content">-->
    <!--            <h4>[Giải đáp] Meta FC Online – từ A đến Z</h4>-->
    <!--            <time datetime="2026-12-12"><img src="/images/icon_date.svg">12.12.2026</time>-->
    <!--          </div>-->
    <!--        </a>-->
    <!--      </article>-->

    <!--      <article class="news-item">-->
    <!--        <a href="#">-->
    <!--          <img src="/images/news-3.svg" alt="FC Online mùa mới" loading="lazy" />-->
    <!--          <div class="content">-->
    <!--          <h4>[Bản tin] FC Online – cập nhật mùa giải mới</h4>-->
    <!--            <time datetime="2026-12-12"><img src="/images/icon_date.svg">12.12.2026</time>-->
    <!--          </div>-->
    <!--        </a>-->
    <!--      </article>-->

    <!--      <article class="news-item">-->
    <!--        <a href="#">-->
    <!--          <img src="/images/news-4.svg" alt="FC Online – Change for the greater" loading="lazy" />-->
    <!--          <div class="content">-->
    <!--            <h4>[Thông báo] FC Online – Change for the greater</h4>-->
    <!--            <time datetime="2026-12-12"><img src="/images/icon_date.svg">12.12.2026</time>-->
    <!--          </div>-->
    <!--        </a>-->
    <!--      </article>-->
    <!--    </div>-->

    <!--  </div>-->
    <!--</section>-->
    <section class="fco-section">
      <div class="fco-container">
        <h2 class="fco-title">
         DỮ LIỆU CẦU THỦ, TOOL CÂN LƯƠNG, TÍNH THUẾ FC ONLINE - FC ONLINE PLAYERS
        </h2>
        <p class="fco-subtitle">
          Chào mừng bạn đến với FC ONLINE Players, với nền tảng dữ liệu toàn diện được phát triển bởi CEO Hàn Tiêu Minh Nhi, mang đến cho cộng đồng <br> 
          FC Online (FO4) Việt Nam có được nhiều thông tin trong FC Online chi tiết. Chúng tôi cung cấp giải pháp "All - in - one" giúp HLV nắm bắt thị trường,<br>
          tối ưu đội hình và leo Rank hiệu quả.
        </p>

        <div class="fco-grid">
          <div class="fco-card">
            <h3>DỮ LIỆU CẦU THỦ</h3>
            <ul style="list-style-type: disc; padding-left: 20px; color: #ffffff; line-height: 1.8; font-family: sans-serif; margin-top: 15px;">
    <li style="margin-bottom: 1px;">
        <strong style="color: #ffffff;">Soi giò cầu thủ chuyên sâu:</strong> Phân tích mọi thông số qua lăng kính <span style="color: #00ffcc;">Raw Data</span> tinh khiết, không qua bộ lọc làm tròn.
    </li>
    <li style="margin-bottom: 1px;">
        <strong style="color: #ffffff;">Bóc trần hệ thống chỉ số ẩn:</strong> Hiển thị đầy đủ các <span style="color: #00ffcc;">Hidden Stats</span> không xuất hiện trong game, đánh giá chính xác độ nảy và khả năng càn lướt dựa trên <span style="color: #00ffcc;">Thể hình/Cân nặng</span> thực tế.
    </li>
    <li style="margin-bottom: 1px;">
        <strong style="color: #ffffff;">Đo lường giá trị thực chiến:</strong> So sánh sự khác biệt tại <span style="color: #00ffcc;">Best Position</span> (Vị trí sở trường) để tránh bị đánh lừa bởi hệ số <span style="color: #00ffcc;">OVR ảo</span>.
    </li>
</ul>
            <a href="#">Xem chỉ số ẩn ngay →</a>
          </div>
          
          <div class="fco-card">
            <h3>CÂN LƯƠNG FC ONLINE</h3>
            <ul style="list-style-type: disc; padding-left: 20px; color: #ffffff; line-height: 1.8; font-family: sans-serif; margin-top: 15px;">
    <li style="margin-bottom: 1px;">
        <strong style="color: #ffffff;">Phòng giả lập chiến thuật:</strong> Giải quyết triệt để bài toán hóc búa nhất — <span style="color: #00ffcc;">Giới hạn lương (Salary Cap)</span>.
    </li>
    <li style="margin-bottom: 1px;">
        <strong style="color: #ffffff;">Lắp ráp đội hình:</strong> Tự do sắp xếp <span style="color: #00ffcc;">11 vị trí</span> chính thức, hệ thống tự động tính toán tổng lương toàn đội theo thời gian thực.
    </li>
    <li style="margin-bottom: 1px;">
        <strong style="color: #ffffff;">Kích hoạt Buff sức mạnh:</strong> Mô phỏng chính xác các chỉ số cộng thêm từ <span style="color: #00ffcc;">Team Color</span> (Câu lạc bộ, Quốc gia, Mùa thẻ) và đo lường trước <span style="color: #00ffcc;">tổng quỹ BP</span> cần đầu tư.
    </li>
</ul>
            <a href="/squad-builder">Xây đội hình ngay →</a>
          </div>
          
          <div class="fco-card">
            <h3>GIẢ LẬP TÍNH THUẾ</h3>
            <ul style="list-style-type: disc; padding-left: 20px; color: #ffffff; line-height: 1.8; font-family: sans-serif;">
    <li style="margin-bottom: 1px;">
        <strong style="color: #ffffff;">Công cụ giả lập định giá TTCN FO4:</strong> Phản ánh chuẩn xác cơ chế vận hành từ Garena.
    </li>
    <li style="margin-bottom: 1px;">
        <strong style="color: #ffffff;">Tối ưu hóa lợi nhuận:</strong> Tự động áp dụng triệt để các biến số giảm trừ như <span style="color: #00ffcc;">VIP (10%)</span>, <span style="color: #00ffcc;">SVIP (20%)</span>, <span style="color: #00ffcc;">thẻ PC Bang (30%)</span> và các loại Coupon giảm phí.
    </li>
    <li style="margin-bottom: 1px;">
        <strong style="color: #ffffff;">Quản trị rủi ro:</strong> Công bố chính xác <span style="color: #00ffcc;">Net Profit</span> (Mức BP thực nhận), giúp HLV chủ động tính toán dòng tiền và tự tin lướt sóng thị trường mà không lo "gãy vốn".
    </li>
</ul>
            <a href="#">Tính thuế ngay →</a>
          </div>
          
          <!--<div class="fco-card">-->
          <!--  <h3>NÂNG CẤP THẺ</h3>-->
          <!--  <p>-->
          <!--  Phòng thí nghiệm “test nhân phẩm” cho các tín đồ đam mê bộ môn đỏ đen. Mô phỏng tỷ lệ đập thẻ sát với thực tế, giúp anh em giải tỏa cơn khát “hóa vàng” hoặc tìm quy luật mồi thẻ để chọn giờ đẹp trước khi khô máu ép thật.-->
          <!--  </p>-->
          <!--  <a href="#">Nâng cấp thẻ ngay →</a>-->
          <!--</div>-->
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
    const searchInput = document.querySelector('.season-search');
    const items = document.querySelectorAll('.season-item');

    searchInput.addEventListener('input', function () {
      const keyword = this.value.trim().toLowerCase();
      items.forEach(item => {
        const link = item.querySelector('a');
        const name = link.dataset.name;

        if (name.includes(keyword)) {
          item.style.display = '';
        } else {
          item.style.display = 'none';
        }
      });
    });
  });

  const kmCard = document.getElementById("kmCard");
  const searchInput = document.getElementById("search_name_home");
  document.addEventListener("click", function (event) {
    if (kmCard.contains(event.target)) return;
    // Nếu click vào input search → giữ nguyên
    if (searchInput.contains(event.target)) return;
    kmCard.style.display = "none"; // hoặc xử lý khác
    $("#search_name_home").val('')
  });
function showFullText() {
    document.getElementById("more-text").style.display = "inline"; // Hiện nội dung đầy đủ
    document.getElementById("dots").style.display = "none";        // Ẩn dấu ba chấm (...)
    document.getElementById("read-more-link").style.display = "none"; // Ẩn link "Xem thêm"
}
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