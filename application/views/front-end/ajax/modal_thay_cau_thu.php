<div class="modal-header">
    <h2 class="player-heading">Thay cầu thủ  <img src="https://cdn.fcoplayers.com/assets/images/tournaments/<?=$person->class_id?>.png"> <?=$person->short_name?>:</h2>
    <button class="close-btn">&times;</button>
</div>
<?php $name = $person->short_name;?>
<div class="box-du-bi">
    <p class="title">Cầu thủ <?=$card_id > 12 ? 'chính' : 'dự bị'?></p>
    <?php if(!empty($cauThuChinh)) { ?>
    <div class="player-list">
        <?php foreach($cauThuChinh as $person) {?>
                <div class="player-item">
                    <a href="#" target="_blank">
                        <img src="https://cdn.fcoplayers.com/assets/images/persons/<?=$person->image_url?>" alt="<?=$person->short_name?>" class="player-photo">
                    </a>
                    <a href="#" target="_blank">
                        <div class="player-info">
                            <div class="player-meta">
                                <span class="badge">
                                    <img src="https://cdn.fcoplayers.com/assets/images/tournaments/<?=$person->class_id?>.png">
                                </span>
                                <strong class="player-name"> <?=$person->short_name?></strong>
                                <span class="player-level" aria-label="Pay <?=$person->pay?>"><?=$person->pay?></span>
                            </div>
                        <div class="player-stars">
                            <?php for($i = 1; $i <= 5; $i++) { 
                                if($i <= $person->skill) { ?>
                            <img src="/assets/images/star_2.png">
                            <?php } else { ?>
                                <img src="/assets/images/star_1.png">
                            <?php }}  ?>
                        </div>
                    </a>
                </div>
                <button class="add-btn box-add-person-<?=$person->person_id?>"  onclick="chuyenCauThu(<?=$person->person_id?>, <?=$card_id?>)">+</button>
            </div>
        <?php } ?>
    </div>
    <?php } ?>
</div>

<div class="box-mua-khac">
    <p class="title">Cầu thủ <?=$name?> mùa khác:</p>
        <div class="player-list">
        <?php foreach($persons as $person) {
            ?>
                <div class="player-item">
                    <a href="#" target="_blank">
                        <img src="https://cdn.fcoplayers.com/assets/images/persons/<?=$person['image_url'].'?v=1236'?>" alt="<?=$person['short_name']?>" class="player-photo">
                    </a>
                    <a href="#" target="_blank">
                        <div class="player-info">
                            <div class="player-meta">
                                <span class="badge">
                                    <img src="https://cdn.fcoplayers.com/assets/images/tournaments/<?=$person['class_id']?>.png">
                                </span>
                                <strong class="player-name"> <?=$person['short_name']?></strong>
                                <span class="player-level" aria-label="Level <?=$person['lv']?>"><?=$person['lv']?></span>
                            </div>
                        <div class="player-stars">
                            <?php for($i = 1; $i <= 5; $i++) { 
                                if($i <= $person['skill']) { ?>
                            <img src="/assets/images/star_2.png">
                            <?php } else { ?>
                                <img src="/assets/images/star_1.png">
                            <?php }}  ?>
                        </div>
                    </a>
                </div>
                <button class="add-btn box-add-person-<?=$person['person_id']?>"  onclick="chuyenCauThu(<?=$person['person_id']?>, <?=$card_id?>)">+</button>
            </div>
        <?php } ?>
        </div>
    </div>
</div>