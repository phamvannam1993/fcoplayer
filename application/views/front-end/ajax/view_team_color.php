<?php foreach($teamColors as $teamColor) { ?>
    <div class="stat-box" data-name="<?=$teamColor['name']?>" data-level="<?=$teamColor['level']?>"
     data-persons='<?= htmlspecialchars(json_encode($teamColor["person_names"], JSON_UNESCAPED_UNICODE), ENT_QUOTES, "UTF-8") ?>'>
    <?php if($teamColor['level'] > 0) { ?>
        <div class="line-b line-title line-icon"><?php if(isset($teamColor['icon'])) { ?><img src="<?=$teamColor['icon']?>" width="20"><?php } ?><?=$teamColor['name']?>: <?=$teamColor['level']?> Cấp <a href="javascript:void(0)" class="detail">Chi tiết</a></div>
    <?php } else { ?>
        <div class="line-b line-title"><span><?=$teamColor['name']?><a href="javascript:void(0)" class="detail">Chi tiết</a></div>
    <?php } ?>
    <?php foreach($teamColor['data'] as $key => $value) { if($value > 0) { ?>
        <div class="line-b hidden" data-label="<?=$attr_names[$key]?>"  data-value="<?=$value?>"><?=$attr_names[$key]?> <span class="plus">+<?=$value?></span></div>
    <?php }} ?> 
</div>
<?php } ?>
