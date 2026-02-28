<table id="uniqueDownloadTable" class="table custom-download-table"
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
            <th data-field="school_year" data-filter-control="select" data-sortable="true">學年度</th>
            <th data-field="semester" data-filter-control="select" class="text-nowrap" data-sortable="true">學期</th>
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

    document.addEventListener('DOMContentLoaded', function () {
        var $table = $('#uniqueDownloadTable'); // 使用獨特的ID

        fetch('php/newsfiletable.php')
            .then(response => response.json())
            .then(data => {
                $table.bootstrapTable({
                    data: data,
                    clickToSelect: true, // 啟用點擊選擇
                    checkboxHeader: true, // 在表頭添加全選/取消全選的勾選框
                    columns: [
                        // {
                        //     field: 'state',
                        //     checkbox: true,
                        //     align: 'center',
                        //     valign: 'middle'
                        // },
                        {field: 'school_year', title: '學年度'},
                        {field: 'semester', title: '學期'},
                        {field: 'academy', title: '學院'},
                        {field: 'department', title: '系所', filterControl: 'select'},
                        {field: 'filename', title: '檔案名稱'},
                        {field: 'downloadtimes', title: '下載次數'},
                        {
                            title: '下載檔案',
                            formatter: function(value, row, index) {
                                return `<a href="#" onclick="triggerDownload('${row.filepath}'); return false;"><i class="bi bi-file-earmark-arrow-down-fill"></i></a>`;
                            }
                        }
                    ]
                });
            });

        $('#batchDownloadBtn').click(function () { // 使用獨特的按鈕ID
            var selections = $table.bootstrapTable('getSelections'); // 獲取所有選中的行
            if(selections.length === 0) {
                alert('請至少選擇一個檔案進行下載。');
                return;
            }
            // 處理選中的行的數據，例如發送到後端進行處理
            batchDownload(selections);
        });
    });

    function batchDownload(selections) {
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

    function triggerDownload(filepath) {
        const encodedFilepath = encodeURIComponent(filepath);
        const downloadUrl = `php/download.php?filepath=${encodedFilepath}`;
        const a = document.createElement('a');
        a.href = downloadUrl;//觸發下載
        document.body.appendChild(a);
        a.click();
        a.remove();
        setTimeout(() => {
            window.location.reload(); 
        }, 3000);  // 延遲3秒刷新頁面
    }
</script>