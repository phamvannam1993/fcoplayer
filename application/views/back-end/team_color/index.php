<link rel="stylesheet" href="/assets/css/admin/main.css">
<style>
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
                <form method="GET" action="">
                    <div class="search-container">
                        <input type="text" id="search-box" placeholder="Tìm kiếm..." name="search" value="<?=isset($search) ? $search : ''?>">
                        <button id="search-button">🔍</button>
                    </div>
                </form>
                    <div class="card-body">
                        <a class="btn btn-primary" href="/admin/team/create">Thêm mới<a>
                        <div class="table-responsive">
                            <table class="table table-striped" id="myTable">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 50px;">STT</th>
                                        <th class="text-center">Tên</th>
                                        <th class="text-center">Số lượng cầu thủ</th>
                                        <th class="text-center">Danh sách cầu thủ</th>
                                        <th>Ngày đăng</th>
                                        <th></th>
                                    </tr>
                                </thead>
                               
                                <tbody>
                                    <?php foreach ($datas as $key  => $val) { ?>
                                        <tr class="box-<?=$val['team_color_id']?>">
                                            <td class="text-center"><?= $key+1; ?></td>
                                            <td class="text-center"><?= $val['team_name']; ?></td>
                                            <td class="text-center"><?= $val['min_players']; ?></td>
                                            <td class="text-center"><?= $val['players']; ?></td>
                                            <td><?= date('d-m-Y', strtotime($val['created_at'])) ?></td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a href="/admin/team/form/<?= $val['team_color_id']; ?>">
                                                        <button style="font-size: 16px;" class="btn btn-primary" type="button" data-toggle="tooltip" title="Sửa danh mục"><i class="fa fa-pencil"></i> Sửa thông số</button>
                                                    </a>
                                                    <a href="/admin/team/edit/<?= $val['team_color_id']; ?>">
                                                        <button style="font-size: 16px;" class="btn btn-primary" type="button" data-toggle="tooltip" title="Sửa danh mục"><i class="fa fa-pencil"></i> Sửa cầu thủ</button>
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
