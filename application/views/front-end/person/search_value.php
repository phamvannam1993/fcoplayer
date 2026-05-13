<div class="select-group-wrap inputmb">
    <div class="formposwrap text-center">
        <div class="posinputwrap"><label class="mx-1 mx-lg-2 foinputcheck fw"><input type="checkbox" name="pos[]" value="1421"><b>ST</b></label><label class="mx-1 mx-lg-2 foinputcheck fw"><input type="checkbox" name="pos[]" value="1422"><b>CF</b></label><label class="mx-1 mx-lg-2 foinputcheck fw"><input type="checkbox" name="pos[]" value="1423"><b>LW</b></label><label class="mx-1 mx-lg-2 foinputcheck fw"><input type="checkbox" name="pos[]" value="1424"><b>RW</b></label><label class="mx-1 mx-lg-2 foinputcheck mf"><input type="checkbox" name="pos[]" value="1425"><b>CM</b></label><label class="mx-1 mx-lg-2 foinputcheck mf"><input type="checkbox" name="pos[]" value="1426"><b>CAM</b></label><label class="mx-1 mx-lg-2 foinputcheck mf"><input type="checkbox" name="pos[]" value="1427"><b>CDM</b></label><label class="mx-1 mx-lg-2 foinputcheck mf"><input type="checkbox" name="pos[]" value="1428"><b>LM</b></label><label class="mx-1 mx-lg-2 foinputcheck mf"><input type="checkbox" name="pos[]" value="1429"><b>RM</b></label><label class="mx-1 mx-lg-2 foinputcheck df"><input type="checkbox" name="pos[]" value="1430"><b>CB</b></label><label class="mx-1 mx-lg-2 foinputcheck df"><input type="checkbox" name="pos[]" value="1431"><b>RB</b></label><label class="mx-1 mx-lg-2 foinputcheck df"><input type="checkbox" name="pos[]" value="1432"><b>LB</b></label><label class="mx-1 mx-lg-2 foinputcheck df"><input type="checkbox" name="pos[]" value="1433"><b>RWB</b></label><label class="mx-1 mx-lg-2 foinputcheck df"><input type="checkbox" name="pos[]" value="1434"><b>LWB</b></label><label class="mx-1 mx-lg-2 foinputcheck gk"><input type="checkbox" name="pos[]" value="1420"><b>GK</b></label><label class="mx-1 mx-lg-2 foinputcheck lf"><input type="checkbox" name="pos[]" value="1496"><b>LF</b></label><label class="mx-1 mx-lg-2 foinputcheck rf"><input type="checkbox" name="pos[]" value="1497"><b>RF</b></label><label class="mx-1 mx-lg-2 foinputcheck sw"><input type="checkbox" name="pos[]" value="1498"><b>SW</b></label></div>
    </div>
    <div class="seasonswrap text-left">
        <div class="classwrap">
        <?php foreach($tournaments as $item) { ?>
        <label title="<?=$item["name"]?>" class="foinputcheck <?=$item["tournament_id"]?>">
            <input type="checkbox" name="class[]" value="<?=$item["tournament_id"]?>"> 
            <b><img alt="" src="/<?=$item["icon"]?>" class="badgedss"></b>
        </label>
        <?php } ?>
        </div>
    </div>
    <div class="custom-form-input">
        <div class="row">
        <div class="col-md-3 col-6">
            <div class="mb-1 row">
                <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">Team color 1</div>
                </div>
                <div class="d-flex col-7">
                    <select name="league1" class="form-control form-control-sm">
                    <option value="">Giải đấu</option>
                    <?php foreach($league as $lea) {?>
                        <option value="<?=$lea["league_id"]?>"><?=$lea["name"]?></option>
                    <?php } ?>
                    </select>
                </div>
            </div>
            <div class="mb-1 row">
                <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">Đội 1</div>
                </div>
                <div class="d-flex col-7">
                    <select name="team1" class="form-control form-control-sm">
                    <option value="">--Chọn--</option>
                    <?php foreach($teams as $team) {?>
                        <option value="<?=$team["team_id"]?>"><?=$team["name"]?></option>
                    <?php } ?>
                    </select>
                </div>
            </div>
            <div class="mb-1 row">
                <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">Team color 2</div>
                </div>
                <div class="d-flex col-7">
                    <select name="league2" class="form-control form-control-sm">
                    <option value="">Giải đấu</option>
                    <?php foreach($league as $lea) {?>
                        <option value="<?=$lea["league_id"]?>"><?=$lea["name"]?></option>
                    <?php } ?>
                    </select>
                </div>
            </div>
            <div class="mb-1 row">
                <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">Đội 2</div>
                </div>
                <div class="d-flex col-7">
                    <select name="team2" class="form-control form-control-sm">
                    <option value="">--Chọn--</option>
                    <?php foreach($teams as $team) {?>
                        <option value="<?=$team["team_id"]?>"><?=$team["name"]?></option>
                    <?php } ?>
                    </select>
                </div>
            </div>
            <div class="mb-1 row">
                <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">Lục địa</div>
                </div>
                <div class="d-flex col-7">
                    <select name="nation" class="form-control form-control-sm">
                    <option value="">--Chọn--</option>
                    <option value="660">Europe</option>
                    <option value="661">Africa</option>
                    <option value="662">South America</option>
                    <option value="663">Asia</option>
                    <option value="664">Oceania</option>
                    <option value="665">North and Central America</option>
                    </select>
                </div>
            </div>
            <div class="mb-1 row">
                <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">Quốc gia</div>
                </div>
                <div class="d-flex col-7">
                    <select name="nation" class="form-control form-control-sm">
                    <option value="">--Chọn--</option>
                    <?php foreach($countries as $coun) { ?>
                    <option value="<?=$coun["country_id"]?>" data-nation-id="<?=$coun["nation_id"]?>"><?=$coun["name"]?></option>
                    <?php } ?>
                    </select>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="mb-1 row">
                <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">OVR</div>
                </div>
                <div class="d-flex col-7"><input type="number" placeholder="min" name="ovr_min" max="120" maxlength="3" class="form-control form-control-sm"> <span class="pl-1"></span> <input type="number" placeholder="max" name="ovr_max" max="120" maxlength="3" class="form-control form-control-sm"></div>
            </div>
            <div class="mb-1 row">
                <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">Lương</div>
                </div>
                <div class="d-flex col-7"><input type="number" placeholder="min" name="fp_min" max="120" maxlength="3" class="form-control form-control-sm"> <span class="pl-1"></span> <input type="number" placeholder="max" name="fp_max" max="120" maxlength="3" class="form-control form-control-sm"></div>
            </div>
            <div class="mb-1 row">
                <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">Giá (<span class="text-danger">x1000</span>)</div>
                </div>
                <div class="d-flex col-7"><input type="number" placeholder="min" name="price_min" class="form-control form-control-sm"> <span class="pl-1"></span> <input type="number" placeholder="max" name="price_max" class="form-control form-control-sm"></div>
            </div>
            <div class="mb-1 row">
                <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">Xu hướng</div>
                </div>
                <div class="d-flex col-7">
                    <select name="wr_att" class="form-control form-control-sm">
                    <option value="">Công</option>
                    <option value="1499">mid</option>
                    <option value="1500">high</option>
                    <option value="1501">low</option>
                    <option value="1502"></option>
                    </select>
                    <span class="pl-1"></span> 
                    <select name="wr_def" class="form-control form-control-sm">
                    <option value="">Thủ</option>
                    <option value="1499">mid</option>
                    <option value="1500">high</option>
                    <option value="1501">low</option>
                    <option value="1502"></option>
                    </select>
                </div>
            </div>
            <div class="mb-1 row">
                <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">Kỹ thuật</div>
                </div>
                <div class="d-flex col-7">
                    <select name="skill" class="form-control form-control-sm">
                    <option value="">--Chọn--</option>
                    <option value="5">★★★★★</option>
                    <option value="4">★★★★</option>
                    <option value="3">★★★</option>
                    <option value="2">★★</option>
                    <option value="1">★</option>
                    </select>
                </div>
            </div>
            <div class="mb-1 row">
                <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">Chân thuận</div>
                </div>
                <div class="d-flex col-7">
                    <select name="l_foot" class="form-control form-control-sm">
                    <option value="">Trái</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                    </select>
                    <span class="pl-1"></span> 
                    <select name="r_foot" class="form-control form-control-sm">
                    <option value="">Phải</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div>
                <div class="mb-1 row">
                    <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">C.Số ẩn 1</div>
                    </div>
                    <div class="d-flex col-7">
                    <select name="trait[]" class="form-control form-control-sm">
                        <option value="">--Chọn--</option>
                        <?php foreach($traits as $trait) {?>
                            <option value="<?=$trait["traits_id"]?>"><?=$trait["name"]?></option>
                        <?php } ?>
                    </select>
                    </div>
                </div>
                <div class="mb-1 row">
                    <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">C.Số ẩn 2</div>
                    </div>
                    <div class="d-flex col-7">
                    <select name="trait[]" class="form-control form-control-sm">
                        <option value="">--Chọn--</option>
                        <?php foreach($traits as $trait) {?>
                            <option value="<?=$trait["traits_id"]?>"><?=$trait["name"]?></option>
                        <?php } ?>
                    </select>
                    </div>
                </div>
                <div class="mb-1 row">
                    <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">Số C.S ẩn</div>
                    </div>
                    <div class="d-flex col-7">
                    <select name="trait_num" class="form-control form-control-sm">
                        <option value="">--Chọn--</option>
                        <option value="1">1 c.s ẩn</option>
                        <option value="2">2 c.s ẩn</option>
                        <option value="3">3 c.s ẩn</option>
                        <option value="4">4 c.s ẩn</option>
                        <option value="5">5 c.s ẩn</option>
                        <option value="6">6 c.s ẩn</option>
                        <option value="7">7 c.s ẩn</option>
                        <option value="8">8 c.s ẩn</option>
                        <option value="9">9 c.s ẩn</option>
                        <option value="10">10 c.s ẩn</option>
                    </select>
                    </div>
                </div>
                <div class="mb-1 row">
                    <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">C.số chi tiết 1</div>
                    </div>
                    <div class="d-flex col-7">
                    <select name="attr[]" placeholder="chọn" class="form-control form-control-sm">
                        <option value="">Chọn</option>
                        <?php foreach($skills as $skill) {?>
                            <option value="<?=$skill["skill_id"]?>"><?=$skill["name"]?></option>
                        <?php } ?>
                    </select>
                    <span class="pl-1"></span> <input type="number" placeholder="min" name="attr_val[]" max="210" maxlength="3" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="mb-1 row">
                    <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">C.số chi tiết 2</div>
                    </div>
                    <div class="d-flex col-7">
                    <select name="attr[]" placeholder="chọn" class="form-control form-control-sm">
                        <option value="">Chọn</option>
                        <?php foreach($skills as $skill) {?>
                            <option value="<?=$skill["skill_id"]?>"><?=$skill["name"]?></option>
                        <?php } ?>
                    </select>
                    <span class="pl-1"></span> <input type="number" placeholder="min" name="attr_val[]" max="210" maxlength="3" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="mb-1 row">
                    <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">C.số chi tiết 3</div>
                    </div>
                    <div class="d-flex col-7">
                    <select name="attr[]" placeholder="chọn" class="form-control form-control-sm">
                        <option value="">Chọn</option>
                        <?php foreach($skills as $skill) {?>
                            <option value="<?=$skill["skill_id"]?>"><?=$skill["name"]?></option>
                        <?php } ?>
                    </select>
                    <span class="pl-1"></span> <input type="number" placeholder="min" name="attr_val[]" max="210" maxlength="3" class="form-control form-control-sm">
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="px-1">
                <div class="mb-1 row">
                    <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">Chiều cao</div>
                    </div>
                    <div class="d-flex col-7"><input type="number" placeholder="min" name="height_min" max="210" maxlength="3" class="form-control form-control-sm"> <span class="pl-1"></span> <input type="number" placeholder="max" name="height_max" max="210" maxlength="3" class="form-control form-control-sm"></div>
                </div>
                <div class="mb-1 row">
                    <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">Cân nặng</div>
                    </div>
                    <div class="d-flex col-7"><input type="number" placeholder="min" name="weight_min" max="210" maxlength="3" class="form-control form-control-sm"> <span class="pl-1"></span> <input type="number" placeholder="max" name="weight_max" max="210" maxlength="3" class="form-control form-control-sm"></div>
                </div>
                <div class="mb-1 row">
                    <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">Thể hình</div>
                    </div>
                    <div class="col-7">
                    <select name="build" class="form-control form-control-sm">
                        <option value="">--Chọn--</option>
                        <option value="1435">Nhỏ</option>
                        <option value="1436">Trung bình</option>
                        <option value="1437">Sức khỏe</option>
                    </select>
                    </div>
                </div>
                <div class="mb-1 row">
                    <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">Tuổi</div>
                    </div>
                    <div class="d-flex col-7"><input type="number" placeholder="min" name="age_min" max="100" maxlength="3" class="form-control form-control-sm"> <span class="pl-1"></span> <input type="number" placeholder="max" name="age_max" max="100" maxlength="3" class="form-control form-control-sm"></div>
                </div>
                <div class="mb-1 row">
                    <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">Năm sinh</div>
                    </div>
                    <div class="d-flex col-7"><input type="number" name="birthyear" max="2100" maxlength="4" class="form-control form-control-sm"></div>
                </div>
                <div class="mb-1 row">
                    <div class="pr-0 col-5">
                    <div class="justify-content-center d-flex align-items-center border-bottom">Danh tiếng</div>
                    </div>
                    <div class="col-7">
                    <select name="fame" class="form-control form-control-sm">
                        <option value="">--Chọn--</option>
                        <option value="1438">Huyền thoại</option>
                        <option value="1439">Siêu sao</option>
                        <option value="1440">Ngôi sao</option>
                        <option value="1441">Nổi tiếng</option>
                        <option value="1442">Bình thường</option>
                    </select>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
</div>