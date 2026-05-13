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
<?php echo form_open_multipart('/admin/country/form/'.$id);?>
    <input type="hidden" id="id" name="name[id]" hidden value="<?= (isset($id) && $id > 0) ? $id : '' ?>" />
    <?php for ($step = 1; $step <= 4; $step++): ?>
    <div class="row mb-4">
        <div class="col-md-12">
            <h5 class="mb-3">Bước <?= $step ?></h5>
        </div>

        <?php foreach ($attrNames as $key => $label): ?>
            <div class="col-md-2">
                <div class="form-group">
                    <label class="label"><?= $label ?></label>
                    <input
                        type="number"
                        name="step<?= $step ?>[<?= $key ?>]"
                        value="<?= isset($attributes[$step][$key]) ? $attributes[$step][$key] : '' ?>"
                        class="form-control"
                        min="0"
                        max="99"
                    />
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endfor; ?>
    <div class="col-md-6">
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
