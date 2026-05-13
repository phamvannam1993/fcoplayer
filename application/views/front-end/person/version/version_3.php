<?php

  $total_point = 0;
  $total_gk = 0;
  $attribute_values = [];
  foreach ($attributes as $attr) {
      if (isset($person->$attr) && is_numeric($person->$attr)) {
        $attribute_values[$attr] = ($person->$attr + 3);
      }
  }
  arsort($attribute_values);
  $top5 = array_slice($attribute_values, 0, 5, true);
  $namePostMax = '';
  $listPosts = [];
  $diemManh = [];
  $diemYeu = [];
  foreach($top5 as $key => $val) {
     if(empty($namePostMax)) {
      $namePostMax = $attr_names[$key].' (<strong <strong style="color:#479ce2;font-weight: 700;">'.$val.'</strong>)';
     }
     $listPosts[] = $attr_names[$key].' (<strong <strong style="color:#479ce2;font-weight: 700;">'.$val.'</strong>)';
     if(count($diemManh) < 3) {
      $diemManh[] =  $attr_names[$key].' (<strong <strong style="color:#479ce2;font-weight: 700;">'.$val.'</strong>)';
     }
  }

  asort($attribute_values);
  foreach($attribute_values as $key => $val) {;
    if(count($diemYeu) < 3) {
     $diemYeu[] = $attr_names[$key].' (<strong <strong style="color:#479ce2;font-weight: 700;">'.$val.'</strong>)';
    }
 }
?>
<section class="player-description" aria-labelledby="description-title">
    <div class="container">
      <div class="description-content">
        <h2 id="description-title" class="sr-only">Mô tả cầu thủ <?= $person->name ?></h2>
        <div class="description-text">
          <p>Bộ dữ liệu FO4 của <?= $person->name ?> ở mùa <?= $tournament->short_name ?> được tổng hợp từ toàn bộ hệ thống chỉ số trong game, với các chỉ số nổi bật: <?=implode(', ', $listPosts);?>, giúp định hình phong cách thi đấu của phiên bản mùa thẻ <?= $tournament->short_name ?> này.</p>
          <p>Trang phân tích bao gồm: chỉ số cơ bản, vị trí cầu thủ, chỉ số ẩn, toàn bộ những mùa thẻ mà <?= $person->name ?> có mặt trong FO4. cùng lịch sử câu lạc bộ mà <?= $person->name ?> tham gia.</p>
          <p>Ở mùa <?= $tournament->short_name ?>, <?=$namePostMax?> là giá trị nổi bật nhất, tạo lợi thế rõ rệt trong gameplay. Ngược lại, <?=$diemYeu[0]?> là hạn chế của thẻ này, cần được cân đối khi build team hoặc thay đổi sơ đồ để che khuyết điểm.</p>
        </div>
      </div>
    </div>
  </section>