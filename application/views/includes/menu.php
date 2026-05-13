<div class="menu-top shadow desktop">
   <div class="topnav">
      <a href="/" title="Kí Tự Đặc Biệt">
         <img src="/assets/images/kituhay-logo.png?ver=2024" alt="logo kituhay" class="header-logo" width="188" height="41">
      </a>
      <div class="search-container">
         <form action="/" method="get">
            <input type="text" placeholder="Search.." name="name" value="<?=isset($name) ? $name : "";?>">
            <button type="submit"><i class="fa fa-search"></i></button>
         </form>
      </div>
   </div>
</div>
<div class="container text-center">
   <div class="row">
      <div class="col mobile">
      </div>
      <nav class="col-auto pt-3 menu-nav">
         <ul class="list-inline">
            <?php foreach($categories as $ca) { ?>
            <li class="list-inline-item">
               <a href="/<?= $ca["slug"];?>" title="<?= $ca["title_name"];?>" class="shadow mr-2 btn btn-sm rounded mb-2 <?= isset($category->id) && $ca["id"] == $category->id ? 'active' : "";?>">
                  <?= $ca["name"];?>
                 <?= $ca["svg"];?>
               </a>
            </li>
            <?php } ?>
         </ul>
      </nav>
   </div>
</div>