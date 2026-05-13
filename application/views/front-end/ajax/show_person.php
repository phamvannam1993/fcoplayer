<?php
    $stat_labels = [
      1443 => 'PAC',
      1444 => 'SHO',
      1445 => 'PAS', 
      1446 => 'DRI',
      1447 => 'DEF',
      1448 => 'PHY',
      1449 => 'DIV',
      1450 => 'HAN',
      1451 => 'KIC',
      1452 => 'REF',
      1453 => 'POS'
    ];
    $stat_order = [1443, 1444, 1445, 1446, 1447, 1448, 1449, 1450, 1451, 1452, 1453];
?>
<?php foreach($persons as $person) { ?>
    <?php $redirectUrl = '/players/'.$person["slug"].'-mua-'.$person["tournament"]->slug.'';?>
    <!-- Card -->
    <article class="player-card" aria-label="<?=$person['person_name']?>">
    
    <div class="player-card__inner mua-<?=$person["tournament"]->tournament_id?>"  style="--card-bg: url('https://cdn.fcoplayers.com/<?=$person['tournament']->card?>')">
    <a href="<?=$redirectUrl?>">
        <div class="player-card__top">
        
        <div class="player-card__rating">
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
            <span class="rating-number"><?= $value + 3 ?></span>
            <span class="rating-position"><?= strtoupper($key) ?></span>
        <?php } } ?>
            
        </div>

        <img
            src="https://cdn.fcoplayers.com/assets/images/persons/<?=$person['image_url'].'?v=1236'?>"
            alt="<?=$person['short_name']?>"
            class="player-card__player"
            loading="lazy"
        />
        </div>
    </a>
        <a href="<?=$redirectUrl?>">
        <div class="player-card__body">
        <h3 class="player-card__name class-<?=$person['class_id']?>"><?=$person['short_name']?></h3>
        <ul class="player-stats" aria-label="Chỉ số cầu thủ">
        <?php 
            $general_stats = json_decode($person['general_stats'], true);
            foreach ($stat_order as $key) {
            if (isset($general_stats[$key]) && isset($stat_labels[$key])) {
                $value = $general_stats[$key] + 3;
                $base_value = $general_stats[$key];
            ?>
            <li class="stat-item">
                <span class="stat-value"><?= $value ?></span>
                <span class="stat-label"><?= $stat_labels[$key] ?></span>
            </li>
            <?php 
            } }
            ?>
            </ul>
        
        </div>
        </a>
        <div class="player-card__footer">
        <span class="player-card__age"><?=$person['pay']?></span>
        </div>

    </div>
    
    </article>
    <?php } ?>