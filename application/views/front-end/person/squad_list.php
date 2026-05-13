<!DOCTYPE html>
<html lang="vi">
<?php $this->load->view('includes/head_v2')?>
<?php $this->load->view("includes/header_v2"); ?>
<link rel="stylesheet" href="/assets/css/detail_v2.css?v=<?=time()?>" />
<link rel="stylesheet" href="/assets/css/list_card.css?v=<?=time()?>" />
<link rel="stylesheet" href="/assets/css/squad_list.css?v=<?=time()?>" />
<body>
      <div id="app">
         <div id="the-layout" class="layout-fo4db-compare hasquery bg-layout">

            <main class="main-container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <ol>
                    <li><a href="/">Trang chủ</a><span class="breadcrumb-icon" aria-hidden="true"></span></li>
                    <li><a href="/squads">Squads</a><span class="breadcrumb-icon" aria-hidden="true"></span></li>
                    <li aria-current="page" class="current"><span>Danh sách Đội Hình Meta</span></li>
                    </ol>
                </nav>
    
                <section class="search-hero">
                    <div class="container">

                        <h1 class="search-title">
                            Tìm kiếm đội hình mơ ước của bạn...!
                        </h1>

                        <form action="" method="GET" class="search-form" role="search" id="search-form">
                            <label for="search-input" class="sr-only">
                                Tìm kiếm đội hình FC Online
                            </label>

                            <div class="search-box">
                                <input 
                                    type="text"
                                    id="search-input"
                                    name="q"
                                    value="<?=isset($_GET['q']) ? $_GET['q'] : ''?>"
                                    placeholder="Tìm kiếm tên đội hình..."
                                    aria-label="Tìm kiếm đội hình"
                                    required
                                >

                                <button type="submit" aria-label="Tìm kiếm">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <g clip-path="url(#clip0_10580_1382)">
                                        <path d="M19 19L15 15" stroke="#0F212E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M9 17C13.4183 17 17 13.4183 17 9C17 4.58172 13.4183 1 9 1C4.58172 1 1 4.58172 1 9C1 13.4183 4.58172 17 9 17Z" stroke="#0F212E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </g>
                                        <defs>
                                        <clipPath id="clip0_10580_1382">
                                        <rect width="20" height="20" fill="white"/>
                                        </clipPath>
                                        </defs>
                                    </svg>
                                </button>
                            </div>
                        </form>

                        <div class="search-suggest">
                            <span>Tìm kiếm nhiều:</span>
                            <?php foreach ($boxTopView as $squad) { 
                            $url = "/squad/" . $squad['user_id'] . "-" . $squad['squad_hash'];
                            if ($squad['squad_type'] == 1) {
                                $url = "/squad/master/" . $squad['squad_hash'];
                            } else if ($squad['squad_type'] == 3) {
                                $url = "/squad-reviews/" . $squad['slug'] . "-" . $squad['id'];
                            }
                            ?>
                            <a href="javascript:void(0)" class="tag"><?=$squad['title']?></a>
                        <?php } ?>
                        </div>

                    </div>
                </section>

                <?php if(isset($_GET['q']) && !empty($_GET['q'])) { ?>
                    <?php $this->load->view("front-end/person/squad-box/search"); ?>
                <?php } else { ?>
                    <?php $this->load->view("front-end/person/squad-box/top_view"); ?>
                    <?php $this->load->view("front-end/person/squad-box/approved"); ?>
                    <?php $this->load->view("front-end/person/squad-box/new"); ?>
                <?php } ?>

            </main>

         </div>
      </div>

      <?php $this->load->view("includes/footer_v2"); ?>

      <script>
            document.addEventListener("DOMContentLoaded", function () {
                const form = document.getElementById("search-form");
                const input = document.getElementById("search-input");

                if (!form || !input) return;

                function removeDots(value) {
                    return value.replace(/\./g, "");
                }

                function isPureNumber(value) {
                    return /^\d+$/.test(value);
                }

                function formatNumberWithDots(value) {
                    return value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                }

                function formatIfNumber(value) {
                    const trimmedValue = value.trim();
                    const rawValue = removeDots(trimmedValue);

                    if (rawValue !== "" && isPureNumber(rawValue)) {
                        return formatNumberWithDots(rawValue);
                    }

                    return value;
                }

                function normalizeInputValue() {
                    input.value = formatIfNumber(input.value);
                }

                input.addEventListener("input", function () {
                    normalizeInputValue();
                });

                input.addEventListener("paste", function () {
                    setTimeout(() => {
                        normalizeInputValue();
                    }, 0);
                });

                input.addEventListener("blur", function () {
                    normalizeInputValue();
                });

                form.addEventListener("submit", function () {
                    const currentValue = input.value.trim();
                    const rawValue = removeDots(currentValue);

                    if (rawValue !== "" && isPureNumber(rawValue)) {
                        input.value = rawValue;
                    }
                });

                normalizeInputValue();
            });
            </script>
   </body>
</html>