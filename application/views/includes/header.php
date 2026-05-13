<header>
    <div class="container-v2">
        <div class="logo">
            <a href="/"><img src="/assets/images/logo.png" alt="logo" width="182" height="32" /></a>
        </div>
        <div class="menu">
            <div class="menu-item <?= isset($tab) && $tab == 0 ? "active" : "" ?>">
                <a class="title-menu" href="/">Trang chủ</a>
            </div>
            <div class="menu-item <?= isset($tab) && $tab == 1 ? "active" : "" ?>">
                <a href="/cau-thu">Cầu thủ</a>
            </div>
            <!-- <div class="menu-item <?= isset($tab) && $tab == 5 ? "active" : "" ?>">
                <a href="/nang-cap-the">Nâng cấp thẻ</a>
            </div> -->
            <!-- <div class="menu-item <?= isset($tab) && $tab == 3 ? "active" : "" ?>">
                <a href="/team-color">Team color</a>
            </div> -->
            <div class="menu-item <?= isset($tab) && $tab == 4 ? "active" : "" ?>">
                <a href="/squad-builder">Squad Builder</a>
            </div>
            <!-- <div class="menu-item <?= isset($tab) && $tab == 6 ? "active" : "" ?>">
                <a href="/tax-caculator">Tính thuế</a>
            </div>
            <div class="menu-item <?= isset($tab) && $tab == 7 ? "active" : "" ?>">
                <a href="/custom-card">Tạo thẻ</a>
            </div> -->
            <div class="menu-item relative">
                <button class="gradient-box-bottom" onclick="redirect('/gio-hang')" style="padding: 5px;border-radius: 10px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                        <g clip-path="url(#clip0_19_450)">
                            <path d="M7.33341 20.1667C7.83968 20.1667 8.25008 19.7563 8.25008 19.25C8.25008 18.7438 7.83968 18.3334 7.33341 18.3334C6.82715 18.3334 6.41675 18.7438 6.41675 19.25C6.41675 19.7563 6.82715 20.1667 7.33341 20.1667Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M17.4167 20.1667C17.9229 20.1667 18.3333 19.7563 18.3333 19.25C18.3333 18.7438 17.9229 18.3334 17.4167 18.3334C16.9104 18.3334 16.5 18.7438 16.5 19.25C16.5 19.7563 16.9104 20.1667 17.4167 20.1667Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M1.87915 1.87915H3.71248L6.15082 13.2642C6.24026 13.6811 6.47227 14.0538 6.80689 14.3182C7.14151 14.5825 7.55781 14.722 7.98415 14.7125H16.9492C17.3664 14.7118 17.7709 14.5688 18.0959 14.3072C18.4209 14.0455 18.6469 13.6808 18.7367 13.2733L20.2492 6.46248H4.69332" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </g>
                        <defs>
                            <clipPath id="clip0_19_450">
                                <rect width="22" height="22" fill="white"></rect>
                            </clipPath>
                        </defs>
                    </svg>
                    <div class="noti total-cart total-cart-head">1</div>
                </button>
            </div>
        </div>
    </div>
</header>
<style>
    .total-cart-head {
        position: absolute;
        top: -5px;
        right: -5px;
        background: red;
        padding: 0px 5px;
        border-radius: 100%;
    }
    .relative {
        position:relative
    }
</style>
