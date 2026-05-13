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
<?php echo form_open_multipart('/admin/traits/form/'.$id);?>
    <input type="hidden" id="id" name="post[id]" hidden value="<?= (isset($id) && $id > 0) ? $id : '' ?>" />
    <div class="col-md-6">
        <div class="form-group row">
            <label class="label" for="title">Tên</label>
            <input type="text" name="post[name]" value="<?= (isset($post)) ? $post['name'] : ''; ?>" class="form-control" />
        </div>
        <div class="form-group row">
            <label class="label" for="name">Mô tả</label>
            <textarea name="post[description]" id="keyword" class="form-control" rows="5"><?= (isset($post)) ? $post['description'] : ''; ?></textarea>  
        </div>
        <button type="submit" class="form-control btn btn-primary submit px-3"><?= ($id > 0)  ? "Sửa" : "Thêm mới" ?></button>
    </div>
</form>

<script src="/assets/js/jquery.validate.min.js"></script>
<script src="/assets/js/select2.min.js"></script>
<script src="/assets/js/sweetalert.min.js"></script>
<script src="/ckeditor/ckeditor.js"></script>
<script defer type="text/javascript">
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

