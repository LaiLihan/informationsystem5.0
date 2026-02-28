<div class="row">
    <div class="col d-flex justify-content-start mt-3">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="departmentAuth" id="departmentAuth">
            <label class="form-check-label" for="departmentAuth" style="font-weight: bold">系主任、系秘是否可查看全院資料</label>
        </div>
    </div>
</div>
<div class="row">
    <div class="col d-flex justify-content-start mt-3">
        <div class="form-group">
            <label style="font-weight: bold">登入次數日期區間</label>
            <div class="row">
                <div class="col px-1 ml-2">
                    <input type="date" class="form-control" id="loginDate1" value="2022-01-01" max="<?php echo date('Y-m-d')?>">
                </div>
                <div class="col px-1">
                    <input type="date" class="form-control" id="loginDate2" value="<?php echo date('Y-m-d')?>" min="2022-01-01" max="<?php echo date('Y-m-d')?>">
                </div>
            </div>
        </div>
    </div>
</div>

<table id="accounttable" class="table" 
        data-pagination="true"
        data-search="true"
        data-show-columns="true"
        data-filter-control="true"
        data-show-search-clear-button="true"
        data-sortable="true"
        data-sort-name="academy"
        data-sort-order="desc">
    <thead>
        <tr class="table-active text-center">
            <th data-field="academy" data-filter-control="select" data-sortable="true">學院</th>
            <th data-field="department" data-filter-control="select" data-sortable="true">系所</th>
            <th data-field="title" data-filter-control="select">稱謂</th>
            <th data-field="name" data-filter-control="input">姓名</th>
            <th data-field="email" data-filter-control="input">信箱</th>
            <th data-field="logintime" data-sortable="true">登入次數</th>
            <th data-field="operation" data-width="150">操作</th>
        </tr>
    </thead>
</table>
<div style="text-align: right;">
    <button onclick="generateAccountChart()" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#account_modal" style="background: #E3B3B3; border-color:#E3B3B3; font-weight:900;">顯示圖表</button>
    <button onclick="resetAddAccountForm()" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAccount" style="background: #B3BAE3; border-color:#B3BAE3; font-weight:900;">新增帳號</button>
</div>

<div class="modal fade" id="account_modal" tabindex="-1" aria-labelledby="account_login_modal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg"> <!-- 將 modal-dialog 的 class 修改為 modal-lg -->
        <div class="modal-content atab">
            <div class="modal-header">
                <h5 class="modal-title">帳號登入次數</h5>
                <button type="button" class="btn-close bc cbtn" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row d-flex justify-content-center" id="account_login">
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">關閉</button>
            </div>
        </div>
    </div>
</div>

<script>
    var addAccountMode = "add";

    document.addEventListener('DOMContentLoaded', function() {
        $('#departmentAuth').click(function(){
            if(confirm('確定要修改系主任與系秘權限嗎？')){
                let checked = $("#departmentAuth").is(':checked') ? 1 : 0;
                $.ajax({
                    type: "POST",
                    url: "php/updateDepartment.php", 
                    data: {
                        checked: checked
                    },
                    success: function(response) {
                        alert(response);
                    },
                    error: function() {
                        alert("提交過程中出現錯誤，請稍後再試。");
                    }
                });
            }
            else{
                $.ajax({
                    type: "GET",
                    url: "php/getDepartment.php", 
                    dataType : 'json',
                    success: function(response) {
                        if(response.authority == 1){
                            $("#departmentAuth").prop('checked', true);
                        }
                        else{
                            $("#departmentAuth").prop('checked', false);
                        }
                    },
                    error: function() {
                        alert("提交過程中出現錯誤，請稍後再試。");
                    }
                });
            }
        });
        $.ajax({
            type: "GET",
            url: "php/getDepartment.php", 
            dataType : 'json',
            success: function(response) {
                if(response.authority == 1){
                    $("#departmentAuth").prop('checked', true);
                }
                else{
                    $("#departmentAuth").prop('checked', false);
                }
            },
            error: function() {
                alert("提交過程中出現錯誤，請稍後再試。");
            }
        });

        var $table = $('#accounttable');
        fetch('php/accounttable.php')
        .then(response => response.json())
        .then(data => {
            $table.bootstrapTable({
                data: data,
                columns: [
                    {
                        field: 'academy',
                        title: '學院',
                    },
                    {
                        field: 'department',
                        title: '系所',
                    },
                    {
                        field: 'title',
                        title: '稱謂',
                    },
                    {
                        field: 'name',
                        title: '姓名',
                    },
                    {
                        field: 'logintime',
                        title: '登入次數',
                        sortable: true,
                    },
                    {
                        field: 'email',
                        title: '信箱',
                        visible: false
                    },
                    {
                        field: 'operation',
                        title: '操作',
                        formatter: function(value, row, index) {
                            return '<div style="text-align: center;"><button class="btn btn-danger delete-btn mt-1 mx-1" style="background-color:#CF9E9E; font-weight:bold; border:none;" data-id="' + row.account_id + '">删除</button>'+
                                '<button type="button" class="btn btn-primary edit-account mt-1" style="background: #B3BAE3; border-color:#B3BAE3; font-weight:bold;" data-bs-toggle="modal" data-bs-target="#addAccount">修改</button></div>';
                        },
                        events: {
                            'click .edit-account': function (e, value, row, index) {
                                addAccountMode = "edit";
                                $("#addAccountLabel").text("修改帳號");
                                $("#addAccount_account").val(row.account_id);
                                $("#addAccount_account").attr("disabled",true);
                                $("#addAccount_email").val(row.email);
                                $("#addAccount_name").val(row.name);
                                $("#addAccount_title").val(row.title);

                                if(row.title == '校長' || row.title == '副校長' || row.title == '教務長' || row.title == '副教務長' || row.title == '招生組' || row.title == '停權'){
                                    var option = '<option value="" selected>無需選擇此項目</option>';
                                    $("#addAccount_academy").html(option);
                                    $("#addAccount_department").html(option);
                                    $("#addAccount_academy").attr("disabled",true);
                                    $("#addAccount_department").attr("disabled",true);
                                }
                                else if(row.title == '院長' || row.title == '院秘'){
                                    var option = '<option value="" selected>無需選擇此項目</option>';
                                    var inner = '';
                                    for (var key in accountAcademy) {
                                        inner += '<option value="' + key + '">' + key + '</option>';
                                    }
                                    $("#addAccount_academy").html(inner);
                                    $("#addAccount_academy").val(row.academy);
                                    $("#addAccount_department").html(option);
                                    $("#addAccount_academy").attr("disabled",false);
                                    $("#addAccount_department").attr("disabled",true);
                                }
                                else{
                                    var departInner = "";
                                    var inner = '';
                                    for (var key in accountAcademy) {
                                        inner += '<option value="' + key + '">' + key + '</option>';
                                    }
                                    for (var i = 0; i < accountAcademy[row.academy].length; i++) {
                                        departInner += '<option value="' + accountAcademy[row.academy][i] + '">' + accountAcademy[row.academy][i] + '</option>';
                                    }
                                    $("#addAccount_academy").html(inner);
                                    $("#addAccount_academy").val(row.academy);
                                    $("#addAccount_department").html(departInner);
                                    $("#addAccount_department").val(row.department.split('/'));
                                    $("#addAccount_academy").attr("disabled",false);
                                    $("#addAccount_department").attr("disabled",false);
                                }

                                fetch('php/accounttable.php')
                                    .then(response => response.json())
                                    .then(data => {
                                        $('#loginDate1').val('2022-01-01');
                                        $('#loginDate2').val('<?php echo date('Y-m-d')?>');
                                        data = data.find(e => e.account_id == row.account_id);
                                        if(data.olap == "1"){
                                            $("#olapFunctions").show();
                                            $("#olapSwitch").prop('checked', true);
                                            $("#enrollCheck").prop('checked', data.enroll == "1" ? true : false);
                                        }
                                        else{
                                            $("#olapFunctions").hide();
                                            $("#olapSwitch").prop('checked', false);
                                            $("#enrollCheck").prop('checked', false);
                                        }
                                        if(data.report == "1"){
                                            $("#reportFunctions").show();
                                            $("#reportSwitch").prop('checked', true);
                                            $("#pipelineCheck").prop('checked', data.pipeline == "1" ? true : false);
                                            $("#schoolingsituationCheck").prop('checked', data.schoolingsituation == "1" ? true : false);
                                            $("#learningsituationCheck").prop('checked', data.learningsituation == "1" ? true : false);
                                            $("#acceptanceCheck").prop('checked', data.acceptance == "1" ? true : false);
                                            $("#vacancyCheck").prop('checked', data.vacancy == "1" ? true : false);
                                            $("#popularCheck").prop('checked', data.popular == "1" ? true : false);
                                            $("#academicCheck").prop('checked', data.academic == "1" ? true : false);
                                        }
                                        else{
                                            $("#reportFunctions").hide();
                                            $("#reportSwitch").prop('checked', false);
                                            $("#pipelineCheck").prop('checked', false);
                                            $("#schoolingsituationCheck").prop('checked', false);
                                            $("#learningsituationCheck").prop('checked', false);
                                            $("#acceptanceCheck").prop('checked', false);
                                            $("#vacancyCheck").prop('checked', false);
                                            $("#popularCheck").prop('checked', false);
                                            $("#academicCheck").prop('checked', false);
                                        }
                                        if(data.file == "1"){
                                            $("#fileFunctions").show();
                                            $("#fileSwitch").prop('checked', true);
                                            $("#testresultCheck").prop('checked', data.testresult == "1" ? true : false);
                                            $("#fileCheck").prop('checked', data.fileReport == "1" ? true : false);
                                            $("#competeCheck").prop('checked', data.compete == "1" ? true : false);
                                            $("#regressionCheck").prop('checked', data.regression == "1" ? true : false);
                                        }
                                        else{
                                            $("#fileFunctions").hide();
                                            $("#fileSwitch").prop('checked', false);
                                            $("#testresultCheck").prop('checked', false);
                                            $("#fileCheck").prop('checked', false);
                                            $("#competeCheck").prop('checked', false);
                                            $("#regressionCheck").prop('checked', false);
                                        }
                                        if(data.statistic == "1"){
                                            $("#statisticFunctions").show();
                                            $("#statisticSwitch").prop('checked', true);
                                            $("#studentCheck").prop('checked', data.student == "1" ? true : false);
                                            $("#studentinfoCheck").prop('checked', data.studentinfo == "1" ? true : false);
                                            $("#studentsummaryCheck").prop('checked', data.studentsummary == "1" ? true : false);
                                            $("#rankingCheck").prop('checked', data.ranking == "1" ? true : false);
                                            $("#ranking2Check").prop('checked', data.ranking2 == "1" ? true : false);
                                        }
                                        else{
                                            $("#statisticFunctions").hide();
                                            $("#statisticSwitch").prop('checked', false);
                                            $("#studentCheck").prop('checked', false);
                                            $("#studentinfoCheck").prop('checked', false);
                                            $("#studentsummaryCheck").prop('checked', false);
                                            $("#rankingCheck").prop('checked', false);
                                            $("#ranking2Check").prop('checked', false);
                                        }
                                        if(data.account == "1"){
                                            $("#accountFunctions").show();
                                            $("#accountSwitch").prop('checked', true);
                                            $("#accountManageCheck").prop('checked', data.accountmanage == "1" ? true : false);
                                            $("#fileManageCheck").prop('checked', data.filemanage == "1" ? true : false);
                                            $("#newsManageCheck").prop('checked', data.newsmanage == "1" ? true : false);
                                        }
                                        else{
                                            $("#accountFunctions").hide();
                                            $("#accountSwitch").prop('checked', false);
                                            $("#accountManageCheck").prop('checked', false);
                                            $("#fileManageCheck").prop('checked', false);
                                            $("#newsManageCheck").prop('checked', false);
                                        }
                                        $("#NCUSwitch").prop('checked', data.ncu == "1" ? true : false);
                                    })
                                    .catch(error => {
                                        console.error('Error:', error);
                                    });
                            },
                            'click .delete-btn': function (e, value, row, index) {
                                e.preventDefault();
                                if (confirm('您確定要刪除這個帳號嗎？')) {
                                    fetch('php/accounttable.php', {
                                        method: 'POST', // Changed method to POST
                                        headers: {
                                            'Content-Type': 'application/x-www-form-urlencoded'
                                        },
                                        body: new URLSearchParams({
                                            action: 'delete',
                                            account_id: row.account_id
                                        })
                                    })
                                    .then(response => {
                                        if (!response.ok) {
                                            throw new Error('Network response was not ok');
                                        }
                                        return response.json();
                                    })
                                    .then(data => {
                                        if (data.success) {
                                            alert('資料已刪除!');
                                            $('#loginDate1').val('2022-01-01');
                                            $('#loginDate2').val('<?php echo date('Y-m-d')?>');
                                            $table.bootstrapTable('refreshOptions', {
                                                url: 'php/accounttable.php'
                                            });    
                                        } else {
                                            throw new Error(data.message || '未知錯誤');
                                        }
                                    })
                                    .catch(error => {
                                        console.error('删除過程中出現錯誤:', error);
                                        alert('刪除失敗: ' + error.message);
                                    });
                                }
                            },
                        }
                    }
                ]
            });
        })
        .catch(error => {
            console.error('Error loading table data:', error);
        });

        $('#loginDate1').change(function() {
            $('#loginDate2').attr({"min" : $('#loginDate1').val()});
            $.ajax({
                type: "POST",
                url: "php/accounttable.php", 
                data: {
                    start: $('#loginDate1').val(),
                    end: $('#loginDate2').val()
                },
                dataType : 'json',
                success: function(response) {
                    console.log(response)
                    $table.bootstrapTable('refreshOptions', { url: null, data: response });
                },
                error: function() {
                    alert("出現錯誤，請稍後再試。");
                }
            });
        });
        $('#loginDate2').change(function() {
            $('#loginDate1').attr({"max" : $('#loginDate2').val()});
            $.ajax({
                type: "POST",
                url: "php/accounttable.php", 
                data: {
                    start: $('#loginDate1').val(),
                    end: $('#loginDate2').val()
                },
                dataType : 'json',
                success: function(response) {
                    $table.bootstrapTable('refreshOptions', { url: null, data: response });
                },
                error: function() {
                    alert("出現錯誤，請稍後再試。");
                }
            });
        });
    });

    function resetAddAccountForm(){
        addAccountMode = "add";
        $("#addAccountLabel").text("新增帳號");
        $("#addAccount_account").val("");
        $("#addAccount_account").attr("disabled", false);
        $("#addAccount_email").val("");
        $("#addAccount_name").val("");
        $("#addAccount_title").val("");
        $("#addAccount_department").html("");

        var inner = '<option value=""></option>';
        for (var key in accountAcademy) {
            inner += '<option value="' + key + '">' + key + '</option>';
        }
        
        $("#addAccount_academy").html(inner);
        
        var checkboxes = $('input[type="checkbox"].addFunctions');
        checkboxes.each(function(index, checkbox){
            $(checkbox).prop('checked', false);
        });

        $("#olapFunctions").hide();
        $("#reportFunctions").hide();
        $("#fileFunctions").hide();
        $("#statisticFunctions").hide();
        $("#accountFunctions").hide();
    }

    function generateAccountChart(){
        const account_login = $('#account_login');
        account_login.empty();

        var data = $('#accounttable').bootstrapTable('getData');
        var labels = [];
        var logintimes = [];
        var count = 0;
        data.map(e => {
            if(count % 10 == 0){
                labels.push([]);
                logintimes.push([]);
            }
            if(e.title == '系主任' || e.title == '系秘' || e.title == '種子教授'){
                labels[labels.length-1].push(e.academy + e.department + e.title);
            }
            else if(e.title == '院長' || e.title == '院秘'){
                labels[labels.length-1].push(e.academy + e.title);
            }
            else{
                labels[labels.length-1].push(e.title + e.account_id);
            }
            logintimes[logintimes.length-1].push(e.logintime);
            count+=1;
        })
        var number = 0;
        logintimes.forEach((element) => {
            var html = '<div class="col-10 mb-3"><canvas id="accountchart'+ (number+1) +'"></canvas><div>';
            account_login.append(html);
            var data1 = {
                labels: labels[number],
                datasets: [{
                    label: '各帳號登入次數',
                    data: logintimes[number],
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.2)',
                        'rgba(255, 159, 64, 0.2)',
                        'rgba(255, 205, 86, 0.2)',
                        'rgba(75, 192, 192, 0.2)',
                        'rgba(54, 162, 235, 0.2)',
                        'rgba(153, 102, 255, 0.2)',
                        'rgba(201, 203, 207, 0.2)',
                        'rgb(179, 217, 216, 0.2)',
                        'rgb(166, 166, 210, 0.2)',
                        'rgb(184, 112, 112, 0.2)'
                    ],
                    borderColor: [
                        'rgb(255, 99, 132)',
                        'rgb(255, 159, 64)',
                        'rgb(255, 205, 86)',
                        'rgb(75, 192, 192)',
                        'rgb(54, 162, 235)',
                        'rgb(153, 102, 255)',
                        'rgb(201, 203, 207)',
                        'rgb(179, 217, 216)',
                        'rgb(166, 166, 210)',
                        'rgb(184, 112, 112)'
                    ],
                    borderWidth: 1
                }]
            };
            var config = {
                type: 'bar',
                data: data1,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                            },
                        }
                    }
                },
            };
            var myChart = new Chart(
                document.getElementById('accountchart'+ (number+1)),
                config
            );
            number+=1;
        });
    }

</script>








