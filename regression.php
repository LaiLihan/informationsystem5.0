<table id="regression" class="table" 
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
            <th >檢視圖片</th> 
        </tr>
    </thead>
</table>
<?php if($_SESSION['authority'] == 1){ ?>
    <div style="text-align: right;">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#regressionModal" style="background: #B3BAE3; border-color:#B3BAE3; font-weight:900;">
            上傳檔案
        </button>
    </div>
<?php }?>

<!-- Modal -->
<div class="modal fade" id="regressionModal" tabindex="-1" aria-labelledby="regressionModalModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="regressionModalModalLabel">上傳檔案</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="regression_uploadForm" enctype="multipart/form-data" action="php/uploadregressionfile.php" method="POST">
            <div class="row mt-2">
                <div class="col-3 d-flex justify-content-end">
                    <label for="regression_schoolYear" class="form-label">學年度</label>
                </div>
                <div class="col-8 d-flex justify-content-start">
                    <input type="text" class="form-control" id="regression_schoolYear" name="schoolYear" required>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-3 d-flex justify-content-end">
                    <label for="regression_academy" class="form-label">學院</label>
                </div>
                <div class="col-8 d-flex justify-content-start">
                    <select id="regression_academy" name="academy" class="form-select" required onchange="renewRegrssion(this.value);">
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
                    <label for="regression_department" class="form-label">學系</label>
                </div>
                <div class="col-8 d-flex justify-content-start">
                    <select id="regression_department" name="department" required class="form-select">
                        <option value="">請選擇學系</option>
                    </select>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-3 d-flex justify-content-end">
                    <label for="regression_fileUpload" class="form-label">檔案</label>
                </div>
                <div class="col-8 d-flex justify-content-start">
                    <input type="file" class="form-control-file" id="regression_fileUpload" name="fileUpload[]" required multiple>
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


<div class="modal fade" id="picture" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <img id="modalpicture" src="" style="max-width: 100%; height: auto;">
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var $table = $('#regression');
    fetch('php/regression.php')
        .then(response => response.json())
        .then(data => {
            $table.bootstrapTable({
                data: data,
                columns: [
                    {field: 'school_year', title: '學年度', filterControl: 'select'},
                    {field: 'academy', title: '學院', filterControl: 'select'},
                    {field: 'department', title: '系所', filterControl: 'select'},
                    {field: 'filename', title: '檔案名稱', filterControl: 'input'},
                    {
                        title: '檢視圖片',
                        formatter: function(value, row, index) {
                            return '<a href="#" class="viewimage" data-filepath="' + row.filepath + '"><i class="bi bi-card-image" style="font-size: 30px;display: flex; justify-content: center; align-items: center;"></i></a>';
                        }
                    }
                ]
            });
        })
        .catch(error => {
            console.error('Error:', error);
        });

    function renewRegrssion(selectedAcademy) {
        var departmentSelect = document.getElementById('regression_department');
        departmentSelect.innerHTML = ''; // 清除現有選項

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

    var academySelect = document.getElementById('regression_academy');
    academySelect.onchange = function() {
        renewRegrssion(this.value);
    };

    $('#regression_uploadForm').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
            url: 'php/uploadregressionfile.php',
            type: 'POST',
            data: formData,
            processData: false, 
            contentType: false, 
            success: function(response) {
                alert(response); //從uploadfile.php印alert
                $('#regressionModal').modal('hide');
                location.reload(); // 刷新頁面
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('上傳失敗: ' + textStatus);
            }
        });
    });
});

$(document).ready(function() {
    // 當點擊檢視圖片時觸發
    $(document).on('click', '.viewimage', function() {
        var filepath = $(this).data('filepath'); // 從 data 屬性獲取圖片路徑
        $('#modalpicture').attr('src', 'php/picture.php?filepath=' + encodeURIComponent(filepath)); // 通過 AJAX 請求獲取圖片並設置到 modal 中
        $('#picture').modal('show').find('.modal-dialog').css('max-width', '60%');

    });

});
</script>