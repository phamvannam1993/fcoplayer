<!DOCTYPE html>
<html lang="vi">
<?php $this->load->view('includes/head_v2')?>
<link rel="stylesheet" href="/assets/css/list.css?v=<?=time()?>">
<body style="background-color: #000">
<?php $this->load->view('includes/header_v2')?>
<div class="overlay" aria-hidden="true"></div>
<!-- Main -->
<main style="
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-top: 60px;
      ">
    <!-- Start Player List Section -->

    <section class="player-list-section" aria-labelledby="page-title">
        <h1 id="page-title" class="title-player-list"><?= isset($title_h1) ? $title_h1 : 'Dữ liệu cầu thủ FO4 - tìm kiếm và tra cứu chỉ số cầu thủ fo4'?></h1>
        <div class="player-list-section-content">
            <div class="show-list-person" role="region" aria-live="polite" aria-label="Danh sách cầu thủ">
            <div class="player-list-section-content-list expand gradient-box-top">
                <?php $this->load->view('front-end/ajax/show_person')?>
            </div>    
            <?php if(!empty($pagesToShow)) { ?>          
            <nav class="pagination" aria-label="Điều hướng trang">
                <button <?= ($page == 1) ? 'disabled' : '' ?>> <a class="page-link previous" href="/search?search=<?=$search?>&class_id=<?=$class_id?>&build_id=<?=$build_id?>&page=<?=($page == 1) ? 0 : $page-1 ?>" data-page="<?=($page == 1) ? 0 : $page-1 ?>">
                    <svg class="icon" viewBox="0 0 24 24" role="img" aria-hidden="true">
                        <path d="M15 6 L9 12 L15 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a></button>
                <?php foreach ($pagesToShow as $p): ?>
                    <?php if ($p === '...'): ?>
                        <button><?=$p?></button>
                    <?php else: ?>
                        <button class="<?= ($p == $page) ? 'active' : '' ?>"> <a class="page-link" href="/search?search=<?=$search?>&class_id=<?=$class_id?>&build_id=<?=$build_id?>&page=<?=$p?>" data-page="<?=$p?>"><?= $p ?></a></button>
                    <?php endif; ?>
                <?php endforeach; ?>
                <button <?= ($page == $totalPage) ? 'disabled' : '' ?>> <a class="page-link previous" href="/search?search=<?=$search?>&class_id=<?=$class_id?>&build_id=<?=$build_id?>&page=<?=($page == $totalPage) ? 0 : $page+1 ?>" data-page="<?=($page == $totalPage) ? 0 : $page+1 ?>">
                        <svg class="icon" viewBox="0 0 24 24" role="img" aria-hidden="true">
                            <path d="M9 6 L15 12 L9 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </button>
            </nav>
            <?php } ?>
            </div>
        </div>
    </section>
    <!-- Start Information Section -->
    
    <!-- End Information Section -->
</main>
<!-- End Main -->

<script>
    var page = 1;
    $("body").on('click', '.page-link',function() {
        page = $(this).attr('data-page')
        search();
    })
    $(".gradient-box-bottom select, #search").change(function() {
        search()
    })
    function search() {
        var pos = $("#pos").val()
        var tournament_id = $("#tournament_id").val()
        var ovr = $("#ovr").val()
        var height = $("#height").val()
        var weight = $("#weight").val()
        var build_id = $("#build_id").val()
        var fame_id = $("#fame_id").val()
        var data = new FormData();
        var search = $("#search").val()
        data.append("pos", pos);
        data.append("page", page);
        data.append("class_id", tournament_id);
        data.append("ovr", ovr);
        data.append("height", height);
        data.append("weight", weight);
        data.append("build_id", build_id);
        data.append("fame_id", fame_id);
        data.append("q", search);
        var url = '/api/ajax/search-person'
        $.ajax({
            url: url,
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "html",
            data: data,
            success: function(response) {
                $(".show-list-person").html(response)
            },
            error: function() {
                toastr.error('Có lỗi xảy ra khi thêm vào giỏ hàng.');
            }
        });
    }
</script>
<?php $this->load->view('includes/footer_v2')?>
</body>
</html>