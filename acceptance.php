<div class="mt-3 font-weight-bold" style="display: flex; justify-content: space-between; align-items: center;">
    <p style="font-size: 30px; margin: 0; margin: bottom 5px;">全校系所錄取率</p>
    <p style="margin: 0; margin: bottom 5px; color: rgb(45, 172, 183);">錄取率公式：錄取人數 ÷ 報名人數 × 100%</p>
</div>

<!-- 工具列，包含按鈕 -->
<div id="tableToolbarACC" class="d-flex">
    <button type="button" onclick="acceptance1()" class="btn btn-info custom-btn" data-bs-toggle="modal" data-bs-target="#acceptance_modal">
        產生OLAP圖表
    </button>
    &nbsp;
    &nbsp;
    <button type="button" class="btn btn-info custom-btn-example" data-bs-toggle="modal" data-bs-target="#acceptance_example">
        <i class="bi bi-info-circle"></i>&nbsp範例
    </button>
</div>

<div class="row">
    <div class="col">
        <table id="acceptanceTable"
            data-toolbar="#tableToolbarACC"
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
                    <th data-field="schoo_year" data-filter-control="select" data-sortable="true" id="school_yearFilter">學年度</th>
                    <th data-field="academy" data-filter-control="select" data-sortable="true" id="academyFilter">學院</th>
                    <th data-field="department" data-filter-control="select" data-sortable="true" id="departmentFilter">學系</th>
                    <th data-field="accept" data-filter-control="input">錄取人數</th>
                    <th data-field="signup" data-filter-control="input">報名人數</th>
                    <th data-field="acceptance" data-sortable="true">錄取率</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- Modal各系各院圖表 --> 
<div class="modal fade" id="acceptance_modal" tabindex="-1" aria-labelledby="acceptance_rate_modal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg"> <!-- 將 modal-dialog 的 class 修改為 modal-lg -->
        <div class="modal-content atab">
            <div class="modal-header">
                <h5 class="modal-title" id="acceptanceModalTitle2"></h5>
                <button type="button" class="btn-close bc cbtn" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-group mb-3">
                    <label for="xAxisSelect">交叉分析篩選：</label>
                    <select id="xAxisSelect" class="form-control">
                        <option value="year">學年度</option>
                        <option value="academy">學院</option>
                        <option value="department">系所</option>
                    </select>
                </div>
                <div class="row d-flex justify-content-center" id="acceptance_rate">
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">關閉</button>
            </div>
        </div>
    </div>
</div>

<!-- example展示 -->
<div class="modal fade" id="acceptance_example" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg"> <!-- 將 modal-dialog 的 class 修改為 modal-lg -->
        <div class="modal-content atab" style="overflow-y: auto;">
            <div class="modal-header">
                <h5 class="modal-title">【OLAP 使用範例】</h5>
                <button type="button" class="btn-close bc cbtn" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 class="mb-4 text-center">OLAP（Online analytical processing, 線上分析處理）說明</h4>
                <h6 class="mb-4 mx-2" style="line-height: 1.8;">使用者可以先篩選想看的條件（z軸），再進一步挑選要比較的類型 (x軸)，產生註冊率 (y軸) 分析圖。</h6>
                <img src="pics/example/OLAP_table4.png" alt="範例圖表" class="img-fluid mb-4 w-100">
                <div class="mb-4 accordion" id="accordionExample">
                    <!-- 第一項 -->
                    <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                        範例一：分析單一學系歷年新生錄取率
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <h6 class="mb-3">案例：歷年「統計資訊學系」新生錄取率<br>
                            分析意義：「比較各年度統計資訊系新生錄取率差異」<br>
                            ．Z軸：學系 = 統計資訊學系<br>
                            ．X軸：學年度<br>
                            ．Y軸：錄取率</h6>
                            <p>以下是操作示範影片：</p>
                            <video id="video" controls style="width:100%">
                                <source src="upload/teaching/錄取率範例一影片.mp4" type="video/mp4">
                                <source src="mov_bbb.ogg" type="video/ogg">
                                瀏覽器不支援播放影片
                            </video>
                        </div>
                    </div>
                    </div>

                    <!-- 第二項 -->
                    <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                         範例二：分析單一年度指定學院各系所新生錄取率
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <h6 class="mb-3">案例：「113」學年度「管理學院」各系所新生錄取率<br>
                            分析意義：「比較113學年度管理學院5系新生錄取率差異」<br>
                            ．Z軸：學年度 = 113 、學院 = 管理學院<br>
                            ．X軸：系所<br>
                            ．Y軸：錄取率</h6>
                            <p>以下是操作示範影片：</p>
                            <video id="video" controls style="width:100%">
                                <source src="upload/teaching/錄取率範例二影片.mp4" type="video/mp4">
                                <source src="mov_bbb.ogg" type="video/ogg">
                                瀏覽器不支援播放影片
                            </video>
                        </div>
                    </div>
                    </div>
                    <p class="mt-2 fs-6 fw-normal" style="color:red;">* OLAP圖表功能不限說明所展示的範例，老師們可以自行依照需求針對XYZ軸做動態調整。</p>
                </div>
                <!-- <h4 class="mb-3 text-center">操作方法-範例一</h4> -->
                <!-- <h5 class="mb-3"><i class="bi bi-1-circle-fill"></i> 外層篩選：學年度「113」與系所「統計資訊學系」</h5> -->
                <!-- <img src="pics/example/enroll_1.png" alt="範例圖表" class="img-fluid mb-4 mx-2 w-100"> -->
                <!-- <img src="pics/example/enroll_1-1.png" alt="範例圖表" class="img-fluid mb-4 mx-2 w-100"> -->
                <!-- <h5 class="mb-3"><i class="bi bi-2-circle-fill"></i> 點擊【產生OLAP圖表】按鈕</h5> -->
                <!-- <img src="pics/example/button_olap.png" alt="範例圖表" class="img-fluid mb-4 w-50"> -->
                <!-- <img src="pics/example/button_olap.png" alt="範例圖表" class="img-fluid mb-4 mx-2 w-25"> -->
                <!-- <h5 class="mb-3"><i class="bi bi-3-circle-fill"></i> 內層篩選：交叉分析「入學管道」</h5> -->
                <!-- <img src="pics/example/enroll_3.png" alt="範例圖表" class="img-fluid mb-4 mx-2 w-100"> -->
                <!-- <h5 class="mb-3"><i class="bi bi-4-circle-fill"></i> 即可產出「統資系113年度各入學管道註冊率」長條圖</h5> -->
                <!-- <img src="pics/example/enroll_4.png" alt="範例圖表" class="img-fluid"> -->
                <!-- <img src="img/enroll_example.png" alt="範例圖表" class="img-fluid"> -->
            </div> 
            <div class="modal-footer d-flex justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">關閉</button>
            </div>
        </div>
    </div>
</div>

<script>
let fullData = [];

const chartColors = [
    "rgba(255, 20, 60, 0.5)",   //# 猩紅 (Red)
    "rgba(255, 90, 30, 0.5)",  //# 紅 (Red)
    "rgba(255, 140, 0, 0.5)",   //# 深橙 (Orange)
    "rgba(255, 191, 64, 0.5)",  //# 橙 (Orange)
    "rgba(255, 241, 86, 0.5)",  //# 黃 (Yellow)
    "rgba(255, 215, 0, 0.5)",   //# 金色 (Yellow)
    "rgba(144, 238, 144, 0.5)", //# 淺綠 (Light Green)
    "rgba(0, 204, 102, 0.5)",   //# 綠 (Green)
    "rgba(34, 139, 34, 0.5)",   //# 森林綠 (Dark Green)
    "rgba(75, 192, 192, 0.5)",  //# 青 (Cyan)
    "rgba(30, 144, 255, 0.5)",  //# 道奇藍 (Blue)
    "rgba(54, 162, 235, 0.5)",  //# 藍 (Blue)
    "rgba(153, 102, 255, 0.5)", //# 紫 (Purple)
    "rgba(102, 51, 153, 0.5)",  //# 深紫 (Dark Purple)
    "rgba(255, 105, 180, 0.5)", //# 桃紅 (Pink, 為紅色系補充)
];

const chartTitleOptions_accept = {
        display: true,
        color: 'black',           // 深灰，清晰可讀
        font: {
            size: 16,            // 字體統一16px
            weight: 'bold'       // 粗體
        },
        padding: {
            top: 10,
            bottom: 10
        },
        position: 'bottom'       // 設置標題位置在底部
    };
// 根據帳號權限在點開頁面時印出可查閱資料
$(document).ready(function() {
    // 移除所有之前可能存在的事件綁定
    $(document).off('change', '#xAxisSelect');
    $('#acceptanceTable').off('column-switch.bs.table post-body.bs.table');
    $(document).off('change', '.bootstrap-table-filter-control-school_year, .bootstrap-table-filter-control-academy, .bootstrap-table-filter-control-department');
    $('#acceptance_modal').off('show.bs.modal shown.bs.modal');


    // $(document).on('change', '#xAxisSelect', function() {
    //     const selectedValue = $(this).val();
    //     console.log('xAxis changed to:', selectedValue);
    //     acceptance1(selectedValue);
    // });
    // // 監聽篩選器變化
    // $(document).on('change', '.bootstrap-table-filter-control-school_year, .bootstrap-table-filter-control-academy, .bootstrap-table-filter-control-department', function() {
    //     if ($('#acceptance_modal').is(':visible')) {
    //         const currentAxis = $('#xAxisSelect').val();
    //         acceptance1(currentAxis);
    //     }
    // });


    $.ajax({
        type: "GET",
        url: "php/gettable.php",
        data: {
            name: 'acceptance'
        },
        dataType : 'json',
        success: function(response) {
            fullData = response;

            $('#acceptanceTable').bootstrapTable({
                exportOptions: {
                    fileName: function () {
                        return '全校系所錄取率'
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
                        field: 'accept',
                        title: '錄取人數',
                    },
                    {
                        field: 'signup',
                        title: '報名人數',
                    }
                ]
            });
        },
        error: function() {
            alert("gettable錯誤");
        }
    });
    $('#AxisSelect').on('change', function() {
        acceptance1();
    });
})

// 獲取外層過濾器的值
function getFilteredData() {
    let $table = $('#acceptanceTable');
    let filters = {
        school_year: $table.find('select.bootstrap-table-filter-control-school_year').val() || '',
        academy: $table.find('select.bootstrap-table-filter-control-academy').val() || '',
        department: $table.find('select.bootstrap-table-filter-control-department').val() || ''
    };
    return filters;
}

// 生成圖表
function acceptance1() {
    try {
        $('#acceptance_rate').empty();  
        var filter = getFilteredData();
        console.log(filter);
        var tableData = $('#acceptanceTable').bootstrapTable('getData');
        // console.log(groupBy);
        $('#acceptance_rate').empty(); // 使用 jQuery 清空

        var groupBy = $('#xAxisSelect').val();
        console.log("Change X to：" + groupBy);

        const title = getFilterTitle_accept();
        if(filter.school_year && filter.academy && filter.department){
            if(groupBy === 'year'){
                const canvasId = `chart_accept_${filter.school_year}_${filter.academy}_${filter.department}`;
                const chartDiv = $(`<div class="col-12 mb-4">
                    <div style="height: 400px;">
                        <canvas id="${canvasId}"></canvas>
                    </div>
                </div>`);
                $('#acceptance_rate').append(chartDiv);
                var title1 = `${filter.school_year}學年度${filter.academy}${filter.department}錄取率`;
                setTimeout(() => {
                    drawBarChart_accept(tableData, 'department', canvasId, title1);
                }, 0);
            }else if(groupBy === 'academy'){
                const canvasId = `chart_accept_${filter.school_year}_${filter.academy}`;
                const chartDiv = $(`<div class="col-12 mb-4">
                    <div style="height: 400px;">
                        <canvas id="${canvasId}"></canvas>
                    </div>
                </div>`);
                $('#acceptance_rate').append(chartDiv);
                const yearData = fullData.filter(item => item.school_year === filter.school_year && item.academy === filter.academy);
                var title1 = `${filter.school_year}學年度${filter.academy}各系所錄取率`;
                setTimeout(() => {
                    drawBarChart_accept(yearData, 'department', canvasId, title1,filter.department);
                }, 0);
            }else if(groupBy === 'department'){
                const canvasId = `chart_accept_${filter.school_year}_${filter.academy}_${filter.department}`;
                const chartDiv = $(`<div class="col-12 mb-4">
                    <div style="height: 400px;">
                        <canvas id="${canvasId}"></canvas>
                    </div>
                </div>`);
                $('#acceptance_rate').append(chartDiv);
                setTimeout(() => {
                    drawBarChart_accept(tableData, 'department', canvasId, title);
                }, 0);
            }
        }else if (!filter.academy && !filter.department){
            if (groupBy === 'year') {
                if(filter.school_year){
                    const chartDiv = $(`<div class="col-12 mb-4">
                        <div style="height: 400px;">
                            <canvas id="lineChart_accept_single"></canvas>
                        </div>
                    </div>`);
                    $('#acceptance_rate').append(chartDiv);
                    setTimeout(() => {
                        drawBarChart_accept(tableData, 'school_year', 'lineChart_accept_single', `${filter.school_year}學年度全校錄取率`);
                    }, 0);
                }else{
                    const chartDiv = $(`<div class="col-12 mb-4">
                        <div style="height: 400px;">
                            <canvas id="lineChart_accept"></canvas>
                        </div>
                    </div>`);
                    $('#acceptance_rate').append(chartDiv);
                    drawYearLineChart_accept(tableData, 'lineChart_accept', "全校各學年度錄取率");
                }
            } else if (groupBy === 'academy') {
                const canvasId = `chart_accept_allAcademy`;
                if(!filter.school_year){
                    const chartDiv = $(`<div class="col-12 mb-4">
                        <div style="height: 400px;">
                            <canvas id="${canvasId}"></canvas>
                        </div>
                        <div style="height: 400px;">
                            <canvas id="chart_accept_allAcademy_grouped"></canvas>
                        </div>
                    </div>`);
                    $('#acceptance_rate').append(chartDiv);
                    setTimeout(() => {
                        drawBarChart_accept(fullData, 'academy', canvasId, "總計(111~113學年度)-全校各學院錄取率");
                    }, 0);
                    setTimeout(() => {
                        drawGroupBarChart_accept(fullData, 'academy', 'school_year', 'chart_accept_allAcademy_grouped', "歷年全校各學院錄取率");
                    }, 0);
                }else{
                    const chartDiv = $(`<div class="col-12 mb-4">
                        <div style="height: 400px;">
                            <canvas id="${canvasId}"></canvas>
                        </div>
                    </div>`);
                    $('#acceptance_rate').append(chartDiv);
                    setTimeout(() => {
                        drawBarChart_accept(tableData, 'academy', canvasId, `${filter.school_year}學年度全校各學院錄取率`);
                    }, 0);
                }
            } else if (groupBy === 'department') {
                $('#acceptance_rate').empty();  // 先清空舊的圖表
                const academys = [...new Set(tableData.map(item => item.academy))].sort((a, b) => a - b);
                academys.forEach(academy => {
                    const academyData = tableData.filter(item => item.academy === academy);
                    const canvasId = `chart_accept_${academy}`;
                    const chartDiv = $(`<div class="col-12 mb-4">
                        <div style="height: 400px;">
                            <canvas id="${canvasId}"></canvas>
                        </div>
                    </div>`);
                    $('#acceptance_rate').append(chartDiv);
                    if(!filter.school_year){
                        var title1 = `歷年${academy}各系所錄取率`;
                        setTimeout(() => {
                            drawGroupBarChart_accept(academyData, 'department', 'school_year', canvasId, title1);
                        }, 0);
                    }
                    setTimeout(() => {
                        drawBarChart_accept(academyData, 'department', canvasId, `${filter.school_year}學年度${academy}各系所錄取率`);
            }, 0);
            });
            }
        }else{
            if (groupBy === 'year') {
                if(filter.school_year){
                    const chartDiv = $(`<div class="col-12 mb-4">
                        <div style="height: 400px;">
                            <canvas id="chart_accept_singleYear"></canvas>
                        </div>
                    </div>`);
                    $('#acceptance_rate').append(chartDiv);
                    var xAxis = 'department';
                    if(filter.department && !filter.academy){
                        var academy = tableData.find(item => item.department === filter.department).academy;
                        var title1 = `${filter.school_year}學年度${academy}${filter.department}錄取率`;
                    }else if(filter.academy && !filter.department){
                        var title1 = `${filter.school_year}學年度${filter.academy}錄取率`;
                        xAxis = 'academy';
                    }else{
                        var title1 = `${filter.school_year}學年度全校錄取率`;
                    }
                    setTimeout(() => {
                        drawBarChart_accept(tableData, xAxis, 'chart_accept_singleYear', title1);
                    }, 0);
                } else{
                    var academy = '';
                    if(filter.academy){
                        academy = filter.academy;
                    }else{
                        academy = tableData.find(item => item.department === filter.department).academy;
                    }
                    const chartDiv = $(`<div class="col-12 mb-4">
                        <div style="height: 400px;">
                            <canvas id="lineChart_accept"></canvas>
                        </div>
                    </div>`);
                    $('#acceptance_rate').append(chartDiv);
                    drawYearLineChart_accept(tableData, 'lineChart_accept', `歷年${academy}${filter.department}錄取率`);
                }
            } else if (groupBy === 'academy') {
                const canvasId1 = "chart_accept_allAcademy_grouped";
                const chartDiv = $(`
                    <div class="col-12 mb-4">
                        <div style="height: 400px;">
                            <canvas id="chart_accept_allAcademy"></canvas>
                        </div>
                        <div style="height: 400px;">
                            <canvas id="${canvasId1}"></canvas>
                        </div>
                    </div>`);
                $('#acceptance_rate').append(chartDiv);
                if(filter.department&&!filter.academy){
                    // 如果選擇了學系，首先找出該學系所屬的學院
                    var academy = fullData.find(item => item.department === filter.department).academy;
                    var filteredData = tableData;
                    if (academy) {
                        // 篩選出該學院所有學系的資料
                        filteredData = fullData.filter(item => item.academy === academy);
                        var title1 = `${academy}各系所錄取率`;
                    }
                    if(filter.school_year.length == 0){
                        setTimeout(() => {
                            drawBarChart_accept(filteredData, 'department', `chart_accept_allAcademy`, '總計(111~113學年度)-'+title1, filter.department || filter.academy);
                            drawGroupBarChart_accept(filteredData, 'department', 'school_year', canvasId1, "歷年"+title1, filter.department || filter.academy);
                        }, 0);
                    }else{
                        chartDiv.remove();
                        var filteredData_year = filteredData.filter(item => item.school_year == filter.school_year);
                        const chartDiv1 = $(`
                            <div class="col-12 mb-4">
                                <div style="height: 400px;">
                                    <canvas id="chart_accept_allAcademy"></canvas>
                                </div>
                            </div>`);
                        $('#acceptance_rate').append(chartDiv1);
                        setTimeout(() => {
                            drawBarChart_accept(filteredData_year, 'department', `chart_accept_allAcademy`, `${filter.school_year}學年度${academy}各系所錄取率`, filter.department || filter.academy);
                        }, 0);
                    }
                }else if(filter.academy&&!filter.department){
                    var title1 = `全校各學院錄取率`;
                    if(filter.school_year.length == 0){// 多個學年
                        setTimeout(() => {
                            drawBarChart_accept(fullData, 'academy', `chart_accept_allAcademy`, '總計(111~113學年度)-'+title1, filter.department || filter.academy);
                            drawGroupBarChart_accept(fullData, 'academy', 'school_year', canvasId1, "歷年"+title1, filter.department || filter.academy);
                        }, 0);
                    }else{// 單一學年
                        chartDiv.remove();
                        const chartDiv1 = $(`
                            <div class="col-12 mb-4">
                                <div style="height: 400px;">
                                    <canvas id="chart_accept_allAcademy"></canvas>
                                </div>
                            </div>`);
                        $('#acceptance_rate').append(chartDiv1);
                        setTimeout(() => {
                            drawBarChart_accept(fullData, 'academy', `chart_accept_allAcademy`, `${filter.school_year}學年度各學院錄取率`, filter.department || filter.academy);
                        }, 0);
                    }
                }else if(filter.academy&&filter.department){
                    var title1 = `${filter.academy}各系所錄取率`;
                    var filteredData = fullData.filter(item => item.academy === filter.academy);
                    setTimeout(() => {
                        drawBarChart_accept(filteredData, 'department', `chart_accept_allAcademy`, '總計(111~113學年度)-'+title1, filter.department || filter.academy);
                        drawGroupBarChart_accept(filteredData, 'department', 'school_year', canvasId1, "歷年"+title1, filter.department || filter.academy);
                    }, 0);
                }else{
                    var title1 = "全校各學院錄取率";
                    setTimeout(() => {
                        drawBarChart_accept(fullData, 'academy', `chart_accept_allAcademy`, '總計(111~113學年度)-'+title1, filter.department || filter.academy);
                        drawGroupBarChart_accept(fullData, 'academy', 'school_year', canvasId1, "歷年"+title1, filter.department || filter.academy);
                    }, 0);
                }

            } else if (groupBy === 'department') {
                if(filter.school_year.length == 0){
                    if(filter.academy && !filter.department){
                        var title1 = `${filter.academy}各系所錄取率`;
                    }else if(!filter.academy && filter.department){
                        var title1 = `${filter.department}錄取率`;
                    }else if(filter.academy && filter.department){
                        var title1 = `${filter.academy}${filter.department}錄取率`;
                    }else{
                        var title1 = "全校各系所錄取率";
                    }
                    const canvasId = "chart_accept_grouped";
                    const chartDiv = $(`<div class="col-12 mb-4">
                        <div style="height: 400px;">
                            <canvas id="chart_accept_allDepartment"></canvas>
                        </div>
                        <div style="height: 400px;">
                            <canvas id="${canvasId}"></canvas>
                        </div>
                    </div>`);
                    $('#acceptance_rate').append(chartDiv);
                    setTimeout(() => {
                        drawBarChart_accept(tableData, 'department', 'chart_accept_allDepartment', '總計(111~113學年度)-'+title1);
                    }, 0);
                    setTimeout(() => {
                        drawGroupBarChart_accept(tableData, 'department', 'school_year', canvasId, "歷年"+title1);
                    }, 0);
                }else if(filter.academy){
                    const chartDiv = $(`<div class="col-12 mb-4">
                        <div style="height: 400px;">
                            <canvas id="chart_accept_allDepartment"></canvas>
                        </div>
                    </div>`);
                    $('#acceptance_rate').append(chartDiv);
                    setTimeout(() => {
                        drawBarChart_accept(tableData, 'department', 'chart_accept_allDepartment', `${filter.school_year}學年度${filter.academy}各系所錄取率`);
                    }, 0);
                }else if(!filter.academy && filter.department){
                    var academy = tableData.find(item => item.department === filter.department).academy;
                    const chartDiv = $(`<div class="col-12 mb-4">
                        <div style="height: 400px;">
                            <canvas id="chart_accept_allDepartment"></canvas>
                        </div>
                    </div>`);
                    $('#acceptance_rate').append(chartDiv);
                    setTimeout(() => {
                        drawBarChart_accept(tableData, 'department', 'chart_accept_allDepartment', `${filter.school_year}學年度${academy}${filter.department}錄取率`);
                    }, 0);
                    
                }else{
                    const chartDiv = $(`<div class="col-12 mb-4">
                        <div style="height: 400px;">
                            <canvas id="chart_accept_allDepartment"></canvas>
                        </div>
                    </div>`);
                    $('#acceptance_rate').append(chartDiv);
                    setTimeout(() => {
                        drawBarChart_accept(tableData, 'department', 'chart_accept_allDepartment', `${filter.school_year}學年度全校各系所錄取率`);
                    }, 0);
                }
                
            }
        }
        

    } catch (error) {
        console.error('圖表生成錯誤:', error);
        alert('圖表生成時發生錯誤，請重試');
    }
}
function drawYearLineChart_accept(data, canvasId, chartTitle) {
    data.sort((a, b) => a.school_year - b.school_year);  // ✅ 確保學年度按數字排序
    data = sortGroups_accept(data);
    const years = [...new Set(data.map(item => item.school_year))];

    const processedData = years.map(year => {
        const yearData = data.filter(item => item.school_year === year);
        let totalAccept = 0, totalSignup = 0;
        
        yearData.forEach(item => {
            totalAccept += parseInt(item.accept) || 0;
            totalSignup += parseInt(item.signup) || 0;
        });

        let acceptanceRate = totalSignup ? (totalAccept / totalSignup * 100).toFixed(2) : 0;

        return {
            year: year,
            acceptanceRate: acceptanceRate,
            accept: totalAccept,
            signup: totalSignup
        };
    });

    // ✅ 清空舊的圖表，避免重疊
    if (window.lineChartInstance) {
        window.lineChartInstance.destroy();
    }

    const ctx = document.getElementById(canvasId).getContext('2d');
    window.lineChartInstance = new Chart(ctx, {
        type: 'line',
        data: {
            labels: processedData.map(d => d.year + '年'),
            datasets: [{
                label: '錄取率 (%)',
                data: processedData.map(d => d.acceptanceRate),
                borderColor: chartColors[0],
                backgroundColor: chartColors[0],
                tension: 0.1,
                meta: processedData
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    ...chartTitleOptions_accept,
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
                                `錄取率: ${dataPoint.acceptanceRate}%`,
                                `錄取人數: ${dataPoint.accept}`,
                                `報名人數: ${dataPoint.signup}`
                            ];
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 50,
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
            }
        }
    });
}

function drawBarChart_accept(data, groupBy, canvasId, chartTitle, highlightCollege = null) {
    let groups = [...new Set(data.map(item => item[groupBy]))];
    groups = sortGroups_accept(groups);

    let rates = groups.map(group => {
        let groupData = data.filter(item => item[groupBy] === group);
        let totalAccept = groupData.reduce((sum, item) => sum + parseInt(item.accept || 0), 0);
        let totalSignup = groupData.reduce((sum, item) => sum + parseInt(item.signup || 0), 0);
        let rate = totalSignup > 0 ? (totalAccept / totalSignup * 100).toFixed(2) : 0;
        return {rate: parseFloat(rate), accept: totalAccept, signup: totalSignup};
    });
    if (Number(groups)){
        groups = groups.map(group => group + '年');
    }

    const normalColors = chartColors;

    let backgroundColors = groups.map(group => {
        if (group === highlightCollege) {
            // 將高亮顏色的 alpha 設為 1
            return normalColors[groups.indexOf(group) % normalColors.length].replace('0.5', '1');
        } else {
            return normalColors[groups.indexOf(group) % normalColors.length];
        }
    });
    var maxRate = Math.max(...rates.map(item => item.rate));
    // 找出 rates 陣列的最大值
    var yAxisMax = 50; // 如果最大值超過50，則設為100，否則為50
    if (maxRate > 50){yAxisMax = 100;}

    new Chart(document.getElementById(canvasId), {
        type: 'bar',
        data: {
            labels: groups,
            datasets: [{
                label: '錄取率 (%)',
                data: rates.map(rate => rate.rate),
                backgroundColor: chartColors,
                borderColor: backgroundColors,
                borderWidth: 3,
                meta: rates
            }]
        },
        options: {
            responsive: true,
            scales: {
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
                    ...chartTitleOptions_accept,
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
                                `錄取率: ${dataPoint.rate}%`,
                                `錄取人數: ${dataPoint.accept}`,
                                `報名人數: ${dataPoint.signup}`
                            ];
                        }
                    }
                }
            }
        }
    });
}

function drawGroupBarChart_accept(data, departmentKey, yearKey, canvasId, chartTitle, highlightCollege = null) {
    let departments = [...new Set(data.map(item => item[departmentKey]))].sort();
    let years = [...new Set(data.map(item => item[yearKey]))].sort();
    departments = sortGroups_accept(departments);
    let allRates = [];
    
    let datasets = years.map((year, index) => {
        let rates = departments.map(department => {
            let groupData = data.filter(item => item[departmentKey] === department && item[yearKey] === year);
            let totalAccept = groupData.reduce((sum, item) => sum + parseInt(item.accept || 0), 0);
            let totalSignup = groupData.reduce((sum, item) => sum + parseInt(item.signup || 0), 0);
            let rate = totalSignup > 0 ? (totalAccept / totalSignup * 100).toFixed(2) : 0;
            allRates.push(rate);
            return {rate: parseFloat(rate), accept: totalAccept, signup: totalSignup};
        });
        // 針對每個系所決定顏色
        let backgroundColor = departments.map(department => {
            // 如果該系所是高亮的，則設置為高亮顏色
            if (highlightCollege && department === highlightCollege) {
                return chartColors[index % chartColors.length].replace('0.5', '1');
            } else {
                // 否則使用不同的顏色
                return chartColors[index % chartColors.length];
            }
        });

        return {
            label: `${year}學年度`,
            data: rates.map(rate => rate.rate),
            backgroundColor: chartColors[index % chartColors.length],  // 用不同顏色
            borderColor: backgroundColor,
            borderWidth: 3,
            meta: rates
        };
    });


    //表格
    // console.log(datasets);
    // var header = ["錄取率(%)"].concat(years.map(y => `${y}年`)).join('\t');
    // console.log(header);

    // departments.forEach((dep, index) => {
    //     var row = [dep];
    //     datasets.forEach(dataset => {
    //         var value = dataset.data[index];
    //         row.push(formatToThreeDecimalPlaces(value));
    //     });
    //     console.log(row.join('\t'));
    // })



    // **找出所有錄取率的最大值，決定 y 軸 max**
    const maxRate = Math.max(...allRates);
    const yAxisMax = maxRate > 50 ? 100 : 50; // 若最大值超過 50，則設為 100，否則為 50


    new Chart(document.getElementById(canvasId), {
        type: 'bar',
        data: {
            labels: departments,
            datasets: datasets
        },
        options: {
            responsive: true,
            scales: {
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
                    ...chartTitleOptions_accept,
                    text: chartTitle
                },
                tooltip: {
                    enabled: true, // 啟用 tooltip
                    backgroundColor: 'rgba(0, 0, 0, 0.8)', // 設定 tooltip 背景色
                    borderWidth: 1,
                    callbacks: {
                        title: (tooltipItems) => {
                            return `${tooltipItems[0].dataset.label} - ${tooltipItems[0].label}`;
                        },
                        label: (tooltipItem) => {
                            // 從 dataset 的 meta 取得對應資料點的詳細數據
                            let dataset = tooltipItem.dataset;
                            let index = tooltipItem.dataIndex;
                            let dataPoint = dataset.meta[index];  // 使用 meta 而不是 data

                            return [
                                `錄取率: ${dataPoint.rate}%`,
                                `錄取人數: ${dataPoint.accept}`,
                                `報名人數: ${dataPoint.signup}`
                            ];
                        }
                    }
                }
            }
        }
    });
}

function getFilterTitle_accept() {
    let $table = $('#acceptanceTable');
    let titles = "";
    
    let schoolYear = $table.find('select.bootstrap-table-filter-control-school_year').val();
    let academy = $table.find('select.bootstrap-table-filter-control-academy').val();
    let department = $table.find('select.bootstrap-table-filter-control-department').val();
    
    if (schoolYear) titles = schoolYear + '學年度';
    if (academy) titles = titles + academy;
    if (department) titles = titles + department;
    
    if (titles.length === 0) {
        return '錄取率';
    }
    
    return titles + '錄取率';
}

function sortGroups_accept(groups) {
    return groups.sort((a, b) => {
        // 檢查 a 和 b 是否包含括號
        const hasParenthesesA = String(a).includes('(');
        const hasParenthesesB = String(b).includes('(');

        // 如果 a 和 b 都含有括號，按字母排序
        if (hasParenthesesA && hasParenthesesB) {
            return String(a).localeCompare(String(b));
        }

        // 如果只有 a 含有括號，則將 b 排在前面
        if (hasParenthesesA) {
            return 1;
        }

        // 如果只有 b 含有括號，則將 a 排在前面
        if (hasParenthesesB) {
            return -1;
        }

        // 如果都不含括號，根據主要標籤排序
        const mainLabelA = String(a).replace(/\(.*\)/, '').trim();
        const mainLabelB = String(b).replace(/\(.*\)/, '').trim();
        return mainLabelA.localeCompare(mainLabelB);
    });
}


//更新模態框的標題
$(document).on('shown.bs.modal', '#acceptance_modal', function() {
    var filter = getFilteredData();;
    var tableData = $('#acceptanceTable').bootstrapTable('getData');
    var title = "全校各系所錄取率";
    if(!filter.school_year && !filter.academy && !filter.department){
        title = "全校性錄取率";
    }else if(filter.school_year){
        if(filter.academy && !filter.department){
            title = `${filter.school_year}學年度 ${filter.academy} 錄取率`;
        }else if(!filter.academy && filter.department){
            title = `${filter.school_year}學年度 ${filter.department} 錄取率`;
        }else if(filter.academy && filter.department){
            title = `${filter.school_year}學年度 ${filter.academy} ${filter.department} 錄取率`;
        }else{
            title = `${filter.school_year}學年度 全校錄取率`;
        }
    }else if(filter.academy){
        if(filter.department && !filter.school_year){
            title = `${filter.academy} ${filter.department} 各學年度錄取率`;
        }else if(!filter.department && filter.school_year){
            title = `${filter.school_year}學年度 ${filter.academy} 錄取率`;
        }else if(filter.department && filter.school_year){
            title = `${filter.academy} ${filter.department} 各學年度錄取率`;
        }else{
            title = `${filter.academy} 各學年度錄取率`;
        }
    }else if(filter.department){
        if(filter.school_year && !filter.academy){
            title = `${filter.school_year}學年度 ${filter.department} 錄取率`;
        }else if(!filter.school_year && filter.academy){
            title = `${filter.academy} ${filter.department} 各學年度錄取率`;
        }else if(filter.school_year && filter.academy){
            title = `${filter.school_year}學年度 ${filter.academy} ${filter.department} 錄取率`;
        }else{
            title = `${filter.department} 各學年度錄取率`;
        }
    }
    $('#acceptanceModalTitle2').text("外層篩選："+title);
    
});

// 修改事件監聽器，移除標題更新部分
$(document).ready(function() {
    $('#xAxisSelect').change(function() {
        acceptance1();
    });
});
</script>
