<!-- Overlay -->
<div class="modal-overlay-team hidden" id="modal-team" onclick="handleOverlayClose(event)">
  <!-- Modal box -->
  <div class="modal-box">
    <div class="modal-header">
      <h2 class="section-title" style="font-size:15px">POPUP</h2>
      
    </div>

    <div class="modal-content" style="border:none">
      <p style="font-size: 16px; font-weight: 700; letter-spacing: 1px; margin: 0 0 2px 0; color: #d7b460;">Chi tiết đội</p>
      <ul class="list-index">
        <li>
          <span class="label">Chỉ số chung</span>
          <span class="value">+10</span>
        </li>
        <li>
          <span class="label">Phòng thủ</span>
          <span class="value">+15</span>
        </li>
        <li>
          <span class="label">Hỗ trợ</span>
          <span class="value">+5</span>
        </li>
      </ul>

      <p class="section-title-person"  style="font-size: 16px; font-weight: 700; letter-spacing: 1px; margin: 0 0 2px 0; color: #d7b460;">
        Chi tiết cầu thủ
        <span class="player-count">+11</span>
      </p>

      <ul class="player-list">
        <li>Ronaldo</li>
        <li>Neymar</li>
        <li>Messi</li>
        <li>Xavi</li>
        <li>Busquets</li>
        <li>Rakitic</li>
        <li>Alba</li>
        <li>Pique</li>
        <li>Puyol</li>
        <li>Alves</li>
        <li>Ter Stegen</li>
      </ul>
    </div>
    <div class="footer-close">
    <button class="close-btn" type="button" onclick="closeModal()">Đóng</button>
    </div>
  </div>
</div>

<style>
 /* Overlay nền mờ */
.modal-overlay-team {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.65);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 999;
  animation: fadeIn 0.25s ease;
}
.footer-close {
  padding-top: 10px;
    border-top: 1px solid #1e3c4e;
    display: flex;
    justify-content: flex-end;
}
.modal-overlay-team .modal-content ul li::before {
    font-size:21px!important;
}

/* Modal box */
.modal-overlay-team .modal-box {
  background: #1A2C38; /* xám lì */
  width: 350px;
  padding: 10px;
  border-radius: 5px;
  box-shadow: 0 25px 60px rgba(0, 0, 0, 0.45);
  display: flex;
  flex-direction: column;
  animation: slideUp 0.3s ease;
  color: #f1f1f1;
}

/* Header */
.modal-overlay-team .modal-header {
  padding: 5px 20px;
  background: #1A2C38;
  border-bottom: 1px solid rgba(255,255,255,0.08);
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.modal-overlay-team .modal-header h2 {
  font-size: 18px;
  font-weight: 700;
  letter-spacing: 1px;
  margin: 0;
  color: #d7b460;
}

/* Nút đóng */
.modal-overlay-team .close-btn {
    background: none;
    color: #dddddd;
    width: 60px;
    margin-left: auto;
    transition: 0.2s;
    scale: 0.9;
    display: flex;
    justify-content: center;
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

.modal-overlay-team .close-btn:hover {
    background: #2b79d1;
    color: white;
}

/* Content */
.modal-overlay-team .modal-content {
  padding: 18px 22px;
  /* overflow-y: auto; */
  font-size: 15px;
  color: #f1f1f1;
  background-color: unset;
}

/* Tiêu đề section */
.modal-overlay-team .section-title {
  font-weight: 700;
  margin: 14px 0 8px;
  color: #d6b35f;
}

/* List */
.modal-overlay-team .modal-content ul {
  list-style: none;
  padding-left: 0;
}

.modal-overlay-team .modal-content ul li {
  position: relative;
  padding-left: 14px;
}

.modal-overlay-team .modal-content ul  li::before {
  content: "•";
  position: absolute;
  left: 0;
  color: #fff;
  font-size: 18px;
  line-height: 1;
}

.modal-overlay-team .modal-content li {
  padding: 3px 0;
  display: flex;
  justify-content: space-between;
  color: #eeeeee;
}

/* Số liệu + màu vàng game */
.modal-overlay-team .modal-content li span {
  font-weight: 700;
  color: #d6b25e; /* vàng accent */
}

/* Player list chia cột */
.modal-overlay-team .player-list {
  display: grid;
  grid-template-columns: repeat(1, 1fr);
  gap: 0px 22px;
}

/* Animation */
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes slideUp {
  from {
    transform: translateY(25px);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}

</style>


<script>
function openModal(){
    document.getElementById("modal-team").classList.remove("hidden");
}

function closeModal(){
    document.getElementById("modal-team").classList.add("hidden");
}

function handleOverlayClose(event){
    if(event.target.id === "modal-team"){
        closeModal();
    }
}
</script>