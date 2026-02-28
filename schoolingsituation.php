<div class="mt-3 font-weight-bold">
    <p style="font-size: 30px;">全校整體就學現況</p>
</div>
<!-- 工具列，包含按鈕 -->
<div id="tableToolbarSCH" class="d-flex">
    <button type="button" onclick="parttable()" class="btn btn-info custom-btn" data-bs-toggle="modal" data-bs-target="#departmentSituationModal">
        產生OLAP圖表
    </button>
    &nbsp;
    &nbsp;
    <button type="button" class="btn btn-info custom-btn-example" data-bs-toggle="modal" data-bs-target="#schoolingsituation_example">
        <i class="bi bi-info-circle"></i>&nbsp範例
    </button>
</div>
<table id="table5" class="table"
        data-toolbar="#tableToolbarSCH" 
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
            <th data-field="division" data-filter-control="select" data-sortable="true">部別</th>
            <th data-field="academy" data-filter-control="select" data-sortable="true">學院名</th>
            <th data-field="department" data-filter-control="select" data-sortable="true">系所名</th>
            <th data-field="pipeline" data-filter-control="select">入學管道</th>
            <th data-field="studying">在學人數</th>
            <th data-field="quit">退學人數</th>
            <th data-field="suspend">休學人數</th>
        </tr>
    </thead>
</table>

<!-- 全校性圖表 Modal -->
<div class="modal fade" id="schoolSituationModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content atab" style="overflow-y: auto;">
            <div class="modal-header">
                <h5 class="modal-title">全校性圖表</h5>
                <button type="button" class="btn-close bc cbtn" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                        <div style="height: 400px;">
                            <canvas id="schoolChart"></canvas>
                        </div>
                        <h6 class="text-center mt-2 mb-5">歷年學生在學狀況比率(%)</h6>
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">關閉</button>
            </div>
        </div>
    </div>
</div>

<!-- 各系各院圖表 Modal -->
<div class="modal fade" id="departmentSituationModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content atab" style="overflow-y: auto;">
            <div class="modal-header">
                <h5 class="modal-title" id="departmentModalTitle">全校就學狀況</h5>
                <button type="button" class="btn-close bc cbtn" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="form-group mb-3">
                    <label for="schoolingXAxisSelect">交叉分析篩選：</label>
                    <select id="schoolingXAxisSelect" class="form-control">
                        <option value="year">學年度</option>
                        <option value="academy">學院</option>
                        <option value="department">系所</option>
                        <option value="pipeline">入學管道</option>
                    </select>
                </div>
                <div class="row" id="departmentChartContainer"></div>
            </div> 
            <div class="modal-footer d-flex justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">關閉</button>
            </div>
        </div>
    </div>
</div>

<!-- example展示 -->
<div class="modal fade" id="schoolingsituation_example" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg"> <!-- 將 modal-dialog 的 class 修改為 modal-lg -->
        <div class="modal-content atab" style="overflow-y: auto;">
            <div class="modal-header">
                <h5 class="modal-title">【OLAP 使用範例】</h5>
                <button type="button" class="btn-close bc cbtn" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 class="mb-4 text-center">OLAP（Online analytical processing, 線上分析處理）說明</h4>
                <h6 class="mb-4 mx-2" style="line-height: 1.8;">使用者可以先篩選想看的條件（Z軸），再進一步挑選要比較的類型 (X軸)，產生註冊率 (Y軸) 分析圖。</h6>
                <img src="pics/example/OLAP_table2.png" alt="範例圖表" class="img-fluid mb-4 w-100">
                <div class="mb-3 accordion" id="accordionExample">
                    <!-- 第一項 -->
                    <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                        範例一：分析單一年度單一學系各入學管道學生在校率、退學率與休學率
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <h6 class="mb-3">案例：「113」學年度「統計資訊學系」各入學管道在校率、退學率與休學率<br>
                            分析意義：「比較113學年度統計資訊系各入學管道的在校率、退學率與休學率<br>
                            ．Z軸：學年度 = 113 、學系 = 統計資訊學系<br>
                            ．X軸：入學管道<br>
                            ．Y軸：在校率、退學率與休學率</h6>
                            <p>以下是操作示範影片：</p>
                            <video id="video" controls style="width:100%">
                                <source src="upload/teaching/整體就學範例一影片.mp4" type="video/mp4">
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
                         範例二：分析單一年度指定學院各系所申請入學學生在校率、退學率與休學率
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <h6 class="mb-3">案例：「113」學年度「管理學院」各系所「申請入學」在校率、退學率與休學率<br>
                            分析意義：「比較113學年度管理學院5系申請入學管道的在校率、退學率與休學率情況」<br>
                            ．Z軸：學年度 = 113 、學院 = 管理學院、入學管道 = 申請入學<br>
                            ．X軸：系所<br>
                            ．Y軸：在校率、退學率與休學率</h6>
                            <p>以下是操作示範影片：</p>
                            <video id="video" controls style="width:100%">
                                <source src="upload/teaching/整體就學範例二影片.mp4" type="video/mp4">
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
    background-color: #6c757d;  /* 從 #adb5bd 改為更深的灰色 #6c757d */
    margin-top: 3rem;
    margin-bottom: 3rem;
}

/* 添加圖表標題樣式 */
.chart-title {
    margin-top: 0.5rem !important;  /* 減少與圖表的距離 */
    margin-bottom: 0;
    font-size: 1rem;
}
</style>

<script>
// 使用立即執行函數封裝所有代碼，避免全局變量污染
(function() {
    // 儲存圖表實例的對象
    const chartInstances = {
        school: null,
        department: {}
    };
    
    // 初始化函數
    function initialize() {
    let $table = $('#table5');

    // 取得 PHP 數據
    $.ajax({
        url: 'php/schoolingsituation.php',
        type: 'GET',
        dataType: 'json',
        success: function (data) {
            $table.bootstrapTable({ data: data });
        },
            error: function (error) { 
                console.error('Error:', error); 
            }
    });

        // 綁定事件監聽器
        $('#schoolingXAxisSelect').on('change', function() {
            parttable();
});
    }

    // 修改 getFilteredData 函數
function getFilteredData() {
        let $table = $('#table5');
        let data = $table.bootstrapTable('getData');
        
        // 獲取篩選條件
        let schoolYear = $table.find('select.bootstrap-table-filter-control-school_year').val();
        let semester = $table.find('select.bootstrap-table-filter-control-semester').val();
        let division = $table.find('select.bootstrap-table-filter-control-division').val();
        let academy = $table.find('select.bootstrap-table-filter-control-academy').val();
        let department = $table.find('select.bootstrap-table-filter-control-department').val();
        let pipeline = $table.find('select.bootstrap-table-filter-control-pipeline').val();

        // console.log('目前篩選條件：', {
        //     schoolYear, semester, division, academy, department, pipeline
        // });
        
        // 根據篩選條件過濾數據
        return data.filter(item => {
            let match = true;
            
            // 只有當選擇了學年度時才進行學年度篩選
            if (schoolYear && schoolYear !== '') {
                match = match && item.school_year === schoolYear;
            }
            
            if (semester && semester !== '') {
                match = match && item.semester === semester;
            }
            if (division && division !== '') {
                match = match && item.division === division;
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

    // 修改 alltable 函數
function alltable() {
        // 直接從原始數據計算全校數據，不使用 getFilteredData
        $.ajax({
            url: 'php/schoolingsituation.php',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                // 按學年度排序數據（從小到大）
                data.sort((a, b) => a.school_year - b.school_year);
    
    // 獲取唯一的學年度
                const schoolYears = [...new Set(data.map(item => item.school_year))].sort((a, b) => a - b);

    const processedData = schoolYears.map(year => {
                    const yearData = data.filter(item => item.school_year === year);
                    let totalStudying = 0, totalQuit = 0, totalSuspend = 0;
        
        yearData.forEach(item => {
                        totalStudying += parseInt(item.studying) || 0;
                        totalQuit += parseInt(item.quit) || 0;
                        totalSuspend += parseInt(item.suspend) || 0;
                    });
                    
                    const total = totalStudying + totalQuit + totalSuspend;
        
        return {
            year: year,
                        studyingRate: total > 0 ? (totalStudying / total * 100).toFixed(2) : 0,
                        quitRate: total > 0 ? (totalQuit / total * 100).toFixed(2) : 0,
                        suspendRate: total > 0 ? (totalSuspend / total * 100).toFixed(2) : 0,
                        studying: totalStudying,
                        quit: totalQuit,
                        suspend: totalSuspend
        };
    });

                // 繪製堆疊長條圖
                $('#schoolChartContainer').html(`
                    <div style="height: 400px;">
                        <canvas id="schoolChart"></canvas>
                    </div>
                    <h6 class="text-center chart-title">歷年全校就學狀況比率</h6>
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
                    label: '在學率',
                    data: processedData.map(d => d.studyingRate),
                    backgroundColor: 'rgb(75, 192, 192)',
                        stack: 'Stack 0'
                },
                {
                    label: '退學率',
                    data: processedData.map(d => d.quitRate),
                    backgroundColor: 'rgb(255, 99, 132)',
                        stack: 'Stack 0'
                },
                {
                    label: '休學率',
                    data: processedData.map(d => d.suspendRate),
                    backgroundColor: 'rgb(255, 205, 86)',
                        stack: 'Stack 0'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                    x: {
                        stacked: true
                    },
                y: {
                        stacked: true,
                    beginAtZero: true,
                        max: 100,
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.dataset.label;
                                const percentage = parseFloat(context.raw).toFixed(2);
                                const yearData = processedData[context.dataIndex];
                                let actualValue;
                                
                                switch(label) {
                                    case '在學率':
                                        actualValue = yearData.studying;
                                        break;
                                    case '退學率':
                                        actualValue = yearData.quit;
                                        break;
                                    case '休學率':
                                        actualValue = yearData.suspend;
                                        break;
                                }
                                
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

// 產生各系各院圖表
function parttable() {
    let xAxis = $('#schoolingXAxisSelect').val();
    let filteredData = getFilteredData();
    $('#departmentChartContainer').empty();
    
    // 清除舊圖表
    Object.values(chartInstances.department).forEach(chart => chart.destroy());
    chartInstances.department = {};

    // 獲取篩選條件
    const selectedYear = $('#table5').find('select.bootstrap-table-filter-control-school_year').val();
    const selectedAcademy = $('#table5').find('select.bootstrap-table-filter-control-academy').val();
    const selectedDepartment = $('#table5').find('select.bootstrap-table-filter-control-department').val();
    const selectedPipeline = $('#table5').find('select.bootstrap-table-filter-control-pipeline').val();

    // Case 1: 都不選 + X軸：學年度
    if (!selectedYear && !selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'year') {
        // 1. 全校整體圖
        createChartSection('歷年全校就學狀況', filteredData, drawStackedBarChart);
        // 加入各學年度的圓餅圖
        const years = [...new Set(filteredData.map(item => item.school_year))].sort();
        years.forEach(year => {
            const yearData = filteredData.filter(item => item.school_year === year);
            createChartSection(
                `${year}學年度就學狀況`,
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
                `歷年${academy}就學狀況`,
                academyData,
                drawStackedBarChart
            );
            // 加入該學院各學年度的圓餅圖
            years.forEach(year => {
                const yearAcademyData = academyData.filter(item => item.school_year === year);
                if (yearAcademyData.length > 0) {
                    createChartSection(
                        `${year}學年度${academy}就學狀況`,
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
                `歷年${pipeline}就學狀況`,
                pipelineData,
                drawStackedBarChart
            );
            // 加入該入學管道各學年度的圓餅圖
            years.forEach(year => {
                const yearPipelineData = pipelineData.filter(item => item.school_year === year);
                if (yearPipelineData.length > 0) {
                    createChartSection(
                        `${year}學年度${pipeline}就學狀況`,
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
            '總計(109-113學年度)-全校各學院就學狀況',
            filteredData,
            drawStackedBarChart,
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
                `${year}學年度各學院就學狀況`,
                yearData,
                drawStackedBarChart,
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
                `總計(109-113學年度)-${academy}各系所就學狀況`,
                academyData,
                drawStackedBarChart,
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
                        `${year}學年度${academy}各系所就學狀況`,
                        yearAcademyData,
                        drawStackedBarChart,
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
                        `總計(109-113學年度)-${academy} ${pipeline}各系所就學狀況`,
                        pipelineAcademyData,
                        drawStackedBarChart,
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
            '總計(109-113學年度)-全校各入學管道就學狀況',
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 各學年度的入學管道比較
        const years = [...new Set(filteredData.map(item => item.school_year))].sort();
        years.forEach(year => {
            const yearData = filteredData.filter(item => item.school_year === year);
            createChartSection(
                `${year}學年度各入學管道就學狀況`,
                yearData,
                drawStackedBarChart,
                {xAxis}
            );
        });

        // 3. 各學院的入學管道比較
        const academies = [...new Set(filteredData.map(item => item.academy))].sort();
        academies.forEach(academy => {
            const academyData = filteredData.filter(item => item.academy === academy);
            createChartSection(
                `總計(109-113學年度)-${academy}各入學管道就學狀況`,
                academyData,
                drawStackedBarChart,
                {xAxis}
            );

            // 4. 該學院各系所的入學管道比較
            const departments = [...new Set(academyData.map(item => item.department))].sort();
            departments.forEach(dept => {
                const deptData = academyData.filter(item => item.department === dept);
                createChartSection(
                    `總計(109-113學年度)-${academy}-${dept}各入學管道就學狀況`,
                    deptData,
                    drawStackedBarChart,
                    {xAxis}
                );
            });
        });
    }
    // Case 5: 選學年度 + X軸：學年度
    else if (selectedYear && !selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'year') {
        // 1. 全校整體比較
        createChartSection(
            `${selectedYear}學年度全校就學狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 各學院比較
        const academies = [...new Set(filteredData.map(item => item.academy))].sort();
        academies.forEach(academy => {
            const academyData = filteredData.filter(item => item.academy === academy);
            createChartSection(
                `${selectedYear}學年度${academy}就學狀況`,
                academyData,
                drawStackedBarChart,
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
                    `${selectedYear}學年度${dept}就學狀況`,
                    deptData,
                    drawStackedBarChart,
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
                `${selectedYear}學年度${pipeline}就學狀況`,
                pipelineData,
                drawStackedBarChart,
                {xAxis: 'year'}  // 確保 X 軸是學年度
            );

            // 該入學管道的各學院比較
            academies.forEach(academy => {
                const academyPipelineData = pipelineData.filter(item => item.academy === academy);
                if (academyPipelineData.length > 0) {
                    createChartSection(
                        `${selectedYear}學年度${pipeline}-${academy}就學狀況`,
                        academyPipelineData,
                        drawStackedBarChart,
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
            `${selectedYear}學年度各學院就學狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );


        // 2. 各入學管道的學院比較
        const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
        pipelines.forEach(pipeline => {
            const pipelineData = filteredData.filter(item => item.pipeline === pipeline);
            createChartSection(
                `${selectedYear}學年度${pipeline}各學院就學狀況`,
                pipelineData,
                drawStackedBarChart,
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
                `${selectedYear}學年度${academy}各系所就學狀況`,
                academyData,
                drawStackedBarChart,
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
                        `${selectedYear}學年度${academy}-${pipeline}各系所就學狀況`,
                        academyPipelineData,
                        drawStackedBarChart,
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
            `${selectedYear}學年度各入學管道就學狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 各學院的入學管道比較
        const academies = [...new Set(filteredData.map(item => item.academy))].sort();
        academies.forEach(academy => {
            const academyData = filteredData.filter(item => item.academy === academy);
            createChartSection(
                `${selectedYear}學年度${academy}各入學管道就學狀況`,
                academyData,
                drawStackedBarChart,
                {xAxis}
            );

            // 3. 該學院各系所的入學管道比較
            const departments = [...new Set(academyData.map(item => item.department))].sort();
            departments.forEach(dept => {
                const deptData = academyData.filter(item => item.department === dept);
                createChartSection(
                    `${selectedYear}學年度${academy}${dept}各入學管道就學狀況`,
                    deptData,
                    drawStackedBarChart,
                    {xAxis}
                );
            });
        });
    }

    // Case 9: 選學院 + X軸：學年度
    else if (!selectedYear && selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'year') {
        // 1. 該學院整體比較
        createChartSection(
            `歷年${selectedAcademy}就學狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 該學院各系所比較
        const departments = [...new Set(filteredData.map(item => item.department))].sort();
        departments.forEach(dept => {
            const deptData = filteredData.filter(item => item.department === dept);
            createChartSection(
                `歷年${dept}就學狀況`,
                deptData,
                drawStackedBarChart,
                {xAxis}
            );
        });

        // 3. 該學院各入學管道比較
        const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
        pipelines.forEach(pipeline => {
            const pipelineData = filteredData.filter(item => item.pipeline === pipeline);
            createChartSection(
                `歷年${selectedAcademy}${pipeline}就學狀況`,
                pipelineData,
                drawStackedBarChart,
                {xAxis}
            );
        });
    }

    // Case 10: 選學院 + X軸：學院
    else if (!selectedYear && selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'academy') {
        // 1. 獲取完整的原始數據
        $.ajax({
            url: 'php/schoolingsituation.php',
            type: 'GET',
            dataType: 'json',
            success: function(originalData) {
                // 2. 先顯示總計圖
                createChartSection(
                    `總計(109-113學年度)-全校各學院就學狀況`,
                    originalData,
                    drawStackedBarChart,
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
                        `${year}學年度全校各學院就學狀況`,
                        yearData,
                        drawStackedBarChart,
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
            `總計(109-113學年度)-${selectedAcademy}各系所就學狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 各學年度的系所比較
        const years = [...new Set(filteredData.map(item => item.school_year))].sort();
        years.forEach(year => {
            const yearData = filteredData.filter(item => item.school_year === year);
            createChartSection(
                `${year}學年度${selectedAcademy}各系所就學狀況`,
                yearData,
                drawStackedBarChart,
                {xAxis}
            );
        });

        // 3. 各入學管道的系所比較
        const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
        pipelines.forEach(pipeline => {
            const pipelineData = filteredData.filter(item => item.pipeline === pipeline);
            createChartSection(
                `總計(109-113學年度)-${selectedAcademy}${pipeline}各系所就學狀況`,
                pipelineData,
                drawStackedBarChart,
                {xAxis}
            );
        });
    }

    // Case 12: 選學院 + X軸：入學管道
    else if (!selectedYear && selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'pipeline') {
        // 1. 該學院各入學管道比較
        createChartSection(
            `總計(109-113學年度)-${selectedAcademy}各入學管道就學狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 各學年度的入學管道比較
        const years = [...new Set(filteredData.map(item => item.school_year))].sort();
        years.forEach(year => {
            const yearData = filteredData.filter(item => item.school_year === year);
            createChartSection(
                `${year}學年度${selectedAcademy}各入學管道就學狀況`,
                yearData,
                drawStackedBarChart,
                {xAxis}
            );
        });

        // 3. 各系所的入學管道比較
        const departments = [...new Set(filteredData.map(item => item.department))].sort();
        departments.forEach(dept => {
            const deptData = filteredData.filter(item => item.department === dept);
            createChartSection(
                `總計(109-113學年度)-${selectedAcademy}${dept}各入學管道就學狀況`,
                deptData,
                drawStackedBarChart,
                {xAxis}
            );
        });
    }

    // Case 13: 選系所 + X軸：學年度
    else if (!selectedYear && !selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'year') {
        // 1. 該系所整體比較
        createChartSection(
            `${selectedDepartment}歷年就學狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 該系所各入學管道比較
        const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
        pipelines.forEach(pipeline => {
            const pipelineData = filteredData.filter(item => item.pipeline === pipeline);
            createChartSection(
                `歷年${selectedDepartment}${pipeline}就學狀況`,
                pipelineData,
                drawStackedBarChart,
                {xAxis}
            );
        });
    }

    // Case 14: 選學系 + X軸：學院
    else if (!selectedYear && !selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'academy') {
        // 1. 獲取完整的原始數據
        $.ajax({
            url: 'php/schoolingsituation.php',
            type: 'GET',
            dataType: 'json',
            success: function(originalData) {
                // 2. 找出該系所屬的學院
                const academyOfDept = filteredData.find(item => item.department === selectedDepartment)?.academy;
                
                // 3. 取得該學院的所有資料
                const academyData = originalData.filter(item => item.academy === academyOfDept);
                
                // 4. 用系所作為 x 軸來比較該學院內的各系 - 總計圖
                createChartSection(
                    `總計(109-113學年度)-${academyOfDept}各系所就學狀況`,
                    academyData,
                    drawStackedBarChart,
                    {
                        xAxis: 'department',
                        highlightDepartment: selectedDepartment  // 添加高亮系所参数
                    }
                );
                
                // 5. 獲取所有學年度
                const years = [...new Set(academyData.map(item => item.school_year))].sort();
                
                // 6. 針對每個學年度創建單獨的圖表
                years.forEach(year => {
                    const yearData = academyData.filter(item => item.school_year === year);
                    if (yearData.length > 0) {
                        createChartSection(
                            `${year}學年度-${academyOfDept}各系所就學狀況`,
                            yearData,
                            drawStackedBarChart,
                            {
                                xAxis: 'department',
                                highlightDepartment: selectedDepartment
                            }
                        );
                    }
                });
            }
        });
    }

    // Case 15: 選系所 + X軸：系所
    else if (!selectedYear && !selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'department') {
        // 1. 該系所整體狀況
        createChartSection(
            `總計(109-113學年度)-${selectedDepartment}就學狀況`,
            filteredData,
            drawPieChart
        );

        // 2. 分學年度顯示系所狀況
        const years = [...new Set(filteredData.map(item => item.school_year))].sort();
        years.forEach(year => {
            const yearData = filteredData.filter(item => item.school_year === year);
            createChartSection(
                `${year}學年度${selectedDepartment}就學狀況`,
                yearData,
                drawPieChart
            );
        });
    }

    // Case 16: 選系所 + X軸：入學管道
    else if (!selectedYear && !selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'pipeline') {
        // 1. 該系所各入學管道比較
        createChartSection(
            `總計(109-113學年度)-${selectedDepartment}各入學管道就學狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 各學年度的入學管道比較
        const years = [...new Set(filteredData.map(item => item.school_year))].sort();
        years.forEach(year => {
            const yearData = filteredData.filter(item => item.school_year === year);
            createChartSection(
                `${year}學年度${selectedDepartment}各入學管道就學狀況`,
                yearData,
                drawStackedBarChart,
                {xAxis}
            );
        });
    }

    // Case 17: 選入學管道 + X軸：學年度
    else if (!selectedYear && !selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'year') {
        // 1. 該入學管道整體比較
        createChartSection(
            `全校${selectedPipeline}就學狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 該入學管道各學院比較
        const academies = [...new Set(filteredData.map(item => item.academy))].sort();
        academies.forEach(academy => {
            const academyData = filteredData.filter(item => item.academy === academy);
            createChartSection(
                `總計(109-113學年度)-${selectedPipeline}${academy}就學狀況`,
                academyData,
                drawStackedBarChart,
                {xAxis}
            );

            // 3. 該學院各系所比較
            const departments = [...new Set(academyData.map(item => item.department))].sort();
            departments.forEach(dept => {
                const deptData = academyData.filter(item => item.department === dept);
                createChartSection(
                    `總計(109-113學年度)-${selectedPipeline}${academy}${dept}就學狀況`,
                    deptData,
                    drawStackedBarChart,
                    {xAxis}
                );
            });
        });
    }

    // Case 18: 選入學管道 + X軸：學院
    else if (!selectedYear && !selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'academy') {
        // 1. 該入學管道各學院比較
        createChartSection(
            `總計(109-113學年度)-${selectedPipeline}各學院就學狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 各學年度的學院比較
        const years = [...new Set(filteredData.map(item => item.school_year))].sort();
        years.forEach(year => {
            const yearData = filteredData.filter(item => item.school_year === year);
            createChartSection(
                `${year}學年度${selectedPipeline}各學院就學狀況`,
                yearData,
                drawStackedBarChart,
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
                `總計(109-113學年度)-${selectedPipeline}${academy}各系所就學狀況`,
                academyData,
                drawStackedBarChart,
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
                        `${year}學年度${selectedPipeline}${academy}各系所就學狀況`,
                        yearAcademyData,
                        drawStackedBarChart,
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
            `總計(109-113學年度)-全校${selectedPipeline}就學狀況`,
            filteredData,
            drawPieChart
        );

        // 2. 分學年度顯示入學管道狀況
        const years = [...new Set(filteredData.map(item => item.school_year))].sort();
        years.forEach(year => {
            const yearData = filteredData.filter(item => item.school_year === year);
            createChartSection(
                `${year}學年度全校${selectedPipeline}就學狀況`,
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
            `${selectedYear}學年度${selectedAcademy}就學狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 該學院各系所比較
        const departments = [...new Set(filteredData.map(item => item.department))].sort();
        departments.forEach(dept => {
            const deptData = filteredData.filter(item => item.department === dept);
            createChartSection(
                `${selectedYear}學年度${dept}就學狀況`,
                deptData,
                drawStackedBarChart,
                {xAxis}
            );
        });

        // 3. 該學院各入學管道比較
        const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
        pipelines.forEach(pipeline => {
            const pipelineData = filteredData.filter(item => item.pipeline === pipeline);
            createChartSection(
                `${selectedYear}學年度${selectedAcademy}${pipeline}就學狀況`,
                pipelineData,
                drawStackedBarChart,
                {xAxis}
            );
        });
    }

    // Case 22: 選學年度+學院 + X軸：學院
    else if (selectedYear && selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'academy') {
        // 1. 獲取完整的原始數據
        $.ajax({
            url: 'php/schoolingsituation.php',
            type: 'GET',
            dataType: 'json',
            success: function(originalData) {
                // 2. 取得指定學年度的所有學院資料
                const yearData = originalData.filter(item => item.school_year === selectedYear);
                
                // 3. 用學院作為 x 軸來比較所有學院，並高亮選中的學院
                createChartSection(
                    `${selectedYear}學年度各學院就學狀況`,
                    yearData,
                    drawStackedBarChart,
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
            `${selectedYear}學年度${selectedAcademy}各系所就學狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 該學院各入學管道的系所比較
        const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
        pipelines.forEach(pipeline => {
            const pipelineData = filteredData.filter(item => item.pipeline === pipeline);
            createChartSection(
                `${selectedYear}學年度${selectedAcademy}${pipeline}各系所就學狀況`,
                pipelineData,
                drawStackedBarChart,
                {xAxis}
            );
        });
    }

    // Case 24: 選學年度+學院 + X軸：入學管道
    else if (selectedYear && selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'pipeline') {
        // 1. 該學院整體各入學管道比較
        createChartSection(
            `${selectedYear}學年度${selectedAcademy}各入學管道就學狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 該學院各系所的入學管道比較
        const departments = [...new Set(filteredData.map(item => item.department))].sort();
        departments.forEach(dept => {
            const deptData = filteredData.filter(item => item.department === dept);
            createChartSection(
                `${selectedYear}學年度${dept}各入學管道就學狀況`,
                deptData,
                drawStackedBarChart,
                {xAxis}
            );
        });
    }

    // Case 25-28: 選學院+入學管道
    // Case 25: 選學院+入學管道 + X軸：學年度
    else if (!selectedYear && selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'year') {
        // 1. 該學院該入學管道整體比較
        createChartSection(
            `歷年${selectedAcademy}${selectedPipeline}就學狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 就學狀況表格#drawStackedBarChart

        // 2. 該學院該入學管道各系所比較
        const departments = [...new Set(filteredData.map(item => item.department))].sort();
        
        departments.forEach(dept => {
            const deptData = filteredData.filter(item => item.department === dept);
            createChartSection(
                `歷年${selectedAcademy}${selectedPipeline}${dept}就學狀況`,
                deptData,
                drawStackedBarChart,
                {xAxis}
            );
        });

        // console.log(filteredData);
        // 要分成不同類別：在學率、退學率、休學率
        let categories = ["studying", "quit", "suspend"];
        let years = ["109", "110", "111", "112", "113"];

        // 每一種百分比類型都建立一個表格
        categories.forEach((category, index) => {
            var cat = `${category === "studying" ? "在學率" : category === "quit" ? "退學率" : "休學率"}(%)`;
            // console.log(`\t===${selectedPipeline}===`);
            
            // console.log([cat].concat(years).join('\t'));
            departments.forEach(dep => {
                let row = [dep];
                years.forEach(year => {
                    let item = filteredData.find(d =>
                        d.department == dep &&
                        d.school_year == year 
                    );
                    // console.log(item);
                    var cat_one = item ? item[category] : '無資料';
                    if (cat_one != "無資料"){
                        var total = Number(item.studying) + Number(item.quit) + Number(item.suspend);
                        cat_one = ((cat_one/total)*100).toFixed(2);
                    }
                    row.push(cat_one);
                });
                // console.log(row.join('\t'));
            });

        });


    }

    // Case 26: 選學院+入學管道 + X軸：學院
    else if (!selectedYear && selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'academy') {
        // 1. 獲取完整的原始數據
        $.ajax({
            url: 'php/schoolingsituation.php',
            type: 'GET',
            dataType: 'json',
            success: function(originalData) {
                // 2. 只過濾入學管道條件，不過濾學院
                const pipelineData = originalData.filter(item => item.pipeline === selectedPipeline);
                
                // 3. 用學院作為 x 軸來比較所有學院，並高亮選中的學院
                createChartSection(
                    `總計(109-113學年度)-${selectedPipeline}各學院就學狀況`,
                    pipelineData,
                    drawStackedBarChart,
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
            url: 'php/schoolingsituation.php',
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
                    `總計(109-113學年度)-${selectedAcademy}${selectedPipeline}各系所就學狀況`,
                    filteredData,
                    drawStackedBarChart,
                    {xAxis}
                );
                
                // 4. 獲取所有學年度
                const years = [...new Set(filteredData.map(item => item.school_year))].sort();
                
                // 5. 針對每個學年度創建圖表
                years.forEach(year => {
                    const yearData = filteredData.filter(item => item.school_year === year);
                    createChartSection(
                        `${year}學年度${selectedAcademy}${selectedPipeline}各系所就學狀況`,
                        yearData,
                        drawStackedBarChart,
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
            url: 'php/schoolingsituation.php',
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
                    `總計(109-113學年度)-${selectedAcademy}${selectedPipeline}就學狀況`,
                    filteredData,
                    drawPieChart
                );
                
                // 4. 獲取所有學年度
                const years = [...new Set(filteredData.map(item => item.school_year))].sort();
                
                // 5. 針對每個學年度創建圖表
                years.forEach(year => {
                    const yearData = filteredData.filter(item => item.school_year === year);
                    createChartSection(
                        `${year}學年度${selectedAcademy}${selectedPipeline}就學狀況`,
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
            `歷年${selectedDepartment}就學狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 該系所各入學管道比較
        const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
        pipelines.forEach(pipeline => {
            const pipelineData = filteredData.filter(item => item.pipeline === pipeline);
            createChartSection(
                `歷年${selectedDepartment}${pipeline}就學狀況`,
                pipelineData,
                drawStackedBarChart,
                {xAxis}
            );
        });
    }

    // Case 30: 選學院+學系 + X軸：學院
    else if (!selectedYear && selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'academy') {
        // 1. 獲取完整的原始數據
        $.ajax({
            url: 'php/schoolingsituation.php',
            type: 'GET',
            dataType: 'json',
            success: function(originalData) {
                // 2. 過濾出該學院的資料 (不過濾系所)
                const academyData = originalData.filter(item => item.academy === selectedAcademy);
                
                // 3. 先顯示所有年度的總計圖
                createChartSection(
                    `總計(109-113學年度)-${selectedAcademy}各系所就學狀況`,
                    academyData,
                    drawStackedBarChart,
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
                        `${year}學年度${selectedAcademy}各系所就學狀況`,
                        yearData,
                        drawStackedBarChart,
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
            url: 'php/schoolingsituation.php',
            type: 'GET',
            dataType: 'json',
            success: function(originalData) {
                // 2. 過濾出該系所的資料
                const deptData = originalData.filter(item => item.department === selectedDepartment);
                
                // 3. 先顯示所有年度的總計圖
                createChartSection(
                    `總計(109-113學年度)-${selectedDepartment}就學狀況`,
                    deptData,
                    drawPieChart
                );
                
                // 4. 獲取所有學年度
                const years = [...new Set(deptData.map(item => item.school_year))].sort();
                
                // 5. 針對每個學年度創建圖表
                years.forEach(year => {
                    const yearData = deptData.filter(item => item.school_year === year);
                    createChartSection(
                        `${year}學年度${selectedDepartment}就學狀況`,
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
            url: 'php/schoolingsituation.php',
            type: 'GET',
            dataType: 'json',
            success: function(originalData) {
                // 2. 過濾出該系所的資料
                const deptData = originalData.filter(item => item.department === selectedDepartment);
                
                // 3. 先顯示所有年度的總計圖
                createChartSection(
                    `總計(109-113學年度)-${selectedDepartment}各入學管道就學狀況`,
                    deptData,
                    drawStackedBarChart,
                    {xAxis}
                );
                
                // 4. 獲取所有學年度
                const years = [...new Set(deptData.map(item => item.school_year))].sort();
                
                // 5. 針對每個學年度創建圖表
                years.forEach(year => {
                    const yearData = deptData.filter(item => item.school_year === year);
                    createChartSection(
                        `${year}學年度${selectedDepartment}各入學管道就學狀況`,
                        yearData,
                        drawStackedBarChart,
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
            `${selectedYear}學年度${selectedDepartment}就學狀況`,
            filteredData,
            drawPieChart
        );

        // 2. 該系所各入學管道比較
        const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
        pipelines.forEach(pipeline => {
            const pipelineData = filteredData.filter(item => item.pipeline === pipeline);
            createChartSection(
                `${selectedYear}學年度${selectedDepartment}${pipeline}就學狀況`,
                pipelineData,
                drawPieChart
            );
        });
    }

    // Case 34: 選學年度+學系 + X軸：學院
    else if (selectedYear && !selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'academy') {
        // 1. 獲取完整的原始數據
        $.ajax({
            url: 'php/schoolingsituation.php',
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
                    `${selectedYear}學年度${academyOfDept}各系所就學狀況`,
                    academyData,
                    drawStackedBarChart,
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
            `${selectedYear}學年度${selectedDepartment}就學狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 36: 選學年度+學系 + X軸：入學管道
    else if (selectedYear && !selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'pipeline') {
        // 1. 該系所各入學管道比較
        //表格

        const priorityPipelines = ['申請入學', '分科測驗', '繁星推薦'];
        const otherPipelines = [...new Set(filteredData.map(item => item.pipeline))].filter(p => !priorityPipelines.includes(p)).sort();
        var categories = [...priorityPipelines, ...otherPipelines];

        summary = [];
        var header = ["入學管道", "在學人數(比例)", "退學人數(比例)", "休學人數(比例)"];
        summary.push(header.join('\t'));
        categories.forEach(pipe => {
            var data = filteredData.filter(d => d.pipeline == pipe);
            if (!data.length) {
                summary.push([pipe, '0(0%)', '0(0%)', '0(0%)'].join('\t'));
                return;
            }
            var studying = Number(data[0].studying);
            var quit = Number(data[0].quit);
            var suspend = Number(data[0].suspend);
            var total = studying + quit + suspend;
            var item = [
                `${studying}(${total ? ((studying/total)*100).toFixed(2) : '0.00'}%)`, 
                `${quit}(${total ? ((quit/total)*100).toFixed(2) : '0.00'}%)`, 
                `${suspend}(${total ? ((suspend/total)*100).toFixed(2) : '0.00'}%)`
            ];
            summary.push([pipe].concat(item).join('\t'));
        })
        summary.forEach(row => {
            // console.log(row);
        })

        createChartSection(
            `${selectedYear}學年度${selectedDepartment}各入學管道就學狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );
    }

    // Case 37-40: 選學系+入學管道
    // Case 37: 選學系+入學管道 + X軸：學年度
    else if (!selectedYear && !selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'year') {
        // 1. 該系所該入學管道整體比較
        createChartSection(
            `歷年${selectedDepartment}${selectedPipeline}就學狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );
    }

    // Case 38: 選學系+入學管道 + X軸：學院
    else if (!selectedYear && !selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'academy') {
        // 1. 獲取完整的原始數據
        $.ajax({
            url: 'php/schoolingsituation.php',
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
                    `總計(109-113學年度)-${academyOfDept}${selectedPipeline}各系所就學狀況`,
                    academyData,
                    drawStackedBarChart,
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
                        `${year}學年度${academyOfDept}${selectedPipeline}各系所就學狀況`,
                        yearData,
                        drawStackedBarChart,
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
            url: 'php/schoolingsituation.php',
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
                    `總計(109-113學年度)-${selectedDepartment}${selectedPipeline}就學狀況`,
                    deptData,
                    drawPieChart
                );
                
                // 4. 獲取所有學年度
                const years = [...new Set(deptData.map(item => item.school_year))].sort();
                
                // 5. 針對每個學年度創建圖表
                years.forEach(year => {
                    const yearData = deptData.filter(item => item.school_year === year);
                    createChartSection(
                        `${year}學年度${selectedDepartment}${selectedPipeline}就學狀況`,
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
            url: 'php/schoolingsituation.php',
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
                    `總計(109-113學年度)-${selectedDepartment}${selectedPipeline}就學狀況`,
                    deptData,
                    drawPieChart
                );
                
                // 4. 獲取所有學年度
                const years = [...new Set(deptData.map(item => item.school_year))].sort();
                
                // 5. 針對每個學年度創建圖表
                years.forEach(year => {
                    const yearData = deptData.filter(item => item.school_year === year);
                    createChartSection(
                        `${year}學年度${selectedDepartment}${selectedPipeline}就學狀況`,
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
            `${selectedYear}學年度全校${selectedPipeline}就學狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 42: 選學年度+入學管道 + X軸：學院
    else if (selectedYear && !selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'academy') {
        // 1. 該入學管道各學院比較
        createChartSection(
            `${selectedYear}學年度${selectedPipeline}各學院就學狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );
    }

    // Case 43: 選學年度+入學管道 + X軸：系所
    else if (selectedYear && !selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'department') {
        // 1. 獲取完整的原始數據
        $.ajax({
            url: 'php/schoolingsituation.php',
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
                        `${selectedYear}學年度${academy}各系所${selectedPipeline}就學狀況`,
                        academyData,
                        drawStackedBarChart,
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
            `${selectedYear}學年度全校${selectedPipeline}就學狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 45-48: 選學年度+學院+入學管道
    // Case 45: 選學年度+學院+入學管道 + X軸：學年度
    else if (selectedYear && selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'year') {
        createChartSection(
            `${selectedYear}學年度${selectedAcademy}${selectedPipeline}就學狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 46: 選學年度+學院+入學管道 + X軸：學院
    else if (selectedYear && selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'academy') {
        createChartSection(
            `${selectedYear}學年度${selectedAcademy}${selectedPipeline}就學狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 47: 選學年度+學院+入學管道 + X軸：系所
    else if (selectedYear && selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'department') {
        createChartSection(
            `${selectedYear}學年度${selectedAcademy}${selectedPipeline}各系所就學狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );
    }

    // Case 48: 選學年度+學院+入學管道 + X軸：入學管道
    else if (selectedYear && selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'pipeline') {
        createChartSection(
            `${selectedYear}學年度${selectedAcademy}${selectedPipeline}就學狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 49-52: 選學年度+學系+入學管道
    // Case 49: 選學年度+學系+入學管道 + X軸：學年度
    else if (selectedYear && !selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'year') {
        createChartSection(
            `${selectedYear}學年度${selectedDepartment}${selectedPipeline}就學狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 50: 選學年度+學系+入學管道 + X軸：學院
    else if (selectedYear && !selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'academy') {
        // 1. 獲取完整的原始數據
        $.ajax({
            url: 'php/schoolingsituation.php',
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
                    `${selectedYear}學年度${academyOfDept}各系所${selectedPipeline}就學狀況`,
                    academyData,
                    drawStackedBarChart,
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
            `${selectedYear}學年度${selectedDepartment}${selectedPipeline}就學狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 52: 選學年度+學系+入學管道 + X軸：入學管道
    else if (selectedYear && !selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'pipeline') {
        createChartSection(
            `${selectedYear}學年度${selectedDepartment}${selectedPipeline}就學狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 53-56: 選學院+學系+入學管道
    // Case 53: 選學院+學系+入學管道 + X軸：學年度
    else if (!selectedYear && selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'year') {
        // 1. 獲取完整的原始數據
        $.ajax({
            url: 'php/schoolingsituation.php',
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
                    `歷年${selectedDepartment}${selectedPipeline}就學狀況`,
                    deptData,
                    drawStackedBarChart,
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
            url: 'php/schoolingsituation.php',
            type: 'GET',
            dataType: 'json',
            success: function(originalData) {
                // 2. 過濾出該學院的資料
                const academyData = originalData.filter(item => 
                    item.academy === selectedAcademy
                );
                
                // 3. 顯示當前學年度的學院各系所比較圖
                createChartSection(
                    `總計(109-113學年度)-${selectedAcademy}各系所就學狀況`,
                    academyData,
                    drawStackedBarChart,
                    {
                        xAxis: 'department',
                        highlightDepartment: selectedDepartment
                    }
                );
                
                // 4. 顯示歷年學院各系所比較圖
                createChartSection(
                    `歷年${selectedAcademy}各系所就學狀況`,
                    academyData,
                    drawStackedBarChart,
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
            `總計(109-113學年度)-${selectedDepartment}${selectedPipeline}就學狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 56: 選學院+學系+入學管道 + X軸：入學管道
    else if (!selectedYear && selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'pipeline') {
        createChartSection(
            `總計(109-113學年度)-${selectedDepartment}${selectedPipeline}就學狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 57-60: 選學年度+學院+學系
    // Case 57: 選學年度+學院+學系 + X軸：學年度
    else if (selectedYear && selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'year') {
        createChartSection(
            `${selectedYear}學年度${selectedDepartment}就學狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 58: 選學年度+學院+學系 + X軸：學院
    else if (selectedYear && selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'academy') {
        // 1. 獲取完整的原始數據
        $.ajax({
            url: 'php/schoolingsituation.php',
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
                    `${selectedYear}學年度${selectedAcademy}各系所就學狀況`,
                    academyData,
                    drawStackedBarChart,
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
            `${selectedYear}學年度${selectedDepartment}就學狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 60: 選學年度+學院+學系 + X軸：入學管道
    else if (selectedYear && selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'pipeline') {
        createChartSection(
            `${selectedYear}學年度${selectedDepartment}各入學管道就學狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );
    }

    // Case 61-64: 選學年度+學院+學系+入學管道
    // Case 61: 選學年度+學院+學系+入學管道 + X軸：學年度
    else if (selectedYear && selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'year') {
        createChartSection(
            `${selectedYear}學年度${selectedDepartment}${selectedPipeline}就學狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 62: 選學年度+學院+學系+入學管道 + X軸：學院
    else if (selectedYear && selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'academy') {
        // 1. 獲取完整的原始數據
        $.ajax({
            url: 'php/schoolingsituation.php',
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
                    `${selectedYear}學年度${selectedAcademy}各系所${selectedPipeline}就學狀況`,
                    academyData,
                    drawStackedBarChart,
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
            `${selectedYear}學年度${selectedDepartment}${selectedPipeline}就學狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 64: 選學年度+學院+學系+入學管道 + X軸：入學管道
    else if (selectedYear && selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'pipeline') {
        createChartSection(
            `${selectedYear}學年度${selectedDepartment}${selectedPipeline}就學狀況`,
            filteredData,
            drawPieChart
        );
    }
}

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
    $('#departmentChartContainer').append(section);
    chartFunction(data, options, chartId, title);
}


function drawStackedBarChart(data, options = {}, canvasId, title) {
    const ctx = document.getElementById(canvasId).getContext('2d');
    const xAxis = options.xAxis || 'year';
    const highlightCollege = options.highlightCollege;
    const highlightDepartment = options.highlightDepartment;
    
    let categories, chartData;
    
    if (xAxis === 'academy') {
        // 獲取所有學院並排序
        var categories_or = [...new Set(data.map(item => item.academy))].sort();
        var setList = [];
        categories_or.forEach(academy =>  {
            var academyData = data.filter(item => item.academy == academy);
            var totalSum_schooling = academyData.reduce((sum, item) => sum + parseInt(item.studying || 0), 0) + academyData.reduce((sum, item) => sum + parseInt(item.quit || 0), 0) + academyData.reduce((sum, item) => sum + parseInt(item.suspend || 0), 0);
            var studyingRate = totalSum_schooling ? (academyData.reduce((sum, item) => sum + parseInt(item.studying || 0), 0)/totalSum_schooling) : 0;
            setList.push([academy, studyingRate]);
        });
        setList = setList.sort((a,b) => parseFloat(b[1]) - parseFloat(a[1])).map(item => item[0]);
        categories = [...setList];
        // console.log(categories);
        // 計算每個學院的數據
        chartData = categories.map(academy => {
            const academyData = data.filter(item => item.academy === academy);
            return {
                category: academy,
                studying: academyData.reduce((sum, item) => sum + parseInt(item.studying || 0), 0),
                quit: academyData.reduce((sum, item) => sum + parseInt(item.quit || 0), 0),
                suspend: academyData.reduce((sum, item) => sum + parseInt(item.suspend || 0), 0)
            };
        });
    } else if (xAxis === 'department') {
        // 獲取所有系所並排序
        // categories = [...new Set(data.map(item => item.department))].sort();
        var categories_or = [...new Set(data.map(item => item.department))].sort();
        var setList = [];
        categories_or.forEach(department =>  {
            var departmentData = data.filter(item => item.department == department);
            var totalSum_schooling = departmentData.reduce((sum, item) => sum + parseInt(item.studying || 0), 0) + departmentData.reduce((sum, item) => sum + parseInt(item.quit || 0), 0) + departmentData.reduce((sum, item) => sum + parseInt(item.suspend || 0), 0);
            var studyingRate = totalSum_schooling ? (departmentData.reduce((sum, item) => sum + parseInt(item.studying || 0), 0)/totalSum_schooling) : 0;
            setList.push([department, studyingRate]);
        });
        setList = setList.sort((a,b) => parseFloat(b[1]) - parseFloat(a[1])).map(item => item[0]);
        categories = [...setList];
        
        // 計算每個系所的數據
        chartData = categories.map(department => {
            const departmentData = data.filter(item => item.department === department);
            return {
                category: department,
                studying: departmentData.reduce((sum, item) => sum + parseInt(item.studying || 0), 0),
                quit: departmentData.reduce((sum, item) => sum + parseInt(item.quit || 0), 0),
                suspend: departmentData.reduce((sum, item) => sum + parseInt(item.suspend || 0), 0)
            };
        });
    } else if (xAxis === 'pipeline') {
        // 獲取所有入學管道並排序
        // categories = [...new Set(data.map(item => item.pipeline))].sort();
        const priorityPipelines = ['申請入學', '分科測驗', '繁星推薦'];
        const otherPipelines = [...new Set(data.map(item => item.pipeline))].filter(p => !priorityPipelines.includes(p)).sort();
        // categories = [...priorityPipelines, ...otherPipelines];
        
        var setList = [];
        var setList_3B = [];
        var setList_else = [];

        priorityPipelines.forEach(pipeline => {
            var pipelineData = data.filter(item => item.pipeline == pipeline);
            var totalSum_schooling = pipelineData.reduce((sum, item) => sum + parseInt(item.studying || 0), 0) + pipelineData.reduce((sum, item) => sum + parseInt(item.quit || 0), 0) + pipelineData.reduce((sum, item) => sum + parseInt(item.suspend || 0), 0);
            var studyingRate = totalSum_schooling ? (pipelineData.reduce((sum, item) => sum + parseInt(item.studying || 0), 0)/totalSum_schooling) : 0;
            setList_3B.push([pipeline, studyingRate]);
        });
        otherPipelines.forEach(pipeline => {
            var pipelineData = data.filter(item => item.pipeline == pipeline);
            var totalSum_schooling = pipelineData.reduce((sum, item) => sum + parseInt(item.studying || 0), 0) + pipelineData.reduce((sum, item) => sum + parseInt(item.quit || 0), 0) + pipelineData.reduce((sum, item) => sum + parseInt(item.suspend || 0), 0);
            var studyingRate = totalSum_schooling ? (pipelineData.reduce((sum, item) => sum + parseInt(item.studying || 0), 0)/totalSum_schooling) : 0;
            setList_else.push([pipeline, studyingRate]);
        })

        // console.log(setList);
        // console.log(setList_3B.sort((a,b) => parseFloat(b[1]) - parseFloat(a[1])).map(item => item[0]));
        // console.log(setList_else.sort((a,b) => parseFloat(b[1]) - parseFloat(a[1])).map(item => item[0]));
        var catList_3B = setList_3B.sort((a,b) => parseFloat(b[1]) - parseFloat(a[1])).map(item => item[0]);
        var catList_else = setList_else.sort((a,b) => parseFloat(b[1]) - parseFloat(a[1])).map(item => item[0]);
        categories = [...catList_3B, ...catList_else];

        // 計算每個入學管道的數據
        chartData = categories.map(pipeline => {
            const pipelineData = data.filter(item => item.pipeline === pipeline);
            var totalSum_schooling = pipelineData.reduce((sum, item) => sum + parseInt(item.studying || 0), 0) + pipelineData.reduce((sum, item) => sum + parseInt(item.quit || 0), 0) + pipelineData.reduce((sum, item) => sum + parseInt(item.suspend || 0), 0);
            var studyingRate = totalSum_schooling ? (pipelineData.reduce((sum, item) => sum + parseInt(item.studying || 0), 0)/totalSum_schooling).toFixed(2) : 0;
            setList.push([pipeline, studyingRate]);
            return {
                category: pipeline,
                studying: pipelineData.reduce((sum, item) => sum + parseInt(item.studying || 0), 0),
                quit: pipelineData.reduce((sum, item) => sum + parseInt(item.quit || 0), 0),
                suspend: pipelineData.reduce((sum, item) => sum + parseInt(item.suspend || 0), 0)
            };
        });
    } else {
        // 原有的學年度處理邏輯
        categories = [...new Set(data.map(item => item.school_year))].sort();
        chartData = categories.map(year => {
            const yearData = data.filter(item => item.school_year === year);
            return {
                category: year,
                studying: yearData.reduce((sum, item) => sum + parseInt(item.studying || 0), 0),
                quit: yearData.reduce((sum, item) => sum + parseInt(item.quit || 0), 0),
                suspend: yearData.reduce((sum, item) => sum + parseInt(item.suspend || 0), 0)
            };
        });
        // console.log(categories);//年分
        // console.log(chartData);//表格資料
    }

    // 修改数据处理逻辑，计算百分比
    chartData = chartData.map(d => {
        const total = d.studying + d.quit + d.suspend;
        return {
            category: d.category,
            studying: ((d.studying / total) * 100).toFixed(2),
            quit: ((d.quit / total) * 100).toFixed(2),
            suspend: ((d.suspend / total) * 100).toFixed(2),
            // 保存原始数据用于tooltip显示
            raw: {
                studying: d.studying,
                quit: d.quit,
                suspend: d.suspend,
                total: total
            }
        };
    });

    var fontsize;
    if (categories.length > 20) {
        fontsize = 9;
    } else if (categories.length >= 10) {
        fontsize = 12;
    } else {
        fontsize = 14;
    }

    // 創建圖表
    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: categories,
            datasets: [
                {
                    label: '在學率',
                    data: chartData.map(d => d.studying),
                    backgroundColor: chartData.map(d => {
                        return (d.category === highlightCollege || d.category === highlightDepartment) ? 
                            'rgba(75, 192, 192, 1.0)' : 
                            'rgba(75, 192, 192, 0.6)';  // 透明度改为 0.6
                    }),
                    borderColor: '#ffffff',  // 边框改为白色
                    borderWidth: 0.5,
                    stack: 'Stack 0',
                    borderSkipped: false,
                    borderRadius: 0
                },
                {
                    label: '退學率',
                    data: chartData.map(d => d.quit),
                    backgroundColor: chartData.map(d => {
                        return (d.category === highlightCollege || d.category === highlightDepartment) ? 
                            'rgba(255, 99, 132, 1.0)' : 
                            'rgba(255, 99, 132, 0.6)';  // 透明度改为 0.6
                    }),
                    borderColor: '#ffffff',  // 边框改为白色
                    borderWidth: 0.5,
                    stack: 'Stack 0',
                    borderSkipped: false,
                    borderRadius: 0
                },
                {
                    label: '休學率',
                    data: chartData.map(d => d.suspend),
                    backgroundColor: chartData.map(d => {
                        return (d.category === highlightCollege || d.category === highlightDepartment) ? 
                            'rgba(255, 159, 64, 1.0)' : 
                            'rgba(255, 159, 64, 0.6)';  // 透明度改为 0.6
                    }),
                    borderColor: '#ffffff',  // 边框改为白色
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
                    grid: {
                        display: false       // 移除网格线
                    },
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
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.dataset.label;
                            const percentage = parseFloat(context.raw).toFixed(2);
                            const rawData = chartData[context.dataIndex].raw;
                            let actualValue;
                            
                            switch(label) {
                                case '在學率':
                                    actualValue = rawData.studying;
                                    break;
                                case '退學率':
                                    actualValue = rawData.quit;
                                    break;
                                case '休學率':
                                    actualValue = rawData.suspend;
                                    break;
                            }
                            
                            return `${label}: ${actualValue}人 (${percentage}%)`;
                        }
                    }
                }
            },
            // 移除动画设置，使用默认动画效果
            // animation: {
            //     duration: 0
            // }
        }
    });

    // 保存圖表實例
    chartInstances.department[canvasId] = chart;
}

function drawPieChart(data, options, canvasId, title) {
    const ctx = document.getElementById(canvasId).getContext('2d');
    
    // 計算總數
    const total = {
        studying: data.reduce((sum, item) => sum + parseInt(item.studying || 0), 0),
        quit: data.reduce((sum, item) => sum + parseInt(item.quit || 0), 0),
        suspend: data.reduce((sum, item) => sum + parseInt(item.suspend || 0), 0)
    };
    
    const totalStudents = total.studying + total.quit + total.suspend;
    
    // 計算百分比
    const percentages = {
        studying: ((total.studying / totalStudents) * 100).toFixed(1),
        quit: ((total.quit / totalStudents) * 100).toFixed(1),
        suspend: ((total.suspend / totalStudents) * 100).toFixed(1)
    };

    // 創建圖表
    const chart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['在學', '退學', '休學'],
            datasets: [{
                data: [total.studying, total.quit, total.suspend],
                backgroundColor: [
                    'rgba(75, 192, 192, 0.6)',    // 透明度改为 0.6
                    'rgba(255, 99, 132, 0.6)',    // 透明度改为 0.6
                    'rgba(255, 159, 64, 0.6)'     // 透明度改为 0.6
                ],
                borderColor: '#ffffff',  // 边框改为白色
                borderWidth: 0.5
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
                legend: {
                    position: 'top'
                },
                title: {
                    display: false
                }
            }
        }
    });

    // 保存圖表實例
    chartInstances.department[canvasId] = chart;
}

function drawLineChart(data, options, canvasId, title) {
    // 實現折線圖邏輯
    // ...
}

// 在文檔加載完成後初始化
$(document).ready(initialize);
    
// 將需要的函數暴露到全局
window.alltable = alltable;
window.parttable = parttable;
})();

// 修改事件監聽器
$(document).ready(function() {
    $('#departmentSituationModal').on('shown.bs.modal', function () {
        // console.log('Modal shown'); // 調試日誌
        parttable();
    });

    $('#schoolingXAxisSelect').on('change', function() {
        // console.log('X-axis selection changed'); // 調試日誌
        parttable();
    });
});

// 添加獲取標題的函數
function getSchoolingSituationTitle() {
    let $table = $('#table5');
    let schoolYear = $table.find('select.bootstrap-table-filter-control-school_year').val();
    let academy = $table.find('select.bootstrap-table-filter-control-academy').val();
    let department = $table.find('select.bootstrap-table-filter-control-department').val();
    let pipeline = $table.find('select.bootstrap-table-filter-control-pipeline').val();
    
    let title = "";
    
    // 如果沒有選擇任何條件
    if(!schoolYear && !academy && !department && !pipeline) {
        return "全校就學狀況";
    }

    // 根據選擇的條件組合標題
    if(schoolYear) {
        if(academy && !department) {
            title = `${schoolYear}學年度 ${academy}`;
        } else if(!academy && department) {
            title = `${schoolYear}學年度 ${department}`;
        } else if(academy && department) {
            title = `${schoolYear}學年度 ${academy} ${department}`;
        } else {
            title = `${schoolYear}學年度 全校`;
        }
    } else if(academy) {
        if(department) {
            title = `${academy} ${department}`;
        } else {
            title = academy;
        }
    } else if(department) {
        title = department;
    }

    if(pipeline) {
        title += ` ${pipeline}`;
    }

    return "外層篩選：" + title ;
}

// 在篩選條件改變時更新標題
$(document).on('change', '.bootstrap-table-filter-control-school_year, .bootstrap-table-filter-control-academy, .bootstrap-table-filter-control-department, .bootstrap-table-filter-control-pipeline', function() {
    $('#departmentModalTitle').text(getSchoolingSituationTitle());
});

// 在 modal 顯示時更新標題
$(document).on('shown.bs.modal', '#departmentSituationModal', function() {
    $('#departmentModalTitle').text(getSchoolingSituationTitle());
});
</script>
