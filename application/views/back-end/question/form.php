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
<?php echo form_open_multipart('/admin/question/form/'.$id);?>
    <input type="hidden" id="id" name="post[id]" hidden value="<?= (isset($id) && $id > 0) ? $id : '' ?>" />
    <div class="col-md-6">
        <div class="form-group row">
            <label class="label" for="title">Câu hỏi</label>
            <textarea name="post[question]" id="question" class="form-control"><?= (isset($post) && $post['question'] != '') ? $post['question'] : '' ?></textarea>
        </div>
        <div class="form-group row">
            <label class="label" for="title">Câu trả lời</label>
            <textarea name="post[answer]" id="answer" class="form-control"><?= (isset($post) && $post['answer'] != '') ? $post['answer'] : '' ?></textarea>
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
</script>
