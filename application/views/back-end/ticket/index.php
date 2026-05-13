<link rel="stylesheet" href="/assets/css/admin/main.css">
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<style>
.btn-export {
  background: linear-gradient(135deg, #3b82f6, #2563eb);
  color: #fff;
  border: none;
  border-radius: 8px;
  padding: 10px 18px;
  font-size: 15px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
  box-shadow: 0 3px 6px rgba(0,0,0,0.15);
  margin: 20px;
}

.btn-export:hover {
  background: linear-gradient(135deg, #2563eb, #1d4ed8);
  transform: translateY(-2px);
  box-shadow: 0 5px 10px rgba(0,0,0,0.2);
}

.btn-export:active {
  transform: translateY(0);
  box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}
</style>
<div class="change_content">
    <ul class="change_content_ul">
        <li class="change_content_li" data-active="1"><?php echo $title ?></li>
    </ul>
    <button id="exportBtn" class="btn-export">📤 Export CSV</button>
    <div class="main_change">
        <div class="doing">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <a class="btn btn-danger" href="/admin/ticket/delete-all">Xóa tất cả<a>
                        <div class="table-responsive">
                            <table class="table table-striped" id="myTable">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 50px;">STT</th>
                                        <!-- <th class="text-center" style="width: 50px;">ID</th> -->
                                        <th>Họ tên</th>
                                        <th>DB 01</th>
                                        <th>DB 02</th>
                                        <th>ID Zalo</th>
                                        <th>Giờ chơi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($list as $key  => $val) { ?>
                                        <tr class="box-<?=$val['id']?>">
                                            <td class="text-center"><?= $key+1; ?></td>
                                            <!-- <td class="text-center"><?= $val['id']; ?></td> -->
                                            <td><?= $val['fullname'] ?></td>
                                            <td><?= $val['db01'] ?></td>
                                            <td><?= $val['db02'] ?></td>
                                            <td><?= $val['zalo'] ?></td>
                                            <td><?= date('d-m-Y H:i:s', strtotime($val['created_at'])) ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>                                               
</div>
<script>
function exportTableToExcel(tableId, filename = 'table-data.xlsx') {
  const table = document.getElementById(tableId);
  const wb = XLSX.utils.book_new();
  const ws = XLSX.utils.table_to_sheet(table);
  XLSX.utils.book_append_sheet(wb, ws, "Sheet1");
  XLSX.writeFile(wb, filename);
}

document.getElementById('exportBtn').addEventListener('click', () => {
  exportTableToExcel('myTable');
});
</script>
<?php  $this->load->view("back-end/modal/modal_delete"); ?>
