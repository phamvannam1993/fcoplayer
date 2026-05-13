<link rel="stylesheet" href="/assets/css/admin/main.css">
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
                                        <th class="text-center">Tên</th>
                                        <th class="text-center">Mô tả</th>
                                        <th>Ngày đăng</th>
                                    </tr>
                                </thead>
                               
                                <tbody>
                                    <?php foreach ($datas as $key  => $val) { ?>
                                        <tr class="box-<?=$val['id']?>">
                                            <td class="text-center"><?= $key+1; ?></td>
                                            <td class="text-center"><?= $val['id']; ?></td>
                                            <td class="text-center"><?= $val['name']; ?></td>
                                            <td class="text-center"><?= $val['description']; ?></td>
                                            <td><?= date('d-m-Y', strtotime($val['created_at'])) ?></td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a href="/admin/traits/form/<?= $val['id']; ?>">
                                                        <button style="font-size: 16px;" class="btn btn-primary" type="button" data-toggle="tooltip" title="Sửa danh mục"><i class="fa fa-pencil"></i> Sửa</button>
                                                    </a>
                                                </div>
                                            </td>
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
<?php  $this->load->view("back-end/modal/modal_delete"); ?>
