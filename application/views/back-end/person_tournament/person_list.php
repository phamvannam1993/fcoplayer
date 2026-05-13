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
    <form method="GET" action="">
        <div class="search-container">
            <input type="text" id="search-box" placeholder="Tìm kiếm..." name="search">
            <button id="search-button">🔍</button>
        </div>
    </form>
    <div class="main_change">
        <div class="doing">
            <div class="col-lg-12 grid-margin stretch-card">
        
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 50px;">STT</th>
                                        <th class="text-center" style="width: 50px;">ID</th>
                                        <th class="text-center">Cầu thủ</th>
                                        <th class="text-center">Tên ngắn gọn</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($datas as $key  => $val) { ?>
                                        <tr class="box-<?=$val['id']?>">
                                            <td class="text-center"><?= $key+1; ?></td>
                                            <td class="text-center"><?= $val['id']; ?></td>
                                            <td class="text-center"><?= $val['name']; ?></td>
                                            <td class="text-center"><?= $val['name_sort']; ?></td>
                                            <td class="id-<?= $val['person_id']; ?>">
                                                <a class="<?=$val['is_use'] ? '' : 'hidden'?> use" href="javascript:void(0)" onclick="deletePerson('/admin/tournaments/persons/use/<?= $val['person_id']; ?>?id=<?=$id?>', <?= $val['person_id']; ?>)">
                                                    <button style="font-size: 16px;" class="btn btn-primary" type="button" data-toggle="tooltip" title="Sửa danh mục"><i class="fa fa-pencil"></i> Đã sử dụng</button>
                                                </a>
                                                <a class="<?=$val['is_use'] ? 'hidden' : ''?> not-use" href="javascript:void(0)" onclick="activePerson('/admin/tournaments/persons/use/<?= $val['person_id']; ?>?id=<?=$id?>', <?= $val['person_id']; ?>)">
                                                    <button style="font-size: 16px;" class="btn btn-primary" type="button" data-toggle="tooltip" title="Sửa danh mục"><i class="fa fa-pencil"></i> Sử dụng cầu thủ</button>
                                                </a>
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
                                                        <a class="page-link" href="<?= pageUrl($p) ?>"><?= $p ?></a>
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
    function activePerson(url, person_id) {
        $('.id-'+person_id).find('.use').removeClass('hidden')
        $('.id-'+person_id).find('.not-use').addClass('hidden')
        $.get(url, { id: 123 }, function(response) {
            console.log(response);
        });
    }

    function deletePerson(url, person_id) {
        $('.id-'+person_id).find('.use').addClass('hidden')
        $('.id-'+person_id).find('.not-use').removeClass('hidden')
        $.get(url, { is_delete: 1 }, function(response) {
            console.log(response);
        });
    }
</script>
<?php  $this->load->view("back-end/modal/modal_delete"); ?>
