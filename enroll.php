<div class="mt-3 font-weight-bold">
    <p style="font-size: 30px;">日間部新生註冊率</p>
</div>
<div class="mt-3 font-weight-bold" style="color:rgb(45, 172, 183);">
    <p>註冊率公式為：(新生實際註冊人數+境外新生實際註冊人數) / (核定招生名額–新生保留入學資格人數+境外新生實際註冊人數 ) × 100%</p>
</div>

<!-- 工具列，包含按鈕 -->
<div id="tableToolbarENR" class="d-flex">
    <button type="button" onclick="enroll()" class="btn btn-info custom-btn" data-bs-toggle="modal" data-bs-target="#enrollsituation">
        產生OLAP圖表
    </button>
    &nbsp;
    &nbsp;
    <button type="button" class="btn btn-info custom-btn-example" data-bs-toggle="modal" data-bs-target="#enroll_example">
        <i class="bi bi-info-circle"></i>&nbsp範例
    </button>
</div>

<div class="row">
    <div class="col">
        <table id="enroll" 
            data-toolbar="#tableToolbarENR"
            class="table" 
            data-pagination="true" 
            data-search="true" 
            data-show-columns="true"
            data-filter-control="true" 
            data-show-search-clear-button="true" 
            data-filter-strict-search="true"
            data-show-export="true"
            data-export-data-type="all"
            data-sortable="true"
            data-sort-name="academy">
            <thead>
                <tr class="table-active text-center">
                    <th data-field="school_year" data-filter-control="select" class="text-nowrap" data-sortable="true">學年度</th>
                    <th data-field="academy" data-filter-control="select" class="text-nowrap" data-sortable="true">學院</th>
                    <th data-field="department" data-filter-control="select" data-sortable="true">系所</th>
                    <th data-field="pipeline" data-filter-control="select" class="text-nowrap">入學管道</th>
                    <th data-field="enroll" data-sortable="true">註冊率</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- example展示 -->
<div class="modal fade" id="enroll_example" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg"> <!-- 將 modal-dialog 的 class 修改為 modal-lg -->
        <div class="modal-content atab" style="overflow-y: auto;">
            <div class="modal-header">
                <h5 class="modal-title">【OLAP 使用範例】</h5>
                <button type="button" class="btn-close bc cbtn" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 class="mb-4 text-center">OLAP（Online analytical processing, 線上分析處理）說明</h4>
                <h6 class="mb-4 mx-2" style="line-height: 1.8;">使用者可以先篩選想看的條件（Z軸），再進一步挑選要比較的類型 (X軸)，產生註冊率 (Y軸) 分析圖。</h6>
                <img src="pics/example/OLAP_table.jpg" alt="範例圖表" class="img-fluid mb-4 w-100">
                <div class="mb-3 accordion" id="accordionExample">
                    <!-- 第一項 -->
                    <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                        範例一：分析單一年度單一學系各入學管道註冊率
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <h6 class="mb-3">案例：「113」學年度「統計資訊學系」各入學管道註冊率<br>
                            分析意義：「比較113學年度統計資訊系各入學管道的註冊情況」<br>
                            ．Z軸：學年度 = 113 、學系 = 統計資訊學系<br>
                            ．X軸：入學管道<br>
                            ．Y軸：註冊率</h6>
                            <p>以下是操作示範影片：</p>
                            <video id="video" controls style="width:100%">
                                <source src="upload/teaching/註冊率範例一影片.mp4" type="video/mp4">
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
                         範例二：分析單一年度指定學院各系所申請入學註冊率
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <h6 class="mb-3">案例：「113」學年度「管理學院」各系所「申請入學」註冊率<br>
                            分析意義：「比較113學年度管理學院5系申請入學管道的註冊情況」<br>
                            ．Z軸：學年度 = 113 、學院 = 管理學院、入學管道 = 申請入學<br>
                            ．X軸：系所<br>
                            ．Y軸：註冊率</h6>
                            <p>以下是操作示範影片：</p>
                            <video id="video" controls style="width:100%">
                                <source src="upload/teaching/註冊率範例二影片.mp4" type="video/mp4">
                                <source src="mov_bbb.ogg" type="video/ogg">
                                瀏覽器不支援播放影片
                            </video>
                        </div>
                    </div>
                    </div>
                </div>
                <p class="mt-2 fs-6 fw-normal" style="color:red;">* OLAP圖表功能不限說明所展示的範例，老師們可以自行依照需求針對XYZ軸做動態調整。</p>
            </div> 
            <div class="modal-footer d-flex justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">關閉</button>
            </div>
        </div>
    </div>
</div>


<!-- Modal各系各院圖表 --> 
<div class="modal fade" id="enrollsituation" tabindex="-1" aria-labelledby="enroll_Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg"> <!-- 將 modal-dialog 的 class 修改為 modal-lg -->
        <div class="modal-content atab" style="overflow-y: auto;">
            <div class="modal-header">
                <h5 class="modal-title" id="enroll_Label">各系各院圖表</h5>
                <button type="button" class="btn-close bc cbtn" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-group mb-3">
                    <label for="xAxisSelect_enroll">交叉分析：</label>
                    <select id="xAxisSelect_enroll" class="form-control">
                        <option value="year">學年度</option>
                        <option value="academy">學院</option>
                        <option value="department">系所</option>
                        <option value="pipeline">入學管道</option>
                    </select>
                </div>
                <div class="row" id="modal_enroll"></div>
            </div> 
            <div class="modal-footer d-flex justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">關閉</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var $table = $('#enroll');
    fetch('php/enroll.php')
        .then(response => response.json())
        .then(data => {
            $table.bootstrapTable({
                data: data,
                exportOptions: {
                    fileName: '日間部新生註冊率',
                    onCellData: DoCellData
                }
            });
            enroll(); // Pass the data to enroll1
        })
        .catch(error => {
            console.error('Error:', error);
        });
});

function enroll() {
    $.ajax({
        type: "GET",
        url: "php/gettable.php",
        data: { name: 'enroll' },
        dataType: "json",
        success: function (data) {
            data = data.sort((a, b) => a.school_year - b.school_year);
            var fullSchoolData=data;
            let xAxis = $('#xAxisSelect_enroll').val();
            let title = '外層篩選：' + getEnrollTitle();
            $('#enroll_Label').text(title);
            $('#modal_enroll').empty(); 

            let filteredData = $('#enroll').bootstrapTable('getData');
            let selectedPipeline = $('#enroll').find('select.bootstrap-table-filter-control-pipeline').val() || '';
            let selectedAcademy = $('#enroll').find('select.bootstrap-table-filter-control-academy').val() || '';
            let selectedDepartment = $('#enroll').find('select.bootstrap-table-filter-control-department').val() || '';


            // **修正 `selectedAcademy` 未定義的錯誤**
            if (typeof selectedAcademy === "undefined" || selectedAcademy === null) {
                selectedAcademy = "";
            }

            if (typeof selectedPipeline === "undefined" || selectedPipeline === null) {
                selectedPipeline = "";
            }

            // 取得篩選條件
            let school_year = Array.from(new Set(filteredData.map(e => e.school_year)));
            let academy = Array.from(new Set(filteredData.map(e => e.academy)));
            let pipeline = Array.from(new Set(filteredData.map(e => e.pipeline)));
            let $table = $('#enroll');
            let department = $table.find('select.bootstrap-table-filter-control-department').val();

            if(xAxis==='year'){
                if(school_year.length>1){
                    drewYearLine_enroll(filteredData);
                }
                else{
                    if(selectedPipeline){
                        drawSingleYearEnrollmentBarChart(filteredData);
                    }else{
                        drawPipelineEnrollmentCharts(filteredData);
                    }
                }
            }
            //選取學院為X軸，外圈未選取學系
            else if (xAxis === 'academy' && !(department && department !== '')) {
                if(academy.length===1){
                    drawAcademyBarChart_enroll(data);
                }
                else{drawAcademyBarChart_enroll(filteredData);}
            }

            else if (xAxis === 'academy' && department && department !== '') {
                let selectedDepartment = department.trim();
    
                // 篩選出該系所對應的學院名稱
                let selectedAcademy = fullSchoolData.find(item => item.department.trim() === selectedDepartment)?.academy.trim();
    
                // 篩選出該學院下所有系所的資料
                let filteredAcademyData = fullSchoolData.filter(item => item.academy.trim() === selectedAcademy);
                if(school_year.length===1){
                    filteredAcademyData = filteredAcademyData.filter(item => item.school_year.trim() === school_year[0]);
                }

                // 調用函數來繪製該系所的註冊率圖表
                drawDepartmentEnroll(filteredAcademyData);
            }

            else if (xAxis === 'department') {
                if (selectedPipeline && !selectedAcademy && !selectedDepartment) {
                    drawGroupedByYearAndAcademyForPipelineOnly(filteredData, selectedPipeline);
                    return;
                }
                else if (selectedPipeline && !selectedAcademy) {
                    let selectedDepartment = $('#enroll').find('select.bootstrap-table-filter-control-department').val() || '';
                    if (selectedDepartment) {
                        // 先繪製「總計(109~112學年度) XXX學系 申請入學 註冊率」
                        drawTotalDepartmentEnroll(filteredData, selectedPipeline, selectedDepartment);
                    }
                    drawFilteredDepartmentEnroll(filteredData, selectedPipeline, selectedAcademy);
                    return;
                }else if(selectedPipeline && selectedAcademy && !selectedDepartment && school_year.length>1){
                    drawFilteredDepartmentEnrollV2(filteredData, selectedPipeline, selectedAcademy);
                }
                else if (selectedPipeline && selectedAcademy) {
                    drawFilteredDepartmentEnroll(filteredData, selectedPipeline, selectedAcademy);
                    return;
                }
                else {
                    // 其他情況 → 保持舊函式
                    drawDepartmentEnroll(filteredData);
                }
            }
            else if (xAxis === 'pipeline') {
                selectedPipeline ? drawSinglePipelineEnrollmentCharts(filteredData, selectedPipeline) : drawPipelineEnrollmentCharts(filteredData);
            }
        },
        error: function () {
            alert("gettable錯誤");
        }
    });
}


//繪製折線圖
function drewYearLine_enroll(data) {
    $('#modal_enroll').empty();
    data = data.sort((a, b) => a.school_year - b.school_year);
    let filteredData = $('#enroll').bootstrapTable('getData');

    // **固定入學管道顏色**
    const colors = {
        '繁星推薦': 'rgb(255, 99, 132)',
        '申請入學': 'rgb(255, 159, 64)',
        '分科測驗': 'rgb(75, 192, 192)'
    };

    // **固定圖例 (Legend) 順序**
    const pipelineOrder = ['繁星推薦', '申請入學', '分科測驗'];

    // **取得學年度**
    const schoolYears = [...new Set(data.map(item => item.school_year.trim()))];
    const schoolYearsWithLabel = schoolYears.map(year => year + '年'); // 在學年度後加上 "年"

    // **初始化數據結構**
    const groupedData = {};
    schoolYears.forEach(year => {
        groupedData[year] = {};
        pipelineOrder.forEach(pipeline => {
            groupedData[year][pipeline] = [];
        });
    });

    // **整理數據**
    data.forEach(item => {
        const schoolYear = item.school_year.trim();
        const pipeline = item.pipeline.trim();
        const enroll = item.enroll * 100;

        if (schoolYears.includes(schoolYear) && pipelineOrder.includes(pipeline)) {
            groupedData[schoolYear][pipeline].push(enroll);
        }
    });

    const canvasContainer = document.createElement('div');
    canvasContainer.classList.add('col-12');
    canvasContainer.innerHTML = '<canvas id="combinedChart"></canvas>';
    $('#modal_enroll').append(canvasContainer);

    // **組裝 Chart.js 數據**
    const combinedData = {
        labels: schoolYearsWithLabel,
        datasets: []
    };

    // **填充折線數據**
    pipelineOrder.forEach((pipeline) => {
        if (!Object.values(groupedData).some(yearData => yearData[pipeline].length)) return;

        const dataset = {
            label: pipeline,
            data: [],
            fill: false,
            backgroundColor: colors[pipeline],
            borderColor: colors[pipeline],
            pointBackgroundColor: colors[pipeline],
            borderWidth: 2,
            tension: 0.1
        };

        schoolYears.forEach(year => {
            const enrollments = groupedData[year][pipeline];
            const totalEnroll = enrollments.reduce((sum, value) => sum + value, 0);
            const averageEnroll = totalEnroll / enrollments.length || 0; // 避免 NaN
            dataset.data.push(averageEnroll.toFixed(2));
        });

        combinedData.datasets.push(dataset);
    });

    // **標題設定**
    let titleText = getEnrollTitle(); // **確保標題完整**

    // **繪製 Chart.js 圖表**
    const ctx = document.getElementById('combinedChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: combinedData,
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: titleText,
                    position: 'bottom',
                    font: { size: 16 },
                    padding: 20
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    
                    
                    ticks: {
                        
                        callback: function(value) {
                            return value + '%'; // **加上百分比**
                        }
                    }
                }
            }
        }
    });
}

//繪製各學院比較直方圖
function drawAcademyBarChart_enroll(data) {
    $('#modal_enroll').empty(); // Clear old charts

    const colors = {
        '繁星推薦': 'rgb(255, 99, 132)', 
        '申請入學': 'rgb(255, 159, 64)',
        '分科測驗': 'rgb(75, 192, 192)'
    };
    const colors_pipe = [
        "rgba(255, 20, 60, 0.5)",   // 猩紅
        "rgba(255, 90, 30, 0.5)",   // 紅
        "rgba(255, 140, 0, 0.5)",   // 深橙
        "rgba(255, 191, 64, 0.5)",  // 橙
        "rgba(255, 241, 86, 0.5)",  // 黃
        "rgba(255, 215, 0, 0.5)",   // 金色
        "rgba(144, 238, 144, 0.5)", // 淺綠
        "rgba(0, 204, 102, 0.5)",   // 綠
        "rgba(34, 139, 34, 0.5)",   // 森林綠
        "rgba(75, 192, 192, 0.5)",  // 青
        "rgba(30, 144, 255, 0.5)",  // 道奇藍
        "rgba(54, 162, 235, 0.5)",  // 藍
        "rgba(153, 102, 255, 0.5)", // 紫
        "rgba(102, 51, 153, 0.5)",  // 深紫
        "rgba(255, 105, 180, 0.5)", // 桃紅
    ];


    let filteredData = $('#enroll').bootstrapTable('getData');
    // 取得使用者選定的 pipeline (假設從某個下拉選單獲取)
    let selectedPipeline = $('#enroll').find('select.bootstrap-table-filter-control-pipeline').val() || '';

    // 依據是否有選定 pipeline 來決定 pipelineLabels
    const pipelineLabels = selectedPipeline ? [selectedPipeline] : Object.keys(colors);

    let school_year = Array.from(new Set(filteredData.map(e => e.school_year)));
    let selectedAcademy = Array.from(new Set(filteredData.map(e => e.academy)));

    let text = "總計(109~113學年度)-全校各學院 "+selectedPipeline+"註冊率";
    if (school_year.length === 1) {
        text = school_year[0] + "學年度 全校各學院 "+selectedPipeline+ "註冊率";
    }

    // **整理數據**
    const groupedData = {};
    const departmentCount = {}; // Track number of departments for each academy

    data.forEach(item => {
        const schoolYear = item.school_year.trim();
        const academy = item.academy.trim();
        const pipeline = item.pipeline.trim();
        const enroll = item.enroll * 100; // Convert to percentage
        const department = item.department.trim(); // Assume `department` represents the department

        if (!groupedData[schoolYear]) {
            groupedData[schoolYear] = {};
            departmentCount[schoolYear] = {};
        }
        if (!groupedData[schoolYear][academy]) {
            groupedData[schoolYear][academy] = { '繁星推薦': 0, '申請入學': 0, '分科測驗': 0 };
            departmentCount[schoolYear][academy] = new Set(); // Use Set to avoid counting duplicate departments
        }

        if (pipelineLabels.includes(pipeline)) {
            groupedData[schoolYear][academy][pipeline] += enroll;
        }

        // Record the department count for each academy
        departmentCount[schoolYear][academy].add(department);
    });

    // **Calculate average enrollment rates**
    Object.keys(groupedData).forEach(schoolYear => {
        Object.keys(groupedData[schoolYear]).forEach(academy => {
            const numDepartments = departmentCount[schoolYear][academy].size; // Get number of departments

            pipelineLabels.forEach(pipeline => {
                if (groupedData[schoolYear][academy][pipeline] === undefined) {
                    groupedData[schoolYear][academy][pipeline] = 0; // Ensure completeness
                } else if (numDepartments > 0) {
                    groupedData[schoolYear][academy][pipeline] /= numDepartments; // Calculate average
                }
            });
        });
    });

    // **Combine data across school years**
    const allAcademies = Object.keys(groupedData).flatMap(year => Object.keys(groupedData[year]));
    const combinedData = {};

    allAcademies.forEach(academy => {
        combinedData[academy] = { '繁星推薦': 0, '申請入學': 0, '分科測驗': 0 };
        let count = 0;

        Object.keys(groupedData).forEach(schoolYear => {
            if (groupedData[schoolYear][academy]) {
                pipelineLabels.forEach(pipeline => {
                    combinedData[academy][pipeline] += groupedData[schoolYear][academy][pipeline];
                });
                count++;
            }
        });

        // Calculate the average for all years
        pipelineLabels.forEach(pipeline => {
            combinedData[academy][pipeline] /= count;
        });
    });

    // **Sort academies alphabetically (or as desired)**
    const sortedAcademies = Object.keys(combinedData).sort(); // Sort academies alphabetically

    // **Prepare datasets for combined chart**
    const combinedDatasets = pipelineLabels.map(pipeline => ({
        label: pipeline,
        backgroundColor: selectedPipeline ? colors_pipe : colors[pipeline],
        data: sortedAcademies.map(academy => combinedData[academy][pipeline]),
        borderColor: selectedAcademy.length === 1
                    ? sortedAcademies.map(academy =>academy === selectedAcademy[0]
                            ? '#000000'  // Convert to rgba and set opacity to 1
                            : 'transparent'
                    )
                    : 'transparent', // Use colors[pipeline] for all if selectedAcademy has more than 1 element
        borderWidth: selectedAcademy.length === 1
                    ? sortedAcademies.map(academy =>academy === selectedAcademy[0]? 2 : 1)
                    : 1, // Thicker border for selected academy
    }));

    let maxEnroll = Math.max(...combinedDatasets.flatMap(ds => ds.data));
    let yMax = maxEnroll > 260 ? 520 : 260;

    // **Create Canvas container**
    const canvasId = `chart_combined`;
    $('#modal_enroll').append(`<canvas id="${canvasId}" style="max-width: 100%; margin-bottom: 20px;"></canvas>`);

    // **Draw the combined chart**
    const ctx = document.getElementById(canvasId).getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: sortedAcademies, // Use sorted academies
            datasets: combinedDatasets
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                title: { 
                    display: true, 
                    text: text,
                    font: { size: 16 },
                    padding: 20
                }
            },
            scales: {
                x: { stacked: false },
                y: {
                    max: yMax,
                    ticks: {
                        stepSize: 20, // Set step size for Y axis ticks
                        callback: function(value) {
                            return value + '%'; // Add % to Y axis values
                        }
                    },
                    stacked: false,
                    beginAtZero: true,
                }
            }
        }
    });

    if (school_year.length > 1) {
        // **Draw individual charts for each school year**
        Object.keys(groupedData).forEach(schoolYear => {
            const academies = Object.keys(groupedData[schoolYear]).sort(); // Sort academies for each year

            const datasets = pipelineLabels.map(pipeline => ({
                label: pipeline,
                backgroundColor: selectedPipeline ? colors_pipe : colors[pipeline],
                data: academies.map(academy => groupedData[schoolYear][academy][pipeline]),
                borderColor: selectedAcademy.length === 1
                    ? academies.map(academy =>
                        academy === selectedAcademy[0]
                            ? '#000000'  // Convert to rgba and set opacity to 1
                            : 'transparent'
                    )
                    : 'transparent', // Use colors[pipeline] for all if selectedAcademy has more than 1 element
                borderWidth: selectedAcademy.length === 1
                    ? academies.map(academy =>
                        academy === selectedAcademy[0]
                            ? 2 : 1
                    )
                    : 1, // Thicker border for selected academy
            }));

            let maxEnroll = Math.max(...datasets.flatMap(ds => ds.data));
            let yMax = maxEnroll > 260 ? 520 : 260;

            // **Create Canvas container for each year**
            const canvasId = `chart_${schoolYear}`;
            $('#modal_enroll').append(`<canvas id="${canvasId}" style="max-width: 100%; margin-bottom: 20px;"></canvas>`);

            // **Draw the chart for each year**
            const ctx = document.getElementById(canvasId).getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: academies, // Use sorted academies for each year
                    datasets: datasets
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'top' },
                        title: { 
                            display: true, 
                            text: `${schoolYear} 學年度 全校各學院 `+selectedPipeline+`註冊率`,
                            font: { size: 16 },
                            padding: 20
                        }
                    },
                    scales: {
                        x: { stacked: false },
                        y: {
                            max: yMax,
                            ticks: {
                                stepSize: 20, // Set step size for Y axis ticks
                                callback: function(value) {
                                    return value + '%'; // Add % to Y axis values
                                }
                            },
                            stacked: false,
                            beginAtZero: true,
                        }
                    }
                }
            });
        });
    }
}

function drawFilteredDepartmentEnroll(data, selectedPipeline, selectedAcademy) {
    $('#modal_enroll').empty(); // 清空舊圖表

    // **學系的顏色定義**
    const colors = [
        "rgba(255, 20, 60, 0.5)",   // 猩紅
        "rgba(255, 90, 30, 0.5)",   // 紅
        "rgba(255, 140, 0, 0.5)",   // 深橙
        "rgba(255, 191, 64, 0.5)",  // 橙
        "rgba(255, 241, 86, 0.5)",  // 黃
        "rgba(255, 215, 0, 0.5)",   // 金色
        "rgba(144, 238, 144, 0.5)", // 淺綠
        "rgba(0, 204, 102, 0.5)",   // 綠
        "rgba(34, 139, 34, 0.5)",   // 森林綠
        "rgba(75, 192, 192, 0.5)",  // 青
        "rgba(30, 144, 255, 0.5)",  // 道奇藍
        "rgba(54, 162, 235, 0.5)",  // 藍
        "rgba(153, 102, 255, 0.5)", // 紫
        "rgba(102, 51, 153, 0.5)",  // 深紫
        "rgba(255, 105, 180, 0.5)", // 桃紅
    ];

    // **取得外圍選擇的學年度、學系**
    let selectedSchoolYear = $('#enroll').find('select.bootstrap-table-filter-control-school_year').val() || '';
    let selectedDepartment = $('#enroll').find('select.bootstrap-table-filter-control-department').val() || '';

    // **判斷是否為「學年度 + 學系 + 入學管道」**
    let isDepartmentSelected = !!selectedDepartment;  // 若有選學系，則為 true

    // **整理數據**
    const groupedData = {};
    data.forEach(item => {
        const schoolYear = item.school_year.trim();
        const department = item.department.trim();
        const pipeline = item.pipeline.trim();
        const enroll = parseFloat(item.enroll) * 100; // 確保轉換為數字

        if (pipeline !== selectedPipeline) return;
        if (!groupedData[schoolYear]) {
            groupedData[schoolYear] = {};
        }
        groupedData[schoolYear][department] = enroll;
    });

    let maxEnroll = Math.max(...Object.values(groupedData).flatMap(yearData => Object.values(yearData)));
    let yMax = maxEnroll > 200 ? 400 : 200;

    // **新增總計圖表**
    if (!selectedSchoolYear) {
        drawTotalDepartmentEnroll(data, selectedPipeline, selectedDepartment);
    }

    // **繪製學年度圖表**
    Object.keys(groupedData).forEach(schoolYear => {
        let departments = Object.keys(groupedData[schoolYear]);
        let departmentEnrollments = departments.map(department => groupedData[schoolYear]?.[department] || 0);

        let canvasId = `chart_${schoolYear}`;
        $('#modal_enroll').append(`<canvas id="${canvasId}" style="max-width: 100%; margin-bottom: 20px;"></canvas>`);

        // **確保標題包含該學年度**
        let yearChartTitle = `${schoolYear}學年度 ${selectedAcademy} ${selectedDepartment} ${selectedPipeline} 註冊率`;

        let ctx = document.getElementById(canvasId).getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: departments,
                datasets: [{
                    label: `${selectedPipeline} 註冊率`,
                    backgroundColor: departments.map((_, i) => colors[i % colors.length]),
                    data: departmentEnrollments
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' },
                    title: { 
                        display: true, 
                        text: yearChartTitle,  // ✅ **這裡確保標題顯示學年度**
                        font: { size: 16 },
                        padding: 20
                    }
                },
                scales: {
                    x: { stacked: false },
                    y: {
                        max: yMax,
                        ticks: {
                            stepSize: 10,
                            callback: function(value) {
                                return value + '%';
                            }
                        },
                        stacked: false,
                        beginAtZero: true,
                    }
                }
            }
        });
    });
}

function drawFilteredDepartmentEnrollV2(data, selectedPipeline, selectedAcademy) {
    $('#modal_enroll').empty(); // 清空舊圖表

    const colors = [
        "rgba(255, 20, 60, 0.5)",   // 猩紅
        "rgba(255, 90, 30, 0.5)",   // 紅
        "rgba(255, 140, 0, 0.5)",   // 深橙
        "rgba(255, 191, 64, 0.5)",  // 橙
        "rgba(255, 241, 86, 0.5)",  // 黃
        "rgba(255, 215, 0, 0.5)",   // 金色
        "rgba(144, 238, 144, 0.5)", // 淺綠
        "rgba(0, 204, 102, 0.5)",   // 綠
        "rgba(34, 139, 34, 0.5)",   // 森林綠
        "rgba(75, 192, 192, 0.5)",  // 青
        "rgba(30, 144, 255, 0.5)",  // 道奇藍
        "rgba(54, 162, 235, 0.5)",  // 藍
        "rgba(153, 102, 255, 0.5)", // 紫
        "rgba(102, 51, 153, 0.5)",  // 深紫
        "rgba(255, 105, 180, 0.5)", // 桃紅
    ];

    let schoolYears = [...new Set(data.map(d => d.school_year.trim()))].sort();
    let departments = [...new Set(data.map(d => d.department.trim()))];

    // **🔹 排序：將含有 () 的科系名移到最右邊**
    departments.sort((a, b) => {
        const aHasParen = a.includes("(");
        const bHasParen = b.includes("(");
        return aHasParen === bHasParen ? 0 : aHasParen ? 1 : -1;
    });

    // **整理數據**
    const groupedData = {};
    schoolYears.forEach(year => {
        groupedData[year] = {};
        departments.forEach(department => {
            groupedData[year][department] = [];
        });
    });

    data.forEach(item => {
        const schoolYear = item.school_year.trim();
        const department = item.department.trim();
        const pipeline = item.pipeline.trim();
        const enroll = parseFloat(item.enroll) * 100;

        if (pipeline === selectedPipeline) {
            groupedData[schoolYear][department].push(enroll);
        }
    });

    // **計算「總計(109~113學年度)」的數據**
    const totalEnrollments = {};
    const missingNotes = {}; // 存放缺失學年度的備註

    departments.forEach(department => {
        let total = 0;
        let count = 0;
        let missingYears = [];

        schoolYears.forEach(year => {
            if (groupedData[year][department].length > 0) {
                total += groupedData[year][department].reduce((a, b) => a + b, 0) / groupedData[year][department].length;
                count++;
            } else {
                missingYears.push(year);
            }
        });

        totalEnrollments[department] = count > 0 ? total / count : 0;
        if (missingYears.length > 0) {
            missingNotes[department] = `*註：因為 ${department} 在 ${missingYears.join("、")} 學年度無資料，故此處的註冊率數據為餘下學年度做平均所得。`;
        }
    });

    // **計算 Y 軸最大值**
    let maxEnroll = Math.max(...Object.values(totalEnrollments));
    let yMax = maxEnroll > 260 ? 520 : 260;

    // **繪製第一張「總計(109~113學年度)」圖表**
    let totalCanvasId = `chart_total_${selectedAcademy}_${selectedPipeline}`;
    $('#modal_enroll').append(`<canvas id="${totalCanvasId}" style="max-width: 100%; margin-bottom: 10px;"></canvas>`);

    let ctxTotal = document.getElementById(totalCanvasId).getContext('2d');
    new Chart(ctxTotal, {
        type: 'bar',
        data: {
            labels: departments,
            datasets: [{
                label: `${selectedPipeline} 註冊率`,
                backgroundColor: departments.map((_, i) => colors[i % colors.length]),
                data: Object.values(totalEnrollments)
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                title: { 
                    display: true, 
                    text: `總計(109~113學年度) ${selectedAcademy} 各系所 ${selectedPipeline} 註冊率`, 
                    font: { size: 16 },
                    padding: 20
                }
            },
            scales: {
                y: {
                    max: yMax,
                    ticks: {
                        stepSize: 20,
                        callback: value => value + '%'
                    }
                }
            }
        }
    });

    // **顯示缺失數據的備註**
    Object.keys(missingNotes).forEach(department => {
        $('#modal_enroll').append(`<p style="text-align: center; font-size: 14px; color: gray; margin-top: -10px;">${missingNotes[department]}</p>`);
    });

    // **🔹 修正：確保學年度圖表仍然顯示**
    schoolYears.forEach(schoolYear => {
        let departmentsWithData = departments.filter(department => groupedData[schoolYear][department].length > 0);
        let departmentEnrollments = departmentsWithData.map(department => {
            let enrolls = groupedData[schoolYear][department];
            return enrolls.length ? enrolls.reduce((sum, val) => sum + val, 0) / enrolls.length : 0;
        });

        if (departmentEnrollments.length === 0) return; // 若該學年度沒有任何系所的資料，則不繪製

        let canvasId = `chart_${schoolYear}_${selectedAcademy}_${selectedPipeline}`;
        $('#modal_enroll').append(`<canvas id="${canvasId}" style="max-width: 100%; margin-bottom: 20px;"></canvas>`);

        let ctx = document.getElementById(canvasId).getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: departmentsWithData,
                datasets: [{
                    label: `${selectedPipeline} 註冊率`,
                    backgroundColor: departmentsWithData.map((_, i) => colors[i % colors.length]),
                    data: departmentEnrollments
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' },
                    title: { 
                        display: true, 
                        text: `${schoolYear}學年度 ${selectedAcademy} 各系所 ${selectedPipeline} 註冊率`, 
                        font: { size: 16 },
                        padding: 20
                    }
                },
                scales: {
                    y: {
                        max: yMax,
                        ticks: {
                            stepSize: 20,
                            callback: value => value + '%'
                        }
                    }
                }
            }
        });
    });
}

// **新增總計(109~113學年度)的函式**
function drawTotalDepartmentEnroll(data, selectedPipeline, selectedDepartment) {
    let filteredData = data.filter(d => d.pipeline.trim() === selectedPipeline);
    
    let totalEnroll = filteredData.reduce((sum, d) => sum + parseFloat(d.enroll) * 100, 0);
    let avgEnroll = totalEnroll / filteredData.length || 0;

    let canvasId = `chart_total_${selectedDepartment}`;
    $('#modal_enroll').prepend(`<canvas id="${canvasId}" style="max-width: 100%; margin-bottom: 20px;"></canvas>`);

    let ctx = document.getElementById(canvasId).getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [selectedDepartment],
            datasets: [{
                label: "註冊率%",
                data: [avgEnroll],
                backgroundColor: "rgba(255, 99, 132, 0.5)" // 固定顏色
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                title: { 
                    display: true, 
                    text: `總計(109~113學年度) ${selectedDepartment} ${selectedPipeline} 註冊率`, 
                    font: { size: 16 },
                    padding: 20
                }
            },
            scales: {
                y: {
                    max: avgEnroll > 200 ? 400 : 200,
                    ticks: {
                        stepSize: 10,
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
            }
        }
    });
}

function drawMultiAcademyDepartmentEnroll(data, selectedPipeline) {
    $('#modal_enroll').empty(); // 清空舊圖表

    // 學系顏色對應
    const colors = [
        "rgba(255, 20, 60, 0.5)",   // 猩紅
        "rgba(255, 90, 30, 0.5)",   // 紅
        "rgba(255, 140, 0, 0.5)",   // 深橙
        "rgba(255, 191, 64, 0.5)",  // 橙
        "rgba(255, 241, 86, 0.5)",  // 黃
        "rgba(255, 215, 0, 0.5)",   // 金色
        "rgba(144, 238, 144, 0.5)", // 淺綠
        "rgba(0, 204, 102, 0.5)",   // 綠
        "rgba(34, 139, 34, 0.5)",   // 森林綠
        "rgba(75, 192, 192, 0.5)",  // 青
        "rgba(30, 144, 255, 0.5)",  // 道奇藍
        "rgba(54, 162, 235, 0.5)",  // 藍
        "rgba(153, 102, 255, 0.5)", // 紫
        "rgba(102, 51, 153, 0.5)",  // 深紫
        "rgba(255, 105, 180, 0.5)", // 桃紅
    ];

    // 取得所有學年度 & 學院
    let schoolYears = [...new Set(data.map(d => d.school_year.trim()))].sort();
    let academies = [...new Set(data.map(d => d.academy.trim()))].sort();

    // 建立 (學年度, 學院) 分類
    const groupedData = {};
    schoolYears.forEach(year => {
        groupedData[year] = {};
        academies.forEach(academy => {
            groupedData[year][academy] = [];
        });
    });

    // 整理數據
    data.forEach(d => {
        let year = d.school_year.trim();
        let academy = d.academy.trim();
        let department = d.department.trim();
        let enrollRate = parseFloat(d.enroll) * 100; // 轉換為百分比

        if (!groupedData[year][academy]) return;
        groupedData[year][academy].push({ department, enrollRate });
    });

    // 為每個 (學年度+學院) 繪製圖表
    schoolYears.forEach(year => {
        academies.forEach(academy => {
            let departmentData = groupedData[year][academy];

            if (departmentData.length === 0) return; // 若該組無資料則跳過

            let departments = departmentData.map(d => d.department);
            let enrollRates = departmentData.map(d => d.enrollRate);

            let canvasId = `chart_${year}_${academy.replace(/\s+/g, '_')}`;
            $('#modal_enroll').append(`<canvas id="${canvasId}" style="max-width: 100%; margin-bottom: 20px;"></canvas>`);

            let ctx = document.getElementById(canvasId).getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: departments,
                    datasets: [{
                        label: "註冊率%",  // ✅ 這裡改成顯示「註冊率%」
                        data: enrollRates,
                        backgroundColor: departments.map((_, i) => colors[i % colors.length]), // ✅ 使用學系對應顏色
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'top' },
                        title: {
                            display: true,
                            text: `${year} 學年度 ${academy} 各系所 ${selectedPipeline} 註冊率`,
                            font: { size: 16 },
                            padding: 20
                        }
                    },
                    scales: {
                        x: { stacked: false },
                        y: {
                            beginAtZero: true,
                            max: 200, // 設定 Y 軸最大值
                            ticks: {
                                stepSize: 20,
                                callback: value => value + '%'
                            }
                        }
                    }
                }
            });
        });
    });
}

// 繪製各入學管道的註冊率
// ✅ 修正版本：drawPipelineEnrollmentCharts
function drawPipelineEnrollmentCharts(data) {
    $('#modal_enroll').empty(); // 清空舊圖表

    const pipelineLabels = ['繁星推薦', '申請入學', '分科測驗'];
    const colors = {
        '繁星推薦': 'rgb(255, 99, 132)',
        '申請入學': 'rgb(255, 159, 64)',
        '分科測驗': 'rgb(75, 192, 192)'
    };

    let selectedSchoolYear = $('#enroll').find('select.bootstrap-table-filter-control-school_year').val() || '';
    let selectedAcademy = $('#enroll').find('select.bootstrap-table-filter-control-academy').val() || '';
    let selectedDepartment = $('#enroll').find('select.bootstrap-table-filter-control-department').val() || '';
    let selectedPipeline = $('#enroll').find('select.bootstrap-table-filter-control-pipeline').val() || '';

    const schoolYearGroupedData = {};
    const enrollmentsByPipeline = { '繁星推薦': [], '申請入學': [], '分科測驗': [] };

    data.forEach(item => {
        const schoolYear = item.school_year.trim();
        const academy = item.academy.trim();
        const department = item.department.trim();
        const pipeline = item.pipeline.trim();
        const enroll = item.enroll * 100;

        if ((selectedAcademy && academy !== selectedAcademy) || 
            (selectedDepartment && department !== selectedDepartment) ||
            (selectedSchoolYear && schoolYear !== selectedSchoolYear) ||
            (selectedPipeline && pipeline !== selectedPipeline)) {
            return;
        }

        if (pipelineLabels.includes(pipeline)) {
            enrollmentsByPipeline[pipeline].push(enroll);
        }

        if (!schoolYearGroupedData[schoolYear]) {
            schoolYearGroupedData[schoolYear] = { '繁星推薦': [], '申請入學': [], '分科測驗': [] };
        }

        if (pipelineLabels.includes(pipeline)) {
            schoolYearGroupedData[schoolYear][pipeline].push(enroll);
        }
    });

    let title = getEnrollTitle();
    let targetTitle = selectedDepartment || selectedAcademy || "全校性";

    // ✅ 繪製總計圖表（109~113）
    if (!selectedSchoolYear) {
        let totalAverageEnrollments = pipelineLabels.map(pipeline => {
            const values = enrollmentsByPipeline[pipeline];
            return values.length ? (values.reduce((sum, val) => sum + val, 0) / values.length).toFixed(2) : 0;
        });

        // ✅ 僅用實際圖表的平均值決定 Y 軸範圍
        let maxDisplayValue = Math.max(...totalAverageEnrollments.map(Number));
        let yMax = maxDisplayValue > 260 ? 520 : 260;
        let stepSize = Math.ceil(yMax / 5);

        let totalCanvasId = `chart_total`;
        $('#modal_enroll').append(`<div class="col-12"><canvas id="${totalCanvasId}"></canvas></div>`);

        let totalCtx = document.getElementById(totalCanvasId).getContext('2d');
        new Chart(totalCtx, {
            type: 'bar',
            data: {
                labels: pipelineLabels,
                datasets: [{
                    label: '註冊率',
                    data: totalAverageEnrollments,
                    backgroundColor: pipelineLabels.map(pipeline => colors[pipeline])
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    title: { 
                        display: true, 
                        text: `總計(109~113學年度) - ${targetTitle} 各入學管道註冊率`, 
                        font: { size: 16 } 
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: yMax,
                        ticks: {
                            stepSize: stepSize,
                            callback: value => value + '%'
                        }
                    }
                }
            }
        });
    }

    // ✅ 各學年度變化圖
    Object.keys(schoolYearGroupedData).forEach(schoolYear => {
        let enrollments = pipelineLabels.map(pipeline => {
            const values = schoolYearGroupedData[schoolYear][pipeline];
            return values.length ? (values.reduce((sum, val) => sum + val, 0) / values.length).toFixed(2) : 0;
        });

        let maxDisplayValue = Math.max(...enrollments.map(Number));
        let yMax = maxDisplayValue > 260 ? 520 : 260;
        let stepSize = Math.ceil(yMax / 5);

        let canvasId = `chart_${schoolYear}`;
        $('#modal_enroll').append(`<div class="col-12"><canvas id="${canvasId}"></canvas></div>`);

        let ctx = document.getElementById(canvasId).getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: pipelineLabels,
                datasets: [{
                    label: '註冊率',
                    data: enrollments,
                    backgroundColor: pipelineLabels.map(pipeline => colors[pipeline])
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    title: { 
                        display: true, 
                        text: `${schoolYear}學年度 ${targetTitle} 各入學管道 註冊率`,
                        font: { size: 16 } 
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: yMax,
                        ticks: {
                            stepSize: stepSize,
                            callback: value => value + '%'
                        }
                    }
                }
            }
        });
    });
}

function drawSinglePipelineEnrollmentCharts(data, selectedPipeline) {
    $('#modal_enroll').empty(); // 清空舊圖表

    const pipelineColors = {
        '繁星推薦': ['rgb(255, 99, 132)', 'rgb(255, 130, 150)', 'rgb(255, 160, 180)', 'rgb(255, 190, 210)', 'rgb(255, 220, 230)', 'rgb(255, 240, 250)'],
        '申請入學': ['rgb(255, 159, 64)', 'rgb(255, 170, 100)', 'rgb(255, 190, 140)', 'rgb(255, 210, 180)', 'rgb(255, 230, 200)', 'rgb(255, 250, 220)'],
        '分科測驗': ['rgb(75, 192, 192)', 'rgb(90, 205, 205)', 'rgb(120, 220, 220)', 'rgb(150, 235, 235)', 'rgb(180, 250, 250)', 'rgb(210, 255, 255)']
    };

    let selectedSchoolYear = $('#enroll').find('select.bootstrap-table-filter-control-school_year').val() || '';
    let selectedAcademy = $('#enroll').find('select.bootstrap-table-filter-control-academy').val() || '';
    let selectedDepartment = $('#enroll').find('select.bootstrap-table-filter-control-department').val() || '';

    let targetTitle = selectedAcademy && selectedDepartment
        ? `${selectedAcademy} ${selectedDepartment}`
        : selectedAcademy
        ? `${selectedAcademy}`
        : selectedDepartment
        ? `${selectedDepartment}`
        : "全校性";

    let titlePrefix = selectedSchoolYear ? `${selectedSchoolYear}學年度 ` : '總計(109~113學年度) - ';

    const schoolYearGroupedData = {};
    let enrollmentsByPipeline = [];

    // 整理資料
    data.forEach(item => {
        const schoolYear = item.school_year.trim();
        const pipeline = item.pipeline.trim();
        const enroll = item.enroll * 100;

        if (pipeline === selectedPipeline) {
            enrollmentsByPipeline.push(enroll);

            if (!schoolYearGroupedData[schoolYear]) {
                schoolYearGroupedData[schoolYear] = [];
            }
            schoolYearGroupedData[schoolYear].push(enroll);
        }
    });

    let schoolYears = Object.keys(schoolYearGroupedData).sort();

    // ✅ 若有選擇學年度
    if (selectedSchoolYear) {
        let values = schoolYearGroupedData[selectedSchoolYear] || [];
        let totalEnrollment = values.length ? 
            (values.reduce((sum, val) => sum + val, 0) / values.length).toFixed(2) : 0;

        let yMax = parseFloat(totalEnrollment) > 260 ? 520 : 260;

        let canvasId = `chart_${selectedSchoolYear}_${selectedPipeline}`;
        $('#modal_enroll').append(`<div class="col-12"><canvas id="${canvasId}"></canvas></div>`);

        let ctx = document.getElementById(canvasId).getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [selectedPipeline],
                datasets: [{
                    label: selectedPipeline,
                    data: [totalEnrollment],
                    backgroundColor: pipelineColors[selectedPipeline][0]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    title: { 
                        display: true, 
                        text: `${titlePrefix}${targetTitle} ${selectedPipeline} 註冊率`, 
                        font: { size: 16 } 
                    }
                },
                scales: {                     
                    y: {
                        beginAtZero: true,
                        max: yMax,
                        ticks: {
                            stepSize: 10,
                            callback: value => value + '%'
                        }
                    }
                }
            }
        });
        return;
    }

    // ✅ 無選學年度 → 總計圖
    let totalAverageEnrollment = enrollmentsByPipeline.length 
        ? (enrollmentsByPipeline.reduce((sum, val) => sum + val, 0) / enrollmentsByPipeline.length).toFixed(2) 
        : 0;

    let yMax_total = parseFloat(totalAverageEnrollment) > 260 ? 520 : 260;

    let totalCanvasId = `chart_total_${selectedPipeline}`;
    $('#modal_enroll').append(`<div class="col-12"><canvas id="${totalCanvasId}"></canvas></div>`);

    let totalCtx = document.getElementById(totalCanvasId).getContext('2d');
    new Chart(totalCtx, {
        type: 'bar',
        data: {
            labels: [selectedPipeline],
            datasets: [{
                label: selectedPipeline,
                data: [totalAverageEnrollment],
                backgroundColor: pipelineColors[selectedPipeline][0]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: { 
                    display: true, 
                    text: `總計(109~113學年度) ${targetTitle} ${selectedPipeline} 註冊率`, 
                    font: { size: 16 } 
                }
            },
            scales: {                     
                y: {
                    beginAtZero: true,
                    max: yMax_total,
                    ticks: {
                        stepSize: 10,
                        callback: value => value + '%'
                    }
                }
            }
        }
    });

    // ✅ 歷年變化圖
    let enrollments = schoolYears.map(year => {
        let values = schoolYearGroupedData[year];
        return values.length ? (values.reduce((sum, val) => sum + val, 0) / values.length).toFixed(2) : 0;
    });

    let yMax_gradient = Math.max(...enrollments.map(Number)) > 260 ? 520 : 260;

    let gradientCanvasId = `chart_gradient_${selectedPipeline}`;
    $('#modal_enroll').append(`<div class="col-12"><canvas id="${gradientCanvasId}"></canvas></div>`);

    let gradientCtx = document.getElementById(gradientCanvasId).getContext('2d');
    new Chart(gradientCtx, {
        type: 'bar',
        data: {
            labels: [selectedPipeline],
            datasets: schoolYears.map((year, index) => ({
                label: `${year} 學年度`,
                data: [enrollments[index]],
                backgroundColor: pipelineColors[selectedPipeline][index % pipelineColors[selectedPipeline].length]
            }))
        },
        options: {
            responsive: true,
            plugins: {
                title: { 
                    display: true, 
                    text: `${targetTitle} 歷年 ${selectedPipeline} 註冊率`, 
                    font: { size: 16 } 
                },
                legend: { 
                    display: true,
                    labels: {
                        generateLabels: (chart) => schoolYears.map((year, index) => ({
                            text: `${year} 學年度`,
                            fillStyle: pipelineColors[selectedPipeline][index % pipelineColors[selectedPipeline].length]
                        }))
                    }
                }
            },
            scales: { 
                y: {
                    beginAtZero: true,
                    max: yMax_gradient,
                    ticks: {
                        stepSize: 10,
                        callback: value => value + '%'
                    }
                }
            }
        }
    });
}

//繪製各系所比較註冊率
function drawDepartmentEnroll(data) {
    $('#modal_enroll').empty(); // 清空舊圖表

    // 預設 pipeline 顏色對應
    const colors = {
        '繁星推薦': 'rgb(255, 99, 132)',
        '申請入學': 'rgb(255, 159, 64)',
        '分科測驗': 'rgb(75, 192, 192)'
    };

    const colors_pipe = [
        "rgba(255, 20, 60, 0.5)",   // 猩紅
        "rgba(255, 90, 30, 0.5)",   // 紅
        "rgba(255, 140, 0, 0.5)",   // 深橙
        "rgba(255, 191, 64, 0.5)",  // 橙
        "rgba(255, 241, 86, 0.5)",  // 黃
        "rgba(255, 215, 0, 0.5)",   // 金色
        "rgba(144, 238, 144, 0.5)", // 淺綠
        "rgba(0, 204, 102, 0.5)",   // 綠
        "rgba(34, 139, 34, 0.5)",   // 森林綠
        "rgba(75, 192, 192, 0.5)",  // 青
        "rgba(30, 144, 255, 0.5)",  // 道奇藍
        "rgba(54, 162, 235, 0.5)",  // 藍
        "rgba(153, 102, 255, 0.5)", // 紫
        "rgba(102, 51, 153, 0.5)",  // 深紫
        "rgba(255, 105, 180, 0.5)", // 桃紅
    ];


    let filteredData = $('#enroll').bootstrapTable('getData');
    // 取得使用者選定的 pipeline (假設從某個下拉選單獲取)
    let selectedPipeline = $('#enroll').find('select.bootstrap-table-filter-control-pipeline').val() || '';

    // 依據是否有選定 pipeline 來決定 pipelineLabels
    const pipelineLabels = selectedPipeline ? [selectedPipeline] : Object.keys(colors);

    // console.log("使用的 pipelineLabels：", pipelineLabels);

    let school_years = Array.from(new Set(data.map(e => e.school_year))).sort(); // 排序學年度
    let academy = Array.from(new Set(data.map(e => e.academy))).sort();
    let departments = Array.from(new Set(data.map(e => e.department))).sort();

    // 根據X軸選擇生成不同的圖表
    schoolYear_selected = Array.from(new Set(filteredData.map(e => e.school_year)));

    let text = "各學院系所註冊率比較圖";
    if (academy.length === 1) {
        text = academy[0] + ' 各系所'+selectedPipeline+'註冊率';
    }

    // **整理數據**
    const groupedData = {};

    data.forEach(item => {
        const schoolYear = item.school_year.trim();
        const academy = item.academy.trim();
        const pipeline = item.pipeline.trim();
        const enroll = item.enroll * 100; // 轉換為百分比
        const department = item.department.trim();

        if (!groupedData[schoolYear]) {
            groupedData[schoolYear] = {};
        }
        if (!groupedData[schoolYear][academy]) {
            groupedData[schoolYear][academy] = {};
        }
        if (!groupedData[schoolYear][academy][department]) {
            groupedData[schoolYear][academy][department] = { '繁星推薦': 0, '申請入學': 0, '分科測驗': 0 };
        }

        if (pipelineLabels.includes(pipeline)) {
            groupedData[schoolYear][academy][department][pipeline] = enroll;
        }
    });


    //表格
    // var dep = [...new Set(departments.map(str => str.trim()))];
    // pipelineLabels.forEach((pipe, pipeIndex) => {
    //     var dataTable = data.filter(item => item.pipeline == pipe);
    //     console.log(`===${pipe}===`);
    //     console.log(["註冊率(%)"].concat(school_years).join('\t'));
    //     dep.forEach((department, index) => {
    //         var row = [department];
    //         var dataTable_dep = dataTable.filter(item => item.department.trim() == department);
    //         school_years.forEach((year, indexY) => {
    //             var dataTable_dep_y = dataTable_dep.filter(item => item.school_year == year);
    //             var value = dataTable_dep_y[0]?.enroll ? dataTable_dep_y[0].enroll * 100 : "無資料";
    //             if (value != "無資料"){
    //                 row.push(formatToThreeDecimalPlaces(value));
    //             }else{
    //                 row.push(value);
    //             }
                
    //         })
    //         console.log(row.join('\t'));
    //     });
        
    // });
    

    let $table = $('#enroll');
    let department_selected = $table.find('select.bootstrap-table-filter-control-department').val();
    let xAxis = $('#xAxisSelect_enroll').val();

    // **標準化系所排序**
    const sortDepartments = (departments) => {
        let departmentsWithoutParentheses = departments.filter(department => !department.includes('('));
        let departmentsWithParentheses = departments.filter(department => department.includes('('));

        // 排序系所
        departmentsWithoutParentheses.sort();
        departmentsWithParentheses.sort();

        // 合併系所，將包含括號的系所放到後面
        return [...departmentsWithoutParentheses, ...departmentsWithParentheses];
    };
    // 如果只有選擇一個系所，繪製合併年度的圖表
    if ((department_selected && department_selected !== '') && academy.length === 1 && xAxis === 'department' && school_years.length > 1) {
        // 計算109-112年度某系的平均註冊率
        const averageEnroll = pipelineLabels.map(pipeline => {
            const pipelineEnrollRates = school_years.map(year => {
                let enrollRate = groupedData[year][academy[0]]?.[department_selected]?.[pipeline] || 0;
                return enrollRate;
            });
            const average = pipelineEnrollRates.reduce((acc, rate) => acc + rate, 0) / pipelineEnrollRates.length;
            return average;
        });

        // 新增合併年度圖表
        const canvasId = `chart_combined_${department_selected}`;
        $('#modal_enroll').append(`<canvas id="${canvasId}" style="max-width: 100%; margin-bottom: 20px;"></canvas>`);

        let maxEnroll = Math.max(...averageEnroll.flatMap(ds => ds.data));
        let yMax = maxEnroll > 260 ? 520 : 260;

        const ctx = document.getElementById(canvasId).getContext('2d');

        // 將每個 pipeline 建立為一個 dataset
        const datasets = pipelineLabels.map((pipeline, index) => ({
            label: pipeline,
            data: [averageEnroll[index]],  // 這邊是單一資料點，因為 X 軸只有一項（各 pipeline）
            backgroundColor: colors[pipeline],
            borderColor: colors[pipeline],
            borderWidth: 1
        }));


        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [department_selected],  // X 軸只有一欄：該系所
                datasets: datasets
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: {
                                weight: 'normal'
                            }
                        }
                    },
                    title: {
                        display: true,
                        text: '總計(109~113年度) ' + `${department_selected}` + selectedPipeline + `註冊率`,
                        font: { size: 16 },
                        padding: 20
                    }
                },
                scales: {
                    x: { stacked: false },
                    y: {
                        max: yMax,
                        ticks: {
                            stepSize: 10,
                            callback: function (value) {
                                return value + '%';
                            }
                        },
                        beginAtZero: true
                    }
                }
            }
        });

    }

    // **新增合併所有系所年度平均註冊率圖表 (當只有一個院，很多系時)**
    if(schoolYear_selected.length > 1 && ((academy.length===1 && xAxis === 'department' && !(department_selected && department_selected !== '')) || (department_selected && department_selected !== '' && xAxis === 'academy'))){
    
        let sortDepartment = [...new Set(sortDepartments(departments))];

        // 儲存各系所的總註冊率與有效的年度數量
        const departmentEnrollMap = new Map();

        school_years.forEach(year => {
            if (!groupedData[year]) return;
            Object.keys(groupedData[year][academy[0]] || {}).forEach(department => {
                if (!departmentEnrollMap.has(department)) {
                    departmentEnrollMap.set(department, {
                        totalEnrollRates: Array(pipelineLabels.length).fill(0),
                        count: Array(pipelineLabels.length).fill(0) // 記錄有資料的年度數
                    });
                }

                const enrollData = departmentEnrollMap.get(department);
                pipelineLabels.forEach((pipeline, index) => {
                    let rate = groupedData[year][academy[0]][department][pipeline];
                    if (rate !== undefined) { // 確保該年度該入學方式有資料才計算
                        enrollData.totalEnrollRates[index] += rate;
                        enrollData.count[index] += 1;
                    }
                });
            });
        });

        // 計算平均值，確保只用有資料的年度去平均
        const averageEnrollPerDepartment = Array.from(departmentEnrollMap.entries()).map(([department, enrollData]) => ({
            department,
            averageEnroll: enrollData.totalEnrollRates.map((total, index) => enrollData.count[index] > 0 ? total / enrollData.count[index] : 0) // 只用有資料的年度來平均
        }));

        // 🔥 確保系所排序一致，依據 sortDepartment 的順序來排序
        averageEnrollPerDepartment.sort((a, b) => {
            return sortDepartment.indexOf(a.department) - sortDepartment.indexOf(b.department);
        });

        let maxEnroll = Math.max(...averageEnrollPerDepartment.flatMap(ds => ds.averageEnroll));
        let yMax = maxEnroll > 260 ? 520 : 260;

        // 新增合併各系所年度平均註冊率圖表
        const canvasId = `chart_combined_average_departments`;
        $('#modal_enroll').append(`<canvas id="${canvasId}" style="max-width: 100%; margin-bottom: 20px;"></canvas>`);

        const ctx = document.getElementById(canvasId).getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: averageEnrollPerDepartment.map(item => item.department), // X 軸：系所名稱（已排序）
                datasets: pipelineLabels.map((pipeline, index) => ({
                    label: pipeline,
                    backgroundColor: selectedPipeline ? colors_pipe : colors[pipeline], // 設定不同入學方式的顏色
                    data: averageEnrollPerDepartment.map(item => item.averageEnroll[index]), // Y 軸：對應入學方式的平均註冊率
                    borderColor: (department_selected && xAxis === 'academy')
                        ? averageEnrollPerDepartment.map(item => item.department === department_selected
                            ? '#000000'  // 黑色邊框強調選擇的系所
                            : 'transparent'
                        )
                        : 'transparent', 

                    borderWidth: (department_selected && xAxis === 'academy')
                        ? averageEnrollPerDepartment.map(item => item.department === department_selected ? 2 : 1)
                        : 1, // 被選擇的系所加粗邊框

                }))
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: {
                                weight: 'normal'
                            }
                        }
                    },
                    title: {
                        display: true,
                        text: `總計(109~113年度)-`+academy[0]+' 各系所'+ selectedPipeline +'註冊率',
                        font: { size: 16 },
                        padding: 20
                    }
                },
                scales: {
                    x: {
                        stacked: false, // X 軸不堆疊
                    },
                    y: {
                        max: yMax,
                        ticks: {
                            stepSize: 10,
                            callback: function (value) {
                                return value + '%'; // 顯示百分比
                            }
                        },
                        stacked: false, // Y 軸不堆疊
                        beginAtZero: true, // 從零開始
                    }
                }
            }
        });

    }


    // **為每個學年度繪製圖表**
    school_years.forEach(schoolYear => {
        Object.keys(groupedData[schoolYear]).forEach(academy => {
            let departments = Object.keys(groupedData[schoolYear][academy]);

            // **標準化排序**
            departments = sortDepartments(departments);

            // **準備 Chart.js 的數據格式**
            const datasets = pipelineLabels.map(pipeline => ({
                label: pipeline,
                backgroundColor: selectedPipeline ? colors_pipe : colors[pipeline],
                data: departments.map(department => groupedData[schoolYear][academy][department][pipeline]),
                borderColor: (department_selected && xAxis === 'academy')
                    ? departments.map(department => department === department_selected
                        ? '#000000'  // Convert to rgba and set opacity to 1
                        : 'transparent'
                    )
                    : 'transparent', // Use colors[pipeline] for all if selectedAcademy has more than 1 element
                borderWidth: (department_selected && xAxis === 'academy')
                    ? departments.map(department => department === department_selected ? 2 : 1)
                    : 1, // Thicker border for selected academy
            }));

            let maxEnroll = Math.max(...datasets.flatMap(ds => ds.data));
            let yMax = maxEnroll > 260 ? 520 : 260;

            // **建立 Canvas 容器**
            const canvasId = `chart_${schoolYear}_${academy}`;
            $('#modal_enroll').append(`<canvas id="${canvasId}" style="max-width: 100%; margin-bottom: 20px;"></canvas>`);

            // **繪製圖表**
            const ctx = document.getElementById(canvasId).getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: departments,
                    datasets: datasets
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                font: {
                                    weight: 'normal'  // This makes the legend text normal (not bold)
                                }
                            }
                        },
                        title: {
                            display: true,
                            text: (department_selected && department_selected !== '') ?
                                ((xAxis === 'academy') ? `${schoolYear} 學年度 ` + text : `${schoolYear} 學年度 ` + department_selected +selectedPipeline+ ' 註冊率') :
                                `${schoolYear} 學年度 ${academy} 各系所`+selectedPipeline+`註冊率`,
                            font: { size: 16 },
                            padding: 20
                        }
                    },
                    scales: {
                        x: { stacked: false },
                        y: {
                            max: yMax,
                            ticks: {
                                stepSize: 20, // 設定 Y 軸刻度間距
                                callback: function (value) {
                                    return value + '%'; // 在 y 軸數值後加上 %
                                }
                            },
                            stacked: false,
                            beginAtZero: true,
                        }
                    }
                }
            });
        });
    });
}

function drawSingleYearEnrollmentBarChart(data) {
    $('#modal_enroll').empty(); // 清空舊圖表

    // **取得外部篩選條件**
    let selectedSchoolYear = $('#enroll').find('select.bootstrap-table-filter-control-school_year').val() || '';
    let selectedAcademy = $('#enroll').find('select.bootstrap-table-filter-control-academy').val() || '';
    let selectedDepartment = $('#enroll').find('select.bootstrap-table-filter-control-department').val() || '';
    let selectedPipeline = $('#enroll').find('select.bootstrap-table-filter-control-pipeline').val() || '';

    if (!selectedSchoolYear || !selectedPipeline) {
        console.warn("❌ 需要選擇學年度 & 入學管道");
        return;
    }

    // **過濾數據**
    let filteredData = data.filter(item =>
        item.school_year.trim() === selectedSchoolYear &&
        item.pipeline.trim() === selectedPipeline &&
        (selectedAcademy ? item.academy.trim() === selectedAcademy : true) &&
        (selectedDepartment ? item.department.trim() === selectedDepartment : true)
    );

    if (filteredData.length === 0) {
        console.warn("❌ 無數據符合條件");
        return;
    }

    // **計算該條件下的平均註冊率**
    let totalEnroll = filteredData.reduce((sum, item) => sum + (parseFloat(item.enroll) * 100), 0);
    let avgEnroll = totalEnroll / filteredData.length;

    // **計算 Y 軸最大值 (260% 或 520%) & 自動計算適當的刻度間距**
    let yMax = avgEnroll > 260 ? 520 : 260;
    let stepSize = yMax / 5; // ✅ **刻度間距為最大值的 1/5**

    // **標題設定**
    let title = `${selectedSchoolYear}學年度 `;
    if (selectedAcademy) {
        title += `${selectedAcademy} `;
    } else if (!selectedAcademy && !selectedDepartment) {
        title += `全校性 `; // **如果沒有選擇學院或學系，則顯示「全校性」**
    }
    if (selectedDepartment) title += `${selectedDepartment} `;
    title += `${selectedPipeline} 註冊率`;

    // **確保 X 軸顯示完整學年度**
    let schoolYearLabel = `${selectedSchoolYear}學年度`;

    // **繪製柱狀圖**
    let canvasId = `chart_${selectedSchoolYear}_${selectedPipeline}`;
    $('#modal_enroll').append(`<canvas id="${canvasId}" style="max-width: 100%; margin-bottom: 20px;"></canvas>`);

    let ctx = document.getElementById(canvasId).getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [selectedPipeline],  // ✅ X 軸應該顯示 **入學管道**
            datasets: [{
                label: "註冊率 (%)",
                data: [avgEnroll],
                backgroundColor: {
                    '繁星推薦': 'rgb(255, 99, 132)',
                    '申請入學': 'rgb(255, 159, 64)',
                    '分科測驗': 'rgb(75, 192, 192)'
                }[selectedPipeline] || 'rgb(54, 162, 235)'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: title,
                    font: { size: 16 }
                },
                legend: { display: true }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: yMax,
                    ticks: {
                        stepSize: stepSize, // ✅ **動態計算間距**
                        callback: function(value) {
                            return value + '%';  // **加上百分比符號**
                        }
                    }
                }
            }
        }
    });
}

function drawGroupedByYearAndAcademyForPipelineOnly(data, selectedPipeline) {
    $('#modal_enroll').empty();

    const colors = [
        "rgba(255, 20, 60, 0.5)", "rgba(255, 90, 30, 0.5)", "rgba(255, 140, 0, 0.5)", "rgba(255, 191, 64, 0.5)",
        "rgba(255, 241, 86, 0.5)", "rgba(255, 215, 0, 0.5)", "rgba(144, 238, 144, 0.5)", "rgba(0, 204, 102, 0.5)",
        "rgba(34, 139, 34, 0.5)", "rgba(75, 192, 192, 0.5)", "rgba(30, 144, 255, 0.5)", "rgba(54, 162, 235, 0.5)",
        "rgba(153, 102, 255, 0.5)", "rgba(102, 51, 153, 0.5)", "rgba(255, 105, 180, 0.5)"
    ];

    // Group data by year -> academy -> departments
    const grouped = {};

    data.forEach(item => {
        if (item.pipeline.trim() !== selectedPipeline) return;

        const year = item.school_year.trim();
        const academy = item.academy.trim();
        const dept = item.department.trim();
        const enroll = parseFloat(item.enroll) * 100;

        if (!grouped[year]) grouped[year] = {};
        if (!grouped[year][academy]) grouped[year][academy] = {};
        if (!grouped[year][academy][dept]) grouped[year][academy][dept] = [];

        grouped[year][academy][dept].push(enroll);
    });

    // Draw chart for each year+academy
    Object.keys(grouped).sort().forEach(year => {
        Object.keys(grouped[year]).sort().forEach(academy => {
            const departments = Object.keys(grouped[year][academy]);

            // ✅ 排序：普通系所 → 含括號系所
            const normalDepts = departments.filter(d => !d.includes('(')).sort();
            const specialDepts = departments.filter(d => d.includes('(')).sort();
            const sortedDepts = [...normalDepts, ...specialDepts];

            const avgEnroll = sortedDepts.map(d => {
                const arr = grouped[year][academy][d];
                return arr.length ? (arr.reduce((a, b) => a + b, 0) / arr.length).toFixed(2) : 0;
            });

            const maxY = Math.max(...avgEnroll.map(Number)) > 260 ? 520 : 260;

            const canvasId = `chart_${year}_${academy.replace(/\s/g, '')}`;
            $('#modal_enroll').append(`<canvas id="${canvasId}" style="max-width:100%;margin-bottom:30px;"></canvas>`);

            const ctx = document.getElementById(canvasId).getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: sortedDepts,
                    datasets: [{
                        label: `${selectedPipeline} 註冊率`,
                        data: avgEnroll,
                        backgroundColor: sortedDepts.map((_, i) => colors[i % colors.length])
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'top' },
                        title: {
                            display: true,
                            text: `${year}學年度 ${academy}各系所 ${selectedPipeline} 註冊率`,
                            font: { size: 16 },
                            padding: 20
                        }
                    },
                    scales: {
                        y: {
                            max: maxY,
                            beginAtZero: true,
                            ticks: {
                                stepSize: 20,
                                callback: v => v + '%'
                            }
                        }
                    }
                }
            });
        });
    });
}


function getEnrollTitle() {
    let $table = $('#enroll');
    let filter = {
        school_year: $table.find('select.bootstrap-table-filter-control-school_year').val() || '',
        academy: $table.find('select.bootstrap-table-filter-control-academy').val() || '',
        department: $table.find('select.bootstrap-table-filter-control-department').val() || '',
    };
    let pipeline = $table.find('select.bootstrap-table-filter-control-pipeline').val();
    let title = "";

    if (!filter.school_year && !filter.academy && !filter.department && !pipeline) {
        title = "全校性";
    } else if (filter.school_year) {
        title += `${filter.school_year}學年度 `;
        if (filter.academy) title += `${filter.academy} `;
        if (filter.department) title += `${filter.department} `;
        if (pipeline) title += `${pipeline} `;
        if (!filter.academy && !filter.department && !pipeline) title += `全校性 `;
    } else if (filter.academy) {
        title += `${filter.academy} `;
        if (filter.department) title += `${filter.department} `;
        if (pipeline) title += `${pipeline} `;
        title += `各學年度 `;
    } else if (filter.department) {
        title += `${filter.department} `;
        if (pipeline) title += `${pipeline} `;
        title += `各學年度 `;
    } else if (pipeline) {
        title += `全校性 ${pipeline} 各學年度 `;
    }
    
    return title + '註冊率';
}

// 修改事件監聽器，移除標題更新部分
$(document).ready(function() {
    $('#xAxisSelect_enroll').change(function() {
        enroll();
    });
});

// 在打開模態框時更新標題
$('#modal_enroll').on('show.bs.modal', function() {
    $('#enroll_Label').text(getEnrollTitle());
});

</script>