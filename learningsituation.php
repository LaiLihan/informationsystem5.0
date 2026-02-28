<div class="mt-3 font-weight-bold" style="display: flex; justify-content: space-between; align-items: center;">
    <p style="font-size: 30px; margin: 0; margin: bottom 5px;">全校跨領域學習情況</p>
    <p style="margin: 0; margin: bottom 5px; color: rgb(45, 172, 183);">*113學年度資料於114-1學期提供</p>
</div>

<!-- 工具列，包含按鈕 -->
<div id="tableToolbarLS" class="d-flex">
    <button type="button" onclick="LS()" class="btn btn-info custom-btn" data-bs-toggle="modal" data-bs-target="#learningSituation_modal1">
        產生OLAP圖表
    </button>
    &nbsp;
    &nbsp;
    <button type="button" class="btn btn-info custom-btn-example" data-bs-toggle="modal" data-bs-target="#learningsituation_example">
        <i class="bi bi-info-circle"></i>&nbsp範例
    </button>
</div>

<!-- 表格區域 -->
<div class="row">
    <div class="col">
        <table id="learningSituationTable"
            data-toolbar="#tableToolbarLS"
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
                    <th data-field="academy" data-filter-control="select" data-sortable="true">學院</th>
                    <th data-field="department" data-filter-control="select" data-sortable="true">學系</th>
                    <th data-field="pipeline" data-filter-control="select" data-sortable="true">入學管道</th>
                    <th data-field="double" data-filter-control="input" data-sortable="true">雙主修比例</th>
                    <th data-field="minor" data-filter-control="input" data-sortable="true">輔系比例</th>
                    <th data-field="program" data-filter-control="input" data-sortable="true">學分學程比例</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- OLAP圖表 Modal -->
<div class="modal fade" id="learningSituation_modal1" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content atab">
            <div class="modal-header">
                <h5 class="modal-title" id="learningSituation_modal_title">全校各系所跨領域學習情況圖表OLAP</h5>
                <button type="button" class="btn-close bc cbtn" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="form-group mb-3">
                    <label for="xAxisSelect_LS">交叉分析篩選：</label>
                    <select id="xAxisSelect_LS" class="form-control">
                        <option value="school_year">學年度</option>
                        <option value="academy">學院</option>
                        <option value="department">系所</option>
                        <option value="pipeline">入學管道</option>
                    </select>
                </div>
                <div class="row d-flex justify-content-center" id="learningSituation_rate1"></div>
            </div>
            <div class="modal-footer d-flex justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">關閉</button>
            </div>
        </div>
    </div>
</div>

<!-- 一般圖表 Modal -->
<div class="modal fade" id="learningSituation_modal" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content atab">
            <div class="modal-header">
                <h5 class="modal-title">全校各系所跨領域學習情況圖表</h5>
                <button type="button" class="btn-close bc cbtn" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row d-flex justify-content-center" id="learningSituation_rate"></div>
            </div>
            <div class="modal-footer d-flex justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">關閉</button>
            </div>
        </div>
    </div>
</div>


<!-- example展示 -->
<div class="modal fade" id="learningsituation_example" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg"> <!-- 將 modal-dialog 的 class 修改為 modal-lg -->
        <div class="modal-content atab" style="overflow-y: auto;">
            <div class="modal-header">
                <h5 class="modal-title">【OLAP 使用範例】</h5>
                <button type="button" class="btn-close bc cbtn" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 class="mb-4 text-center">OLAP（Online analytical processing, 線上分析處理）說明</h4>
                <h6 class="mb-4 mx-2" style="line-height: 1.8;">使用者可以先篩選想看的條件（Z軸），再進一步挑選要比較的類型 (X軸)，產生註冊率 (Y軸) 分析圖。</h6>
                <img src="pics/example/OLAP_table3.png" alt="範例圖表" class="img-fluid mb-4 w-100">
                <div class="mb-4 accordion" id="accordionExample">
                    <!-- 第一項 -->
                    <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                        範例一：分析單一年度單一學系各入學管道新生雙主修、輔系與修習學分學程比例
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <h6 class="mb-3">案例：「112」學年度「統計資訊學系」各入學管道新生跨領域學習比例<br>
                            分析意義：「比較112學年度統計資訊系各入學管道新生雙主修、輔系與修習學分學程比例」<br>
                            ．Z軸：學年度 = 112 、學系 = 統計資訊學系<br>
                            ．X軸：入學管道<br>
                            ．Y軸：雙主修、輔系與修習學分學程比例</h6>
                            <p>以下是操作示範影片：</p>
                            <video id="video" controls style="width:100%">
                                <source src="upload/teaching/跨領域範例一影片.mp4" type="video/mp4">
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
                         範例二：分析單一年度指定學院各系所申請入學新生雙主修、輔系與修習學分學程比例
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <h6 class="mb-3">案例：「112」學年度「管理學院」各系所「申請入學」新生跨領域學習比例<br>
                            分析意義：「比較112學年度管理學院5系申請入學管道新生雙主修、輔系與修習學分學程比例」<br>
                            ．Z軸：學年度 = 112 、學院 = 管理學院、入學管道 = 申請入學<br>
                            ．X軸：系所<br>
                            ．Y軸：雙主修、輔系與修習學分學程比例</h6>
                            <p>以下是操作示範影片：</p>
                            <video id="video" controls style="width:100%">
                                <source src="upload/teaching/跨領域範例二影片.mp4" type="video/mp4">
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
let fullData_LS = [];

// 後面兩個顏色要重調，因為顏色太相近
let color_LS = [
    'rgba(75, 192, 192, 0.6)',  // 綠色
    'rgba(255, 99, 132, 0.6)',  // 紅色
    'rgba(255, 159, 64, 0.6)'   // 橙色
];

// 初始化
$(document).ready(function() {
    let $table = $('#learningSituationTable');
    
    // 獲取數據
    $.ajax({
        type: "GET",
        url: "php/gettable.php",
        data: {
            name: 'learning'
        },
        dataType: 'json',
        success: function(response) {
            fullData_LS = response;
            $table.bootstrapTable({ data: response });
        },
        error: function() {
            alert("獲取數據錯誤");
        }
    });

    // 添加 X 軸選擇的事件監聽器
    $('#xAxisSelect_LS').on('change', function() {
        // console.log('X axis changed to:', $(this).val());  // 添加調試日誌
        LS();
    });
});

// 產生全校性和各系院圖表
function generateLearningSituationChart(type) {
    const chartContainer = $('#learningSituation_rate');
    chartContainer.empty();
    
    if (type === '全校') {
        // 全校性圖表
        const chartData = processSchoolData(fullData_LS);
        const canvasId = 'schoolLearningChart';
        
        chartContainer.append(`
            <div class="col-12">
            <div style="height: 400px;">
                    <canvas id="${canvasId}"></canvas>
                </div>
                <h6 class="text-center mt-2 mb-5">全校跨領域學習比例(%)</h6>
            </div>
        `);
        
        drawPieChart(chartData, {}, canvasId);
        
    } else {
        // 各系院圖表
        const processedData = processDepartmentData(fullData_LS);
        processedData.forEach((data, index) => {
            const canvasId = `learningChart_${index}`;
            
            chartContainer.append(`
                <div class="col-12 mb-4">
            <div style="height: 400px;">
                        <canvas id="${canvasId}"></canvas>
            </div>
                </div>
            `);
            
            drawBarChart(data.data, {
                title: data.title,
                xAxis: data.xAxis
            }, canvasId);
        });
    }
}

// 修改 LS 函數
function LS() {
    const xAxis = $('#xAxisSelect_LS').val();
    const container = $('#learningSituation_rate1');
    container.empty();
    
    const filteredData = getFilteredData_LS();
    
    // 獲取篩選條件
    const selectedYear = $('#learningSituationTable').find('select.bootstrap-table-filter-control-school_year').val();
    const selectedAcademy = $('#learningSituationTable').find('select.bootstrap-table-filter-control-academy').val();
    const selectedDepartment = $('#learningSituationTable').find('select.bootstrap-table-filter-control-department').val();
    const selectedPipeline = $('#learningSituationTable').find('select.bootstrap-table-filter-control-pipeline').val();

    // 更新模態框標題
    const titleText = getLearningSituationTitle();
    $('#learningSituation_modal_title').text(titleText);

    // Case 1: 都不選 + X軸：學年度
    if (!selectedYear && !selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'school_year') {
        // 1. 全校整體圖
        createChartSection('歷年全校跨領域學習狀況', filteredData, drawStackedBarChart);
        
        // 加入各學年度的圓餅圖
        const years = [...new Set(filteredData.map(item => item.school_year))].sort();
        years.forEach(year => {
            const yearData = filteredData.filter(item => item.school_year === year);
            createChartSection(
                `${year}學年度跨領域學習狀況`,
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
                `歷年${academy}跨領域學習狀況`,
                academyData,
                drawStackedBarChart
            );
            // 加入該學院各學年度的圓餅圖
            years.forEach(year => {
                const yearAcademyData = academyData.filter(item => item.school_year === year);
                if (yearAcademyData.length > 0) {
                    createChartSection(
                        `${year}學年度${academy}跨領域學習狀況`,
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
                `歷年${pipeline}跨領域學習狀況`,
                pipelineData,
                drawStackedBarChart
            );
            // 加入該入學管道各學年度的圓餅圖
            years.forEach(year => {
                const yearPipelineData = pipelineData.filter(item => item.school_year === year);
                if (yearPipelineData.length > 0) {
                    createChartSection(
                        `${year}學年度${pipeline}跨領域學習狀況`,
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
            '總計(109-112學年度)-全校各學院跨領域學習狀況',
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
                `${year}學年度各學院跨領域學習狀況`,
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
                `總計(109-112學年度)-${academy}各系所跨領域學習狀況`,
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
                        `${year}學年度${academy}各系所跨領域學習狀況`,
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
                        `總計(109-112學年度)-${academy} ${pipeline}各系所跨領域學習狀況`,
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
            '總計(109-112學年度)-全校各入學管道跨領域學習狀況',
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 各學年度的入學管道比較
        const years = [...new Set(filteredData.map(item => item.school_year))].sort();
        years.forEach(year => {
            const yearData = filteredData.filter(item => item.school_year === year);
            createChartSection(
                `${year}學年度各入學管道跨領域學習狀況`,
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
                `總計(109-112學年度)-${academy}各入學管道跨領域學習狀況`,
                academyData,
                drawStackedBarChart,
                {xAxis}
            );

            // 4. 該學院各系所的入學管道比較
            const departments = [...new Set(academyData.map(item => item.department))].sort();
            departments.forEach(dept => {
                const deptData = academyData.filter(item => item.department === dept);
                createChartSection(
                    `總計(109-112學年度)-${academy}-${dept}各入學管道跨領域學習狀況`,
                    deptData,
                    drawStackedBarChart,
                    {xAxis}
                );
            });
        });
    }
    
    // Case 5: 選學年度 + X軸：學年度
    else if (selectedYear && !selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'school_year') {
        // 1. 全校整體比較
        createChartSection(
            `${selectedYear}學年度全校跨領域學習狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 各學院比較
        const academies = [...new Set(filteredData.map(item => item.academy))].sort();
        academies.forEach(academy => {
            const academyData = filteredData.filter(item => item.academy === academy);
            createChartSection(
                `${selectedYear}學年度${academy}跨領域學習狀況`,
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
                    `${selectedYear}學年度${dept}跨領域學習狀況`,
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
                `${selectedYear}學年度${pipeline}跨領域學習狀況`,
                pipelineData,
                drawStackedBarChart,
                {xAxis: 'school_year'}  // 確保 X 軸是學年度
            );

            // 該入學管道的各學院比較
            academies.forEach(academy => {
                const academyPipelineData = pipelineData.filter(item => item.academy === academy);
                if (academyPipelineData.length > 0) {
                    createChartSection(
                        `${selectedYear}學年度${pipeline}-${academy}跨領域學習狀況`,
                        academyPipelineData,
                        drawStackedBarChart,
                        {xAxis: 'school_year'}  // 確保 X 軸是學年度
                    );
                }
            });
        });
    }

    // Case 6: 選學年度 + X軸：學院
    else if (selectedYear && !selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'academy') {
        // 1. 全校各學院比較
        createChartSection(
            `${selectedYear}學年度各學院跨領域學習狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 各入學管道的學院比較
        const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
        pipelines.forEach(pipeline => {
            const pipelineData = filteredData.filter(item => item.pipeline === pipeline);
            createChartSection(
                `${selectedYear}學年度${pipeline}各學院跨領域學習狀況`,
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
                `${selectedYear}學年度${academy}各系所跨領域學習狀況`,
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
                        `${selectedYear}學年度${academy}-${pipeline}各系所跨領域學習狀況`,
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
            `${selectedYear}學年度各入學管道跨領域學習狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 各學院的入學管道比較
        const academies = [...new Set(filteredData.map(item => item.academy))].sort();
        academies.forEach(academy => {
            const academyData = filteredData.filter(item => item.academy === academy);
            createChartSection(
                `${selectedYear}學年度${academy}各入學管道跨領域學習狀況`,
                academyData,
                drawStackedBarChart,
                {xAxis}
            );

            // 3. 該學院各系所的入學管道比較
            const departments = [...new Set(academyData.map(item => item.department))].sort();
            departments.forEach(dept => {
                const deptData = academyData.filter(item => item.department === dept);
                createChartSection(
                    `${selectedYear}學年度${academy}${dept}各入學管道跨領域學習狀況`,
                    deptData,
                    drawStackedBarChart,
                    {xAxis}
                );
            });
        });
    }
    
    // Case 9: 選學院 + X軸：學年度
    else if (!selectedYear && selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'school_year') {
        // 1. 該學院整體歷年比較
        createChartSection(
            `歷年${selectedAcademy}跨領域學習狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 該學院各系所比較
        const departments = [...new Set(filteredData.map(item => item.department))].sort();
        departments.forEach(dept => {
            const deptData = filteredData.filter(item => item.department === dept);
            createChartSection(
                `歷年${dept}跨領域學習狀況`,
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
                `歷年${selectedAcademy}-${pipeline}跨領域學習狀況`,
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
            url: 'php/gettable.php',
            type: 'GET',
            data: {
                name: 'learning'
            },
            dataType: 'json',
            success: function(originalData) {
                // 2. 先顯示總計圖
                createChartSection(
                    `總計(109-112學年度)-全校各學院跨領域學習狀況`,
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
                        `${year}學年度全校各學院跨領域學習狀況`,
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
            `總計(109-112學年度)-${selectedAcademy}各系所跨領域學習狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 各學年度的系所比較
        const years = [...new Set(filteredData.map(item => item.school_year))].sort();
        years.forEach(year => {
            const yearData = filteredData.filter(item => item.school_year === year);
            createChartSection(
                `${year}學年度${selectedAcademy}各系所跨領域學習狀況`,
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
                `總計(109-112學年度)-${selectedAcademy}${pipeline}各系所跨領域學習狀況`,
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
            `總計(109-112學年度)-${selectedAcademy}各入學管道跨領域學習狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 各學年度的入學管道比較
        const years = [...new Set(filteredData.map(item => item.school_year))].sort();
        years.forEach(year => {
            const yearData = filteredData.filter(item => item.school_year === year);
            createChartSection(
                `${year}學年度${selectedAcademy}各入學管道跨領域學習狀況`,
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
                `總計(109-112學年度)-${selectedAcademy}${dept}各入學管道跨領域學習狀況`,
                deptData,
                drawStackedBarChart,
                {xAxis}
            );
        });
    }
    
    // Case 13: 選系所 + X軸：學年度
    else if (!selectedYear && !selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'school_year') {

        // 1. 該系所整體比較
        createChartSection(
            `${selectedDepartment}歷年跨領域學習狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 該系所各入學管道比較
        const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
        pipelines.forEach(pipeline => {
            const pipelineData = filteredData.filter(item => item.pipeline === pipeline);
            createChartSection(
                `歷年${selectedDepartment}${pipeline}跨領域學習狀況`,
                pipelineData,
                drawStackedBarChart,
                {xAxis}
            );
        });
    }

    // Case 14: 選系所 + X軸：學院
    else if (!selectedYear && !selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'academy') {
        // 1. 獲取完整的原始數據
        $.ajax({
            url: 'php/gettable.php',
            type: 'GET',
            data: {
                name: 'learning'
            },
            dataType: 'json',
            success: function(originalData) {
                // 2. 找出該系所屬的學院
                const academyOfDept = originalData.find(item => item.department === selectedDepartment)?.academy;
                
                // 3. 取得該學院的所有資料
                const academyData = originalData.filter(item => item.academy === academyOfDept);
                
                // 4. 用系所作為 x 軸來比較該學院內的各系
                createChartSection(
                    `總計(109-112學年度)-${academyOfDept}各系所跨領域學習狀況`,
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

    // Case 15: 選系所 + X軸：系所
    else if (!selectedYear && !selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'department') {
        // 1. 該系所整體狀況
        createChartSection(
            `總計(109-112學年度)-${selectedDepartment}跨領域學習狀況`,
            filteredData,
            drawPieChart
        );

        // 2. 分學年度顯示系所狀況
        const years = [...new Set(filteredData.map(item => item.school_year))].sort();
        years.forEach(year => {
            const yearData = filteredData.filter(item => item.school_year === year);
            createChartSection(
                `${year}學年度${selectedDepartment}跨領域學習狀況`,
                yearData,
                drawPieChart
            );
        });
    }

    // Case 16: 選系所 + X軸：入學管道
    else if (!selectedYear && !selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'pipeline') {
        // 1. 該系所各入學管道比較
        createChartSection(
            `總計(109-112學年度)-${selectedDepartment}各入學管道跨領域學習狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 各學年度的入學管道比較
        const years = [...new Set(filteredData.map(item => item.school_year))].sort();
        years.forEach(year => {
            const yearData = filteredData.filter(item => item.school_year === year);
            createChartSection(
                `${year}學年度${selectedDepartment}各入學管道跨領域學習狀況`,
                yearData,
                drawStackedBarChart,
                {xAxis}
            );
        });
    }

    // Case 17: 選入學管道 + X軸：學年度
    else if (!selectedYear && !selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'school_year') {
        // 1. 該入學管道整體比較
        createChartSection(
            `全校${selectedPipeline}跨領域學習狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 該入學管道各學院比較
        const academies = [...new Set(filteredData.map(item => item.academy))].sort();
        academies.forEach(academy => {
            const academyData = filteredData.filter(item => item.academy === academy);
            createChartSection(
                `總計(109-112學年度)-${selectedPipeline}${academy}跨領域學習狀況`,
                academyData,
                drawStackedBarChart,
                {xAxis}
            );

            // 3. 該學院各系所比較
            const departments = [...new Set(academyData.map(item => item.department))].sort();
            departments.forEach(dept => {
                const deptData = academyData.filter(item => item.department === dept);
                createChartSection(
                    `總計(109-112學年度)-${selectedPipeline}${academy}${dept}跨領域學習狀況`,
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
            `總計(109-112學年度)-${selectedPipeline}各學院跨領域學習狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 各學年度的學院比較
        const years = [...new Set(filteredData.map(item => item.school_year))].sort();
        years.forEach(year => {
            const yearData = filteredData.filter(item => item.school_year === year);
            createChartSection(
                `${year}學年度${selectedPipeline}各學院跨領域學習狀況`,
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
                `總計(109-112學年度)-${selectedPipeline}${academy}各系所跨領域學習狀況`,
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
                        `${year}學年度${selectedPipeline}${academy}各系所跨領域學習狀況`,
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
            `總計(109-112學年度)-全校${selectedPipeline}跨領域學習狀況`,
            filteredData,
            drawPieChart
        );

        // 2. 分學年度顯示入學管道狀況
        const years = [...new Set(filteredData.map(item => item.school_year))].sort();
        years.forEach(year => {
            const yearData = filteredData.filter(item => item.school_year === year);
            createChartSection(
                `${year}學年度全校${selectedPipeline}跨領域學習狀況`,
                yearData,
                drawPieChart
            );
        });
    }
    
    // Case 21-24: 選學年度+學院
    // Case 21: 選學年度+學院 + X軸：學年度
    else if (selectedYear && selectedAcademy && !selectedDepartment && !selectedPipeline && xAxis === 'school_year') {
        // 1. 該學院整體比較
        createChartSection(
            `${selectedYear}學年度${selectedAcademy}跨領域學習狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 該學院各系所比較
        const departments = [...new Set(filteredData.map(item => item.department))].sort();
        departments.forEach(dept => {
            const deptData = filteredData.filter(item => item.department === dept);
            createChartSection(
                `${selectedYear}學年度${dept}跨領域學習狀況`,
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
                `${selectedYear}學年度${selectedAcademy}${pipeline}跨領域學習狀況`,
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
            url: 'php/gettable.php',
            type: 'GET',
            data: {
                name: 'learning'
            },
            dataType: 'json',
            success: function(originalData) {
                // 2. 取得指定學年度的所有學院資料
                const yearData = originalData.filter(item => item.school_year === selectedYear);
                
                // 3. 用學院作為 x 軸來比較所有學院，並高亮選中的學院
                createChartSection(
                    `${selectedYear}學年度各學院跨領域學習狀況`,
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
            `${selectedYear}學年度${selectedAcademy}各系所跨領域學習狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 該學院各入學管道的系所比較
        const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
        pipelines.forEach(pipeline => {
            const pipelineData = filteredData.filter(item => item.pipeline === pipeline);
            createChartSection(
                `${selectedYear}學年度${selectedAcademy}${pipeline}各系所跨領域學習狀況`,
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
            `${selectedYear}學年度${selectedAcademy}各入學管道跨領域學習狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 該學院各系所的入學管道比較
        const departments = [...new Set(filteredData.map(item => item.department))].sort();
        departments.forEach(dept => {
            const deptData = filteredData.filter(item => item.department === dept);
            createChartSection(
                `${selectedYear}學年度${dept}各入學管道跨領域學習狀況`,
                deptData,
                drawStackedBarChart,
                {xAxis}
            );
        });
    }
    


    // Case 25-28: 選學院+入學管道
    // Case 25: 選學院+入學管道 + X軸：學年度
    else if (!selectedYear && selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'school_year') {

        // 1. 該學院該入學管道整體比較
        createChartSection(
            `歷年${selectedAcademy}${selectedPipeline}跨領域學習狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 該學院該入學管道各系所比較
        const departments = [...new Set(filteredData.map(item => item.department))].sort();
        departments.forEach(dept => {
            const deptData = filteredData.filter(item => item.department === dept);
            createChartSection(
                `歷年${selectedAcademy}${selectedPipeline}${dept}跨領域學習狀況`,
                deptData,
                drawStackedBarChart,
                {xAxis}
            );
        });
    }

    // Case 26: 選學院+入學管道 + X軸：學院
    else if (!selectedYear && selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'academy') {
        // 1. 獲取完整的原始數據
        $.ajax({
            url: 'php/gettable.php',
            type: 'GET',
            data: {
                name: 'learning'
            },
            dataType: 'json',
            success: function(originalData) {
                // 2. 只過濾入學管道條件，不過濾學院
                const pipelineData = originalData.filter(item => item.pipeline === selectedPipeline);
                
                // 3. 用學院作為 x 軸來比較所有學院，並高亮選中的學院
                createChartSection(
                    `總計(109-112學年度)-${selectedPipeline}各學院跨領域學習狀況`,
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
            url: 'php/gettable.php',
            type: 'GET',
            data: {
                name: 'learning'
            },
            dataType: 'json',
            success: function(originalData) {
                // 2. 過濾出該學院和入學管道的資料
                const filteredData = originalData.filter(item => 
                    item.academy === selectedAcademy && 
                    item.pipeline === selectedPipeline
                );
                
                // 3. 先顯示所有年度的總計圖
                createChartSection(
                    `總計(109-112學年度)-${selectedAcademy}${selectedPipeline}各系所跨領域學習狀況`,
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
                        `${year}學年度${selectedAcademy}${selectedPipeline}各系所跨領域學習狀況`,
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
            url: 'php/gettable.php',
            type: 'GET',
            data: {
                name: 'learning'
            },
            dataType: 'json',
            success: function(originalData) {
                // 2. 過濾出該學院和入學管道的資料
                const filteredData = originalData.filter(item => 
                    item.academy === selectedAcademy && 
                    item.pipeline === selectedPipeline
                );
                
                // 3. 先顯示所有年度的總計圖
                createChartSection(
                    `總計(109-112學年度)-${selectedAcademy}${selectedPipeline}跨領域學習狀況`,
                    filteredData,
                    drawPieChart
                );
                
                // 4. 獲取所有學年度
                const years = [...new Set(filteredData.map(item => item.school_year))].sort();
                
                // 5. 針對每個學年度創建圖表
                years.forEach(year => {
                    const yearData = filteredData.filter(item => item.school_year === year);
                    createChartSection(
                        `${year}學年度${selectedAcademy}${selectedPipeline}跨領域學習狀況`,
                        yearData,
                        drawPieChart
                    );
                });
            }
        });
    }

    // Case 29-32: 選學院+學系
    // Case 29: 選學院+學系 + X軸：學年度
    else if (!selectedYear && selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'school_year') {
        // 1. 該系所整體比較
        createChartSection(
            `歷年${selectedDepartment}跨領域學習狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );

        // 2. 該系所各入學管道比較
        const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
        pipelines.forEach(pipeline => {
            const pipelineData = filteredData.filter(item => item.pipeline === pipeline);
            createChartSection(
                `歷年${selectedDepartment}${pipeline}跨領域學習狀況`,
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
            url: 'php/gettable.php',
            type: 'GET',
            data: {
                name: 'learning'
            },
            dataType: 'json',
            success: function(originalData) {
                // 2. 過濾出該學院的資料 (不過濾系所)
                const academyData = originalData.filter(item => item.academy === selectedAcademy);
                
                // 3. 先顯示所有年度的總計圖
                createChartSection(
                    `總計(109-112學年度)-${selectedAcademy}各系所跨領域學習狀況`,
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
                        `${year}學年度${selectedAcademy}各系所跨領域學習狀況`,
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
            url: 'php/gettable.php',
            type: 'GET',
            data: {
                name: 'learning'
            },
            dataType: 'json',
            success: function(originalData) {
                // 2. 過濾出該系所的資料
                const deptData = originalData.filter(item => item.department === selectedDepartment);
                
                // 3. 先顯示所有年度的總計圖
                createChartSection(
                    `總計(109-112學年度)-${selectedDepartment}跨領域學習狀況`,
                    deptData,
                    drawPieChart
                );
                
                // 4. 獲取所有學年度
                const years = [...new Set(deptData.map(item => item.school_year))].sort();
                
                // 5. 針對每個學年度創建圖表
                years.forEach(year => {
                    const yearData = deptData.filter(item => item.school_year === year);
                    createChartSection(
                        `${year}學年度${selectedDepartment}跨領域學習狀況`,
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
            url: 'php/gettable.php',
            type: 'GET',
            data: {
                name: 'learning'
            },
            dataType: 'json',
            success: function(originalData) {
                // 2. 過濾出該系所的資料
                const deptData = originalData.filter(item => 
                    item.department === selectedDepartment
                );
                
                // 3. 先顯示所有年度的總計圖
                createChartSection(
                    `總計(109-112學年度)-${selectedDepartment}各入學管道跨領域學習狀況`,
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
                        `${year}學年度${selectedDepartment}各入學管道跨領域學習狀況`,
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
    else if (selectedYear && !selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'school_year') {
        // 1. 該系所整體比較
        createChartSection(
            `${selectedYear}學年度${selectedDepartment}跨領域學習狀況`,
            filteredData,
            drawPieChart
        );

        // 2. 該系所各入學管道比較
        const pipelines = [...new Set(filteredData.map(item => item.pipeline))].sort();
        pipelines.forEach(pipeline => {
            const pipelineData = filteredData.filter(item => item.pipeline === pipeline);
            createChartSection(
                `${selectedYear}學年度${selectedDepartment}${pipeline}跨領域學習狀況`,
                pipelineData,
                drawPieChart
            );
        });
    }

    // Case 34: 選學年度+學系 + X軸：學院
    else if (selectedYear && !selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'academy') {
        // 1. 獲取完整的原始數據
        $.ajax({
            url: 'php/gettable.php',
            type: 'GET',
            data: {
                name: 'learning'
            },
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
                    `${selectedYear}學年度${academyOfDept}各系所跨領域學習狀況`,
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
            `${selectedYear}學年度${selectedDepartment}跨領域學習狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 36: 選學年度+學系 + X軸：入學管道
    else if (selectedYear && !selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'pipeline') {
        // 1. 該系所各入學管道比較
        createChartSection(
            `${selectedYear}學年度${selectedDepartment}各入學管道跨領域學習狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );
    }

    // Case 37-40: 選學系+入學管道
    // Case 37: 選學系+入學管道 + X軸：學年度
    else if (!selectedYear && !selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'school_year') {
        // 1. 該系所該入學管道整體比較
        createChartSection(
            `歷年${selectedDepartment}${selectedPipeline}跨領域學習狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );
    }

    // Case 38: 選學系+入學管道 + X軸：學院
    else if (!selectedYear && !selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'academy') {
        // 1. 獲取完整的原始數據
        $.ajax({
            url: 'php/gettable.php',
            type: 'GET',
            data: {
                name: 'learning'
            },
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
                    `總計(109-112學年度)-${academyOfDept}${selectedPipeline}各系所跨領域學習狀況`,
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
                        `${year}學年度${academyOfDept}${selectedPipeline}各系所跨領域學習狀況`,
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
            url: 'php/gettable.php',
            type: 'GET',
            data: {
                name: 'learning'
            },
            dataType: 'json',
            success: function(originalData) {
                // 2. 過濾出該系所該入學管道的資料
                const deptData = originalData.filter(item => 
                    item.department === selectedDepartment && 
                    item.pipeline === selectedPipeline
                );
                
                // 3. 先顯示所有年度的總計圖
                createChartSection(
                    `總計(109-112學年度)-${selectedDepartment}${selectedPipeline}跨領域學習狀況`,
                    deptData,
                    drawPieChart
                );
                
                // 4. 獲取所有學年度
                const years = [...new Set(deptData.map(item => item.school_year))].sort();
                
                // 5. 針對每個學年度創建圖表
                years.forEach(year => {
                    const yearData = deptData.filter(item => item.school_year === year);
                    createChartSection(
                        `${year}學年度${selectedDepartment}${selectedPipeline}跨領域學習狀況`,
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
            url: 'php/gettable.php',
            type: 'GET',
            data: {
                name: 'learning'
            },
            dataType: 'json',
            success: function(originalData) {
                // 2. 過濾出該系所該入學管道的資料
                const deptData = originalData.filter(item => 
                    item.department === selectedDepartment && 
                    item.pipeline === selectedPipeline
                );
                
                // 3. 先顯示所有年度的總計圖
                createChartSection(
                    `總計(109-112學年度)-${selectedDepartment}${selectedPipeline}跨領域學習狀況`,
                    deptData,
                    drawPieChart
                );
                
                // 4. 獲取所有學年度
                const years = [...new Set(deptData.map(item => item.school_year))].sort();
                
                // 5. 針對每個學年度創建圖表
                years.forEach(year => {
                    const yearData = deptData.filter(item => item.school_year === year);
                    createChartSection(
                        `${year}學年度${selectedDepartment}${selectedPipeline}跨領域學習狀況`,
                        yearData,
                        drawPieChart
                    );
                });
            }
        });
    }

    // Case 41-44: 選學年度+入學管道
    // Case 41: 選學年度+入學管道 + X軸：學年度
    else if (selectedYear && !selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'school_year') {
        // 1. 該入學管道整體比較
        createChartSection(
            `${selectedYear}學年度全校${selectedPipeline}跨領域學習狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 42: 選學年度+入學管道 + X軸：學院
    else if (selectedYear && !selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'academy') {
        // 1. 該入學管道各學院比較
        createChartSection(
            `${selectedYear}學年度${selectedPipeline}各學院跨領域學習狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );
    }

    // Case 43: 選學年度+入學管道 + X軸：系所
    else if (selectedYear && !selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'department') {
        // 1. 獲取完整的原始數據
        $.ajax({
            url: 'php/gettable.php',
            type: 'GET',
            data: {
                name: 'learning'
            },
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
                        `${selectedYear}學年度${academy}各系所${selectedPipeline}跨領域學習狀況`,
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
            `${selectedYear}學年度全校${selectedPipeline}跨領域學習狀況`,
            filteredData,
            drawPieChart
        );
    }
    
    // Case 45-48: 選學年度+學院+入學管道
    // Case 45: 選學年度+學院+入學管道 + X軸：學年度
    else if (selectedYear && selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'school_year') {
        createChartSection(
            `${selectedYear}學年度${selectedAcademy}${selectedPipeline}跨領域學習狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 46: 選學年度+學院+入學管道 + X軸：學院
    else if (selectedYear && selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'academy') {
        createChartSection(
            `${selectedYear}學年度${selectedAcademy}${selectedPipeline}跨領域學習狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 47: 選學年度+學院+入學管道 + X軸：系所
    else if (selectedYear && selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'department') {
        createChartSection(
            `${selectedYear}學年度${selectedAcademy}${selectedPipeline}各系所跨領域學習狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );
    }

    // Case 48: 選學年度+學院+入學管道 + X軸：入學管道
    else if (selectedYear && selectedAcademy && !selectedDepartment && selectedPipeline && xAxis === 'pipeline') {
        createChartSection(
            `${selectedYear}學年度${selectedAcademy}${selectedPipeline}跨領域學習狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 49-52: 選學年度+學系+入學管道
    // Case 49: 選學年度+學系+入學管道 + X軸：學年度
    else if (selectedYear && !selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'school_year') {
        createChartSection(
            `${selectedYear}學年度${selectedDepartment}${selectedPipeline}跨領域學習狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 50: 選學年度+學系+入學管道 + X軸：學院
    else if (selectedYear && !selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'academy') {
        // 1. 獲取完整的原始數據
        $.ajax({
            url: 'php/gettable.php',
            type: 'GET',
            data: {
                name: 'learning'
            },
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
                    `${selectedYear}學年度${academyOfDept}各系所${selectedPipeline}跨領域學習狀況`,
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
            `${selectedYear}學年度${selectedDepartment}${selectedPipeline}跨領域學習狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 52: 選學年度+學系+入學管道 + X軸：入學管道
    else if (selectedYear && !selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'pipeline') {
        createChartSection(
            `${selectedYear}學年度${selectedDepartment}${selectedPipeline}跨領域學習狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 53-56: 選學院+學系+入學管道
    // Case 53: 選學院+學系+入學管道 + X軸：學年度
    else if (!selectedYear && selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'school_year') {
        // 1. 獲取完整的原始數據
        $.ajax({
            url: 'php/gettable.php',
            type: 'GET',
            data: {
                name: 'learning'
            },
            dataType: 'json',
            success: function(originalData) {
                // 2. 過濾出該系所該入學管道的資料
                const deptData = originalData.filter(item => 
                    item.department === selectedDepartment && 
                    item.pipeline === selectedPipeline
                );
                
                // 3. 顯示歷年比較圖
                createChartSection(
                    `歷年${selectedDepartment}${selectedPipeline}跨領域學習狀況`,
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
            url: 'php/gettable.php',
            type: 'GET',
            data: {
                name: 'learning'
            },
            dataType: 'json',
            success: function(originalData) {
                // 2. 過濾出該學院的資料
                const academyData = originalData.filter(item => 
                    item.academy === selectedAcademy
                );
                
                // 3. 顯示當前學年度的學院各系所比較圖
                createChartSection(
                    `總計(109-112學年度)-${selectedAcademy}各系所跨領域學習狀況`,
                    academyData,
                    drawStackedBarChart,
                    {
                        xAxis: 'department',
                        highlightDepartment: selectedDepartment
                    }
                );
                
                // 4. 顯示歷年學院各系所比較圖
                createChartSection(
                    `歷年${selectedAcademy}各系所跨領域學習狀況`,
                    academyData,
                    drawStackedBarChart,
                    {
                        xAxis: 'school_year',
                        highlightDepartment: selectedDepartment
                    }
                );
            }
        });
    }

    // Case 55: 選學院+學系+入學管道 + X軸：系所
    else if (!selectedYear && selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'department') {
        createChartSection(
            `總計(109-112學年度)-${selectedDepartment}${selectedPipeline}跨領域學習狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 56: 選學院+學系+入學管道 + X軸：入學管道
    else if (!selectedYear && selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'pipeline') {
        createChartSection(
            `總計(109-112學年度)-${selectedDepartment}${selectedPipeline}跨領域學習狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 57-60: 選學年度+學院+學系
    // Case 57: 選學年度+學院+學系 + X軸：學年度
    else if (selectedYear && selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'school_year') {
        createChartSection(
            `${selectedYear}學年度${selectedDepartment}跨領域學習狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 58: 選學年度+學院+學系 + X軸：學院
    else if (selectedYear && selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'academy') {
        // 1. 獲取完整的原始數據
        $.ajax({
            url: 'php/gettable.php',
            type: 'GET',
            data: {
                name: 'learning'
            },
            dataType: 'json',
            success: function(originalData) {
                // 2. 過濾出該學院該學年度的資料
                const academyData = originalData.filter(item => 
                    item.academy === selectedAcademy &&
                    item.school_year === selectedYear
                );
                
                // 3. 顯示該學年度的學院各系所比較圖
                createChartSection(
                    `${selectedYear}學年度${selectedAcademy}各系所跨領域學習狀況`,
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
            `${selectedYear}學年度${selectedDepartment}跨領域學習狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 60: 選學年度+學院+學系 + X軸：入學管道
    else if (selectedYear && selectedAcademy && selectedDepartment && !selectedPipeline && xAxis === 'pipeline') {
        createChartSection(
            `${selectedYear}學年度${selectedDepartment}各入學管道跨領域學習狀況`,
            filteredData,
            drawStackedBarChart,
            {xAxis}
        );
    }

    // Case 61-64: 選學年度+學院+學系+入學管道
    // Case 61: 選學年度+學院+學系+入學管道 + X軸：學年度
    else if (selectedYear && selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'school_year') {
        createChartSection(
            `${selectedYear}學年度${selectedDepartment}${selectedPipeline}跨領域學習狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 62: 選學年度+學院+學系+入學管道 + X軸：學院
    else if (selectedYear && selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'academy') {
        // 1. 獲取完整的原始數據
        $.ajax({
            url: 'php/gettable.php',
            type: 'GET',
            data: {
                name: 'learning'
            },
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
                    `${selectedYear}學年度${selectedAcademy}各系所${selectedPipeline}跨領域學習狀況`,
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
            `${selectedYear}學年度${selectedDepartment}${selectedPipeline}跨領域學習狀況`,
            filteredData,
            drawPieChart
        );
    }

    // Case 64: 選學年度+學院+學系+入學管道 + X軸：入學管道
    else if (selectedYear && selectedAcademy && selectedDepartment && selectedPipeline && xAxis === 'pipeline') {
        createChartSection(
            `${selectedYear}學年度${selectedDepartment}${selectedPipeline}跨領域學習狀況`,
            filteredData,
            drawPieChart
        );
    }
    
    // ... 需要我繼續列出其他 case 嗎？
    
    return chartData;
}

// 添加獲取標題的函數
function getLearningSituationTitle() {
    let $table = $('#learningSituationTable');
    let schoolYear = $table.find('select.bootstrap-table-filter-control-school_year').val();
    let academy = $table.find('select.bootstrap-table-filter-control-academy').val();
    let department = $table.find('select.bootstrap-table-filter-control-department').val();
    let pipeline = $table.find('select.bootstrap-table-filter-control-pipeline').val();
    
    let title = "";
    
    // 如果沒有選擇任何條件
    if(!schoolYear && !academy && !department && !pipeline) {
        return "全校跨領域學習情況";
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

    // 添加前綴
    return "外層篩選：" + title;
}

// 添加 createChartSection 函數
function createChartSection(title, data, chartFunction, options = {}) {
    const chartId = 'chart_' + Math.random().toString(36).substr(2, 9);
    const section = $(`
        <div class="col-12 mb-4">
            <div style="height: 400px;">
                <canvas id="${chartId}"></canvas>
            </div>
            <h6 class="text-center mt-2">${title}</h6>
            <hr class="chart-divider">
        </div>
    `);
    $('#learningSituation_rate1').append(section);
    
    // 處理數據格式
    const processedData = processChartData(data, title, options);
    chartFunction(processedData, { title: "" }, chartId);  // 不設置圖表標題
}

// 修改 processChartData 函數
function processChartData(data, title, options = {}) {
    // 如果是按學年度分組的堆疊條形圖
    if (options.xAxis === 'school_year') {
        const years = [...new Set(data.map(item => item.school_year))].sort();
        return {
            labels: years,
            datasets: [
                {
                    label: '雙主修',
                    data: years.map(year => {
                        const yearData = data.filter(item => item.school_year === year);
                        // 乘以 100 轉換成百分比
                        const average = yearData.reduce((sum, item) => sum + parseFloat(item.double || 0), 0) / yearData.length * 100;
                        return average.toFixed(2);
                    }),
                    backgroundColor: color_LS[0]
                },
                {
                    label: '輔系',
                    data: years.map(year => {
                        const yearData = data.filter(item => item.school_year === year);
                        const average = yearData.reduce((sum, item) => sum + parseFloat(item.minor || 0), 0) / yearData.length * 100;
                        return average.toFixed(2);
                    }),
                    backgroundColor: color_LS[1]
                },
                {
                    label: '學分學程',
                    data: years.map(year => {
                        const yearData = data.filter(item => item.school_year === year);
                        const average = yearData.reduce((sum, item) => sum + parseFloat(item.program || 0), 0) / yearData.length * 100;
                        return average.toFixed(2);
                    }),
                    backgroundColor: color_LS[2]
                }
            ]
        };
    }
    // 如果是按入學管道分組的堆疊條形圖
    else if (options.xAxis === 'pipeline') {
        const pipelines = [...new Set(data.map(item => item.pipeline))].sort();
        return {
            labels: pipelines,
            datasets: [
                {
                    label: '雙主修',
                    data: pipelines.map(pipeline => {
                        const pipelineData = data.filter(item => item.pipeline === pipeline);
                        return pipelineData.reduce((sum, item) => sum + parseFloat(item.double || 0), 0) / pipelineData.length * 100;
                    }),
                    backgroundColor: color_LS[0]
                },
                {
                    label: '輔系',
                    data: pipelines.map(pipeline => {
                        const pipelineData = data.filter(item => item.pipeline === pipeline);
                        return pipelineData.reduce((sum, item) => sum + parseFloat(item.minor || 0), 0) / pipelineData.length * 100;
                    }),
                    backgroundColor: color_LS[1]
                },
                {
                    label: '學分學程',
                    data: pipelines.map(pipeline => {
                        const pipelineData = data.filter(item => item.pipeline === pipeline);
                        return pipelineData.reduce((sum, item) => sum + parseFloat(item.program || 0), 0) / pipelineData.length * 100;
                    }),
                    backgroundColor: color_LS[2]
                }
            ]
        };
    }
    // 如果是按系所分組的堆疊條形圖
    else if (options.xAxis === 'department') {
        const departments = [...new Set(data.map(item => item.department))].sort();
        const highlightDepartment = options.highlightDepartment;
        
        return {
            labels: departments,
            datasets: [
                {
                    label: '雙主修',
                    data: departments.map(dept => {
                        const deptData = data.filter(item => item.department === dept);
                        return deptData.reduce((sum, item) => sum + parseFloat(item.double || 0), 0) / deptData.length * 100;
                    }),
                    backgroundColor: departments.map(dept => {
                        return dept === highlightDepartment ? 
                            'rgba(75, 192, 192, 1.0)' : 
                            'rgba(75, 192, 192, 0.6)';
                    })
                },
                {
                    label: '輔系',
                    data: departments.map(dept => {
                        const deptData = data.filter(item => item.department === dept);
                        return deptData.reduce((sum, item) => sum + parseFloat(item.minor || 0), 0) / deptData.length * 100;
                    }),
                    backgroundColor: departments.map(dept => {
                        return dept === highlightDepartment ? 
                            'rgba(255, 99, 132, 1.0)' : 
                            'rgba(255, 99, 132, 0.6)';
                    })
                },
                {
                    label: '學分學程',
                    data: departments.map(dept => {
                        const deptData = data.filter(item => item.department === dept);
                        return deptData.reduce((sum, item) => sum + parseFloat(item.program || 0), 0) / deptData.length * 100;
                    }),
                    backgroundColor: departments.map(dept => {
                        return dept === highlightDepartment ? 
                            'rgba(255, 159, 64, 1.0)' : 
                            'rgba(255, 159, 64, 0.6)';
                    })
                }
            ]
        };
    }
    // 如果是按學院分組的堆疊條形圖
    else if (options.xAxis === 'academy') {
        const academies = [...new Set(data.map(item => item.academy))].sort();
        const highlightCollege = options.highlightCollege;
        
        return {
            labels: academies,
            datasets: [
                {
                    label: '雙主修',
                    data: academies.map(academy => {
                        const academyData = data.filter(item => item.academy === academy);
                        return academyData.reduce((sum, item) => sum + parseFloat(item.double || 0), 0) / academyData.length * 100;
                    }),
                    backgroundColor: academies.map(academy => {
                        return academy === highlightCollege ? 
                            'rgba(75, 192, 192, 1.0)' : 
                            'rgba(75, 192, 192, 0.6)';
                    })
                },
                {
                    label: '輔系',
                    data: academies.map(academy => {
                        const academyData = data.filter(item => item.academy === academy);
                        return academyData.reduce((sum, item) => sum + parseFloat(item.minor || 0), 0) / academyData.length * 100;
                    }),
                    backgroundColor: academies.map(academy => {
                        return academy === highlightCollege ? 
                            'rgba(255, 99, 132, 1.0)' : 
                            'rgba(255, 99, 132, 0.6)';
                    })
                },
                {
                    label: '學分學程',
                    data: academies.map(academy => {
                        const academyData = data.filter(item => item.academy === academy);
                        return academyData.reduce((sum, item) => sum + parseFloat(item.program || 0), 0) / academyData.length * 100;
                    }),
                    backgroundColor: academies.map(academy => {
                        return academy === highlightCollege ? 
                            'rgba(255, 159, 64, 1.0)' : 
                            'rgba(255, 159, 64, 0.6)';
                    })
                }
            ]
        };
    }
    // 如果是歷年的堆疊條形圖
    else if (title.includes('歷年')) {
        const years = [...new Set(data.map(item => item.school_year))].sort();
        return {
            labels: years,
            datasets: [
                {
                    label: '雙主修',
                    data: years.map(year => {
                        const yearData = data.filter(item => item.school_year === year);
                        // 使用平均值而不是總和
                        return (yearData.reduce((sum, item) => sum + parseFloat(item.double || 0), 0) / yearData.length * 100).toFixed(2);
                    }),
                    backgroundColor: color_LS[0]
                },
                {
                    label: '輔系',
                    data: years.map(year => {
                        const yearData = data.filter(item => item.school_year === year);
                        return (yearData.reduce((sum, item) => sum + parseFloat(item.minor || 0), 0) / yearData.length * 100).toFixed(2);
                    }),
                    backgroundColor: color_LS[1]
                },
                {
                    label: '學分學程',
                    data: years.map(year => {
                        const yearData = data.filter(item => item.school_year === year);
                        return (yearData.reduce((sum, item) => sum + parseFloat(item.program || 0), 0) / yearData.length * 100).toFixed(2);
                    }),
                    backgroundColor: color_LS[2]
                }
            ]
        };
    }
    // 如果是圓餅圖
    else {
        const totals = {
            double: data.reduce((sum, item) => sum + parseFloat(item.double || 0), 0) / data.length,
            minor: data.reduce((sum, item) => sum + parseFloat(item.minor || 0), 0) / data.length,
            program: data.reduce((sum, item) => sum + parseFloat(item.program || 0), 0) / data.length
        };
        
        return {
            labels: ['雙主修', '輔系', '學分學程'],
            datasets: [{
                data: [
                    (totals.double * 100).toFixed(2), 
                    (totals.minor * 100).toFixed(2), 
                    (totals.program * 100).toFixed(2)
                ],
                backgroundColor: color_LS
            }]
        };
    }
}

// 修改 drawPieChart 函數
function drawPieChart(data, options, canvasId) {
    const ctx = document.getElementById(canvasId).getContext('2d');
    
    new Chart(ctx, {
        type: 'pie',
        data: data,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: false,  // 不顯示圖表標題
                    text: options.title || ''
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label;
                            const value = context.raw;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((value / total) * 100).toFixed(1);
                            return `${label}: ${value}% (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
}

// 修改 drawStackedBarChart 函數
function drawStackedBarChart(data, options, canvasId) {
    const ctx = document.getElementById(canvasId).getContext('2d');
    
    new Chart(ctx, {
        type: 'bar',
        data: data,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    stacked: true,
                    grid: {
                        display: false
                    }
                },
                y: {
                    stacked: true,
                    beginAtZero: true,  // 保持從 0 開始
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
            },
            plugins: {
                title: {
                    display: false,  // 不顯示圖表標題
                    text: options.title || ''
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.dataset.label;
                            const value = parseFloat(context.raw).toFixed(2);
                            const total = context.chart.data.datasets.reduce((sum, dataset) => {
                                return sum + parseFloat(dataset.data[context.dataIndex] || 0);
                            }, 0);
                            const percentage = ((context.raw / total) * 100).toFixed(2);
                            return `${label}: ${value}%`;
                        }
                    }
                }
            }
        }
    });
}

// 獲取篩選後的數據
function getFilteredData_LS() {
    const $table = $('#learningSituationTable');
    let data = $table.bootstrapTable('getData');
    
    const filters = {
        school_year: $table.find('select.bootstrap-table-filter-control-school_year').val(),
        academy: $table.find('select.bootstrap-table-filter-control-academy').val(),
        department: $table.find('select.bootstrap-table-filter-control-department').val(),
        pipeline: $table.find('select.bootstrap-table-filter-control-pipeline').val()
    };
    
    return data.filter(item => {
        return (!filters.school_year || item.school_year === filters.school_year) &&
               (!filters.academy || item.academy === filters.academy) &&
               (!filters.department || item.department === filters.department) &&
               (!filters.pipeline || item.pipeline === filters.pipeline);
    });
}

// 將需要的函數暴露到全局
window.generateLearningSituationChart = generateLearningSituationChart;
window.LS = LS;
</script>
