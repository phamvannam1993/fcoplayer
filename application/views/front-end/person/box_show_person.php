<style>
    .btn-load-more {
        color: #fff;
        padding: 10px;
        background: #db3601;
        clear: both;
        border-radius: 5px;
    }

    .box-button,
    .box-loader {
        justify-content: center;
        display: flex;
        margin-top: 10px;
    }

    .box-loader .loader {
        margin-left: 0%;
    }

    a.right {
        color: #fff !important;
    }

    span.right {
        color: #fff !important;
    }

    .header-search-doibong .input_form {
        background: #495057;
        color: #fff;
    }

    .svg-icon--size-sm {
        color: #fff;
    }
</style>
<div class="header-block header-search-doibong" style="margin-top: 73px;">
    <div class="inner-header-search">
        <input type="text" class="input_form input-search" id="" name="" placeholder="Nhập tên cầu thủ" autocomplete="off" style="width: 100%;">
        <button class="btn-search" type="submit">
            <svg class="svg-icon svg-icon--size-sm" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                <path fill="currentColor" d="M505 442.7L405.3 343c-4.5-4.5-10.6-7-17-7H372c27.6-35.3 44-79.7 44-128C416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c48.3 0 92.7-16.4 128-44v16.3c0 6.4 2.5 12.5 7 17l99.7 99.7c9.4 9.4 24.6 9.4 33.9 0l28.3-28.3c9.4-9.4 9.4-24.6.1-34zM208 336c-70.7 0-128-57.2-128-128 0-70.7 57.2-128 128-128 70.7 0 128 57.2 128 128 0 70.7-57.2 128-128 128z"></path>
            </svg>
        </button>
        <div class="wrap-suggest list-team" style="display:none">
            <div class="inner-suggest" id="result-search-player"></div>
        </div>
    </div>
</div>
<?php if (isset($class_id)) { ?>
    <div class="header-content-block" style="background: #ef3900;">
        <div class="left">
            <span class="text"><?= $tournament->name ?></span>
        </div>
    </div>
<?php } ?>
<?php if (isset($country_id)) { ?>
    <div class="header-content-block" style="background: #ef3900;">
        <div class="left">
            <span class="text"><?= $country->name ?></span>
        </div>
    </div>
<?php } ?>
<div class="header-content-block" style="background: #ef3900;<?= isset($class_id) || isset($country_id) ? 'display:none' : '' ?>">
    <div class="left">
        <span class="icon">
            <img src="/assets/images/icon_player.png">
        </span>
        <span class="text">
            Cầu thủ nổi bật </span>
    </div>
</div>
<div class="wrap-block-giaidau clearfix" style="background: #495057;">

    <ul class="wrap-list-cauthu">
        <?php if (isset($persons) && !empty($persons)) { ?>
            <?php
            $yearCurrent = date("Y");
            $html = '';

            function getPosition($name)
            {
                $listPosition = [
                    [
                        "name" => "Tiền đạo",
                        "positions" => ["ST", "CF", "LF", "RF"]
                    ],
                    [
                        "name" => "Tiền vệ",
                        "positions" => ["CAM", "CM", "CDM", "LM", "RM"]
                    ],
                    [
                        "name" => "Tiền đạo cánh",
                        "positions" => ["LW", "RW"]
                    ],
                    [
                        "name" => "Hậu vệ",
                        "positions" => ["CB", "RB", "LB", "RWB", "LWB", "SW"]
                    ],
                    [
                        "name" => "Thủ môn",
                        "positions" => ["GK"]
                    ],
                ];
                foreach ($listPosition as $positionGroup) {
                    if (in_array($name, $positionGroup['positions'])) {
                        return $positionGroup['name'];
                    }
                }

                return "";
            }

            foreach ($persons as $person) {
                $tuoi = $yearCurrent - $person['bt_year'];
                $properties = $person['properties'];

                $propertie = $properties[0]; // Giả sử properties là mảng PHP
                $club_id = $person['club_id'];
                $height = !empty($person['height']) ? $person['height'] : "";
                $weight = !empty($person['weight']) ? $person['weight'] : "";

                // Icon URL logic
                if (!empty($club_id)) {
                    $icon_url = "https://cdn.fcoplayers.com/assets/images/country/" . $club_id . ".png";
                } else {
                    $icon_url = "https://cdn.fcoplayers.com/assets/images/tournaments/" . $person['class_id'] . ".png?v=1";
                }

                // Append HTML
                $html .= '
                <li class="list-cauthu">
                    <a href="/players/' . $person['slug'] . '-mua-' . $person['tournament']->slug . '" alt="' . $person['name'] . '" class="header-list-cauthu">
                        <div class="avatar"><img src="https://cdn.fcoplayers.com/assets/images/persons/' . $person['image_url'] . '"></div>
                        <div class="right">
                            <span>
                                <strong class="name">' . $person['name'] . '</strong>
                            </span>
                            <span class="nationality">
                                <img src="https://cdn.fcoplayers.com/assets/images/country/' . $person['nation_id'] . '.png" alt="Anh" class="flag">' . $person['country_name'] . '
                            </span>
                        </div>
                    </a>
                    <div class="content">
                        <div class="width_common">
                            <span class="left">Ngày sinh</span>
                            <span class="right">' . $person['bt_day'] . '/' . $person['bt_month'] . '/' . $person['bt_year'] . '</span>
                        </div>
                        <div class="width_common">
                            <span class="left">CLB</span>
                            <img src="' . $icon_url . '" class="logo-club">
                        </div>
                        <div class="width_common">
                            <span class="left">Vị trí</span>
                            <span class="right">' . getPosition($propertie['name']) . '</span>
                        </div>
                        <div class="width_common">
                            <span class="left">Cân nặng</span>
                            <span class="right">' . $weight . ' kg</span>
                        </div>
                        <div class="width_common">
                            <span class="left">Chiều cao</span>
                            <span class="right">' . $height . ' cm</span>
                        </div>
                        <p class="view-detail">
                            <a href="/players/' . $person['slug'] . '-mua-' . $person['tournament']->slug . '">Chi tiết</a> 
                        </p>
                    </div>
                </li>
            ';
            }

            // In ra hoặc return $html tùy nhu cầu
            echo $html;
            ?>
        <?php } ?>
    </ul>
    <?php if (isset($persons) && !empty($persons)) { ?>
        <div class="box-button">
            <a href="javascript:void(0)" class="btn-load-more">Xem thêm</a>
        </div>
    <?php } ?>
    <div class="box-loader" style="display:none">
        <div class="loader"></div>
    </div>
    <?php if (isset($muathe) && $muathe == 1) { ?>
        <div class="content_page">
            <div class="box_content">
                <h1 class="title_h1">
                    <?= $title ?>
                </h1>
                <p>Mùa thẻ <?=$tournament->name?> trong FO4 quy tụ <?=$count_peson?> ngôi sao hàng đầu như  <?=$list_name_persons?>. Chỉ số tổng cao nhất là  <?= $ovr_max ?>, thấp nhất là <?= $ovr_min ?>. Các vị trí có nhiều cầu thủ nhất là <?= strtoupper( $list__3_positions)?>. Những cầu thủ tiêu biểu của mùa này gồm <?=$list_name_persons?>.</p>
                <ul>
                    <li>Số lượng cầu thủ: <?=$count_peson?></li>
                    <li>Chỉ số tổng cao nhất: <?=$ovr_max?></li>
                    <li>Các vị trí nổi bật: <?=strtoupper($list_positions)?></li>
                    <li>Cầu thủ tiêu biểu: <?=$list_name_persons?></li>
                </ul>
            </div>
        </div>
   <?php } elseif (isset($cauthu) && $cauthu == 1) {
        if ($seo['content'] != '') { ?>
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
    <?php }
    } ?>
</div>
<script>
    var country_id = <?= isset($country_id) ? $country_id : 0 ?>;
    var page = 1;
    var limit = 21;
    var search = ''
    var listPosition = [{
            name: "Tiền đạo",
            positions: ["ST", "CF", "LF", "RF"]
        },
        {
            name: "Tiền vệ",
            positions: ["CAM", "CM", "CDM", "LM", "RM"]
        },
        {
            name: "Tiền đạo cánh",
            positions: ["LW", "RW"]
        },
        {
            name: "Hậu vệ",
            positions: ["CB", "RB", "LB", "RWB", "LWB", "SW"]
        },
        {
            name: "Thủ môn",
            positions: ["GK"]
        },
    ];

    function getPosition(name) {
        for (var i = 0; i < listPosition.length; i++) {
            if (listPosition[i].positions.includes(name)) {
                return listPosition[i].name
            }
        }
        return ""
    }
    $(".btn-submit").click(function() {
        var data = new FormData($("#form-search")[0]);
        // $(".wrap-block-giaidau").html('<div class="loader"></div>')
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
    $(".btn-load-more").click(function() {
        page = page + 1
        getSearch()
    })

    function getSearch() {
        var data = new FormData();
        data.append("q", search);
        data.append("is_person", true);
        data.append("country_id", country_id);
        data.append("page", page);
        data.append("limit", limit);
        $(".box-button").hide()
        if (page == 1) {
            $(".wrap-list-cauthu").html('<div class="loader"></div>')
        } else {
            $(".box-loader").show()
        }
        $.ajax({
            url: '/api/person/search',
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            data: data,
            success: function(response) {
                var html = ''
                var persons = response.data.persons
                const d = new Date();
                let yearCurrent = d.getFullYear();

                for (var i = 0; i < persons.length; i++) {
                    var tuoi = yearCurrent - persons[i].bt_year
                    var properties = persons[i].properties
                    var propertie = properties[0]
                    var club_id = persons[i].club_id
                    var height = persons[i].height ? persons[i].height : "";
                    var weight = persons[i].weight ? persons[i].weight : "";
                    var icon_url = `/assets/images/country/` + club_id + `.png`
                    if (!club_id) {
                        icon_url = `/assets/images/tournaments/` + persons[i].class_id + `.png?v=1`
                    }
                    html += `
                        <li class="list-cauthu">
                            <a href="/players/` + persons[i].slug + `-` + persons[i].tournament.slug + `" alt="` + persons[i].name + `" class="header-list-cauthu">
                                <div class="avatar"><img src="https://cdn.fcoplayers.com/assets/images/persons/` + persons[i].image_url + `"></div>
                                <div class="right">
                                    <span>
                                    <strong class="name">` + persons[i].name + `</strong>
                                    </span>
                                    <span class="nationality">
                                    <img src="https://cdn.fcoplayers.com/assets/images/country/` + persons[i].nation_id + `.png" alt="Anh" class="flag">` + persons[i].country_name + `
                                    </span>
                                </div>
                            </a>
                            <div class="content">
                                <div class="width_common">
                                    <span class="left">Ngày sinh</span>
                                    <span class="right">` + persons[i].bt_day + `/` + persons[i].bt_month + `/` + persons[i].bt_year + `</span>
                                </div>
                                <div class="width_common">
                                    <span class="left">CLB</span>
                                    <img src="` + icon_url + `" class="logo-club">
                                </div>
                                <div class="width_common">
                                    <span class="left">Vị trí</span>
                                    <span class="right">` + getPosition(propertie.name) + `</span>
                                </div>
                                <div class="width_common">
                                    <span class="left">Cân nặng</span>
                                    <span class="right">` + weight + ` kg</span>
                                </div>
                                <div class="width_common">
                                    <span class="left">Chiều cao</span>
                                    <span class="right">` + height + ` cm</span>
                                </div>
                                <p class="view-detail">
                                    <a href="/players/` + persons[i].slug + `">Chi tiết</a> 
                                </p>
                            </div>
                        </li>
 
                    `
                }
                if (persons.length == limit) {
                    $(".box-button").show()
                }
                if (page == 1) {
                    $(".wrap-list-cauthu").html(html)
                } else {
                    $(".wrap-list-cauthu").append(html)
                    $(".box-loader").hide()
                }
            },
            error: function(xhr) {
                alert('Thất bại');
            }
        });
    }
    $(".input-search").keyup(function() {
        search = $(this).val()
        page = 1
        getSearch()
    });
</script>
<style>
    
   .content_page {
      margin-top: 30px;
     
   }
   .box_content h2,
   .box_content h2 span,
   .box_content h2 p {
      font-weight: 700 !IMPORTANT;
      font-size: 24px !important;
      line-height: 32px !important;
      color: #fff !important;
      text-align: left !important;
      margin: 12px 0 !important;
   }

   .box_content h3 span,
   .box_content h3 {
      font-size: 23px !important;
      line-height: 32px !important;
      font-weight: 600 !important;
      margin-bottom: 12px !important;
      color: #fff !important;
      text-align: left !important;
   }

   .box_content h4 span,
   .box_content h4 p,
   .box_content h4 {
      font-size: 18px !important;
      line-height: 30px !important;
      font-weight: 500 !important;
      margin-bottom: 12px !important;
      color: #fff !important;
      text-align: left !important;
   }

   .box_content h5,
   .box_content h6,
   .box_content h5 span,
   .box_content h6 span,
   .box_content h5 p,
   .box_content h6 p {
      font-weight: 500 !important;
      color: #fff !important;
      text-align: left !important;
   }

   .box_content th,
   .box_content td {
      border: none !important;
      border-bottom: 1px solid #000 !important;
      border-left: 1px solid #000 !important;
      text-align: center !important;
      padding: 10px;
   }

   .box_content table {
      width: 100% !important;
      border-spacing: 0px !important;
      border: 1px solid #000 !important;
      border-bottom: none !important;
      border-color: black !important;
   }

   .box_content th:first-child,
   .box_content td:first-child {
      border-left: none !important;
   }

   .box_content table p,
   .box_content table span {
      margin-bottom: 0 !important;
      font-size: 14px !important;
      line-height: 1.5 !important;
   }

   .box_content table th p {
      text-align: center !important;
      font-weight: 700;
   }

   .box_content a {
      font-weight: bold;
      font-size: 14px;
      color: #009cff;
   }

   .box_content p,
   .box_content span {
      margin-bottom: 10px !important;
      font-size: 14px !important;
      line-height: 1.5 !important;
      text-align: justify !important;
      white-space: unset !important;
      word-wrap: break-word;
   }

   .box_content a p,
   .box_content a span {
      color: unset !important;
   }

   .box_content ul {
      padding: 0 !important;
      padding-left: 30px !important;
      list-style: disc;
   }

   .box_content ul li {
      line-height: 1.5 !important;
      white-space: unset !important;
      margin: 0 0 10px 0 !important;
   }

   .box_content img {
      width: 100%;
      height: auto;
   }

   figcaption {
      font-size: 14px;
      text-align: center;
      font-style: italic;
      background: #ccc;
      line-height: 28px;
   }

   figure {
      margin: auto;
      width: 100%;
      margin-bottom: 10pt;
   }

   .title_h1 {
      line-height: 1.3;
      color: #fff;
      font-size: 26px;
      font-weight: 700;
      margin: 0;
      margin-bottom: 10pt;
   }

   .box_author {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 18px;
      flex-wrap: wrap;
   }

   .box_date {
      display: flex;
      align-items: center;
   }
</style>