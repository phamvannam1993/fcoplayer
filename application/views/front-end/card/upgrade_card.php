<html lang="vi">
<?php $this->load->view("includes/head"); ?>
<link rel="stylesheet" href="/assets/css/main.css?v=<?= time() ?>">
<link rel="stylesheet" href="/assets/css/main2.css?v=<?= time() ?>">
<link rel="stylesheet" href="/assets/css/search.css?v=<?= time() ?>">
<link rel="stylesheet" href="/assets/css/upgrade_card.css?v=<?= time() ?>">
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1"></script>

<body>
    <div id="app">
        <div id="the-layout" class="layout-fo4db-compare hasquery bg-layout" style="margin-top: -55px;">
            <?php $this->load->view("includes/header_v2"); ?>
            <div class="mainwidth main-container">
                <div style="padding: 5%;"></div>
                <div id="mainlayout" class="row">
                    <div class="col col-6 box-left">
                        <div class="row">
                            <div class="left col-md-4 col-5">
                                <div class="player-card box-person-upgrade">
                                    <img src="/assets/images/cards/default.png" class="img-fluid card-bg">
                                </div>
                            </div>
                            <div class="right">
                                <div class="col">
                                    <div class="h-100 d-flex flex-column">
                                        <div class="h4 name-person" style="font-size:16px">Chọn nâng cấp thẻ</div>
                                        <div class="px-2 fs-6 bg-light py-2 py-xl-3 d-flex justify-content-between box">
                                            <span class="black">Cấp thẻ</span>
                                            <div><span class="ea-font fo-level px-3 py-1 lv-2">2</span> <span class="text-info">+1</span></div>
                                        </div>
                                        <div class="px-2 fs-6 py-2 py-xl-3 d-flex justify-content-between"><span class="white">Chỉ số sau nâng cấp</span> <span><span class="fw-bold"></span><span class="text-info total-ovr"></span></span></div>
                                        <div class="px-2 fs-6 bg-light py-2 py-xl-3 d-flex justify-content-between black box"><span>Kỹ thuật</span>
                                            <div class="text-warning fs-6 star">
                                                <!-- <div class="star">&#9733;</div>
                                    <div class="star">&#9733;</div>
                                    <div class="star">&#9733;</div>
                                    <div class="star">&#9734;</div>
                                    <div class="star">&#9734;</div> -->
                                            </div>
                                        </div>
                                        <div class="row mt-auto">
                                            <div class="col-6 d-grid gap-1"><button class="btn btn-sm btn-success fo4-bg-green rounded-0 btn-upgrade">NÂNG CẤP <i class="mdi mdi-transfer-up"></i></button></div>
                                            <div class="col d-grid gap-1"><a href="javascript:void()" class="btn btn-sm btn-outline-danger rounded-0 btn-reload">CHỌN LẠI</a></div>
                                        </div>
                                        <div class="d-grid gap-1"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="h5 text-center mt-50"><span class="fo4-green">0</span><i>%</i> Nâng cấp thành công</div>
                        <div class="progress rounded-0 bg-light mb-2">
                            <div role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" class="progress-bar fo4-bg-green" style="width: 0%;"></div>
                        </div>
                        <div class="booter-list mb-2">
                            <img src="/assets/images/boost-list-bg.png" class="booter-list-bg">
                            <div class="selected-wrap w-100 h-100 position-absolute top-0 start-0 list-person-card">

                            </div>
                        </div>
                        <div class="d-grid gap-1"><button class="btn btn-outline-danger rounded-0 btn-delete-all">Xoá toàn bộ thẻ nguyên liệu
                                <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="100" height="100" viewBox="0 0 100 100" style="width: 30px;height: 30px;">
                                    <path fill="#f37e98" d="M25,30l3.645,47.383C28.845,79.988,31.017,82,33.63,82h32.74c2.613,0,4.785-2.012,4.985-4.617L75,30"></path>
                                    <path fill="#f15b6c" d="M65 38v35c0 1.65-1.35 3-3 3s-3-1.35-3-3V38c0-1.65 1.35-3 3-3S65 36.35 65 38zM53 38v35c0 1.65-1.35 3-3 3s-3-1.35-3-3V38c0-1.65 1.35-3 3-3S53 36.35 53 38zM41 38v35c0 1.65-1.35 3-3 3s-3-1.35-3-3V38c0-1.65 1.35-3 3-3S41 36.35 41 38zM77 24h-4l-1.835-3.058C70.442 19.737 69.14 19 67.735 19h-35.47c-1.405 0-2.707.737-3.43 1.942L27 24h-4c-1.657 0-3 1.343-3 3s1.343 3 3 3h54c1.657 0 3-1.343 3-3S78.657 24 77 24z"></path>
                                    <path fill="#1f212b" d="M66.37 83H33.63c-3.116 0-5.744-2.434-5.982-5.54l-3.645-47.383 1.994-.154 3.645 47.384C29.801 79.378 31.553 81 33.63 81H66.37c2.077 0 3.829-1.622 3.988-3.692l3.645-47.385 1.994.154-3.645 47.384C72.113 80.566 69.485 83 66.37 83zM56 20c-.552 0-1-.447-1-1v-3c0-.552-.449-1-1-1h-8c-.551 0-1 .448-1 1v3c0 .553-.448 1-1 1s-1-.447-1-1v-3c0-1.654 1.346-3 3-3h8c1.654 0 3 1.346 3 3v3C57 19.553 56.552 20 56 20z"></path>
                                    <path fill="#1f212b" d="M77,31H23c-2.206,0-4-1.794-4-4s1.794-4,4-4h3.434l1.543-2.572C28.875,18.931,30.518,18,32.265,18h35.471c1.747,0,3.389,0.931,4.287,2.428L73.566,23H77c2.206,0,4,1.794,4,4S79.206,31,77,31z M23,25c-1.103,0-2,0.897-2,2s0.897,2,2,2h54c1.103,0,2-0.897,2-2s-0.897-2-2-2h-4c-0.351,0-0.677-0.185-0.857-0.485l-1.835-3.058C69.769,20.559,68.783,20,67.735,20H32.265c-1.048,0-2.033,0.559-2.572,1.457l-1.835,3.058C27.677,24.815,27.351,25,27,25H23z"></path>
                                    <path fill="#1f212b" d="M61.5 25h-36c-.276 0-.5-.224-.5-.5s.224-.5.5-.5h36c.276 0 .5.224.5.5S61.776 25 61.5 25zM73.5 25h-5c-.276 0-.5-.224-.5-.5s.224-.5.5-.5h5c.276 0 .5.224.5.5S73.776 25 73.5 25zM66.5 25h-2c-.276 0-.5-.224-.5-.5s.224-.5.5-.5h2c.276 0 .5.224.5.5S66.776 25 66.5 25zM50 76c-1.654 0-3-1.346-3-3V38c0-1.654 1.346-3 3-3s3 1.346 3 3v25.5c0 .276-.224.5-.5.5S52 63.776 52 63.5V38c0-1.103-.897-2-2-2s-2 .897-2 2v35c0 1.103.897 2 2 2s2-.897 2-2v-3.5c0-.276.224-.5.5-.5s.5.224.5.5V73C53 74.654 51.654 76 50 76zM62 76c-1.654 0-3-1.346-3-3V47.5c0-.276.224-.5.5-.5s.5.224.5.5V73c0 1.103.897 2 2 2s2-.897 2-2V38c0-1.103-.897-2-2-2s-2 .897-2 2v1.5c0 .276-.224.5-.5.5S59 39.776 59 39.5V38c0-1.654 1.346-3 3-3s3 1.346 3 3v35C65 74.654 63.654 76 62 76z"></path>
                                    <path fill="#1f212b" d="M59.5 45c-.276 0-.5-.224-.5-.5v-2c0-.276.224-.5.5-.5s.5.224.5.5v2C60 44.776 59.776 45 59.5 45zM38 76c-1.654 0-3-1.346-3-3V38c0-1.654 1.346-3 3-3s3 1.346 3 3v35C41 74.654 39.654 76 38 76zM38 36c-1.103 0-2 .897-2 2v35c0 1.103.897 2 2 2s2-.897 2-2V38C40 36.897 39.103 36 38 36z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="col col-6" style="margin-top: 10px; padding-right:0;">
                        <div>
                            <div class="text-center">
                                <div class="lg:block mt-12 search_home" data-js-selector="desktop-home-search-app" data-placeholder="Nhập tên cầu thủ..." data-more-button-base-url="/players/" data-theme="dark">

                                    <div class="">
                                        <div class="relative search-box--theme-dark">
                                            <div class="items-center">
                                                <div class="relative flex-1 mb-20 flex">
                                                    <img src="/assets/images/logo.png?v=2" alt="logo" class="img_logo_search">
                                                    <input type="search" name="name" class="bg-darkest-gray text-white border border-gray placeholder:text-faded-darker-gray rounded-lg pr-14 pl-4 flex-1 w-full appearance-none focus:outline-none focus:border-orange py-4 h-10 input-search" placeholder="Search for EA FC 25 Player..." autocomplete="off" value="">
                                                    <div class="absolute right-4 top-1/2 transform -translate-y-1/2">
                                                        <button class="border-0 bg-transparent w-8 h-8 text-faded-darker-gray leading-none btn-search" aria-label="Search" type="button">
                                                            <svg class="svg-icon svg-icon--size-sm" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                                <path fill="rgb(85, 204, 162)" d="M505 442.7L405.3 343c-4.5-4.5-10.6-7-17-7H372c27.6-35.3 44-79.7 44-128C416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c48.3 0 92.7-16.4 128-44v16.3c0 6.4 2.5 12.5 7 17l99.7 99.7c9.4 9.4 24.6 9.4 33.9 0l28.3-28.3c9.4-9.4 9.4-24.6.1-34zM208 336c-70.7 0-128-57.2-128-128 0-70.7 57.2-128 128-128 70.7 0 128 57.2 128 128 0 70.7-57.2 128-128 128z"></path>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <ul class="flex pt-4 flex-nowrap overflow-x-scroll md:overflow-auto gap-2 scrollable pb-2 whitespace-nowrap m-hidden" role="tablist" style="margin-bottom:20px">
                                        <li class="position-item" role="presentation" data-id="0">
                                            <button class=" button active" aria-label="Trending" data-selector="tabs__trigger" data-target="1" role="tab">
                                                Tất cả
                                                <span class="badge" data-js-selector="showoff-badge" data-showoff-tab-id="1"></span>
                                            </button>
                                        </li>
                                        <li class="position-item" role="presentation" data-id="1">
                                            <button class=" button" aria-label="Trending" data-selector="tabs__trigger" data-target="1" role="tab">
                                                Hậu vệ
                                                <span class="badge" data-js-selector="showoff-badge" data-showoff-tab-id="1"></span>
                                            </button>
                                        </li>
                                        <li class="position-item" role="presentation" data-id="2">
                                            <button class=" button" aria-label="Trending" data-selector="tabs__trigger" data-target="1" role="tab">
                                                Tiền đạo
                                                <span class="badge" data-js-selector="showoff-badge" data-showoff-tab-id="1"></span>
                                            </button>
                                        </li>
                                        <li class="position-item" role="presentation" data-id="3">
                                            <button class=" button" aria-label="Trending" data-selector="tabs__trigger" data-target="1" role="tab">
                                                Tiền vệ
                                                <span class="badge" data-js-selector="showoff-badge" data-showoff-tab-id="1"></span>
                                            </button>
                                        </li>
                                        <li class="position-item" role="presentation" data-id="4">
                                            <button class=" button" aria-label="Trending" data-selector="tabs__trigger" data-target="1" role="tab">
                                                Thủ môn
                                                <span class="badge" data-js-selector="showoff-badge" data-showoff-tab-id="1"></span>
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="content-wrap fo4db-home bg-1 block-border" id="show-person">
                                <?php $this->load->view('front-end/card/box_show_person')?>
                            </div>
                        </div>
                    </div>
                    <?php if ($seo['content'] != '') { ?>
                        <div class="content_page mainwidth">
                            <div class="box_content">
                                <h1 class="title_h1">
                                    <?= $seo['title'] ?>
                                </h1>
                                <div class="box_author">
                                    <div class="box_date">
                                        <p style="margin: 0 !important;" class="date_blog">
                                            <?= replace_date(strtotime($seo['updated_at']))  ?>
                                        </p>
                                    </div>
                                </div>
                                <?= $seo['content'] ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
    <audio id="fireworksSound" src="/assets/audio_success.mp3" preload="auto"></audio>
    <audio id="upgradeFail" src="/assets/audio_failed.mp3" preload="auto"></audio>
    <div id="popup" class="popup">
        <h2 id="message"></h2>
        <img id="icon" src="" alt="Kết quả">
        <br>
        <button class="btn" onclick="closePopup()">Đóng</button>
    </div>
</body>
<?php $this->load->view("includes/footer"); ?>

</html>
<script>
    // 🏆 Test Code
    // var mainOVR = 85; // Cầu thủ chính có OVR 85
    // var upgradeLevel = 6; // Nâng từ +5 lên +6
    // var bpBonus = 10; // Thêm BP hỗ trợ 10%

    // Thẻ nguyên liệu (OVR và mức cộng)
    // var materials = [
    //     { ovr: 85, level: 3 }, // OVR 85 +3 (2.0x)
    //     { ovr: 80, level: 2 }, // OVR 80 +2 (1.5x)
    //     { ovr: 75, level: 1 }  // OVR 75 +1 (1.0x)
    // ];
    var listPosition = [{
            id: 2,
            name: "Tiền đạo",
            positions: ["ST", "CF", "LF", "RF"]
        },
        {
            name: "Tiền vệ",
            id: 2,
            positions: ["CAM", "CM", "CDM", "LM", "RM", "LW", "RW"]
        },
        {
            name: "Hậu vệ",
            id: 1,
            positions: ["CB", "RB", "LB", "RWB", "LWB", "SW"]
        },
        {
            id: 4,
            name: "Thủ môn",
            positions: ["GK"]
        },
    ];
    var page = 1;
    var limit = 20;
    var search = ''
    var positions = []
    $(".btn-submit").click(function() {
        var data = new FormData($("#form-search")[0]);
        $("#comp-fotable").html('<div class="loader"></div>')
        $.ajax({
            url: '/api/person/search',
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "html",
            data: data,
            success: function(response) {
                $("#comp-fotable").html(response)
            },
            error: function(xhr) {
                alert('Thất bại');
            }
        });
    })
    $(".position-item").click(function() {
        var id = $(this).attr("data-id")
        positions = []
        for (var i = 0; i < listPosition.length; i++) {
            if (listPosition[i].id == id) {
                positions = listPosition[i].positions
            }
        }
        $(".position-item").find(".button").removeClass("active")
        $(this).find(".button").addClass("active")
        getSearch()
    })

    function getSearch() {
        var data = new FormData();
        data.append("q", search);
        data.append("page", page);
        data.append("is_upgrade_card", true);
        data.append("positions", positions);
        data.append("limit", limit);
        $("#show-person").html('<div class="loader"></div>')
        $.ajax({
            url: '/api/person/search',
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "html",
            data: data,
            success: function(response) {
                $("#show-person").html(response)
                var cardLength = $(".player-card .fom-pos").length
                if (cardLength > 0) {
                    $(".upgrade").addClass("hidden")
                    $(".s_person").removeClass("hidden")
                }
                updateCache()
            },
            error: function(xhr) {
                alert('Thất bại');
            }
        });
    }
    // getSearch()
    $(".btn-search").click(function() {
        search = $(this).closest(".search-box--theme-dark").find(".input-search").val()
        page = 1
        getSearch()
    })
    $(".input-search").on("keydown", function search(e) {
        $(".input-search").val($(this).val())
        if (e.keyCode == 13) {
            $(".btn-search").trigger('click')
        }
    });
    $("body").on("click", ".page-item a", function() {
        page = $(this).attr('data-page')
        getSearch()
    })

    function addPerson(personId, type) {
        var data = new FormData();
        data.append("person_id", personId);
        var person = localStorage.getItem(personId);
        if (person) {
            var dataRes = JSON.parse(person)
            genPersonHtml(dataRes.data, type)
            return false
        }
        $.ajax({
            url: '/api/person/search',
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "html",
            data: data,
            success: function(response) {
                var data = JSON.parse(response)
                var person = data.data
                genPersonHtml(person, type)
            }
        })
    }

    function genPersonHtml(person, type) {
        if (person) {
            var tournament = person.tournament
            var position = person.position;
            var propertie = person.properties[0];
            var club_id = person.club_id
            var icon_url = `https://cdn.fcoplayers.com/assets/images/country/` + club_id + `.png`
            if (!club_id) {
                icon_url = `https://cdn.fcoplayers.com/assets/images/tournaments/` + person.class_id + `.png`
            }
            var positionHtml = ''
            var html = `
            <img src="` + tournament.card + `" class="img-fluid card-bg">
            <img src="https://cdn.fcoplayers.com/assets/images/persons/` + person.person_id + `.png" class="player-thumb"> 
            <div class="fom-pos">
                <div class="val">` + (position[propertie.slug] + 3) + `</div>
                <div class="name">` + propertie.name + `</div>
                <img src="` + icon_url + `" class="img-fluid">
            </div>
            <div class="fom-pay position-absolute start-50 translate-middle-x">
                <div class="fom-name fw-bold text-nowrap text d-flex align-items-center justify-content-center">
                <img src="` + icon_url + `">
                    ` + person.name + `
                </div>
                <div class="position-relative d-flex justify-content-center align-items-center">
                    <img src="/assets/images/ico_pay.png"> 
                    <div class="val position-absolute top-50 start-50 translate-middle">` + person.pay + `</div>
                </div>
            </div>
            <div class="dropdown form-level">
                <button type="button" data-bs-toggle="dropdown" class="btn btn-sm btn-dark dropdown-toggle p-0 rounded-0 fo-level lv-1" style="width: 32px;">1</button> 
                <ul class="text-center dropdown-menu p-0 rounded-0 fs-6" style="width: 32px; min-width: 0px;">
                    <li class="border-bottom"><a href="javascript:void(0)" class="dropdown-item px-0 fo-level lv-1">1</a></li>
                    <li class="border-bottom"><a href="javascript:void(0)" class="dropdown-item px-0 fo-level lv-2">2</a></li>
                    <li class="border-bottom"><a href="javascript:void(0)" class="dropdown-item px-0 fo-level lv-3">3</a></li>
                    <li class="border-bottom"><a href="javascript:void(0)" class="dropdown-item px-0 fo-level lv-4">4</a></li>
                    <li class="border-bottom"><a href="javascript:void(0)" class="dropdown-item px-0 fo-level lv-5">5</a></li>
                    <li class="border-bottom"><a href="javascript:void(0)" class="dropdown-item px-0 fo-level lv-6">6</a></li>
                    <li class="border-bottom"><a href="javascript:void(0)" class="dropdown-item px-0 fo-level lv-7">7</a></li>
                    <li class="border-bottom"><a href="javascript:void(0)" class="dropdown-item px-0 fo-level lv-8">8</a></li>
                    <li class="border-bottom"><a href="javascript:void(0)" class="dropdown-item px-0 fo-level lv-9">9</a></li>
                </ul>
            </div>
            <div class="position-absolute icon">
                <img src="` + tournament.card_big + `" class="rounded-circle img-fluid">
            </div>
        `
            var htmlStar = ``
            if (person.person_info.skill) {
                if (5 - person.person_info.skill > 0) {
                    for (var i = 0; i < 5 - person.person_info.skill; i++) {
                        htmlStar += '<div class="star">&#9734;</div>'
                    }
                }

                for (var i = 0; i < person.person_info.skill; i++) {
                    htmlStar += '<div class="star">&#9733;</div>'
                }
            } else {
                htmlStar = `
                <div class="star">&#9734;</div>
                <div class="star">&#9734;</div>
                <div class="star">&#9733;</div>
                <div class="star">&#9734;</div>
                <div class="star">&#9734;</div>
            `
            }
            if (type == 1) {
                $(".box-person-upgrade").html(html)
                $(".name-person").text(person.name)
                $(".star").html(htmlStar)
                $(".fw-bold").text(person.ovr)
                $(".right .text-info").text("+1")
                $(".upgrade").addClass("hidden")
                $(".s_person").removeClass("hidden")
            } else {
                var cardLength = $(".list-person-card").find(".player-card-item").length
                if (cardLength >= 5) {
                    return false
                }
                html = `
            <div class="player-card player-card-item">
                <img src="` + tournament.card + `" class="img-fluid card-bg" style="width: 100px;">
                <img src="https://cdn.fcoplayers.com/assets/images/persons/` + person.person_id + `.png" class="player-thumb"> 
                <div class="fom-pos">
                    <div class="val">` + (position[propertie.slug] + 3) + `</div>
                    <div class="name">` + propertie.name + `</div>
                    <img src="` + icon_url + `" class="img-fluid">
                </div>
                <div class="fom-pay position-absolute start-50 translate-middle-x">
                    <div class="fom-name fw-bold text-nowrap text d-flex align-items-center justify-content-center">
                    <img src="` + icon_url + `">
                        ` + person.name + `
                    </div>
                    <div class="position-relative d-flex justify-content-center align-items-center">
                        <img src="/assets/images/ico_pay.png"> 
                        <div class="val position-absolute top-50 start-50 translate-middle">` + person.pay + `</div>
                    </div>
                </div>
                <div class="dropdown form-level">
                    <button type="button" data-bs-toggle="dropdown" class="btn btn-sm btn-dark dropdown-toggle p-0 rounded-0 fo-level lv-1" style="width: 32px;">1</button> 
                    <ul class="text-center dropdown-menu p-0 rounded-0 fs-6" style="width: 32px; min-width: 0px;">
                        <li class="border-bottom"><a href="javascript:void(0)" class="dropdown-item px-0 fo-level lv-1">1</a></li>
                        <li class="border-bottom"><a href="javascript:void(0)" class="dropdown-item px-0 fo-level lv-2">2</a></li>
                        <li class="border-bottom"><a href="javascript:void(0)" class="dropdown-item px-0 fo-level lv-3">3</a></li>
                        <li class="border-bottom"><a href="javascript:void(0)" class="dropdown-item px-0 fo-level lv-4">4</a></li>
                        <li class="border-bottom"><a href="javascript:void(0)" class="dropdown-item px-0 fo-level lv-5">5</a></li>
                        <li class="border-bottom"><a href="javascript:void(0)" class="dropdown-item px-0 fo-level lv-6">6</a></li>
                        <li class="border-bottom"><a href="javascript:void(0)" class="dropdown-item px-0 fo-level lv-7">7</a></li>
                        <li class="border-bottom"><a href="javascript:void(0)" class="dropdown-item px-0 fo-level lv-8">8</a></li>
                        <li class="border-bottom"><a href="javascript:void(0)" class="dropdown-item px-0 fo-level lv-9">9</a></li>
                        <li class="border-bottom"><a href="javascript:void(0)" class="dropdown-item px-0 fo-level lv-10">10</a></li>
                    </ul>
                </div>
                <div class="position-absolute icon">
                    <img src="` + tournament.card_big + `" class="rounded-circle img-fluid">
                </div>
                <div class="position-absolute top-0 start-50 translate-middle hover-avalible">
                <a href="javascript:void(0)" class="text-danger fs-5 delete-card">
                    <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="100" height="100" viewBox="0 0 100 100" style="width: 30px;">
                        <path fill="#f37e98" d="M25,30l3.645,47.383C28.845,79.988,31.017,82,33.63,82h32.74c2.613,0,4.785-2.012,4.985-4.617L75,30"></path><path fill="#f15b6c" d="M65 38v35c0 1.65-1.35 3-3 3s-3-1.35-3-3V38c0-1.65 1.35-3 3-3S65 36.35 65 38zM53 38v35c0 1.65-1.35 3-3 3s-3-1.35-3-3V38c0-1.65 1.35-3 3-3S53 36.35 53 38zM41 38v35c0 1.65-1.35 3-3 3s-3-1.35-3-3V38c0-1.65 1.35-3 3-3S41 36.35 41 38zM77 24h-4l-1.835-3.058C70.442 19.737 69.14 19 67.735 19h-35.47c-1.405 0-2.707.737-3.43 1.942L27 24h-4c-1.657 0-3 1.343-3 3s1.343 3 3 3h54c1.657 0 3-1.343 3-3S78.657 24 77 24z"></path><path fill="#1f212b" d="M66.37 83H33.63c-3.116 0-5.744-2.434-5.982-5.54l-3.645-47.383 1.994-.154 3.645 47.384C29.801 79.378 31.553 81 33.63 81H66.37c2.077 0 3.829-1.622 3.988-3.692l3.645-47.385 1.994.154-3.645 47.384C72.113 80.566 69.485 83 66.37 83zM56 20c-.552 0-1-.447-1-1v-3c0-.552-.449-1-1-1h-8c-.551 0-1 .448-1 1v3c0 .553-.448 1-1 1s-1-.447-1-1v-3c0-1.654 1.346-3 3-3h8c1.654 0 3 1.346 3 3v3C57 19.553 56.552 20 56 20z"></path><path fill="#1f212b" d="M77,31H23c-2.206,0-4-1.794-4-4s1.794-4,4-4h3.434l1.543-2.572C28.875,18.931,30.518,18,32.265,18h35.471c1.747,0,3.389,0.931,4.287,2.428L73.566,23H77c2.206,0,4,1.794,4,4S79.206,31,77,31z M23,25c-1.103,0-2,0.897-2,2s0.897,2,2,2h54c1.103,0,2-0.897,2-2s-0.897-2-2-2h-4c-0.351,0-0.677-0.185-0.857-0.485l-1.835-3.058C69.769,20.559,68.783,20,67.735,20H32.265c-1.048,0-2.033,0.559-2.572,1.457l-1.835,3.058C27.677,24.815,27.351,25,27,25H23z"></path><path fill="#1f212b" d="M61.5 25h-36c-.276 0-.5-.224-.5-.5s.224-.5.5-.5h36c.276 0 .5.224.5.5S61.776 25 61.5 25zM73.5 25h-5c-.276 0-.5-.224-.5-.5s.224-.5.5-.5h5c.276 0 .5.224.5.5S73.776 25 73.5 25zM66.5 25h-2c-.276 0-.5-.224-.5-.5s.224-.5.5-.5h2c.276 0 .5.224.5.5S66.776 25 66.5 25zM50 76c-1.654 0-3-1.346-3-3V38c0-1.654 1.346-3 3-3s3 1.346 3 3v25.5c0 .276-.224.5-.5.5S52 63.776 52 63.5V38c0-1.103-.897-2-2-2s-2 .897-2 2v35c0 1.103.897 2 2 2s2-.897 2-2v-3.5c0-.276.224-.5.5-.5s.5.224.5.5V73C53 74.654 51.654 76 50 76zM62 76c-1.654 0-3-1.346-3-3V47.5c0-.276.224-.5.5-.5s.5.224.5.5V73c0 1.103.897 2 2 2s2-.897 2-2V38c0-1.103-.897-2-2-2s-2 .897-2 2v1.5c0 .276-.224.5-.5.5S59 39.776 59 39.5V38c0-1.654 1.346-3 3-3s3 1.346 3 3v35C65 74.654 63.654 76 62 76z"></path><path fill="#1f212b" d="M59.5 45c-.276 0-.5-.224-.5-.5v-2c0-.276.224-.5.5-.5s.5.224.5.5v2C60 44.776 59.776 45 59.5 45zM38 76c-1.654 0-3-1.346-3-3V38c0-1.654 1.346-3 3-3s3 1.346 3 3v35C41 74.654 39.654 76 38 76zM38 36c-1.103 0-2 .897-2 2v35c0 1.103.897 2 2 2s2-.897 2-2V38C40 36.897 39.103 36 38 36z"></path>
                    </svg>
                </a>
                </div>
            </div>
            `
                $(".list-person-card").append(html)
                getPecent()
            }
        }
    }

    $("body").on("click", ".delete-card", function() {
        $(this).closest(".player-card-item").remove()
        getPecent()
    })

    $("body").on("click", ".btn-reload", function() {
        location.href = ""
    })
    $(".btn-delete-all").click(function() {
        $(".player-card-item").remove()
        $(".fo4-green").text(0)
        $(".progress-bar").attr("style", "width:0%");
    })
    var successRate = 0

    function calculateUpgradeRate(mainOVR, materials, upgradeLevel, bpBonus = 0) {
        // Hệ số cấp độ theo từng mức nâng cấp
        const upgradeFactors = {
            2: 1.5,
            3: 1.8,
            4: 2.0,
            5: 2.5,
            6: 3.0,
            7: 3.5,
            8: 4.0,
            9: 5.0,
            10: 6.0
        };

        if (!upgradeFactors[upgradeLevel]) {
            console.error("Cấp độ nâng cấp không hợp lệ.");
            return 0;
        }

        // Tính tổng OVR của thẻ nguyên liệu, nhân hệ số theo mức cộng
        let totalMaterialOVR = 0;
        const levelMultipliers = {
            1: 1.0,
            2: 1.5,
            3: 2.0,
            4: 2.5,
            5: 3.0,
            6: 4.0,
            7: 5.0
        };

        materials.forEach(material => {
            let {
                ovr,
                level
            } = material;
            let multiplier = levelMultipliers[level] || 1.0;
            totalMaterialOVR += ovr * multiplier;
        });

        // Tính tỷ lệ ép
        let upgradeFactor = upgradeFactors[upgradeLevel];
        console.log(upgradeLevel, upgradeFactor, mainOVR, totalMaterialOVR)
        let upgradeRate = (totalMaterialOVR / (mainOVR * upgradeFactor)) * 100 + bpBonus;

        // Giới hạn tối đa là 95%
        return Math.min(upgradeRate, 100).toFixed(2);
    }

    // Random xác định thành công hay thất bại
    function attemptUpgrade(successRate) {
        var randomValue = Math.random() * 100; // Random từ 0 đến 100
        return randomValue <= successRate; // Thành công nếu giá trị random nhỏ hơn tỷ lệ
    }

    // Random xác định thành công hay thất bại
    function attemptUpgrade(successRate) {
        var randomValue = Math.random() * 100; // Random từ 0 đến 100
        return randomValue <= successRate; // Thành công nếu giá trị random nhỏ hơn tỷ lệ
    }

    // var successRate = calculateUpgradeRate(mainOVR, materials, upgradeLevel, bpBonus);
    // console.log(`🎯 Tỷ lệ ép thành công: ${successRate}%`);

    // var isSuccess = attemptUpgrade(successRate);
    // console.log(isSuccess ? "✅ Nâng cấp thành công!" : "❌ Thất bại, giảm cấp hoặc mất thẻ.");
    $(".btn-upgrade").click(function() {
        var isSuccess = attemptUpgrade(successRate);
        let popup = document.getElementById("popup");
        let message = document.getElementById("message");
        let icon = document.getElementById("icon");
        var level = parseInt($(".box-person-upgrade .dropdown-toggle").text())
        if ($(".list-person-card").find(".player-card-item").length == 0 || level > 9) {
            return false
        }
        if (isSuccess) {
            message.innerHTML = "🔥 NÂNG CẤP THÀNH CÔNG! 🔥";
            message.className = "success";
            icon.src = "https://cdn-icons-png.flaticon.com/512/190/190411.png"; // Icon vàng
            level = parseInt(level) + 1
            $(".box-person-upgrade .dropdown-toggle").text(level)
            showFireworks()
        } else {
            message.innerHTML = "❌ NÂNG CẤP THẤT BẠI ❌";
            message.className = "fail";
            icon.src = "https://cdn-icons-png.flaticon.com/512/753/753345.png"; // Icon đỏ
            level = parseInt(level) - 1
            if (level == 0) {
                level = 1
            }
            let sound = document.getElementById("upgradeFail");
            sound.play();
            $(".box-person-upgrade .dropdown-toggle").text(level)
        }
        var number = getNumber(level)
        $(".total-ovr").text("+" + number)
        for (var i = 1; i <= 10; i++) {
            $(".box-person-upgrade").find(".dropdown-toggle").removeClass("lv-" + i)
            $(".box-person-upgrade").find(".ea-font").removeClass("lv-" + i)
        }

        $(".box-person-upgrade").find(".dropdown-toggle").addClass("lv-" + level)
        level = level + 1
        if (level > 1) {
            $(".ea-font").addClass("lv-" + level)
            $(".ea-font").text(level)
        }
        popup.style.display = "block";
        $(".player-card-item").remove()
        successRate = 0
        $(".fo4-green").text(successRate)
        $(".progress-bar").attr("style", "width:" + successRate + "%");
    })

    function getPecent() {
        var materials = [];
        var bpBonus = 0
        var upgradeLevel = parseInt($(".box-person-upgrade .dropdown-toggle").text()) + 1
        var mainOVR = parseInt($(".box-person-upgrade .fom-pos .val").text())
        $(".player-card-item").each(function() {
            var ovr = $(this).find(".fom-pos .val").text()
            var level = $(this).find(".dropdown-toggle").text()
            materials.push({
                ovr: parseInt(ovr),
                level: parseInt(level)
            })
        })
        console.log(upgradeLevel)
        successRate = calculateUpgradeRate(mainOVR, materials, upgradeLevel, bpBonus);
        $(".fo4-green").text(successRate)
        $(".progress-bar").attr("style", "width:" + successRate + "%");
    }

    function closePopup() {
        document.getElementById("popup").style.display = "none";
    }
    $("body").on("click", ".form-level button", function() {
        $(".player-card").find(".dropdown-menu").removeClass("show")
        $(this).closest(".player-card").find(".dropdown-menu").addClass("show")
    })
    $("body").on("click", ".dropdown-item", function() {
        var level = $(this).text()
        $(this).closest(".player-card").find(".dropdown-toggle").text(level)
        for (var i = 1; i <= 10; i++) {
            $(this).closest(".player-card").find(".dropdown-toggle").removeClass("lv-" + i)
        }
        $(this).closest(".player-card").find(".dropdown-toggle").addClass("lv-" + level)
        $(".dropdown-menu").removeClass("show")
        var level = $(".box-person-upgrade").find(".dropdown-toggle").text()
        for (var i = 1; i <= 10; i++) {
            $(".box-person-upgrade").find(".ea-font").removeClass("lv-" + i)
        }
        var number = getNumber(level)
        $(".total-ovr").text("+" + number)
        level = parseInt(level) + 1
        if (level > 1) {
            $(".ea-font").addClass("lv-" + level)
            $(".ea-font").text(level)
        }
        getPecent()
    })

    function getNumber(val2) {
        var num = 1
        for (var i = 1; i <= val2; i++) {
            if (i > 1 && i < 5) {
                num = num + 1
            }
            if (i > 4 && i <= 6) {
                num = num + 2
            }
            if (i == 7) {
                num = num + 3
            }
            if (i > 7 && i <= 9) {
                num = num + 4
            }
            if (i == 10) {
                num = num + 5
            }
        }
        return num
    }

    function showFireworks() {
        let audio = document.getElementById("fireworksSound");
        audio.play(); // Chơi nhạc

        let duration = 3 * 1000; // 3 giây
        let end = Date.now() + duration;
        (function frame() {
            confetti({
                particleCount: 5,
                spread: 100,
                origin: {
                    x: Math.random(),
                    y: Math.random() - 0.2
                }
            });

            if (Date.now() < end) {
                requestAnimationFrame(frame);
            }
        })();
    }

    function updateCache() {
        $(".person-item").each(function() {
            var personId = $(this).attr("data-playerid")
            var data = new FormData();
            data.append("person_id", personId);
            var person = localStorage.getItem(personId);
            if (!person) {
                $.ajax({
                    url: '/api/person/search',
                    type: "POST",
                    cache: false,
                    contentType: false,
                    processData: false,
                    dataType: "html",
                    data: data,
                    success: function(response) {
                        localStorage.setItem(personId, response);
                        var data = JSON.parse(response)
                        var person = data.data
                    }
                })
            }
        })
    }
</script>