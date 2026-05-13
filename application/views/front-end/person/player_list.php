<!DOCTYPE html>
<html lang="vi">
<?php $this->load->view('includes/head_v2')?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
<section class="player-filter-section" aria-label="Bộ lọc tìm kiếm cầu thủ">
    <div class="container">
      <form class="player-filter" action="/tim-kiem-cau-thu" method="get">
        <!-- Hàng tìm kiếm chính -->
        <div class="player-filter__top">
          <div class="search-box">
            <div class="input-group mb-2"><input type="text" placeholder="Messi, Ronaldo" class="form-control rounded-0" id="fosPlayerName2"> 
                <button type="button" class="px-lg-4 btn-dark bg-fo-menu rounded-0 btn-submit btn-fa"></button> 
                <button type="button" data-bs-toggle="collapse" onclick="showHideClass()" data-bs-target="#inputExtended" class="px-lg-4 btn-dark bg-fo-menu rounded-0 inputExtended btn-fa btn-advance active" data-id="1">
                LESS
                </button>
                <button type="button" class="px-lg-4 btn-dark bg-fo-menu rounded-0 btn-reset btn-fa" id="foformsearch-reset"></button> 
            </div>
          </div>
        </div>

        <!-- Khu vực filter -->
        <div class="player-filter__body">
          <div class="player-filter__grid">
            <div class="filter-field box1">
              <div class="select-wrap">
                <select id="league" name="league">
                  <option value="">Chọn giải đấu</option>
                  <option value="premier-league">Premier League</option>
                  <option value="laliga">La Liga</option>
                  <option value="serie-a">Serie A</option>
                  <option value="bundesliga">Bundesliga</option>
                </select>
              </div>
            </div>

            <div class="filter-field box2">
              <div class="select-wrap">
                <select id="team" name="team">
                  <option value="">Chọn đội</option>
                  <option value="arsenal">Arsenal</option>
                  <option value="real-madrid">Real Madrid</option>
                  <option value="inter">Inter Milan</option>
                </select>
              </div>
            </div>

            <div class="filter-field box3">
            
              <div class="search-box">
              <span>Tìm đội</span>
                <input
                  type="text"
                  id="search-team"
                  name="team_keyword"
                  placeholder="Nhập tên đội"
                  autocomplete="off"
                />
                <button type="button" class="search-box__btn" aria-label="Tìm đội">
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path
                      d="M10.5 3a7.5 7.5 0 105.02 13.07l4.2 4.21 1.41-1.41-4.21-4.2A7.5 7.5 0 0010.5 3zm0 2a5.5 5.5 0 110 11 5.5 5.5 0 010-11z"
                      fill="currentColor"
                    />
                  </svg>
                </button>
              </div>
            </div>

            <div class="filter-field box4">
              <div class="select-wrap">
                <select id="club-level" name="continent">
                  <option value="">Chọn châu lục</option>
                  <option value="asia">Châu Á</option>
                  <option value="europe">Châu Âu</option>
                  <option value="south-america">Nam Mỹ</option>
                </select>
              </div>
            </div>

            <div class="filter-field box5">
              <div class="select-wrap">
                <select id="country" name="country">
                  <option value="">Chọn quốc gia</option>
                  <option value="vietnam">Việt Nam</option>
                  <option value="brazil">Brazil</option>
                  <option value="france">Pháp</option>
                </select>
              </div>
            </div>

            <div class="filter-field box6">
              <div class="search-box">
                <span>Tìm quốc gia</span>
                <input
                  type="text"
                  id="search-country"
                  name="country_keyword"
                  placeholder="Nhập tên quốc gia"
                  autocomplete="off"
                />
                <button type="button" class="search-box__btn" aria-label="Tìm quốc gia">
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path
                      d="M10.5 3a7.5 7.5 0 105.02 13.07l4.2 4.21 1.41-1.41-4.21-4.2A7.5 7.5 0 0010.5 3zm0 2a5.5 5.5 0 110 11 5.5 5.5 0 010-11z"
                      fill="currentColor"
                    />
                  </svg>
                </button>
              </div>
            </div>
          </div>

          <!-- Vị trí cầu thủ -->
          <fieldset class="position-group">
            <div class="position-tags">
              <label class="position-tag">
                <input type="checkbox" name="position[]" value="ST" />
                <span>ST</span>
              </label>

              <label class="position-tag">
                <input type="checkbox" name="position[]" value="LW" />
                <span>LW</span>
              </label>

              <label class="position-tag">
                <input type="checkbox" name="position[]" value="RW" />
                <span>RW</span>
              </label>

              <label class="position-tag">
                <input type="checkbox" name="position[]" value="CF" />
                <span>CF</span>
              </label>

              <label class="position-tag">
                <input type="checkbox" name="position[]" value="CAM" />
                <span>CAM</span>
              </label>

              <label class="position-tag">
                <input type="checkbox" name="position[]" value="LM" />
                <span>LM</span>
              </label>

              <label class="position-tag">
                <input type="checkbox" name="position[]" value="RM" />
                <span>RM</span>
              </label>

              <label class="position-tag">
                <input type="checkbox" name="position[]" value="CM" />
                <span>CM</span>
              </label>

              <label class="position-tag">
                <input type="checkbox" name="position[]" value="CDM" />
                <span>CDM</span>
              </label>

              <label class="position-tag">
                <input type="checkbox" name="position[]" value="LWB" />
                <span>LWB</span>
              </label>

              <label class="position-tag">
                <input type="checkbox" name="position[]" value="RWB" />
                <span>RWB</span>
              </label>

              <label class="position-tag">
                <input type="checkbox" name="position[]" value="LB" />
                <span>LB</span>
              </label>

              <label class="position-tag">
                <input type="checkbox" name="position[]" value="RB" />
                <span>RB</span>
              </label>

              <label class="position-tag">
                <input type="checkbox" name="position[]" value="CB" />
                <span>CB</span>
              </label>

              <label class="position-tag">
                <input type="checkbox" name="position[]" value="GK" />
                <span>GK</span>
              </label>
            </div>
          </fieldset>
        </div>
      </form>
    </div>
</section>
<section class="version-panel-section" aria-label="Bộ lọc mùa thẻ cầu thủ">
  <div class="container">
    <div class="version-panel">
      <form class="version-toolbar" action="/mua-the" method="get">
        <div class="version-toolbar__group">
          <label for="server" class="sr-only">Chọn server</label>
          <div class="select-box select-box--server">
              <div class="server-select">
                <button type="button" class="selected">
                <svg width="16" height="13" viewBox="0 0 16 13" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                  <rect width="16" height="13" fill="url(#pattern0_10868_77)"/>
                  <defs>
                  <pattern id="pattern0_10868_77" patternContentUnits="objectBoundingBox" width="1" height="1">
                  <use xlink:href="#image0_10868_77" transform="scale(0.03125 0.0384615)"/>
                  </pattern>
                  <image id="image0_10868_77" width="32" height="26" preserveAspectRatio="none" xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACAAAAAaCAYAAADWm14/AAAAIGNIUk0AAHolAACAgwAA+f8AAIDpAAB1MAAA6mAAADqYAAAXb5JfxUYAAAAJcEhZcwAACxMAAAsTAQCanBgAAALQSURBVEhLxVZdTxNBFD0z26WVQluggEBhJZFE1BifTHziHxgfDDEVH33wJ/gffPQH+GZieNLERH01/gINiFoIHwKKEUqBuu3ueO90iS3ddrdbE8/Lznamc8+ee+6dESszkwr/EdJ7RoJbFt4oOiITcE8E+m8dwT3qjkQkAoqS5hYlxp/8hOhRUI43EQHRFKgA8Su2Hqbmj6C6SEUkAix/5n5JjzP3SjoNrEoUdEyAA6nfAum7NQKJazZkP+dEv3aMzhWoAj2XKjAG/kZMzZcip6FjAlp+kr0emYVaGhAhDU2NSNEXOvvEy9fZAg65f3ZvDcZQo+ZLgxaULSAMHxbETaZcyIT3XocGAhzcnKpi6sUOhElfW/KXNTbcnHDnQJI3aHDmL1ymRlph60EWpdfnmkg0KeDyJo6A9WqbDEb11iXcMrA2Nw57PQaDzXoGTR6QcWIVVyjcnMDuowHv12g4eJ7E8ugFVHYM3+CMloeR7nbkhdiYg+l3WzBS/hu0wvqdEZTe9CI24kC0sXrLKUG55FJziwKfJizsP0t6M+1R/mjS+imcvE/AHG0fnBEwzSYi09FGm/lRVDYN79fWKNzIkYEVZB8p5u/hBgQS0CDTxy/bMHPBp04mf0jVFCKyh1AE/JpPK6S5KR3/QwK69x9LXwLfHmbhHDYGS85R3RFUyLMhWAFSPXa+CtOiLuXBXo1hZXoSxcWkNujhy15vpobUbTqi6cAKg0ACLD/Leoq9x2l8uZrTBuMq4TLbyI9gc2HYW1GXhhCV2/ZSyvI7PyRmPm/o9rs6N4byhx4Yg64u01PonkFtWyYUrLfbiF+sYmnI0gS7K0OSPz5bQXXXwHLWgl0wm4IzdM/gTkfPr9dz+PW0T19YVO3S1BaBCkhqy9XvUl86RHAbqKlBzYtPS306dqMAf5lLZpJ0moUJztBq0PowwRmBS3jDs5KHQZjgAPAH3FEFpd5X7psAAAAASUVORK5CYII="/>
                  </defs>
                </svg>

                  Server VN
                </button>

                <ul class="options">
                  <li data-value="vn">
                  <svg width="16" height="13" viewBox="0 0 16 13" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                  <rect width="16" height="13" fill="url(#pattern0_10868_77)"/>
                  <defs>
                  <pattern id="pattern0_10868_77" patternContentUnits="objectBoundingBox" width="1" height="1">
                  <use xlink:href="#image0_10868_77" transform="scale(0.03125 0.0384615)"/>
                  </pattern>
                  <image id="image0_10868_77" width="32" height="26" preserveAspectRatio="none" xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACAAAAAaCAYAAADWm14/AAAAIGNIUk0AAHolAACAgwAA+f8AAIDpAAB1MAAA6mAAADqYAAAXb5JfxUYAAAAJcEhZcwAACxMAAAsTAQCanBgAAALQSURBVEhLxVZdTxNBFD0z26WVQluggEBhJZFE1BifTHziHxgfDDEVH33wJ/gffPQH+GZieNLERH01/gINiFoIHwKKEUqBuu3ueO90iS3ddrdbE8/Lznamc8+ee+6dESszkwr/EdJ7RoJbFt4oOiITcE8E+m8dwT3qjkQkAoqS5hYlxp/8hOhRUI43EQHRFKgA8Su2Hqbmj6C6SEUkAix/5n5JjzP3SjoNrEoUdEyAA6nfAum7NQKJazZkP+dEv3aMzhWoAj2XKjAG/kZMzZcip6FjAlp+kr0emYVaGhAhDU2NSNEXOvvEy9fZAg65f3ZvDcZQo+ZLgxaULSAMHxbETaZcyIT3XocGAhzcnKpi6sUOhElfW/KXNTbcnHDnQJI3aHDmL1ymRlph60EWpdfnmkg0KeDyJo6A9WqbDEb11iXcMrA2Nw57PQaDzXoGTR6QcWIVVyjcnMDuowHv12g4eJ7E8ugFVHYM3+CMloeR7nbkhdiYg+l3WzBS/hu0wvqdEZTe9CI24kC0sXrLKUG55FJziwKfJizsP0t6M+1R/mjS+imcvE/AHG0fnBEwzSYi09FGm/lRVDYN79fWKNzIkYEVZB8p5u/hBgQS0CDTxy/bMHPBp04mf0jVFCKyh1AE/JpPK6S5KR3/QwK69x9LXwLfHmbhHDYGS85R3RFUyLMhWAFSPXa+CtOiLuXBXo1hZXoSxcWkNujhy15vpobUbTqi6cAKg0ACLD/Leoq9x2l8uZrTBuMq4TLbyI9gc2HYW1GXhhCV2/ZSyvI7PyRmPm/o9rs6N4byhx4Yg64u01PonkFtWyYUrLfbiF+sYmnI0gS7K0OSPz5bQXXXwHLWgl0wm4IzdM/gTkfPr9dz+PW0T19YVO3S1BaBCkhqy9XvUl86RHAbqKlBzYtPS306dqMAf5lLZpJ0moUJztBq0PowwRmBS3jDs5KHQZjgAPAH3FEFpd5X7psAAAAASUVORK5CYII="/>
                  </defs>
                </svg>
                    Server VN
                  </li>
                  <li data-value="kr">
                  <svg width="16" height="13" viewBox="0 0 16 13" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                  <rect width="16" height="13" fill="url(#pattern0_10868_77)"/>
                  <defs>
                  <pattern id="pattern0_10868_77" patternContentUnits="objectBoundingBox" width="1" height="1">
                  <use xlink:href="#image0_10868_77" transform="scale(0.03125 0.0384615)"/>
                  </pattern>
                  <image id="image0_10868_77" width="32" height="26" preserveAspectRatio="none" xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACAAAAAaCAYAAADWm14/AAAAIGNIUk0AAHolAACAgwAA+f8AAIDpAAB1MAAA6mAAADqYAAAXb5JfxUYAAAAJcEhZcwAACxMAAAsTAQCanBgAAALQSURBVEhLxVZdTxNBFD0z26WVQluggEBhJZFE1BifTHziHxgfDDEVH33wJ/gffPQH+GZieNLERH01/gINiFoIHwKKEUqBuu3ueO90iS3ddrdbE8/Lznamc8+ee+6dESszkwr/EdJ7RoJbFt4oOiITcE8E+m8dwT3qjkQkAoqS5hYlxp/8hOhRUI43EQHRFKgA8Su2Hqbmj6C6SEUkAix/5n5JjzP3SjoNrEoUdEyAA6nfAum7NQKJazZkP+dEv3aMzhWoAj2XKjAG/kZMzZcip6FjAlp+kr0emYVaGhAhDU2NSNEXOvvEy9fZAg65f3ZvDcZQo+ZLgxaULSAMHxbETaZcyIT3XocGAhzcnKpi6sUOhElfW/KXNTbcnHDnQJI3aHDmL1ymRlph60EWpdfnmkg0KeDyJo6A9WqbDEb11iXcMrA2Nw57PQaDzXoGTR6QcWIVVyjcnMDuowHv12g4eJ7E8ugFVHYM3+CMloeR7nbkhdiYg+l3WzBS/hu0wvqdEZTe9CI24kC0sXrLKUG55FJziwKfJizsP0t6M+1R/mjS+imcvE/AHG0fnBEwzSYi09FGm/lRVDYN79fWKNzIkYEVZB8p5u/hBgQS0CDTxy/bMHPBp04mf0jVFCKyh1AE/JpPK6S5KR3/QwK69x9LXwLfHmbhHDYGS85R3RFUyLMhWAFSPXa+CtOiLuXBXo1hZXoSxcWkNujhy15vpobUbTqi6cAKg0ACLD/Leoq9x2l8uZrTBuMq4TLbyI9gc2HYW1GXhhCV2/ZSyvI7PyRmPm/o9rs6N4byhx4Yg64u01PonkFtWyYUrLfbiF+sYmnI0gS7K0OSPz5bQXXXwHLWgl0wm4IzdM/gTkfPr9dz+PW0T19YVO3S1BaBCkhqy9XvUl86RHAbqKlBzYtPS306dqMAf5lLZpJ0moUJztBq0PowwRmBS3jDs5KHQZjgAPAH3FEFpd5X7psAAAAASUVORK5CYII="/>
                  </defs>
                </svg>
                    Server KR
                  </li>
                  <li data-value="eu">
                  <svg width="16" height="13" viewBox="0 0 16 13" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                  <rect width="16" height="13" fill="url(#pattern0_10868_77)"/>
                  <defs>
                  <pattern id="pattern0_10868_77" patternContentUnits="objectBoundingBox" width="1" height="1">
                  <use xlink:href="#image0_10868_77" transform="scale(0.03125 0.0384615)"/>
                  </pattern>
                  <image id="image0_10868_77" width="32" height="26" preserveAspectRatio="none" xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACAAAAAaCAYAAADWm14/AAAAIGNIUk0AAHolAACAgwAA+f8AAIDpAAB1MAAA6mAAADqYAAAXb5JfxUYAAAAJcEhZcwAACxMAAAsTAQCanBgAAALQSURBVEhLxVZdTxNBFD0z26WVQluggEBhJZFE1BifTHziHxgfDDEVH33wJ/gffPQH+GZieNLERH01/gINiFoIHwKKEUqBuu3ueO90iS3ddrdbE8/Lznamc8+ee+6dESszkwr/EdJ7RoJbFt4oOiITcE8E+m8dwT3qjkQkAoqS5hYlxp/8hOhRUI43EQHRFKgA8Su2Hqbmj6C6SEUkAix/5n5JjzP3SjoNrEoUdEyAA6nfAum7NQKJazZkP+dEv3aMzhWoAj2XKjAG/kZMzZcip6FjAlp+kr0emYVaGhAhDU2NSNEXOvvEy9fZAg65f3ZvDcZQo+ZLgxaULSAMHxbETaZcyIT3XocGAhzcnKpi6sUOhElfW/KXNTbcnHDnQJI3aHDmL1ymRlph60EWpdfnmkg0KeDyJo6A9WqbDEb11iXcMrA2Nw57PQaDzXoGTR6QcWIVVyjcnMDuowHv12g4eJ7E8ugFVHYM3+CMloeR7nbkhdiYg+l3WzBS/hu0wvqdEZTe9CI24kC0sXrLKUG55FJziwKfJizsP0t6M+1R/mjS+imcvE/AHG0fnBEwzSYi09FGm/lRVDYN79fWKNzIkYEVZB8p5u/hBgQS0CDTxy/bMHPBp04mf0jVFCKyh1AE/JpPK6S5KR3/QwK69x9LXwLfHmbhHDYGS85R3RFUyLMhWAFSPXa+CtOiLuXBXo1hZXoSxcWkNujhy15vpobUbTqi6cAKg0ACLD/Leoq9x2l8uZrTBuMq4TLbyI9gc2HYW1GXhhCV2/ZSyvI7PyRmPm/o9rs6N4byhx4Yg64u01PonkFtWyYUrLfbiF+sYmnI0gS7K0OSPz5bQXXXwHLWgl0wm4IzdM/gTkfPr9dz+PW0T19YVO3S1BaBCkhqy9XvUl86RHAbqKlBzYtPS306dqMAf5lLZpJ0moUJztBq0PowwRmBS3jDs5KHQZjgAPAH3FEFpd5X7psAAAAASUVORK5CYII="/>
                  </defs>
                </svg>
                    Server EU
                  </li>
                </ul>
              </div>
          </div>

          <button type="button" class="icon-btn" aria-label="Mở bộ lọc chi tiết">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path
                d="M3 4h18l-7 8v6l-4 2v-8L3 4z"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linejoin="round"
              />
            </svg>
          </button>
        </div>

        <div class="version-toolbar__search">
          <label for="season-search" class="sr-only">Tìm mùa thẻ</label>
          <div class="search-box">
            <input
              type="text"
              id="season-search"
              name="keyword"
              placeholder="24ucl 24ty"
              autocomplete="off"
            />
            <button type="submit" class="search-box__btn" aria-label="Tìm mùa thẻ">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path
                  d="M10.5 3a7.5 7.5 0 105.02 13.07l4.2 4.21 1.41-1.41-4.21-4.2A7.5 7.5 0 0010.5 3zm0 2a5.5 5.5 0 110 11 5.5 5.5 0 010-11z"
                  fill="currentColor"
                />
              </svg>
            </button>
          </div>

          <button type="reset" class="icon-btn" aria-label="Đặt lại bộ lọc">
          <i class="fas fa-undo" data-v-1cfcaca6=""></i>
          </button>
        </div>
      </form>

      <div class="season-list-wrap">
        <h2 class="sr-only">Danh sách mùa thẻ</h2>

        <ul class="season-grid">
        <?php foreach($tournaments as $tournament) { ?>
          <li><img data-id="<?=$tournament['tournament_id']?>" alt="Mùa thẻ <?=$tournament['short_name']?>" src="https://cdn.fcoplayers.com/<?=$tournament['icon']?>" class="badgedss" style="cursor: pointer;" /></li>
              <?php } ?>
        
        </ul>
      </div>
    </div>
  </div>
</section>
<section class="filter-box-section" aria-label="Bộ lọc cầu thủ">
  <div class="filter-box-layout">
    <!-- Cột trái -->
    <div class="filter-box-column">
      <div class="filter-item" data-cloneable="true">
        <div class="filter-item__main">
          <div class="filter-item__content filter-item__content-league">
            <div class="select-box">
              <select id="league" name="league">
                <option value="">Chọn giải đấu</option>
                <option value="epl">Premier League</option>
                <option value="laliga">La Liga</option>
                <option value="seriea">Serie A</option>
              </select>
            </div>

            <input type="text" name="league_min" placeholder="Min" class="min">
            <input type="text" name="league_max" placeholder="Max"  class="max">
          </div>
        </div>

        <button type="button" class="filter-item__action filter-item__action--add" aria-label="Thêm bộ lọc"></button>
      </div>

      <div class="filter-item" data-cloneable="true">
        <div class="filter-item__main">

          <div class="filter-item__content filter-item__content-ovr">
            <div class="select-box select-box--label-only">
              <select id="ovr" name="ovr_type">
                <option value="">Chọn OVR</option>
                <option value="ovr">OVR</option>
              </select>
            </div>

            <input type="text" name="ovr_min" placeholder="Min"  class="min">
            <input type="text" name="ovr_max" placeholder="Max"  class="max">
          </div>
        </div>

        <button type="button" class="filter-item__action filter-item__action--add" aria-label="Thêm bộ lọc">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
          <circle cx="7.5" cy="7.5" r="6.25" fill="#3B9CFF" stroke="white" stroke-width="0.5"/>
          <path d="M11.5 8.07143H8.07143V11.5H6.92857V8.07143H3.5V6.92857H6.92857V3.5H8.07143V6.92857H11.5V8.07143Z" fill="white"/>
        </svg>
        </button>
      </div>
    </div>

    <!-- Cột phải -->
    <div class="filter-box-column">
      <div class="filter-item" data-cloneable="true">
        <div class="filter-item__main">
          <div class="filter-item__content item__content-3">
            <div class="select-box">
              <select id="hidden-stat" name="hidden_stat">
                <option value="">Chọn chỉ số ẩn</option>
                <option value="leadership">Leadership</option>
                <option value="flare">Flare</option>
                <option value="speed_dribbler">Speed Dribbler</option>
              </select>
            </div>
          </div>
        </div>

        <button type="button" class="filter-item__action filter-item__action--add" aria-label="Thêm bộ lọc"></button>
      </div>

      <div class="filter-item" data-cloneable="true">
        <div class="filter-item__main">
          <div class="filter-item__content filter-item__content--team">
            <div class="fake-chip">Team color</div>

            <div class="select-box select-box--team">
              <select name="team">
                <option value="">Đội</option>
                <option value="arsenal">Arsenal</option>
                <option value="barcelona">Barcelona</option>
                <option value="real-madrid">Real Madrid</option>
              </select>
            </div>
          </div>
        </div>

        <button type="button" class="filter-item__action filter-item__action--add" aria-label="Thêm bộ lọc"></button>
      </div>
    </div>
  </div>
</section>

<section class="mini-filter-section" aria-label="Bộ lọc thuộc tính cầu thủ">
  <div class="mini-filter-grid">
    <!-- Mức lương -->
    <div class="mini-filter-box">
      <div class="mini-filter-box__label">Mức lương</div>
      <div class="mini-filter-box__content">
        <input type="text" name="salary_min" placeholder="Min">
        <input type="text" name="salary_max" placeholder="Max">
      </div>
    </div>

    <!-- Thể hình -->
    <div class="mini-filter-box">
      <div class="mini-filter-box__label">Thể hình</div>
      <div class="mini-filter-box__content">
        <div class="mini-segment-group">
          <button type="button" class="mini-segment-btn is-active">Nhỏ</button>
          <button type="button" class="mini-segment-btn">TB</button>
          <button type="button" class="mini-segment-btn">To</button>
        </div>
      </div>
    </div>

    <!-- Tấn công -->
    <div class="mini-filter-box">
      <div class="mini-filter-box__label">Tấn công</div>
      <div class="mini-filter-box__content">
        <div class="mini-segment-group">
          <button type="button" class="mini-segment-btn is-active">Thấp</button>
          <button type="button" class="mini-segment-btn">TB</button>
          <button type="button" class="mini-segment-btn">Cao</button>
        </div>
      </div>
    </div>

    <!-- Phòng thủ -->
    <div class="mini-filter-box">
      <div class="mini-filter-box__label">Phòng thủ</div>
      <div class="mini-filter-box__content">
        <div class="mini-segment-group">
          <button type="button" class="mini-segment-btn">Thấp</button>
          <button type="button" class="mini-segment-btn">TB</button>
          <button type="button" class="mini-segment-btn">Cao</button>
        </div>
      </div>
    </div>

    <!-- Tốc độ -->
    <div class="mini-filter-box">
      <div class="mini-filter-box__label">Tốc độ</div>
      <div class="mini-filter-box__content">
        <input type="text" name="speed_min" placeholder="Min">
        <input type="text" name="speed_max" placeholder="Max">
      </div>
    </div>

    <!-- Thể lực -->
    <div class="mini-filter-box">
      <div class="mini-filter-box__label">Thể lực</div>
      <div class="mini-filter-box__content">
        <input type="text" name="stamina_min" placeholder="Min">
        <input type="text" name="stamina_max" placeholder="Max">
      </div>
    </div>

    <!-- Chiều cao -->
    <div class="mini-filter-box">
      <div class="mini-filter-box__label">Chiều cao(cm)</div>
      <div class="mini-filter-box__content">
        <input type="text" name="height_min" placeholder="Min">
        <input type="text" name="height_max" placeholder="Max">
      </div>
    </div>

    <!-- Cân nặng -->
    <div class="mini-filter-box">
      <div class="mini-filter-box__label">Cân nặng (kg)</div>
      <div class="mini-filter-box__content">
        <input type="text" name="weight_min" placeholder="Min">
        <input type="text" name="weight_max" placeholder="Max">
      </div>
    </div>

    <!-- Chân thuận / Chân nghịch -->
    <div class="mini-filter-box">
      <div class="mini-filter-box__label">Chân thuận/Chân nghịch</div>
      <div class="mini-filter-box__content">
        <div class="mini-select-wrap mini-select-wrap--small">
          <select name="foot_rating">
            <option value="5-5">5 - 5</option>
            <option value="5-4">5 - 4</option>
            <option value="4-4">4 - 4</option>
            <option value="4-3">4 - 3</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Chuyền -->
    <div class="mini-filter-box">
      <div class="mini-filter-box__label">Chuyền</div>
      <div class="mini-filter-box__content">
        <input type="text" name="pass_min" placeholder="Min">
        <input type="text" name="pass_max" placeholder="Max">
      </div>
    </div>

    <!-- Rê bóng -->
    <div class="mini-filter-box">
      <div class="mini-filter-box__label">Rê bóng</div>
      <div class="mini-filter-box__content">
        <input type="text" name="dribble_min" placeholder="Min">
        <input type="text" name="dribble_max" placeholder="Max">
      </div>
    </div>

    <!-- Kỹ thuật -->
    <div class="mini-filter-box">
      <div class="mini-filter-box__label">Kỹ thuật</div>
      <div class="mini-filter-box__content">
        <div class="mini-star-group" data-rating="4">
          <svg width="13" height="12" viewBox="0 0 13 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6.18359 0L7.64293 4.49139H12.3655L8.54486 7.26722L10.0042 11.7586L6.18359 8.98278L2.36299 11.7586L3.82233 7.26722L0.00172663 4.49139H4.72425L6.18359 0Z" fill="#E0CD8A"/>
          </svg>

          <svg width="13" height="12" viewBox="0 0 13 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6.18359 0L7.64293 4.49139H12.3655L8.54486 7.26722L10.0042 11.7586L6.18359 8.98278L2.36299 11.7586L3.82233 7.26722L0.00172663 4.49139H4.72425L6.18359 0Z" fill="#E0CD8A"/>
          </svg>

          <svg width="13" height="12" viewBox="0 0 13 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6.18359 0L7.64293 4.49139H12.3655L8.54486 7.26722L10.0042 11.7586L6.18359 8.98278L2.36299 11.7586L3.82233 7.26722L0.00172663 4.49139H4.72425L6.18359 0Z" fill="#E0CD8A"/>
          </svg>

          <svg width="13" height="12" viewBox="0 0 13 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6.18359 0L7.64293 4.49139H12.3655L8.54486 7.26722L10.0042 11.7586L6.18359 8.98278L2.36299 11.7586L3.82233 7.26722L0.00172663 4.49139H4.72425L6.18359 0Z" fill="#E0CD8A"/>
          </svg>

          <svg width="13" height="12" viewBox="0 0 13 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6.18359 0L7.64293 4.49139H12.3655L8.54486 7.26722L10.0042 11.7586L6.18359 8.98278L2.36299 11.7586L3.82233 7.26722L0.00172663 4.49139H4.72425L6.18359 0Z" fill="#E0CD8A"/>
          </svg>

            <svg width="13" height="12" viewBox="0 0 13 12" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M7.40527 4.56836L7.46094 4.74121H11.5967L8.39746 7.06543L8.25098 7.17188L8.30664 7.34473L9.52832 11.1035L6.33008 8.78027L6.18359 8.67383L6.03711 8.78027L2.83789 11.1035L4.06055 7.34473L4.11621 7.17188L3.96973 7.06543L0.770508 4.74121H4.90625L4.96191 4.56836L6.18359 0.807617L7.40527 4.56836Z" stroke="#E0CD8A" stroke-width="0.5"/>
            </svg>


          <input type="hidden" name="skill_rating" value="4">
        </div>
      </div>
    </div>
  </div>
</section>

<?php $this->load->view("front-end/ajax/show_list_player"); ?>   
<div class="compare-dock is-hidden" id="compareDock">
  <div class="compare-dock__inner">
    <div class="compare-slots" id="compareSlots">
      <div class="compare-slot is-empty" data-slot="0">
        <span class="compare-slot__placeholder">+</span>
      </div>

      <div class="compare-slot is-empty" data-slot="1">
        <span class="compare-slot__placeholder">+</span>
      </div>
    </div>

    <button type="button" class="compare-btn is-hidden" id="btnCompare" disabled>
      <span class="compare-btn__icon" aria-hidden="true">
        <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="14" cy="14" r="14" fill="rgba(255,255,255,0.18)"/>
          <path d="M12 9L18 14L12 19" stroke="#D9D9D9" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M9 14H17" stroke="#D9D9D9" stroke-width="2.4" stroke-linecap="round"/>
        </svg>
      </span>
      <span class="compare-btn__text">So sánh</span>
    </button>

    <button type="button" class="compare-clear" id="btnCompareClear" aria-label="Xóa danh sách so sánh">
      <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M10 8.5V7.5C10 6.67 10.67 6 11.5 6H16.5C17.33 6 18 6.67 18 7.5V8.5H21C21.55 8.5 22 8.95 22 9.5C22 10.05 21.55 10.5 21 10.5H20.2L19.45 21.05C19.38 22.08 18.52 22.88 17.49 22.88H10.51C9.48 22.88 8.62 22.08 8.55 21.05L7.8 10.5H7C6.45 10.5 6 10.05 6 9.5C6 8.95 6.45 8.5 7 8.5H10ZM12 8.5H16V8H12V8.5ZM10.55 10.5L11.22 20.5H12.72V10.5H10.55ZM15.28 10.5V20.5H16.78L17.45 10.5H15.28ZM13.72 10.5V20.5H14.28V10.5H13.72Z" fill="#FFE94A"/>
      </svg>
    </button>
  </div>
</div>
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

<script>
  (function () {
    function resetClonedItem(item) {
      const inputs = item.querySelectorAll("input");
      const selects = item.querySelectorAll("select");

      inputs.forEach((input) => {
        input.value = "";
      });

      selects.forEach((select) => {
        select.selectedIndex = 0;
      });
    }

    function createRemoveButton() {
      const button = document.createElement("button");
      button.type = "button";
      button.className = "filter-item__action filter-item__action--remove";
      button.setAttribute("aria-label", "Xóa bộ lọc");
      return button;
    }

    function bindButtons(scope = document) {
      const addButtons = scope.querySelectorAll(".filter-item__action--add");
      const removeButtons = scope.querySelectorAll(".filter-item__action--remove");

      addButtons.forEach((button) => {
        if (button.dataset.bound === "true") return;
        button.dataset.bound = "true";

        button.addEventListener("click", function () {
          const currentItem = this.closest(".filter-item");
          if (!currentItem) return;

          const clone = currentItem.cloneNode(true);
          resetClonedItem(clone);

          const oldButton = clone.querySelector(".filter-item__action");
          if (oldButton) {
            oldButton.replaceWith(createRemoveButton());
          }

          currentItem.insertAdjacentElement("afterend", clone);
          bindButtons(clone);
        });
      });

      removeButtons.forEach((button) => {
        if (button.dataset.bound === "true") return;
        button.dataset.bound = "true";

        button.addEventListener("click", function () {
          const currentItem = this.closest(".filter-item");
          if (currentItem) currentItem.remove();
        });
      });
    }

    bindButtons();
  })();
</script>
<script>
  const select = document.querySelector(".server-select");
  const button = select.querySelector(".selected");
  const options = select.querySelectorAll(".options li");

  // Toggle dropdown
  button.addEventListener("click", () => {
    select.classList.toggle("open");
  });

  // Chọn item
  options.forEach((option) => {
    option.addEventListener("click", () => {
      button.innerHTML = option.innerHTML;
      select.classList.remove("open");

      options.forEach(o => o.classList.remove("active"));
      option.classList.add("active");
    });
  });

  // Click ngoài để đóng
  document.addEventListener("click", (e) => {
    if (!select.contains(e.target)) {
      select.classList.remove("open");
    }
  });
</script>
<script>
  let comparePlayers = [];

  function saveComparePlayers() {
    localStorage.setItem("comparePlayers", JSON.stringify(comparePlayers));
  }

  function loadComparePlayers() {
    comparePlayers = JSON.parse(localStorage.getItem("comparePlayers") || "[]");
  }

  function renderCompareDock() {
  const dock = document.getElementById("compareDock");
  const slots = document.querySelectorAll(".compare-slot");
  const btnCompare = document.getElementById("btnCompare");

  if (!dock || !btnCompare) return;

  if (comparePlayers.length === 0) {
    dock.classList.add("is-hidden");
  } else {
    dock.classList.remove("is-hidden");
  }

  slots.forEach((slot, index) => {
    const player = comparePlayers[index];

    if (!player) {
      slot.classList.add("is-empty");
      slot.innerHTML = `<span class="compare-slot__placeholder">+</span>`;
      return;
    }

    slot.classList.remove("is-empty");
    slot.innerHTML = `
      <img src="${player.image}" alt="${player.name}" class="compare-slot__img">
      <img src="${player.season}" alt="Mùa thẻ" class="compare-slot__season">
      <button type="button" class="compare-slot__remove" data-id="${player.id}" aria-label="Xóa cầu thủ">×</button>
    `;
  });

  if (comparePlayers.length === 2) {
    btnCompare.disabled = false;
    btnCompare.classList.remove("is-hidden");
    btnCompare.classList.add("is-active");
  } else {
    btnCompare.disabled = true;
    btnCompare.classList.add("is-hidden");
    btnCompare.classList.remove("is-active");
  }
}

  document.addEventListener("click", function (event) {
    const addButton = event.target.closest(".btn-add-compare");

    if (addButton) {
      const player = {
        id: addButton.dataset.id,
        name: addButton.dataset.name,
        image: addButton.dataset.image,
        season: addButton.dataset.season
      };

      if (!player.id) {
        toastr.error("Không tìm thấy ID cầu thủ.");
        return;
      }

      const existed = comparePlayers.some(item => item.id === player.id);

      if (existed) {
        toastr.warning("Cầu thủ này đã có trong danh sách so sánh.");
        return;
      }

      /**
       * Cho phép chọn nhiều cầu thủ,
       * nhưng chỉ giữ lại 2 cầu thủ cuối cùng.
       */
      comparePlayers.push(player);

      if (comparePlayers.length > 2) {
        comparePlayers = comparePlayers.slice(-2);
      }

      saveComparePlayers();
      renderCompareDock();
      return;
    }

    const removeButton = event.target.closest(".compare-slot__remove");

    if (removeButton) {
      const id = removeButton.dataset.id;
      comparePlayers = comparePlayers.filter(item => item.id !== id);
      saveComparePlayers();
      renderCompareDock();
      return;
    }
  });

  document.getElementById("btnCompare").addEventListener("click", function () {
    if (comparePlayers.length !== 2) {
      toastr.warning("Vui lòng chọn đủ 2 cầu thủ để so sánh.");
      return;
    }

    const id1 = comparePlayers[0].id;
    const id2 = comparePlayers[1].id;

    window.location.href = `/player/compare/${id1}-vs-${id2}`;
  });

  document.getElementById("btnCompareClear").addEventListener("click", function () {
    comparePlayers = [];
    localStorage.removeItem("comparePlayers");
    renderCompareDock();
  });

  loadComparePlayers();

  /**
   * Nếu localStorage trước đó có nhiều hơn 2 cầu thủ
   * thì tự động chỉ giữ 2 cầu thủ cuối.
   */
  if (comparePlayers.length > 2) {
    comparePlayers = comparePlayers.slice(-2);
    saveComparePlayers();
  }

  renderCompareDock();
</script>
<?php $this->load->view("includes/footer_v2"); ?>
</body>
</html>