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
     $listPosts[] =  $attr_names[$key].' (<strong <strong style="color:#479ce2;font-weight: 700;">'.$val.'</strong>)';
     if(count($diemManh) < 3) {
      $diemManh[] =  $attr_names[$key].' (<strong <strong style="color:#479ce2;font-weight: 700;">'.$val.'</strong>)';
     }
  }

  asort($attribute_values);
  foreach($attribute_values as $key => $val) {;
    if(count($diemYeu) < 3) {
     $diemYeu[] =  $attr_names[$key].' (<strong <strong style="color:#479ce2;font-weight: 700;">'.$val.'</strong>)';
    }
 }
?>
<section class="player-description" aria-labelledby="description-title">
    <div class="container">
      <div class="description-content">
        <h2 id="description-title" class="sr-only">Mô tả cầu thủ <?= $person->name ?></h2>
        <div class="description-text">
          <p>Dữ liệu của <?= $person->name ?> mùa thẻ <?= $tournament->short_name ?>  bao gồm toàn bộ chỉ số FO4, với nhóm chỉ số nổi bật thuộc về: <?=implode(', ', $listPosts);?> dựa trên các giá trị cao nhất như <?=$namePostMax?>. Bộ dữ liệu hiển thị đầy đủ các chỉ số cơ bản, chỉ số ẩn, vị trí phù hợp, và danh sách các mùa thẻ mà cầu thủ này xuất hiện trong game, cùng với lịch sử câu lạc bộ mà {tên cầu thủ} tham gia.</p>
          <p>Trong bộ chỉ số, <?=$namePostMax?> là giá trị nổi bật nhất, trong khi <?=$diemYeu[0]?> là chỉ số thấp nhất của <?= $person->name ?> ở mùa thẻ <?= $person->short_name ?>. Chênh lệch giữa các nhóm chỉ số giúp xác định profile dữ liệu của cầu thủ cho mục đích so sánh và tra cứu.</p>
        </div>
      </div>
    </div>
  </section>
  <style>
    .description-text p strong {
      color: #b5974f;
      font-weight: bold;
    }
  </style>