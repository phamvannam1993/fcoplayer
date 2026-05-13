<?php foreach($persons as $person) { ?>
    <?php $redirectUrl = '/players/'.$person["slug"].'-mua-'.$person["tournament"]->slug.'';?>
    <a href="<?=$redirectUrl?>">
    <div class="km-item">
    <div class="km-avatar">
        <img src="https://cdn.fcoplayers.com/assets/images/persons/<?=$person['image_url']?>?v=1236" alt="player" />
    </div>
  
    <div class="km-info">
        <div class="km-name"><?=$person['short_name']?></div>
        <div class="km-meta">
        <span class="km-badge"><img src="https://cdn.fcoplayers.com/assets/images/tournaments/<?=$person['class_id']?>.png?v=1"></span>
        <?php 
            $position = json_decode($person['position'], true);
            $positions = json_decode($person['positions'], true);
            if (!is_array($positions)) {
                $positions = [];
            }
            
            // Nếu là 1 object đơn → convert thành array nhiều phần tử
            if (isset($positions['name'])) {
                $positions = [$positions];
            }
            $index = 0;
            foreach ($position as $key => $value) { if($index == 0) { $index ++;?>
                <span class="km-rm"><?= strtoupper($key) ?> <?= $value + 3 ?></span>
            <?php } } ?>
       
        <span class="km-coin km-coin--gold">
            <img src="/images/i_left.svg">
            <span class="i-left"><?= $person["l_foot"] ?></span></span>
        <span class="km-coin km-coin--blue">  <img src="/images/i_right.svg"><span class="i-right"><?= $person["r_foot"] ?></span></span>
        </div>
    </div>

    <div class="km-right">
        <img class="km-mini" src="https://cdn.fcoplayers.com<?=$person['country_icon']?>" alt="flag" />
        <?php if(isset($person['icon_clb']) && !empty($person['icon_clb'])) { ?>
            <img class="km-mini" src="https://cdn.fcoplayers.com<?=$person['icon_clb']?>" alt="club" />
        <?php } else { ?>
            <img class="km-mini" src="https://cdn.fcoplayers.com/assets/images/tournaments/<?=$person['class_id']?>.png?v=1" alt="club" />
        <?php } ?>
        <div class="km-pos"><?=$person['pos_name']?></div>
        <div class="km-hex"><span><img class="bg-pay" src="/images/bg_pay.svg" alt="club" /><span class="total-pay"><?=$person['pay']?></span></span></div>
    </div>
    </div>
    </a>
    <?php } ?>