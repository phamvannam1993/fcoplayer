
<div class="fo-modal-overlay" id="playerPriceModal" style="display:none">

    <div class="fo-modal">

      

        <div class="fo-modal-content">

            <div class="fo-field">
                <label>Giá cầu thủ</label>
                <div class="table-scroll">
                <table class="team-price-table">
                    <thead>
                        <tr>
                            <th>Cầu thủ</th>
                            <th>Giá min</th>
                            <th>Giá max</th>
                            <th>Giá đặt mua</th>
                            <th>Tổng</th>
                        </tr>
                    </thead>

                    <tbody id="playerPriceBody"></tbody>

                    <tfoot>
                        <tr>
                            <td colspan="1"><b>Tổng</b></td>
                            <td><b id="totalMin">0</b></td>
                            <td><b id="totalMax">0</b></td>
                            <td><b id="totalBuy">0</b></td>
                            <td><b id="totalAll">0</b></td>
                        </tr>
                    </tfoot>
                </table>
                </div>
            </div>

        </div>
        <div class="footer-close-price">
            <button class="fo-modal-close-bp" id="closePlayerPrice">Đóng</button>
        </div>
    </div>

</div>

<div class="fo-modal-overlay" id="saveTeamModal" style="display:none">

    <div class="fo-modal">

     

        <div class="fo-modal-content">

            <!-- HLV -->
            <div class="fo-field">
                <label>Nhập tên HLV</label>

                <input 
                    type="text"
                    name="coach_name"
                    id="coachName"
                    placeholder="Nhập họ tên của bạn"
                    maxlength="50"
                >

                <div class="error-msg"></div>
            </div>


            <!-- Tiêu đề -->
            <div class="fo-field">
                <label>Tiêu đề tên đội hình</label>

                <input
                    type="text"
                    name="title"
                    id="teamTitle"
                    placeholder="Ví dụ: Real Madrid..."
                    maxlength="120"
                >

                <div class="error-msg"></div>
            </div>

            <!-- Giá đội hình -->
            <div class="fo-field">
                <label>Giá đội hình</label>

                <input
                    type="text"
                    id="teamPrice"
                    placeholder="Nhập giá đội hình (VD: 1.500.000)"
                    inputmode="numeric"
                    maxlength="20"
                >
                <div class="error-msg"></div>
            </div>

            <!-- Review -->
            <div class="fo-field">
                <label>Phân tích đội hình</label>

                <textarea
                    name="review"
                    id="teamReview"
                    rows="3"
                    placeholder="Viết trên 300 chữ và phân tích theo hướng dẫn phía dưới để có nội dung đội hình chi tiết...!!"
                ></textarea>

                <div class="error-msg"></div>

                <div class="word-counter">0 / 300 ký tự</div>

            </div>
            <div style="padding: 1px;margin: 4px;border-radius: 10px;margin-top:-15px">
                <ul style="font-size: 12px;color: gray;list-style: none;">
                    <li>Tiêu đề dưới 60 ký tự, có chứa tên Cầu thủ/Team/Sơ đồ.</li>
                    <li>Không lặp ký tự khi nhập (VD: aaaa, !!!)..</li>
                </ul>
            </div>

            <!-- Submit -->
            <div class="fo-submit">

                <button id="saveTeamBtn" class="btn-save-team">
                    LƯU ĐỘI HÌNH
                </button>

            </div>

        </div>
        <div class="footer-close-save">
            <button class="fo-modal-close" id="closeSaveTeam">Đóng</button>
        </div>
    </div>

</div>


<style>

.fo-modal-overlay{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.65);
    display:flex;
    align-items:center;
    justify-content:center;
    z-index:9999;
}
.footer-close-save,
.footer-close-price {
    margin-top: 20px;
    border-top: 1px solid #3584dd;
    display: flex;
    justify-content: flex-end;
}
.fo-modal{
    background:#132a3a;
    border-radius:10px;
    padding:30px;
    position:relative;
    box-shadow:0 20px 50px rgba(0,0,0,0.5);
    margin-top: 70px;
}
#playerPriceModal .fo-field input,
#playerPriceModal .fo-field textarea {
    padding: 5px !important;
    border-radius: 5px !important;
}
#saveTeamModal .fo-modal { 
    width:520px;
    scale: 0.9;
}
.footer-close {
  padding-top: 10px;
    border-top: 1px solid #1e3c4e;
    display: flex;
    justify-content: flex-end;
}
.fo-modal-close, 
.fo-modal-close-bp{
    scale: 0.9;
    right:30px;
    top:20px;
    border:none;
    background:none;
    color:#8fa8b7;
    font-size:20px;
    cursor:pointer;
    padding: 6px 14px;
    font-size: 16px;
    font-weight: 500;
    border-radius: 6px;
    background: #0d2331;
    border: 1px solid #2b79d1;
    color: #cfe7ff;
    cursor: pointer;
    transition: all 0.2s ease;
    margin-top: 20px;
}
.fo-modal-close:hover {
    background: #2b79d1!important;
    color: white!important;
}
.fo-modal-close-bp:hover {
    background: #2b79d1!important;
    color: white!important;
}
.fo-field{
    margin-bottom:22px;
}

.fo-field label{
    display:block;
    font-size:20px;
    font-weight:700;
    margin-bottom:8px;
    color:white;
}

.fo-field input,
.fo-field textarea{
    width:100%;
    background:#0d2331;
    border:1px solid #1e3c4e;
    padding:14px;
    border-radius:8px;
    color:white;
    font-size:15px;
}

.fo-field textarea{
    resize:none;
}

.error-msg{
    color:#ff6b6b;
    font-size:13px;
    margin-top:6px;
}

.word-counter{
    font-size:12px;
    color:#8fa8b7;
    margin-top:5px;
}

.btn-save-team{
    width:100%;
    padding:16px;
    border:none;
    border-radius:8px;
    background:linear-gradient(180deg,#56a4ff,#2b79d1);
    color:white;
    font-size:15px;
    font-weight:700;
    cursor:pointer;
}

.btn-save-team:disabled{
    opacity:0.6;
}

.btn-save-team:hover{
    opacity:0.9;
}
.team-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr); /* Desktop: 6 item */
    gap: 20px;
}

/* Mobile */
@media (max-width: 768px) {
    .team-grid {
        grid-template-columns: repeat(1, 1fr); /* Mobile: 3 item */
    }
    .fo-modal-close {
    scale: 0.8;
    right: 15px;
    top: 7px;
    border: none;
    background: none;
    color: #8fa8b7;
    font-size: 20px;
    cursor: pointer;
    padding: 6px 14px;
    font-size: 16px;
    font-weight: 500;
    border-radius: 6px;
    background: #0d2331;
    border: 1px solid #2b79d1;
    color: #cfe7ff;
    cursor: pointer;
    transition: all 0.2s ease;
}
    .fo-modal-close-bp {
        scale: 0.75;
        right: 5px;
        top: 3px;
        border: none;
        background: none;
        color: #8fa8b7;
        font-size: 20px;
        cursor: pointer;
        padding: 6px 10px;
        font-size: 16px;
        font-weight: 500;
        border-radius: 7px;
        background: #0d2331;
        border: 1px solid #2b79d1;
        color: #cfe7ff;
        cursor: pointer;
        transition: all 0.2s ease;
    }
}
.team-price-table{
    width:100%;
    border-collapse:collapse;
    color:white;
}

.team-price-table th,
.team-price-table td{
    border:1px solid #1e3c4e;
    padding:8px;
    text-align:center;
    font-size: 13px;
}

.team-price-table input{
    width:100%;
    background:#0d2331;
    border:none;
    color:white;
    text-align:center;
}

#playerPriceModal .fo-modal{
    width: 95%;
    max-width: 1000px;
    padding: 20px;
    overflow: hidden;
}

.table-scroll{
    width: 100%;
    overflow-x: auto;
    overflow-y: hidden;
    -webkit-overflow-scrolling: touch;
}

.team-price-table{
    width: 100%;
    min-width: 720px; /* phải lớn hơn màn hình mobile */
    border-collapse: collapse;
    color: white;
}

.team-price-table th,
.team-price-table td{
    border: 1px solid #1e3c4e;
    padding: 8px;
    text-align: center;
    white-space: nowrap; /* không cho xuống dòng để tạo tràn ngang */
}

.team-price-table input{
    width: 100px; /* cố định để bảng rộng ra */
    min-width: 100px;
    background: #0d2331;
    border: none;
    color: white;
    text-align: center;
    font-size: 13px;
}

@media (max-width: 768px){
    #playerPriceModal .fo-modal{
        width: calc(100% - 16px);
        padding: 12px;
        margin-top: 60px;
    }
    .team-price-table th, .team-price-table td {
        padding: 4px;
    }
    .table-scroll{
        display: block;
    }

    .team-price-table{
        min-width: 680px;
    }
    .fo-modal {
        padding: 20px;
    }
    .btn-save-team {
        padding: 10px;
        font-size: 13px;
    }
    #saveTeamModal .fo-modal {
        width: auto;
    }
    .fo-field label,
    .fo-field input, 
    .fo-field textarea {
        font-size: 13px;
    }
}
.row-total{
    background: linear-gradient(180deg, #1b4f6b, #0f2f44);
    color: #6ec1ff;
    font-weight: 700;
    border: 1px solid #2b79d1;
    box-shadow: inset 0 0 8px rgba(77,163,255,0.5);
    transition: all 0.2s ease;
}

/* khi có giá trị */
.row-total:not(:placeholder-shown){
    background: linear-gradient(180deg, #2b79d1, #1b4f6b);
    color: #fff;
}

/* hover */
.team-price-table tr:hover .row-total{
    transform: scale(1.05);
}
tfoot td{
    background: #0d2331;
    font-weight: 700;
}

#totalAll{
    color: #00e676;
    font-size: 13px;
}
</style>

<script>
function openSaveTeamModal(){
    $("#saveTeamModal").fadeIn(200);
}
function closeSaveTeamModal(){
    $("#saveTeamModal").fadeOut(200);
}
$("#closeSaveTeam").click(closeSaveTeamModal);
/* click nền để đóng */
$("#saveTeamModal").click(function(e){
    // if(e.target === this){
    //     closeSaveTeamModal();
    // }
});
/* counter ký tự */
$("#teamReview").on("input",function(){
    var len = $(this).val().length;
    $(".word-counter").text(len + " / 300 ký tự");
});
/* kiểm tra spam title */
function checkSpamTitle(text){
    if(/(.)\1{4,}/.test(text)) return true;
    if(/(\d)\1{4,}/.test(text)) return true;
    if(/([!@#$%^&*])\1{4,}/.test(text)) return true;
    return false;
}
/* hiển thị lỗi */
function showError(input,message){
    var field = $(input).closest(".fo-field");
    field.find(".error-msg").text(message);
}

function clearError(){
    $(".error-msg").text("");
}
/* submit */
$("#saveTeamBtn").click(function(){
    clearError();
    var coach  = $("#coachName").val().trim();
    var title  = $("#teamTitle").val().trim();
    var review = $("#teamReview").val().trim();
    var price = $("#teamPrice").val().trim().replace(/\./g,'');
    /* validate coach */
    if(coach.length < 2){
        showError("#coachName","Vui lòng nhập tên HLV");
        return;
    }
    if(!isValidText(coach)){
        showError("#coachName","Tên HLV không hợp lệ");
        return;
    }
    /* validate title */
    if(title.length < 1){
        showError("#teamTitle","Tiêu đề không được để trống");
        return;
    }
    if(!isValidText(title)){
        showError("#teamTitle","Tiêu đề không hợp lệ");
        return;
    }
    if(checkSpamTitle(title)){
        showError("#teamTitle","Tiêu đề không hợp lệ");
        return;
    }

    if(title.length > 60){
        showError("#teamTitle","Tiêu đề phải tối đa 60 ký tự");
        return;
    }
    if(!isValidText(review)){
        showError("#teamReview","Nội dung không hợp lệ");
        return;
    }
    if(price === ""){
        showError("#teamPrice","Vui lòng nhập giá đội hình");
        return;
    }

    if(isNaN(price) || price <= 0){
        showError("#teamPrice","Giá đội hình phải là số hợp lệ");
        return;
    }
 
    /* check đội hình */
    var players = getPlayers();
    if(!players || players.length < 11){
        alert("Bạn cần đủ 11 cầu thủ trước khi lưu đội hình");
        return;
    }
    var teams = [];
    $(".stat-grid .stat-box").each(function() {
        var teamName = $(this).attr('data-name')
        if(teamName) {
            teams.push(teamName)
        }
       
    })
    if(!teams || teams.length < 1){
        alert("Bạn cần có team color trước khi lưu đội hình");
        return;
    }
    /* disable button */
    $("#saveTeamBtn").prop("disabled",true).text("Đang lưu...");
    var salary = $(".salary-current b").text();
    var formation = $(".popformationcheck b").text();
    var level_all = $(".fo4playerlevelpopcheck b").text()
    var bonus = $(".fo4playerbonuspopcheck b").text()
    var data = {
        user_name : coach,
        title : title,
        price : price,
        team_color:JSON.stringify(teams),
        level_all:level_all,
        bonus:bonus,
        description     : review,
        formation  : formation,
        players    : JSON.stringify(players),
        salary:salary,
    };

    $.post("/squad/save", data, function(res){
        res = JSON.parse(res)
        if (res && res.url) {
            confirmAction();
            location.href = res.url;
        } else {
            alert(
                Array.isArray(res?.message)
                    ? res.message.join("\n")
                    : res?.message || "Có lỗi xảy ra!"
            );
            $("#saveTeamBtn").prop("disabled", false).text("LƯU ĐỘI HÌNH");
        }
    }).fail(function(){
        alert("Có lỗi xảy ra!");
        $("#saveTeamBtn").prop("disabled",false).text("LƯU ĐỘI HÌNH");
    });
});

$("#teamPrice").on("input", function(){

    var value = $(this).val();

    // bỏ tất cả ký tự không phải số
    value = value.replace(/\D/g,'');

    if(value === ""){
        $(this).val("");
        return;
    }

    // format 1.000.000
    value = Number(value).toLocaleString("vi-VN");

    $(this).val(value);
});

function getPlayers() {
    var players = [];
    $('.show-list-person .box-detail-person').each(function() {
        var playerName = $(this).find('.fom-name').text()
        var ovr = $(this).attr('data-ovr')
        var person_id = $(this).attr('data-id')
        var level = $(this).find('.box-item img').attr('data-lv')
        if(playerName) {
            players.push({
                'name': playerName.trim(),
                'ovr': ovr,
                level:level,
                person_id:person_id
            })
        }
    })
    return players;
}

function isValidText(text) {
    if (!text) return false;

    text = text.trim();

    if (text.length === 0) return false;

    // Cho phép riêng dấu ...
    if (text === '...') return true;

    // Không cho lặp 1 ký tự quá 4 lần
    if (/(.)\1{4,}/.test(text)) return false;

    // Không cho toàn số
    if (/^\d+$/.test(text)) return false;

    // Không cho toàn ký tự đặc biệt (trừ ...)
    if (/^[^a-zA-Z0-9À-ỹ]+$/.test(text)) return false;

    // Không cho kiểu spam: abcabcabc
    if (/(.+)\1{2,}/.test(text)) return false;

    return true;
}

let playerPriceStore = {};

function syncPlayerPriceStoreFromTable(){
    $("#playerPriceBody tr").each(function(){
        const playerId = $(this).attr("data-player-id");
        if(!playerId) return;

        playerPriceStore[playerId] = {
            name: $(this).find("td:eq(1)").text().trim(),
            min: $(this).find('[data-type="min"]').val() || "",
            max: $(this).find('[data-type="max"]').val() || "",
            buy: $(this).find('.price-buy').val() || ""
        };
    });
}

function openPlayerPriceModal(){
    renderPlayerPriceTable();
    $("#playerPriceModal").fadeIn(200);
}

function closePlayerPriceModal(){
    $("#playerPriceModal").fadeOut(200);
}

$("#closePlayerPrice").click(closePlayerPriceModal);


function renderPlayerPriceTable(){
    // lưu dữ liệu cũ đang nhập trước khi render lại
    syncPlayerPriceStoreFromTable();

    var players = getPlayers().slice().reverse();
    var html = "";

    players.forEach(function(p, index){
        const playerId = p.person_id || ("player_" + index);
        const oldData = playerPriceStore[playerId] || {};

        html += `
        <tr data-player-id="${playerId}">
            <td>${p.name}</td>

            <td>
                <input type="text" class="price-input" data-type="min" value="${oldData.min || ''}">
            </td>
            <td>
                <input type="text" class="price-input" data-type="max" value="${oldData.max || ''}">
            </td>
            <td>
                <input type="text" class="price-input price-buy" value="${oldData.buy || ''}">
            </td>
            <td>
                <input type="text" class="row-total" readonly>
            </td>
        </tr>`;
    });

    $("#playerPriceBody").html(html);

    // tính lại total cho từng dòng
    $("#playerPriceBody tr").each(function(){
        calcRowTotal($(this));
    });

    // tính lại tổng toàn bảng
    calcTotalPlayer();
}

function calcRowTotal(row){

    let min = row.find('[data-type="min"]').val().replace(/\./g,'') || 0;
    let max = row.find('[data-type="max"]').val().replace(/\./g,'') || 0;
    let buy = row.find('.price-buy').val().replace(/\./g,'') || 0;

    min = Number(min);
    max = Number(max);
    buy = Number(buy);

    let total = min + max + buy;

    row.find('.row-total').val(
        total ? total.toLocaleString("vi-VN") : "0"
    );
}

$(document).on("input", ".price-input", function(){
    let val = $(this).val().replace(/\D/g,'');

    if(val === ""){
        $(this).val("");
    } else {
        val = Number(val).toLocaleString("vi-VN");
        $(this).val(val);
    }

    let row = $(this).closest("tr");

    calcRowTotal(row);
    calcTotalPlayer();

    // cập nhật store ngay sau khi nhập
    const playerId = row.attr("data-player-id");
    if(playerId){
        playerPriceStore[playerId] = {
            name: row.find("td:eq(1)").text().trim(),
            min: row.find('[data-type="min"]').val() || "",
            max: row.find('[data-type="max"]').val() || "",
            buy: row.find('.price-buy').val() || ""
        };
    }
});

function calcTotalPlayer(){
    let totalMin = 0;
    let totalMax = 0;
    let totalBuy = 0;
    let totalAll = 0;

    $("#playerPriceBody tr").each(function(){

        let min = $(this).find('[data-type="min"]').val().replace(/\./g,'') || 0;
        let max = $(this).find('[data-type="max"]').val().replace(/\./g,'') || 0;
        let buy = $(this).find('.price-buy').val().replace(/\./g,'') || 0;

        min = Number(min);
        max = Number(max);
        buy = Number(buy);

        totalMin += min;
        totalMax += max;
        totalBuy += buy;
        totalAll += (min + max + buy); // 🔥 thêm dòng này
    });

    $("#totalMin").text(totalMin.toLocaleString("vi-VN"));
    $("#totalMax").text(totalMax.toLocaleString("vi-VN"));
    $("#totalBuy").text(totalBuy.toLocaleString("vi-VN"));
    $("#totalAll").text(totalAll.toLocaleString("vi-VN"));
}

function getPlayerPriceData(){
    let data = [];

    $("#playerPriceBody tr").each(function(){
        data.push({
            name: $(this).find("td:eq(1)").text(),
            min: $(this).find('[data-type="min"]').val(),
            max: $(this).find('[data-type="max"]').val(),
            buy: $(this).find('.price-buy').val(),
            total: $(this).find('.row-total').val()
        });
    });

    return data;
}
</script>