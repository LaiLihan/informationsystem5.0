
<table id="employmentTable" class="table custom-download-table"
    data-pagination="true"
    data-search="true"
    data-show-columns="true"
    data-filter-control="true"
    data-show-search-clear-button="true"
    data-filter-strict-search="true"
    data-sortable="true"
    data-sort-name="academy"
    data-sortable="true"
    data-sort-name="academy">
    <thead>
        <tr class="table-active text-center">
            <th data-field="survey_year" data-filter-control="select" data-sortable="true">調查年度</th>
            <th data-field="grad_year" data-filter-control="select" class="text-nowrap" data-sortable="true">畢業年數</th>
            <th data-field="academy" data-filter-control="select" class="text-nowrap" data-sortable="true">學院</th>
            <th data-field="department" data-filter-control="select" data-sortable="true">系所</th>
            <th data-field="filename" data-filter-control="input">檔案名稱</th>
            <th data-field="downloadtimes" data-sortable="true">下載次數</th>
            <th>下載檔案</th>
        </tr>
    </thead>
</table>
<!-- <div style="text-align: right;">
    <button type="button" id="batchDownloadBtn" class="btn custom-download-btn" style="background: #B3BAE3; border-color:#B3BAE3; font-weight:900; color: #FFFFFF;">批次下載</button>
</div> -->

<script>

$(document).ready(function() {
    var $table = $('#employmentTable'); // 宣告 $table，供 batchDownload 使用

    $.ajax({
        type: "GET",
        url: "php/gettable.php",
        data: {
            name: 'employment'
        },
        dataType: 'json',
        success: function(response) {
            $table.bootstrapTable('destroy').bootstrapTable({
                data: response,
                exportOptions: {
                    fileName: '畢業生分析',
                    onCellData: DoCellData
                },
                columns: [{
                    field: 'survey_year',
                    title: '調查年度',
                    filterControl: 'select',
                    sortable: true
                }, {
                    field: 'grad_year',
                    title: '畢業年數',
                    filterControl: 'select',
                    sortable: true
                }, {
                    field: 'academy',
                    title: '學院',
                    filterControl: 'select',
                    sortable: true
                }, {
                    field: 'department',
                    title: '學系',
                    filterControl: 'select',
                    sortable: true
                }, {
                    field: 'filename',
                    title: '檔案名稱',
                    filterControl: 'input'
                }, {
                    field: 'downloadtimes',
                    title: '下載次數',
                    filterControl: 'input'
                }, {
                    title: '下載檔案',
                    formatter: function(value, row, index) {
    return `<a href="#" onclick="triggerDownload_e('${row.filepath}', ${index}); return false;">
        <i class="bi bi-file-earmark-arrow-down-fill"></i></a>`;
}


                }]
            });
        },
        error: function() {
            alert("gettable錯誤");
        }
    });

    
    $('#batchDownloadBtn').click(function () {
        var selections = $table.bootstrapTable('getSelections');
        if (selections.length === 0) {
            alert('請至少選擇一個檔案進行下載。');
            return;
        }
        batchDownload_e(selections); // 這裡呼叫你的批次下載函數
    });
});

    function batchDownload_e(selections) {
        let downloadCount = 0; // 紀錄完成的下載次數
        selections.forEach((selection, index) => {
            setTimeout(() => {
                const filePath = selection.filepath;
                const fileName = filePath.split('/').pop();
                const a = document.createElement('a');
                a.href = `php/download.php?filepath=${encodeURIComponent(filePath)}`;
                a.download = fileName;
                document.body.appendChild(a);
                a.click();
                window.URL.revokeObjectURL(a.href);
                a.remove();

                downloadCount++; // 增加下载次数
                if (downloadCount === selections.length) {
                    setTimeout(() => {
                        window.location.reload(true);
                    }, 3000); //延遲時間
                }
            }, index * 100); // 避免浏览器阻止弹出，给定下载时间间隔100ms
        });
        setTimeout(() => {
            window.location.reload(); 
        }, 3000);  // 延遲3秒刷新頁面
    }

function triggerDownload_e(filepath, rowIndex) {
    const encodedFilepath = encodeURIComponent(filepath);
    const downloadUrl = `php/download.php?filepath=${encodedFilepath}`;
    const fileName = filepath.split('/').pop();

    // ✅ 建立下載連結並觸發
    const a = document.createElement('a');
    a.href = downloadUrl;
    a.download = fileName;
    document.body.appendChild(a);
    a.click();
    a.remove();

    // ✅ 即時更新前端表格 downloadtimes +1
    const data = $('#employmentTable').bootstrapTable('getData');
    const rowData = data[rowIndex];
    if (rowData) {
        rowData.downloadtimes = parseInt(rowData.downloadtimes || 0) + 1;
        $('#employmentTable').bootstrapTable('updateRow', {
            index: rowIndex
        });
    }
}





</script>
