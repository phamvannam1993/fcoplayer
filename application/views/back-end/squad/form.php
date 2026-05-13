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
<?php echo form_open_multipart('/admin/squad/form/'.$id);?>
    <input type="hidden" id="id" name="post[id]" hidden value="<?= (isset($id) && $id > 0) ? $id : '' ?>" />
    <div class="col-md-6">
        <div class="form-group row">
            <label class="label" for="title">Tiêu đề</label>
            <input type="text" name="post[title]" value="<?= (isset($post)) ? $post['title'] : ''; ?>" class="form-control" />
        </div>

        <div class="form-group row">
            <label class="label" for="description">Mô tả</label>
            <textarea name="post[description]" id="keyword" class="form-control" rows="5"><?= (isset($post)) ? $post['description'] : ''; ?></textarea>  
        </div>

        <div class="form-group row">
            <label class="label" for="index">Trạng thái</label>
            <select name="post[status]" id="status" class="form-control">
                <option <?= (isset($post) && $post['status'] == 0) ?"selected" : '' ?> value="0">Không duyệt</option>
                <option <?= (isset($post) && $post['status'] == 1) ?"selected" : '' ?> value="1">Duyệt</option>
            </select> 
        </div>
        <div class="mb-3">
            <div class="upload-box">
                <div class="feature-image-label">
                    <i>Ảnh đội hình</i>
                </div>

                <div class="image-input-group">
                    <input type="text"  name="post[image_url]" class="form-control" id="image-url" value="<?= (isset($post)) ? $post['image_url'] : ''; ?>" name="icon">
                </div>

                <img class="preview-image" id="preview" src="<?= (isset($post)) ? $post['image_url'] : ''; ?>" alt="Ảnh icon" width="100">
            </div>
        </div>
        <button type="submit" class="form-control btn btn-primary submit px-3"><?= ($id > 0)  ? "Sửa" : "Thêm mới" ?></button>
    </div>
   
</form>
<script src="/assets/js/jquery.validate.min.js"></script>
<script src="/assets/js/select2.min.js"></script>
<script src="/assets/js/sweetalert.min.js"></script>
<script src="/ckeditor/ckeditor.js"></script>
<script defer type="text/javascript">
    const input = document.getElementById('image-url');
    const preview = document.getElementById('preview');
    const inputImage = document.getElementById('feature-image');
    const previewImage = document.getElementById('preview-feature-image');
    input.addEventListener('input', function () {
      preview.src = this.value;
    });

    inputImage.addEventListener('input', function () {
        previewImage.src = this.value;
    });
</script>
