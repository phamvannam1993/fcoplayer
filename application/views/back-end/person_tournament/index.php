<link rel="stylesheet" href="/assets/css/admin/main.css">
<style>
.btn-export,
.btn-import {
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
.search-container {
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 20px;
}

#search-box {
  width: 250px;
  padding: 10px 15px;
  font-size: 16px;
  border: 2px solid #ccc;
  border-radius: 25px 0 0 25px;
  outline: none;
  transition: border-color 0.3s;
}

#search-box:focus {
  border-color: #007BFF;
}

#search-button {
  padding: 10px 15px;
  border: 2px solid #ccc;
  border-left: none;
  background-color: #007BFF;
  color: white;
  font-size: 16px;
  cursor: pointer;
  border-radius: 0 25px 25px 0;
  transition: background-color 0.3s;
}

#search-button:hover {
  background-color: #0056b3;
}

</style>
<div class="change_content">
    <ul class="change_content_ul">
        <li class="change_content_li" data-active="1"><?php echo $title ?></li>
    </ul>
    <button id="exportBtn" class="btn-export">📤 Export CSV</button>
    <a href="/admin/person_tournament/import" class="btn-import">📤 Import Data</a>
    <form method="GET" action="">
        <div class="search-container">
            <select class="form-control" style="width:200px;margin-right: 20px;" name="class_id">
                <option value="">Chọn mùa</option>
                <?php foreach($tournament as $item) { ?>
                    <option value="<?=$item['tournament_id']?>" <?=$class_id == $item['tournament_id'] ? 'selected' : ''?>><?=$item['name']?></option>
                <?php } ?>
            </select>
            <input type="text" id="search-box" placeholder="Tìm kiếm..." name="search" value="<?=isset($search) ? $search : ''?>">
            <button id="search-button">🔍</button>
        </div>
    </form>
    <div class="main_change">
        <div class="doing">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="myTable">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 50px;">STT</th>
                                        <th class="text-center" style="width: 50px;">ID</th>
                                        <th class="text-center">Cầu thủ</th>
                                        <th class="text-center">Tên ngắn</th>
                                        <th class="text-center">Ảnh</th>
                                        <th class="text-center">Ảnh banner</th>
                                        <th class="text-center">Mùa</th>
                                        <th class="text-center">Quốc gia</th>
                       
                                        <?php
                                                foreach ($stat_labels as $key => $value) {
                                                    if (isset($stat_labels[$key])) {
                                                            $label = $stat_labels[$key];
                                                        ?>
                                                        <th class="text-center"><?= $label ?></th>
                                                        <?php
                                                    }
                                                }
                                            ?>
                                        <th class="text-center">Vị trí</th>
                                        <th class="text-center">OVR</th>
                                        <th class="text-center">Lương</th>
                                        <th class="text-center">Lương FIFA</th>
                                        <th class="text-center">URL</th>
                                        <th class="text-center">URL PLAYER</th>
                                        <th>Ngày đăng</th>
                                    </tr>
                                </thead>
                               
                                <tbody>
                                    <?php foreach ($datas as $key  => $val) { ?>
                                        <tr class="box-<?=$val['id']?>">
                                            <td class="text-center"><?= $key+1; ?></td>
                                            <td class="text-center"><?= $val['id']; ?></td>
                                            <td class="text-center"><?= $val['person_name']; ?></td>
                                            <td class="text-center"><?= $val['short_name']; ?></td>
                                            <td class="text-center"><img  src="https://cdn.fcoplayers.com/assets/images/persons/<?=$val['image_url'].'?v='.time()?>" width="100"><br>https://cdn.fcoplayers.com/assets/images/persons/<?=$val['image_url']?></td>
                                            <td class="text-center"><img  src="https://cdn.fcoplayers.com/assets/players-banner/<?=$val['id']?>.jpg" style="border-radius: unset;width: 50px;"><br>https://cdn.fcoplayers.com/assets/players-banner/<?=$val['id']?>.jpg</td>
                                            <td class="text-center"><img  src="https://cdn.fcoplayers.com/assets/images/tournaments/<?=$val['class_id']?>.png" width="20" style="border-radius: unset;width: 20px;height: 20px;"><br><?=base_url()?>assets/images/tournaments/<?=$val['class_id']?>.png<br><?= $val['ten_mua']; ?></td>
                                            <td class="text-center"><img  src="<?=$val['country_icon']?>" style="border-radius: unset;width: 20px;height: 20px;"><br><?=base_url()?><?=$val['country_icon']?><br><?= $val['country_name']; ?></td>
                                            <?php
                                               
                                                $general_stats = json_decode($val['general_stats'], true);

                                                foreach ($general_stats as $key => $value) {
                                                    if (isset($stat_labels[$key])) {
                                                            $label = $stat_labels[$key];
                                                            $adjusted_value = $value + 3;
                                                        ?>
                                                        <td><?= $adjusted_value ?></td>
                                                        <?php
                                                    } else { ?>
                                                         <td><?= $adjusted_value ?></td>
                                                  <?php }
                                                }
                                            ?>
                                            <td><?= $val['pos_name'] ?></td>
                                            <td><?= $val['ovr'] + 3 ?></td>
                                            <td><?= $val['pay'] ?></td>
                                            <td><?= $val['pay_new'] ?></td>
                                            <td class="text-center"><a href="/players/<?= $val['slug']; ?>.html" target="_blank" rel="noopener noreferrer"><?= base_url().'players/'. $val['slug']; ?></a></td>
                                            <td class="text-center"><a href="https://vn.fifaaddict.com/fo4db/<?= $val['id_fifa']; ?>" target="_blank" rel="noopener noreferrer">https://vn.fifaaddict.com/fo4db/<?= $val['id_fifa']; ?></a></td>
                                            <td><?= date('d-m-Y', strtotime($val['created_at'])) ?></td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a href="/admin/person_tournament/form/<?= $val['id']; ?>">
                                                        <button style="font-size: 16px;" class="btn btn-primary" type="button" data-toggle="tooltip" title="Sửa danh mục"><i class="fa fa-pencil"></i> Sửa</button>
                                                    </a>
                                                    <a href="/admin/person_tournament/form_clb/<?= $val['id']; ?>">
                                                        <button style="font-size: 16px;" class="btn btn-primary" type="button" data-toggle="tooltip" title="Sửa danh mục"><i class="fa fa-pencil"></i> Sửa CLB</button>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="row mx-3 justify-content-between">
                            <div class="d-md-flex justify-content-between align-items-center flex-wrap mt-3">
                                <!-- Hiển thị số lượng -->
                                <div class="dt-info mb-2">
                                    Hiển thị <?= $firstItem ?> đến <?= $lastItem ?> trong tổng số <?= $total ?> mục
                                </div>

                                <!-- Phân trang -->
                                <div class="dt-paging">
                                    <nav aria-label="pagination">
                                        <ul class="pagination">
                                            <!-- Previous -->
                                            <li class="dt-paging-button page-item <?= ($page == 1) ? 'disabled' : '' ?>">
                                                <a class="page-link previous" href="<?= $previousPageUrl ?? '#' ?>">
                                                    <i class="icon-base bx bx-chevron-left icon-18px"></i>
                                                </a>
                                            </li>

                                            <!-- Pages -->
                                            <?php foreach ($pagesToShow as $p): ?>
                                                <?php if ($p === '...'): ?>
                                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                                <?php else: ?>
                                                    <li class="dt-paging-button page-item <?= ($p == $page) ? 'active' : '' ?>">
                                                        <a class="page-link" href="<?= pageUrl($p, $search, $class_id) ?>"><?= $p ?></a>
                                                    </li>
                                                <?php endif; ?>
                                            <?php endforeach; ?>

                                            <!-- Next -->
                                            <li class="dt-paging-button page-item <?= ($page == $totalPage) ? 'disabled' : '' ?>">
                                                <a class="page-link next" href="<?= $nextPageUrl ?? '#' ?>">
                                                    <i class="icon-base bx bx-chevron-right icon-18px"></i>
                                                </a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>                                               
</div>
<script>
$(".option-version").change(function() {
    var version = $(this).val()
    var id =  $(this).attr('data-id')
    version = parseInt(version) + 1
    fetch('/admin/person_tournament/form/'+id+'?version='+version)
    .then(response => {
        if (!response.ok) throw new Error('Network response was not ok');
        return response.json(); // chuyển đổi dữ liệu JSON
    })
    .then(data => {
        console.log('Data:', data);
    })
    .catch(error => {
        console.error('Error:', error);
    });
})
function tableToCSV(table) {
  const rows = Array.from(table.querySelectorAll('tr'));
  const csv = rows.map(row => {
    const cells = Array.from(row.querySelectorAll('th,td'));
    return cells.map(cell => {
      let text = cell.innerText.trim();
      // escape " bằng cách gấp đôi và bọc toàn bộ cell bằng "
      text = text.replace(/"/g, '""');
      // nếu có dấu phẩy hoặc xuống dòng hoặc dấu " thì bọc bằng "
      if (/[",\n]/.test(text)) text = `"${text}"`;
      return text;
    }).join(',');
  }).join('\n');
  return csv;
}

function downloadCSV(filename, csvContent) {
  // thêm BOM để Excel nhận UTF-8 tốt
  const bom = '\uFEFF';
  const blob = new Blob([bom + csvContent], { type: 'text/csv;charset=utf-8;' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = filename;
  document.body.appendChild(a);
  a.click();
  a.remove();
  URL.revokeObjectURL(url);
}

document.getElementById('exportBtn').addEventListener('click', () => {
  const table = document.getElementById('myTable');
  const csv = tableToCSV(table);
  downloadCSV('table-data.csv', csv);
});

</script>
<?php  $this->load->view("back-end/modal/modal_delete"); ?>
