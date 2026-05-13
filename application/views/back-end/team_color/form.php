
<link rel="stylesheet" href="/assets/css/select2.min.css">
<style>
/* ===== Base ===== */
body {
    font-family: 'Segoe UI', Arial, sans-serif;
    padding: 16px;
    background: #f7f8fa;
    color: #333;
}

.row {
    margin-bottom: 16px;
}

label {
    font-weight: 600;
    margin-bottom: 6px;
    display: inline-block;
}

/* ===== Inputs ===== */
input[type="text"],
input[type="number"],
textarea {
    width: 100%;
    max-width: 420px;
    padding: 10px 12px;
    border: 1px solid #dcdfe6;
    border-radius: 6px;
    font-size: 14px;
    transition: border-color .2s, box-shadow .2s;
}

input:focus,
textarea:focus {
    outline: none;
    border-color: #409eff;
    box-shadow: 0 0 0 2px rgba(64,158,255,.15);
}

/* ===== Players box ===== */
.players-box {
    background: #fff;
    border: 1px solid #e4e7ed;
    border-radius: 10px;
    padding: 16px;
    max-width: 720px;
}
.list-selected {
  padding: 0  20px;
}
#players_list {
    max-height: 220px;
    overflow-y: auto;
    border: 1px solid #ebeef5;
    border-radius: 8px;
    padding: 8px 12px;
    background: #fafafa;
}

/* ===== Player item ===== */
.player-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 4px;
    border-bottom: 1px dashed #eaecef;
    transition: background-color .15s;
}

.player-item:last-child {
    border-bottom: none;
}

.player-item:hover {
    background-color: #f0f6ff;
    border-radius: 6px;
}

.player-check {
    width: 16px;
    height: 16px;
    cursor: pointer;
}

.player-name {
    flex: 1;
    font-size: 14px;
}

/* ===== Buttons ===== */
button {
    background: linear-gradient(135deg, #409eff, #337ecc);
    color: #fff;
    border: none;
    padding: 10px 18px;
    font-size: 14px;
    border-radius: 8px;
    cursor: pointer;
    transition: transform .15s, box-shadow .15s, opacity .15s;
}

button:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(64,158,255,.25);
}

button:disabled {
    opacity: .6;
    cursor: not-allowed;
    box-shadow: none;
}
.player-list {
  max-height: 200px;
    overflow: auto;
}
/* ===== Messages ===== */
#msg {
    margin-bottom: 14px;
    font-size: 14px;
}

.muted {
    color: #909399;
    font-size: 13px;
}

.error {
    color: #f56c6c;
    font-weight: 500;
}

.success {
    color: #67c23a;
    font-weight: 500;
}

/* ===== Scrollbar (Chrome/Edge) ===== */
#players_list::-webkit-scrollbar {
    width: 6px;
}

#players_list::-webkit-scrollbar-thumb {
    background: #c0c4cc;
    border-radius: 4px;
}

#players_list::-webkit-scrollbar-thumb:hover {
    background: #a0a4aa;
}
 </style>
<link rel="stylesheet" href="/assets/css/sweetalert.css">
<link rel="stylesheet" href="/assets/css/admin/main.css">
<div id="msg" class="muted"></div>
    <div class="row">
    <label>Tên team</label><br>
    <input id="team_name" type="text" value="<?= $team ? htmlspecialchars($team['team_name']) : '' ?>">
    </div>

    <div class="row">
    <label>Số cầu thủ kích hoạt</label><br>
    <input id="min_players" type="number" min="1" value="<?= $team ? (int)$team['min_players'] : 2 ?>">
    </div>
    <div class="row players-box">
    <div class="row">
        <label>Tìm cầu thủ</label><br>
        <input id="player_search" type="text" placeholder="Gõ tên cầu thủ..." />
    </div>

    <div id="players_list">
        <?php foreach ($players as $p): 
        $pid = (int)$p['player_id'];
        $checked = array_key_exists($pid, $teamPlayersMap);
        $ctVal = $checked ? $teamPlayersMap[$pid] : '';
        ?>
        <div class="player-item" data-name="<?= strtolower($p['player_name']) ?>">
            <input class="player-check" type="checkbox" value="<?= $pid ?>" <?= $checked ? 'checked' : '' ?>>
            <div class="player-name"><?= htmlspecialchars($p['player_name']) ?></div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="list-selected">
      <label>Cầu thủ đã chọn</label>
        <div class="player-list">

        </div>
    </div>
    </div>

    <div class="row">
    <button id="btn_submit"><?= $team ? 'Cập nhật' : 'Tạo team' ?></button>
    <?php if ($team): ?>
    <?php endif; ?>
    </div>
<script src="/assets/js/jquery.validate.min.js"></script>
<script src="/assets/js/select2.min.js"></script>
<script src="/assets/js/sweetalert.min.js"></script>
<script src="/ckeditor/ckeditor.js"></script>
<script defer type="text/javascript">
 (function(){
  const msg = document.getElementById('msg');
  const search = document.getElementById('player_search');
  const list = document.getElementById('players_list');
  const btn = document.getElementById('btn_submit');

  // Search filter
  search.addEventListener('input', function(){
    const q = search.value.trim().toLowerCase();
    const items = list.querySelectorAll('.player-item');
    items.forEach(it => {
      const name = it.getAttribute('data-name');
      it.style.display = (!q || name.includes(q)) ? '' : 'none';
    });
  });

  // Khi uncheck thì clear CT (tuỳ bạn thích)
  list.addEventListener('change', function(e){
    if (e.target.classList.contains('player-check')) {
      const row = e.target.closest('.player-item');
      const ct = row.querySelector('.ct-input');
    }
    updateListPlayer()
  });

  function setMsg(text, ok){
    msg.className = ok ? 'success' : 'error';
    msg.textContent = text;
  }

  function buildPayload(){
    const team_name = document.getElementById('team_name').value.trim();
    const min_players = document.getElementById('min_players').value;

    const players_ct = {};
    const selected = [];
    const items = list.querySelectorAll('.player-item');

    items.forEach(it => {
      const chk = it.querySelector('.player-check');
      if (chk.checked) {
        const pid = chk.value;
        const ct = 0;
        selected.push(pid);

        // Validate trùng client-side (thường không xảy ra nếu checkbox)
        if (players_ct[pid] !== undefined) throw new Error('Danh sách cầu thủ bị trùng');
        players_ct[pid] = (ct === '' ? '' : parseInt(ct, 10));
      }
    });

    if (!team_name) throw new Error('Thiếu tên team');
    if (!min_players || isNaN(min_players)) throw new Error('min_players không hợp lệ');
    if (selected.length === 0) throw new Error('Phải chọn ít nhất 1 cầu thủ');
    if (parseInt(min_players, 10) > selected.length) throw new Error('min_players không được lớn hơn số cầu thủ đã chọn');
    return { team_name, min_players: parseInt(min_players,10), players_ct };
  }

  btn.addEventListener('click', async function(){
    try {
      btn.disabled = true;
      setMsg('Đang xử lý...', true);

      const payload = buildPayload();

      const isEdit = <?= $team ? 'true' : 'false' ?>;
      const url = isEdit
        ? "<?= site_url('admin/team/update_ajax/' . ($team ? (int)$team['team_color_id'] : 0)) ?>"
        : "<?= site_url('admin/team/store_ajax') ?>";

      const res = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type':'application/json' },
        body: JSON.stringify(payload)
      });

      const data = await res.json();

      if (!res.ok || !data.success) {
        setMsg(data.message || 'Có lỗi xảy ra', false);
      } else {
        setMsg(isEdit ? 'Cập nhật team thành công' : ('Tạo team thành công. ID=' + data.team_color_id), true);
        // Nếu tạo xong muốn chuyển sang trang edit:
        window.location.href = "<?= site_url('admin/team') ?>"
      }

    } catch(err) {
      setMsg(err.message || 'Có lỗi xảy ra', false);
    } finally {
      btn.disabled = false;
    }
  });

  function updateListPlayer() {
    const items = list.querySelectorAll('.player-item');
    let html = '';

    items.forEach(it => {
      const chk = it.querySelector('.player-check');
      if (chk && chk.checked) {
          const playerName = it.querySelector('.player-name')?.textContent.trim();
          html += `<p>${playerName}</p>`;
      }
    });
    $('.player-list').html(html);
  }
  updateListPlayer()
})();
</script>
