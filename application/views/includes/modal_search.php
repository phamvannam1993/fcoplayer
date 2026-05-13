<div id="formationSelector" tabindex="-1" role="dialog" class="modal fade show modal-search" aria-modal="true" aria-labelledby="modal-search-title" style="display: none;overflow: auto;">
   <div role="document" class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 id="modal-search-title" class="modal-title">Tìm thêm cầu thủ vào đội hình:</h5>
            <button type="button" data-dismiss="modal" aria-label="Đóng" class="close btn btn-link text-danger btn-close-modal"><span aria-hidden="true">×</span></button>
         </div>
         <div class="modal-body">
            <?php $this->load->view("includes/box_search"); ?>
         </div>
         <div class="modal-footer"><button type="button" data-dismiss="modal" class="btn btn-secondary btn-close-modal">Đóng</button></div>
      </div>
   </div>
</div>
<div class="modal-backdrop fade show modal-search" style="display:none" aria-hidden="true"></div>
<style>
    .ss {
        display:none;
    }
    @media (min-width: 992px) {
        .box-search .foinputcheck.mx-lg-2 {
            margin-left: 0.2rem !important;
        }
    }
    .title {
        display:none;
    }
    .relative.search-box--theme-dark {
        margin-top: -40px;
    }
</style>
<script>
    $(".btn-submit").click(function() {
        var data = new FormData($("#form-search")[0]);
        $("#comp-fotable").html('<div class="loader"></div>')
        $.ajax({
            url: '/api/person/search',
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "html",
            data: data,
            success: function(response) {
                $("#comp-fotable").html(response)
            },
            error: function(xhr) {
                alert('Thất bại');
            }
        });
    })
    $(".btn-close-modal").click(function() {
        $(".modal-search").hide()
    })
    $("body").on(".btn-add-person", "click", function() {
        
    })
</script>
