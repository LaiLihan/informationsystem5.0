<div class="mt-3 font-weight-bold" style="display: flex; justify-content: space-between; align-items: center;">
    <p style="font-size: 30px; margin: 0; margin: bottom 5px;">全校系所學測成績分布</p>
</div>

<div class="mt-3 font-weight-bold" style="display: flex; justify-content: space-between; align-items: center; color: rgb(45, 172, 183);">
    <p>
        1.申請/錄取科目：申請/錄取該系的所有學生該科目學測成績PR值平均<br>
        2.採計/未採計科目：該科目是否被該系採計，以及所有學生於該科目的學測成績PR值平均
    </p>
    <p style="margin: 0; margin-bottom: 5px;">點擊欄位圖示，可勾選顯示指定科目PR值<br><span style="margin-left: 185px;">↓</span></p>
</div>

<!-- 工具列，包含按鈕 -->
<div id="tableToolbarGSA" class="d-flex align-items-center">
    <button type="button" onclick="GSAT()" class="btn btn-info custom-btn" data-bs-toggle="modal" data-bs-target="#gsat_modal1">
        產生圖表
    </button>
</div>

<div class="row">
    <div class="col">
        <table id="gsatTable"
            data-toolbar="#tableToolbarGSA"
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
                    <th data-field="schoo_year" data-filter-control="select" data-sortable="true">學年度</th>
                    <th data-field="academy" data-filter-control="select" data-sortable="true">學院</th>
                    <th data-field="department" data-filter-control="select" data-sortable="true">學系</th>
                    <th data-field="appli_chi">國文平均申請PR值</th>
                    <th data-field="appli_eng">英文文平均申請PR值</th>
                    <th data-field="appli_math_a">數學A平均申請PR值</th>
                    <th data-field="appli_math_b">數學B平均申請PR值</th>
                    <th data-field="appli_so">社會平均申請PR值</th>
                    <th data-field="appli_sc">自然平均申請PR值</th>
                    <th data-field="enroll_chi">國文平均錄取PR值</th>
                    <th data-field="enroll_eng">英文文平均錄取PR值</th>
                    <th data-field="enroll_math_a">數學A平均錄取PR值</th>
                    <th data-field="enroll_math_b">數學B平均錄取PR值</th>
                    <th data-field="enroll_so">社會平均錄取PR值</th>
                    <th data-field="enroll_sc">自然平均錄取PR值</th>
                    <th data-field="apply_subject" data-filter-control="input">申請採計科目</th>
                    <th data-field="enroll_subject" data-filter-control="input">錄取採計科目</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!--隱藏以前的按鈕
<div style="text-align: right;">
    <button type="button" onclick="generateGSATChart('各系各院')" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#gsat_modal" style="background: #B3E3B5; border-color:#B3E3B5; font-weight:bolder;">產生各系各院圖表</button>
    <button type="button" onclick="GSAT()" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#gsat_modal1" style="background: #B3E3B5; border-color:#B3E3B5; font-weight:bolder;">產生各系各院圖表 Radar</button>
    <button type="button" onclick="or_data()" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#gsat_modal" style="background: #B3E3B5; border-color:#B3E3B5; font-weight:bolder;">全校資料</button>
</div>
-->

<div class="modal fade" id="gsat_modal" tabindex="-1" aria-labelledby="gsat_rate_modal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg"> <!-- 將 modal-dialog 的 class 修改為 modal-lg -->
        <div class="modal-content atab">
            <div class="modal-header">
                <h5 class="modal-title">全校各系所學測平均成績圖表</h5>
                <button type="button" class="btn-close bc cbtn" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col d-flex justify-content-center">
                        <div class="ml-2" style="width: 20px; height: 20px; background-color: rgba(255, 99, 132, 0.5)"></div>
                        <span class="ml-1" style="font-size: 16px">申請採計科目</span>
                        <div class="ml-2" style="width: 20px; height: 20px; background-color: rgba(0, 0, 0, 0.5)"></div>
                        <span class="ml-1" style="font-size: 16px">申請未採計科目</span>
                        <div class="ml-2" style="width: 20px; height: 20px; background-color: rgba(166, 166, 210, 0.5)"></div>
                        <span class="ml-1" style="font-size: 16px">錄取採計科目</span>
                        <div class="ml-2" style="width: 20px; height: 20px; background-color: rgba(105, 105, 105, 0.5)"></div>
                        <span class="ml-1" style="font-size: 16px">錄取未採計科目</span>
                    </div>
                </div>

                <div class="row d-flex justify-content-center" id="gsat_rate">
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">關閉</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="gsat_modal1" tabindex="-1" aria-labelledby="gsat_rate_modal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg"> <!-- 將 modal-dialog 的 class 修改為 modal-lg -->
        <div class="modal-content atab">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title_gsat">全校各系所學測平均成績圖表</h5>
                <button type="button" class="btn-close bc cbtn" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row" id="led">
                    <!-- <div class="col d-flex justify-content-center">
                        <div id="colorBox" class="ml-2" style="width: 20px; height: 20px; background-color: rgba(166, 166, 210, 0.5)"></div>
                        <span class="ml-1" style="font-size: 16px">錄取採計科目</span>
                        <div id="colorBox1" class="ml-2" style="width: 20px; height: 20px; background-color: rgba(166, 166, 210, 0.5)"></div>
                        <span class="ml-1" style="font-size: 16px">申請採計科目</span>
                        <div class="ml-2" style="width: 20px; height: 20px; background-color: rgba(166, 166, 166, 1); border: dashed 2px rgba(166, 166, 166, 1)"></div>
                        <span class="ml-1" style="font-size: 16px">錄取未採計科目</span>
                        <div class="ml-2" style="width: 20px; height: 20px; background-color: rgba(105, 105, 105, 0.2); border: dashed 2px rgba(105, 105, 105, 0.8)"></div>
                        <span class="ml-1" style="font-size: 16px">申請未採計科目</span>
                    </div> -->
                </div>
                <div class="form-group mb-3">
                    <label for="XSelect_gsat">交叉分析篩選：</label>
                    <select id="XSelect_gsat" class="form-control">
                        <option value="year">學年度</option>
                        <option value="all">顯示全部</option>
                    </select>
                </div>
                <div class="row d-flex justify-content-center" id="gsat_rate1">
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">關閉</button>
            </div>
        </div>
    </div>
</div>

<script>
var colors_gsat = [
    'rgba(255, 20, 60, 0.5)',  // 國文
    'rgba(255, 140, 0, 0.5)',  // 英文
    'rgba(225, 215, 0, 0.5)',  // 數學A
    'rgba(0, 204, 102, 0.5)',  // 數學B
    'rgba(30, 144, 255, 0.5)', // 社會
    'rgba(153, 102, 255, 0.5)'   // 自然
];
var colors_enroll_gsat = [
        'rgb(147, 15, 15)',
        'rgb(164, 90, 0)', 
        'rgb(142, 135, 0)',
        'rgb(0, 124, 62)', 
        'rgb(17, 75, 133)',
        'rgb(93, 62, 154)'
];
var colors_enroll_gsat1 = [
        'rgba(147, 15, 15, 0.2)',
        'rgba(164, 90, 0, 0.2)', 
        'rgba(142, 135, 0, 0.2)',
        'rgba(0, 124, 62, 0.2)', 
        'rgba(17, 75, 133, 0.2)',
        'rgba(93, 62, 154, 0.2)'
];

let currentIndex = 0;

function changeColor() {
    document.getElementById("colorBox").style.backgroundColor = colors_gsat[currentIndex];
    document.getElementById("colorBox1").style.backgroundColor = colors_enroll_gsat1[currentIndex];
    document.getElementById("colorBox1").style.border = `dashed 2px ${colors_enroll_gsat[currentIndex]}`
    currentIndex = (currentIndex + 1) % 6;
}

var change_color_gsat = "False";
// if(change_color_gsat == "True"){setInterval(changeColor, 4000);} // 每 2 秒換顏色
var labels_gsat = ['國文','英文','數學A','數學B','社會','自然'];

var fullData_gsat1 = [];
var fullData_gsat_vacancy = [];

$( document ).ready(function() {

    $.ajax({
        type: "GET",
        url: "php/gettable.php",
        data: {
            name: 'gsat'
        },
        dataType : 'json',
        success: function(response) {
            $('#gsatTable').bootstrapTable({
                exportOptions: {
                    fileName: function () {
                        return '全校系所學測成績分布'
                    },
                    onCellData: DoCellData
                },
                data: response,
                columns: [
                    {
                        field: 'school_year',
                        title: '學年度',
                    },
                    {
                        field: 'academy',
                        title: '學院',
                    },
                    {
                        field: 'department',
                        title: '學系',
                    },
                    {
                        field: 'appli_chi',
                        title: '國文平均申請PR值',
                        visible: false,
                    },
                    {
                        field: 'appli_eng',
                        title: '英文平均申請PR值',
                        visible: false,
                    },
                    {
                        field: 'appli_math_a',
                        title: '數學A平均申請PR值',
                        visible: false,
                    },
                    {
                        field: 'appli_math_b',
                        title: '數學B平均申請PR值',
                        visible: false,
                    },
                    {
                        field: 'appli_so',
                        title: '社會平均申請PR值',
                        visible: false,
                    },
                    {
                        field: 'appli_sc',
                        title: '自然平均申請PR值',
                        visible: false,
                    },
                    {
                        field: 'enroll_chi',
                        title: '國文平均錄取PR值',
                        visible: false,
                    },
                    {
                        field: 'enroll_eng',
                        title: '英文平均錄取PR值',
                        visible: false,
                    },
                    {
                        field: 'enroll_math_a',
                        title: '數學A平均錄取PR值',
                        visible: false,
                    },
                    {
                        field: 'enroll_math_b',
                        title: '數學B平均錄取PR值',
                        visible: false,
                    },
                    {
                        field: 'enroll_so',
                        title: '社會平均錄取PR值',
                        visible: false,
                    },
                    {
                        field: 'enroll_sc',
                        title: '自然平均錄取PR值',
                        visible: false,
                    },
                    {
                        field: 'apply_subject',
                        title: '申請採計科目',
                    },
                    {
                        field: 'enroll_subject',
                        title: '錄取採計科目',
                    }
                ]
            });
            fullData_gsat1 = response;
        },
        error: function() {
            alert("gettable錯誤");
        }
    });
    // 綁定事件監聽器
    $('#XSelect_gsat').on('change', function() {
        GSAT();
    });
})

$( document ).ready(function() {
    $.ajax({
        type: "GET",
        url: "php/gettable.php", 
        data: {
            name: 'vacancy'
        },
        dataType : 'json',
        success: function(response) {
            fullData_gsat_vacancy = response;
        },
        error: function() {
            alert("getvacancy錯誤");
        }
    });
})
// 合併錄取率與學測成績
function or_data_gsat(){
    // console.log(fullData_gsat_vacancy);
    var fullData_gsat = processData_gsat(fullData_gsat1);
    Object.values(fullData_gsat).forEach((item) => {
        fullData_gsat_vacancy.forEach((data) => {
            if (item.school_year === data.school_year && item.academy === data.academy && item.department === data.department) {
                item.rate = 100-(data.rate*100).toFixed(2) || 0;
                item.approved = data.approved;
                item.vacancy = data.vacancy;
                return;
            }
            if (item.school_year == 111 && item.academy == "藝術學院" && item.department == "音樂學系"){
                item.rate = 100-((7/32)*100).toFixed(2) || 0;
                item.approved = 32;
                item.vacancy = 7;
                return;
            }
        });
        if (!item.rate) { 
            // console.log( `${item.school_year}${item.academy}${item.department}資料缺失`);
        }
    });
    return fullData_gsat;
}


// 取得外層篩選項目
function getFilteredData_gsat() {
    let $table = $('#gsatTable');
    let filters = {
        school_year: $table.find('select.bootstrap-table-filter-control-school_year').val() || '',
        academy: $table.find('select.bootstrap-table-filter-control-academy').val() || '',
        department: $table.find('select.bootstrap-table-filter-control-department').val() || ''
    };
    // console.log(filters);
    return filters;
}

// 整理資料
function processData_gsat(data){
    const labels = labels_gsat;
    var detail = data.map(item =>{
        var apply_subject = item.apply_subject.split('/');
        var un_apply = labels.filter(sub => !apply_subject.includes(sub));
        var enroll_subject = item.enroll_subject.split('/');
        var un_enroll = labels.filter(sub => !enroll_subject.includes(sub));

        return {
            school_year: item.school_year,
            academy: item.academy,
            department: item.department,
            apply: [item.appli_chi, item.appli_eng, item.appli_math_a, item.appli_math_b, item.appli_so, item.appli_sc],
            enroll: [item.enroll_chi, item.enroll_eng, item.enroll_math_a, item.enroll_math_b, item.enroll_so, item.enroll_sc],
            apply_sub: apply_subject,
            enroll_sub: enroll_subject,
            unapply_sub: un_apply,
            unenroll_sub: un_enroll
        }
    });

    return detail;
}

var count_gsat = 0;
var intervalId;
function GSAT(){
    const gsat_rate = $('#gsat_rate1');
    gsat_rate.empty();
    var fullData_gsat = or_data_gsat();
    let X = $('#XSelect_gsat').val();
    // console.log("Change X to：" + X);
    
    var data_raw = $('#gsatTable').bootstrapTable('getData');
    var data = processData_gsat(data_raw);

    var filter = getFilteredData_gsat();
    
    var years = [...new Set(data.map(item => item.school_year))].sort((a, b) => a-b);
    var academys = [...new Set(data.map(item => item.academy))];
    var departments = [...new Set(data.map(item => item.department))];
    
    if (X == "year"){
        departments.forEach(((dep, index) => {
            var academy = data.find(item => item.department == dep).academy;
            var header_dep = `${academy}${dep}`;
            var headerDiv = $(`<div class="header_dep"><h5 class="modal-title">${academy}${dep}</h5></div>`);
            headerDiv.css({
                "height": "40px",
                "text-align": "center"  // textAlign 在 CSS 內部還是用 "text-align"
            });
            $('#gsat_rate1').append(headerDiv);

            if (filter.school_year){
                var content = fullData_gsat.filter(item => item.department == dep);
            }else {
                var content = data.filter(item => item.department == dep);
            }
            var year_data = [...new Set(content.map(item => item.school_year))];
            if (year_data.length > 1){
                var totalYear = [...new Set(fullData_gsat.map(item => item.school_year))].sort((a, b) => a - b);
                var year_filed = `總計(${totalYear[0]}~${totalYear[totalYear.length-1]}學年度)`;
            }else{
                var year_filed = `${year_data}學年度`;
            }
            for (var i=0;i<2;i++){ // 分別輸出錄取和申請兩次
                var type = ["錄取", "申請"];
                var chartID = `bar_gsat_${dep}_${index}_${i}`;
                var chartID_act = `bar_gsat_${dep}_accept_${index}_${i}`;
                var chartTitle = `${year_filed}-${academy}${dep} 【${type[i]}】學測成績分布`
                const chartDiv = $(`<div class="col-12 mb-4">
                    <div style="height: 400px; width: 80%; float: left;">
                        <canvas id="${chartID}"></canvas>
                    </div>
                    <div style="height: 400px; width: 20%; float: right;">
                        <canvas id="${chartID_act}"></canvas>
                    </div>
                </div>`);
                $('#gsat_rate1').append(chartDiv);
                // console.log(`===${type[i]}資料===`);
                drawGroupBarChart_gsat(content, chartID, chartTitle, type[i]);
                var content_act = fullData_gsat.filter(item => item.department == dep);
                drawBarChart_gsat(content_act, chartID_act, `招生率(1-缺額率)`);
                

                var spaceDiv = $(`<div>&nbsp</div>`);
                spaceDiv.css({
                    "height": "20px",
                    "width": "100%"
                });
                $('#gsat_rate1').append(spaceDiv);
            }
            var divider = document.createElement("hr");
            divider.style.height = "10px";  // 設定高度
            divider.style.borderTop = "2px solid black";  // 設定邊框線型及顏色
            divider.style.margin = "10px";
            divider.style.width = "95%";
            $('#gsat_rate1').append(divider);

        }));

    }
    else if (X == "all"){
        departments.forEach((dep, index) => {
            var academy = data.find(item => item.department == dep).academy;
            var header_dep = `${academy}${dep}`;
            var headerDiv = $(`<div class="header_dep"><h5 class="modal-title">${academy}${dep}</h5></div>`);
            headerDiv.css({
                "height": "40px",
                "text-align": "center"  // textAlign 在 CSS 內部還是用 "text-align"
            });
            $('#gsat_rate1').append(headerDiv);
            
            years.forEach((year, index) => {
                var content1 = data.filter(item => item.school_year == year);
                var content = content1.filter(item => item.department == dep);
                
                if (content.length == 0){
                    // console.log(`${year}年${academy}${dep} 資料缺失 => 跳過`);
                    return;
                }
                for (i=0;i<2;i++){
                    var type = ["錄取", "申請"];
                    var chartID = `radar_gsat_${year}_${dep}_${index}_${i}`;
                    var chartID_act = `bar_gsat_${dep}_vacancy_${index}_${i}`;
                    var chartTitle = `${year}學年度${academy}${dep} 【${type[i]}】學測成績分布`
                    const chartDiv = $(`<div class="col-12 mb-4">
                        <div style="height: 400px; width: 80%; float: left;">
                            <canvas id="${chartID}"></canvas>
                        </div>
                        <div style="height: 400px; width: 20%; float: right;">
                            <canvas id="${chartID_act}"></canvas>
                        </div>
                    </div>`);
                    $('#gsat_rate1').append(chartDiv);
                    drawRadarChart_gsat(content, chartID, chartTitle, year, type[i]);
                    var content_act = fullData_gsat.filter(item => item.department == dep && item.school_year == year);
                    drawBarChart_gsat(content_act, chartID_act, `招生率(1-缺額率)`);
                    
                    var spaceDiv = $(`<div>&nbsp</div>`);
                    spaceDiv.css({
                        "height": "20px",
                        "width": "100%"
                    });
                    $('#gsat_rate1').append(spaceDiv);
                }
            });
            var divider = document.createElement("hr");
            divider.style.height = "10px";  // 設定高度
            divider.style.borderTop = "2px solid black";  // 設定邊框線型及顏色
            divider.style.margin = "10px";
            divider.style.width = "95%";
            $('#gsat_rate1').append(divider); 
        });
    }
}

function drawRadarChart_gsat(data, canvasId, chartTitle, year, type) {

    const colors = {
        '國文': 'rgba(255, 20, 60, 0.5)', '英文': 'rgba(255, 140, 0, 0.5)', 
        '數學A': 'rgba(225, 215, 0, 0.5)', '數學B': 'rgba(0, 204, 102, 0.5)', 
        '社會': 'rgba(153, 102, 255, 0.5)', '自然': 'rgba(30, 144, 255, 0.5)'
    };
    const colors_enroll = {
        '國文': 'rgb(147, 15, 15)', '英文': 'rgb(164, 90, 0)', 
        '數學A': 'rgb(142, 135, 0)', '數學B': 'rgb(0, 124, 62)', 
        '社會': 'rgb(93, 62, 154)', '自然': 'rgb(17, 75, 133)'
    };

    const subjects = ['國文', '英文', '數學A', '數學B', '社會', '自然'];
    let enrollData = [], unenrollData = [], applyData = [], unapplyData = [];

    // 對每個科目進行數據處理
    subjects.forEach((subject, index) => {
        let enrollTotal = 0, enrollCount = 0, unenrollTotal = 0, unenrollCount = 0;
        let applyTotal = 0, applyCount = 0, unapplyTotal = 0, unapplyCount = 0;

        data.forEach((item) => {
            if (item.enroll_sub.includes(subject)) {
                enrollTotal += parseFloat(item.enroll[index]) || 0;
                enrollCount++;
            } else {
                unenrollTotal += parseFloat(item.enroll[index]) || 0;
                unenrollCount++;
            }

            if (item.apply_sub.includes(subject)) {
                applyTotal += parseFloat(item.apply[index]) || 0;
                applyCount++;
            } else {
                unapplyTotal += parseFloat(item.apply[index]) || 0;
                unapplyCount++;
            }
        });

        enrollData.push(enrollCount ? (enrollTotal / enrollCount).toFixed(2) : null);
        unenrollData.push(unenrollCount ? (unenrollTotal / unenrollCount).toFixed(2) : null);
        applyData.push(applyCount ? (applyTotal / applyCount).toFixed(2) : null);
        unapplyData.push(unapplyCount ? (unapplyTotal / unapplyCount).toFixed(2) : null);
    });

    // 確保每個年份圖表只生成一次
    if (!window.radarChartInstances) {
        window.radarChartInstances = {};
    }
    if (window.radarChartInstances[canvasId]) {
        window.radarChartInstances[canvasId].destroy();
    }

    if (type == "申請"){
        var data_use = applyData;
        var data_disuse = unapplyData;
    }else if (type == "錄取"){
        var data_use = enrollData;
        var data_disuse = unenrollData;
    }

    var fontsize;
    // console.log(chartTitle.length);
    if (chartTitle.length > 35) {
        fontsize = 14;
    }else {
        fontsize = 16;
    }

    const ctx = document.getElementById(canvasId).getContext('2d');
    window.radarChartInstances[canvasId] = new Chart(ctx, {
        type: 'polarArea',
        data: {
            labels: subjects,
            datasets: [
                {
                    label: `${type}採計(PR值)`,
                    data: data_use,
                    borderColor: subjects.map(sub => colors[sub]),
                    backgroundColor: subjects.map(sub => colors[sub]),
                    borderAlign: 'inner',
                    borderWidth: 2,
                },
                {
                    label: `${type}未採計(PR值)`,
                    data: data_disuse,
                    borderColor: "rgb(166, 166, 166)",
                    backgroundColor: "rgba(166, 166, 166, 0.5)",
                    borderAlign: 'inner',
                    borderWidth: 1,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    ...chartTitleOptions_accept,
                    text: chartTitle,
                    font: {
                        size: fontsize
                    }
                }
            },
            scales: {
                r: {
                    beginAtZero: false,
                    max: 100,
                    pointLabels: {
                        display: true,
                        centerPointLabels: true,
                        color: 'black',
                        font: { size: 14 }
                    }
                }
            }
        }
    });
}

function formatToThreeDecimalPlaces(value) {
    let str = String(value);
    if (!str.includes('.')) return str + '.00';
    let [intPart, decimalPart] = str.split('.');
    decimalPart = (decimalPart + '00').substring(0, 2);  // 補零再截斷
    return `${intPart}.${decimalPart}`;
}


function drawGroupBarChart_gsat(data, canvasId, chartTitle, type) {
    let years = [...new Set(data.map(item => item.school_year))].sort((a, b) => a - b);

    // let types = ["錄取", "申請"]; // 錄取：enroll, 申請：apply
    var type_gsat = '';
    if (type == "錄取"){type_gsat = "enroll";}else{type_gsat = "apply"}
    let allRates = [];
    let datasets = years.map((year, index_year) => {
        let content = data.filter(item => item.school_year == year);

        var subT = type_gsat+"_sub";
        var bgColor = labels_gsat.map((sub, index_sub) => {
            if (content[0][subT].includes(sub)){
                // console.log(`${sub}：in there ，value：${content[0].enroll[index_sub]}`);
                return colors_gsat[index_year];
            }else{
                // console.log(`${sub}：not in there ，value：${content[0].enroll[index_sub]}`);
                return 'rgba(105, 105, 105, 0.5)';
            }
        })

        return {
            label: `${year}年 - ${type}成績`,
            data: content[0][type_gsat],
            backgroundColor: bgColor
        };
    }).flat();

    // 表格
    // var header = ['科目'].concat(years.map(y => `${y}年`)).join('\t');
    // console.log(header);

    // labels_gsat.forEach((subject, index) => {
    //     var row = [subject];
    //     datasets.forEach(dataset => {
    //         var value = dataset.data[index];
    //         row.push(formatToThreeDecimalPlaces(value));
    //     });
    //     console.log(row.join('\t'));
    // })


    var fontsize;
    // console.log(chartTitle.length);
    if (chartTitle.length > 35) {
        fontsize = 14;
    }else {
        fontsize = 16;
    }
    // console.log(foreachdatasets);
    new Chart(document.getElementById(canvasId), {
        type: 'bar',
        data: {
            labels: labels_gsat,
            datasets: datasets
        },
        options: {
            responsive: true, // 自適應
            maintainAspectRatio: false, // 允許自定義長寬比例
            scales: {
                y: {
                    title: {
                        display: true,
                        text:"PR值"
                    },
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        callback: value => value
                    }
                }
            },
            plugins: {
                title: {
                    ...chartTitleOptions_accept,
                    text: [chartTitle],
                    font: {
                        size: fontsize
                    }
                },
                tooltip: {
                    enabled: true,
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    borderWidth: 1,
                    callbacks: {
                        // title: (tooltipItems) => {
                        //     return `${tooltipItems[0].dataset.label} - ${tooltipItems[0].label}`;
                        // },
                        // label: (tooltipItem) => {
                        //     return `平均成績: ${tooltipItem.raw}`;
                        // }
                    }
                },
                legend: {
                    labels: {
                        generateLabels: function(chart) {
                            const labels = Chart.defaults.plugins.legend.labels.generateLabels(chart);
                            labels.forEach((label, index) => {
                                label.fillStyle = colors_gsat[index];
                            });
                            return labels;
                        }
                    }
                }
            }
        }
    });
}
function drawBarChart_gsat(data, canvasId, chartTitle) {
    var data = Object.values(data); // 轉成陣列
    let labels = [...new Set(data.map(item => item.school_year))].sort((a, b) => a - b);
    
    labels = labels.map(group => group + '年');
    data.sort((a, b) => parseInt(a.school_year) - parseInt(b.school_year));


    var maxRate = Math.max(...data.map(item => item.rate));
    // 找出 rates 陣列的最大值
    var yAxisMax = 50; // 如果最大值超過50，則設為100，否則為50
    if (maxRate > 50){yAxisMax = 100;}


    new Chart(document.getElementById(canvasId), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: '招生率 (%)',
                data: data.map(rate => rate.rate),
                backgroundColor: colors_gsat,
                meta: data
            }]
        },
        options: {
            responsive: true, // 自適應
            maintainAspectRatio: false, // 允許自定義長寬比例
            scales: {
                x :{
                    ticks: {
                        font: {
                            size: 10
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    max: yAxisMax,
                    ticks: {
                        callback: value => value + '%'
                    }
                }
            },
            plugins: {
                title: {
                    display: true,
                    color: '#333',           // 深灰，清晰可讀
                    font: {
                        size: 16,            // 字體統一16px
                        weight: 'bold'       // 粗體
                    },
                    padding: {
                        top: 10,
                        bottom: 10
                    },
                    position: 'bottom',
                    align: 'end',       // 設置標題位置在底部右側
                    text: chartTitle
                },
                tooltip: {
                    enabled: true, // 啟用 tooltip
                    backgroundColor: 'rgba(0, 0, 0, 0.8)', // 設定 tooltip 背景色
                    borderWidth: 1,
                    callbacks: {
                        title: (tooltipItems) => {
                            return `${tooltipItems[0].label}`;
                        },
                        label: (tooltipItem) => {
                            // 從 dataset 的 meta 取得對應資料點的詳細數據
                            let dataset = tooltipItem.dataset;
                            let index = tooltipItem.dataIndex;
                            let dataPoint = dataset.meta[index];  // 使用 meta 而不是 data

                            return [
                                `招生率: ${dataPoint.rate}%`,
                                `缺額人數: ${dataPoint.vacancy}`,
                                `核定人數: ${dataPoint.approved}`
                            ];
                        }
                    }
                }
            }
        }
    });
}

//更新模態框的標題
$(document).on('shown.bs.modal', '#gsat_modal1', function() {
    var filter = getFilteredData_gsat();

    var title = "全校各系所學測平均成績圖表";
    if(!filter.school_year && !filter.academy && !filter.department){
        title = "全校性各系所學測平均成績";
    }else if(filter.school_year){
        if(filter.academy && !filter.department){
            title = `${filter.school_year}學年度 ${filter.academy}各系所 學測平均成績`;
        }else if(!filter.academy && filter.department){
            title = `${filter.school_year}學年度 ${filter.department} 學測平均成績`;
        }else if(filter.academy && filter.department){
            title = `${filter.school_year}學年度 ${filter.academy} ${filter.department} 學測平均成績`;
        }else{
            title = `${filter.school_year}學年度 全校各系所 學測平均成績`;
        }
    }else if(filter.academy){
        if(filter.department && !filter.school_year){
            title = `${filter.academy} ${filter.department} 各學年度學測平均成績`;
        }else if(!filter.department && filter.school_year){
            title = `${filter.school_year}學年度 ${filter.academy}各系所 學測平均成績`;
        }else if(filter.department && filter.school_year){
            title = `${filter.academy} ${filter.department} 各學年度 學測平均成績`;
        }else{
            title = `${filter.academy} 各學年度各系所 學測平均成績`;
        }
    }else if(filter.department){
        if(filter.school_year && !filter.academy){
            title = `${filter.school_year}學年度 ${filter.department} 學測平均成績`;
        }else if(!filter.school_year && filter.academy){
            title = `${filter.academy} ${filter.department} 各學年度各系所 學測平均成績`;
        }else if(filter.school_year && filter.academy){
            title = `${filter.school_year}學年度 ${filter.academy} ${filter.department} 學測平均成績`;
        }else{
            title = `${filter.department} 各學年度 學測平均成績`;
        }
    }
    $('#modal-title_gsat').text("外層篩選："+title);
    
});

function generateGSATChart(type){
    const gsat_rate = $('#gsat_rate');
    gsat_rate.empty();

    var chartData = [];
    const labels = ['國文','英文','數學A','數學B','社會','自然'];
    var data = $('#gsatTable').bootstrapTable('getData');
    // console.log(data);
    school_year = Array.from(new Set(data.map(e => e.school_year)));
    academy = Array.from(new Set(data.map(e => e.academy)));
    department = Array.from(new Set(data.map(e => e.department)));
    school_year.map(e => {
        department.map(d => {
            var thisdata = data.find(f => f.school_year == e && f.department == d);
            if(!thisdata){
                return;
            }
            chartData.push([]);
            var apply_subject = thisdata.apply_subject.split('/');
            var enroll_subject = thisdata.enroll_subject.split('/');
            var apply_color = [];
            var apply_border = [];
            var enroll_color = [];
            var enroll_border = [];
            labels.forEach((element) => {
                if(apply_subject.includes(element)){
                    apply_color.push('rgba(255, 99, 132, 0.5)');
                    apply_border.push('rgb(255, 99, 132)');
                }
                else{
                    apply_color.push('rgba(0, 0, 0, 0.5)');
                    apply_border.push('rgb(0, 0, 0)');
                }
                if(enroll_subject.includes(element)){
                    enroll_color.push('rgba(166, 166, 210, 0.5)');
                    enroll_border.push('rgb(166, 166, 210)');
                }
                else{
                    enroll_color.push('rgba(105, 105, 105, 0.5)');
                    enroll_border.push('rgb(105, 105, 105)');
                }
            });
            chartData[chartData.length-1].push({
                title: e + '學年度' + d + '學測平均成績',
                data: [thisdata.appli_chi,thisdata.appli_eng,thisdata.appli_math_a,thisdata.appli_math_b,thisdata.appli_so,thisdata.appli_sc],
                color: apply_color,
                border: apply_border
            });
            chartData[chartData.length-1].push({
                title: e + '學年度' + d + '學測平均成績',
                data: [thisdata.enroll_chi,thisdata.enroll_eng,thisdata.enroll_math_a,thisdata.enroll_math_b,thisdata.enroll_so,thisdata.enroll_sc],
                color: enroll_color,
                border: enroll_border
            });
            chartData[chartData.length-1][0].data = chartData[chartData.length-1][0].data.map(num => Math.round(num * 100)/100);
            chartData[chartData.length-1][1].data = chartData[chartData.length-1][1].data.map(num => Math.round(num * 100)/100);
        })
    });
    var number = 0;
    chartData.forEach((element) => {
        var html = '<div class="col-10 mb-3"><canvas id="gsatchart'+ (number+1) +'"></canvas><div>';
        gsat_rate.append(html);
        const data = {
            labels: labels,
            datasets: [
                {
                    label: '申請科目',
                    data: element[0].data,
                    backgroundColor: element[0].color,
                    borderColor: element[0].border,
                },
                {
                    label: '錄取科目',
                    data: element[1].data,
                    backgroundColor: element[1].color,
                    borderColor: element[1].border,
                }
            ]
        };
        const config = {
            type: 'bar',
            data: data,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: element[0].title
                    }
                }
            },
        };
        var myChart = new Chart(
            document.getElementById('gsatchart'+ (number+1)),
            config
        );
        number +=1;
    });
}

</script>