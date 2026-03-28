<table id="regression4_0" class="table" 
        data-pagination="true"
        data-search="true"
        data-show-columns="true"
        data-filter-control="true"
        data-show-search-clear-button="true"
        data-filter-strict-search="true"
        data-sortable="true"
        data-sort-name="academy">
    <thead>
        <tr class="table-active text-center">
            <th data-field="school_year" data-filter-control="select" data-sortable="true">學年度</th>
            <th data-field="academy" data-filter-control="select" data-sortable="true">學院</th>
            <th data-field="department" data-filter-control="select" data-sortable="true">系所</th>
            <th data-field="filename" data-filter-control="input">檔案名稱</th>
            <th>檢視圖片</th> 
        </tr>
    </thead>
</table>

<?php if($_SESSION['authority'] == 1){ ?>
    <div style="text-align: right;">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#regression4_0Modal" style="background: #B3BAE3; border-color:#B3BAE3; font-weight:900;">
            上傳檔案
        </button>
    </div>
<?php }?>

<div class="modal fade" id="regression4_0Modal" tabindex="-1" aria-labelledby="regression4_0ModalModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="regression4_0ModalModalLabel">上傳檔案</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="regression4_0_uploadForm" enctype="multipart/form-data" action="php/uploadregressionfile.php" method="POST">
            <div class="row mt-2">
                <div class="col-3 d-flex justify-content-end">
                    <label for="regression4_0_schoolYear" class="form-label">學年度</label>
                </div>
                <div class="col-8 d-flex justify-content-start">
                    <input type="text" class="form-control" id="regression4_0_schoolYear" name="schoolYear" required>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-3 d-flex justify-content-end">
                    <label for="regression4_0_academy" class="form-label">學院</label>
                </div>
                <div class="col-8 d-flex justify-content-start">
                    <select id="regression4_0_academy" name="academy" class="form-select" required onchange="renewRegression4_0(this.value);">
                        <option value="" disabled selected hidden>請選擇學院</option>
                        <option value="文學院">文學院</option>
                        <option value="傳播學院">傳播學院</option>
                        <option value="教育學院">教育學院</option>
                        <option value="藝術學院">藝術學院</option>
                        <option value="醫學院">醫學院</option>
                        <option value="理工學院">理工學院</option>
                        <option value="外國語文學院">外國語文學院</option>
                        <option value="民生學院">民生學院</option>
                        <option value="織品服裝學院">織品服裝學院</option>
                        <option value="法律學院">法律學院</option>
                        <option value="社會科學院">社會科學院</option>
                        <option value="管理學院">管理學院</option>
                    </select>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-3 d-flex justify-content-end">
                    <label for="regression4_0_department" class="form-label">學系</label>
                </div>
                <div class="col-8 d-flex justify-content-start">
                    <select id="regression4_0_department" name="department" required class="form-select">
                        <option value="">請選擇學系</option>
                    </select>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-3 d-flex justify-content-end">
                    <label for="regression4_0_fileUpload" class="form-label">檔案</label>
                </div>
                <div class="col-8 d-flex justify-content-start">
                    <input type="file" class="form-control-file" id="regression4_0_fileUpload" name="fileUpload[]" required multiple>
                </div>
            </div>
            <div class="row">
                <div class="col d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary" style="background: #B3BAE3; border-color:#B3BAE3; font-weight:bold">上傳</button>
                </div>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="picture4_0" tabindex="-1" aria-labelledby="imageModalLabel4_0" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <img id="modalpicture4_0" src="" style="max-width: 100%; height: auto;">
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var $table = $('#regression4_0');

    fetch('php/regression4_0.php')
        .then(response => response.json())
        .then(data => {
            $table.bootstrapTable({
                data: data,
                columns: [
                    {field: 'school_year', title: '學年度', filterControl: 'select'},
                    {field: 'academy', title: '學院', filterControl: 'select'},
                    {field: 'department', title: '系所', filterControl: 'select'},
                    {field: 'filename', title: '檔案名稱', filterControl: 'input', filterControlPlaceholder: '請輸入關鍵字查詢'},
                    {
                        title: '檢視圖片',
                        formatter: function(value, row, index) {
                            return '<a href="#" class="viewimage4_0" data-filepath="' + row.filepath + '"><i class="bi bi-card-image" style="font-size: 30px;display: flex; justify-content: center; align-items: center;"></i></a>';
                        }
                    }
                ]
            });
        })
        .catch(error => {
            console.error('Error:', error);
        });

    function renewRegression4_0(selectedAcademy) {
        var departmentSelect = document.getElementById('regression4_0_department');
        departmentSelect.innerHTML = '';

        if (!selectedAcademy) {
            var defaultOption = document.createElement('option');
            defaultOption.value = '';
            defaultOption.text = '請選擇學系';
            departmentSelect.appendChild(defaultOption);
            return;
        }

        var departments = accountAcademy[selectedAcademy] || [];
        departments.forEach(function(department) {
            var option = document.createElement('option');
            option.value = department;
            option.text = department;
            departmentSelect.appendChild(option);
        });
    }

    var academySelect = document.getElementById('regression4_0_academy');
    academySelect.onchange = function() {
        renewRegression4_0(this.value);
    };

    $('#regression4_0_uploadForm').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
            url: 'php/uploadregressionfile.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                alert(response);
                $('#regression4_0Modal').modal('hide');
                location.reload();
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('上傳失敗: ' + textStatus);
            }
        });
    });
});

$(document).ready(function() {
    $(document).on('click', '.viewimage4_0', function() {
        var filepath = $(this).data('filepath');
        $('#modalpicture4_0').attr('src', 'php/picture.php?filepath=' + encodeURIComponent(filepath));
        $('#picture4_0').modal('show').find('.modal-dialog').css('max-width', '60%');
    });
});
</script>