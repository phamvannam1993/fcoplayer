<!DOCTYPE html>
<html lang="vi">
<?php $this->load->view("includes/head"); ?>
<link rel="stylesheet" href="/assets/css/main2.css?v=<?= time() ?>">
<style>
   .country-item {
      margin: 5px 0px;
   }

   .mainwidth {
      max-width: 1000px;
   }

   .content_page {
      margin: auto;
      margin-top: 30px;
      color: #fff;
      border-radius: 4px;
      position: relative;
      cursor: pointer;
      margin-bottom: 16px;
      padding: 20px;
      border: 1px solid #2f3447;
      max-width: 800px;
   }

   .box_content h2,
   .box_content h2 span,
   .box_content h2 p {
      font-weight: 700 !IMPORTANT;
      font-size: 24px !important;
      line-height: 32px !important;
      color: #fff !important;
      text-align: left !important;
      margin: 12px 0 !important;
   }

   .box_content h3 span,
   .box_content h3 {
      font-size: 23px !important;
      line-height: 32px !important;
      font-weight: 600 !important;
      margin-bottom: 12px !important;
      color: #fff !important;
      text-align: left !important;
   }

   .box_content h4 span,
   .box_content h4 p,
   .box_content h4 {
      font-size: 18px !important;
      line-height: 30px !important;
      font-weight: 500 !important;
      margin-bottom: 12px !important;
      color: #fff !important;
      text-align: left !important;
   }

   .box_content h5,
   .box_content h6,
   .box_content h5 span,
   .box_content h6 span,
   .box_content h5 p,
   .box_content h6 p {
      font-weight: 500 !important;
      color: #fff !important;
      text-align: left !important;
   }

   .box_content th,
   .box_content td {
      border: none !important;
      border-bottom: 1px solid #000 !important;
      border-left: 1px solid #000 !important;
      text-align: center !important;
      padding: 10px;
   }

   .box_content table {
      width: 100% !important;
      border-spacing: 0px !important;
      border: 1px solid #000 !important;
      border-bottom: none !important;
      border-color: black !important;
   }

   .box_content th:first-child,
   .box_content td:first-child {
      border-left: none !important;
   }

   .box_content table p,
   .box_content table span {
      margin-bottom: 0 !important;
      font-size: 17px !important;
      line-height: 1.5 !important;
   }

   .box_content table th p {
      text-align: center !important;
      font-weight: 700;
   }

   .box_content a {
      font-weight: bold;
      font-size: 17px;
      color: #009cff;
   }

   .box_content p,
   .box_content span {
      margin-bottom: 10px !important;
      font-size: 16px !important;
      line-height: 1.5 !important;
      text-align: justify !important;
      white-space: unset !important;
      word-wrap: break-word;
   }

   .box_content a p,
   .box_content a span {
      color: unset !important;
   }

   .box_content ul {
      padding: 0 !important;
      padding-left: 30px !important;
      list-style: disc;
   }

   .box_content ul li {
      line-height: 1.5 !important;
      white-space: unset !important;
      margin: 0 0 10px 0 !important;
   }

   .box_content img {
      width: 100%;
      height: auto;
   }

   figcaption {
      font-size: 15px;
      text-align: center;
      font-style: italic;
      background: #ccc;
      line-height: 28px;
   }

   figure {
      margin: auto;
      width: 100%;
      margin-bottom: 10pt;
   }

   .title_h1 {
      line-height: 1.3;
      color: #fff;
      font-size: 26px;
      font-weight: 700;
      margin: 0;
      margin-bottom: 10pt;
   }

   .box_author {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 18px;
      flex-wrap: wrap;
   }

   .box_date {
      display: flex;
      align-items: center;
   }
</style>

<body>
   <div id="app">
      <div id="the-layout" class="layout-fo4db-compare hasquery bg-layout">
         <?php $this->load->view("includes/header"); ?>
         <div class="mainwidth main-container" style="background: #495057;margin-top: 40px;">
            <div class="mb-4 bg-triped p-2 shadow">
               <h1 class="mb-2 h5 text-center text-uppercase mb-0">Team color</h1>
               <div class="d-flex justify-content-center row mb-3">
                  <div class="col-6 col-md-3 border-bottom"></div>
               </div>
               <div class="row justify-content-center">
                  <div class="col-md-6 justify-content-center">
                     <div class="input-group mb-3"><input type="text" placeholder="Nhập tên Câu lạc bộ hoặc Đội tuyển" name="q" value="" class="form-control input-search"> <button type="button" class="btn btn-outline-secondary btn-search">
                           <svg class="svg-icon svg-icon--size-sm" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                              <path fill="currentColor" d="M505 442.7L405.3 343c-4.5-4.5-10.6-7-17-7H372c27.6-35.3 44-79.7 44-128C416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c48.3 0 92.7-16.4 128-44v16.3c0 6.4 2.5 12.5 7 17l99.7 99.7c9.4 9.4 24.6 9.4 33.9 0l28.3-28.3c9.4-9.4 9.4-24.6.1-34zM208 336c-70.7 0-128-57.2-128-128 0-70.7 57.2-128 128-128 70.7 0 128 57.2 128 128 0 70.7-57.2 128-128 128z"></path>
                           </svg>
                        </button>
                     </div>
                  </div>
               </div>
               <div class="show-data">
                  <?php $this->load->view('front-end/country/view_list_country')?>
               </div>
            </div>
         </div>
            <?php if ($seo['content'] != '') { ?>
               <div class="content_page mainwidth">
                  <div class="box_content">
                     <h1 class="title_h1">
                        <?= $seo['title'] ?>
                     </h1>
                     <div class="box_author">
                        <div class="box_date">
                           <p style="margin: 0 !important;" class="date_blog">
                              <?= replace_date(strtotime($seo['updated_at']))  ?>
                           </p>
                        </div>
                     </div>
                     <?= $seo['content'] ?>
                  </div>
               </div>
            <?php } ?>
      </div>
   </div>
</body>
<?php $this->load->view("includes/footer"); ?>

</html>
<script>
   var page = 1;
   var limit = 40;
   var search = ''

   function getSearch() {
      var data = new FormData();
      data.append("q", search);
      data.append("page", page);
      data.append("limit", limit);
      $(".show-data").html('<div class="loader"></div>')
      $.ajax({
         url: '/api/country/search',
         type: "POST",
         cache: false,
         contentType: false,
         processData: false,
         dataType: "html",
         data: data,
         success: function(response) {
            $(".show-data").html(response)
            //  updateTotal()
         },
         error: function(xhr) {
            alert('Thất bại');
         }
      });
   }
   // getSearch()
   $(".btn-search").click(function() {
      search = $(".input-search").val()
      page = 1
      getSearch()
   })
   $(".input-search").on("keydown", function search(e) {
      $(".input-search").val($(this).val())
      if (e.keyCode == 13) {
         $(".btn-search").trigger('click')
      }
   });
   $("body").on("click", ".page-item a", function() {
      page = $(this).attr('data-page')
      getSearch()
   })

   function updateTotal() {
      $(".country-item").each(function() {
         var id = $(this).attr("data-id")
         var parent = $(this)
         var data = new FormData();
         data.append("id", id);
         $.ajax({
            url: '/api/country/total-person',
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            data: data,
            success: function(response) {
               var total = response.total
               $(parent).find(".total").text("(" + total + ")")
            },
            error: function(xhr) {
               // alert('Thất bại');
            }
         });
      })
   }
</script>