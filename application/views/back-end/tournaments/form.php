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
<?php echo form_open_multipart('/admin/tournaments/form/'.$id);?>
    <input type="hidden" id="id" name="post[id]" hidden value="<?= (isset($id) && $id > 0) ? $id : '' ?>" />
    <div class="col-md-6">
        <div class="form-group row">
            <label class="label" for="title" style="font-size: 30px;font-weight:700"> <?= (isset($post)) ? $post['name'] : ''; ?></label>
        </div>
        <div class="form-group mb-3" style="text-align: center;">
            <label for="meta_image">
                <img src="/<?= (isset($post) && $post['meta_image'] != '') ? $post['meta_image'] : 'assets/images/avt.png' ?>" style="cursor:pointer" id="mainImage" width="300px" height="200px" alt=" ảnh sản page">
            </label>
            <p>Ảnh đại diện</p>
            <input type="file" style="width: 0;" accept="image/png, image/jpeg" onchange="document.getElementById('mainImage').src = window.URL.createObjectURL(this.files[0])" id="meta_image" name="meta_image">
        </div>
        <div class="form-group row">
            <label class="label" for="name">Tên</label>
            <input type="text" name="post[name]" value="<?= (isset($post)) ? $post['name'] : ''; ?>" class="form-control" disabled />
        </div>
        <div class="form-group row">
            <label class="label" for="index">Trạng thái</label>
            <select name="post[status]" id="status" class="form-control">
                <option <?= (isset($post) && $post['status'] == 0) ?"selected" : '' ?> value="0">Không hoạt động</option>
                <option <?= (isset($post) && $post['status'] == 1) ?"selected" : '' ?> value="1">Hoạt động</option>
            </select> 
        </div>
        <div class="mb-3">
            <div class="upload-box">
                <div class="feature-image-label">
                    <i>Ảnh mùa thẻ</i>
                </div>

                <div class="image-input-group">
                    <input type="text"  name="post[image_url]" class="form-control" id="image-url" value="<?= (isset($post)) ? $post['image_url'] : ''; ?>" name="icon">
                </div>

                <img class="preview-image" id="preview" src="<?= (isset($post)) ? $post['image_url'] : ''; ?>" alt="Ảnh icon" width="100">
            </div>
        </div>
        <div class="form-group row">
            <label class="label" for="title">Tiêu đề nội dung</label>
            <input type="text" name="post[title_content]" value="<?= (isset($post)) ? $post['title_content'] : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="title">Nội dung</label>
            <textarea name="post[content]" id="editor"><?= (isset($post) && $post['content'] != '') ? $post['content'] : '' ?></textarea>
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

    $(".remove-btn-file").click(function() {
        $(".preview-item").remove()
    })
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
