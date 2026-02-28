<table id="competetable" class="table" 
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
            <th data-field="academy" data-filter-control="select" data-sortable="true">學院名</th>
            <th data-field="department" data-filter-control="select" data-sortable="true">系所名</th>
            <th data-field="filename" data-filter-control="select">檔案名稱</th>
            <th >檢視圖片/下載檔案</th> 
        </tr>
    </thead>
</table>
<?php if($_SESSION['authority'] == 1){ ?>
    <div style="text-align: right;">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#competeModal" style="background: #B3BAE3; border-color:#B3BAE3; font-weight:900;">
            上傳檔案
        </button>
    </div>
<?php }?>

<!-- Modal -->
<div class="modal fade" id="competeModal" tabindex="-1" aria-labelledby="competeModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="competeModalLabel">上傳檔案</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="compete_uploadForm" enctype="multipart/form-data" action="php/uploadcompetefile.php" method="POST">
            <div class="row mt-2">
                <div class="col-3 d-flex justify-content-end">
                    <label for="compete_schoolYear" class="form-label">學年度</label>
                </div>
                <div class="col-8 d-flex justify-content-start">
                    <input type="text" class="form-control" id="compete_schoolYear" name="schoolYear" required>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-3 d-flex justify-content-end">
                    <label for="compete_academy" class="form-label">學院</label>
                </div>
                <div class="col-8 d-flex justify-content-start">
                    <select id="compete_academy" name="academy" class="form-select" required onchange="renewCompete(this.value);">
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
                    <label for="compete_department" class="form-label">學系</label>
                </div>
                <div class="col-8 d-flex justify-content-start">
                    <select id="compete_department" name="department" required class="form-select">
                        <option value="">請選擇學系</option>
                    </select>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-3 d-flex justify-content-end">
                    <label for="compete_fileUpload" class="form-label">檔案</label>
                </div>
                <div class="col-8 d-flex justify-content-start">
                    <input type="file" class="form-control-file" id="compete_fileUpload" name="fileUpload[]" required multiple>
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

<div class="modal fade" id="image" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <img id="modalimage" src="" style="height: auto;">
            </div>
        </div>
    </div>
</div>

<!-- 加 Modal 大圖 -->
<div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-labelledby="imagePreviewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="imagePreviewModalLabel">圖片預覽</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="text-align:center;">
        <img id="previewImage" src="" alt="圖片預覽" style="max-width:100%; max-height:80vh;">
      </div>
    </div>
  </div>
</div>

<!-- 加 Modal 大圖 -->
<div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-labelledby="imagePreviewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="imagePreviewModalLabel">圖片預覽</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="text-align:center;">
        <img id="previewImage" src="" alt="圖片預覽" style="max-width:100%; max-height:80vh;">
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var $table = $('#competetable');

    fetch('php/compete.php')
        .then(response => response.json())
        .then(data => {
            $table.bootstrapTable({
                data: data,
                columns: [
                    {field: 'school_year', title: '學年度', filterControl: 'select'},
                    {field: 'academy', title: '學院名', filterControl: 'select'},
                    {field: 'department', title: '系所名', filterControl: 'select'},
                    {field: 'filename', title: '檔案名稱', filterControl: 'select'},
                    {
                        title: '檢視圖片/下載檔案',
                        formatter: function(value, row, index) {
                            var filepath = encodeURIComponent(row.filepath);
                            var html = '<a href="javascript:void(0);" onclick="handleCompeteClick(\'' + filepath + '\')">' +
                                (row.filepath.match(/\.(csv)$/i) ? 
                                    '<i class="bi bi-file-earmark-arrow-down-fill"></i>' :
                                    '<i class="bi bi-card-image" style="font-size: 30px; display: flex; justify-content: center; align-items: center;"></i>'
                                ) +
                                '</a>';
                            return html;
                        }
                    }
                ]
            });
        })
        .catch(error => {
            console.error('Error:', error);
        });

    var academySelect = document.getElementById('compete_academy');
    academySelect.onchange = function() {
        renewCompete(this.value);
    };

    function renewCompete(selectedAcademy) {
        var departmentSelect = document.getElementById('compete_department');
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

    $('#compete_uploadForm').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(this);

        $.ajax({
            url: 'php/uploadcompetefile.php',
            type: 'POST',
            data: formData,
            processData: false, 
            contentType: false, 
            success: function(response) {
                alert(response);
                $('#competeModal').modal('hide');
                location.reload();
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('上傳失敗: ' + textStatus);
            }
        });
    });
});

// 處理點擊（判斷是csv還是圖片）
function handleCompeteClick(filepath) {
    if (filepath) {
        var decodedPath = decodeURIComponent(filepath);
        var fileExtension = decodedPath.split('.').pop().toLowerCase();

        if (fileExtension === 'csv') {
            // 是 CSV → 下載
            downloadCompeteFile(filepath);
        } else if (['jpg', 'jpeg', 'png', 'gif'].includes(fileExtension)) {
            // 是圖片 → 預覽
            previewCompeteImage(filepath);
        } else {
            alert('不支援的檔案類型');
        }
    }
}

// 下載 CSV 檔案
function downloadCompeteFile(filepath) {
    fetch('php/picture.php?filepath=' + filepath)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.blob();
        })
        .then(blob => {
            var decodedPath = decodeURIComponent(filepath);
            var filename = decodedPath.split('/').pop();

            var url = window.URL.createObjectURL(blob);
            var a = document.createElement('a');
            a.href = url;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            a.remove();
            window.URL.revokeObjectURL(url);
        })
        .catch(error => {
            console.error('Download error:', error);
            alert('下載失敗，請稍後再試一次');
        });
}

// 預覽圖片
function previewCompeteImage(filepath) {
    var imgUrl = 'php/picture.php?filepath=' + filepath;
    var previewImage = document.getElementById('previewImage');
    previewImage.src = imgUrl;
    var imagePreviewModal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
    imagePreviewModal.show();
}
</script>


