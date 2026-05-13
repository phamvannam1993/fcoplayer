<div class="responsive-table">
    <table class="table table-striped table-players" role="table" aria-label="Danh sách cầu thủ">
        <thead>
            <tr role="row">
                <th role="columnheader" class="stt ">STT</th>
                <!-- <th role="columnheader" class="photo"></th> -->
                <th role="columnheader" class="name">Cầu thủ</th>
                <th role="columnheader" class="flag  m-hidden">Quốc gia</th>
                <th role="columnheader" class="ratings  m-hidden">Chỉ số</th>
                <th role="columnheader" class="positions  m-hidden">Vị trí</th>
                <th role="columnheader" class="positions bt-hidden m-hidden">Tốc độ</th>
                <th role="columnheader" class="positions bt-hidden m-hidden">Thể lực</th>
                <th role="columnheader" class="positions bt-hidden m-hidden">Sức mạnh</th>
                <th role="columnheader" class="age bt-hidden">Năm sinh</th>
                <th role="columnheader" class="logo m-hidden">CLB</th>
                <th role="columnheader" class="logo th-add-person"></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($persons as $key=> $person) { 
            $position = $person["position"];
            $propertie = $person["properties"][0];
        ?>
            <tr role="row" data-playerid="<?=$person['person_id']?>">
                <td role="cell" class="bt-hidden "><?=++$key?></td>
                <td role="cell"><a href="/cau-thu/<?=$person["slug"]?>-mua-<?=$person['tournament']->slug?>.html"><?=$person["name"]?></a></td>
                <td role="cell" class="m-hidden" ><img src="/assets/images/country/<?=$person["nation_id"]?>.png" alt="<?=$person["nation_name"] ?? 'Country flag'?>" class="nation size-2" loading="lazy"></td>
                <td role="cell" class="m-hidden"><span class="badge badge-dark rating r2"><?=$person["ovr"] + 3?></span></td>
                <td role="cell" class="nowrap m-hidden">
                    <?php foreach($person["properties"] as $proper) { ?>
                        <span class="badge badge-dark position <?=$proper["slug"]?>" title="<?=$position[$proper["slug"]] + 3?>"><?=$proper["name"]?></span>
                    <?php } ?>
                </td>
                <td role="cell" class="bt-hidden m-hidden"><?=$person["col1"] + 3?></td>
                <td role="cell" class="bt-hidden m-hidden"><?=$person["col2"] + 3?></td>
                <td role="cell" class="bt-hidden m-hidden"><?=$person["col3"] + 3?></td>
                <td role="cell" class="bt-hidden"><?=$person["bt_year"]?></td>
                <td role="cell" class="m-hidden">
                    <?php 
                         $icon_url = "/assets/images/country/".$person["club_id"].".png";
                         $icon_alt = $person["club_name"] ?? '';
                         if(!$person["club_id"]) {
                            $icon_url = '/assets/images/tournaments/'.$person["class_id"].'.png';
                            $icon_alt = $person["tournament"]->name ?? 'Tournament';
                         }
                    ?>
                    <img src="<?=$icon_url ?>" alt="<?= $icon_alt ?>" class="team size-3" loading="lazy">
                </td>
                <td role="cell" class="text-right btn-add-person"><span class="ml-2 checkbox">
                    <button type="button" onclick="addPerson(<?=$person['person_id']?>)" aria-label="Chọn cầu thủ <?=$person["name"]?>">Chọn</button></span>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

    <nav id="bigpagination" aria-label="Phân trang danh sách cầu thủ">
        <ul class="pagination justify-content-center">
            <li class="btn-primary page-item"><a class="page-link" href="javascript:void(0)" data-page="1" aria-label="Trang đầu tiên"> First</a></li>
            <?php 
                $start = 1; 
                $end = 5;
                if($pageCurrent >= 3) {
                    $start = $pageCurrent - 2;
                    $end = $pageCurrent + 2;
                }
                if($totalPage < $end) {
                    $end = $totalPage;
                }
            ?>
            <?php for($i = $start; $i <= $end; $i++) { ?>
                <li class="page-item <?= $i == $pageCurrent ? 'active' : ''?>"><a class="page-link" href="javascript:void(0)" data-page="<?=$i?>" <?= $i == $pageCurrent ? 'aria-current="page"' : ''?> aria-label="Trang <?=$i?>"><?=$i?></a></li>
            <?php } ?>
            <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page="<?=$totalPage?>" aria-label="Trang cuối cùng">Last</a></li>
        </ul>
    </nav>
</div>
</div>
<style>
    table.table.table-striped.table-players {
        line-height: 30px;
    }
    td, th {
        font-size: 13px;
        text-align:center;
        font-weight: normal;
    }
    img.size-5 {
        width: 36px;
        height: 36px;
    }
    img.size-3 {
        width: 24px;
        height: 24px;
    }
    img.size-5.player {
        border-radius: 0px;
    }
   
    @media only screen and (max-width: 600px) {
        .m-hidden {
            display:none
        }
    }
</style>