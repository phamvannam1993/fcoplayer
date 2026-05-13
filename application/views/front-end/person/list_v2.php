<!DOCTYPE html>
<html lang="vi">
<?php $this->load->view('includes/head_v2')?>
<link rel="stylesheet" href="/assets/css/list.css?v=1">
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
            <form class="player-list-section-content-filter" role="search" aria-label="Bộ lọc tìm kiếm cầu thủ">
                <div class="main-filter-bar" role="group" aria-label="Các bộ lọc chính">
                    <div class="select-inline-svg gradient-box-bottom">
                        <label for="pos" class="sr-only">Chọn vị trí</label>
                        <select id="pos" aria-label="Vị trí cầu thủ">
                            <option value="0">Vị trí</option>
                            <?php foreach($positionList as $item) {  ?>
                                <option value="<?=$item['id']?>"><?=$item['name']?></option>
                             <?php } ?>
                        </select>
                        <svg class="arrow-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M7 10L17 10L12 15L7 10Z" fill="#F5F5F5"/>
                        </svg>
                    </div>
                    <div class="select-inline-svg gradient-box-bottom">
                        <label for="tournament_id" class="sr-only">Chọn mùa thẻ</label>
                        <select id="tournament_id" <?=isset($class_id) ? 'disabled' : ''?> aria-label="Mùa thẻ">
                            <?php if(isset($class_id)) { ?>
                                <option value="0">Mùa thẻ</option>
                                <?php foreach($tournaments as $tournament) { if($class_id == $tournament['tournament_id']) { ?>
                                    <option value="<?=$tournament['tournament_id']?>" selected><?=$tournament['short_name']?></option>
                                <?php }}  ?>
                           <?php } else { ?>
                            <option value="0" >Mùa thẻ</option>
                            <?php foreach($tournaments as $tournament) { ?>
                                    <option value="<?=$tournament['tournament_id']?>"><?=$tournament['short_name']?></option>
                                <?php } ?>
                        <?php } ?>
                        </select>
                        <svg class="arrow-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M7 10L17 10L12 15L7 10Z" fill="#F5F5F5"/>
                        </svg>
                    </div>
                    <div class="select-inline-svg gradient-box-bottom">
                        <label for="ovr" class="sr-only">Chọn OVR range</label>
                        <select id="ovr" aria-label="Phạm vi OVR">
                            <option value="0">OVR range</option>
                            <option value="1">0-50</option>
                            <option value="2">51-70</option>
                            <option value="3">71-99</option>
                            <option value="4">Trên 99</option>
                        </select>
                        <svg class="arrow-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M7 10L17 10L12 15L7 10Z" fill="#F5F5F5"/>
                        </svg>
                    </div>
                    <div class="select-inline-svg gradient-box-bottom">
                        <label for="height" class="sr-only">Chọn chiều cao</label>
                        <select id="height" aria-label="Chiều cao cầu thủ">
                            <option value="0">Chiều cao</option>
                            <option value="1">Dưới 1m70</option>
                            <option value="2">1m70-1m90</option>
                            <option value="3">Trên 1m90</option>
                        </select>
                        <svg class="arrow-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M7 10L17 10L12 15L7 10Z" fill="#F5F5F5"/>
                        </svg>
                    </div>
                    <div class="select-inline-svg gradient-box-bottom">
                        <label for="weight" class="sr-only">Chọn cân nặng</label>
                        <select id="weight" aria-label="Cân nặng cầu thủ">
                            <option value="0">Cân nặng</option>
                            <option value="1">Dưới 70kg</option>
                            <option value="2">70-90kg</option>
                            <option value="3">Trên 90kg</option>
                        </select>
                        <svg class="arrow-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M7 10L17 10L12 15L7 10Z" fill="#F5F5F5"/>
                        </svg>
                    </div>
                    <div class="select-inline-svg gradient-box-bottom">
                        <label for="build_id" class="sr-only">Chọn thể hình</label>
                        <select id="build_id" aria-label="Chỉ thể hình">
                            <option value="0">Thể hình</option>
                            <?php foreach($buildList as $key => $build) {?>
                                <option value="<?=$key?>"><?=$build?></option>
                            <?php } ?>
                        </select>
                        <svg class="arrow-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M7 10L17 10L12 15L7 10Z" fill="#F5F5F5"/>
                        </svg>
                    </div>
                    <div class="select-inline-svg gradient-box-bottom">
                        <label for="fame_id" class="sr-only">Chọn danh tiếng</label>
                        <select id="fame_id" aria-label="Danh tiếng">
                            <option value="0">Danh tiếng</option>
                            <?php foreach($fameList as $key => $fame) {?>
                                <option value="<?=$key?>"><?=$fame?></option>
                            <?php } ?>
                        </select>
                        <svg class="arrow-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M7 10L17 10L12 15L7 10Z" fill="#F5F5F5"/>
                        </svg>
                    </div>
                </div>
                <div class="box-end"></div>
                <a href="/gio-hang" class="gradient-box-bottom cart-button" role="button" aria-label="Giỏ hàng">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" aria-hidden="true">
                        <g clip-path="url(#clip0_19_450)">
                            <path
                                    d="M7.33341 20.1667C7.83968 20.1667 8.25008 19.7563 8.25008 19.25C8.25008 18.7438 7.83968 18.3334 7.33341 18.3334C6.82715 18.3334 6.41675 18.7438 6.41675 19.25C6.41675 19.7563 6.82715 20.1667 7.33341 20.1667Z"
                                    stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                    d="M17.4167 20.1667C17.9229 20.1667 18.3333 19.7563 18.3333 19.25C18.3333 18.7438 17.9229 18.3334 17.4167 18.3334C16.9104 18.3334 16.5 18.7438 16.5 19.25C16.5 19.7563 16.9104 20.1667 17.4167 20.1667Z"
                                    stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                    d="M1.87915 1.87915H3.71248L6.15082 13.2642C6.24026 13.6811 6.47227 14.0538 6.80689 14.3182C7.14151 14.5825 7.55781 14.722 7.98415 14.7125H16.9492C17.3664 14.7118 17.7709 14.5688 18.0959 14.3072C18.4209 14.0455 18.6469 13.6808 18.7367 13.2733L20.2492 6.46248H4.69332"
                                    stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </g>
                        <defs>
                            <clipPath id="clip0_19_450">
                                <rect width="22" height="22" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                    <span class="noti total-cart" aria-label="Số lượng sản phẩm trong giỏ">0</span>
                </a>
                <!-- <button class="gradient-box-bottom hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path
                                d="M11.1284 2.5H2.50003C2.33886 2.50006 2.18118 2.54685 2.04607 2.6347C1.91096 2.72255 1.80422 2.84769 1.73878 2.99497C1.67334 3.14225 1.65201 3.30534 1.67738 3.46449C1.70274 3.62364 1.77371 3.77203 1.88169 3.89167L7.90253 10.5492C8.17964 10.8554 8.33317 11.2537 8.33336 11.6667V16.6667C8.33329 16.8215 8.37637 16.9733 8.45777 17.1051C8.53917 17.2368 8.65567 17.3433 8.79419 17.4125L10.4609 18.2458C10.5879 18.3093 10.7291 18.3393 10.8711 18.3329C11.013 18.3264 11.1509 18.2838 11.2717 18.2091C11.3925 18.1344 11.4922 18.03 11.5614 17.9059C11.6305 17.7818 11.6668 17.6421 11.6667 17.5V11.6667C11.6669 11.2537 11.8204 10.8554 12.0975 10.5492L13.1125 9.42583"
                                stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M13.3333 5H18.3333" stroke="white" stroke-width="1.5" stroke-linecap="round"
                              stroke-linejoin="round" />
                        <path d="M15.8333 2.5V7.5" stroke="white" stroke-width="1.5" stroke-linecap="round"
                              stroke-linejoin="round" />
                    </svg>
                </button> -->
                <div class="search-input gradient-box-bottom">
                    <label for="search" class="sr-only">Tìm kiếm cầu thủ</label>
                    <input type="input" placeholder="Tìm kiếm cầu thủ" id="search" aria-label="Nhập tên cầu thủ"/>
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none" aria-hidden="true">
                        <path
                                d="M17.9667 19.25L12.1917 13.475C11.7333 13.8417 11.2063 14.1319 10.6104 14.3458C10.0146 14.5597 9.38056 14.6667 8.70833 14.6667C7.04306 14.6667 5.63368 14.0899 4.48021 12.9365C3.32674 11.783 2.75 10.3736 2.75 8.70833C2.75 7.04306 3.32674 5.63368 4.48021 4.48021C5.63368 3.32674 7.04306 2.75 8.70833 2.75C10.3736 2.75 11.783 3.32674 12.9365 4.48021C14.0899 5.63368 14.6667 7.04306 14.6667 8.70833C14.6667 9.38056 14.5597 10.0146 14.3458 10.6104C14.1319 11.2063 13.8417 11.7333 13.475 12.1917L19.25 17.9667L17.9667 19.25ZM8.70833 12.8333C9.85417 12.8333 10.8281 12.4323 11.6302 11.6302C12.4323 10.8281 12.8333 9.85417 12.8333 8.70833C12.8333 7.5625 12.4323 6.58854 11.6302 5.78646C10.8281 4.98438 9.85417 4.58333 8.70833 4.58333C7.5625 4.58333 6.58854 4.98438 5.78646 5.78646C4.98438 6.58854 4.58333 7.5625 4.58333 8.70833C4.58333 9.85417 4.98438 10.8281 5.78646 11.6302C6.58854 12.4323 7.5625 12.8333 8.70833 12.8333Z"
                                fill="url(#paint0_linear_19_329)" />
                        <defs>
                            <linearGradient id="paint0_linear_19_329" x1="11" y1="2.75" x2="11" y2="19.25"
                                            gradientUnits="userSpaceOnUse">
                                <stop stop-color="white" />
                                <stop offset="1" stop-color="#B5974F" />
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
            </form>
            <div class="show-list-person" role="region" aria-live="polite" aria-label="Danh sách cầu thủ">
                <?php $this->load->view('front-end/ajax/show_list_person')?>
            </div>
        </div>
    </section>
    <?php if(isset($class_id)) { ?>
    <!-- End Player List Section -->
    <div class="equip-info-box">
        <p>
           <?=$description_2?>
        </p>

        <ul>
            <li><b>Số lượng cầu thủ:</b> <?=$total_person?></li>
            <li><b>Chỉ số tổng cao nhất:</b> <?=$ovr_max?></li>
            <li><b>Các vị trí nổi bật:</b> <?=$topPostText?></li>
            <li><b>Cầu thủ tiêu biểu:</b> <?=$listCauthu2?></li>
        </ul>
    </div>
    <?php } else {?>
        <?php $this->load->view('includes/box_content')?>
    <?php } ?>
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
    const input = document.getElementById('search');

    input.addEventListener('keydown', function(event) {
        if (event.key === 'Enter') {
            event.preventDefault(); // Ngăn form submit
            input.blur(); // Bỏ focus khỏi input
        }
    });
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
<div style="background-color: #000;display: flex;flex-direction: column;align-items: center;">
    <?php $this->load->view("includes/footer_v2"); ?>
</div>
</body>
</html>