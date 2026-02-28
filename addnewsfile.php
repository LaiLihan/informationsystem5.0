<div style="text-align: right;">
    <button type="button" onclick="resetAddFileForm()" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#newsfile" style="background: #B3BAE3; border-color:#B3BAE3; font-weight:bolder;">新增檔案</button>
</div>                                       
<!-- Modal -->
<div class="modal fade" id="newsfile" tabindex="-1" aria-labelledby="newsLabel" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="schoolFileLabel"></h5>
            <button type="button" class="btn-close bc" data-bs-dismiss="modal" aria-label="Close" ></button>
        </div>
        <div class="modal-body" >
            <div class="row mt-3">
                <div class="col-3 d-flex justify-content-end">
                    <label for="school_year">學年：</label>
                </div>
                <div class="col-8 d-flex justify-content-start">
                    <input class="form-control" id="school_year" name="school_year">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-3 d-flex justify-content-end">
                    <label for="semester_select">學期：</label>
                </div>
                <div class="col-8 d-flex justify-content-start">
                    <select id="semester_select" required class="form-select" aria-label="Default select example">
                        <option value="" disabled selected hidden></option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                    </select>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-3 d-flex justify-content-end">
                    <label for="academy1">學院：</label>
                </div>
                <div class="col-8 d-flex justify-content-start">
                    <select id="academy1" name="academy" class="selectpicker form-select " required  aria-label="Default select example" onchange="renew1(this);">
                        <option value="" disabled selected hidden></option>    
                        <option value="文學院">文學院
                        <option value="傳播學院">傳播學院
                        <option value="教育學院">教育學院
                        <option value="藝術學院">藝術學院
                        <option value="醫學院">醫學院
                        <option value="理工學院">理工學院
                        <option value="外國語文學院">外國語文學院
                        <option value="民生學院">民生學院
                        <option value="織品服裝學院">織品服裝學院
                        <option value="法律學院">法律學院
                        <option value="社會科學院">社會科學院
                        <option value="管理學院">管理學院      
                    </select>
                </div>
            </div>  
            <div class="row mt-3">
                <div class="col-3 d-flex justify-content-end">
                    <label for="department1">學系：</label>
                </div>
                <div class="col-8 d-flex justify-content-start">
                    <select id="department1" name="department1" required class="form-select" aria-label="Default select example">
                        <option value=""></option>
                    </select>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-3 d-flex justify-content-end"> 
                    <label for="fileInput">檔案：</label>
                </div>
                <div class="col-8 d-flex justify-content-start">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('fileInput').click()">選擇檔案</button>
                    <input type="file" id="fileInput" style="display: none;" onchange="handleFile(this.files)">
                </div>
            </div>
            <div class="row mt-1">
                <div class="col-3 d-flex justify-content-end"> 
                </div>
                <div class="col-8 d-flex justify-content-start">
                    <span id="selectedFileName">尚未選擇檔案</span>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col d-flex justify-content-end">
                    <button id="addfiletBtn" class="btn btn-primary" style="background: #B3BAE3; border-color:#B3BAE3; font-weight:bold" onclick='upload_file()'>送出</button>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script>
    var addFileMode = "add";
    var academy = {
        "文學院": ["全院","中國文學系", "歷史學系", "哲學系","人文與社區創新學士學位學程"],
        "傳播學院": ["全院","影像傳播學系", "新聞傳播學系", "廣告傳播學系"],
        "教育學院": ["全院","圖書資訊學系", "體育學系運動健康管理組", "體育學系體育學組", "教育領導與科技發展學士學位學程"],
        "藝術學院": ["全院","音樂學系", "應用美術學系", "景觀設計學系"],
        "醫學院": ["全院","醫學系", "護理學系", "公共衛生學系", "臨床心理學系", "職能治療學系", "呼吸治療學系"],
        "理工學院": ["全院","數學系資訊數學組", "數學系應用數學組", "物理學系光電物理組", "物理學系物理組", "化學系", "生命科學系", "資訊工程學系", "電機工程學系", "醫學資訊與創新應用學士學位學程", "人工智慧與資訊安全學士學位學程"],
        "外國語文學院": ["全院","英國語文學系", "德語語文學系", "法國語文學系", "西班牙語文學系", "日本語文學系", "義大利語文學系","國際溝通與科技創新學士學位學程"],
        "民生學院": ["全院","兒童與家庭學系", "餐旅管理學系", "食品科學系", "營養科學系"],
        "織品服裝學院": ["全院","織品服裝學系服飾設計組", "織品服裝學系織品服飾行銷組", "織品服裝學系織品設計組"],
        "法律學院": ["全院","法律學系", "財經法律學系", "學士後法律學系"],
        "社會科學院": ["全院","社會學系", "社會工作學系", "經濟學系", "宗教學系", "心理學系", "天主教研修學士學位學程"],
        "管理學院": ["全院","企業管理學系", "會計學系", "統計資訊學系", "資訊管理學系", "金融與國際企業學系"]
    };

    function renew1(select) {
        var selectedAcademy = select.value;
        var departmentSelect = document.getElementById('department1');
        departmentSelect.innerHTML = '';
        for (var i = 0; i < academy[selectedAcademy].length; i++) {
            var option = document.createElement('option');
            option.value = academy[selectedAcademy][i];
            option.text = academy[selectedAcademy][i];
            departmentSelect.appendChild(option);
        }
    }

    function handleFile(files) {
        if (files.length > 0) {
            var selectedFileName = files[0].name;
            if(files.length > 1){
                var selectedFileName = "共選擇" + files.length + "個檔案";
            }
            document.getElementById("selectedFileName").textContent = " " + selectedFileName;
        } else {
            document.getElementById("selectedFileName").textContent = "沒有選擇檔案";
        }
    }
    
    function resetAddFileForm(){
        addFileMode = "add";
        $("#schoolFileLabel").text("新增檔案");
        $("#school_year").val("");
        $("#semester_select").val("");
        $("#academy1").val("");
        $("#selectedFileName").text("尚未選擇檔案");
        $("#department1").val("");
        $("#department1").html("");
        $("#fileInput").prop('multiple', true);
    }   
</script>
