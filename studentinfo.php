<table id="table2" class="table" 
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
            <th data-field="school_year" data-filter-control="select" data-sortable="true">學年度</th>
            <th data-field="semester" data-filter-control="select" data-sortable="true">學期</th>
            <th data-field="academy" data-filter-control="select" data-sortable="true">學院</th>
            <th data-field="department" data-filter-control="select" data-sortable="true">系所</th>
            <th data-field="graduate" data-filter-control="input" data-sortable="true">高中職名稱</th>
            <th data-field="admission_ep_pre">申請入學<br>防疫外加</th>
            <th data-field="admission_abor">申請入學<br>原住民</th>
            <th data-field="admission_bac">申請入學<br>學士班</th>
            <th data-field="admission_out">申請入學<br>離島生</th>
            <th data-field="admission_adv">學士班<br>指考</th>
            <th data-field="starplan_general">繁星推薦<br>一般考生</th>
            <th data-field="starplan_abor">繁星推薦<br>原住民</th>
            <th data-field="total">總計</th>
        </tr>
    </thead>
</table>

<script>
document.addEventListener('DOMContentLoaded', function() {
        var $table = $('#table2');
        fetch('php/studentinfo.php')
            .then(response => response.json())
            .then(data => {
                $table.bootstrapTable({
                    data: data,
                    exportOptions: {
                        fileName: function () {
                            return '在校生入學管道生源';
                        },
                        onCellData: DoCellData
                    }
                });
            })
            .catch(error => {
                console.error('Error:', error);
            });
        //下載提示
    $(document).on('click', '.export', function() {
        alert('表格下載中，請稍後');
    });
    });
</script>




