<div class="row g-2 mb-2">
   <?php foreach($countries as $item) { ?>
   <div class="col-md-4 country-item" data-id="<?=$item["country_id"]?>">
      <a href="/team-color/<?=$item["slug"]?>">
         <div class="bg-light shadow text-center p-2"><img src="/assets/images/country/<?=$item["country_id"]?>.png" class="img-fluid me-1" style="width: 20px;">
            <?=$item["name"]?><span class="total" style="display:none">(<?=$item["total"]?>)</span>
         </div>
      </a>
   </div>
   <?php } ?>
</div>
<div>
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
   <ul role="navigation" class="pagination">
      <?php if($totalPage > 0) {?>
         <li aria-disabled="true" aria-label="« Trang sau" class="page-item disabled"><a href="javascript:void(0)"  data-page="<?=$pageCurrent-1?>"><span aria-hidden="true" class="page-link">‹</span></a></li>
      <?php } ?>
      <?php for($i = $start; $i <= $end; $i++) { ?>
         <li aria-current="page" class="page-item <?= $i == $pageCurrent ? 'active' : ''?>"><a href="javascript:void(0)" data-page="<?=$i?>"><span class="page-link"><?=$i?></span></a></li>
      <?php } ?>
      <?php if($totalPage > 0) {?>
         <li class="page-item"><a href="javascript:void(0)" rel="next" aria-label="Trang trước »" class="page-link" data-page="<?=$pageCurrent+1?>">›</a></li>
      <?php } ?>
   </ul>
</div>
