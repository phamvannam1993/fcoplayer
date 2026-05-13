<div class="modal-overlay-confirm" id="confirmModal">
  <div class="modal-box">
    <div class="modal-icon">⚠️</div>

    <p class="modal-title">Xác nhận xóa dữ liệu</p>

    <p class="modal-message">
       Bạn có chắc chắn muốn xóa dữ liệu này không?
    </p>

    <div class="modal-actions">
      <button class="btn btn-cancel" onclick="closeModal()">Hủy</button>
      <button class="btn btn-confirm" onclick="confirmAction()">Xác nhận</button>
    </div>
  </div>
</div>

<div class="modal-overlay modal-search" id="playerModal">
<div class="content-modal">
  <div class="modal">
    <div class="modal-header">
      <p class="modal-title">FC ONLINE PLAYERS</p>
      <button class="close-btn" style="padding: 3px 6px; font-size: 12px; font-weight: 500; border-radius: 6px; background: #0d2331; border: 1px solid #2b79d1; color: #cfe7ff; cursor: pointer; transition: all 0.2s ease;">
        Đóng
      </button>
    </div>
    <div class="modal-filters" id="fo4squad-formsearch">
      <div class="filter-group">
        <label></label>
        <div class="search-box">
        <div class="input-group mb-2"><input type="text" placeholder="Messi, Ronaldo" class="form-control rounded-0" id="fosPlayerName2"> 
            <button type="button" class="px-lg-4 btn btn-dark bg-fo-menu rounded-0 btn-submit btn-fa"></button> 
            <button type="button" data-bs-toggle="collapse" onclick="showHideClass()" data-bs-target="#inputExtended" class="px-lg-4 btn btn-dark bg-fo-menu rounded-0 inputExtended btn-fa btn-advance active" data-id="1">
            LESS
            </button>
            <button type="button" class="px-lg-4 btn btn-dark bg-fo-menu rounded-0 btn-reset btn-fa" id= "foformsearch-reset"></button> 
        </div>
      </div>
      <?php
        // $positions = [
        //   1421 => 'ST',
        //   1423 => 'LW',
        //   1424 => 'RW',
        //   1422 => 'CF',
        //   1426 => 'CAM',
        //   1428 => 'LM',
        //   1429 => 'RM',
        //   1425 => 'CM',
        //   1427 => 'CDM',
        //   1434 => 'LWB',
        //   1433 => 'RWB',
        //   1432 => 'LB',
        //   1431 => 'RB',
        //   1430 => 'CB',
        //   1420 => 'GK',
        //     // 1496 => 'LF',
        //     // 1497 => 'RF',
        //     // 1498 => 'SW',
        // ];
        $positions = [
          'st' => 'ST',
          'lw' => 'LW',
          'rw' => 'RW',
          'cf' => 'CF',
          'cam' => 'CAM',
          'lm' => 'LM',
          'rm' => 'RM',
          'cm' => 'CM',
          'cdm' => 'CDM',
          'lwb' => 'LWB',
          'rwb' => 'RWB',
          'lb' => 'LB',
          'rb' => 'RB',
          'cb' => 'CB',
          'gk' => 'GK',
            // 1496 => 'LF',
            // 1497 => 'RF',
            // 1498 => 'SW',
        ];
      ?>
      <div class="filter-tags pos-list">
        <?php foreach($positions as $key => $value) { ?>
          <button data-id="<?=$key?>" class="pos-item"><?=$value?></button>
          <?php } ?>
        </div>
      </div>

      <div class="filter-group">
        <div class="filter-tags box-class">
        <?php foreach($tournaments as $tournament) {?>
           <img data-id="<?=$tournament['tournament_id']?>" alt="Mùa thẻ <?=$tournament['short_name']?>" src="https://cdn.fcoplayers.com/<?=$tournament['icon']?>" class="badgedss" style="cursor: pointer;" />
          <?php } ?>
        </div>
      </div>
    </div>
    <div class="panel-wrap">
      <div class="panel">
          <div class="topbar">
            <div class="left">
              <div class="meta">OVR <span>|</span> DESC</div>
            </div>
            <div class="tabs" id="tabsSelect">
                <!-- FP -->
                <div class="tab-select">
                  <button class="tab active" type="button" data-label>
                    <span>LƯƠNG</span><span class="caret">▾</span>
                  </button>

                  <div class="tab-menu tab1">
                    <div class="tab-menu-head">Chi Tiết</div>
                    <ul class="tab-menu-list">
                      <li class="opt selected" data-value="pay">Lương</li>
                      <li class="opt" data-value="ovr">OVR</li>
                      <?php foreach ($attr_names as $property => $label): ?>
                        <?php
                            $base = isset($person->$property) ? $person->$property : 0;
                            $level = 3; // mặc định level 3 khi load trang
                            $adjusted = $base + $level;
                        ?>
                        <li class="opt" data-value="<?=$property?>" data-tab="1"><?= $label ?></li>
                      <?php endforeach; ?>
                    </ul>
                  </div>

                  <input type="hidden" name="fp_option" value="FP">
                </div>

                <!-- OVR -->
                <div class="tab-select">
                  <button class="tab" type="button" data-label>
                    <span>OVR</span><span class="caret">▾</span>
                  </button>

                  <div class="tab-menu tab2">
                    <div class="tab-menu-head">Chi Tiết</div>
                    <ul class="tab-menu-list">
                     <li class="opt" data-value="pay">Lương</li>
                      <li class="opt selected" data-value="ovr">OVR</li>
                      <?php foreach ($attr_names as $property => $label): ?>
                        <?php
                            $base = isset($person->$property) ? $person->$property : 0;
                            $level = 3; // mặc định level 3 khi load trang
                            $adjusted = $base + $level;
                        ?>
                        <li class="opt" data-value="<?=$property?>" data-tab="2"><?= $label ?></li>
                      <?php endforeach; ?>
                    </ul>
                  </div>

                  <input type="hidden" name="ovr_option" value="OVR">
                </div>

                <!-- Thể lực -->
                <div class="tab-select">
                  <button class="tab" type="button" data-label>
                    <span>Thể lực</span><span class="caret">▾</span>
                  </button>

                  <div class="tab-menu tab3">
                    <div class="tab-menu-head">Chi Tiết</div>
                    <ul class="tab-menu-list">
                    <li class="opt" data-value="pay">Lương</li>
                      <li class="opt" data-value="ovr">OVR</li>
                      <?php foreach ($attr_names as $property => $label): ?>
                        <?php
                            $base = isset($person->$property) ? $person->$property : 0;
                            $level = 3; // mặc định level 3 khi load trang
                            $adjusted = $base + $level;
                        ?>
                        <li class="opt <?=$property == 'stamina' ? 'selected' : ''?>" data-value="<?=$property?>" data-tab="3"><?= $label ?></li>
                      <?php endforeach; ?>
                    </ul>
                  </div>

                  <input type="hidden" name="fitness_option" value="THE_LUC">
                </div>
              </div>

          </div>
          <div class="headrow">
            <div class="cols">
              <div class="col"></div>

              <div class="spacer"></div>

              <div class="col thin label-tab1">LƯƠNG</div>
              <div class="col thin label-tab2">OVR</div>
              <div class="col thin label-tab3">THỂ LỰC</div>
            </div>
          </div>
      </div>
    </div>

    <div class="player-list" id="player-list">
    </div>
    </div>
  </div>
</div>
<style>
.close-btn:hover {
    background: #2b79d1!important;
    color: white!important;
}
:root{
      --bg-1:#121417;
      --bg-2:#2c3036;
      --bg-3:#3b4047;
      --text-dim:#8d95a0;
      --text:#cfd6de;
      --gold:#d7ad2a;
      --gold-2:#f2e15a;
      --btn:#4b5058;
      --btn-2:#5a606a;
      --shadow:0 10px 30px rgba(0,0,0,.35);
    }

    .panel{
      width:min(1400px, 100%);
      /* background:linear-gradient(#0f1114, #0b0d10); */
      border-radius:6px;
      overflow:hidden;
      box-shadow:var(--shadow);
      border:1px solid rgba(255,255,255,.05);
    }
    .num-pay {
      width: 18px;
      text-align: center;
    }
    .modal-search .box-items {
      display: flex !important;
      justify-content: flex-start;
    }
    /* Top bar */
    .topbar{
      display:flex;
      align-items:center;
      justify-content:space-between;
      padding:14px 18px 10px;
      background:#161e22;
    }

    .left{
      display:flex;
      align-items:center;
      gap:14px;
    }
    input#fosPlayerName2 {
      height: 32px;
      margin-top: 1px;
      border: none;
      background: #666c74;
      color: #aaa;
      /* box-shadow: inset 0 5px rgba(0, 0, 0, .1); */
    }
    input#fosPlayerName2::placeholder {
      color: #aaa;
    }
    input#fosPlayerName2:hover {  
      background: #fff;
    }
    .modal-search .badge {
      background: unset;
      box-shadow: unset;
      border: none;
    }
    .modal-search .badge img { 
      width: 20px;
    }
    .btn-fa.btn-advance {
      background: #1c8ea0;
      background-color:#1c8ea0 !important;
      width: 60px;
    }
    .btn-submit,
    .btn-reset {
      margin-left: 5px;
    }
    .btn-submit:before {
      content: "\f002";
      font-size: 1em;
      right: -2px;
      position: relative;
    }
    button#foformsearch-reset {
      border-color: #dc3545;
      background: red;
      height: 31px;
      margin-top: 1px;
    }
    .btn-fa:after, .btn-fa:before {
      font-family: Font Awesome\ 5 Free, Font Awesome\ 5 Brands;
      font-weight: 900;
    }
    .btn-advance:after {
      content: "\f13a";
      position: absolute;
      bottom: -10px;
      right: 33%;
      color: #fff000;
    }
    .btn-advance.active:after {
      content: "\f139";
      position: absolute;
      bottom: -10px;
      right: 33%;
      color: #eee;
    }
    .badge{
      font-weight:700;
      letter-spacing:.5px;
      font-size:18px;
      color:#e7e7e7;
      background:rgba(255,255,255,.06);
      border:1px solid rgba(255,255,255,.08);
      padding:6px 10px;
      border-radius:6px;
    }

    .meta{
      font-weight:700;
      font-size:13px;
      color:#c9cfd8;
      opacity:.9;
    }
    .meta span{
      color:#9aa3ad;
      font-weight:700;
    }

    .tabs{
      display:flex;
      position: absolute;
      gap:10px;
      margin-left: 44%;
    }
    .tab.active{
      background:linear-gradient(180deg, #6b727c, #4e545d);
    }
    .tabs{
  display:flex;
  gap:10px;
}

/* giữ style tab như bạn đang có (có thể thay lại màu theo UI bạn) */
.tab{
  font-size: 13px;
  justify-content:center;
  min-width:120px;
  height:28px;
  border-radius:5px;
  border:1px solid rgba(255,255,255,.10);
  background:linear-gradient(180deg, #5a606a, #4b5058);
  color:#d8dee6;
  font-weight:800;
  letter-spacing:.5px;
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:0 12px 0 14px;
  box-shadow: inset 0 1px 0 rgba(255,255,255,.10);
  cursor:pointer;
  user-select:none;
}
.tab.active{
  background:linear-gradient(180deg, #6b727c, #4e545d);
}
.tab .caret{ opacity:.9; }

/* dropdown container */
.tab-select{ position:relative; }

/* menu giống ảnh */
.tab-menu{
  position:absolute;
  top:52px;
  left:0;
  border-radius:12px;
  border:1px solid rgba(255,255,255,.18);
  background:linear-gradient(180deg, #30343a, #2a2e34);
  box-shadow:0 18px 40px rgba(0,0,0,.45);
  padding:10px 0;
  display:none;
  z-index:9999;
}
.tab-select.open .tab-menu{ display:block; }

.tab-menu-head{
  padding: 5px 10px;
  color: #cfd3da;
  font-weight: 800;
  opacity: .95;
  font-size: 13px;
  padding-top: 0px;
}

.tab-menu-list{
  list-style: none;
  margin: 0;
  padding: 0;
  max-height: 300px;
  overflow: auto;
}

.box-items {
  gap: 135px;
    margin-left: 35%;
    position: absolute;
    width: 50px;
}
.tab-item {
  font-size: 16px;
  font-weight: 700;
  padding: 0 10px;
  width: 30px;
  line-height: 40px;
}
.opt{
  position: relative;
  padding: 10px 10px 10px 30px;
  font-size: 13px;
  color: #e6e6e6;
  cursor: pointer;
  user-select: none;
  line-height: 1.15;
  width: 140px;
}
.box-items .pay {
  position: relative;
  display: inline-block;
  line-height: 32px;
  height: 35px;
  width: 35px;
  border-radius: 50%;
  background: url(/assets/images/fp-bg.png);
  background-size: contain;
  padding: 0 8px;
  font-size: 14px;
}

.opt.selected{
  background:#2f61c9;
  border-radius:8px;
  margin:0 10px;
}
.opt.selected::before{
  content:"✓";
  position:absolute;
  left:14px;
  top:50%;
  transform:translateY(-50%);
  font-weight:900;
  color:#fff;
}

.tab-menu-list::-webkit-scrollbar{ width:10px; }
.tab-menu-list::-webkit-scrollbar-thumb{
  background:rgba(255,255,255,.18);
  border-radius:10px;
  border:2px solid rgba(0,0,0,0);
  background-clip:padding-box;
}

    /* Header row */
    .headrow{
      position:relative;
      background:#161e22;
      padding: 0px 18px 10px;
      border-top:1px solid rgba(255,255,255,.06);
    }

    .cols{
      display:flex;
      align-items:flex-end;
      gap:20px;
      font-weight:900;
      letter-spacing:1px;
    }

    .col{
      color:#aab2bc;
      font-size:16px;
      line-height:1;
      position:relative;
      padding-top:10px;
    }

    /* 2 mũi tên nhỏ như sort icon */
    .col.sort::before,
    .col.sort::after{
      content:"";
      position:absolute;
      top:0;
      width:0;height:0;
      border-left:6px solid transparent;
      border-right:6px solid transparent;
      opacity:.35;
    }
    .col.sort::before{
      left:2px;
      border-bottom:8px solid rgba(255,255,255,.55);
    }
    .col.sort::after{
      left:18px;
      border-bottom:8px solid rgba(255,255,255,.55);
    }

    .spacer{
      flex:1;
    }

    .salary{
      color:var(--gold-2);
      font-size:16px;
      transform:translateY(2px);
      text-shadow:0 1px 0 rgba(0,0,0,.35);
      margin-right:24px;
    }

    .thin{
      color:#9aa3ad;
      font-size:16px;
    }

    /* Gold underline */
    .headrow::after{
      content:"";
      position:absolute;
      left:0; right:0;
      bottom:0;
      height:3px;
      /* background:var(--gold); */
      opacity:.95;
    }

    /* Demo container spacing */
    .panel-wrap{ width:100%; }

    /* Mobile */
    body {
  font-family: "Archivo", sans-serif;
  color: #fff;
}
.input-group {
    position: relative;
    display: flex;
    flex-wrap: wrap;
    align-items: stretch;
    width: 100%;
}
.form-control {
    display: block;
    width: 100%;
    padding: .375rem .75rem;
    font-size: 1rem;
    font-weight: 400;
    line-height: 1.5;
    color: #212529;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #ced4da;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    border-radius: .375rem;
    transition: border-color .15s 
ease-in-out, box-shadow .15s 
ease-in-out;
}
.input-group>.form-control, .input-group>.form-floating, .input-group>.form-select {
    position: relative;
    flex: 1 1 auto;
    width: 1%;
    min-width: 0;
}
.input-group .btn {
    position: relative;
    z-index: 2;
}
.search-box .btn {
    --bs-btn-padding-x: 0.75rem;
    --bs-btn-padding-y: 0.375rem;
    --bs-btn-font-family: ;
    --bs-btn-font-size: 13px;
    --bs-btn-font-weight: 400;
    --bs-btn-line-height: 1.5;
    --bs-btn-color: #212529;
    --bs-btn-bg: transparent;
    --bs-btn-border-width: 1px;
    --bs-btn-border-color: transparent;
    --bs-btn-border-radius: 0.375rem;
    --bs-btn-hover-border-color: transparent;
    --bs-btn-box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.15), 0 1px 1px rgba(0, 0, 0, 0.075);
    --bs-btn-disabled-opacity: 0.65;
    --bs-btn-focus-box-shadow: 0 0 0 0.25rem rgba(var(--bs-btn-focus-shadow-rgb), .5);
    display: inline-block;
    padding: var(--bs-btn-padding-y) var(--bs-btn-padding-x);
    font-family: var(--bs-btn-font-family);
    font-size: var(--bs-btn-font-size);
    font-weight: var(--bs-btn-font-weight);
    line-height: var(--bs-btn-line-height);
    color: var(--bs-btn-color);
    text-align: center;
    text-decoration: none;
    vertical-align: middle;
    cursor: pointer;
    -webkit-user-select: none;
    -moz-user-select: none;
    user-select: none;
    border: var(--bs-btn-border-width) solid var(--bs-btn-border-color);
    border-radius: var(--bs-btn-border-radius);
    background-color: var(--bs-btn-bg);
    transition: color .15s 
ease-in-out, background-color .15s 
ease-in-out, border-color .15s 
ease-in-out, box-shadow .15s 
ease-in-out;
}
.rounded-0 {
    border-radius: 0 !important;
}
.search-box button,
.search-box input {
  border-radius: .25rem !important;
}
.search-box .btn-dark {
    --bs-btn-color: #fff;
    --bs-btn-bg: #212529;
    --bs-btn-border-color: #212529;
    --bs-btn-hover-color: #fff;
    --bs-btn-hover-bg: #424649;
    --bs-btn-hover-border-color: #373b3e;
    --bs-btn-focus-shadow-rgb: 66, 70, 73;
    --bs-btn-active-color: #fff;
    --bs-btn-active-bg: #4d5154;
    --bs-btn-active-border-color: #373b3e;
    --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
    --bs-btn-disabled-color: #fff;
    --bs-btn-disabled-bg: #212529;
    --bs-btn-disabled-border-color: #212529;
    margin-top: 0px;
}
.pl-lg-4, .px-lg-4 {
    padding-left: 10px !important;
    padding-right: 10px !important;
}
.search-box .bg-fo-menu {
    background-color:#45464d;
    height: 33px;
    text-transform: uppercase;
}
.rounded-0 {
    border-radius: 0 !important;
}

/* .content-modal::before {
  content: "";
    display: block;
    width: calc(100% + 8px);
    height: 50px;
    z-index: -1;
    background: #c90;
    border-radius: 8px 8px 0 0;
    position: absolute;
    top: 45px;
    max-width: 838px;
    max-height: 80vh;
    justify-content: center;
    display: flex;
    padding: 10px 20px;
    margin-left: -4px;
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
} */

/* .content-modal::after {
  content: "";
    display: block;
    width: calc(100% + 8px);
    height: 50px;
    z-index: -1;
    background: #c90;
    border-radius: 8px;
    position: absolute;
    bottom: 46px;
    max-width: 838px;
    max-height: 80vh;
    justify-content: center;
    display: flex;
    padding: 10px 20px;
    margin-left: -4px;
    border-top-left-radius: 0;
    border-top-right-radius: 0;
} */

.btn-fa::before, .btn-fa::after {
    font-family: "Font Awesome 5 Free", "Font Awesome 5 Brands";
    font-weight: 900;
}
.modal-search,
.modal-thay-cau-thu{
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.85);
  display: none;
  justify-content: center;
  align-items: flex-start;
  z-index: 999999;
  height: 100dvh;
  margin-top: 0;
  padding: 10px 8px;
  box-sizing: border-box;
  overflow-y: auto;
  overflow-x: hidden;
  -webkit-overflow-scrolling: touch;
  overscroll-behavior: contain;
}
.filter-tags button.active,
.filter-tags button:hover {
    background: #41a01c;
}
.modal-search .modal,
.modal-thay-cau-thu .modal {
  max-width: 830px;
  max-height: 700px;
  background: #1A2C38;
  border-radius: 8px;
  padding: 10px 20px;
  overflow: hidden;
  display: none;
  flex-direction: column;
  position: relative;
  padding-top: 0px;
  margin-top: 65px;
}

.show.modal-search,
.show.modal-thay-cau-thu,
.show.modal-thay-cau-thu .modal,
.show.modal-search .modal {
    display:flex !important
}
.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid rgba(255, 215, 0, 0.3);
  padding: 5px 0px;
}

.modal-header h2,
.modal-title {
  font-size: 20px;
  letter-spacing: 0.5px;
  font-weight: bold;
  color: #fff;
}
a.detail {
  z-index: 9999 !important;
}
.close-btn {
  background: none;
  color: #45464e;
  font-size: 1.8rem;
  border: none;
  cursor: pointer;
}
.close-btn:hover {
  color:#fff;
}
.filter-group {
  margin-bottom: 15px;
  position: relative;
  font-size: 16px;
  font-weight: 400;
}
.pr-lg-4, .px-lg-4 { 
  padding: auto;
}

.filter-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 7px;
  margin-top: 6px;
}
.pos-list {
  gap: 5px;
  justify-content: center;
}
.filter-tags button {
    background: #44464c;
    border: none;
    color: #111;
    font-weight: 600;
    padding: 0px 12px;
    border-radius: 4px;
    cursor: pointer;
    border: 0.4px solid;
    border-image-source: linear-gradient(180deg, #1B1E29 0%, #1a2c38 100%);
    font-size: 13px;
    color: #fff;
}
.modal-search .player-list {
  overflow-y: auto;
  flex: 1;
  padding-right: 8px;
  margin-top: 10px;
}
.modal-search .player-list { 
  min-height: 250px;
}
.player-list::-webkit-scrollbar {
  width: 6px;
}
.player-list::-webkit-scrollbar-thumb {
  background-color: #a8904b;
  border-radius: 10px;
}
.player-list::-webkit-scrollbar-track {
  background-color: #1e1e28;
}
.box-class {
  background: #161e22;
  padding: 10px;
  border-radius: 6px;
}
.player-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  /* background: #1c272d; */
  /* background: #333333;  */
  background: #161e22;
  border-bottom: 1px solid rgba(255, 215, 0, 0.2);
  padding: 5px 12px;
  border-radius: 6px;
  margin-bottom: 5px;
  transition: background 0.2s;
}
.player-photo {
  width: 30px;
  height: 30px;
  border-radius: 50%;
  object-fit: cover;
}

.player-info {
  flex: 1;
  padding-left: 40px;
  position: relative;
}

.player-meta {
  display: flex;
  align-items: center;
  gap: 6px;
}
span.player-level {
    font-size: 8px;
    position: absolute;
    left: 10px;
    background-image: url(/assets/images/show_level.png);
    background-size: cover;
    background-repeat: no-repeat;
    background-position: top;
    text-align: center;
    width: 13px;
    top: 17px;
    height: 15px;
    line-height: 13px;
    color: rgba(181, 151, 79, 1);
}

.hidden {
  display: none !important;
}
.badge {
    width: 40px;
    color: #fff;
    padding: 2px 6px;
    border-radius: 4px;
    font-size: 10px;
    position: absolute;
    left: 4px;
    top: -4px;
}
strong.player-name {
  font-size: 14px;
    margin-left: 10px;
}
.player-stars img {
    width: 12px;
}

.player-stars {
    display: flex;
}

.add-btn {
  background: none;
  color: #a8904b;
  font-size: 25px;
  font-weight: bold;
  border: none;
  cursor: pointer;
  width: 20px;
  transition: transform 0.2s;
}
.add-btn:hover {
  transform: scale(1.2);
}
.box-class .active {
  border: 0.5px solid #d6b86a;
  box-shadow: 0 0 10px rgba(214,184,106,0.8);
  background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
  opacity: 1;
  transform: scale(1.1);
}
.box-class img.badgedss {
  width: 30px;
  height: 24px;
}
@media (min-width: 900px){ 
  .filter-group { 
    width: 790px;
  }
}

@media (max-width: 900px){ 
  .box-items { 
    gap: 110px;
  }
  .tabs { 
    margin-left: 38%;
  }
}
@media (max-width: 767px){
      .tab{ min-width:90px; }
      .col{ font-size:10px; }
      .salary{ font-size:24px; margin-right:10px; }
      .meta{ font-size:16px; }
      .badge{ font-size:16px; }
      .cols { 
        gap: 10px;
      }
      .num-pay { 
        width: 13px;
      }
      .tab-menu { 
        top: 30px;
      }
      .opt { 
        padding:10px;
        font-size: 10px;
        width: 90px;
      }
      .box-items { 
        gap: 40px;
      }
      .tabs { 
        margin-left: 25%;
      }
    }

    @media (max-width: 450px){ 
      .meta {
        font-size: 8px;
      }
      .filter-tags button {
        font-size: 12px;
        padding: 0px 5px;
        border-radius: 2px;
        margin-top: 0px;
      }
      .modal-search .modal,
      .modal-thay-cau-thu .modal { 
        margin-top:25px;
      }
      .filter-tags {
        gap: 5px;
        padding: 5px;
      }
      .modal-search .badge img {
        margin-top: -5px;
      }
      .box-class img.badgedss {
        height: 16px;
      }
      .modal-header h2, .modal-title {
        font-size: 13px;
      }
      .filter-group {
        margin-bottom: 0px;
      }
      .search-box {
        margin-top: -15px;
      }
      .modal-search, .modal-thay-cau-thu {
        margin-top: 40px;
      }
      .modal-search .player-list {
        margin-bottom: 0px;
      }
      .modal-search .modal, .modal-thay-cau-thu .modal {
        padding: 5px 10px;
        border-radius: 3px;
      }
      .panel-wrap,
      .box-tab-2,
      .box-tab-3 {
        display: none;
      }
      /* .panel-wrap {
        display: none;
      } */
      .modal-search .player-list {
        min-height: 280px;
      }
      .tab-menu {
        top: 20px;
      }
      .tab-menu.tab3 {
        left: -20px;
      }
      .opt { 
        width: 70px;
        padding: 10px 10px 10px 10px;
        font-size: 10px;
      }
      .opt.selected::before {
        display: none;
      }
      .tab-menu-head {
        font-size: 10px;
      }
      .tabs {
        margin-left: 18%;
        gap: 3px;
      }
      .cols {
        align-items: flex-start;
      }
      .tab {
        min-width: 63px;
        font-size: 8px;
        height: 15px;
      }
      .col {
        font-size: 8px;
      
      }
      .label-tab1 {

      }
      .label-tab2 {
        
      }
      .label-tab3 {
      
      }
      .spacer {
        display:none
      }
      .cols { 
        gap: 0px;
        display: none;
      }
      .box-items {
        gap: 10px;
        margin-left: 60%;
        position: absolute;
        width: 50px;
      }
      .tab-item { 
        font-size: 12px;
        line-height: 25px;
        width: 25px;
      }
      .box-items .pay {
          line-height: 25px;
          height: 25px;
          width: 25px;
          padding: 0 6px;
          font-size: 10px;
      }
      .badge { 
        width: 30px;
        padding: 2px;
        font-size: 10px;
        background: unset;
        border: none;
      }
      .badge img {  
        width: 20px;
      }
      strong.player-name {
        font-size: 10px;
        margin-left: 10px;
      }
      .modal-search,
      .modal-thay-cau-thu { 
        height: 700px;
      }
      .modal-search .modal, .modal-thay-cau-thu .modal {
        max-height: 630px;
      }
      .close-btn {
        font-size: 20px;
      }
    }
</style>

<script>
  var tab1 = 'pay';
  var tab2 = 'ovr';
  var tab3 = 'stamina';
  var lableTab1 = 'LƯƠNG';
  var lableTab2 = 'OVR';
  var lableTab3 = 'THỂ LỰC';
  const root = document.getElementById('tabsSelect');
  const selects = Array.from(root.querySelectorAll('.tab-select'));

  function closeAll(except = null){
    selects.forEach(s => {
      if (s !== except) s.classList.remove('open');
    });
  }

  selects.forEach(sel => {
    const btn = sel.querySelector('.tab');
    const labelSpan = btn.querySelector('span'); // span đầu tiên
    const hidden = sel.querySelector('input[type="hidden"]');
    const opts = Array.from(sel.querySelectorAll('.opt'));

    btn.addEventListener('click', (e) => {
      const isOpen = sel.classList.contains('open');
      closeAll(sel);
      sel.classList.toggle('open', !isOpen);
      // set active tab
      root.querySelectorAll('.tab').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      e.stopPropagation();
    });

    opts.forEach(o => {
      o.addEventListener('click', (e) => {
        opts.forEach(x => x.classList.remove('selected'));
        o.classList.add('selected');
       
        // đổi text trên tab thành option đang chọn
        labelSpan.textContent = o.textContent.trim();

        // set value hidden
        hidden.value = o.dataset.value || o.textContent.trim();

        sel.classList.remove('open');
        e.stopPropagation();
        tab1 = $(".tab1").find('.selected').attr('data-value')
        tab2 = $(".tab2").find('.selected').attr('data-value')
        tab3 = $(".tab3").find('.selected').attr('data-value')

        lableTab1 = $(".tab1").find('.selected').text()
        lableTab2 = $(".tab2").find('.selected').text()
        lableTab3 = $(".tab3").find('.selected').text()
        updateValue()
      });
    });
  });

  function updateValue() {
    console.log(tab1, tab2, tab3)
    $(".box-tab-1").removeClass('hidden')
    $(".box-tab-1").addClass('hidden')
    $(".box-tab-1."+tab1).removeClass('hidden')

    $(".box-tab-2").removeClass('hidden')
    $(".box-tab-2").addClass('hidden')
    $(".box-tab-2."+tab2).removeClass('hidden')

    $(".box-tab-3").removeClass('hidden')
    $(".box-tab-3").addClass('hidden')
    $(".box-tab-3."+tab3).removeClass('hidden')

    $(".label-tab1").text(lableTab1.toLocaleUpperCase())
    $(".label-tab2").text(lableTab2.toLocaleUpperCase())
    $(".label-tab3").text(lableTab3.toLocaleUpperCase())
  }

  // click ngoài đóng
  document.addEventListener('click', () => closeAll());
  // ESC đóng
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeAll();
  });
  function showHideClass() {
   var id = $(".inputExtended").attr('data-id')
   if(id == 1) {
    $(".inputExtended").text('More')
    $(".inputExtended").removeClass('active')
    $(".modal-search .box-class").addClass('hidden')
    $(".inputExtended").attr('data-id', 2)
   } else {
    $(".inputExtended").text('Less')
    $(".modal-search .box-class").removeClass('hidden')
    $(".inputExtended").addClass('active')
    $(".inputExtended").attr('data-id', 1)
   }
  }
</script>
