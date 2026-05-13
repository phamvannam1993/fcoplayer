<div class="responsive-table">
    <table class="table table-striped table-players">
        <thead>
            <tr>
                <th class="photo"></th>
                <th class="ratings  m-hidden">Chỉ số</th>
                <th class="name">Cầu thủ</th>
                <th class="logo th-add-person"></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($persons as $person) { 
            $position = $person["position"];
            $propertie = $person["properties"][0];
        ?>
            <tr data-playerid="<?=$person["person_id"]?>" class="person-item">
                <td data-title="">
                    <figure class="player"><a href="/players/<?=$person["slug"]?>-mua-<?=$person["tournament"]->slug?>.html"><img src="/assets/images/persons/<?=$person["person_id"]?>.png" alt="<?=$person["name"]?>" class="player size-5" loading="lazy"></a></figure>
                </td>
                <td class="m-hidden"><span class="badge badge-dark rating r2"><?=$person["ovr"] + 3?></span></td>
                <td><a href="/players/<?=$person["slug"]?>-mua-<?=$person["tournament"]->slug?>.html"><?=$person["name"]?></a></td>
                <td class="text-right btn-add-person"><span class="ml-2 checkbox">
                    <a href="javascript:void(0)" class="upgrade" onclick="addPerson(<?=$person['person_id']?>, 1)">Nâng cấp</a></span>
                    <a href="javascript:void(0)" class="s_person hidden" onclick="addPerson(<?=$person['person_id']?>,2)">Chọn</a></span>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<div id="bigpagination" class="hidden">
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center">
            <li class="btn-primary page-item"><a class="page-link"  href="javascript:void(0)" data-page="1"> First</a></li>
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
                <li class="page-item <?= $i == $pageCurrent ? 'active' : ''?>"><a class="page-link"  href="javascript:void(0)" data-page="<?=$i?>"><?=$i?></a></li>
            <?php } ?>
            <li class="page-item"><a class="page-link" href="javascript:void(0)" data-page="<?=$totalPage?>">Last</a></li>
        </ul>
    </nav>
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