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
      $namePostMax = $attr_names[$key].' (<strong style="color:#479ce2;font-weight: 700;">'.$val.'</strong>)';
     }
     $listPosts[] = $attr_names[$key].' (<strong style="color:#479ce2;font-weight: 700;">'.$val.'</strong>)';
     if(count($diemManh) < 3) {
      $diemManh[] = $attr_names[$key].' (<strong style="color:#479ce2;font-weight: 700;">'.$val.'</strong>)';
     }
  }

  asort($attribute_values);
  foreach($attribute_values as $key => $val) {;
    if(count($diemYeu) < 3) {
     $diemYeu[] =  $attr_names[$key].' (<strong style="color:#479ce2;font-weight: 700;">'.$val.'</strong>)';
    }
 }
?>
<section class="player-description" aria-labelledby="description-title">
    <div class="container">
      <div class="description-content">
        <h2 id="description-title" class="sr-only">Mô tả cầu thủ <?= $person->name ?></h2>
        <div class="description-text">
          <p><?= $person->name ?> mùa <?= $tournament->short_name ?> là một trong những cầu thủ được dùng nhiều nhất ở vị trí <?=$namePostMax?> trong FO4. Mùa <?= $tournament->short_name ?> của <?= $person->name ?> nổi bật với bộ chỉ số thiên về: <?=implode(', ', $listPosts);?>. Bộ dữ liệu cầu thủ bao gồm chỉ số cơ bản, vị trí phù hợp, chỉ số ẩn, các mùa thẻ khác mà <?= $person->name ?> tham gia, và lịch sử câu lạc bộ của cầu thủ <?= $person->name ?>.</p>
          <ul class="custom-list">
            <li><strong>Điểm mạnh của <?= $person->name ?>:</strong> <?=implode(', ', $diemManh);?></li>
            <li><strong>Điểm yếu của <?= $person->name ?>:</strong> <?=implode(', ', $diemYeu);?></li>
          </ul>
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