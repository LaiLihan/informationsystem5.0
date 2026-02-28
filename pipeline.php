<div class="mt-3 font-weight-bold">
    <p style="font-size: 30px;">全校新生在校平均成績</p>
</div>
<!-- 工具列，包含按鈕 -->
<div id="tableToolbarPIP" class="d-flex">
    <button type="button" onclick="graph()" class="btn btn-info custom-btn" data-bs-toggle="modal" data-bs-target="#departmentSituation">
        產生OLAP圖表
    </button>
    &nbsp;
    &nbsp;
    <button type="button" class="btn btn-info custom-btn-example" data-bs-toggle="modal" data-bs-target="#pipeline_example">
        <i class="bi bi-info-circle"></i>&nbsp範例
    </button>
</div>
<table id="table4" class="table" 
        data-toolbar="#tableToolbarPIP"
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
            <th data-field="school_year" data-filter-control="select" data-sortable="true">學年度</th>
            <th data-field="semester" data-filter-control="select" data-sortable="true">學期</th>
            <th data-field="academy" data-filter-control="select" data-sortable="true">學院名</th>
            <th data-field="department" data-filter-control="select" data-sortable="true">系所名</th>
            <th data-field="pipeline" data-filter-control="select">入學管道</th>
            <th data-field="greaterthan90">90~100分</th>
            <th data-field="greaterthan80">80~89分</th>
            <th data-field="greaterthan70">70~79分</th>
            <th data-field="greaterthan60">60~69分</th>
            <th data-field="under60">0~59分</th>
        </tr>
    </thead>
</table>

<!-- 各系各院圖表 Modal -->
<div class="modal fade" id="departmentSituation" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content atab" style="overflow-y: auto;">
            <div class="modal-header">
                <h5 class="modal-title" id="titlepop">全校成績狀況</h5>
                <button type="button" class="btn-close bc cbtn" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="form-group mb-3">
                    <label for="xaxisSelect">交叉分析篩選：</label>
                    <select id="xaxisSelect" class="form-control">
                        <option value="year">學年度</option>
                        <option value="academy">學院</option>
                        <option value="department">系所</option>
                        <option value="pipeline">入學管道</option>
                    </select>
                </div>
                <div class="row" id="departChartContainer"></div>
            </div> 
            <div class="modal-footer d-flex justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">關閉</button>
            </div>
        </div>
    </div>
</div>

<!-- example展示 -->
<div class="modal fade" id="pipeline_example" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg"> <!-- 將 modal-dialog 的 class 修改為 modal-lg -->
        <div class="modal-content atab" style="overflow-y: auto;">
            <div class="modal-header">
                <h5 class="modal-title">【OLAP 使用範例】</h5>
                <button type="button" class="btn-close bc cbtn" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 class="mb-4 text-center">OLAP（Online analytical processing, 線上分析處理）說明</h4>
                <h6 class="mb-4 mx-2" style="line-height: 1.8;">使用者可以先篩選想看的條件（Z軸），再進一步挑選要比較的類型 (X軸)，產生註冊率 (Y軸) 分析圖。</h6>
                <img src="pics/example/OLAP_table1.png" alt="範例圖表" class="img-fluid mb-4 w-100">
                <div class="mb-3 accordion" id="accordionExample">
                    <!-- 第一項 -->
                    <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                        範例一：分析單一年度單一學系各入學管道新生在校平均成績
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <h6 class="mb-3">案例：「113」學年度「統計資訊學系」各入學管道新生在校平均成績<br>
                            分析意義：「比較113學年度統計資訊系各入學管道的新生在校平均成績情況」<br>
                            ．Z軸：學年度 = 113 、學系 = 統計資訊學系<br>
                            ．X軸：入學管道<br>
                            ．Y軸：新生在校平均成績各級距比例</h6>
                            <p>以下是操作示範影片：</p>
                            <video id="video" controls style="width:100%">
                                <source src="upload/teaching/在校成績範例一影片.mp4" type="video/mp4">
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
                         範例二：分析單一年度指定學院各系所申請入學新生在校平均成績
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <h6 class="mb-3">案例：「113」學年度「管理學院」各系所「申請入學」新生在校平均成績<br>
                            分析意義：「比較113學年度管理學院5系申請入學管道的新生在校平均成績情況」<br>
                            ．Z軸：學年度 = 113 、學院 = 管理學院、入學管道 = 申請入學<br>
                            ．X軸：系所<br>
                            ．Y軸：新生在校平均成績各級距比例</h6>
                            <p>以下是操作示範影片：</p>
                            <video id="video" controls style="width:100%">
                                <source src="upload/teaching/在校成績範例二影片.mp4" type="video/mp4">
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


<style>
    
.chart-divider {
    border: none;
    height: 1px;
    background-color: #6c757d;
    margin-top: 3rem;
    margin-bottom: 3rem;
}
.chart-title {
    margin-top: 0.5rem !important;
    margin-bottom: 0;
    font-size: 1rem;
}
</style>

<script>
// API Token 驗證
const API_TOKEN = 'your_secure_token_123';

$.ajaxSetup({
    headers: {
        'Authorization': 'Bearer ' + API_TOKEN
    }
});
// 使用立即執行函數封裝所有代碼，避免全局變量污染
(function() {
    // 儲存圖表實例
    const chartInstances = {
        school: null,
        department: {}
    };

    // 初始化：以 table4 並從 php/pipeline.php 取得資料
    function initialize() {
        let $table = $('#table4');
        $.ajax({
            url: 'php/pipeline.php',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                $table.bootstrapTable({ data: data });
            },
            error: function(error) {
                console.error('Error:', error);
            }
        });
        $('#xaxisSelect').on('change', function() {
            graph();
        });
    }

    // 取得篩選後資料（以 table4 為依據）
    function getFilterData() {
        let $table = $('#table4');
        let data = $table.bootstrapTable('getData');
        let schoolYear = $table.find('select.bootstrap-table-filter-control-school_year').val();
        let semester = $table.find('select.bootstrap-table-filter-control-semester').val();
        let academy = $table.find('select.bootstrap-table-filter-control-academy').val();
        let department = $table.find('select.bootstrap-table-filter-control-department').val();
        let pipeline = $table.find('select.bootstrap-table-filter-control-pipeline').val();
        return data.filter(item => {
            let match = true;
            if (schoolYear && schoolYear !== '') {
                match = match && item.school_year === schoolYear;
            }
            if (semester && semester !== '') {
                match = match && item.semester === semester;
            }
            if (academy && academy !== '') {
                match = match && item.academy === academy;
            }
            if (department && department !== '') {
                match = match && item.department === department;
            }
            if (pipeline && pipeline !== '') {
                match = match && item.pipeline === pipeline;
            }
            return match;
        });
    }

    // 全校性圖表：以學年度統計分數區間百分比
    function allgraph() {
        $.ajax({
            url: 'php/pipeline.php',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                data.sort((a, b) => b.school_year - a.school_year);
                const schoolYears = [...new Set(data.map(item => item.school_year))].sort((a, b) => a - b);
                const processedData = schoolYears.map(year => {
                    const yearData = data.filter(item => item.school_year === year);
                    let total90 = 0, total80 = 0, total70 = 0, total60 = 0, totalUnder = 0;
                    yearData.forEach(item => {
                        total90 += parseInt(item.greaterthan90) || 0;
                        total80 += parseInt(item.greaterthan80) || 0;
                        total70 += parseInt(item.greaterthan70) || 0;
                        total60 += parseInt(item.greaterthan60) || 0;
                        totalUnder += parseInt(item.under60) || 0;
                    });
                    const total = total90 + total80 + total70 + total60 + totalUnder;
                    return {
                        year: year,
                        rate90: total > 0 ? (total90 / total * 100).toFixed(2) : 0,
                        rate80: total > 0 ? (total80 / total * 100).toFixed(2) : 0,
                        rate70: total > 0 ? (total70 / total * 100).toFixed(2) : 0,
                        rate60: total > 0 ? (total60 / total * 100).toFixed(2) : 0,
                        rateUnder: total > 0 ? (totalUnder / total * 100).toFixed(2) : 0,
                        count90: total90,
                        count80: total80,
                        count70: total70,
                        count60: total60,
                        countUnder: totalUnder
                    };
                });
                $('#schoolChartContainer').html(`
                    <div style="height: 400px;">
                        <canvas id="schoolChart"></canvas>
                    </div>
                    <h6 class="text-center chart-title">歷年全校分數區間比率(%)</h6>
                `);
                const ctx = document.getElementById('schoolChart').getContext('2d');
                if (chartInstances.school) {
                    chartInstances.school.destroy();
                }
                chartInstances.school = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: schoolYears.map(year => year + '學年度'),
                        datasets: [
                            {
                                label: '90~100分',
                                data: processedData.map(d => d.rate90),
                                backgroundColor: 'rgba(75, 192, 192, 0.8)',
                                stack: 'Stack 0'
                            },
                            {
                                label: '80~89分',
                                data: processedData.map(d => d.rate80),
                                backgroundColor: 'rgba(255, 99, 132, 0.8)',
                                stack: 'Stack 0'
                            },
                            {
                                label: '70~79分',
                                data: processedData.map(d => d.rate70),
                                backgroundColor: 'rgba(255, 205, 86, 0.8)',
                                stack: 'Stack 0'
                            },
                            {
                                label: '60~69分',
                                data: processedData.map(d => d.rate60),
                                backgroundColor: 'rgba(54, 162, 235, 0.8)',
                                stack: 'Stack 0'
                            },
                            {
                                label: '0~59分',
                                data: processedData.map(d => d.rateUnder),
                                backgroundColor: 'rgba(201, 203, 207, 0.8)',
                                stack: 'Stack 0'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: { stacked: true },
                            y: {
                                stacked: true,
                                beginAtZero: true,
                                max: 100,
                                ticks: { callback: value => value + '%' }
                            }
                        },
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const label = context.dataset.label;
                                        let actualValue;
                                        const yearData = processedData[context.dataIndex];
                                        switch(label) {
                                            case '90~100分':
                                                actualValue = yearData.count90;
                                                break;
                                            case '80~89分':
                                                actualValue = yearData.count80;
                                                break;
                                            case '70~79分':
                                                actualValue = yearData.count70;
                                                break;
                                            case '60~69分':
                                                actualValue = yearData.count60;
                                                break;
                                            case '0~59分':
                                                actualValue = yearData.countUnder;
                                                break;
                                        }
                                        const percentage = parseFloat(context.raw).toFixed(2);
                                        return `${label}: ${actualValue}人 (${percentage}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
    }

    // 產生各條件圖表（邏輯依據第一份程式碼，僅改成分數區間）
    function graph() {
        let xAxis = $('#xaxisSelect').val();
        let filteredData = getFilterData();
        $('#departChartContainer').empty();
        Object.values(chartInstances.department).forEach(chart => chart.destroy());
        chartInstances.department = {};
        const selectedYear = $('#table4').find('select.bootstrap-table-filter-control-school_year').val();
        const selectedAcademy = $('#table4').find('select.bootstrap-table-filter-control-academy').val();
        const selectedDepartment = $('#table4').find('select.bootstrap-table-filter-control-department').val();
        const selectedPipeline = $('#table4').find('select.bootstrap-table-filter-control-pipeline').val();

        // Case 1: 都不選 + X軸：學年度
        if (!selectedYear && !selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'year') {
            // 1. 全校整體圖
            createChartSection('歷年全校成績狀況', filteredData, generateStackedBar);
            // 加入各學年度的圓餅圖
            const years = [...new Set(filteredData.map(item => item.school_year))].sort();
            years.forEach(year => {
                const yearData = filteredData.filter(item => item.school_year === year);
                createChartSection(
                    `${year}學年度成績狀況`,
                    yearData,
                    drawPieChart
                );
            });

            // 2. 各學院圖
            const academies = [...new Set(filteredData.map(item => item.academy))].sort();
            academies.forEach(academy => {
                const academyData = filteredData.filter(item => item.academy === academy);
                // 學院堆疊長條圖
                createChartSection(
                    `歷年${academy}成績狀況`,
                    academyData,
                    generateStackedBar
                );
                // 加入該學院各學年度的圓餅圖
                years.forEach(year => {
                    const yearAcademyData = academyData.filter(item => item.school_year === year);
                    if (yearAcademyData.length > 0) {
                        createChartSection(
                            `${year}學年度${academy}成績狀況`,
                            yearAcademyData,
                            drawPieChart
                        );
                    }
                });
            });

            // 3. 各入學管道圖
            const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
            pipelines.forEach(pipeline => {
                const pipelineData = filteredData.filter(item => item.pipeline === pipeline);
                // 入學管道堆疊長條圖
                createChartSection(
                    `歷年${pipeline}成績狀況`,
                    pipelineData,
                    generateStackedBar
                );
                // 加入該入學管道各學年度的圓餅圖
                years.forEach(year => {
                    const yearPipelineData = pipelineData.filter(item => item.school_year === year);
                    if (yearPipelineData.length > 0) {
                        createChartSection(
                            `${year}學年度${pipeline}成績狀況`,
                            yearPipelineData,
                            drawPieChart
                        );
                    }
                });
            });
        }
        // Case 2: 都不選 + X軸：學院
        else if (!selectedYear && !selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'academy') {
            // 1. 全校各學院比較
            createChartSection(
                '總計(109-113學年度)-全校各學院成績狀況',
                filteredData,
                generateStackedBar,
                {
                    xAxis,
                    highlightCollege: selectedAcademy
                }
            );
            
            // 2. 各學年度的學院比較
            const years = [...new Set(filteredData.map(item => item.school_year))].sort();
            years.forEach(year => {
                const yearData = filteredData.filter(item => item.school_year === year);
                // 該學年度的學院堆疊長條圖
                createChartSection(
                    `${year}學年度各學院成績狀況`,
                    yearData,
                    generateStackedBar,
                    {
                        xAxis,
                        highlightCollege: selectedAcademy
                    }
                );
            });
        }
        // Case 3: 都不選 + X軸：系所
        else if (!selectedYear && !selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'department') {
            // 1. 各學院的系所比較
            const academies = [...new Set(filteredData.map(item => item.academy))].sort();
            academies.forEach(academy => {
                const academyData = filteredData.filter(item => item.academy === academy);
                createChartSection(
                    `總計(109-113學年度)-${academy}各系所成績狀況`,
                    academyData,
                    generateStackedBar,
                    {xAxis}
                );
            });

            // 2. 各學年度各學院的系所比較
            const years = [...new Set(filteredData.map(item => item.school_year))].sort();
            academies.forEach(academy => {
                years.forEach(year => {
                    const yearAcademyData = filteredData.filter(item => 
                        item.academy === academy && 
                        item.school_year === year
                    );
                    if (yearAcademyData.length > 0) {
                        createChartSection(
                            `${year}學年度${academy}各系所成績狀況`,
                            yearAcademyData,
                            generateStackedBar,
                            {xAxis}
                        );
                    }
                });
            });

            // 3. 各入學管道各學院的系所比較
            const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
            academies.forEach(academy => {
                pipelines.forEach(pipeline => {
                    const pipelineAcademyData = filteredData.filter(item => 
                        item.pipeline === pipeline &&
                        item.academy === academy
                    );
                    if (pipelineAcademyData.length > 0) {
                        createChartSection(
                            `總計(109-113學年度)-${academy} ${pipeline}各系所成績狀況`,
                            pipelineAcademyData,
                            generateStackedBar,
                            {xAxis}
                        );
                    }
                });
            });
        }
        // Case 4: 都不選 + X軸：入學管道
        else if (!selectedYear && !selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'pipeline') {
            // 1. 全校各入學管道比較
            createChartSection(
                '總計(109-113學年度)-全校各入學管道成績狀況',
                filteredData,
                generateStackedBar,
                {xAxis}
            );

            // 2. 各學年度的入學管道比較
            const years = [...new Set(filteredData.map(item => item.school_year))].sort();
            years.forEach(year => {
                const yearData = filteredData.filter(item => item.school_year === year);
                createChartSection(
                    `${year}學年度各入學管道成績狀況`,
                    yearData,
                    generateStackedBar,
                    {xAxis}
                );
            });

            // 3. 各學院的入學管道比較
            const academies = [...new Set(filteredData.map(item => item.academy))].sort();
            academies.forEach(academy => {
                const academyData = filteredData.filter(item => item.academy === academy);
                createChartSection(
                    `總計(109-113學年度)-${academy}各入學管道成績狀況`,
                    academyData,
                    generateStackedBar,
                    {xAxis}
                );

                // 4. 該學院各系所的入學管道比較
                const departments = [...new Set(academyData.map(item => item.department))].sort();
                departments.forEach(dept => {
                    const deptData = academyData.filter(item => item.department === dept);
                    createChartSection(
                        `總計(109-113學年度)-${academy}-${dept}各入學管道成績狀況`,
                        deptData,
                        generateStackedBar,
                        {xAxis}
                    );
                });
            });
        }
        // Case 5: 選學年度 + X軸：學年度
        else if (selectedYear && !selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'year') {
            // 1. 全校整體比較
            createChartSection(
                `${selectedYear}學年度全校成績狀況`,
                filteredData,
                generateStackedBar,
                {xAxis}
            );

            // 2. 各學院比較
            const academies = [...new Set(filteredData.map(item => item.academy))].sort();
            academies.forEach(academy => {
                const academyData = filteredData.filter(item => item.academy === academy);
                createChartSection(
                    `${selectedYear}學年度${academy}成績狀況`,
                    academyData,
                    generateStackedBar,
                    {xAxis}
                );
            });

            // 3. 各學院各系所比較
            academies.forEach(academy => {
                const departments = [...new Set(filteredData
                    .filter(item => item.academy === academy)
                    .map(item => item.department))].sort();
                
                departments.forEach(dept => {
                    const deptData = filteredData.filter(item => item.department === dept);
                    createChartSection(
                        `${selectedYear}學年度${dept}成績狀況`,
                        deptData,
                        generateStackedBar,
                        {xAxis}
                    );
                });
            });

            // 4. 各入學管道比較
            const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
            // 全校各入學管道比較
            pipelines.forEach(pipeline => {
                const pipelineData = filteredData.filter(item => item.pipeline === pipeline);
                createChartSection(
                    `${selectedYear}學年度${pipeline}成績狀況`,
                    pipelineData,
                    generateStackedBar,
                    {xAxis: 'year'}  // 確保 X 軸是學年度
                );

                // 該入學管道的各學院比較
                academies.forEach(academy => {
                    const academyPipelineData = pipelineData.filter(item => item.academy === academy);
                    if (academyPipelineData.length > 0) {
                        createChartSection(
                            `${selectedYear}學年度${pipeline}-${academy}成績狀況`,
                            academyPipelineData,
                            generateStackedBar,
                            {xAxis: 'year'}  // 確保 X 軸是學年度
                        );
                    }
                });
            });
        }
        // Case 6: 選學年度 + X軸：學院
        else if (selectedYear && !selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'academy') {
            // 1. 全校各學院比較
            createChartSection(
                `${selectedYear}學年度各學院成績狀況`,
                filteredData,
                generateStackedBar,
                {xAxis}
            );


            // 2. 各入學管道的學院比較
            const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
            pipelines.forEach(pipeline => {
                const pipelineData = filteredData.filter(item => item.pipeline === pipeline);
                createChartSection(
                    `${selectedYear}學年度${pipeline}各學院成績狀況`,
                    pipelineData,
                    generateStackedBar,
                    {xAxis}
                );
            });
        }

        // Case 7: 選學年度 + X軸：系所
        else if (selectedYear && !selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'department') {
            // 1. 各學院的系所比較
            const academies = [...new Set(filteredData.map(item => item.academy))].sort();
            academies.forEach(academy => {
                const academyData = filteredData.filter(item => item.academy === academy);
                createChartSection(
                    `${selectedYear}學年度${academy}各系所成績狀況`,
                    academyData,
                    generateStackedBar,
                    {xAxis}
                );
            });

            // 2. 各入學管道的系所比較
            const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
            academies.forEach(academy => {
                pipelines.forEach(pipeline => {
                    const academyPipelineData = filteredData.filter(item => 
                        item.academy === academy && 
                        item.pipeline === pipeline
                    );
                    if (academyPipelineData.length > 0) {
                        createChartSection(
                            `${selectedYear}學年度${academy}-${pipeline}各系所成績狀況`,
                            academyPipelineData,
                            generateStackedBar,
                            {xAxis}
                        );
                    }
                });
            });
        }

        // Case 8: 選學年度 + X軸：入學管道
        else if (selectedYear && !selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'pipeline') {
            // 1. 全校各入學管道比較
            createChartSection(
                `${selectedYear}學年度全校各入學管道成績狀況`,
                filteredData,
                generateStackedBar,
                {xAxis}
            );

            // 2. 各學院的入學管道比較
            const academies = [...new Set(filteredData.map(item => item.academy))].sort();
            academies.forEach(academy => {
                const academyData = filteredData.filter(item => item.academy === academy);
                createChartSection(
                    `${selectedYear}學年度${academy}各入學管道成績狀況`,
                    academyData,
                    generateStackedBar,
                    {xAxis}
                );

                // 3. 該學院各系所的入學管道比較
                const departments = [...new Set(academyData.map(item => item.department))].sort();
                departments.forEach(dept => {
                    const deptData = academyData.filter(item => item.department === dept);
                    createChartSection(
                        `${selectedYear}學年度${academy}${dept}各入學管道成績狀況`,
                        deptData,
                        generateStackedBar,
                        {xAxis}
                    );
                });
            });
        }

        // Case 9: 選學院 + X軸：學年度
        else if (!selectedYear && selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'year') {
            // 儲存所有要畫的圖表區塊
            const chartSections = [];

            // 1. 該學院整體比較（最先推入）
            chartSections.push({
                title: `歷年${selectedAcademy}成績狀況`,
                data: filteredData
            });

            // 2. 該學院各系所比較
            const departments = [...new Set(filteredData.map(item => item.department))].sort();
            departments.forEach(dept => {
                const deptData = filteredData.filter(item => item.department === dept);
                chartSections.push({
                    title: `歷年${dept}成績狀況`,
                    data: deptData
                });
            });

            // 3. 該學院各入學管道比較
            const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
            pipelines.forEach(pipeline => {
                const pipelineData = filteredData.filter(item => item.pipeline === pipeline);
                chartSections.push({
                    title: `歷年${selectedAcademy}${pipeline}成績狀況`,
                    data: pipelineData
                });
            });

            // 統一渲染，保證順序正確
            chartSections.forEach(section => {
                createChartSection(
                    section.title,
                    section.data,
                    generateStackedBar,
                    {xAxis}
                );
            });
        }


        // Case 10: 選學院 + X軸：學院
        else if (!selectedYear && selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'academy') {
            // 1. 獲取完整的原始數據
            $.ajax({
                url: 'php/pipeline.php',
                type: 'GET',
                dataType: 'json',
                success: function(originalData) {
                    // 2. 先顯示總計圖
                    createChartSection(
                        `總計(109-113學年度)-全校各學院成績狀況`,
                        originalData,
                        generateStackedBar,
                        {
                            xAxis: 'academy',
                            highlightCollege: selectedAcademy
                        }
                    );
                    
                    // 3. 獲取所有學年度
                    const years = [...new Set(originalData.map(item => item.school_year))].sort();
                    
                    // 4. 針對每個學年度創建圖表
                    years.forEach(year => {
                        const yearData = originalData.filter(item => item.school_year === year);
                        createChartSection(
                            `${year}學年度全校各學院成績狀況`,
                            yearData,
                            generateStackedBar,
                            {
                                xAxis: 'academy',
                                highlightCollege: selectedAcademy
                            }
                        );
                    });
                }
            });
        }

        // Case 11: 選學院 + X軸：系所
        else if (!selectedYear && selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'department') {
            // 1. 該學院各系所比較
            createChartSection(
                `總計(109-113學年度)-${selectedAcademy}各系所成績狀況`,
                filteredData,
                generateStackedBar,
                {xAxis}
            );

            // 2. 各學年度的系所比較
            const years = [...new Set(filteredData.map(item => item.school_year))].sort();
            years.forEach(year => {
                const yearData = filteredData.filter(item => item.school_year === year);
                createChartSection(
                    `${year}學年度${selectedAcademy}各系所成績狀況`,
                    yearData,
                    generateStackedBar,
                    {xAxis}
                );
            });

            // 3. 各入學管道的系所比較
            const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
            pipelines.forEach(pipeline => {
                const pipelineData = filteredData.filter(item => item.pipeline === pipeline);
                createChartSection(
                    `總計(109-113學年度)-${selectedAcademy}${pipeline}各系所成績狀況`,
                    pipelineData,
                    generateStackedBar,
                    {xAxis}
                );
            });
        }

        // Case 12: 選學院 + X軸：入學管道
        else if (!selectedYear && selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'pipeline') {
            // 1. 該學院各入學管道比較
            createChartSection(
                `總計(109-113學年度)-${selectedAcademy}各入學管道成績狀況`,
                filteredData,
                generateStackedBar,
                {xAxis}
            );

            // 2. 各學年度的入學管道比較
            const years = [...new Set(filteredData.map(item => item.school_year))].sort();
            years.forEach(year => {
                const yearData = filteredData.filter(item => item.school_year === year);
                createChartSection(
                    `${year}學年度${selectedAcademy}各入學管道成績狀況`,
                    yearData,
                    generateStackedBar,
                    {xAxis}
                );
            });

            // 3. 各系所的入學管道比較
            const departments = [...new Set(filteredData.map(item => item.department))].sort();
            departments.forEach(dept => {
                const deptData = filteredData.filter(item => item.department === dept);
                createChartSection(
                    `總計(109-113學年度)-${selectedAcademy}${dept}各入學管道成績狀況`,
                    deptData,
                    generateStackedBar,
                    {xAxis}
                );
            });
        }

        // 三大管道 學習狀況 表格

        // Case 13: 選系所 + X軸：學年度
        else if (!selectedYear && !selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'year') {

            // console.log(filteredData);
            // pipelinelabels = ["整體", "繁星推薦", "申請入學", "分科測驗"];
            summaryYears = [];
            var header = ["學年度/學業平均分數", "90~100分", "80~89分", "70~79分", "60~69分", "0~59分"];
            summaryYears.push(header.join('\t'));
            const years = [...new Set(filteredData.map(item => item.school_year))].sort((a, b) => b - a);
            years.forEach(year => {
                var data = filteredData.filter(d => d.school_year == year);
                var gt90 = 0;
                var gt80 = 0;
                var gt70 = 0;
                var gt60 = 0;
                var under60 = 0;
                data.forEach(item => {
                    gt90 += Number(item.greaterthan90);
                    gt80 += Number(item.greaterthan80);
                    gt70 += Number(item.greaterthan70);
                    gt60 += Number(item.greaterthan60);
                    under60 += Number(item.under60);
                });
                var total = gt90+gt80+gt70+gt60+under60;
                var detail = [`${gt90}人(${((gt90/total)*100).toFixed(2)}%)`,
                    `${gt80}人(${((gt80/total)*100).toFixed(2)}%)`,
                    `${gt70}人(${((gt70/total)*100).toFixed(2)}%)`,
                    `${gt60}人(${((gt60/total)*100).toFixed(2)}%)`,
                    `${under60}人(${((under60/total)*100).toFixed(2)}%)`
                ];
                var row = [year].concat(detail).join('\t');
                summaryYears.push(row);
            });
            // console.log("===整體成績===");
            // summaryYears.forEach(row => {
            //     console.log(row);
            // })


            // 1. 該系所整體比較
            createChartSection(
                `${selectedDepartment}歷年成績狀況`,
                filteredData,
                generateStackedBar,
                {xAxis}
            );

            // 2. 該系所各入學管道比較
            const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
            pipelines.forEach(pipeline => {
                const pipelineData = filteredData.filter(item => item.pipeline === pipeline);
                createChartSection(
                    `歷年${selectedDepartment}${pipeline}成績狀況`,
                    pipelineData,
                    generateStackedBar,
                    {xAxis}
                );
                if(pipeline == "繁星推薦" || pipeline == "申請入學" || pipeline == "分科測驗"){
                    // console.log(pipeline);
                    summaryYears = [];
                    var header = ["學年度/學業平均分數", "90~100分", "80~89分", "70~79分", "60~69分", "0~59分"];
                    summaryYears.push(header.join('\t'));
                    const years = [...new Set(pipelineData.map(item => item.school_year))].sort((a, b) => b - a);
                    years.forEach(year => {
                        var data = pipelineData.filter(d => d.school_year == year);
                        var gt90 = 0;
                        var gt80 = 0;
                        var gt70 = 0;
                        var gt60 = 0;
                        var under60 = 0;
                        data.forEach(item => {
                            gt90 += Number(item.greaterthan90);
                            gt80 += Number(item.greaterthan80);
                            gt70 += Number(item.greaterthan70);
                            gt60 += Number(item.greaterthan60);
                            under60 += Number(item.under60);
                        });
                        var total = gt90+gt80+gt70+gt60+under60;
                        var detail = [`${gt90}人(${((gt90/total)*100).toFixed(2)}%)`,
                            `${gt80}人(${((gt80/total)*100).toFixed(2)}%)`,
                            `${gt70}人(${((gt70/total)*100).toFixed(2)}%)`,
                            `${gt60}人(${((gt60/total)*100).toFixed(2)}%)`,
                            `${under60}人(${((under60/total)*100).toFixed(2)}%)`
                        ];
                        var row = [year].concat(detail).join('\t');
                        summaryYears.push(row);
                    });
                    // console.log(`===${pipeline}===`);
                    // summaryYears.forEach(row => {
                    //     console.log(row);
                    // })
                };
            });
        }

        // Case 14: 選學院 + X軸：學院
        else if (!selectedYear && !selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'academy') {
            // 1. 獲取完整的原始數據
            $.ajax({
                url: 'php/pipeline.php',
                type: 'GET',
                dataType: 'json',
                success: function(originalData) {
                    // 2. 找出該系所屬的學院
                    const academyOfDept = originalData.find(item => item.department === selectedDepartment)?.academy;
                    
                    // 3. 取得該學院的所有資料
                    const academyData = originalData.filter(item => item.academy === academyOfDept);
                    
                    // 4. 用系所作為 x 軸來比較該學院內的各系
                    createChartSection(
                        `總計(109-113學年度)-${academyOfDept}各系所成績狀況`,
                        academyData,
                        generateStackedBar,
                        {
                            xAxis: 'department',
                            highlightDepartment: selectedDepartment  // 添加高亮系所参数
                        }
                    );
                }
            });
        }

        // Case 15: 選系所 + X軸：系所
        else if (!selectedYear && !selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'department') {
            // 1. 該系所整體狀況
            createChartSection(
                `總計(109-113學年度)-${selectedDepartment}成績狀況`,
                filteredData,
                drawPieChart
            );

            // 2. 分學年度顯示系所狀況
            const years = [...new Set(filteredData.map(item => item.school_year))].sort();
            years.forEach(year => {
                const yearData = filteredData.filter(item => item.school_year === year);
                createChartSection(
                    `${year}學年度${selectedDepartment}成績狀況`,
                    yearData,
                    drawPieChart
                );
            });
        }

        // Case 16: 選系所 + X軸：入學管道
        else if (!selectedYear && !selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'pipeline') {
            // 1. 該系所各入學管道比較
            createChartSection(
                `總計(109-113學年度)-${selectedDepartment}各入學管道成績狀況`,
                filteredData,
                generateStackedBar,
                {xAxis}
            );

            // 2. 各學年度的入學管道比較
            const years = [...new Set(filteredData.map(item => item.school_year))].sort();
            years.forEach(year => {
                const yearData = filteredData.filter(item => item.school_year === year);
                createChartSection(
                    `${year}學年度${selectedDepartment}各入學管道成績狀況`,
                    yearData,
                    generateStackedBar,
                    {xAxis}
                );
            });
        }

        // Case 17: 選入學管道 + X軸：學年度
        else if (!selectedYear && !selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'year') {
            // 1. 該入學管道整體比較
            createChartSection(
                `全校${selectedPipeline}成績狀況`,
                filteredData,
                generateStackedBar,
                {xAxis}
            );

            // 2. 該入學管道各學院比較
            const academies = [...new Set(filteredData.map(item => item.academy))].sort();
            academies.forEach(academy => {
                const academyData = filteredData.filter(item => item.academy === academy);
                createChartSection(
                    `總計(109-113學年度)-${selectedPipeline}${academy}成績狀況`,
                    academyData,
                    generateStackedBar,
                    {xAxis}
                );

                // 3. 該學院各系所比較
                const departments = [...new Set(academyData.map(item => item.department))].sort();
                departments.forEach(dept => {
                    const deptData = academyData.filter(item => item.department === dept);
                    createChartSection(
                        `總計(109-113學年度)-${selectedPipeline}${academy}${dept}成績狀況`,
                        deptData,
                        generateStackedBar,
                        {xAxis}
                    );
                });
            });
        }

        // Case 18: 選入學管道 + X軸：學院
        else if (!selectedYear && !selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'academy') {
            // 1. 該入學管道各學院比較
            createChartSection(
                `總計(109-113學年度)-${selectedPipeline}各學院成績狀況`,
                filteredData,
                generateStackedBar,
                {xAxis}
            );

            // 2. 各學年度的學院比較
            const years = [...new Set(filteredData.map(item => item.school_year))].sort();
            years.forEach(year => {
                const yearData = filteredData.filter(item => item.school_year === year);
                createChartSection(
                    `${year}學年度${selectedPipeline}各學院成績狀況`,
                    yearData,
                    generateStackedBar,
                    {xAxis}
                );
            });
        }

        // Case 19: 選入學管道 + X軸：系所
        else if (!selectedYear && !selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'department') {
            // 1. 各學院的系所比較
            const academies = [...new Set(filteredData.map(item => item.academy))].sort();
            academies.forEach(academy => {
                const academyData = filteredData.filter(item => item.academy === academy);
                createChartSection(
                    `總計(109-113學年度)-${selectedPipeline}${academy}各系所成績狀況`,
                    academyData,
                    generateStackedBar,
                    {xAxis}
                );
            });

            // 2. 各學年度各學院的系所比較
            const years = [...new Set(filteredData.map(item => item.school_year))].sort();
            academies.forEach(academy => {
                years.forEach(year => {
                    const yearAcademyData = filteredData.filter(item => 
                        item.academy === academy && 
                        item.school_year === year
                    );
                    if (yearAcademyData.length > 0) {
                        createChartSection(
                            `${year}學年度${selectedPipeline}${academy}各系所成績狀況`,
                            yearAcademyData,
                            generateStackedBar,
                            {xAxis}
                        );
                    }
                });
            });
        }

        // Case 20: 選入學管道 + X軸：入學管道
        else if (!selectedYear && !selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'pipeline') {
            // 1. 該入學管道整體狀況
            createChartSection(
                `總計(109-113學年度)-全校${selectedPipeline}成績狀況`,
                filteredData,
                drawPieChart
            );

            // 2. 分學年度顯示入學管道狀況
            const years = [...new Set(filteredData.map(item => item.school_year))].sort();
            years.forEach(year => {
                const yearData = filteredData.filter(item => item.school_year === year);
                createChartSection(
                    `${year}學年度全校${selectedPipeline}成績狀況`,
                    yearData,
                    drawPieChart
                );
            });
        }

        // Case 21-24: 選學年度+學院
        // Case 21: 選學年度+學院 + X軸：學年度
        else if (selectedYear && selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'year') {
            // 1. 該學院整體比較
            createChartSection(
                `${selectedYear}學年度${selectedAcademy}成績狀況`,
                filteredData,
                generateStackedBar,
                {xAxis}
            );

            // 2. 該學院各系所比較
            const departments = [...new Set(filteredData.map(item => item.department))].sort();
            departments.forEach(dept => {
                const deptData = filteredData.filter(item => item.department === dept);
                createChartSection(
                    `${selectedYear}學年度${dept}成績狀況`,
                    deptData,
                    generateStackedBar,
                    {xAxis}
                );
            });

            // 3. 該學院各入學管道比較
            const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
            pipelines.forEach(pipeline => {
                const pipelineData = filteredData.filter(item => item.pipeline === pipeline);
                createChartSection(
                    `${selectedYear}學年度${selectedAcademy}${pipeline}成績狀況`,
                    pipelineData,
                    generateStackedBar,
                    {xAxis}
                );
            });
        }

        // Case 22: 選學年度+學院 + X軸：學院
        else if (selectedYear && selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'academy') {
            // 1. 獲取完整的原始數據
            $.ajax({
                url: 'php/pipeline.php',
                type: 'GET',
                dataType: 'json',
                success: function(originalData) {
                    // 2. 取得指定學年度的所有學院資料
                    const yearData = originalData.filter(item => item.school_year === selectedYear);
                    
                    // 3. 用學院作為 x 軸來比較所有學院，並高亮選中的學院
                    createChartSection(
                        `${selectedYear}學年度各學院成績狀況`,
                        yearData,
                        generateStackedBar,
                        {
                            xAxis: 'academy',
                            highlightCollege: selectedAcademy
                        }
                    );
                }
            });
        }

        // Case 23: 選學年度+學院 + X軸：系所
        else if (selectedYear && selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'department') {
            // 1. 該學院各系所整體比較
            createChartSection(
                `${selectedYear}學年度${selectedAcademy}各系所成績狀況`,
                filteredData,
                generateStackedBar,
                {xAxis}
            );

            // 2. 該學院各入學管道的系所比較
            const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
            pipelines.forEach(pipeline => {
                const pipelineData = filteredData.filter(item => item.pipeline === pipeline);
                createChartSection(
                    `${selectedYear}學年度${selectedAcademy}${pipeline}各系所成績狀況`,
                    pipelineData,
                    generateStackedBar,
                    {xAxis}
                );
            });
        }

        // Case 24: 選學年度+學院 + X軸：入學管道
        else if (selectedYear && selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'pipeline') {
            // 1. 該學院整體各入學管道比較
            createChartSection(
                `${selectedYear}學年度${selectedAcademy}各入學管道成績狀況`,
                filteredData,
                generateStackedBar,
                {xAxis}
            );

            // 2. 該學院各系所的入學管道比較
            const departments = [...new Set(filteredData.map(item => item.department))].sort();
            departments.forEach(dept => {
                const deptData = filteredData.filter(item => item.department === dept);
                createChartSection(
                    `${selectedYear}學年度${dept}各入學管道成績狀況`,
                    deptData,
                    generateStackedBar,
                    {xAxis}
                );
            });
        }

        // Case 25-28: 選學院+入學管道
        // Case 25: 選學院+入學管道 + X軸：學年度
        else if (!selectedYear && selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'year') {
            // 1. 該學院該入學管道整體比較
            createChartSection(
                `歷年${selectedAcademy}${selectedPipeline}成績狀況`,
                filteredData,
                generateStackedBar,
                {xAxis}
            );

            // 2. 該學院該入學管道各系所比較
            const departments = [...new Set(filteredData.map(item => item.department))].sort();
            departments.forEach(dept => {
                const deptData = filteredData.filter(item => item.department === dept);
                createChartSection(
                    `歷年${selectedAcademy}${selectedPipeline}${dept}成績狀況`,
                    deptData,
                    generateStackedBar,
                    {xAxis}
                );
            });
        }

        // Case 26: 選學院+入學管道 + X軸：學院
        else if (!selectedYear && selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'academy') {
            // 1. 獲取完整的原始數據
            $.ajax({
                url: 'php/pipeline.php',
                type: 'GET',
                dataType: 'json',
                success: function(originalData) {
                    // 2. 只過濾入學管道條件，不過濾學院
                    const pipelineData = originalData.filter(item => item.pipeline === selectedPipeline);
                    
                    // 3. 用學院作為 x 軸來比較所有學院，並高亮選中的學院
                    createChartSection(
                        `總計(109-113學年度)-${selectedPipeline}各學院成績狀況`,
                        pipelineData,
                        generateStackedBar,
                        {
                            xAxis: 'academy',
                            highlightCollege: selectedAcademy
                        }
                    );
                }
            });
        }

        // Case 27: 選學院+入學管道 + X軸：系所
        else if (!selectedYear && selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'department') {
            // 1. 獲取完整的原始數據
            $.ajax({
                url: 'php/pipeline.php',
                type: 'GET',
                dataType: 'json',
                success: function(originalData) {
                    // 2. 過濾出該學院和入學管道的資料
                    const filteredData = originalData.filter(item => 
                        item.academy === selectedAcademy && 
                        item.pipeline === selectedPipeline
                    );
                    
                    // 3. 先顯示所有年度的總計圖
                    createChartSection(
                        `總計(109-113學年度)-${selectedAcademy}${selectedPipeline}各系所成績狀況`,
                        filteredData,
                        generateStackedBar,
                        {xAxis}
                    );
                    
                    // 4. 獲取所有學年度
                    const years = [...new Set(filteredData.map(item => item.school_year))].sort();
                    
                    // 5. 針對每個學年度創建圖表
                    years.forEach(year => {
                        const yearData = filteredData.filter(item => item.school_year === year);
                        createChartSection(
                            `${year}學年度${selectedAcademy}${selectedPipeline}各系所成績狀況`,
                            yearData,
                            generateStackedBar,
                            {xAxis}
                        );
                    });
                }
            });
        }

        // Case 28: 選學院+入學管道 + X軸：入學管道
        else if (!selectedYear && selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'pipeline') {
            // 1. 獲取完整的原始數據
            $.ajax({
                url: 'php/pipeline.php',
                type: 'GET',
                dataType: 'json',
                success: function(originalData) {
                    // 2. 過濾出該學院和入學管道的資料
                    const filteredData = originalData.filter(item => 
                        item.academy === selectedAcademy && 
                        item.pipeline === selectedPipeline
                    );
                    
                    // 3. 先顯示所有年度的總計圖
                    createChartSection(
                        `總計(109-113學年度)-${selectedAcademy}${selectedPipeline}成績狀況`,
                        filteredData,
                        drawPieChart
                    );
                    
                    // 4. 獲取所有學年度
                    const years = [...new Set(filteredData.map(item => item.school_year))].sort();
                    
                    // 5. 針對每個學年度創建圖表
                    years.forEach(year => {
                        const yearData = filteredData.filter(item => item.school_year === year);
                        createChartSection(
                            `${year}學年度${selectedAcademy}${selectedPipeline}成績狀況`,
                            yearData,
                            drawPieChart
                        );
                    });
                }
            });
        }

        // Case 29-32: 選學院+學系
        // Case 29: 選學院+學系 + X軸：學年度
        else if (!selectedYear && selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'year') {
            // 1. 該系所整體比較
            createChartSection(
                `歷年${selectedDepartment}成績狀況`,
                filteredData,
                generateStackedBar,
                {xAxis}
            );

            // 2. 該系所各入學管道比較
            const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
            pipelines.forEach(pipeline => {
                const pipelineData = filteredData.filter(item => item.pipeline === pipeline);
                createChartSection(
                    `歷年${selectedDepartment}${pipeline}成績狀況`,
                    pipelineData,
                    generateStackedBar,
                    {xAxis}
                );
            });
        }

        // Case 30: 選學院+學系 + X軸：學院
        else if (!selectedYear && selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'academy') {
            // 1. 獲取完整的原始數據
            $.ajax({
                url: 'php/pipeline.php',
                type: 'GET',
                dataType: 'json',
                success: function(originalData) {
                    // 2. 過濾出該學院的資料 (不過濾系所)
                    const academyData = originalData.filter(item => item.academy === selectedAcademy);
                    
                    // 3. 先顯示所有年度的總計圖
                    createChartSection(
                        `總計(109-113學年度)-${selectedAcademy}各系所成績狀況`,
                        academyData,
                        generateStackedBar,
                        {
                            xAxis: 'department',
                            highlightDepartment: selectedDepartment
                        }
                    );
                    
                    // 4. 獲取所有學年度
                    const years = [...new Set(academyData.map(item => item.school_year))].sort();
                    
                    // 5. 針對每個學年度創建圖表
                    years.forEach(year => {
                        const yearData = academyData.filter(item => item.school_year === year);
                        createChartSection(
                            `${year}學年度${selectedAcademy}各系所成績狀況`,
                            yearData,
                            generateStackedBar,
                            {
                                xAxis: 'department',
                                highlightDepartment: selectedDepartment
                            }
                        );
                    });
                }
            });
        }

        // Case 31: 選學院+學系 + X軸：系所
        else if (!selectedYear && selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'department') {
            // 1. 獲取完整的原始數據
            $.ajax({
                url: 'php/pipeline.php',
                type: 'GET',
                dataType: 'json',
                success: function(originalData) {
                    // 2. 過濾出該系所的資料
                    const deptData = originalData.filter(item => item.department === selectedDepartment);
                    
                    // 3. 先顯示所有年度的總計圖
                    createChartSection(
                        `總計(109-113學年度)-${selectedDepartment}成績狀況`,
                        deptData,
                        drawPieChart
                    );
                    
                    // 4. 獲取所有學年度
                    const years = [...new Set(deptData.map(item => item.school_year))].sort();
                    
                    // 5. 針對每個學年度創建圖表
                    years.forEach(year => {
                        const yearData = deptData.filter(item => item.school_year === year);
                        createChartSection(
                            `${year}學年度${selectedDepartment}成績狀況`,
                            yearData,
                            drawPieChart
                        );
                    });
                }
            });
        }

        // Case 32: 選學院+學系 + X軸：入學管道
        else if (!selectedYear && selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'pipeline') {
            // 1. 獲取完整的原始數據
            $.ajax({
                url: 'php/pipeline.php',
                type: 'GET',
                dataType: 'json',
                success: function(originalData) {
                    // 2. 過濾出該系所的資料
                    const deptData = originalData.filter(item => item.department === selectedDepartment);
                    
                    // 3. 先顯示所有年度的總計圖
                    createChartSection(
                        `總計(109-113學年度)-${selectedDepartment}各入學管道成績狀況`,
                        deptData,
                        generateStackedBar,
                        {xAxis}
                    );
                    
                    // 4. 獲取所有學年度
                    const years = [...new Set(deptData.map(item => item.school_year))].sort();
                    
                    // 5. 針對每個學年度創建圖表
                    years.forEach(year => {
                        const yearData = deptData.filter(item => item.school_year === year);
                        createChartSection(
                            `${year}學年度${selectedDepartment}各入學管道成績狀況`,
                            yearData,
                            generateStackedBar,
                            {xAxis}
                        );
                    });
                }
            });
        }

        // Case 33-36: 選學年度+學系
        // Case 33: 選學年度+學系 + X軸：學年度
        else if (selectedYear && !selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'year') {
            // 1. 該系所整體比較
            createChartSection(
                `${selectedYear}學年度${selectedDepartment}成績狀況`,
                filteredData,
                drawPieChart
            );

            // 2. 該系所各入學管道比較
            const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
            pipelines.forEach(pipeline => {
                const pipelineData = filteredData.filter(item => item.pipeline === pipeline);
                createChartSection(
                    `${selectedYear}學年度${selectedDepartment}${pipeline}成績狀況`,
                    pipelineData,
                    drawPieChart
                );
            });
        }

        // Case 34: 選學年度+學系 + X軸：學院
        else if (selectedYear && !selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'academy') {
            // 1. 獲取完整的原始數據
            $.ajax({
                url: 'php/pipeline.php',
                type: 'GET',
                dataType: 'json',
                success: function(originalData) {
                    // 2. 找出該系所所屬的學院
                    const academyOfDept = originalData.find(item => item.department === selectedDepartment)?.academy;
                    
                    // 3. 過濾出該學院該學年度的資料
                    const academyData = originalData.filter(item => 
                        item.academy === academyOfDept && 
                        item.school_year === selectedYear
                    );
                    
                    // 4. 顯示該學院各系所比較圖
                    createChartSection(
                        `${selectedYear}學年度${academyOfDept}各系所成績狀況`,
                        academyData,
                        generateStackedBar,
                        {
                            xAxis: 'department',
                            highlightDepartment: selectedDepartment
                        }
                    );
                }
            });
        }

        // Case 35: 選學年度+學系 + X軸：系所
        else if (selectedYear && !selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'department') {
            // 1. 該系所整體狀況
            createChartSection(
                `${selectedYear}學年度${selectedDepartment}成績狀況`,
                filteredData,
                drawPieChart
            );
        }

        // Case 36: 選學年度+學系 + X軸：入學管道
        else if (selectedYear && !selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'pipeline') {
            // 1. 該系所各入學管道比較
            createChartSection(
                `${selectedYear}學年度${selectedDepartment}各入學管道成績狀況`,
                filteredData,
                generateStackedBar,
                {xAxis}
            );
        }

        // Case 37-40: 選學系+入學管道
        // Case 37: 選學系+入學管道 + X軸：學年度
        else if (!selectedYear && !selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'year') {
            // 1. 該系所該入學管道整體比較
            createChartSection(
                `歷年${selectedDepartment}${selectedPipeline}成績狀況`,
                filteredData,
                generateStackedBar,
                {xAxis}
            );
        }

        // Case 38: 選學系+入學管道 + X軸：學院
        else if (!selectedYear && !selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'academy') {
            // 1. 獲取完整的原始數據
            $.ajax({
                url: 'php/pipeline.php',
                type: 'GET',
                dataType: 'json',
                success: function(originalData) {
                    // 2. 找出該系所所屬的學院
                    const academyOfDept = originalData.find(item => item.department === selectedDepartment)?.academy;
                    
                    // 3. 過濾出該學院該入學管道的資料
                    const academyData = originalData.filter(item => 
                        item.academy === academyOfDept && 
                        item.pipeline === selectedPipeline
                    );
                    
                    // 4. 先顯示所有年度的總計圖
                    createChartSection(
                        `總計(109-113學年度)-${academyOfDept}${selectedPipeline}各系所成績狀況`,
                        academyData,
                        generateStackedBar,
                        {
                            xAxis: 'department',
                            highlightDepartment: selectedDepartment
                        }
                    );
                    
                    // 5. 獲取所有學年度
                    const years = [...new Set(academyData.map(item => item.school_year))].sort();
                    
                    // 6. 針對每個學年度創建圖表
                    years.forEach(year => {
                        const yearData = academyData.filter(item => item.school_year === year);
                        createChartSection(
                            `${year}學年度${academyOfDept}${selectedPipeline}各系所成績狀況`,
                            yearData,
                            generateStackedBar,
                            {
                                xAxis: 'department',
                                highlightDepartment: selectedDepartment
                            }
                        );
                    });
                }
            });
        }

        // Case 39: 選學系+入學管道 + X軸：系所
        else if (!selectedYear && !selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'department') {
            // 1. 獲取完整的原始數據
            $.ajax({
                url: 'php/pipeline.php',
                type: 'GET',
                dataType: 'json',
                success: function(originalData) {
                    // 2. 過濾出該系所該入學管道的資料
                    const deptData = originalData.filter(item => 
                        item.department === selectedDepartment && 
                        item.pipeline === selectedPipeline
                    );
                    
                    // 3. 先顯示所有年度的總計圖
                    createChartSection(
                        `總計(109-113學年度)-${selectedDepartment}${selectedPipeline}成績狀況`,
                        deptData,
                        drawPieChart
                    );
                    
                    // 4. 獲取所有學年度
                    const years = [...new Set(deptData.map(item => item.school_year))].sort();
                    
                    // 5. 針對每個學年度創建圖表
                    years.forEach(year => {
                        const yearData = deptData.filter(item => item.school_year === year);
                        createChartSection(
                            `${year}學年度${selectedDepartment}${selectedPipeline}成績狀況`,
                            yearData,
                            drawPieChart
                        );
                    });
                }
            });
        }

        // Case 40: 選學系+入學管道 + X軸：入學管道 (與 Case 39 相同邏輯)
        else if (!selectedYear && !selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'pipeline') {
            // 1. 獲取完整的原始數據
            $.ajax({
                url: 'php/pipeline.php',
                type: 'GET',
                dataType: 'json',
                success: function(originalData) {
                    // 2. 過濾出該系所該入學管道的資料
                    const deptData = originalData.filter(item => 
                        item.department === selectedDepartment && 
                        item.pipeline === selectedPipeline
                    );
                    
                    // 3. 先顯示所有年度的總計圖
                    createChartSection(
                        `總計(109-113學年度)-${selectedDepartment}${selectedPipeline}成績狀況`,
                        deptData,
                        drawPieChart
                    );
                    
                    // 4. 獲取所有學年度
                    const years = [...new Set(deptData.map(item => item.school_year))].sort();
                    
                    // 5. 針對每個學年度創建圖表
                    years.forEach(year => {
                        const yearData = deptData.filter(item => item.school_year === year);
                        createChartSection(
                            `${year}學年度${selectedDepartment}${selectedPipeline}成績狀況`,
                            yearData,
                            drawPieChart
                        );
                    });
                }
            });
        }

        // Case 41-44: 選學年度+入學管道
        // Case 41: 選學年度+入學管道 + X軸：學年度
        else if (selectedYear && !selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'year') {
            // 1. 該入學管道整體比較
            createChartSection(
                `${selectedYear}學年度全校${selectedPipeline}成績狀況`,
                filteredData,
                drawPieChart
            );
        }

        // Case 42: 選學年度+入學管道 + X軸：學院
        else if (selectedYear && !selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'academy') {
            // 1. 該入學管道各學院比較
            createChartSection(
                `${selectedYear}學年度${selectedPipeline}各學院成績狀況`,
                filteredData,
                generateStackedBar,
                {xAxis}
            );
        }

        // Case 43: 選學年度+入學管道 + X軸：系所
        else if (selectedYear && !selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'department') {
            // 1. 獲取完整的原始數據
            $.ajax({
                url: 'php/pipeline.php',
                type: 'GET',
                dataType: 'json',
                success: function(originalData) {
                    // 2. 過濾出該學年度和入學管道的資料
                    const yearData = originalData.filter(item => 
                        item.school_year === selectedYear && 
                        item.pipeline === selectedPipeline
                    );
                    
                    // 3. 獲取所有學院
                    const academies = [...new Set(yearData.map(item => item.academy))].sort();
                    
                    // 4. 針對每個學院創建圖表
                    academies.forEach(academy => {
                        const academyData = yearData.filter(item => item.academy === academy);
                        createChartSection(
                            `${selectedYear}學年度${academy}各系所${selectedPipeline}成績狀況`,
                            academyData,
                            generateStackedBar,
                            {xAxis: 'department'}
                        );
                    });
                }
            });
        }

        // Case 44: 選學年度+入學管道 + X軸：入學管道
        else if (selectedYear && !selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'pipeline') {
            // 1. 該入學管道整體狀況
            createChartSection(
                `${selectedYear}學年度全校${selectedPipeline}成績狀況`,
                filteredData,
                drawPieChart
            );
        }

        // Case 45-48: 選學年度+學院+入學管道
        // Case 45: 選學年度+學院+入學管道 + X軸：學年度
        else if (selectedYear && selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'year') {
            createChartSection(
                `${selectedYear}學年度${selectedAcademy}${selectedPipeline}成績狀況`,
                filteredData,
                drawPieChart
            );
        }

        // Case 46: 選學年度+學院+入學管道 + X軸：學院
        else if (selectedYear && selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'academy') {
            createChartSection(
                `${selectedYear}學年度${selectedAcademy}${selectedPipeline}成績狀況`,
                filteredData,
                drawPieChart
            );
        }

        // Case 47: 選學年度+學院+入學管道 + X軸：系所
        else if (selectedYear && selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'department') {
            createChartSection(
                `${selectedYear}學年度${selectedAcademy}${selectedPipeline}各系所成績狀況`,
                filteredData,
                generateStackedBar,
                {xAxis}
            );
        }

        // Case 48: 選學年度+學院+入學管道 + X軸：入學管道
        else if (selectedYear && selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'pipeline') {
            createChartSection(
                `${selectedYear}學年度${selectedAcademy}${selectedPipeline}成績狀況`,
                filteredData,
                drawPieChart
            );
        }

        // Case 49-52: 選學年度+學系+入學管道
        // Case 49: 選學年度+學系+入學管道 + X軸：學年度
        else if (selectedYear && !selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'year') {
            createChartSection(
                `${selectedYear}學年度${selectedDepartment}${selectedPipeline}成績狀況`,
                filteredData,
                drawPieChart
            );
        }

        // Case 50: 選學年度+學系+入學管道 + X軸：學院
        else if (selectedYear && !selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'academy') {
            // 1. 獲取完整的原始數據
            $.ajax({
                url: 'php/pipeline.php',
                type: 'GET',
                dataType: 'json',
                success: function(originalData) {
                    // 2. 找出該系所所屬的學院
                    const academyOfDept = originalData.find(item => item.department === selectedDepartment)?.academy;
                    
                    // 3. 過濾出該學院該學年度該入學管道的資料
                    const academyData = originalData.filter(item => 
                        item.academy === academyOfDept && 
                        item.school_year === selectedYear &&
                        item.pipeline === selectedPipeline
                    );
                    
                    // 4. 顯示該學院各系所比較圖
                    createChartSection(
                        `${selectedYear}學年度${academyOfDept}各系所${selectedPipeline}成績狀況`,
                        academyData,
                        generateStackedBar,
                        {
                            xAxis: 'department',
                            highlightDepartment: selectedDepartment
                        }
                    );
                }
            });
        }

        // Case 51: 選學年度+學系+入學管道 + X軸：系所
        else if (selectedYear && !selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'department') {
            createChartSection(
                `${selectedYear}學年度${selectedDepartment}${selectedPipeline}成績狀況`,
                filteredData,
                drawPieChart
            );
        }

        // Case 52: 選學年度+學系+入學管道 + X軸：入學管道
        else if (selectedYear && !selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'pipeline') {
            createChartSection(
                `${selectedYear}學年度${selectedDepartment}${selectedPipeline}成績狀況`,
                filteredData,
                drawPieChart
            );
        }

        // Case 53-56: 選學院+學系+入學管道
        // Case 53: 選學院+學系+入學管道 + X軸：學年度
        else if (!selectedYear && selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'year') {
            // 1. 獲取完整的原始數據
            $.ajax({
                url: 'php/pipeline.php',
                type: 'GET',
                dataType: 'json',
                success: function(originalData) {
                    // 2. 過濾出該系所該入學管道的資料
                    const deptData = originalData.filter(item => 
                        item.department === selectedDepartment && 
                        item.pipeline === selectedPipeline
                    );
                    
                    // 3. 顯示歷年比較圖
                    createChartSection(
                        `歷年${selectedDepartment}${selectedPipeline}成績狀況`,
                        deptData,
                        generateStackedBar,
                        {
                            xAxis,
                            tooltips: {
                                mode: 'index',
                                intersect: false,
                                callbacks: {
                                    label: function(tooltipItem, data) {
                                        const dataset = data.datasets[tooltipItem.datasetIndex];
                                        const value = dataset.data[tooltipItem.index];
                                        
                                        // 計算該年度的總人數 (所有狀況加總)
                                        const yearTotal = data.datasets.reduce((sum, ds) => 
                                            sum + ds.data[tooltipItem.index], 0
                                        );
                                        
                                        // 計算佔比
                                        const percentage = ((value / yearTotal) * 100).toFixed(1);
                                        
                                        // 直接返回包含數值和百分比的字串
                                        return `${dataset.label}: ${value}人 ${percentage}%`;
                                    }
                                }
                            }
                        }
                    );
                }
            });
        }

        // Case 54: 選學院+學系+入學管道 + X軸：學院
        else if (!selectedYear && selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'academy') {
            // 1. 獲取完整的原始數據
            $.ajax({
                url: 'php/pipeline.php',
                type: 'GET',
                dataType: 'json',
                success: function(originalData) {
                    // 2. 過濾出該學院的資料
                    const academyData = originalData.filter(item => 
                        item.academy === selectedAcademy
                    );
                    
                    // 3. 顯示當前學年度的學院各系所比較圖
                    createChartSection(
                        `總計(109-113學年度)-${selectedAcademy}各系所成績狀況`,
                        academyData,
                        generateStackedBar,
                        {
                            xAxis: 'department',
                            highlightDepartment: selectedDepartment
                        }
                    );
                    
                    // 4. 顯示歷年學院各系所比較圖
                    createChartSection(
                        `歷年${selectedAcademy}各系所成績狀況`,
                        academyData,
                        generateStackedBar,
                        {
                            xAxis: 'year',
                            highlightDepartment: selectedDepartment
                        }
                    );
                }
            });
        }

        // Case 55: 選學院+學系+入學管道 + X軸：系所
        else if (!selectedYear && selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'department') {
            createChartSection(
                `總計(109-113學年度)-${selectedDepartment}${selectedPipeline}成績狀況`,
                filteredData,
                drawPieChart
            );
        }

        // Case 56: 選學院+學系+入學管道 + X軸：入學管道
        else if (!selectedYear && selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'pipeline') {
            createChartSection(
                `總計(109-113學年度)-${selectedDepartment}${selectedPipeline}成績狀況`,
                filteredData,
                drawPieChart
            );
        }

        // Case 57-60: 選學年度+學院+學系
        // Case 57: 選學年度+學院+學系 + X軸：學年度
        else if (selectedYear && selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'year') {
            createChartSection(
                `${selectedYear}學年度${selectedDepartment}成績狀況`,
                filteredData,
                drawPieChart
            );
        }

        // Case 58: 選學年度+學院+學系 + X軸：學院
        else if (selectedYear && selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'academy') {
            // 1. 獲取完整的原始數據
            $.ajax({
                url: 'php/pipeline.php',
                type: 'GET',
                dataType: 'json',
                success: function(originalData) {
                    // 2. 過濾出該學院該學年度的資料
                    const academyData = originalData.filter(item => 
                        item.academy === selectedAcademy &&
                        item.school_year === selectedYear
                    );
                    
                    // 3. 顯示該學年度的學院各系所比較圖
                    createChartSection(
                        `${selectedYear}學年度${selectedAcademy}各系所成績狀況`,
                        academyData,
                        generateStackedBar,
                        {
                            xAxis: 'department',
                            highlightDepartment: selectedDepartment
                        }
                    );
                }
            });
        }

        // Case 59: 選學年度+學院+學系 + X軸：系所
        else if (selectedYear && selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'department') {
            createChartSection(
                `${selectedYear}學年度${selectedDepartment}成績狀況`,
                filteredData,
                drawPieChart
            );
        }

        // Case 60: 選學年度+學院+學系 + X軸：入學管道
        else if (selectedYear && selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'pipeline') {
            createChartSection(
                `${selectedYear}學年度${selectedDepartment}各入學管道成績狀況`,
                filteredData,
                generateStackedBar,
                {xAxis}
            );
        }

        // Case 61-64: 選學年度+學院+學系+入學管道
        // Case 61: 選學年度+學院+學系+入學管道 + X軸：學年度
        else if (selectedYear && selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'year') {
            createChartSection(
                `${selectedYear}學年度${selectedDepartment}${selectedPipeline}成績狀況`,
                filteredData,
                drawPieChart
            );
        }

        // Case 62: 選學年度+學院+學系+入學管道 + X軸：學院
        else if (selectedYear && selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'academy') {
            // 1. 獲取完整的原始數據
            $.ajax({
                url: 'php/pipeline.php',
                type: 'GET',
                dataType: 'json',
                success: function(originalData) {
                    // 2. 過濾出該學院該學年度該入學管道的資料
                    const academyData = originalData.filter(item => 
                        item.academy === selectedAcademy &&
                        item.school_year === selectedYear &&
                        item.pipeline === selectedPipeline
                    );
                    
                    // 3. 顯示該學年度的學院各系所比較圖
                    createChartSection(
                        `${selectedYear}學年度${selectedAcademy}各系所${selectedPipeline}成績狀況`,
                        academyData,
                        generateStackedBar,
                        {
                            xAxis: 'department',
                            highlightDepartment: selectedDepartment
                        }
                    );
                }
            });
        }

        // Case 63: 選學年度+學院+學系+入學管道 + X軸：系所
        else if (selectedYear && selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'department') {
            createChartSection(
                `${selectedYear}學年度${selectedDepartment}${selectedPipeline}成績狀況`,
                filteredData,
                drawPieChart
            );
        }

        // Case 64: 選學年度+學院+學系+入學管道 + X軸：入學管道
        else if (selectedYear && selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'pipeline') {
            createChartSection(
                `${selectedYear}學年度${selectedDepartment}${selectedPipeline}成績狀況`,
                filteredData,
                drawPieChart
            );
        }

    }

    // 建立圖表區塊
    function createChartSection(title, data, chartFunction, options = {}) {
        const chartId = 'chart_' + Math.random().toString(36).substr(2, 9);
        const section = $(`
            <div class="col-12 mb-4">
                <div style="height: 400px;">
                    <canvas id="${chartId}"></canvas>
                </div>
                <h6 class="text-center mt-3">${title}</h6>
                <hr class="chart-divider">
            </div>
        `);
        $('#departChartContainer').append(section);
        chartFunction(data, options, chartId);
    }

    // 繪製堆疊長條圖（改用分數區間）
    function generateStackedBar(data, options = {}, canvasId) {
        const ctx = document.getElementById(canvasId).getContext('2d');
        const xAxis = options.xAxis || 'year';
        let categories, chartData;

        // 依據 x 軸來分類
        if (xAxis === 'academy') {
            var categories_or = [...new Set(data.map(item => item.academy))].sort();
            var setList = [];
            categories_or.forEach(academy =>  {
                var academyData = data.filter(item => item.academy == academy);
                var score90 = academyData.reduce((sum, item) => sum + (parseInt(item.greaterthan90) || 0), 0)
                var scoreTotal = academyData.reduce((sum, item) => sum + (parseInt(item.greaterthan90) || 0) + (parseInt(item.greaterthan80) || 0) + (parseInt(item.greaterthan70) || 0) + (parseInt(item.greaterthan60) || 0) + (parseInt(item.under60) || 0), 0)
                var score90Rate = score90 / scoreTotal
                setList.push([academy, score90Rate]);   
            });
            setList = setList.sort((a,b) => parseFloat(b[1]) - parseFloat(a[1])).map(item => item[0]);
            categories = [...setList];
            
            // categories = [...new Set(data.map(item => item.academy))].sort();
            chartData = categories.map(academy => {
                const academyData = data.filter(item => item.academy === academy);
                return {
                    category: academy,
                    score90: academyData.reduce((sum, item) => sum + (parseInt(item.greaterthan90) || 0), 0),
                    score80: academyData.reduce((sum, item) => sum + (parseInt(item.greaterthan80) || 0), 0),
                    score70: academyData.reduce((sum, item) => sum + (parseInt(item.greaterthan70) || 0), 0),
                    score60: academyData.reduce((sum, item) => sum + (parseInt(item.greaterthan60) || 0), 0),
                    scoreUnder: academyData.reduce((sum, item) => sum + (parseInt(item.under60) || 0), 0)
                };
            });
        } else if (xAxis === 'department') {
            var categories_or = [...new Set(data.map(item => item.department))].sort();
            var setList = [];
            categories_or.forEach(dep =>  {
                var depData = data.filter(item => item.department == dep);
                var score90 = depData.reduce((sum, item) => sum + (parseInt(item.greaterthan90) || 0), 0)
                var scoreTotal = depData.reduce((sum, item) => sum + (parseInt(item.greaterthan90) || 0) + (parseInt(item.greaterthan80) || 0) + (parseInt(item.greaterthan70) || 0) + (parseInt(item.greaterthan60) || 0) + (parseInt(item.under60) || 0), 0)
                var score90Rate = score90 / scoreTotal
                setList.push([dep, score90Rate]);   
            });
            setList = setList.sort((a,b) => parseFloat(b[1]) - parseFloat(a[1])).map(item => item[0]);
            categories = [...setList];

            // categories = [...new Set(data.map(item => item.department))].sort();
            chartData = categories.map(dept => {
                const deptData = data.filter(item => item.department === dept);
                return {
                    category: dept,
                    score90: deptData.reduce((sum, item) => sum + (parseInt(item.greaterthan90) || 0), 0),
                    score80: deptData.reduce((sum, item) => sum + (parseInt(item.greaterthan80) || 0), 0),
                    score70: deptData.reduce((sum, item) => sum + (parseInt(item.greaterthan70) || 0), 0),
                    score60: deptData.reduce((sum, item) => sum + (parseInt(item.greaterthan60) || 0), 0),
                    scoreUnder: deptData.reduce((sum, item) => sum + (parseInt(item.under60) || 0), 0)
                };
            });
        } else if (xAxis === 'pipeline') {
            // 獲取所有入學管道並排序
            const priorityPipelines = ['申請入學', '分科測驗', '繁星推薦'];
            const otherPipelines = [...new Set(data.map(item => item.pipeline))].filter(p => !priorityPipelines.includes(p)).sort();
            
            var setList = [];
            var setList_3B = [];
            var setList_else = [];

            priorityPipelines.forEach(pipeline => {
                var pipelineData = data.filter(item => item.pipeline == pipeline);
                var score90 = pipelineData.reduce((sum, item) => sum + (parseInt(item.greaterthan90) || 0), 0)
                var scoreTotal = pipelineData.reduce((sum, item) => sum + (parseInt(item.greaterthan90) || 0) + (parseInt(item.greaterthan80) || 0) + (parseInt(item.greaterthan70) || 0) + (parseInt(item.greaterthan60) || 0) + (parseInt(item.under60) || 0), 0)
                var score90Rate = score90 / scoreTotal
                setList_3B.push([pipeline, score90Rate]);
            });
            otherPipelines.forEach(pipeline => {
                var pipelineData = data.filter(item => item.pipeline == pipeline);
                var score90 = pipelineData.reduce((sum, item) => sum + (parseInt(item.greaterthan90) || 0), 0)
                var scoreTotal = pipelineData.reduce((sum, item) => sum + (parseInt(item.greaterthan90) || 0) + (parseInt(item.greaterthan80) || 0) + (parseInt(item.greaterthan70) || 0) + (parseInt(item.greaterthan60) || 0) + (parseInt(item.under60) || 0), 0)
                var score90Rate = score90 / scoreTotal
                setList_else.push([pipeline, score90Rate]);
            })

            var catList_3B = setList_3B.sort((a,b) => parseFloat(b[1]) - parseFloat(a[1])).map(item => item[0]);
            var catList_else = setList_else.sort((a,b) => parseFloat(b[1]) - parseFloat(a[1])).map(item => item[0]);
            categories = [...catList_3B, ...catList_else];

            // categories = [...new Set(data.map(item => item.pipeline))].sort();
            chartData = categories.map(pipeline => {
                const pipeData = data.filter(item => item.pipeline === pipeline);
                return {
                    category: pipeline,
                    score90: pipeData.reduce((sum, item) => sum + (parseInt(item.greaterthan90) || 0), 0),
                    score80: pipeData.reduce((sum, item) => sum + (parseInt(item.greaterthan80) || 0), 0),
                    score70: pipeData.reduce((sum, item) => sum + (parseInt(item.greaterthan70) || 0), 0),
                    score60: pipeData.reduce((sum, item) => sum + (parseInt(item.greaterthan60) || 0), 0),
                    scoreUnder: pipeData.reduce((sum, item) => sum + (parseInt(item.under60) || 0), 0)
                };
            });
        } else {
            // 預設 X 軸為 school_year
            categories = [...new Set(data.map(item => item.school_year))].sort();
            chartData = categories.map(year => {
                const yearData = data.filter(item => item.school_year === year);
                return {
                    category: year,
                    score90: yearData.reduce((sum, item) => sum + (parseInt(item.greaterthan90) || 0), 0),
                    score80: yearData.reduce((sum, item) => sum + (parseInt(item.greaterthan80) || 0), 0),
                    score70: yearData.reduce((sum, item) => sum + (parseInt(item.greaterthan70) || 0), 0),
                    score60: yearData.reduce((sum, item) => sum + (parseInt(item.greaterthan60) || 0), 0),
                    scoreUnder: yearData.reduce((sum, item) => sum + (parseInt(item.under60) || 0), 0)
                };
            });
        }

        // 計算百分比，並保存原始數據（raw）
        chartData = chartData.map(d => {
            const total = d.score90 + d.score80 + d.score70 + d.score60 + d.scoreUnder;
            // 若 total === 0，避免除以 0 => 設為 0
            if (total > 0) {
                return {
                    category: d.category,
                    score90: ((d.score90 / total) * 100).toFixed(2),
                    score80: ((d.score80 / total) * 100).toFixed(2),
                    score70: ((d.score70 / total) * 100).toFixed(2),
                    score60: ((d.score60 / total) * 100).toFixed(2),
                    scoreUnder: ((d.scoreUnder / total) * 100).toFixed(2),
                    raw: {
                        score90: d.score90,
                        score80: d.score80,
                        score70: d.score70,
                        score60: d.score60,
                        scoreUnder: d.scoreUnder,
                        total: total
                    }
                };
            } else {
                // total 為 0 時，全部百分比都設為 0
                return {
                    category: d.category,
                    score90: 0,
                    score80: 0,
                    score70: 0,
                    score60: 0,
                    scoreUnder: 0,
                    raw: {
                        score90: 0,
                        score80: 0,
                        score70: 0,
                        score60: 0,
                        scoreUnder: 0,
                        total: 0
                    }
                };
            }
        });

        var fontsize;
        if (categories.length > 20) {
            fontsize = 9;
        } else if (categories.length >= 10) {
            fontsize = 12;
        } else {
            fontsize = 14;
        }


        // 建立 Chart.js 的堆疊長條圖
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: categories,
                datasets: [
                    {
                        label: '90~100分',
                        data: chartData.map(d => d.score90),
                        backgroundColor: chartData.map(d =>
                            (d.category === options.highlightCollege || d.category === options.highlightDepartment)
                                ? 'rgba(75, 192, 192, 1.0)'
                                : 'rgba(75, 192, 192, 0.6)'
                        ),
                        borderColor: '#ffffff',
                        borderWidth: 0.5,
                        stack: 'Stack 0',
                        borderSkipped: false,
                        borderRadius: 0
                    },
                    {
                        label: '80~89分',
                        data: chartData.map(d => d.score80),
                        backgroundColor: chartData.map(d =>
                            (d.category === options.highlightCollege || d.category === options.highlightDepartment)
                                ? 'rgba(255, 99, 132, 1.0)'
                                : 'rgba(255, 99, 132, 0.6)'
                        ),
                        borderColor: '#ffffff',
                        borderWidth: 0.5,
                        stack: 'Stack 0',
                        borderSkipped: false,
                        borderRadius: 0
                    },
                    {
                        label: '70~79分',
                        data: chartData.map(d => d.score70),
                        backgroundColor: chartData.map(d =>
                            (d.category === options.highlightCollege || d.category === options.highlightDepartment)
                                ? 'rgba(255, 205, 86, 1.0)'
                                : 'rgba(255, 205, 86, 0.6)'
                        ),
                        borderColor: '#ffffff',
                        borderWidth: 0.5,
                        stack: 'Stack 0',
                        borderSkipped: false,
                        borderRadius: 0
                    },
                    {
                        label: '60~69分',
                        data: chartData.map(d => d.score60),
                        backgroundColor: chartData.map(d =>
                            (d.category === options.highlightCollege || d.category === options.highlightDepartment)
                                ? 'rgba(54, 162, 235, 1.0)'
                                : 'rgba(54, 162, 235, 0.6)'
                        ),
                        borderColor: '#ffffff',
                        borderWidth: 0.5,
                        stack: 'Stack 0',
                        borderSkipped: false,
                        borderRadius: 0
                    },
                    {
                        label: '0~59分',
                        data: chartData.map(d => d.scoreUnder),
                        backgroundColor: chartData.map(d =>
                            (d.category === options.highlightCollege || d.category === options.highlightDepartment)
                                ? 'rgba(201, 203, 207, 1.0)'
                                : 'rgba(201, 203, 207, 0.6)'
                        ),
                        borderColor: '#ffffff',
                        borderWidth: 0.5,
                        stack: 'Stack 0',
                        borderSkipped: false,
                        borderRadius: 0
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        stacked: true,
                        grid: { display: false },
                        ticks: {
                            font: {
                                size: fontsize
                            }
                        }
                    },
                    y: {
                        stacked: true,
                        beginAtZero: true,
                        max: 100,
                        title: { display: true, text: '人數比例' }
                    }
                },
                plugins: {
                    tooltip: {
                        mode: 'nearest',
                        intersect: true,
                        callbacks: {
                            label: function(context) {
                                const label = context.dataset.label;
                                const value = context.raw;  // 注意：這裡是百分比數值
                                const index = context.dataIndex;
                                // 先計算同一筆資料的總和
                                const totalForStack = context.chart.data.datasets.reduce((sum, ds) => {
                                    // ds.data[index] 也是百分比；因此若要計算實際人數，可使用 chartData[index].raw 來處理
                                    return sum + parseFloat(ds.data[index]);
                                }, 0);

                                // 如果 totalForStack 為 0，則避免除以 0
                                if (totalForStack === 0) {
                                    return `${label}: 0人 (0%)`;
                                } else {
                                    // value 已經是百分比，所以可以直接帶入
                                    // 或若想顯示「實際人數」，就要從 chartData[index].raw 取對應數字
                                    const actualRaw = chartData[index].raw;
                                    let actualNumber = 0;
                                    switch (label) {
                                        case '90~100分':
                                            actualNumber = actualRaw.score90;
                                            break;
                                        case '80~89分':
                                            actualNumber = actualRaw.score80;
                                            break;
                                        case '70~79分':
                                            actualNumber = actualRaw.score70;
                                            break;
                                        case '60~69分':
                                            actualNumber = actualRaw.score60;
                                            break;
                                        case '0~59分':
                                            actualNumber = actualRaw.scoreUnder;
                                            break;
                                    }
                                    return `${label}: ${actualNumber}人 (${value}%)`;
                                }
                            }
                        }
                    }
                }
            }
        });

        // 記錄 chart 實例 (若你原本有 chartInstances.department[canvasId] 這個物件)
        chartInstances.department[canvasId] = chart;
    }


    // 繪製圓餅圖（分數區間）
    function drawPieChart(data, options, canvasId) {
        const ctx = document.getElementById(canvasId).getContext('2d');
        const total = {
            score90: data.reduce((sum, item) => sum + (parseInt(item.greaterthan90) || 0), 0),
            score80: data.reduce((sum, item) => sum + (parseInt(item.greaterthan80) || 0), 0),
            score70: data.reduce((sum, item) => sum + (parseInt(item.greaterthan70) || 0), 0),
            score60: data.reduce((sum, item) => sum + (parseInt(item.greaterthan60) || 0), 0),
            scoreUnder: data.reduce((sum, item) => sum + (parseInt(item.under60) || 0), 0)
        };
        const totalStudents = total.score90 + total.score80 + total.score70 + total.score60 + total.scoreUnder;
        const chart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['90~100分', '80~89分', '70~79分', '60~69分', '0~59分'],
                datasets: [{
                    data: [total.score90, total.score80, total.score70, total.score60, total.scoreUnder],
                    backgroundColor: [
                        'rgba(75, 192, 192, 0.8)',
                        'rgba(255, 99, 132, 0.8)',
                        'rgba(255, 205, 86, 0.8)',
                        'rgba(54, 162, 235, 0.8)',
                        'rgba(201, 203, 207, 0.8)'
                    ],
                    borderColor: [
                        'rgb(75, 192, 192)',
                        'rgb(255, 99, 132)',
                        'rgb(255, 205, 86)',
                        'rgb(54, 162, 235)',
                        'rgb(201, 203, 207)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label;
                                const value = context.raw;
                                const percentage = ((value / totalStudents) * 100).toFixed(1);
                                return `${label}: ${value}人 (${percentage}%)`;
                            }
                        }
                    },
                    legend: { position: 'top' },
                    title: { display: false }
                }
            }
        });
        chartInstances.department[canvasId] = chart;
    }

    function drawLineChart(data, options, canvasId) {
        // 實作折線圖（如有需要）
    }

    $(document).ready(initialize);
    window.allgraph = allgraph;
    window.graph = graph;
})();

// 事件監聽：Modal 顯示與 X 軸選擇改變時執行 graph
$(document).ready(function() {
    $('#departmentSituation').on('shown.bs.modal', function () {
        // console.log('Modal shown');
        graph();
    });
    $('#xaxisSelect').on('change', function() {
        // console.log('X-axis selection changed');
        graph();
    });
});

// 更新標題函數
function getSituationTitle() {
    let $table = $('#table4');
    let schoolYear = $table.find('select.bootstrap-table-filter-control-school_year').val();
    let academy = $table.find('select.bootstrap-table-filter-control-academy').val();
    let department = $table.find('select.bootstrap-table-filter-control-department').val();
    let pipeline = $table.find('select.bootstrap-table-filter-control-pipeline').val();
    let title = "";
    if (!schoolYear && !academy && !department && !pipeline) {
        return "全校成績狀況";
    }
    if (schoolYear) {
        if (academy && !department) {
            title = `${schoolYear}學年度 ${academy}`;
        } else if (!academy && department) {
            title = `${schoolYear}學年度 ${department}`;
        } else if (academy && department) {
            title = `${schoolYear}學年度 ${academy} ${department}`;
        } else {
            title = `${schoolYear}學年度 全校`;
        }
    } else if (academy) {
        if (department) {
            title = `${academy} ${department}`;
        } else {
            title = academy;
        }
    } else if (department) {
        title = department;
    }
    if (pipeline) {
        title += ` ${pipeline}`;
    }
    return "外層篩選：" + title + " 成績狀況";
}

$(document).on('change', '.bootstrap-table-filter-control-school_year, .bootstrap-table-filter-control-academy, .bootstrap-table-filter-control-department, .bootstrap-table-filter-control-pipeline', function() {
    $('#titlepop').text(getSituationTitle());
});
$(document).on('shown.bs.modal', '#departmentSituation', function() {
    $('#titlepop').text(getSituationTitle());
});
</script>
