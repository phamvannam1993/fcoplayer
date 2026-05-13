<link rel="stylesheet" href="/assets/css/select2.min.css">
<style>
    .label-file {
        cursor: pointer;
    }

    .file,
    .file-image,
    .file-audio {
        opacity: 0;
    }
 </style>
<link rel="stylesheet" href="/assets/css/sweetalert.css">
<link rel="stylesheet" href="/assets/css/admin/main.css">
<?php echo form_open_multipart('/admin/person_blog/form/'.$id);?>
    <input type="hidden" id="id" name="post[id]" hidden value="<?= (isset($id) && $id > 0) ? $id : '' ?>" />
    <div class="col-md-6">
        <div class="form-group row">
            <label class="label" for="title" style="font-size: 30px;font-weight:700">Cầu thủ: <?= (isset($post)) ? $post['person_name'] : ''; ?></label>
        </div>
        <div class="form-group row">
            <label class="label" for="title">Tiều đề</label>
            <input type="text" name="post[title]" value="<?= (isset($post)) ? $post['title'] : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="title">Giá cũ</label>
            <input type="number" name="post[price_old]" value="<?= (isset($post)) ? $post['price_old'] : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="title">Giá mới</label>
            <input type="number" name="post[price]" value="<?= (isset($post)) ? $post['price'] : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="name">Mô tả</label>
            <textarea name="post[meta_des]" id="keyword" class="form-control" rows="5"><?= (isset($post)) ? $post['meta_des'] : ''; ?></textarea>  
        </div>
        <div class="form-group row">
            <label class="label" for="title">Nội dung</label>
            <textarea name="post[content]" id="editor"><?= (isset($post) && $post['content'] != '') ? $post['content'] : '' ?></textarea>
        </div>
        <div class="form-group row">
            <label class="label" for="index">Hiển thị</label>
            <select name="post[index]" id="index" class="form-control">
                <option <?= (isset($post) && $post['index'] == 0) ?"selected" : '' ?> value="0">Ẩn</option>
                <option <?= (isset($post) && $post['index'] == 1) ?"selected" : '' ?> value="1">Hiển thị</option>
            </select> 
        </div>
        <button type="submit" class="form-control btn btn-primary submit px-3"><?= ($id > 0)  ? "Sửa" : "Thêm mới" ?></button>
    </div>
   
</form>
<script src="/assets/js/jquery.validate.min.js"></script>
<script src="/assets/js/select2.min.js"></script>
<script src="/assets/js/sweetalert.min.js"></script>
<script src="/ckeditor/ckeditor.js"></script>
<script defer type="text/javascript">
    CKEDITOR.replace('post[content]');
    $('.file').change(function(e) {
        var id = $(this).attr('data-id')
        file = this.files[0];
        if (file) {
            let reader = new FileReader();
            reader.onload = function (event) {
                $("#"+id).attr("src", event.target.result);
            };
            reader.readAsDataURL(file);
        }
    });
</script>
