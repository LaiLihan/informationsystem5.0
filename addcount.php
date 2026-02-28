<!-- Modal -->
<div class="modal fade" id="addAccount" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="tablestyle" id="addAccountLabel" style="font-weight:800;"></h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row mt-2">
            <div class="col-4 d-flex justify-content-end">
                <label for="addAccount_account">LDAP帳號：</label>
            </div>
            <div class="col-8 d-flex justify-content-start">
                <input class="form-control" id="addAccount_account" name="account_id">
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-4 d-flex justify-content-end">
                <label for="addAccount_email">信箱：</label>
            </div>
            <div class="col-8 d-flex justify-content-start">
                <input class="form-control" id="addAccount_email" name="email" type="email">
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-4 d-flex justify-content-end">
                <label for="addAccount_name">姓名：</label>
            </div>
            <div class="col-8 d-flex justify-content-start">
                <input class="form-control" id="addAccount_name" name="name">
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-4 d-flex justify-content-end">
                <label for="addAccount_title">職稱：</label>
            </div>
            <div class="col-8 d-flex justify-content-start">
                <select id="addAccount_title" name="title" required class="form-select" onchange="checkTitle(this.value);">
                    <option value="" disabled selected hidden></option> 
                    <option value="校長">校長</option>
                    <option value="副校長">副校長</option>
                    <option value="教務長">教務長</option>
                    <option value="副教務長">副教務長</option>
                    <option value="招生組">招生組</option>
                    <option value="院長">院長</option>
                    <option value="院秘">院秘</option>
                    <option value="系主任">系主任</option>
                    <option value="系秘">系秘</option>
                    <option value="種子教授">種子教授</option>
                    <option value="停權">停權</option>
                </select>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-4 d-flex justify-content-end">
                <label for="addAccount_academy">學院：</label>
            </div>
            <div class="col-8 d-flex justify-content-start">
                <select id="addAccount_academy" name="academy" class="selectpicker form-select" required onchange="changeAcademy(this.value);">
                    <option value="" disabled selected hidden></option>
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
            <div class="col-4 d-flex justify-content-end">
                <label for="addAccount_department">學系：</label>
            </div>
            <div class="col-8 d-flex justify-content-start">
                <select id="addAccount_department" name="department" required class="form-select" aria-label="Default select example" multiple>
                    <option value=""></option>
                </select>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-4">
                <p style="font-size: 25px">啟用功能</p>
            </div>
        </div>
        <div class="row">
            <div class="col-8 d-flex justify-content-start mx-4 mt-1">
                <div class="form-check form-switch">
                    <input class="form-check-input addFunctions" type="checkbox" role="switch" value="olap" id="olapSwitch">
                    <label class="form-check-label" for="olapSwitch">OLAP招生分析</label>
                </div>
            </div>
        </div>
        <div id="olapFunctions" style="display: none">
            <div class="row">
                <div class="col-5 d-flex justify-content-start mx-4 mt-1">
                    <div class="form-check">
                        <input class="form-check-input addFunctions" type="checkbox" value="enroll" id="enrollCheck">
                        <label class="form-check-label" for="enrollCheck">日間部新生註冊率</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-8 d-flex justify-content-start mx-4">
                <div class="form-check form-switch">
                    <input class="form-check-input addFunctions" type="checkbox" value="report" role="switch" id="reportSwitch">
                    <label class="form-check-label" for="reportSwitch">招生研究分析互動式查詢</label>
                </div>
            </div>
        </div>
        <div id="reportFunctions" style="display: none">
            <div class="row">
                <div class="col-5 d-flex justify-content-start mx-4 mt-1">
                    <div class="form-check">
                        <input class="form-check-input addFunctions" type="checkbox" value="pipeline" id="pipelineCheck">
                        <label class="form-check-label" for="pipelineCheck">各年度三大入學管道</label>
                    </div>
                </div>
                <div class="col-5 d-flex justify-content-start mt-1">
                    <div class="form-check">
                        <input class="form-check-input addFunctions" type="checkbox" value="schoolingsituation" id="schoolingsituationCheck">
                        <label class="form-check-label" for="schoolingsituationCheck">全校整體就學現況</label>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-5 d-flex justify-content-start mx-4 mt-1">
                    <div class="form-check">
                        <input class="form-check-input addFunctions" type="checkbox" value="learningsituation" id="learningsituationCheck">
                        <label class="form-check-label" for="learningsituationCheck">全校跨領域學習情況</label>
                    </div>
                </div>
                <div class="col-5 d-flex justify-content-start mt-1">
                    <div class="form-check">
                        <input class="form-check-input addFunctions" type="checkbox" value="acceptance" id="acceptanceCheck">
                        <label class="form-check-label" for="acceptanceCheck">全校系所錄取率</label>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-5 d-flex justify-content-start mx-4 mt-1">
                    <div class="form-check">
                        <input class="form-check-input addFunctions" type="checkbox" value="vacancy" id="vacancyCheck">
                        <label class="form-check-label" for="vacancyCheck">全校系所缺額率</label>
                    </div>
                </div>
                <div class="col-5 d-flex justify-content-start mt-1 pr-0">
                    <div class="form-check">
                        <input class="form-check-input addFunctions" type="checkbox" value="popular" id="popularCheck">
                        <label class="form-check-label" for="popularCheck">全校系所熱門度</label>
                    </div>
                </div>
            </div>
            <div class="row">
            <div class="col-5 d-flex justify-content-start mx-4 mt-1 pr-0">
                    <div class="form-check">
                        <input class="form-check-input addFunctions" type="checkbox" value="academic" id="academicCheck">
                        <label class="form-check-label" for="academicCheck">全校系所學測成績分布</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-8 d-flex justify-content-start mx-4 mt-1">
                <div class="form-check form-switch">
                    <input class="form-check-input addFunctions" type="checkbox" role="switch" value="file" id="fileSwitch">
                    <label class="form-check-label" for="fileSwitch">招生分析研究報告檔案下載</label>
                </div>
            </div>
        </div>
        <div id="fileFunctions" style="display: none">
            <div class="row">
                <div class="col-5 d-flex justify-content-start mx-4 mt-1">
                    <div class="form-check">
                        <input class="form-check-input addFunctions" type="checkbox" value="testresult" id="testresultCheck">
                        <label class="form-check-label" for="testresultCheck">檢定結果</label>
                    </div>
                </div>
                <div class="col-5 d-flex justify-content-start mt-1">
                    <div class="form-check">
                        <input class="form-check-input addFunctions" type="checkbox" value="regression" id="regressionCheck">
                        <label class="form-check-label" for="regressionCheck">書審資料迴歸分析</label>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-5 d-flex justify-content-start mx-4 mt-1">
                    <div class="form-check">
                        <input class="form-check-input addFunctions" type="checkbox" value="compete" id="competeCheck">
                        <label class="form-check-label" for="competeCheck">競爭校系相關名單</label>
                    </div>
                </div>
                <div class="col-5 d-flex justify-content-start mt-1">
                    <div class="form-check">
                        <input class="form-check-input addFunctions" type="checkbox" value="fileReport" id="fileCheck">
                        <label class="form-check-label" for="fileCheck">招生分析研究報告</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-8 d-flex justify-content-start mx-4 mt-1">
                <div class="form-check form-switch">
                    <input class="form-check-input addFunctions" type="checkbox" role="switch" value="statistic" id="statisticSwitch">
                    <label class="form-check-label" for="statisticSwitch">最高權限專用統計報表</label>
                </div>
            </div>
        </div>
        <div id="statisticFunctions" style="display: none">
            <div class="row">
                <div class="col-5 d-flex justify-content-start mx-4 mt-1">
                    <div class="form-check">
                        <input class="form-check-input addFunctions" type="checkbox" value="student" id="studentCheck">
                        <label class="form-check-label" for="studentCheck">日間部在學生名冊</label>
                    </div>
                </div>
                <div class="col-5 d-flex justify-content-start mt-1">
                    <div class="form-check">
                        <input class="form-check-input addFunctions" type="checkbox" value="studentinfo" id="studentinfoCheck">
                        <label class="form-check-label" for="studentinfoCheck">在校生入學管道生源</label>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-5 d-flex justify-content-start mx-4 mt-1">
                    <div class="form-check">
                        <input class="form-check-input addFunctions" type="checkbox" value="student" id="studentsummaryCheck">
                        <label class="form-check-label" for="studentsummaryCheck">在校生入學管道生源彙總表</label>
                    </div>
                </div>
                <div class="col-5 d-flex justify-content-start mt-1">
                    <div class="form-check">
                        <input class="form-check-input addFunctions" type="checkbox" value="ranking" id="rankingCheck">
                        <label class="form-check-label" for="rankingCheck">各學年度生源前50高中學校</label>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-5 d-flex justify-content-start mx-4 mt-1">
                    <div class="form-check">
                        <input class="form-check-input addFunctions" type="checkbox" value="student" id="ranking2Check">
                        <label class="form-check-label" for="ranking2Check">各學年度生源前50高中學校列表</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-8 d-flex justify-content-start mx-4 mt-1">
                <div class="form-check form-switch">
                    <input class="form-check-input addFunctions" type="checkbox" role="switch" value="ncu" id="NCUSwitch">
                    <label class="form-check-label" for="NCUSwitch">中山大學分析輔助工具</label>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-8 d-flex justify-content-start mx-4 mt-1">
                <div class="form-check form-switch">
                    <input class="form-check-input addFunctions" type="checkbox" role="switch" value="account" id="accountSwitch">
                    <label class="form-check-label" for="accountSwitch">查詢使用狀況</label>
                </div>
            </div>
        </div>
        <div id="accountFunctions" style="display: none">
            <div class="row">
                <div class="col-5 d-flex justify-content-start mx-4 mt-1">
                    <div class="form-check">
                        <input class="form-check-input addFunctions" type="checkbox" value="accountmanage" id="accountManageCheck">
                        <label class="form-check-label" for="accountManageCheck">帳號管理</label>
                    </div>
                </div>
                <div class="col-5 d-flex justify-content-start mt-1">
                    <div class="form-check">
                        <input class="form-check-input addFunctions" type="checkbox" value="filemanage" id="fileManageCheck">
                        <label class="form-check-label" for="fileManageCheck">檔案管理</label>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-5 d-flex justify-content-start mx-4 mt-1">
                    <div class="form-check">
                        <input class="form-check-input addFunctions" type="checkbox" value="newsmanage" id="newsManageCheck">
                        <label class="form-check-label" for="newsManageCheck">公告管理</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col d-flex justify-content-end">
                <button id="addaccountBtn" class="btn btn-primary" style="background: #B3BAE3; border-color:#B3BAE3; font-weight:bold">送出</button>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>

    $(document).ready(function() {
        var $table = $('#accounttable');

        $("#addaccountBtn").click(function(e) {
            // 收集表单数据
            var account_id = $("#addAccount_account").val();
            var email = $("#addAccount_email").val();
            var name = $("#addAccount_name").val();
            var title = $("#addAccount_title").val();
            var academy = $("#addAccount_academy").val();
            var department = $("#addAccount_department").val().join('/');

            var functions = {
                'olap' : $("#olapSwitch").is(':checked') ? 1 : 0,
                'enroll' : $("#enrollCheck").is(':checked') ? 1 : 0,

                'report' : $("#reportSwitch").is(':checked') ? 1 : 0,
                'pipeline' : $("#pipelineCheck").is(':checked') ? 1 : 0,
                'schoolingsituation' : $("#schoolingsituationCheck").is(':checked') ? 1 : 0,
                'learningsituation' : $("#learningsituationCheck").is(':checked') ? 1 : 0,
                'acceptance' : $("#acceptanceCheck").is(':checked') ? 1 : 0,
                'vacancy' : $("#vacancyCheck").is(':checked') ? 1 : 0,
                'popular' : $("#popularCheck").is(':checked') ? 1 : 0,
                'academic' : $("#academicCheck").is(':checked') ? 1 : 0,

                'file' : $("#fileSwitch").is(':checked') ? 1 : 0,
                'testresult' : $("#testresultCheck").is(':checked') ? 1 : 0,
                'regression' : $("#regressionCheck").is(':checked') ? 1 : 0,
                'compete' : $("#competeCheck").is(':checked') ? 1 : 0,
                'fileReport' : $("#fileCheck").is(':checked') ? 1 : 0,

                'statistic' : $("#statisticSwitch").is(':checked') ? 1 : 0,
                'student' : $("#studentCheck").is(':checked') ? 1 : 0,
                'studentinfo' : $("#studentinfoCheck").is(':checked') ? 1 : 0,
                'studentsummary' : $("#studentsummaryCheck").is(':checked') ? 1 : 0,
                'ranking' : $("#rankingCheck").is(':checked') ? 1 : 0,
                'ranking2' : $("#ranking2Check").is(':checked') ? 1 : 0,

                'ncu' : $("#NCUSwitch").is(':checked') ? 1 : 0,
                'account' : $("#accountSwitch").is(':checked') ? 1 : 0,
                'accountmanage' : $("#accountManageCheck").is(':checked') ? 1 : 0,
                'filemanage' : $("#fileManageCheck").is(':checked') ? 1 : 0,
                'newsmanage' : $("#newsManageCheck").is(':checked') ? 1 : 0,
            };

            var formData = {
                account_id: account_id,
                email: email,
                name: name,
                academy: academy,
                department: department,
                title: title,
                functions: functions,
                mode : addAccountMode
            };

            const regex = /^[a-zA-Z0-9]+$/; /*英數混和*/
            var emailRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

            if(account_id == "" || email == "" || name == "" || title == ""){
                alert("請完整填寫表單！");
                return;
            }
            /*
            else if(account_id.length != 6 || !regex.test(account_id)){
                alert("請填寫正確的LDAP帳號！");
                return;
            }
            */
            else if(!regex.test(account_id)){ /*不限制帳號字數*/
                alert("請填寫正確的LDAP帳號！");
                return;
            }
            else if(!emailRegex.test(email)){
                alert("請填寫正確的email！");
                return;
            }
            else if(title == '院長' || title == '院秘'){
                if(academy.trim() == ''){
                    alert("請選擇學院！");
                    return;
                }
            }
            else if(title == '系主任' || title == '系秘' || title == '種子教授'){
                if(academy.trim() == '' || department.trim() == ''){
                    alert("請選擇學院及學系！");
                    return;
                }
            }
            // 发送AJAX请求到服务器
            e.preventDefault();
            $.ajax({
                type: "POST",
                url: "php/information.php", 
                data: formData,
                success: function(response) {
                    alert(response);
                    if(response.includes('成功')){
                        $('#addAccount').modal('hide');
                        $('#loginDate1').val('2022-01-01');
                        $('#loginDate2').val('<?php echo date('Y-m-d')?>');
                        $table.bootstrapTable('refreshOptions', {
                            url: 'php/accounttable.php' 
                        });
                    }
                },
                error: function() {
                    alert("提交過程中出現錯誤，請稍後再試。");
                }
            });
            
        });
        $("#olapSwitch").click(function(){
            if($("#olapSwitch").is(':checked')){
                $("#olapFunctions").show();
                $("#enrollCheck").prop('checked', true);
            }
            else{
                $("#olapFunctions").hide();
                $("#enrollCheck").prop('checked', false);
            }
        });
        $("#reportSwitch").click(function(){
            if($("#reportSwitch").is(':checked')){
                $("#reportFunctions").show();
                $("#pipelineCheck").prop('checked', true);
                $("#schoolingsituationCheck").prop('checked', true);
                $("#learningsituationCheck").prop('checked', true);
                $("#acceptanceCheck").prop('checked', true);
                $("#vacancyCheck").prop('checked', true);
                $("#popularCheck").prop('checked', true);
                $("#academicCheck").prop('checked', true);
            }
            else{
                $("#reportFunctions").hide();
                $("#pipelineCheck").prop('checked', false);
                $("#schoolingsituationCheck").prop('checked', false);
                $("#learningsituationCheck").prop('checked', false);
                $("#acceptanceCheck").prop('checked', false);
                $("#vacancyCheck").prop('checked', false);
                $("#popularCheck").prop('checked', false);
                $("#academicCheck").prop('checked', false);
            }
        })
        $("#fileSwitch").click(function(){
            if($("#fileSwitch").is(':checked')){
                $("#fileFunctions").show();
                $("#testresultCheck").prop('checked', true);
                $("#fileCheck").prop('checked', true);
                $("#competeCheck").prop('checked', true);
                $("#regressionCheck").prop('checked', true);
            }
            else{
                $("#fileFunctions").hide();
                $("#testresultCheck").prop('checked', false);
                $("#fileCheck").prop('checked', false);
                $("#competeCheck").prop('checked', false);
                $("#regressionCheck").prop('checked', false);
            }
        });
        $("#statisticSwitch").click(function(){
            if($("#statisticSwitch").is(':checked')){
                $("#statisticFunctions").show();
                $("#studentCheck").prop('checked', true);
                $("#studentinfoCheck").prop('checked', true);
                $("#studentsummaryCheck").prop('checked', true);
                $("#rankingCheck").prop('checked', true);
                $("#ranking2Check").prop('checked', true);
            }
            else{
                $("#statisticFunctions").hide();
                $("#studentCheck").prop('checked', false);
                $("#studentinfoCheck").prop('checked', false);
                $("#studentsummaryCheck").prop('checked', false);
                $("#rankingCheck").prop('checked', false);
                $("#ranking2Check").prop('checked', false);
            }
        })
        $("#accountSwitch").click(function(){
            if($("#accountSwitch").is(':checked')){
                $("#accountFunctions").show();
                $("#accountManageCheck").prop('checked', true);
                $("#fileManageCheck").prop('checked', true);
                $("#newsManageCheck").prop('checked', true);
            }
            else{
                $("#accountFunctions").hide();
                $("#accountManageCheck").prop('checked', false);
                $("#fileManageCheck").prop('checked', false);
                $("#newsManageCheck").prop('checked', false);
            }
        })
    });

    var accountAcademy = {
            "文學院": ["中國文學系", "歷史學系", "哲學系","人文與社區創新學士學位學程"],
            "傳播學院": ["影像傳播學系", "新聞傳播學系", "廣告傳播學系"],
            "教育學院": ["圖書資訊學系", "體育學系運動健康管理組", "體育學系體育學組", "教育領導與科技發展學士學位學程"],
            "藝術學院": ["音樂學系", "應用美術學系", "景觀設計學系"],
            "醫學院": ["醫學系", "護理學系", "公共衛生學系", "臨床心理學系", "職能治療學系", "呼吸治療學系"],
            "理工學院": ["數學系資訊數學組", "數學系應用數學組", "物理學系光電物理組", "物理學系物理組", "化學系", "生命科學系", "資訊工程學系", "電機工程學系", "醫學資訊與創新應用學士學位學程", "人工智慧與資訊安全學士學位學程"],
            "外國語文學院": ["英國語文學系", "德語語文學系", "法國語文學系", "西班牙語文學系", "日本語文學系", "義大利語文學系","國際溝通與科技創新學士學位學程"],
            "民生學院": ["兒童與家庭學系", "餐旅管理學系", "食品科學系", "營養科學系"],
            "織品服裝學院": ["織品服裝學系服飾設計組", "織品服裝學系織品服飾行銷組", "織品服裝學系織品設計組"],
            "法律學院": ["法律學系", "財經法律學系", "學士後法律學系"],
            "社會科學院": ["社會學系", "社會工作學系", "經濟學系", "宗教學系", "心理學系", "天主教研修學士學位學程"],
            "管理學院": ["企業管理學系", "會計學系", "統計資訊學系", "資訊管理學系", "金融與國際企業學系"]
        };

    function checkTitle(title){
        var academySelect = document.getElementById('addAccount_academy');
        var departmentSelect = document.getElementById('addAccount_department');

        if(title == '校長' || title == '副校長' || title == '教務長' || title == '副教務長' || title == '招生組'){
            var option = '<option value="" selected>無需選擇此項目</option>';
            academySelect.innerHTML = option;
            departmentSelect.innerHTML = option;
            academySelect.disabled = true;
            departmentSelect.disabled = true;

            $("#olapFunctions").show();
            $("#reportFunctions").show();
            $("#fileFunctions").show();
            $("#statisticFunctions").show();
            $("#accountFunctions").show();

            var checkboxes = $('input[type="checkbox"].addFunctions');
            checkboxes.each(function(index, checkbox){
                $(checkbox).prop('checked', true);
            });
        }
        else if(title == '停權'){
            var option = '<option value="" selected>無需選擇此項目</option>';
            academySelect.innerHTML = option;
            departmentSelect.innerHTML = option;
            academySelect.disabled = true;
            departmentSelect.disabled = true;

            $("#olapFunctions").hide();
            $("#reportFunctions").hide();
            $("#fileFunctions").hide();
            $("#statisticFunctions").hide();
            $("#accountFunctions").hide();

            var checkboxes = $('input[type="checkbox"].addFunctions');
            checkboxes.each(function(index, checkbox){
                $(checkbox).prop('checked', false);
            });
        }
        else if(title == '院長' || title == '院秘'){
            var option = '<option value="" selected>無需選擇此項目</option>';
            var inner = '';
            for (var key in accountAcademy) {
                inner += '<option value="' + key + '">' + key + '</option>';
            }
            academySelect.innerHTML = inner;
            departmentSelect.innerHTML = option;
            academySelect.disabled = false;
            departmentSelect.disabled = true;

            $("#olapFunctions").show();
            $("#reportFunctions").show();
            $("#fileFunctions").show();
            $("#statisticFunctions").hide();
            $("#accountFunctions").hide();

            var checkboxes = $('input[type="checkbox"].addFunctions');
            checkboxes.each(function(index, checkbox){
                $(checkbox).prop('checked', true);
            });
            $("#statisticSwitch").prop('checked', false); 
            $("#studentCheck").prop('checked', false);
            $("#studentinfoCheck").prop('checked', false);
            $("#studentsummaryCheck").prop('checked', false);
            $("#rankingCheck").prop('checked', false);
            $("#ranking2Check").prop('checked', false);
            $("#accountSwitch").prop('checked', false); 
            $("#accountManageCheck").prop('checked', false); 
            $("#fileManageCheck").prop('checked', false);
            $("#newsManageCheck").prop('checked', false);
        }
        else{
            var inner = '';
            var departInner = '';
            for (var key in accountAcademy) {
                inner += '<option value="' + key + '">' + key + '</option>';
            }
            for (var i = 0; i < accountAcademy['文學院'].length; i++) {
                departInner += '<option value="' + accountAcademy['文學院'][i] + '">' + accountAcademy['文學院'][i] + '</option>';
            }
            departmentSelect.innerHTML = departInner;
            academySelect.innerHTML = inner;
            academySelect.disabled = false;
            departmentSelect.disabled = false;

            $("#olapFunctions").show();
            $("#reportFunctions").show();
            $("#fileFunctions").show();
            $("#statisticFunctions").hide();
            $("#accountFunctions").hide();

            var checkboxes = $('input[type="checkbox"].addFunctions');
            checkboxes.each(function(index, checkbox){
                $(checkbox).prop('checked', true);
            });
            $("#statisticSwitch").prop('checked', false); 
            $("#studentCheck").prop('checked', false);
            $("#studentinfoCheck").prop('checked', false);
            $("#studentsummaryCheck").prop('checked', false);
            $("#rankingCheck").prop('checked', false);
            $("#ranking2Check").prop('checked', false);
            $("#accountSwitch").prop('checked', false); 
            $("#accountManageCheck").prop('checked', false); 
            $("#fileManageCheck").prop('checked', false);
            $("#newsManageCheck").prop('checked', false);
        }
    }
 
    function changeAcademy(academySelect) {
        var titleSelect = document.getElementById('addAccount_title').value;
        var departmentSelect = document.getElementById('addAccount_department');
        var inner = '';
        if(titleSelect == '系主任' || titleSelect == '系秘' || titleSelect == '種子教授'){
            for (var i = 0; i < accountAcademy[academySelect].length; i++) {
                inner += '<option value="' + accountAcademy[academySelect][i] + '">' + accountAcademy[academySelect][i] + '</option>';
            }
            departmentSelect.innerHTML = inner;
        }
    }
        
</script>
