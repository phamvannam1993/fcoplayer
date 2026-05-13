<div class="fo-modal-overlay" id="guideModal" style="display:none">

    <div class="fo-modal guide-modal">

        <!-- HEADER -->
        <div class="guide-header">
            <span>Hướng dẫn sử dụng</span>
            <button class="fo-modal-close" style="display:none" id="closeGuideModal">✕</button>
        </div>

        <!-- CONTENT (SCROLL) -->
        <div class="guide-body">

            <h3>Bước 1: Nhập tên HLV</h3>
            <p>Nhập đúng tên HLV giống trong FC Online để hệ thống nhận diện chính xác.</p>

            <h3>Bước 2: Nhập tên đội hình</h3>
            <p style="margin-bottom: 5px;">Ví dụ 1: Đội hình Real Marid</p>
            <p><b>Cách nhập:</b> Real Marid</p>

            <p style="margin-bottom: 5px;">Ví dụ 2: Đội hình Mix Color</p>
            <p><b>Cách nhập:</b> Đội hình Real Marid Mix Chelsea</p>

            <h3>Bước 3: Nhập giá đội hình</h3>
            <p>Nhập chi tiết giá đội hình bạn build team (VD: 1.500.000)</p>

            <h3>Bước 4: Phân tích</h3>
            <p>Viết phân tích chi tiết đội hình, nên nhắc đến tên cầu thủ để tăng SEO.</p>

            <div class="guide-note">
                <b>Lời cảm ơn:</b><br>
                Để đóng góp cho cộng đồng đam mê FC Online, vui lòng không spam quá nhiều đội hình gây dư thừa nội dung.
            </div>

        </div>

        <!-- FOOTER -->
        <div class="guide-footer">
            <button id="closeGuideBtn" class="btn-close">
                ĐÓNG
            </button>
        </div>

    </div>

</div>
<style>
    .guide-modal{
    width: 500px;
    scale: 0.9;
    max-height: 80vh;
    padding: 0;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

/* HEADER */
.guide-header{
    padding: 16px 20px;
    border-bottom: 1px solid #1e3c4e;
    font-size: 20px;
    font-weight: 700;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* BODY SCROLL */
.guide-body{
    padding: 0 20px;
    overflow-y: auto;
    color: #cfe7ff;
    font-size: 14px;
    line-height: 1.6;
}

/* Scroll */
.guide-body::-webkit-scrollbar{
    width: 6px;
}
.guide-body::-webkit-scrollbar-thumb{
    background: #2b79d1;
    border-radius: 10px;
}

/* TEXT */
.guide-body h3{
    color: #56a4ff;
    margin-top: 15px;
    margin-bottom: 5px;
    font-size: 15px;
}

.guide-body p{
    font-size: 13px;
}

/* NOTE */
.guide-note{
    margin: 20px 0 10px;
    padding: 12px;
    background: #0d2331;
    border-left: 3px solid #56a4ff;
    border-radius: 6px;
    color: #ffd166;
}

/* FOOTER */
.guide-footer{
    padding: 12px 20px;
    border-top: 1px solid #1e3c4e;
    display: flex;
    justify-content: flex-end;
}

/* BUTTON CLOSE */
#closeGuideBtn{
    padding: 6px 14px;
    font-size: 13px;
    font-weight: 500;
    border-radius: 6px;
    background: #0d2331;
    border: 1px solid #2b79d1;
    color: #cfe7ff;
    cursor: pointer;
    transition: all 0.2s ease;
}

#closeGuideBtn:hover{
    background: #2b79d1;
    color: white;
}

</style>
<script>
    // mở modal
function openGuideModal(){
    document.getElementById("guideModal").style.display = "flex";
}

// đóng modal (2 cách)
document.getElementById("closeGuideModal").onclick = function(){
    document.getElementById("guideModal").style.display = "none";
};

document.getElementById("closeGuideBtn").onclick = function(){
    document.getElementById("guideModal").style.display = "none";
};
</script>