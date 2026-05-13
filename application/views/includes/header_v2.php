<?php
$uri  = $_SERVER['REQUEST_URI'] ?? '/';
$path = trim(parse_url($uri, PHP_URL_PATH) ?? '/', '/');
?>
<?php
$CI =& get_instance();

$CI->load->library('session');
$CI->load->model('MVisitor');

if (!$CI->session->userdata('visited')) {
    $CI->MVisitor->save_visit([
        'ip_address' => $CI->input->ip_address(),
        'user_agent' => $CI->input->user_agent()
    ]);
    $CI->session->set_userdata('visited', true);
}
?>
<header class="header">
  <div class="container">
    <!-- Logo -->
    <a href="/">
    <div class="logo">
        <img src="/assets/images/logo.png?v=1" style="height:30px">
    </div>
    </a>
    <!-- Navigation -->
    <nav class="nav" id="navMenu">
      <a href="/" class="<?php echo ($path === '' ? 'active' : ''); ?>">Trang Chủ</a>
      <a href="/mua-the" class="<?php echo ($path === 'mua-the' ? 'active' : ''); ?>">Mùa thẻ</a>
      <a href="/squad-builder" class="<?php echo ($path === 'squad-builder' ? 'active' : ''); ?>">Cân lương FC Online</a>
      <a href="/squads" class="<?php echo ($path === 'squads' ? 'active' : ''); ?>">Đội hình tiêu biểu</a>
      <a href="/blog" class="<?php echo ($path === 'blog' ? 'active' : ''); ?>">Kiến thức</a>
    </nav>
    <div class="km-modal">
      <div class="km-search">
        <input class="km-search__input" id="fosPlayerName" type="text" value="" placeholder="Tìm kiếm cầu thủ ..." />
        <button class="search-btn" style=""><img src="/images/icon_search.svg"> Tìm kiếm</button>
      </div>

      <div class="km-card">
        <div class="km-list search-header">
          <!-- item -->
          
        </div>
      </div>
    </div>
    <!-- Actions -->
    <div class="actions">
      <!-- <button class="icon-btn">
        <img src="/images/icon_account.svg">
      </button> -->

      <!-- <div class="lang">
        <img src="/images/icon_vn.svg" alt="VN">
        <svg xmlns="http://www.w3.org/2000/svg" width="9" height="5" viewBox="0 0 9 5" fill="none">
          <path d="M0.5 0.5L4.5 4.5L8.5 0.5" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div> -->

      <div class="icon-search">
        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 17 17" fill="none">
          <path d="M14.8749 14.8749L11.8008 11.8008" stroke="white" stroke-width="1.32812" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M7.79167 13.4583C10.9213 13.4583 13.4583 10.9213 13.4583 7.79167C13.4583 4.66205 10.9213 2.125 7.79167 2.125C4.66205 2.125 2.125 4.66205 2.125 7.79167C2.125 10.9213 4.66205 13.4583 7.79167 13.4583Z" stroke="white" stroke-width="1.32812" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>

      <!-- Mobile toggle -->
      <button class="menu-toggle menu-btn">
      <svg xmlns="http://www.w3.org/2000/svg" class="show-menu" width="30" height="30" viewBox="0 0 30 30" fill="none">
        <path d="M3.75 10H26.25C26.5815 10 26.8995 9.8683 27.1339 9.63388C27.3683 9.39946 27.5 9.08152 27.5 8.75C27.5 8.41848 27.3683 8.10054 27.1339 7.86612C26.8995 7.6317 26.5815 7.5 26.25 7.5H3.75C3.41848 7.5 3.10054 7.6317 2.86612 7.86612C2.6317 8.10054 2.5 8.41848 2.5 8.75C2.5 9.08152 2.6317 9.39946 2.86612 9.63388C3.10054 9.8683 3.41848 10 3.75 10ZM26.25 20H3.75C3.41848 20 3.10054 20.1317 2.86612 20.3661C2.6317 20.6005 2.5 20.9185 2.5 21.25C2.5 21.5815 2.6317 21.8995 2.86612 22.1339C3.10054 22.3683 3.41848 22.5 3.75 22.5H26.25C26.5815 22.5 26.8995 22.3683 27.1339 22.1339C27.3683 21.8995 27.5 21.5815 27.5 21.25C27.5 20.9185 27.3683 20.6005 27.1339 20.3661C26.8995 20.1317 26.5815 20 26.25 20ZM26.25 13.75H3.75C3.41848 13.75 3.10054 13.8817 2.86612 14.1161C2.6317 14.3505 2.5 14.6685 2.5 15C2.5 15.3315 2.6317 15.6495 2.86612 15.8839C3.10054 16.1183 3.41848 16.25 3.75 16.25H26.25C26.5815 16.25 26.8995 16.1183 27.1339 15.8839C27.3683 15.6495 27.5 15.3315 27.5 15C27.5 14.6685 27.3683 14.3505 27.1339 14.1161C26.8995 13.8817 26.5815 13.75 26.25 13.75Z" fill="white"/>
      </svg>
      <svg xmlns="http://www.w3.org/2000/svg" class="show-menu hidden" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
      </button>
    </div>
  </div>
</header>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NVSGR9KM"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<div class="mfp-bg off-canvas off-canvas-left main-menu-overlay mfp-ready hidden" style="height: 8205px; position: absolute;z-index:9999" aria-hidden="true"></div>
<div class="mfp-wrap mfp-auto-cursor off-canvas off-canvas-left mfp-ready hidden" tabindex="-1" style="top: 0px; position: absolute; height: 844px;z-index:9999" role="dialog" aria-modal="true" aria-labelledby="mobile-menu-title">
    <div class="mfp-container mfp-s-ready mfp-inline-holder">
        <div class="mfp-content">
            <div id="main-menu" class="mobile-sidebar no-scrollbar">
                <nav class="sidebar-menu no-scrollbar" aria-label="Mobile navigation">
                    <ul class="nav nav-sidebar nav-vertical nav-uppercase" data-tab="1">
                        <?php $tab = 1;?>
                        <li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-1390"><a href="/" <?= isset($tab) && $tab == 0 ? 'aria-current="page"' : '' ?>>Trang chủ</a></li>
                        <li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-56"><a href="/mua-the" <?= isset($tab) && $tab == 1 ? 'aria-current="page"' : '' ?>>Mùa thẻ</a></li>
                        <li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-56"><a href="/squad-builder" <?= isset($tab) && $tab == 4 ? 'aria-current="page"' : '' ?>>Cân lương FC Online</a></li>
                        <li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-56"><a href="/squads" <?= isset($tab) && $tab == 6 ? 'aria-current="page"' : '' ?>>Đội hình tiêu biểu</a></li>
                        <li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-56"><a href="/blog">Kiến thức</a></li>
                    </ul>
                </nav>
            </div>
        </div>
        <div class="mfp-preloader">Loading...</div>
    </div>
    <button title="Close (Esc)" type="button" class="mfp-close" aria-label="Đóng menu">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
    </button>
</div>
<div class="section-bg"></div>
<style>
svg.show-menu {
    scale:1.3;
}
    * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Segoe UI', sans-serif;
}

body {
  background: #0F212E;
}
.mobile {
  display: none;
}
.header {
  width: 100%;
  background: linear-gradient(180deg, #0b1220, #0e1a30);
  position: fixed;
  z-index: 99999999;
  max-height: 70px;
}
.header .search-btn {
  right: 14px;
  top: 16px;
  font-size: 12px;
}
.header .icon-btn,
.header .lang,
.header .icon-search {
  cursor: pointer;
  border-radius: 4px;
  border: 1px solid #2C414F;
  background: #0F212E;
  box-shadow: 0 4px 4px 0 rgba(0, 0, 0, 0.25);
  width: 47px;
  height: 44px;
  border-radius: 4px;
  border: 1px solid #2C414F;
  background: #0F212E;
}

.header .lang { 
  display: flex;
  width: 61px;
}

.header svg { 
  margin-top: 10px;
  margin-left: 5px;
}
.header .container {
  max-width: 1200px;
  margin: auto;
  padding: 14px 0px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}
/* Logo */
.logo {
  font-size: 20px;
  font-weight: 700;
  color: #fff;
  letter-spacing: 1px;
}

.logo span {
  color: #1e90ff;
}
.logo { 
  margin-top: 8px;
}
/* Nav */
.nav {
  display: flex;
  gap: 20px;
  margin-left: -280px;
  width: 580px;
}

.nav a {
  text-decoration: none;
  color: #cfd8ff;
  font-size: 15px;
  position: relative;
}

.nav a.active,
.nav a:hover {
  color: #1e90ff;
}

.nav a.active::after {
  content: '';
  position: absolute;
  left: 0;
  bottom: -6px;
  width: 100%;
  height: 2px;
  background: #1e90ff;
}

/* Actions */
.actions {
  display: flex;
  align-items: center;
  gap: 12px;
}

.icon-btn {
  cursor: pointer;
  border-radius: 4px;
  border: 1px solid #2C414F;
  background: #0F212E;
  box-shadow: 0 4px 4px 0 rgba(0, 0, 0, 0.25);
  width: 37px;
  height: 37px;
}

.lang img {
  width: 24px;
  height: 16px;
  border-radius: 2px;
  margin: 5px;
}
.total-pay {
  position: absolute;
  right: 1px;
  top: 16px;
}
/* Mobile */
.menu-toggle {
  display: none;
  background: none;
  border: none;
  color: #fff;
  font-size: 22px;
  cursor: pointer;
}
@media (min-width: 1200px) {  
  .header svg {
    margin-top: 20px;
    margin-left: 5px;
  }
  .km-modal {
        right: -1% !important;
    }
    .logo { 
        /* margin-left: -5px; */
    }
  .lang img {
    width: 25px;
    height: 30px;
    border-radius: 2px;
    margin: 5px;
  }
}
@media (min-width: 768px) and  (max-width: 1200px) { 
  .header .container { 
    margin: 0 20px;
  }
}

/* Responsive */

/* Đẩy search box sang phải cuối nav */
.nav#navMenu .km-modal{
  margin-left:auto;
  position: absolute;
  top: 5px;
  right: 10%;
  max-width: 400px;
}
.container {
  position: relative;
}
/* ===== KM DROPDOWN SEARCH UI ===== */
:root{
  --km-bg0:#0b141c;
  --km-bg1:#0f1b27;
  --km-panel:#2a3a45;
  --km-rowA:#2b3b46;
  --km-rowB:#334553;
  --km-text:#eaf0f6;
  --km-blue:#2f8bff;
  --km-orange:#ff7a1a;
  --km-gold:#b79b52;
  --km-track:#152430;
  --km-thumb:#3aa0ff;
}
span.i-left,
span.i-right {
    position: absolute;
    font-size: 8px;
}
/* container trong nav */
.km-modal{
  position:relative;
  width:min(740px, 60vw);
  max-width:740px;
}

/* search bar */
.km-search{
  height:58px;
  border-radius:14px;
  display:flex;
  align-items:center;
  padding:10px 12px;
}

.km-search__input{
  width:100%;
  height:31px;
  padding: 0 56px 0 16px;
  color: var(--km-text);
  font-size: 13px;
  outline: none;
  border-radius: 4px;
  border: 1px solid #2C414F;
  background: #0C1A2B;
  box-shadow: 0 4px 4px 0 rgba(0, 0, 0, 0.25);
}
.km-search__input::placeholder{color:rgba(234,240,246,.5)}
.km-modal { 
  width: min(740px, 60vw);
  max-width: 400px;
  position: absolute;
  right: 0%;
}
.km-search__close{
  position: absolute;
    right: 10px;
    top: 48%;
    transform: translateY(-50%);
    width: 40px;
    height: 40px;
    border-radius: 10px;
    border: 0;
    background: transparent;
    color: #fff;
    font-size: 20px;
    line-height: 36px;
    cursor: pointer;
    opacity: .95;
}

/* dropdown panel (xổ xuống dưới search) */
.km-card {
  position:absolute;
  top:66px;               /* cách search */
  left:0;
  right:0;
  border-radius:5px;
  overflow:hidden;
  /* background:var(--km-panel); */
  box-shadow:0 16px 34px rgba(0,0,0,.28);
  border:1px solid rgba(255,255,255,.06);
  z-index:99999999;
}

/* Mặc định ẩn, focus vào input thì hiện */
.km-card{display:none;}
.km-modal:focus-within .km-card{display:block;}
/* Nếu bạn muốn toggle bằng JS: thêm class open vào .km-modal */
.km-modal.open .km-card{display:block;}

/* scroll list */
.km-list{
  max-height:520px;
  overflow:auto;
}

/* scrollbar */
.km-list::-webkit-scrollbar{width:14px}
.km-list::-webkit-scrollbar-track{
  background:var(--km-track);
  border-left:1px solid rgba(255,255,255,.05);
}
.km-list::-webkit-scrollbar-thumb{
  background:var(--km-thumb);
  border-radius:12px;
  border:3px solid var(--km-track);
}

/* row */
.km-item{
  display:grid;
  grid-template-columns: 40px 1fr 100px;
  align-items:center;
  gap:16px;
  padding:14px 14px;
}
.km-list a:nth-child(odd) .km-item{background:var(--km-rowA)}
.km-list a:nth-child(even) .km-item{background:var(--km-rowB)}
.km-item:hover{filter:brightness(1.06); cursor:pointer}

/* avatar */
.km-avatar img{
  width:40px;
  object-fit:cover;display:block
}
.hidden {
  display: none;
}
/* info */
.km-name{
  margin-bottom: 8px;
    color: #FFF;
    font-family: "Noto Sans Georgian";
    font-size: 13px;
    font-style: normal;
    font-weight: 700;
    line-height: normal;
}
.km-meta{
  display:flex;
  align-items:center;
  gap:5px;
  flex-wrap:wrap;
}

.km-badge{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  height:24px;
  font-weight:900;
  font-size:12px;
  letter-spacing:.6px;
}
.km-badge img {
  width: 20px;
}
.km-rm{
  color: #3B9CFF;
  font-family: "Noto Sans Georgian";
  font-size: 10.774px;
  font-style: normal;
  font-weight: 700;
  line-height: normal;
}

.km-coin{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  font-size:13px;
  font-weight:900;
  color:#0b141c;
  position: relative;
}
.km-coin--blue{color:#eaf0f6}

/* right side */
.km-right{
  display:flex;
  align-items:center;
  justify-content:flex-end;
  gap:14px;
}

.km-mini{
  width:20px;
}
.km-mini:nth-child(2){
  width:20px;
}

.km-pos{
  letter-spacing: .8px;
  font-size: 18px;
  color: #FFF;
  font-family: "Bebas Neue";
  font-size: 13px;
  font-style: normal;
  font-weight: 400;
  line-height: normal;
}

/* hex badge */
.km-hex{
  position:relative;
  width:54px;
  height:48px;
  display:grid;
  place-items:center;
}
.km-hex span{
  color: #E0CD8A;
  text-align: center;
  font-family: "Noto Sans Georgian";
  font-size: 9.142px;
  font-style: normal;
  font-weight: 700;
  line-height: normal;
  width: 20px;
}
@media (min-width: 768px) { 
  .icon-search {
    display: none;
  }
}
@media (min-width: 768px) and  (max-width: 1200px) { 
  .km-modal { 
    max-width: 310px;
    right: -2%;
  }
  .nav a {
    font-size: 12px;
  }
  .nav {
    display: flex;
    gap: 10px;
    margin-left: 2%;
    width: 100%;
  }
  .km-search__input { 
    height: 30px;
  }
  .logo img {
    width: 100px;
  }
  .header .lang,
  .icon-btn {
    display: none;
  }
}
@media (min-width: 1050px) and  (max-width: 1200px) {  
  .nav a {
    font-size: 15px;
  }
  .logo img {
    width: 150px;
  }
  .km-modal {
    max-width: 450px;
  }
}
/* responsive */
@media (max-width: 767px) {
  .mobile {
    display: block;
  }
  .desktop {
    display: none;
  }
  .nav {
    position: absolute;
    top: 64px;
    left: 0;
    width: 100%;
    background: #0b1220;
    flex-direction: column;
    align-items: center;
    gap: 16px;
    padding: 16px 0;
    display: none;
  }
  .logo img {
    width: 120px;
    height: auto !important;
  }
  .km-modal {
    width: 100%;
    max-width: 100%;
    position: absolute;
    right: 0;
    display:none;
    z-index:99999
  }
  .logo { 
    margin-left: 40px;
    margin-top: 7px;
  }
  .nav.show {
    display: flex;
  }

  .menu-toggle {
    display: block;
    position: absolute;
    left: 15px;
  }
  .header .container { 
    padding: 15px;
  }
  .header svg { 
    margin-left: 0px;
  }
  .icon-search svg {
    margin-left: 13px;
    margin-top: 5px;
  }
  .lang svg {
    margin-top: 20px;
    margin-left: 5px;
  }
  .lang img { 
    margin-top: 14px;
  }
  .header .icon-btn, .header .lang, .header .icon-search {
    height: 30px;
  }
  .icon-search {
      margin-top: 5px;
  }
  .icon-search svg { 
    margin-top: 6px;
    vertical-align:unset;
  }
  .header .km-card {
    margin: 0 10px;
  }
}

@media only screen and (max-width: 767px) {
    .mfp-bg.mfp-ready {
        opacity: .6;
    }
    .mfp-content .nav { 
      gap: 0px;
    }
    .off-canvas:not(.off-canvas-center) li.html {
        padding: 20px;
    }
    .mfp-bg {
        background: #0b0b0b;
        height: 100%;
        left: 0;
        opacity: 0;
        overflow: hidden;
        position: fixed;
        top: 0;
        transition: opacity .25s;
        width: 100%;
        z-index: 1042;
    }
    .mfp-container {
        box-sizing: border-box;
        padding: 30px;
        position: absolute;
        text-align: center;
    }

    .off-canvas-left.mfp-ready .mfp-content, .off-canvas-right.mfp-ready .mfp-content {
        opacity: 1;
        transform: translate(0);
        background: #1b1e29;
    }
    .off-canvas-left .mfp-content, .off-canvas-right .mfp-content {
        -webkit-overflow-scrolling: touch;
        background-color: hsla(0, 0%, 100%, .95);
        bottom: 0;
        box-shadow: 0 0 10px 0 rgba(0, 0, 0, .5);
        left: 0;
        overflow-x: hidden;
        overflow-y: auto;
        position: fixed;
        top: 0;
        transform: translateX(-270px);
        transition: transform .2s;
        width: 260px;
    }
    .mfp-content .no-scrollbar {
        -ms-overflow-style: -ms-autohiding-scrollbar;
        scrollbar-width: none;
    }
    .mfp-content .mfp-content {
        display: inline-block;
        margin: 0 auto;
        max-width: 100%;
        opacity: 0;
        position: relative;
        text-align: left;
        transform: translateY(-30px);
        transition: transform .5s, opacity .3s;
        vertical-align: middle;
        z-index: 1045;
    }
    .off-canvas .sidebar-menu {
        padding: 10px 0;
    }
  .mfp-content .nav.nav-vertical {
      flex-flow: column;
  }
.mfp-content .nav, .nav>li {
    position: relative;
}
.mfp-content .nav {
    align-items: center;
    display: inline-block;
    display: flex
;
    flex-flow: row wrap;
    width: 100%;
}
.mfp-content .nav, 
.mfp-content .nav ul:not(.nav-dropdown) {
    margin: 0;
    padding: 0;
}

.mfp-content .nav>li.html {
    font-size: .85em;
}
.mfp-content .nav.nav-vertical li {
    list-style: none;
    margin: 0;
    width: 100%;
    text-align: left;
}
.mfp-content .nav>li {
    list-style: none;
    margin: 0 7px;
    padding: 0;
    transition: background-color .3s;
}
.mfp-content .searchform-wrapper {
    font-size: 1rem;
}
.mfp-content .flex-col {
    max-height: 100%;
}
.searchform-wrapper {
    width: 100%;
}
.relative {
    position: relative !important;
}
.is-normal {
    font-weight: 400;
}
.nav-sidebar.nav-vertical>li+li {
    border-top: 1px solid #4e4c4b
}
.mfp-content .nav.nav-vertical li {
    list-style: none;
    margin: 0;
    width: 100%;
}
.nav-vertical>li+li {
    border-top: 1px solid #4e4c4b
}
.mfp-content .nav-vertical>li {
    align-items: center;
    display: flex
;
    flex-flow: row wrap;
}
.mfp-content .nav>li, .nav>li>a {
    display: inline-block;
}

.mfp-content .nav>li {
    list-style: none;
    margin: 0 7px;
    padding: 0;
    transition: background-color .3s;
}
.mfp-content .nav,
.mfp-content .nav>li {
    position: relative;
}

.nav-column>li>a, .nav-dropdown>li>a, .nav-vertical-fly-out>li>a, .nav>li>a {
    color: #fff;
    transition: all .2s;
}
.mfp-content .nav>li>a {
    align-items: center;
    display: inline-flex
;
    flex-wrap: wrap;
    padding: 10px 0;
}
.nav-vertical>li>a, .nav-vertical>li>ul>li a {
    align-items: center;
    display: flex
;
    flex-grow: 1;
    width: auto;
}

.nav-uppercase>li>a {
    font-weight: bolder;
    letter-spacing: .02em;
    text-transform: uppercase;
}
.off-canvas:not(.off-canvas-center) .nav-vertical li>a {
    padding-left: 20px;
}
.off-canvas .nav-vertical>li>a {
    padding-bottom: 15px;
    padding-top: 15px;
}
.mfp-content .nav>li>a {
    font-size: .8em;
}
.mfp-ready .mfp-close {
    opacity: .6;
    transform: translateY(0) translateZ(1px);
}
.mfp-close {
    -webkit-backface-visibility: hidden;
    backface-visibility: hidden;
    box-shadow: none;
    color: #fff;
    cursor: pointer;
    font-family: Arial, monospace;
    font-size: 40px;
    font-style: normal;
    font-weight: 300;
    height: 40px;
    line-height: 40px;
    margin: 0 !important;
    min-height: 0;
    mix-blend-mode: difference;
    opacity: 0;
    outline: none;
    padding: 0;
    position: fixed;
    right: 0;
    text-align: center;
    text-decoration: none;
    top: 0;
    transform: translateY(50%) translateZ(1px);
    transition: opacity .6s, transform .6s;
    width: 40px;
    z-index: 1046;
}

}
</style>
<script>
  $(".icon-search").click(function() {
    $(".km-modal").show()
    $(".actions").hide()
  })
  $(".mobile.km-search__close").click(function() {
    $(".km-modal").hide()
    $(".actions").show()
  })
  $("#fosPlayerName").on("keyup", function () {
    searchPerson(1)
  })

  function searchPerson(type) {
    var data = new FormData();
    var q = $("#fosPlayerName").val()
    if(type == 2) {
      q = $("#search_name_home").val()
    }
    data.append("q", q);
    $.ajax({
        url: '/api/ajax/list-person',
        type: "POST",
        cache: false,
        contentType: false,
        processData: false,
        dataType: "html",
        data: data,
        success: function(response) {
          if(type == 1) { 
            $(".search-header").html(response)
          } else {
            $(".hero-search .km-list").html(response)
            $(".hero-search .km-card").show()
          }
        }
    });
  }
  $(".km-search__close.desktop").click(function() {
    $("#fosPlayerName").val('')
    searchPerson()
  })

$(".menu-btn").click(function() {
      $(".mfp-ready, .show-menu").toggleClass('hidden')
  })

  function addBodyVerticalSwipe(onSwipe, minDistance = 50) {
  let startY = 0;
  let startX = 0;
  let isVertical = false;

  document.addEventListener("touchstart", (e) => {
    const touch = e.touches[0];
    startY = touch.clientY;
    startX = touch.clientX;
    isVertical = false;
  }, { passive: true });

  document.addEventListener("touchmove", (e) => {
    const touch = e.touches[0];
    const deltaY = touch.clientY - startY;
    const deltaX = touch.clientX - startX;

    // xác định vuốt dọc
    if (Math.abs(deltaY) > Math.abs(deltaX)) {
      isVertical = true;
    }
  }, { passive: true });

  document.addEventListener("touchend", (e) => {
    const endY = e.changedTouches[0].clientY;
    const deltaY = endY - startY;

    if (!isVertical || Math.abs(deltaY) < minDistance) return;

    onSwipe(); // 👉 chỉ gọi 1 lần
  }, { passive: true });
}

addBodyVerticalSwipe(() => {
  $(".km-modal").hide();
  $(".actions").show();
});
</script>