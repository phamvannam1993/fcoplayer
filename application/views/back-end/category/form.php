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
<?php echo form_open_multipart('/admin/category/form/'.$id);?>
    <input type="hidden" id="id" name="name[id]" hidden value="<?= (isset($id) && $id > 0) ? $id : '' ?>" />
    <div class="col-md-6">
        <div class="form-group row">
            <label class="label" for="title">Tên</label>
            <input type="text" name="category[name]" value="<?= (isset($category)) ? $category->name : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="title">Nhập URL SEO</label>
            <input type="text" name="category[slug]" value="<?= (isset($category)) ? $category->slug : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="title">Title</label>
            <input type="text" name="category[title]" value="<?= (isset($category)) ? $category->title : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="meta_des">Description</label>
            <input type="text" name="category[meta_des]" value="<?= (isset($category)) ? $category->meta_des : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="title">Nội dung</label>
            <textarea name="category[content]" id="editor"><?= (isset($category) && $category->content != '') ? $category->content : '' ?></textarea>
        </div>
        <button type="submit" class="form-control btn btn-primary submit px-3"><?= ($id > 0)  ? "Sửa" : "Thêm mới" ?></button>
    </div>
   
</form>
<script src="/assets/js/jquery.validate.min.js"></script>
<script src="/assets/js/select2.min.js"></script>
<script src="/assets/js/sweetalert.min.js"></script>
<script src="/ckeditor/ckeditor.js"></script>
<script defer type="text/javascript">
    CKEDITOR.replace('category[content]');
</script>
