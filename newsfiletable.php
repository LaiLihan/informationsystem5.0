<table id="newsfiletable" class="table"
    data-pagination="true"
    data-search="true"
    data-show-columns="true"
    data-filter-control="true"
    data-show-search-clear-button="true"
    data-filter-strict-search="true"
    data-sort-name="academy">
    <thead>
        <tr class="table-active text-center">
            <th data-field="file_id" data-visible="false">id</th>
            <th data-field="school_year" data-filter-control="select" data-sortable="true">學年度</th>
            <th data-field="semester" data-filter-control="select" class="text-nowrap" data-sortable="true">學期</th>
            <th data-field="academy" data-filter-control="select" class="text-nowrap" data-sortable="true">學院</th>
            <th data-field="department"data-filter-control="select" data-sortable="true">系所</th>
            <th data-field="filename" data-filter-control="input">檔案名稱</th>
            <th data-field="uploadmember" data-filter-control="input" data-visible="false">上傳人員</th>
            <th data-field="uploaddate" data-visible="false">上傳時間</th>
            <th data-field="downloadtimes" data-sortable="true">下載次數</th>
            <th data-field="operation" data-formatter="operateFormatter1" data-width="150">操作</th>
        </tr>
    </thead>
</table>

<script>
    var schoolFileRow;
    function operateFormatter1(value, row, index) {
        return [
            '<div style="text-align: center;"><button class="btn btn-danger delete-btn mt-1 mx-1" onclick="deleteRow1(\'' + row.file_id + '\')" style="background-color:#CF9E9E; border:none;font-weight: bold;">刪除</button>',
            '<button class="btn btn-primary edit-btn mt-1" onclick="editRow1(\'' + row.file_id + '\')" data-toggle="modal" data-bs-target="#newsfile" style="background: #B3BAE3; border-color:#B3BAE3;font-weight: bold;">修改</button></div>',
        ].join('');
    }

    function deleteRow1(file_id) {
        if (confirm("確定要刪除此筆檔案嗎？")) {
            fetch('php/newsfiledelete.php?file_id=' + encodeURIComponent(file_id), {
                method: 'GET'
            })
                .then(response => response.json())
                .then(data => {
                        $('#newsfiletable').bootstrapTable('refreshOptions',{url: 'php/newsfiletable.php'});
                    })
                .catch(error => {
                    console.error('Error:', error);
                    alert('刪除檔案時出現錯誤');
                });
        }
    }

    function editRow1(file_id) {
        // console.log(file_id);
        var $table = $('#newsfiletable');
        var data = $table.bootstrapTable('getData');
        var index = data.findIndex(item => item.file_id === file_id);

        if (index !== -1) {
            addFileMode = "edit";
            $('#newsfile').modal('show');
            $("#schoolFileLabel").text("修改檔案");
            schoolFileRow = data[index];
            $("#school_year").val(schoolFileRow.school_year);
            $("#semester_select").val(schoolFileRow.semester);
            $("#academy1").val(schoolFileRow.academy);
            $("#selectedFileName").text(schoolFileRow.filename);
            renew1(document.getElementById('academy1'));
            $("#department1").val(schoolFileRow.department);
            $("#fileInput").removeAttr('multiple', true);
        }
    }
    
    document.addEventListener('DOMContentLoaded', function () {
        var $table = $('#newsfiletable');
        fetch('php/newsfiletable.php')
            .then(response => response.json())
            .then(data => {
                $table.bootstrapTable({
                    data: data
                });
            })
    });

</script>