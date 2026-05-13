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
<?php echo form_open_multipart('/admin/code/form/'.$id);?>
    <input type="hidden" id="id" name="code[id]" hidden value="<?= (isset($id) && $id > 0) ? $id : '' ?>" />
    <div class="col-md-6">
        <div class="form-group row">
            <label class="label" for="title">Mã nhận quà</label>
            <input type="text" name="code[code]" value="<?= (isset($code)) ? $code->code : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="name">Chọn tài khoản</label>
            <select class="form-select form-control" name="code[account_id]">
                <?php foreach($accountList as $key => $value) { ?>
                    <option value="<?php echo $value["id"] ?>" <?php echo isset($code->account_id) && $code->account_id == $value["id"] ? 'selected' : "" ?>><?php echo $value["username"]?></option>
                <?php } ?>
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
    CKEDITOR.replace('description');
</script>
