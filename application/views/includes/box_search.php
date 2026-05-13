<div class="text-center">
    <!-- <div class="mb-2 pt-6 title">
        <h1>
            <img class="block mx-auto w-[220px] md:w-[260px] h-auto" src="/assets/images/logo.png?v=2" alt="niicolabs" width="260" height="45">
        </h1>
    </div>
    <h2 class="mt-3 md:text-lg title">EA SPORTS FC Players, Prices, and Squad Builder</h2> -->
    <div class="pd-search"></div>
    <div class="lg:block mt-12 search_home" data-js-selector="desktop-home-search-app" data-placeholder="Nhập tên cầu thủ..." data-more-button-base-url="/players/" data-theme="dark">

        <div class="">
            <div class="relative search-box--theme-dark">
                <div class="items-center">
                    <div class="relative flex-1 mb-20 flex">
                        <input type="search" name="name" class="bg-darkest-gray text-white border border-gray placeholder:text-faded-darker-gray rounded-lg pr-14 pl-4 flex-1 w-full appearance-none focus:outline-none focus:border-orange py-4 h-10 input-search" placeholder="Search for FC Online Garena..." autocomplete="off" value="">
                        <div class="absolute right-4 top-1/2 transform -translate-y-1/2">
                            <button class="border-0 bg-transparent w-8 h-8 text-faded-darker-gray leading-none btn-search" aria-label="Search" type="button">
                                <svg class="svg-icon svg-icon--size-sm" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                    <path fill="rgb(85, 204, 162)" d="M505 442.7L405.3 343c-4.5-4.5-10.6-7-17-7H372c27.6-35.3 44-79.7 44-128C416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c48.3 0 92.7-16.4 128-44v16.3c0 6.4 2.5 12.5 7 17l99.7 99.7c9.4 9.4 24.6 9.4 33.9 0l28.3-28.3c9.4-9.4 9.4-24.6.1-34zM208 336c-70.7 0-128-57.2-128-128 0-70.7 57.2-128 128-128 70.7 0 128 57.2 128 128 0 70.7-57.2 128-128 128z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <ul class="flex pt-4 flex-nowrap overflow-x-scroll md:overflow-auto gap-2 scrollable pb-2 whitespace-nowrap m-hidden" role="tablist" style="margin-bottom:20px">
            <li class="position-item" role="presentation" data-id="0">
                <button class=" button active" aria-label="Trending" data-selector="tabs__trigger" data-target="1" role="tab">
                    Tất cả
                    <span class="badge" data-js-selector="showoff-badge" data-showoff-tab-id="1"></span>
                </button>
            </li>
            <li class="position-item" role="presentation" data-id="1">
                <button class=" button" aria-label="Trending" data-selector="tabs__trigger" data-target="1" role="tab">
                    Hậu vệ
                    <span class="badge" data-js-selector="showoff-badge" data-showoff-tab-id="1"></span>
                </button>
            </li>
            <li class="position-item" role="presentation" data-id="2">
                <button class=" button" aria-label="Trending" data-selector="tabs__trigger" data-target="1" role="tab">
                    Tiền đạo
                    <span class="badge" data-js-selector="showoff-badge" data-showoff-tab-id="1"></span>
                </button>
            </li>
            <li class="position-item" role="presentation" data-id="3">
                <button class=" button" aria-label="Trending" data-selector="tabs__trigger" data-target="1" role="tab">
                    Tiền vệ
                    <span class="badge" data-js-selector="showoff-badge" data-showoff-tab-id="1"></span>
                </button>
            </li>
            <li class="position-item" role="presentation" data-id="4">
                <button class=" button" aria-label="Trending" data-selector="tabs__trigger" data-target="1" role="tab">
                    Thủ môn
                    <span class="badge" data-js-selector="showoff-badge" data-showoff-tab-id="1"></span>
                </button>
            </li>
        </ul>
    </div>
</div>
<div class="content-wrap fo4db-home bg-1 block-border" id="show-person">
    <?=$html_search?>
</div>
<style>
    @media only screen and (max-width: 600px) {
        .m-hidden {
            display: none
        }
    }

    .search_home {
        /* max-width: 800px;
    margin-left: auto;
    margin-right: auto; */
    }

    .search_home input::placeholder {
        color: #fff;
    }

    .search_home input {
        height: 46px;
        padding: 10px !important;
        background: #404040;
        border-color: #696969 !important;
        font-size: 15px;
    }

    .img_logo_search {
        width: 150px;
        height: auto;
        object-fit: contain;
        margin-right: 20px;
    }

    .focus\:border-orange:focus {
        --tw-border-opacity: 1;
        border-color: rgb(85, 204, 162) !important;
        border-color: rgb(85, 204, 162);
    }
</style>
<script>
    var listPosition = [{
            id: 2,
            name: "Tiền đạo",
            positions: ["ST", "CF", "LF", "RF"]
        },
        {
            name: "Tiền vệ",
            id: 2,
            positions: ["CAM", "CM", "CDM", "LM", "RM", "LW", "RW"]
        },
        {
            name: "Hậu vệ",
            id: 1,
            positions: ["CB", "RB", "LB", "RWB", "LWB", "SW"]
        },
        {
            id: 4,
            name: "Thủ môn",
            positions: ["GK"]
        },
    ];
    var page = 1;
    var limit = 20;
    var search = ''
    var positions = []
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
    $(".position-item").click(function() {
        var id = $(this).attr("data-id")
        positions = []
        for (var i = 0; i < listPosition.length; i++) {
            if (listPosition[i].id == id) {
                positions = listPosition[i].positions
            }
        }
        $(".position-item").find(".button").removeClass("active")
        $(this).find(".button").addClass("active")
        getSearch()
    })

    function getSearch() {
        var data = new FormData();
        data.append("q", search);
        data.append("page", page);
        data.append("positions", positions);
        data.append("limit", limit);
        $("#show-person").html('<div class="loader"></div>')
        $.ajax({
            url: '/api/person/search',
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "html",
            data: data,
            success: function(response) {
                $("#show-person").html(response)
            },
            error: function(xhr) {
                alert('Thất bại');
            }
        });
    }
    // getSearch()
    $(".btn-search").click(function() {
        search = $(this).closest(".search-box--theme-dark").find(".input-search").val()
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
</script>