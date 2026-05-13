<div class="p-2">
    <div>
        <h1 class="h5">
            Tính Thuế Chuyển Nhượng Cầu Thủ
        </h1>
        <div class="input-group input-group-sm mb-2">
        <div class="input-group-prepend"><span class="input-group-text">Giá</span></div>
        <input type="tel" class="v-money form-control"> 
        <div class="input-group-append"><span class="input-group-text">BP</span></div>
        </div>
        <div class="mb-2 d-flex justify-content-between">
        <div class="hoahong">Hoa hồng <b>40%</b></div>
        <b class="text-danger hh"></b>
        <!---->
        </div>
        <div class="mb-2">
        <div class="mb-1 giam-gia">Giảm giá</div>
        <div class="text-end">
            <button type="button" class="btn btn-sm rounded-0 btn-outline-secondary mb-1 tab-type tab-SVIP-20" data-name="SVIP" data-value="20">SVIP<b>20%</b> <i class="fa fa-check text-light"></i></button> 
            <button type="button" class="btn btn-sm rounded-0 btn-outline-secondary mb-1 tab-type tab-SVIP-10" data-name="SVIP" data-value="10">VIP<b>10%</b> <i class="fa fa-check text-light"></i></button> 
            <button type="button" class="btn btn-sm rounded-0 btn-outline-secondary mb-1 tab-type tab-PC-10" data-name="PC" data-value="10">PC<b>10%</b> <i class="fa fa-check text-light"></i></button> 
            <button type="button" class="btn btn-sm rounded-0 btn-outline-secondary mb-1 tab-type tab-CP-30" data-name="CP" data-value="30">CP<b>30%</b> <i class="fa fa-check text-light"></i></button> 
            <button type="button" class="btn btn-sm rounded-0 btn-outline-secondary mb-1 tab-type tab-CP-20" data-name="CP" data-value="20">CP<b>20%</b> <i class="fa fa-check text-light"></i></button> 
            <button type="button" class="btn btn-sm rounded-0 btn-outline-secondary mb-1 tab-type tab-CP-10" data-name="CP" data-value="10">CP<b>10%</b> <i class="fa fa-check text-light"></i></button> 
            <div class="show-tab"><!----> <!----></div>
        </div>
        </div>
        <div class="mb-2 d-flex justify-content-between bg-triped">
        <div class="thu-nhap">Thu nhập</div>
        <b class="text-success fs-6">0</b>
        </div>
    </div>
</div>
<script>
    var tabType = []
    $(".tab-type").click(function(){
        var name = $(this).attr("data-name")
        var value = $(this).attr("data-value")
        var data = {
            name:name,
            value:parseInt(value)
        }
        var tabTypeNew = [];
        for(var i = 0; i < tabType.length; i++) {
            if(tabType[i].name != name) {
                tabTypeNew.push(tabType[i])
            }
        }
        var check = checkExist(name, value)
        if(!check) {
            tabTypeNew.push(data)
        }
        tabType = tabTypeNew
        calValue()
    })

    function calValue() {
        $(".tab-type i").removeClass("text-success")
        $(".tab-type i").addClass("text-light")
        var value =  $(".v-money").val()
        var hh = value*0.4
        var vMoney = value*0.6
        var showTab = ""
        for(var i = 0; i < tabType.length; i++) {
            $(".tab-"+tabType[i].name+"-"+tabType[i].value+" i").addClass("text-success")
            $(".tab-"+tabType[i].name+"-"+tabType[i].value+ " i").removeClass("text-light")
            vMoney = vMoney + (tabType[i].value*value*0.4)/100
            showTab = showTab + ' <span>'+tabType[i].name+'<b class="text-success">+'+((tabType[i].value*value*0.4)/100).toFixed(2)+'</b></span>'
        }
        $(".fs-6").text(vMoney.toFixed(2))
        $(".hh").text("-"+hh.toFixed(2))
        $(".show-tab").html(showTab)
    }

    function checkExist(name, value) {
        for(var i = 0; i < tabType.length; i++) {
            if(tabType[i].name == name && tabType[i].value == value) {
                return true
            }
        }
        return false
    }

    $(".v-money").keyup(function() {
        calValue()
    })
</script>

