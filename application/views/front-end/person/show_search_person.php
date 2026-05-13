<?php 
    function getClass($num) {
        $datas = [
            1 => 40,
            2 => 50,
            3 => 60,
            4 => 70,
            6 => 80,
            6 => 90,
            8 => 100,
            8 => 110,
            9 => 120,
            10 => 130
        ];
        $keyClass = 0;
        foreach($datas as $key => $value) {
            if($value <= $num) {
            $keyClass = $key;
            }
        }
        return 'foattrcolor'.$keyClass;
    }
?>
<?php foreach($persons as $person) {?>
        <div class="player-item">
        <img src="https://cdn.fcoplayers.com/assets/images/persons/<?=$person['image_url'].'?v=1236'?>" alt="<?=$person['short_name']?>" class="player-photo">
            <div class="player-info">
                <div class="player-meta">
                <span class="badge">
                    <img src="https://cdn.fcoplayers.com/assets/images/tournaments/<?=$person['class_id']?>.png?v=1">
                </span>
                <strong class="player-name"> <?=$person['short_name']?></strong>
                <?php if(isset($is_buid_team)) { ?>
                <div class="box-items" style="display:none">
                    <span class="fp tab-item box-tab-1 pay"><p class="num-pay"><?=$person['pay']?></p></span>
                    <span class="fp tab-item box-tab-1 ovr hidden <?=getClass($person['ovr'])?>"><?=$person['ovr'] + 3?></span>
                    <?php foreach ($attr_names as $property => $label): ?>
                        <?php 
                                $base = isset($person[$property]) ? $person[$property] : 0;
                                $level = 3; // mặc định level 3 khi load trang
                                $adjusted = $base + $level;
                        ?>
                        <span class="fp tab-item box-tab-1 hidden <?=getClass($adjusted)?> <?=$property?>"><?=$adjusted?></span>
                    <?php endforeach; ?>
                    <span class="fp tab-item box-tab-2  pay hidden"><p class="num-pay"><?=$person['pay']?></p></span>
                    <span class="fp tab-item box-tab-2 ovr <?=getClass($person['ovr'])?>"><?=$person['ovr'] + 3?></span>
                    <?php foreach ($attr_names as $property => $label): ?>
                        <?php 
                                $base = isset($person[$property]) ? $person[$property] : 0;
                                $level = 3; // mặc định level 3 khi load trang
                                $adjusted = $base + $level;
                        ?>
                        <span class="fp tab-item hidden <?=getClass($adjusted)?> <?=$property?> box-tab-2"><?=$adjusted?></span>
                    <?php endforeach; ?>
                    <span class="fp tab-item box-tab-3  pay hidden"><p class="num-pay"><?=$person['pay']?></p></span>
                    <span class="fp tab-item box-tab-3 ovr hidden <?=getClass($person['ovr'])?>"><?=$person['ovr'] + 3?></span>
                    <?php $index = 0; foreach ($attr_names as $property => $label) { ?>
                        <?php 
                            $base = isset($person[$property]) ? $person[$property] : 0;
                            $level = 3; // mặc định level 3 khi load trang
                            $adjusted = $base + $level;
                            $index = $index + 1;
                        ?>
                        <span class="fp tab-item <?=getClass($adjusted)?> <?=$property?> <?=$property == 'stamina' ? '' : 'hidden'?> box-tab-3"><?=$adjusted?></span>
                    <?php }  ?>
                </div>
                <?php } ?>
            </div>
            </div>
            <button class="add-btn box-add-person-<?=$person['person_id']?>"  onclick="addPerson(<?=$person['person_id']?>)">+</button>
            <button class="add-btn box-add-person-hidden-<?=$person['person_id']?>" style="display:none; color: #615f5f;"></button>
      </div>
<?php } ?>