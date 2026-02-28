<!--實際入學學年度下拉式選單-->
<select id="school_year_select">
    <option value="" disabled selected hidden>請選擇實際入學學年度</option>
    <?php
    //建立一個空字串來放後面取得的 html 內容
    $html_string = '';
    //載入 studentselectlist.php 檔案
    include('php/studentselectlist.php');
    ?>
</select>

<table id="table1" class="table" 
        data-pagination="true"
        data-search="true"
        data-show-columns="true"
        data-filter-control="true"
        data-show-search-clear-button="true"
        data-show-export="true"
        data-export-data-type="all"
        data-sortable="true"
        data-sort-name="academy">
    <thead>
        <tr class="table-active text-center">
            <th data-field="status" data-filter-control="select" data-sortable="true">現況</th>
            <th data-field="student_id" data-filter-control="input">學號</th>
            <th data-field="identity" data-filter-control="select">身分別</th>
            <th data-field="school_year" data-sortable="true">實際入學學年度</th>
            <th data-field="semester" data-sortable="true">學期</th>
            <th data-field="academy" data-filter-control="select" data-sortable="true">學院</th>
            <th data-field="department" data-filter-control="select" data-sortable="true">系所</th>
            <th data-field="pipeline" data-filter-control="select" data-sortable="true">入學管道</th>
            <th data-field="nationality" data-filter-control="select">國籍名</th>
            <th data-field="graduate" data-filter-control="select">畢業學校名稱</th>
        </tr>
    </thead>
</table>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var $table = $('#table1');

    // 監聽下拉式選單變化
    $('#school_year_select').change(function() {
        var selectedYear = $(this).val();

        // 以 POST 方式向 student.php 發送資料
        $.post('php/student.php', { school_year_select: selectedYear }, function(response) {
            // 檢查後端返回的響應是否包含錯誤訊息
            if (response.error) {
                // 如果有錯誤訊息，顯示提示訊息
                alert(response.error);
                // 清空表格
                $table.bootstrapTable('destroy');
            } else {
                // 如果沒有錯誤訊息，渲染表格
                $table.bootstrapTable('destroy').bootstrapTable({
                    columns: [
                        {
                            field: 'status',
                            title: '現況',
                        },
                        {
                            field: 'student_id',
                            title: '學號',
                        },
                        {
                            field: 'identity',
                            title: '身分別',
                        },
                        {
                            field: 'school_year',
                            title: '實際入學學年度',
                        },
                        {
                            field: 'semester',
                            title: '學期',
                        },
                        {
                            field: 'academy',
                            title: '學院名',
                        },
                        {
                            field: 'department',
                            title: '系所名',
                        },
                        {
                            field: 'pipeline',
                            title: '入學管道',
                        },
                        {
                            field: 'nationality',
                            title: '國籍名',
                        },
                        {
                            field: 'graduate',
                            title: '畢業學校名稱',
                        }
                    ],
                    exportOptions: {
                        fileName: function() {
                            return '日間部在學生名冊';
                        },
                        onCellData: DoCellData
                    },
                    data: response
                });
            }
        }, 'json')
        .fail(function(xhr, status, error) {
            // 處理錯誤
            console.error(xhr.responseText);
        });
    });
});
</script>