 <?php
    $position = $person->position;
    $propertie = $person->properties[0];
    $general_stats = json_decode($person_info->general_stats, true);
    $clb_infos = json_decode($person->clb_infos, true);
    $positions = [
        'ST' => 'Tiền đạo cắm',
        'CF' => 'Hộ công',
        'LW' => 'Tiền đạo cánh trái',
        'RW' => 'Tiền đạo cánh phải',
        'LF' => 'Tiền đạo lệch trái',
        'RF' => 'Tiền đạo lệch phải',
        'CAM' => 'Tiền vệ tấn công',
        'LM' => 'Tiền vệ trái',
        'RM' => 'Tiền vệ phải',
        'CM' => 'Tiền vệ trung tâm',
        'CDM' => 'Tiền vệ phòng ngự',
        'LWB' => 'Hậu vệ cánh trái (tấn công)',
        'RWB' => 'Hậu vệ cánh phải (tấn công)',
        'LB' => 'Hậu vệ trái',
        'RB' => 'Hậu vệ phải',
        'CB' => 'Trung vệ',
        'GK' => 'Thủ môn',
        'SW' => 'Trung vệ quét',
        'CBM' => 'Trung vệ quét (tấn công)',
        'CBR' => 'Trung vệ phải (phòng ngự)',
        'CBL' => 'Trung vệ trái (phòng ngự)'

    ];
    $attributes = ['sprintspeed', 'acceleration', 'finishing', 'shotpower', 'longshots', 'positioning', 'volleys', 'penalties', 'shortpassing', 'vision', 'crossing', 'longpassing', 'freekickaccuracy', 'curve', 'dribbling', 'ballcontrol', 'agility', 'balance', 'reactions', 'marking', 'standingtackle', 'interceptions', 'headingaccuracy', 'slidingtackle', 'strength', 'stamina', 'aggression', 'jumping', 'composure', 'gkdiving', 'gkhandling', 'gkkicking', 'gkreflexes', 'gkpositioning'];
    $total_point = 0;
    $total_gk = 0;
    $attribute_values = [];
    foreach ($attributes as $attr) {
        if (isset($person_info->$attr) && is_numeric($person_info->$attr)) {
            $total_point += ($person_info->$attr + 3);
            if ($attr == 'gkdiving' || $attr == 'gkhandling' || $attr == 'gkkicking' || $attr == 'gkreflexes' || $attr == 'gkpositioning') {
                $total_gk += ($person_info->$attr + 3);
            }
            $attribute_values[$attr] = ($person_info->$attr + 3);
        }
    }
    foreach ($general_stats as $key => $value) {
        if ($key == 1443 || $key == 1444 || $key == 1445 || $key == 1446 || $key == 1447 || $key == 1448) {
            $total_point += $value + 3;
        }
    }
    arsort($attribute_values);
    $top3 = array_slice($attribute_values, 0, 3, true);
    $attr_names = [
        'sprintspeed' => 'Tốc độ',
        'acceleration' => 'Tăng tốc',
        'finishing' => 'Dứt điểm',
        'shotpower' => 'Lực sút',
        'longshots' => 'Sút xa',
        'positioning' => 'Chọn vị trí',
        'volleys' => 'Vô lê',
        'penalties' => 'Penalty',
        'shortpassing' => 'Chuyền ngắn',
        'vision' => 'Tầm nhìn',
        'crossing' => 'Tạt bóng',
        'longpassing' => 'Chuyền dài',
        'freekickaccuracy' => 'Đá phạt',
        'curve' => 'Sút xoáy',
        'dribbling' => 'Rê bóng',
        'ballcontrol' => 'Giữ bóng',
        'agility' => 'Khéo léo',
        'balance' => 'Thăng bằng',
        'reactions' => 'Phản ứng',
        'marking' => 'Kèm người',
        'standingtackle' => 'Lấy bóng',
        'interceptions' => 'Cắt bóng',
        'headingaccuracy' => 'Đánh đầu',
        'slidingtackle' => 'Xoạc bóng',
        'strength' => 'Sức mạnh',
        'stamina' => 'Thể lực',
        'aggression' => 'Quyết đoán',
        'jumping' => 'Nhảy',
        'composure' => 'Bình tĩnh',
        'gkdiving' => 'TM đổ người',
        'gkhandling' => 'TM bắt bóng',
        'gkkicking' => 'TM phát bóng',
        'gkreflexes' => 'TM phản xạ',
        'gkpositioning' => 'TM chọn vị trí'
    ];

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

 <div class="body_width">

     <div class="left_content ">

         <div class=" bg_content">
             <div class="p-card">
                 <img src="<?= $tournament->card ? 'https://cdn.fcoplayers.com'.$tournament->card : '/assets/images/icontm.png' ?>" width="210" height="336" class="img-fluid card-bg">
                 <img src="https://cdn.fcoplayers.com/assets/images/persons/<?= $person->person_id ?>.png" width="128" height="128" class="p-thumb">
                 <div class="fom-pos">
                     <div o-val="<?= $position[$propertie["slug"]] + 3 ?>" class="val fo-numb h5 mb-0"><?= $position[$propertie["slug"]] + 3 ?></div>
                     <div class="name"><?= $propertie["name"] ?></div>
                     <img src="https://cdn.fcoplayers.com/assets/images/persons/<?= $person->person_id ?>.png" class="img-fluid">
                 </div>
                 <div class="fom-pay">
                     <div class="fom-name font-weight-bold text-nowrap d-flex align-items-center justify-content-center">
                         <img src="https://cdn.fcoplayers.com/assets/images/tournaments/<?= $person->class_id ?>.png">

                     </div>
                     <div class="position-relative d-flex justify-content-center align-items-center">
                         <img src="/assets/images/ico_pay.png">
                         <div class="position-absolute" style="color: #000;    font-size: 11px;"><?= $person->pay; ?></div>
                     </div>
                 </div>
                 <div class="dropdown form-level">
                     <button type="button" data-toggle="dropdown" class="btn btn-sm btn-dark dropdown-toggle p-0 rounded-0 fo-level lv-1">1</button>
                     <ul class="text-center dropdown-menu p-0 rounded-0 fs-6" style="width: 32px; min-width: 0px; position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(1px, 24px, 0px);">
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
                 <img src="<?= $tournament->card_big ? $tournament->card_big : '/client/img/card/icontm_big.png' ?>" class="rounded-circle img-fluid position-absolute icon">
             </div>
             <p class="name_person"><?= $person->name ?></p>
             <div class="des_person">
                 <img src="https://cdn.fcoplayers.com/assets/images/tournaments/<?= $person->class_id ?>.png" class="mr-1">
                 <?php foreach ($person->properties as $proper) { ?>
                     <span class="pos_person"><?= $proper["name"] ?></span>
                     <span class="lv_person"><?= $position[$proper["slug"]] + 3 ?></span>
                 <?php } ?>
             </div>
             <div class="data_person">
                 <div class="level_person d-flex justify-content-between align-items-center">
                     <span>Level:</span>
                     <div class="dropdown form-level">
                         <button type="button" data-toggle="dropdown" class="btn btn-sm btn-dark dropdown-toggle p-0 rounded-0 fo-level lv-1" style="width:30px">1</button>
                         <ul class="text-center dropdown-menu p-0 rounded-0 fs-6" style="width: 32px; min-width: 0px; position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(1px, 24px, 0px);display:none">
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
                 </div>
                 <div class="data_nav d-flex justify-content-between align-items-center">
                     <span>Ngày sinh:</span>
                     <span><?= $person->bt_day ?>.<?= $person->bt_month ?>.<?= $person->bt_year ?></span>
                 </div>
                 <div class="data_nav d-flex justify-content-between align-items-center">
                     <span>Đất nước:</span>
                     <span><?= $country->name ?></span>
                 </div>
                 <div class="data_nav d-flex justify-content-between align-items-center">
                     <span>Vị trí</span>
                     <span>Tiền đạo</span>
                 </div>
                 <div class="data_nav d-flex justify-content-between align-items-center">
                     <span>Cân nặng:</span>
                     <span><?= $person_info->weight ?>kg</span>
                 </div>
                 <div class="data_nav d-flex justify-content-between align-items-center">
                     <span>Chiều cao:</span>
                     <span><?= $person_info->height ?>cm</span>
                 </div>
                 <div class="data_nav d-flex justify-content-between align-items-center">
                     <span>Thể hình</span>
                     <span><?= $person_info->build ?></span>
                 </div>
                 <div class="data_nav d-flex justify-content-between align-items-center">
                     <span>Danh tiếng</span>
                     <span><?= $person_info->fame ?></span>
                 </div>
             </div>
         </div>
     </div>
     <div class="right_content ">
         <div class="third_box  ">
             <div class="title_second">
                 <h1 class="p_title bg_content active"><?= $title ?></h1>
             </div>
             <div class=" bg_content" style="    padding-bottom: 0;">
                <div class="re_cnt">
                 <div class="des_box">
                     <?php $y_last = explode('~', $clb_infos[0]['year']);
                        $y_first = explode('~', $clb_infos[count($clb_infos) - 1]['year']);
                        $clb_last = $clb_infos[0]['clb'];
                        $clb_first = $clb_infos[count($clb_infos) - 1]['clb'] ?>
                     <p><?= $person->name ?> FO4 mang quốc tịch <?= $country->name ?>, sinh ngày <?= $person->bt_day ?>-<?= $person->bt_month ?>-<?= $person->bt_year ?>, cao <?= $person_info->height ?>, nặng <?= $person_info->weight ?>. <?= $person->name ?> mùa <?= $tournament->name ?> sở hữu tổng chỉ số <strong style="color:#479ce2;font-weight: 700;"><?= $total_point ?></strong> với các điểm mạnh <?php $tam = 1; foreach ($top3 as $key => $val) { ++$tam; echo $attr_names[$key] . ' (<strong style="color:#479ce2;font-weight: 700;">' . $val . '</strong>)' . (($tam == 3) ? ', và ' : ', ');} ?>. Vị trí phù hợp nhất của <?= $person->name ?>: <strong style="color:#42d99e;font-weight: 700;"><?= $propertie["name"] ?></strong>. <?= $person->name ?> FCO mùa <?= $tournament->short_name ?> có các chỉ số ẩn <?php foreach ($traitPersons as $key => $traitPer) {if ($key < 3) {echo (($key == 0) ? '' : (($key == 2) ? ', và ' : ', ')) . $traitPer["trait"]->name; }} ?>. <?= $person->name ?> FCO góp mặt trong <strong style="color:#479ce2;font-weight: 700;"><?= count($listPerson) ?></strong> mùa thẻ, nổi bật nhất là <?php foreach ($listPerson as $key => $pesionItem) {if ($key < 3) {echo (($key == 0) ? '' : (($key == 2) ? ', và ' : ', ')) . $pesionItem["tournament"]->name; } } ?>. <?= $person->name ?> đã tham gia <strong style="color:#479ce2;font-weight: 700;"><?= count($clb_infos) ?></strong> CLB, gần nhất là <?= $clb_last ?>.</p>
                    <ul>
                        <li><strong>Thông tin cơ bản</strong>: <?= $person->name ?> sinh ngày <?= $person->bt_day ?>-<?= $person->bt_month ?>-<?= $person->bt_year ?>, quốc tịch <?= $country->name ?>, cao <?= $person_info->height ?>cm và nặng <?= $person_info->weight ?>kg. Trong game FO4, anh được xếp thể hình <?php if ($person_info->height > 180) { ?>cao lớn<?php } elseif ($person_info->height >= 160 && $person_info->height <= 180) { ?>nhỏ gọn<?php } else { ?>khiêm tốn<?php } ?> với mức danh tiếng <?= $person_info->fame ?>.</li>
                        <li><strong>Chỉ số nổi bật</strong>: Trong mùa <?= $tournament->name ?> FO4,<?= $person->name ?> sở hữu <?php $tam = 1; foreach ($top3 as $key => $val) {++$tam;echo $attr_names[$key] . ' (<strong style="color:#479ce2;font-weight: 700;">' . $val . '</strong>)' . (($tam == 3) ? ', và ' : ', ');  } ?>, cùng tổng chỉ số <strong style="color:#479ce2;font-weight: 700;"><?= $total_point ?></strong>. Đây là các chỉ số nền tảng tạo nên lối chơi đặc trưng trong FO4.</li>
                        <li><strong>Vị trí thi đấu</strong>: <?= $person->name ?> mùa <?= $tournament->name ?> chơi hiệu quả nhất ở vị trí <?= $positions[$propertie["name"]] ?>, khá tròn vai khi đá <strong style="color: #42d99e;font-weight: 700;"><?= strtoupper($second_max_item['class'][1] . ', ' . $max_item['class'][1]) ?></strong>, nhưng kém hiệu quả ở <strong style="color: #42d99e;font-weight: 700;"><?= strtoupper($second_min_item['class'][1] . ', ' . $min_item['class'][1]) ?></strong>.</li>
                        <li><strong>Chỉ số ẩn</strong>: <?= $person->name ?> FCO mùa <?= $tournament->name ?> có các chỉ số ẩn quan trọng như <?php foreach ($traitPersons as $key => $traitPer) { if ($key < 3) { echo(($key == 0) ? '' : (($key == 2) ? ', và ' : ', ')) . $traitPer["trait"]->name; }} ?>, giúp gia tăng hiệu quả trong các tình huống cụ thể.</li>
                        <li><strong>Mùa thẻ FO4</strong>: <?= $person->name ?> góp mặt trong <strong style="color:#479ce2;font-weight: 700;"><?= count($listPerson) ?></strong> mùa thẻ khác nhau, nổi bật nhất là <?= $listPerson[0]['tournament']->name ?>, thường được cộng đồng đánh giá cao về hiệu suất.</li>
                        <li><strong>CLB & sự nghiệp</strong>: Trong FCO,<?= $person->name ?> từng khoác áo <strong style="color:#479ce2;font-weight: 700;"><?= count($clb_infos) ?></strong> CLB, gần nhất là <?= $clb_last ?>. Đây là một phần lịch sử được tái hiện trong FCO.</li>
                    </ul>
                 </div>
                    <div class="fade show"></div>
                    <p class="btn_load" style="rotate: -90deg;">⟪</p></div>
             </div>
         <div class="third_box mt-3">
             <div class="title_second">
                 <h2 class="p_title bg_content active">Chỉ số cầu thủ <?= $person->name ?> FO4 ấn tượng</h2>
             </div>
             <div class=" bg_content" style="
    border-bottom: 1px solid #000;
    margin-bottom:0px;">
                <div class="re_cnt">
                 <div class="fisrt_box">
                     <?php foreach ($general_stats as $key => $value) { ?>
                         <?php if ($key == 1443) { ?>
                             <div class="this_index">
                                 <div class="title_index">
                                     <p class="text_index">TỐC ĐỘ</p>
                                     <p class="num_index"><?= $value + 3 ?></p>
                                 </div>
                                 <div class="ratio_bar">
                                     <div o-val="<?= $value + 3 ?>" class="ratio_bar_in fo-numb val" style="width: 80%;"></div>
                                 </div>
                             </div>
                         <?php } ?>
                         <?php if ($key == 1444) { ?>
                             <div class="this_index">
                                 <div class="title_index">
                                     <p class="text_index">SÚT</p>
                                     <p class="num_index"><?= $value + 3 ?></p>
                                 </div>
                                 <div class="ratio_bar">
                                     <div o-val="<?= $value + 3 ?>" class="ratio_bar_in fo-numb val" style="width: 80%;"></div>
                                 </div>
                             </div>
                         <?php } ?>
                         <?php if ($key == 1445) { ?>
                             <div class="this_index">
                                 <div class="title_index">
                                     <p class="text_index">CHUYỀN BÓNG</p>
                                     <p class="num_index"><?= $value + 3 ?></p>
                                 </div>
                                 <div class="ratio_bar">
                                     <div o-val="<?= $value + 3 ?>" class="ratio_bar_in fo-numb val" style="width: 80%;"></div>
                                 </div>
                             </div>
                         <?php } ?>
                         <?php if ($key == 1446) { ?>
                             <div class="this_index">
                                 <div class="title_index">
                                     <p class="text_index">RÊ BÓNG</p>
                                     <p class="num_index"><?= $value + 3 ?></p>
                                 </div>
                                 <div class="ratio_bar">
                                     <div o-val="<?= $value + 3 ?>" class="ratio_bar_in fo-numb val" style="width: 80%;"></div>
                                 </div>
                             </div>
                         <?php } ?>
                         <?php if ($key == 1447) { ?>
                             <div class="this_index">
                                 <div class="title_index">
                                     <p class="text_index">PHÒNG THỦ</p>
                                     <p class="num_index"><?= $value + 3 ?></p>
                                 </div>
                                 <div class="ratio_bar">
                                     <div o-val="<?= $value + 3 ?>" class="ratio_bar_in fo-numb val" style="width: 80%;"></div>
                                 </div>
                             </div>
                         <?php } ?>
                         <?php if ($key == 1448) { ?>
                             <div class="this_index">
                                 <div class="title_index">
                                     <p class="text_index">THỂ CHẤT</p>
                                     <p class="num_index"><?= $value + 3 ?></p>
                                 </div>
                                 <div class="ratio_bar">
                                     <div o-val="<?= $value + 3 ?>" class="ratio_bar_in fo-numb val" style="width: 80%;"></div>
                                 </div>
                             </div>
                         <?php } ?>
                     <?php } ?>
                 </div>
             </div>
                 
                 
             </div>
             <div class=" bg_content">
                
                 <div class=" data_second  d-flex flex-wrap">
                        
                             <div data-pos=",st,rw,lw,cf,cam,rm,lm,rwb,lwb,rb,lb,cb,sw," class="title_index">
                                 <div class="text_index">Tốc độ</div>
                                 <div o-val="<?= $person_info->sprintspeed + 3 ?>" class="num_index fo-numb"><?= $person_info->sprintspeed + 3 ?></div>
                             </div>
                             <div data-pos=",st,rw,lw,cf,cam,rm,lm,rwb,lwb,rb,lb," class="title_index">
                                 <div class="text_index">Tăng tốc</div>
                                 <div o-val="<?= $person_info->acceleration + 3 ?>" class="num_index fo-numb"><?= $person_info->acceleration + 3 ?></div>
                             </div>
                             <div data-pos=",st,rw,lw,cf,cam,rm,lm,cm," class="title_index">
                                 <div class="text_index">Dứt điểm</div>
                                 <div o-val="<?= $person_info->finishing + 3 ?>" class="num_index fo-numb"><?= $person_info->finishing + 3 ?></div>
                             </div>
                             <div data-pos=",st,cf," class="title_index">
                                 <div class="text_index">Lực sút</div>
                                 <div o-val="<?= $person_info->shotpower + 3 ?>" class="num_index fo-numb"><?= $person_info->shotpower + 3 ?></div>
                             </div>
                             <div data-pos=",st,rw,lw,cf,cam,cm," class="title_index">
                                 <div class="text_index">Sút xa</div>
                                 <div o-val="<?= $person_info->longshots + 3 ?>" class="num_index fo-numb""><?= $person_info->longshots + 3 ?></div>
                             </div>
                             <div data-pos=",st,rw,lw,cf,cam,rm,lm,cm," class="title_index">
                                 <div class="text_index">Chọn vị trí</div>
                                 <div o-val="<?= $person_info->positioning + 3 ?>" class="num_index fo-numb"><?= $person_info->positioning + 3 ?></div>
                             </div>
                             <div data-pos=",st," class="title_index">
                                 <div class="text_index">Vô lê</div>
                                 <div o-val="<?= $person_info->volleys + 3 ?>" class="num_index fo-numb"><?= $person_info->volleys + 3 ?></div>
                             </div>
                             <div data-pos=",st,rw,lw,cf,cam,rm,lm,cm," class="title_index">
                                 <div class="text_index">Penalty</div>
                                 <div o-val="<?= $person_info->penalties + 3 ?>" class="num_index fo-numb"><?= $person_info->penalties + 3 ?></div>
                             </div>
                             <div data-pos=",st,cf,rb,lb,cb,sw," class="title_index">
                                 <div class="text_index">Đánh đầu</div>
                                 <div o-val="<?= $person_info->headingaccuracy + 3 ?>" class="num_index fo-numb"><?= $person_info->headingaccuracy + 3 ?></div>
                             </div>
                             <div data-pos=",st,rw,lw,cf,cam,rm,lm,cm,cdm,rwb,lwb,rb,lb,cb,sw," class="title_index">
                                 <div class="text_index">Chuyền ngắn</div>
                                 <div o-val="<?= $person_info->shortpassing + 3 ?>" class="num_index fo-numb"><?= $person_info->shortpassing + 3 ?></div>
                             </div>
                             <div data-pos=",rw,lw,cf,cam,rm,lm,cm,cdm," class="title_index">
                                 <div class="text_index">Tầm nhìn</div>
                                 <div o-val="<?= $person_info->vision + 3 ?>" class="num_index fo-numb"><?= $person_info->vision + 3 ?></div>
                             </div>
                             <div data-pos=",rw,lw,rm,lm,rwb,lwb,rb,lb," class="title_index">
                                 <div class="text_index">Tạt bóng</div>
                                 <div o-val="<?= $person_info->crossing + 3 ?>" class="num_index fo-numb"><?= $person_info->crossing + 3 ?></div>
                             </div>
                             <div data-pos=",cam,rm,lm,cm,cdm," class="title_index">
                                 <div class="text_index">Chuyền dài</div>
                                 <div o-val="<?= $person_info->longpassing + 3 ?>" class="num_index fo-numb"><?= $person_info->longpassing + 3 ?></div>
                             </div>
                             <div data-pos=",st,rw,lw,cf,cam,rm,lm,cm,cdm,rwb,lwb,rb,lb,cb,sw," class="title_index">
                                 <div class="text_index">Đá phạt</div>
                                 <div o-val="<?= $person_info->freekickaccuracy + 3 ?>" class="num_index fo-numb"><?= $person_info->freekickaccuracy + 3 ?></div>
                             </div>
                             <div data-pos=",st,rw,lw,cf,cam,rm,lm,cm,cdm,rwb,lwb,rb,lb,cb,sw," class="title_index">
                                 <div class="text_index">Sút xoáy</div>
                                 <div o-val="<?= $person_info->curve + 3 ?>" class="num_index fo-numb"><?= $person_info->curve + 3 ?></div>
                             </div>
                             <div data-pos=",st,rw,lw,cf,cam,rm,lm,cm,rwb,lwb," class="title_index">
                                 <div class="text_index">Rê bóng</div>
                                 <div o-val="<?= $person_info->dribbling + 3 ?>" class="num_index fo-numb"><?= $person_info->dribbling + 3 ?></div>
                             </div>
                             <div data-pos=",st,rw,lw,cf,cam,rm,lm,cm,cdm,rwb,lwb,rb,lb,cb,sw," class="title_index">
                                 <div class="text_index">Giữ bóng</div>
                                 <div o-val="<?= $person_info->ballcontrol + 3 ?>" class="num_index fo-numb"><?= $person_info->ballcontrol + 3 ?></div>
                             </div>
                             <div data-pos=",rw,lw,cam," class="title_index">
                                 <div class="text_index">Khéo léo</div>
                                 <div o-val="<?= $person_info->agility + 3 ?>" class="num_index fo-numb"><?= $person_info->agility + 3 ?></div>
                             </div>
                             <div data-pos=",," class="title_index">
                                 <div class="text_index">Thăng bằng</div>
                                 <div o-val="<?= $person_info->balance + 3 ?>" class="num_index fo-numb"><?= $person_info->balance + 3 ?></div>
                             </div>
                             <div data-pos=",st,rw,lw,cf,cam,rm,lm,cm,cdm,rwb,lwb,rb,lb,cb,sw,gk," class="title_index">
                                 <div class="text_index">Phản ứng</div>
                                 <div o-val="<?= $person_info->reactions + 3 ?>" class="num_index fo-numb"><?= $person_info->reactions + 3 ?></div>
                             </div>
                             <div data-pos=",st,cdm,cb,sw," class="title_index">
                                 <div class="text_index">Sức mạnh</div>
                                 <div o-val="<?= $person_info->strength + 3 ?>" class="num_index fo-numb"><?= $person_info->strength + 3 ?></div>
                             </div>
                             <div data-pos=",rm,lm,cm,cdm,rwb,lwb,rb,lb," class="title_index">
                                 <div class="text_index">Thể lực</div>
                                 <div o-val="<?= $person_info->stamina + 3 ?>" class="num_index fo-numb"><?= $person_info->stamina + 3 ?></div>
                             </div>
                             <div data-pos=",cdm,cb,sw," class="title_index">
                                 <div class="text_index">Quyết đoán</div>
                                 <div o-val="<?= $person_info->aggression + 3 ?>" class="num_index fo-numb"><?= $person_info->aggression + 3 ?></div>
                             </div>
                             <div data-pos=",cb,sw," class="title_index">
                                 <div class="text_index">Nhảy</div>
                                 <div o-val="<?= $person_info->jumping + 3 ?>" class="num_index fo-numb"><?= $person_info->jumping + 3 ?></div>
                             </div>
                             <div data-pos=",," class="title_index">
                                 <div class="text_index">Bình tĩnh</div>
                                 <div o-val="<?= $person_info->composure + 3 ?>" class="num_index fo-numb"><?= $person_info->composure + 3 ?></div>
                             </div>
                             <div data-pos=",cdm,rwb,lwb,rb,lb,cb,sw," class="title_index">
                                 <div class="text_index">Kèm người</div>
                                 <div o-val="<?= $person_info->marking + 3 ?>" class="num_index fo-numb"><?= $person_info->marking + 3 ?></div>
                             </div>
                             <div data-pos=",cm,cdm,rwb,lwb,rb,lb,cb,sw," class="title_index">
                                 <div class="text_index">Lấy bóng</div>
                                 <div o-val="<?= $person_info->standingtackle + 3 ?>" class="num_index fo-numb"><?= $person_info->standingtackle + 3 ?></div>
                             </div>
                             <div data-pos=",cm,cdm,rwb,lwb,rb,lb,cb,sw," class="title_index">
                                 <div class="text_index">Cắt bóng</div>
                                 <div o-val="<?= $person_info->interceptions + 3 ?>" class="num_index fo-numb"><?= $person_info->interceptions + 3 ?></div>
                             </div>
                             <div data-pos=",cdm,rwb,lwb,rb,lb,cb,sw," class="title_index">
                                 <div class="text_index">Xoạc bóng</div>
                                 <div o-val="<?= $person_info->slidingtackle + 3 ?>" class="num_index fo-numb"><?= $person_info->slidingtackle + 3 ?></div>
                             </div>
                             <div data-pos=",gk," class="title_index">
                                 <div class="text_index">TM đổ người</div>
                                 <div o-val="<?= $person_info->gkdiving + 3 ?>" class="num_index fo-numb"><?= $person_info->gkdiving + 3 ?></div>
                             </div>
                             <div data-pos=",gk," class="title_index">
                                 <div class="text_index">TM bắt bóng</div>
                                 <div o-val="<?= $person_info->gkhandling + 3 ?>" class="num_index fo-numb"><?= $person_info->gkhandling + 3 ?></div>
                             </div>
                             <div data-pos=",gk," class="title_index">
                                 <div class="text_index">TM phát bóng</div>
                                 <div o-val="<?= $person_info->gkkicking + 3 ?>" class="num_index fo-numb"><?= $person_info->gkkicking + 3 ?></div>
                             </div>
                             <div data-pos=",gk," class="title_index">
                                 <div class="text_index">TM phản xạ</div>
                                 <div o-val="<?= $person_info->gkreflexes + 3 ?>" class="num_index fo-numb"><?= $person_info->gkreflexes + 3 ?></div>
                             </div>
                             <div data-pos=",gk," class="title_index">
                                 <div class="text_index">TM chọn vị trí</div>
                                 <div o-val="<?= $person_info->gkpositioning + 3 ?>" class="num_index fo-numb"><?= $person_info->gkpositioning + 3 ?></div>
                             </div>
                     <div class="title_index data_second_all">
                         <p class="text_index">Chỉ số tổng</p>
                         <p class="total-point">0</p>
                     </div>
                 </div>
                 
             </div>
         </div>
         <div class="third_box  mt-3">
             <div class="title_second">
                 <h2 class="p_title bg_content active">Vị trí phù hợp cho cầu thủ <?= $person->name ?> FO4</h2>
             </div>
             <div class="data_thỉd  bg_content">

                 <div class="ovr_set position-relative">
                     <img src="/assets/images/bg_position.png" width="420" height="256" class="img-fluid">
                     <?php
                        foreach ($position_items as $pitem) {?>
                         <div o-val="<?= $pitem["text"] ?>" class="<?= $pitem["class"] ?> fo-numb"><?= $pitem["text"] ?></div>
                     <?php } ?>
                 </div>
              
             </div>
         </div>
         <div class="third_box  mt-3">
             <div class="title_second">
                 <h2 class="p_title bg_content active">Chỉ số ẩn của <?= $person->name ?> - <?= $person->name ?> FC Online</h2>
             </div>
             <div class="data_4th bg_content">
                 <div class="des_box " style="    border-bottom: 1px solid #000;"><?php if ($traitPersons != null) { ?> <p><?= $person->name ?> FCO mùa <?= $tournament->name ?> sở hữu các chỉ số ẩn: <?php foreach ($traitPersons as $key=> $traitPer) {echo ($key == 0) ? '' : (($key == count($traitPersons) - 1) ? ' và ' : ', '); echo $traitPer["trait"]->name;} ?></p>
                  <?php }?>
                 </div>
                 <div class="tooltip-container">
                     <?php foreach ($traitPersons as $traitPer) { ?>
                         <div class="d-inline-block mb-1" style="width: 40px;">
                             <img src="<?= $traitPer["trait"]->icon ?>" alt="<?= $traitPer["trait"]->name ?>" title="" data-toggle="tooltip" class="img-fluid" data-original-title="<?= $traitPer["trait"]->name ?>">
                         </div>
                     <?php } ?>
                 </div>
                
             </div>
         </div>
         <div class="third_box  mt-3">
             <div class="title_second">
                 <h2 class="p_title bg_content active">Mùa thẻ cầu thủ <?= $person->name ?> FO4 được đánh giá hiệu quả nhất?</h2>
             </div>
             <div class="data_third bg_content ">
                 <p class="des_box"><?= $person->name ?> FCO mùa <?= $listPerson[0]['tournament']->name ?> được đánh giá là hiệu quả nhất, ngoài ra <?= $person->name ?> trong FO4 còn tham gia các mùa thẻ:  <?php foreach ($listPerson as $pesionItem) {echo $pesionItem["tournament"]->name . ', '; } ?></p>
                 <div class="classwrap"><a title="ICON The Moment" href="javascript:void(0)" class="foinputcheck"><b>
                             <!-- <img alt="icontm" src="/assets/images/tournaments/class1764.jpg?" class="img-fluid"></b></a> -->
                             <?php foreach ($listPerson as $pesionItem) { ?>
                                 <a title="<?= $pesionItem["tournament"]->icon ?>" href="/players/<?= $pesionItem['slug'] ?>-mua-<?= $pesionItem['tournament']->slug ?>.html" class="foinputcheck <?= $person->person_id == $pesionItem['person_id'] ? 'active' : '' ?>">
                                     <img src="<?= isset($pesionItem["tournament"]) ? "/" . $pesionItem["tournament"]->icon : "" ?>" class="img-fluid" data-toggle="tooltip" alt="<?= $pesionItem["tournament"]->name ?>">
                                 </a>
                             <?php } ?>
                 </div>
             </div>
         </div>
         <div class="third_box  mt-3">
             <div class="title_second">
                 <h2 class="p_title bg_content active">Các CLB <?= $person->name ?> FO4 đã từng thi đấu</h2>
             </div>
             <div class="data_third bg_content " style="padding: 0;">
                 <table class="table_4th w-full  border-collapse ">
                     <thead>
                         <tr class="bg_thead text-white">
                             <th class="text-center py-3 px-4">Năm</th>
                             <th class="text-center py-3 px-4">CLB</th>
                             <th class="text-center py-3 px-4">Cho mượn</th>
                         </tr>
                     </thead>
                     <tbody class="text-white">
                         <?php foreach ($clb_infos as $clb_info) { ?>
                             <tr class="border-t bg_tbody">
                                 <td class="text-center py-3 px-4"><?= $clb_info["year"] ?></td>
                                 <td class="text-center py-3 px-4">
                                     <?php if (!empty($clb_info["img_url"])) { ?>
                                         <img src="<?= $clb_info["img_url"] ?>" class="img-fluid me-1" style="width: 20px;">
                                     <?php } ?>
                                     <span><?= $clb_info["clb"] ?></span>
                                 </td>
                                 <td class="ext-center py-3 px-4"></td>
                             </tr>
                         <?php } ?>
                     </tbody>
                 </table>
             </div>
         </div>

     </div>
 </div>