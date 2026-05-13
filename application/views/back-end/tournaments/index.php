<link rel="stylesheet" href="/assets/css/admin/main.css">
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
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 50px;">STT</th>
                                        <th class="text-center" style="width: 50px;">ID</th>
                                        <th >Ảnh</th>
                                        <th >Tên đầy đủ</th>
                                        <th>Tên ngắn</th>
                                        <th >Loai thẻ</th>
                                        <th>Số cầu thủ</th>
                                        <th>URL SEO</th>
                                        <th>Trạng thái</th>
                                        <th>Ngày đăng</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($list as $key  => $val) { ?>
                                        <tr class="box-<?=$val['id']?>">
                                            <td><?= $key+1; ?></td>
                                            <td><?= $val['id']; ?></td>
                                            <td><img src="https://cdn.fcoplayers.com/assets/images/tournaments/<?=$val['tournament_id']?>.png" width="50" style="border-radius: 0px;"></td>
                                            <td><?= $val['name']; ?></td>
                                            <td><?= $val['short_name'] ?></td>
                                            <td>
                                                <select class="form-control card-type" data-id="<?=$val['id']?>">
                                                    <option value="0">Loại mùa thẻ</option>
                                                    <?php foreach($types as $key => $value) { ?>
                                                        <option value="<?=$key?>" <?=$key == $val['type'] ? 'selected' : ''?>><?=$value?></option>
                                                    <?php } ?>
                                                </select>
                                            </td>

                                            <td><?= number_format($val['total_person']) ?></td>
                                            <td><a href="/<?= $val['slug']; ?>.html" target="_blank" rel="noopener noreferrer"><?= base_url(). $val['slug']; ?>.html</a></td>
                                            <td><?= ($val['status'] == 1)?'Hoạt động':"Không hoạt động" ?></td>
                                            <td><?= date('d-m-Y', strtotime($val['created_at'])) ?></td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a href="/admin/tournaments/form/<?= $val['id']; ?>">
                                                        <button style="font-size: 16px;" class="btn btn-primary" type="button" data-toggle="tooltip" title="Sửa danh mục"><i class="fa fa-pencil"></i> Sửa</button>
                                                    </a>
                                                    <a target="_blank" href="/admin/tournaments/persons/<?=$val['id']?>">
                                                        <button style="font-size: 16px;" class="btn btn-primary" type="button" data-toggle="tooltip" title="Sửa danh mục"><i class="fa fa-pencil"></i>Cầu thủ</button>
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
<script>
    $(".card-type").change(function() {
        var type = $(this).val()
        var id = $(this).attr('data-id')
        $.ajax({
            url: "/admin/tournaments/update-type",     // endpoint bạn xử lý
            method: "POST",
            dataType: "json",
            data: {
                id: id,
                type: type
            },
            success: function (res) {
            if (res && res.success) {
                // ví dụ: hiện thông báo nhẹ
                console.log("Cập nhật thành công:", res);
            } else {
                console.warn("Cập nhật thất bại:", res);
                // nếu muốn revert lại option cũ thì cần lưu oldValue trước khi đổi
            }
            },
            error: function (xhr, status, err) {
            console.error("AJAX error:", status, err, xhr.responseText);
            }
        });
    })
</script>
<?php  $this->load->view("back-end/modal/modal_delete"); ?>
