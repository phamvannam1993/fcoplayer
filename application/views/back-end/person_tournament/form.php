<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .label-file {
        cursor: pointer;
    }

    .file,
    .file-image,
    .file-audio {
        opacity: 0;
    }
    body {
  font-family: Arial, sans-serif;
  padding: 20px;
}
.feature-image-label {
  font-weight: bold;
  font-size: 14px;
}
.feature-image-label i {
  font-style: italic;
  color: #555;
}
#club-wrapper button.btn.btn-danger.remove-box {
    height: 45px;
    margin-top: 30px;
}
.image-input-group {
  display: flex;
  margin-top: 5px;
  margin-bottom: 10px;
}
.image-input-group input {
  flex: 1;
  padding: 8px;
  font-size: 14px;
  border: 1px solid #ccc;
  border-radius: 4px 0 0 4px;
}
.image-input-group button {
  background-color: #ffc107;
  border: none;
  padding: 8px 12px;
  font-size: 14px;
  cursor: pointer;
  border-radius: 0 4px 4px 0;
}
.preview-image {
  max-height: 300px;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    position: absolute;
    top: 0px;
}
#club-wrapper .form-group,
#trait-wrapper .form-group { 
    width: 250px;
}
 </style>
<link rel="stylesheet" href="/assets/css/sweetalert.css">
<link rel="stylesheet" href="/assets/css/admin/main.css">
<?php echo form_open_multipart('/admin/person_tournament/form/'.$id);?>
    <input type="hidden" id="id" name="post[id]" hidden value="<?= (isset($id) && $id > 0) ? $id : '' ?>" />
    <div class="col-md-6">
        <div class="form-group row">
            <label class="label" for="title" style="font-size: 30px;font-weight:700">Cầu thủ: <?= (isset($post)) ? $post['person_name'] : ''; ?></label>
        </div>
        <div class="form-group row">
            <label class="label" for="title">Giá cũ</label>
            <input type="number" name="post[price_old]" value="<?= (isset($post)) ? $post['price_old'] : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="title">Giá mới</label>
            <input type="number" name="post[price]" value="<?= (isset($post)) ? $post['price'] : ''; ?>" class="form-control" />
        </div>
        <div class="col-md-12 row">
            <div class="form-group col-md-4">
                <label class="label" for="title">ngày sinh</label>
                <input type="number" name="post[bt_day]" value="<?= (isset($post)) ? $post['bt_day'] : ''; ?>" class="form-control" />
            </div>
            <div class="form-group col-md-4">
                <label class="label" for="title">tháng sinh</label>
                <input type="number" name="post[bt_month]" value="<?= (isset($post)) ? $post['bt_month'] : ''; ?>" class="form-control" />
            </div>
            <div class="form-group col-md-4">
                <label class="label" for="title">Năm sinh</label>
                <input type="number" name="post[bt_year]" value="<?= (isset($post)) ? $post['bt_year'] : ''; ?>" class="form-control" />
            </div>
        </div>
        <div class="form-group row">
            <label class="label" for="title">Nội dung</label>
            <textarea name="post[content]" id="editor"><?= (isset($post) && $post['content'] != '') ? $post['content'] : '' ?></textarea>
        </div>
        <button type="submit" class="form-control btn btn-primary submit px-3"><?= ($id > 0)  ? "Sửa" : "Thêm mới" ?></button>
    </div>
   
    <template id="club-template">
    <div class="club-box row mb-3">

        <div class="form-group col-md-5">
            <label>Năm</label>
            <input type="text" name="year[]" class="form-control"/>
        </div>

        <div class="form-group col-md-5">
            <label>Club</label>
            <select class="form-control club-select" name="club[]">
                <?php foreach($clubs as $club) { ?>
                    <option value="<?= $club['club_id'] ?>"><?= $club['name'] ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="col-md-2 d-flex">
            <button type="button" class="btn btn-danger remove-box">Xóa</button>
        </div>

    </div>
    
</template>
<template id="trait-template">
    <div class="trait-box row mb-3">
        <div class="form-group col-md-7">
            <select class="form-control trait-select" name="trait[]">
                <?php foreach($traits as $trait) { ?>
                    <option value="<?= $trait['traits_id'] ?>"
                        <?= trim($trait['traits_id']) == trim($traitPerson['trait_id']) ? 'selected' : '' ?>>
                        <?= $trait['name'] ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="col-md-2 d-flex">
            <button type="button" class="btn btn-danger remove-box">Xóa</button>
        </div>
    </div>
</template>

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
    $(document).ready(function() {
        $('.club-select').select2({
            placeholder: "Chọn câu lạc bộ",
            width: '100%'
        });
    });

    $(document).ready(function() {
        $('.trait-select').select2({
            placeholder: "Chọn chỉ số ẩn",
            width: '100%'
        });
    });

    document.getElementById('add-box').addEventListener('click', function() {
        let template = document.getElementById('club-template').content.cloneNode(true);
        document.getElementById('club-wrapper').appendChild(template);
    });

    document.getElementById('add-box-trait').addEventListener('click', function() {
        let template = document.getElementById('trait-template').content.cloneNode(true);
        document.getElementById('trait-wrapper').appendChild(template);
    });

    // Xóa box
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-box')) {
            e.target.closest('.club-box').remove();
        }
    });

        // Xóa box
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-box')) {
            e.target.closest('.trait-box').remove();
        }
    });
</script>

