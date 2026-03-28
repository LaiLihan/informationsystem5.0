<!-- 工具列，包含按鈕  -->
<div id="tableToolbarLS" class="d-flex">
    <button type="button" onclick="rg_olap()" class="btn btn-info custom-btn" data-bs-toggle="modal" data-bs-target="#regression_olap_modal">
        產生OLAP圖表
    </button>
    &nbsp;
    &nbsp;
    <!--<button type="button" onclick="rg_an()" class="btn btn-info custom-btn" data-bs-toggle="modal" data-bs-target="#regression_an_modal">
        產生迴歸分析結果
    </button>產生迴歸係數 new -->
     &nbsp;
    &nbsp;
    <button type="button" class="btn btn-info custom-btn-example" data-bs-toggle="modal" data-bs-target="#regression_example">
        <i class="bi bi-info-circle"></i>&nbsp範例
    </button>
</div>
<div class="mb-2" id="targetTypeSelect"><!-- 變成勾選的表格 new -->
    <label class="me-3">
        <input type="checkbox" value="在校成績" checked> 在校成績
    </label>
    <label class="me-3">
        <input type="checkbox" value="書審成績" checked> 書審成績
    </label>
</div>


<div class="mb-2">
    <span id="significanceNote" style="color:#d63384; font-weight:700;">
        *代表顯著水準為0.1下顯著；**代表顯著水準為0.05下顯著；***代表顯著水準為0.01下顯著
    </span>

    <label class="ms-3">
        <input type="checkbox" id="onlySignificant"> 只顯示顯著
    </label>
</div>
<div class="mb-2" id="subjectSelectArea"><!--增加多元表現的多選_NEW-->
    <span class="me-2">多元表現紀錄：</span>
    <label class="me-2"><input type="checkbox" value="學生學期成績" class="subjectFilter"> 學生學期成績</label>
    <label class="me-2"><input type="checkbox" value="作品成果紀錄" class="subjectFilter"> 作品成果紀錄</label>
    <label class="me-2"><input type="checkbox" value="其他多元表現紀錄" class="subjectFilter"> 其他多元表現紀錄</label>
    <label class="me-2"><input type="checkbox" value="檢定證照紀錄" class="subjectFilter"> 檢定證照紀錄</label>
    <label class="me-2"><input type="checkbox" value="競賽參與紀錄" class="subjectFilter"> 競賽參與紀錄</label>
</div>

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
            <th data-field="target_type">成績類型</th><!-- 新增成績類型 new -->
            <th data-field="subject_name">多元表現紀錄</th><!-- 新增多元表現紀錄篩選 new -->
            <th data-field="coef_value" data-filter-control="input">係數</th> <!-- 新增放係數的欄位 new -->
            <th data-field="p_value" data-filter-control="input">P-value結果</th>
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



<!-- OLAP_Moda_NEW -->
<div class="modal fade" id="regression_olap_modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">書審資料 OLAP</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>比較維度</label>
                        <select id="rg_xAxisSelect" class="form-control">
                            <option value="school_year">學年度</option>
                            <option value="academy">學院</option>
                            <option value="department">系所</option>
                            <option value="target_type">成績類型</option>
                            <option value="subject_name">多元表現紀錄</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label>分析指標</label>
                        <select id="rg_measureSelect" class="form-control">
                            <option value="coef_avg">平均係數</option>
                            <option value="coef_sum">係數總和</option>
                            <option value="significant_count">顯著個數</option>
                            <option value="significant_ratio">顯著比例</option>
                            <option value="pvalue_avg">平均P值</option>
                        </select>
                    </div>
                </div>

                <div style="height:420px;">
                    <canvas id="regression_olap_chart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
/*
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
                    {field: 'subject_name', title: '多元表現紀錄', filterControl: 'select'},//新增多元表現紀錄篩選 new
                    {field: 'coef_value', title: '係數', filterControl: 'input'},//新增係數放置攔 new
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
*/


/*
document.addEventListener('DOMContentLoaded', function() {
    var $table = $('#regression');

    function getSelectedTargetTypes() {
        const checked = document.querySelectorAll('#targetTypeSelect input:checked');
        let values = [];
        checked.forEach(cb => values.push(cb.value));
        return values;
    }

    function loadRegressionTable() {
        const selectedTypes = getSelectedTargetTypes();

        // 如果都沒勾，就清空表格
        if (selectedTypes.length === 0) {
            $table.bootstrapTable('destroy');
            $table.bootstrapTable({
                data: [],
                columns: [
                    {field: 'school_year', title: '學年度', filterControl: 'select'},
                    {field: 'academy', title: '學院', filterControl: 'select'},
                    {field: 'department', title: '系所', filterControl: 'select'},
                    {field: 'filename', title: '檔案名稱', filterControl: 'input'},
                    {field: 'target_type', title: '成績類型', filterControl: 'select'},
                    {field: 'subject_name', title: '多元表現紀錄', filterControl: 'select'},
                    {field: 'coef_value', title: '係數', filterControl: 'input'},
                    {
                        title: '檢視圖片',
                        formatter: function(value, row, index) {
                            return '<a href="#" class="viewimage" data-filepath="' + row.filepath + '"><i class="bi bi-card-image" style="font-size: 30px;display: flex; justify-content: center; align-items: center;"></i></a>';
                        }
                    }
                ]
            });
            return;
        }

        const url = 'php/regression.php?target_type=' + encodeURIComponent(selectedTypes.join(','));

        fetch(url)
            .then(response => response.json())
            .then(data => {
                $table.bootstrapTable('destroy');
                $table.bootstrapTable({
                    data: data,
                    columns: [
                        {field: 'school_year', title: '學年度', filterControl: 'select'},
                        {field: 'academy', title: '學院', filterControl: 'select'},
                        {field: 'department', title: '系所', filterControl: 'select'},
                        {field: 'filename', title: '檔案名稱', filterControl: 'input'},
                        {field: 'target_type', title: '成績類型', filterControl: 'select'},
                        {field: 'subject_name', title: '多元表現紀錄', filterControl: 'select'},
                        {field: 'coef_value', title: '係數', filterControl: 'input'},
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
    }

    // 初始載入
    loadRegressionTable();

    // 勾選變動時重新載入
    document.querySelectorAll('#targetTypeSelect input').forEach(cb => {
        cb.addEventListener('change', loadRegressionTable);
    });

    function renewRegrssion(selectedAcademy) {
        var departmentSelect = document.getElementById('regression_department');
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
                alert(response);
                $('#regressionModal').modal('hide');
                location.reload();
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('上傳失敗: ' + textStatus);
            }
        });
    });
});
*/





document.addEventListener('DOMContentLoaded', function() {//新版JS
    var $table = $('#regression');
    


    function getSelectedTargetTypes() {
        const checked = document.querySelectorAll('#targetTypeSelect input:checked');
        let values = [];
        checked.forEach(cb => values.push(cb.value));
        return values;
    }
    
    function getSelectedSubjects() {//選擇多個多元表現NEW
    const checked = document.querySelectorAll('.subjectFilter:checked');
    let values = [];
    checked.forEach(cb => values.push(cb.value));
    return values;
    }
    function formatPValueWithStars(pValue) {
    const p = parseFloat(pValue);

    if (isNaN(p)) return '';

    const rounded = p.toFixed(6);

    if (p < 0.01) return rounded + '***';
    if (p < 0.05) return rounded + '**';
    if (p < 0.1) return rounded + '*';

    return rounded;
}
    // 初始載入
    function loadRegressionTable() {
        const selectedTypes = getSelectedTargetTypes();

        // 如果都沒勾，就清空表格
        if (selectedTypes.length === 0) {
            $table.bootstrapTable('destroy');
            $table.bootstrapTable({
                data: [],
                columns: [
                    {field: 'school_year', title: '學年度', filterControl: 'select'},
                    {field: 'academy', title: '學院', filterControl: 'select'},
                    {field: 'department', title: '系所', filterControl: 'select'},
                    {field: 'filename', title: '檔案名稱', filterControl: 'input'},
                    {field: 'target_type', title: '成績類型'},
                    {field: 'subject_name', title: '多元表現紀錄',filterControl: 'select'},
                    {
                    field: 'coef_value',
                    title: '係數',
                    filterControl: 'input',
                    formatter: function(value, row) {
                        const coef = parseFloat(row.coef_value);
                        const p = parseFloat(row.p_value);

                        if (!isNaN(coef) && !isNaN(p) && coef === 0 && p === 1) {
                            return '查無資料';
                        }

                        if (isNaN(coef)) {
                            return '';
                        }

                        return coef.toFixed(6);
                    }
                    },
                    {
                    field: 'p_value',
                    title: 'P-Value結果',
                    filterControl: 'input',
                    formatter: function(value, row) {
                        const coef = parseFloat(row.coef_value);
                        const p = parseFloat(row.p_value);

                        if (!isNaN(coef) && !isNaN(p) && coef === 0 && p === 1) {
                            return '查無資料';
                        }

                        if (isNaN(p)) {
                            return '';
                        }

                        return formatPValueWithStars(p);
                    }
                    }
                ]
            });
            return;
            setTimeout(updateDepartmentFilterOptions, 0);//NEW
        }

        const alpha =0.05;
        const url = 'php/regression.php?target_type=' + encodeURIComponent(selectedTypes.join(',')) 
          + '&alpha=' + encodeURIComponent(alpha);//new for p-value
        const onlySignificant = document.getElementById('onlySignificant')?.checked;//onlyshow_significant_NEW
        const selectedSubjects = getSelectedSubjects();//選多個多元表現_NEW
        fetch(url)
            .then(response => response.json())
            .then(data => {
                    data = data.filter(row => {
                    return row.target_type && row.target_type.trim() !== '';
                    });
                    if (onlySignificant) {
                        data = data.filter(row => {
                            const p = parseFloat(row.p_value);
                            return !isNaN(p) && p < 0.1;
                        });
                    }
                    if (selectedSubjects.length > 0) {
                        data = data.filter(row => selectedSubjects.includes(row.subject_name));
                    }
                    
                    data = data.map(row => {//系所空白顯示全院_NEW
                    if (!row.department || row.department.trim() === '') {
                            row.department = '全院';
                        }
                        return row;
                    });
                    
                    $table.bootstrapTable('destroy');
                    $table.bootstrapTable({
                    data: data,
                    columns: [
                        {field: 'school_year', title: '學年度', filterControl: 'select'},
                        {field: 'academy', title: '學院', filterControl: 'select'},
                        {field: 'department', title: '系所', filterControl: 'select'},
                        {field: 'filename', title: '檔案名稱', filterControl: 'input'},
                        {field: 'target_type', title: '成績類型'},
                        {field: 'subject_name', title: '多元表現紀錄'},
                        {
                        field: 'coef_value',
                        title: '係數',
                        filterControl: 'input',
                        formatter: function(value, row) {
                            const coef = parseFloat(row.coef_value);
                            const p = parseFloat(row.p_value);

                            if (!isNaN(coef) && !isNaN(p) && coef === 0 && p === 1) {
                                return '查無資料';
                            }

                            if (isNaN(coef)) {
                                return '';
                            }

                            return coef.toFixed(6);
                        }
                        },
                        {
                        field: 'p_value',
                        title: 'P-Value結果',
                        filterControl: 'input',
                        formatter: function(value, row) {
                            const coef = parseFloat(row.coef_value);
                            const p = parseFloat(row.p_value);

                            if (!isNaN(coef) && !isNaN(p) && coef === 0 && p === 1) {
                                return '查無資料';
                            }

                            if (isNaN(p)) {
                                return '';
                            }

                            return formatPValueWithStars(p);
                        }
                        }
                    ]
                    
                    
                });
                setTimeout(updateDepartmentFilterOptions, 0);
                
                
            })
            .catch(error => {
                console.error('Error:', error);
            });
    }

    
    loadRegressionTable();
    $(document)//NEW
    .off('change.regressionAcademyFilter')
    .on('change.regressionAcademyFilter', 'select.bootstrap-table-filter-control-academy', function() {
        updateDepartmentFilterOptions();
    });

    // 勾選變動時重新載入
    document.querySelectorAll('#targetTypeSelect input').forEach(cb => {
        cb.addEventListener('change', loadRegressionTable);
    });
    
    
    
    const onlySignificantCheckbox = document.getElementById('onlySignificant');// NEW
    if (onlySignificantCheckbox) {
        onlySignificantCheckbox.addEventListener('change', loadRegressionTable);
    }
    document.querySelectorAll('.subjectFilter').forEach(cb => {//NEW
    cb.addEventListener('change', loadRegressionTable);
    });
    const rgXAxisSelect = document.getElementById('rg_xAxisSelect');//NEW
    if (rgXAxisSelect) {
        rgXAxisSelect.addEventListener('change', rg_olap);
    }

    const rgMeasureSelect = document.getElementById('rg_measureSelect');//NEW
    if (rgMeasureSelect) {
        rgMeasureSelect.addEventListener('change', rg_olap);
    }
    const olapModal = document.getElementById('regression_olap_modal');
    if (olapModal) {
        olapModal.addEventListener('shown.bs.modal', function () {
            rg_olap();
        });
    }

    function renewRegrssion(selectedAcademy) {
        var departmentSelect = document.getElementById('regression_department');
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
                alert(response);
                $('#regressionModal').modal('hide');
                location.reload();
            },
            error: function(jqXHR, textStatus, errorThrown) {
                alert('上傳失敗: ' + textStatus);
            }
        });
    });
});

//OLAP_JS_NEW
let regressionOlapChart = null;

// 第1層 switch：決定分組欄位
function getGroupKeyBySwitch(row, xAxis) {
    let key = '未分類';

    switch (xAxis) {
        case 'school_year':
            key = row.school_year || '未分類';
            break;
        case 'academy':
            key = row.academy || '未分類';
            break;
        case 'department':
            key = (!row.department || row.department.trim() === '') ? '全院' : row.department;
        break;
        case 'target_type':
            key = row.target_type || '未分類';
            break;
        case 'subject_name':
            key = row.subject_name || '未分類';
            break;
        default:
            key = '未分類';
    }

    return key;
}

// 第2層 switch：決定每組怎麼算
function getMeasureValueBySwitch(group, measure) {
    let value = 0;

    switch (measure) {
        case 'coef_avg':
            value = group.coefCount ? group.coefSum / group.coefCount : 0;
            break;
        case 'coef_sum':
            value = group.coefSum;
            break;
        case 'significant_count':
            value = group.significantCount;
            break;
        case 'significant_ratio':
            value = group.rowCount ? group.significantCount / group.rowCount : 0;
            break;
        case 'pvalue_avg':
            value = group.pvalueCount ? group.pvalueSum / group.pvalueCount : 0;
            break;
        default:
            value = 0;
    }

    return Number(value.toFixed(4));
}

// 第3層 switch：決定圖表型態
function getChartTypeBySwitch(xAxis) {
    let chartType = 'bar';

    switch (xAxis) {
        case 'school_year':
            chartType = 'line';
            break;
        default:
            chartType = 'bar';
    }

    return chartType;
}

// 聚合資料
function aggregateRegressionDataBySwitch(data, xAxis, measure, alpha) {
    const groups = {};

    data.forEach(row => {
        const key = getGroupKeyBySwitch(row, xAxis);

        if (!groups[key]) {
            groups[key] = {
                rowCount: 0,
                coefSum: 0,
                coefCount: 0,
                pvalueSum: 0,
                pvalueCount: 0,
                significantCount: 0
            };
        }

        groups[key].rowCount++;

        const coef = parseFloat(row.coef_value);
        const pval = parseFloat(row.p_value);

        // 只有 coef = 0 且 p = 1 才視為查無資料
        const isNoData = (!isNaN(coef) && !isNaN(pval) && coef === 0 && pval === 1);

        if (!isNaN(coef) && !isNoData) {
            groups[key].coefSum += coef;
            groups[key].coefCount++;
        }

        if (!isNaN(pval)) {
            groups[key].pvalueSum += pval;
            groups[key].pvalueCount++;

            if (pval < alpha) {
                groups[key].significantCount++;
            }
        }
    });

    const labels = Object.keys(groups);
    const values = labels.map(label => getMeasureValueBySwitch(groups[label], measure));

    return { labels, values };
}

// 畫圖
function drawRegressionOlapChartBySwitch(labels, values, xAxis, measure) {
    const canvas = document.getElementById('regression_olap_chart');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');

    if (regressionOlapChart) {
        regressionOlapChart.destroy();
    }

    const chartType = getChartTypeBySwitch(xAxis);

    regressionOlapChart = new Chart(ctx, {
        type: chartType,
        data: {
            labels: labels,
            datasets: [{
                label: measure,
                data: values
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
}

// OLAP按鈕執行
function rg_olap() {
    const xAxis = document.getElementById('rg_xAxisSelect').value;
    const measure = document.getElementById('rg_measureSelect').value;
    
    const alpha =0.05;

    // 直接拿目前表格已篩選後的資料
    const filteredData = $('#regression').bootstrapTable('getData', { useCurrentPage: false });

    const result = aggregateRegressionDataBySwitch(filteredData, xAxis, measure, alpha);
    drawRegressionOlapChartBySwitch(result.labels, result.values, xAxis, measure);
}

    function updateDepartmentFilterOptions() {//NEW
    const academySelect = document.querySelector('select.bootstrap-table-filter-control-academy');
    const departmentSelect = document.querySelector('select.bootstrap-table-filter-control-department');

    if (!academySelect || !departmentSelect) return;

    const selectedAcademy = (academySelect.value || '').trim();
    const currentDepartment = (departmentSelect.value || '').trim();

    let departments = [];

    // 沒選學院：顯示全部系所
    if (selectedAcademy === '') {
        const allDepartments = new Set();

        Object.values(accountAcademy).forEach(depList => {
            depList.forEach(dep => allDepartments.add(dep));
        });

        departments = Array.from(allDepartments);
    } else {
        // 選了學院：只顯示該學院系所
        departments = accountAcademy[selectedAcademy] || [];
    }

    // 若有選學院，自動補上全院
    if (selectedAcademy !== '' && !departments.includes('全院')) {
        departments = ['全院', ...departments];
    }

    departments = [...new Set(departments)].sort((a, b) => a.localeCompare(b, 'zh-Hant'));

    departmentSelect.innerHTML = '';

    const emptyOption = document.createElement('option');
    emptyOption.value = '';
    emptyOption.textContent = '';
    departmentSelect.appendChild(emptyOption);

    departments.forEach(dep => {
        const option = document.createElement('option');
        option.value = dep;
        option.textContent = dep;
        departmentSelect.appendChild(option);
    });

    // 如果原本選的系所還在，就保留；不在就清空
    if (currentDepartment && departments.includes(currentDepartment)) {
        departmentSelect.value = currentDepartment;
    } else {
        departmentSelect.value = '';
    }
}
</script>
