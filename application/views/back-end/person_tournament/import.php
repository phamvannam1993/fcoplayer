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
<?php echo form_open_multipart('/admin/person_tournament/import');?>
    <div class="col-md-6">
        <div class="form-group row">
            <label class="label" for="title">Dữ liệu</label>
            <textarea name="data_json" id="data_json" rows="10" class="form-control"></textarea>
        </div>
        <button type="submit" class="form-control btn btn-primary submit px-3">Xác nhận</button>
    </div>
  
</form>

