<div class="mt-3 font-weight-bold" style="display: flex; justify-content: space-between; align-items: center;">
    <p style="font-size: 30px; margin: 0; margin: bottom 5px;">全校系所缺額率</p>
    <p style="margin: 0; margin: bottom 5px; color: rgb(45, 172, 183);">缺額率公式：缺額人數 ÷ 核定名單 × 100%</p>
</div>

<!-- 工具列，包含按鈕 -->
<div id="tableToolbarVAC" class="d-flex">
    <button type="button" onclick="parttable2()" class="btn btn-info custom-btn" data-bs-toggle="modal" data-bs-target="#vacancy_department_modal">
        產生OLAP圖表
    </button>
    &nbsp;
    &nbsp;
    <button type="button" class="btn btn-info custom-btn-example" data-bs-toggle="modal" data-bs-target="#vacancy_example">
        <i class="bi bi-info-circle"></i>&nbsp範例
    </button>
</div>

<div class="row">
    <div class="col">
        <table id="vacancyTable"
            data-toolbar="#tableToolbarVAC"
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
                    <th data-field="vacancy" data-filter-control="input">缺額人數</th>
                    <th data-field="approved" data-filter-control="input">核定名額</th>
                    <th data-field="rate" data-sortable="ture">缺額率</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- 全圖表 Modal -->
<div class="modal fade" id="vacancy_department_modal" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content atab" style="overflow-y: auto;">
            <div class="modal-header">
                <h5 class="modal-title" id="departmentVacancyModalTitle">全校缺額率狀況</h5>
                <button type="button" class="btn-close bc cbtn" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="form-group mb-3">
                    <label for="xAxisSelect2">交叉分析選擇：</label>
                    <select id="xAxisSelect2" class="form-control">
                        <option value="year">學年度</option>
                        <option value="academy">學院</option>
                        <option value="department">系所</option>
                    </select>
                </div>
                <div class="row" id="departmentChartContainer2"></div>
            </div> 
            <div class="modal-footer d-flex justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">關閉</button>
            </div>
        </div>
    </div>
</div>

<!-- example展示 -->
<div class="modal fade" id="vacancy_example" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg"> <!-- 將 modal-dialog 的 class 修改為 modal-lg -->
        <div class="modal-content atab" style="overflow-y: auto;">
            <div class="modal-header">
                <h5 class="modal-title">【OLAP 使用範例】</h5>
                <button type="button" class="btn-close bc cbtn" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 class="mb-4 text-center">OLAP（Online analytical processing, 線上分析處理）說明</h4>
                <h6 class="mb-4 mx-2" style="line-height: 1.8;">使用者可以先篩選想看的條件（Z軸），再進一步挑選要比較的類型 (X軸)，產生註冊率 (Y軸) 分析圖。</h6>
                <img src="pics/example/OLAP_table5.png" alt="範例圖表" class="img-fluid mb-4 w-100">
                <div class="mb-3 accordion" id="accordionExample">
                    <!-- 第一項 -->
                    <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                        範例一：分析單一學系歷年新生缺額率
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <h6 class="mb-3">案例：歷年「統計資訊學系」新生缺額率<br>
                            分析意義：「比較各年度統計資訊系新生缺額率差異」<br>
                            ．Z軸：學系 = 統計資訊學系<br>
                            ．X軸：學年度<br>
                            ．Y軸：缺額率</h6>
                            <p>以下是操作示範影片：</p>
                            <video id="video" controls style="width:100%">
                                <source src="upload/teaching/缺額率範例一影片.mp4" type="video/mp4">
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
                         範例二：分析單一年度指定學院各系所新生缺額率
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <h6 class="mb-3">案例：「113」學年度「管理學院」各系所新生缺額率<br>
                            分析意義：「比較113學年度管理學院5系新生缺額率差異」<br>
                            ．Z軸：學年度 = 113 、學院 = 管理學院<br>
                            ．X軸：系所<br>
                            ．Y軸：缺額率</h6>
                            <p>以下是操作示範影片：</p>
                            <video id="video" controls style="width:100%">
                                <source src="upload/teaching/缺額率範例二影片.mp4" type="video/mp4">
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


<script>
    // OLAP圖表相關設定
    Chart.defaults.plugins.title.position = 'bottom';
    const chartTitleOptions = {
        display: true,
        color: '#333',           // 深灰，清晰可讀
        font: {
            size: 16,            // 字體統一16px
            weight: 'bold'       // 粗體
        },
        padding: {
            top: 10,
            bottom: 10
        }
    };

    let fullSchoolData = [];  // 存放完整的全校資料

// 依照權限顯示不同資料
$( document ).ready(function() {
    $.ajax({
        type: "GET",
        url: "php/gettable.php", 
        data: {
            name: 'vacancy'
        },
        dataType : 'json',
        success: function(response) {
            // ✅ 將完整的資料存入全域變數 fullSchoolData
            fullSchoolData = response;
            $('#vacancyTable').bootstrapTable({
                exportOptions: {
                    fileName: function () {
                        return '全校系所缺額率'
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
                        field: 'vacancy',
                        title: '缺額人數',
                    },
                    {
                        field: 'approved',
                        title: '核定名額',
                    },
                    {
                        field: 'rate',
                        title: '缺額率',
                    }
                ]
            });
        },
        error: function() {
            alert("getvacancy錯誤");
        }
    });
})

// 取得篩選後的表格資料
// 依據學年度、學院、學系的篩選條件，取得當前Bootstrap Table過濾後的資料
function getFilteredData2() {
    let $table = $('#vacancyTable');
    let filters = {};
    $table.find('select.bootstrap-table-filter-control-school_year').val() && (filters.school_year = $table.find('select.bootstrap-table-filter-control-school_year').val());
    $table.find('select.bootstrap-table-filter-control-academy').val() && (filters.academy = $table.find('select.bootstrap-table-filter-control-academy').val());
    $table.find('select.bootstrap-table-filter-control-department').val() && (filters.department = $table.find('select.bootstrap-table-filter-control-department').val());
    
    let allData = $table.bootstrapTable('getData');
    
    if (Object.keys(filters).length === 0) {
        return allData;
    }
    
    return allData.filter(item => {
        return Object.keys(filters).every(key => {
            return item[key] == filters[key];
        });
    });
}

// 產生各系/各院/歷年OLAP圖表（依不同交叉分析條件切換顯示的主要函式）
function parttable2() {
    let xAxis = $('#xAxisSelect2').val();
    let title = getFilterTitle2();
    let filteredData = getFilteredData2();
    const schoolYears = [...new Set(filteredData.map(item => item.school_year))];

    $('#departmentChartContainer2').empty(); // 先清空畫布

    if (xAxis === 'year') {
        if (schoolYears.length > 1) {
            const chartDiv = $(`<div class="col-12 mb-4"><div style="height: 400px;"><canvas id="lineChart2"></canvas></div></div>`);
            $('#departmentChartContainer2').append(chartDiv);
            drawYearLineChart2(filteredData, "lineChart2", title);
        } else if (schoolYears.length === 1) {
            drawBarChart2(filteredData);
        }
        return;
    }

    if (xAxis === 'academy') {
        let selectedDepartment = $('#vacancyTable').find('select.bootstrap-table-filter-control-department').val();
        let selectedSchoolYear = $('#vacancyTable').find('select.bootstrap-table-filter-control-school_year').val();
        let selectedAcademy = $('#vacancyTable').find('select.bootstrap-table-filter-control-academy').val();

        // ⭐ 「外圈選學年度 + 學系，內圈選學院」
        if (selectedSchoolYear && selectedDepartment) {
            let departmentRow = fullSchoolData.find(item => item.department === selectedDepartment);
            if (!departmentRow) {
                alert('找不到該學系所在學院資料');
                return;
            }

            let selectedAcademy = departmentRow.academy; // 找出該學系的學院
            let targetData = fullSchoolData.filter(item => item.academy === selectedAcademy); // 取得該學院內所有學系的資料
            if (selectedSchoolYear) {
                targetData = targetData.filter(item => item.school_year == selectedSchoolYear);
            }

            customTitle = `${selectedSchoolYear}學年度${selectedAcademy}各系所缺額率`;
            drawDepartmentBarChart(targetData, customTitle, selectedSchoolYear);
            return;
        }

        if (selectedDepartment) {
            handleDepartmentToAcademyChart(selectedDepartment, selectedSchoolYear);
        } else {
            if (selectedSchoolYear) {
                drawAcademyBarChartForSingleYear(fullSchoolData, selectedSchoolYear);
            } else {
                drawCombinedAcademyCharts(fullSchoolData, selectedAcademy);
            }
        }
        return;
    }
    if (xAxis === 'department') {
        let selectedAcademy = $('#vacancyTable').find('select.bootstrap-table-filter-control-academy').val();
        let selectedDepartment = $('#vacancyTable').find('select.bootstrap-table-filter-control-department').val();
        let selectedSchoolYear = $('#vacancyTable').find('select.bootstrap-table-filter-control-school_year').val();
        let customTitle = null;

        // 🎯 **外部選擇「學院 + 學系」或外部選擇「學系」，內部選擇「系所」 => 兩張圖**
        if (selectedAcademy && selectedDepartment && !selectedSchoolYear || !selectedSchoolYear && !selectedAcademy && selectedDepartment) {
            customTitle = selectedSchoolYear ? `${selectedSchoolYear}學年度${selectedDepartment}缺額率`
                                            : `歷年${selectedDepartment}缺額率`;
            drawSingleDeptAverageVacancyChart(filteredData, selectedDepartment);
            drawDepartmentBarChart(filteredData, customTitle, selectedSchoolYear);
            return;
        }

        if (selectedDepartment && selectedSchoolYear) {
            customTitle = selectedSchoolYear ? `${selectedSchoolYear}學年度${selectedAcademy}${selectedDepartment}缺額率`
                                            : `歷年${selectedDepartment}缺額率`;
            drawDepartmentBarChart(filteredData, customTitle, selectedSchoolYear);
            return;
        }


        // 🎯 **外部選擇「學院」，內部選擇「系所」 => 兩張圖**
        if (selectedAcademy && !selectedDepartment && !selectedSchoolYear) {
            drawAverageDepartmentVacancyChart(filteredData, selectedAcademy);
            customTitle = selectedSchoolYear ? `${selectedSchoolYear}學年度${selectedAcademy}各系所缺額率`
                                            : `歷年${selectedAcademy}各系所缺額率`;
            drawDepartmentBarChart(filteredData, customTitle, selectedSchoolYear);
            return;
        }

        // 🎯 **外部選擇「學年度+學院」，內部選擇「系所」
        if (selectedAcademy && selectedSchoolYear && !selectedDepartment) {
            customTitle = selectedSchoolYear ? `${selectedSchoolYear}學年度${selectedAcademy}各系所缺額率`
                                            : `歷年${selectedAcademy}各系所缺額率`;
            drawDepartmentBarChart(filteredData, customTitle, selectedSchoolYear);
            return;
        }

        // **其他狀況，畫一般系所的歷年缺額率圖**
        drawDepartmentBarChart(filteredData, customTitle, selectedSchoolYear);
    }
}

/**
 * 專門用於「外圈選學年度 + 學系，內圈選學院」的情況，
 * 與 handleDepartmentToAcademyChart 類似，但強制標題為 `XXX學年度 XX學院 各系所缺額率`
 */
function handleDepartmentToAcademyChartWithYear(selectedDepartment, selectedSchoolYear) {
    let departmentRow = fullSchoolData.find(item => item.department === selectedDepartment);
    if (!departmentRow) {
        alert('找不到該學系所在學院資料');
        return;
    }

    let academyName = departmentRow.academy;
    let targetData = fullSchoolData.filter(item => item.academy === academyName);

    if (selectedSchoolYear) {
        targetData = targetData.filter(item => item.school_year == selectedSchoolYear);
    }
    
    // 🔹 這裡確保標題格式與 Case 5 一致
    let title = selectedSchoolYear ? `${selectedSchoolYear}學年度${academyName} 各系所缺額率` : `歷年${academyName} 各系所缺額率`;

    drawDepartmentBarChartWithYearTitle(targetData, selectedSchoolYear, academyName, title);
}


//與 drawDepartmentBarChart() 相似，但強制標題為 `XXX學年度 XX學院 各系所缺額率`
function drawDepartmentBarChartWithYearTitle(data, schoolYear, academyName) {
    const academies = [...new Set(data.map(item => item.academy))];
    const schoolYears = [...new Set(data.map(item => item.school_year))].sort((a, b) => a - b);
    const useDepartmentColor = shouldUseDepartmentColor();
    const { backgroundColors, borderColors } = getChartColors();

    academies.forEach(academy => {
        const academyData = data.filter(item => item.academy === academy);
        const departments = [...new Set(academyData.map(item => item.department))];

        let datasets = [];
        if (useDepartmentColor) {
            let vacancyRates = departments.map(dept => {
                let record = academyData.find(item => item.department === dept);
                let vacancy = parseInt(record?.vacancy || 0);
                let approved = parseInt(record?.approved || 0);
                return approved > 0 ? parseFloat(((vacancy / approved) * 100).toFixed(2)) : 0;
            });

            datasets.push({
                label: '缺額率(%)',
                backgroundColor: departments.map((_, idx) => backgroundColors[idx % backgroundColors.length]),
                borderColor: departments.map((_, idx) => borderColors[idx % borderColors.length]),
                borderWidth: 1,
                data: vacancyRates,
                extraInfo: departments.map(dept => {
                    let record = academyData.find(item => item.department === dept);
                    return {
                        vacancy: record ? parseInt(record.vacancy || 0) : 0,
                        approved: record ? parseInt(record.approved || 0) : 0
                    };
                })
            });

            var yAxisMax = vacancyRates.some(rate => rate > 50) ? 100 : 50;
        } else {
            datasets = schoolYears.map((year, yearIndex) => {
                let vacancyRates = departments.map(dept => {
                    let record = academyData.find(item => item.department === dept && item.school_year === year);
                    let vacancy = parseInt(record?.vacancy || 0);
                    let approved = parseInt(record?.approved || 0);
                    return approved > 0 ? parseFloat(((vacancy / approved) * 100).toFixed(2)) : 0;
                });

                return {
                    label: `${year}學年度`,
                    backgroundColor: backgroundColors[yearIndex % backgroundColors.length],
                    borderColor: borderColors[yearIndex % borderColors.length],
                    borderWidth: 1,
                    data: vacancyRates,
                    extraInfo: departments.map(dept => {
                        let record = academyData.find(item => item.department === dept && item.school_year === year);
                        return {
                            vacancy: record ? parseInt(record.vacancy || 0) : 0,
                            approved: record ? parseInt(record.approved || 0) : 0
                        };
                    })
                };
            });

            let allRates = datasets.flatMap(ds => ds.data);
            var yAxisMax = allRates.some(rate => rate > 50) ? 100 : 50;
        }

        
        const minYear = Math.min(...schoolYears);
        const maxYear = Math.max(...schoolYears);
        const yearRangeText = `總計(${minYear}~${maxYear}學年度) - `;

        const chartDiv = $(`<div class="col-12 mb-4"><div style="height: 400px;"><canvas id="chart_${academy}"></canvas></div></div>`);
        $('#departmentChartContainer2').append(chartDiv);

        new Chart(document.getElementById(`chart_${academy}`), {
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
                        ticks: { callback: value => value + '%' }
                    }
                },
                plugins: {
                    title: Object.assign({}, chartTitleOptions, {
                        text: `${yearRangeText}${academyName} 各系所缺額率`
                    }),
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                let dataset = tooltipItem.dataset;
                                let index = tooltipItem.dataIndex;
                                let extra = dataset.extraInfo ? dataset.extraInfo[index] : null;
                                if (extra && extra.vacancy !== undefined) {
                                    return [
                                        `缺額率: ${tooltipItem.raw}%`,
                                        `缺額人數: ${extra.vacancy}`,
                                        `核定名額: ${extra.approved}`
                                    ];
                                } else {
                                    return [`缺額率: ${tooltipItem.raw}%`];
                                }
                            }
                        }
                    }
                }
            }
        });
    });
}


// 取得圖表配色（固定色票，所有圖表共用）
function getChartColors() {
    const colors = [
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
    return {
        backgroundColors: colors,
        borderColors: colors.map(color => color.replace('0.6', '1'))
    };
}

// 缺額率圖表通用Tooltip格式
function vacancyRateTooltipCallback(tooltipItem) {
    let dataset = tooltipItem.dataset;
    let index = tooltipItem.dataIndex;
    let extraInfo = dataset.extraInfo ? dataset.extraInfo[index] : null;

    // 🔥 Debug：檢查 Tooltip 內的 extraInfo
    // console.log("tooltipItem:", tooltipItem);
    // console.log("extraInfo:", extraInfo);

    if (extraInfo && extraInfo.vacancy !== undefined) {
        return [
            `缺額率: ${tooltipItem.raw}%`,
            `缺額人數: ${extraInfo.vacancy}`,
            `核定名額: ${extraInfo.approved}`
        ];
    } else {
        console.warn("⚠️ extraInfo 取得失敗，可能未正確附加！");
        return [`缺額率: ${tooltipItem.raw}%`];
    }
}

// 判斷是否符合四種特定情境，來決定 bar 顏色是否依學系上色
function shouldUseDepartmentColor() {
    let $table = $('#vacancyTable');
    let selectedYear = $table.find('select.bootstrap-table-filter-control-school_year').val();
    let selectedAcademy = $table.find('select.bootstrap-table-filter-control-academy').val();
    let selectedDepartment = $table.find('select.bootstrap-table-filter-control-department').val();
    let xAxis = $('#xAxisSelect2').val(); // 內部選擇的 X 軸

    // 這四種 case 下，bar 顏色應該依據學系
    return (
        (selectedYear && xAxis === "department") || 
        (selectedYear && selectedAcademy && xAxis === "department") ||
        (selectedYear && selectedDepartment && xAxis === "academy") ||
        (selectedYear && selectedAcademy && selectedDepartment && xAxis === "academy")
    );
}


// 產生【歷年各學院缺額率】圖表（每學年度一張圖）
function drawCombinedAcademyCharts(data, selectedAcademy = null) {
    const schoolYears = [...new Set(data.map(item => item.school_year))].sort((a, b) => a - b);
    const academies = [...new Set(data.map(item => item.academy))].sort();
    const { backgroundColors, borderColors } = getChartColors();

    // 先清空畫布
    $('#departmentChartContainer2').empty();

    // **1️⃣ 計算歷年平均各學院缺額率**
    let totalVacancyByAcademy = {};
    let totalApprovedByAcademy = {};

    academies.forEach(academy => {
        const academyData = data.filter(item => item.academy === academy);
        totalVacancyByAcademy[academy] = academyData.reduce((sum, item) => sum + parseInt(item.vacancy || 0), 0);
        totalApprovedByAcademy[academy] = academyData.reduce((sum, item) => sum + parseInt(item.approved || 0), 0);
    });

    let vacancyRates = academies.map(academy => {
        let totalVacancy = totalVacancyByAcademy[academy] || 0;
        let totalApproved = totalApprovedByAcademy[academy] || 0;
        return totalApproved > 0 ? parseFloat((totalVacancy / totalApproved * 100).toFixed(2)) : 0;
    });

    let yAxisMax = vacancyRates.some(rate => rate > 50) ? 100 : 50;

    const minYear = Math.min(...schoolYears);
    const maxYear = Math.max(...schoolYears);
    const yearRangeText = `總計(${minYear}~${maxYear}學年度) - `;

    // **1️⃣ 繪製「歷年平均各學院缺額率」**
    const avgChartDiv = $(`<div class="col-12 mb-4"><div style="height: 400px;"><canvas id="averageAcademyChart"></canvas></div></div>`);
    $('#departmentChartContainer2').append(avgChartDiv);

    new Chart(document.getElementById('averageAcademyChart'), {
        type: 'bar',
        data: {
            labels: academies,
            datasets: [{
                label: '缺額率(%)',
                backgroundColor: academies.map((_, index) => backgroundColors[index % backgroundColors.length]),
                borderColor: academies.map((academy, index) => {
                    return selectedAcademy && academy === selectedAcademy
                        ? backgroundColors[index % backgroundColors.length].replace('0.5', '1') // 🔥 變深色
                        : 'rgba(0, 0, 0, 0)'; // ✅ 無外框
                }),
                borderWidth: academies.map(academy => (selectedAcademy && academy === selectedAcademy ? 2 : 0)),
                data: vacancyRates
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: Object.assign({}, chartTitleOptions, { text: `${yearRangeText}全校各學院缺額率` }),
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            let academy = academies[tooltipItem.dataIndex];
                            let vacancy = totalVacancyByAcademy[academy];
                            let approved = totalApprovedByAcademy[academy];
                            return [
                                `缺額率: ${tooltipItem.raw}%`,
                                `缺額人數: ${vacancy}`,
                                `核定名額: ${approved}`
                            ];
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: yAxisMax,  // ✅ 自動調整最大值
                    ticks: {
                        callback: value => value + '%'
                    }
                }
            }
        }
    });

    // **2️⃣ 繪製「歷年各學院缺額率」**
    let datasets = [];

    schoolYears.forEach((year, index) => {
        let dataset = {
            label: `${year} 學年度`,
            backgroundColor: backgroundColors[index % backgroundColors.length],
            borderColor: academies.map((academy) => {
                return selectedAcademy && academy === selectedAcademy
                    ? backgroundColors[index % backgroundColors.length].replace('0.5', '1') // 🔥 變深色
                    : 'rgba(0, 0, 0, 0)'; // ✅ 無外框
            }),
            borderWidth: academies.map(academy => (selectedAcademy && academy === selectedAcademy ? 2 : 0)),
            data: []
        };

        academies.forEach(academy => {
            const yearData = data.filter(item => item.school_year === year && item.academy === academy);
            let totalVacancy = yearData.reduce((sum, item) => sum + parseInt(item.vacancy || 0), 0);
            let totalApproved = yearData.reduce((sum, item) => sum + parseInt(item.approved || 0), 0);
            let rate = totalApproved > 0 ? parseFloat((totalVacancy / totalApproved * 100).toFixed(2)) : 0;
            dataset.data.push(rate);
        });

        datasets.push(dataset);
    });

    // **✅ 調整 Y 軸最大值**
    let allRates = datasets.flatMap(ds => ds.data);
    let yAxisMaxAllYears = allRates.some(rate => rate > 50) ? 100 : 50;

    const chartDiv = $(`<div class="col-12 mb-4"><div style="height: 400px;"><canvas id="academyChart_AllYears"></canvas></div></div>`);
    $('#departmentChartContainer2').append(chartDiv);

    new Chart(document.getElementById('academyChart_AllYears'), {
        type: 'bar',
        data: {
            labels: academies,
            datasets: datasets
        },
        options: {
            responsive: true,
            plugins: {
                title: Object.assign({}, chartTitleOptions, { text: '歷年全校各學院缺額率' }),
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            let academy = academies[tooltipItem.dataIndex];
                            let vacancy = totalVacancyByAcademy[academy];
                            let approved = totalApprovedByAcademy[academy];
                            return [
                                `缺額率: ${tooltipItem.raw}%`,
                                `缺額人數: ${vacancy}`,
                                `核定名額: ${approved}`
                            ];
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: yAxisMaxAllYears, // ✅ 自動調整最大值
                    ticks: {
                        callback: value => value + '%'
                    }
                }
            }
        }
    });
}

// 這個函式只畫一張「單一學系平均缺額率」的圖（單一長條）。
function drawSingleDeptAverageVacancyChart(data, department) {
    let deptData = data.filter(item => item.department === department);
    if (deptData.length === 0) {
        console.warn("⚠️ 找不到該學系資料:", department);
        return;
    }

    let totalVacancy = 0, totalApproved = 0;
    deptData.forEach(item => {
        totalVacancy += parseInt(item.vacancy || 0);
        totalApproved += parseInt(item.approved || 0);
    });

    let avgRate = totalApproved > 0 ? (totalVacancy / totalApproved * 100).toFixed(2) : "0";
    let yAxisMax = parseFloat(avgRate) > 50 ? 100 : 50;

    // 計算學年度範圍
    const schoolYears = [...new Set(data.map(item => item.school_year))].sort();
    const minYear = Math.min(...schoolYears);
    const maxYear = Math.max(...schoolYears);
    const yearRangeText = `總計(${minYear}~${maxYear}學年度) - `;

    let canvasId = `singleDeptAvg_${department}`;
    $('#departmentChartContainer2').append(`
        <div class="col-12 mb-4">
            <div style="height: 400px;">
                <canvas id="${canvasId}"></canvas>
            </div>
        </div>
    `);

    new Chart(document.getElementById(canvasId), {
        type: 'bar',
        data: {
            labels: [department], // 只有一個 bar，標籤就是該學系
            datasets: [{
                label: '缺額率(%)',
                data: [parseFloat(avgRate)], // ✅ 確保數據是 `Number`
                backgroundColor: 'rgba(75, 192, 192, 0.6)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1,
                extraInfo: [{
                    vacancy: totalVacancy,
                    approved: totalApproved
                }]
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    max: yAxisMax,  // ✅ Y 軸最大值根據數據自動調整
                    ticks: {
                        callback: value => value + '%'
                    }
                }
            },
            plugins: {
                title: Object.assign({}, chartTitleOptions, {
                    text: `${yearRangeText}${department}缺額率`
                }),
                tooltip: {
                    callbacks: {
                        label: vacancyRateTooltipCallback
                    }
                }
            }
        }
    });
}

// 產生【各學院內各學系】的缺額率長條圖
function drawDepartmentBarChart(data, customTitle = null, selectedSchoolYear = null) {
    const academies = [...new Set(data.map(item => item.academy))];
    const schoolYears = [...new Set(data.map(item => item.school_year))].sort((a, b) => a - b);
    const useDepartmentColor = shouldUseDepartmentColor();
    const { backgroundColors, borderColors } = getChartColors();

    let selectedAcademy = $('#vacancyTable').find('select.bootstrap-table-filter-control-academy').val();
    let selectedDepartment = $('#vacancyTable').find('select.bootstrap-table-filter-control-department').val();

    academies.forEach(academy => {
        const academyData = data.filter(item => item.academy === academy);
        const departments = [...new Set(academyData.map(item => item.department))];

        // ✅ 重新排序，將「含 `()` 的學系」移到最右方
        let normalDepartments = departments.filter(dept => !dept.includes("("));
        let specialDepartments = departments.filter(dept => dept.includes("("));
        let sortedDepartments = [...normalDepartments, ...specialDepartments];

        let datasets = [];

        if (useDepartmentColor) {
            datasets.push({
                label: `缺額率(%)`,
                backgroundColor: sortedDepartments.map((dept, idx) => backgroundColors[idx % backgroundColors.length]),
                borderColor: sortedDepartments.map((dept, idx) => {
                    let baseColor = backgroundColors[idx % backgroundColors.length];

                    // ✅ **當系所數量大於 1 才 Highlight**
                    if (departments.length > 1 && dept === selectedDepartment) {
                        return baseColor.replace("0.5", "1"); // 用原色但降低透明度 highlight
                    }
                    return "transparent"; // 其他 bar 無外框
                }),
                borderWidth: sortedDepartments.map(dept => (departments.length > 1 && dept === selectedDepartment ? 2 : 0)), // ✅ 只有選擇的學系外框變粗
                data: sortedDepartments.map(dept => {
                    let record = academyData.find(item => item.department === dept);
                    return record ? ((record.vacancy / record.approved) * 100).toFixed(2) : 0;
                }),
                extraInfo: sortedDepartments.map(dept => {
                    let record = academyData.find(item => item.department === dept);
                    return {
                        vacancy: record ? record.vacancy : 0,
                        approved: record ? record.approved : 0
                    };
                })
            });
        } else {
            datasets = schoolYears.map((year, yearIndex) => {
                return {
                    label: `${year} 年`,
                    backgroundColor: sortedDepartments.map((dept, idx) => backgroundColors[yearIndex % backgroundColors.length]),
                    borderColor: sortedDepartments.map((dept, idx) => {
                        let baseColor = backgroundColors[yearIndex % backgroundColors.length];

                        // ✅ **當系所數量大於 1 才 Highlight**
                        if (departments.length > 1 && dept === selectedDepartment) {
                            return baseColor.replace("0.5", "1");
                        }
                        return "transparent";
                    }),
                    borderWidth: sortedDepartments.map(dept => (departments.length > 1 && dept === selectedDepartment ? 2 : 0)), // ✅ 只有選擇的學系外框變粗
                    data: sortedDepartments.map(dept => {
                        let record = academyData.find(item => item.department === dept && item.school_year === year);
                        return record ? ((record.vacancy / record.approved) * 100).toFixed(2) : 0;
                    }),
                    extraInfo: sortedDepartments.map(dept => {
                        let record = academyData.find(item => item.department === dept && item.school_year === year);
                        return {
                            vacancy: record ? record.vacancy : 0,
                            approved: record ? record.approved : 0
                        };
                    })
                };
            });
        }

        // 表格

        // console.log(`===${academy} 缺額率===`);
        // // console.log(datasets);
        // console.log(["缺額率(%)"].concat(schoolYears).join('\t'));
        // sortedDepartments.forEach((dep, index) => {
        //     var row = [dep];
        //     datasets.forEach(dataset => {
        //         var value = dataset.data[index];
        //         row.push(formatToThreeDecimalPlaces(value));
        //     });
        //     console.log(row.join('\t'));
        // })

        let finalTitle = selectedSchoolYear ? `${selectedSchoolYear}學年度${academy}各系所缺額率`
                                            : `歷年${academy}各系所缺額率`;

        const chartDiv = $(` 
            <div class="col-12 mb-4">
                <div style="height: 400px;">
                    <canvas id="chart_${academy}"></canvas>
                </div>
            </div>
        `);
        $('#departmentChartContainer2').append(chartDiv);

        let allRates = datasets.flatMap(ds => ds.data);
        let yAxisMax = Math.max(...allRates) > 50 ? 100 : 50;

        var fontsize;
        if (sortedDepartments.length > 20) {
            fontsize = 9;
        } else if (sortedDepartments.length >= 10) {
            fontsize = 12;
        } else {
            fontsize = 14;
        }


        new Chart(document.getElementById(`chart_${academy}`), {
            type: 'bar',
            data: {
                labels: sortedDepartments,
                datasets: datasets
            },
            options: {
                responsive: true,
                scales: {
                    x: {
                        ticks: {
                            font: {
                                size: fontsize
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        max: yAxisMax,
                        ticks: { callback: value => value + '%' }
                    }
                },
                plugins: {
                    title: Object.assign({}, chartTitleOptions, {
                        text: customTitle || finalTitle
                    }),
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                let dataset = tooltipItem.dataset;
                                let index = tooltipItem.dataIndex;
                                let extra = dataset.extraInfo[index];
                                return [
                                    `缺額率: ${tooltipItem.raw}%`,
                                    `缺額人數: ${extra.vacancy}`,
                                    `核定名額: ${extra.approved}`
                                ];
                            }
                        }
                    }
                }
            }
        });
    });
}

function drawAverageDepartmentVacancyChart(data, academy) {
    const selectedDepartment = $('#vacancyTable').find('select.bootstrap-table-filter-control-department').val();
    const { backgroundColors, borderColors } = getChartColors();

    let departments = [...new Set(data.map(item => item.department))];

    let normalDepartments = departments.filter(dept => !dept.includes("("));
    let specialDepartments = departments.filter(dept => dept.includes("("));
    departments = [...normalDepartments, ...specialDepartments];

    let avgVacancyRates = [];
    let extraInfos = [];

    departments.forEach(dept => {
        let records = data.filter(item => item.department === dept);
        let totalVacancy = records.reduce((sum, rec) => sum + parseInt(rec.vacancy || 0), 0);
        let totalApproved = records.reduce((sum, rec) => sum + parseInt(rec.approved || 0), 0);
        let avgRate = totalApproved > 0 ? (totalVacancy / totalApproved) * 100 : 0;

        avgVacancyRates.push(avgRate.toFixed(2));
        extraInfos.push({
            vacancy: totalVacancy,
            approved: totalApproved
        });
    });


    const schoolYears = [...new Set(data.map(item => item.school_year))].sort();
    const minYear = Math.min(...schoolYears);
    const maxYear = Math.max(...schoolYears);
    const yearRangeText = `總計(${minYear}~${maxYear}學年度) - `;

    let yAxisMax = Math.max(...avgVacancyRates) > 50 ? 100 : 50;

    // ✅ 確保圖表區域清空，防止重複繪製
    $('#departmentChartContainer2').append(`
        <div class="col-12 mb-4">
            <div style="height: 400px;">
                <canvas id="average_chart_${academy}"></canvas>
            </div>
        </div>
    `);

    new Chart(document.getElementById(`average_chart_${academy}`), {
        type: 'bar',
        data: {
            labels: departments,
            datasets: [{
                label: '缺額率(%)',
                backgroundColor: departments.map((_, idx) => backgroundColors[idx % backgroundColors.length]),
                borderColor: departments.map((dept, idx) => {
                    if (dept === selectedDepartment) {
                        return backgroundColors[idx % backgroundColors.length].replace("0.5", "1");
                    }
                    return borderColors[idx % borderColors.length];
                }),
                borderWidth: departments.map(dept => (dept === selectedDepartment ? 3 : 1)),
                data: avgVacancyRates,
                extraInfo: extraInfos
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true, max: yAxisMax, ticks: { callback: value => value + '%' } } },
            plugins: {
                title: Object.assign({}, chartTitleOptions, { text: `${yearRangeText}${academy}各系所缺額率` }),
                    tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            let dataset = tooltipItem.dataset;
                            let idx = tooltipItem.dataIndex;
                            let extra = dataset.extraInfo[idx];
                            return [
                                `缺額率: ${tooltipItem.raw}%`,
                                `缺額人數: ${extra.vacancy}`,
                                `核定名額: ${extra.approved}`
                            ];
                        }
                    }
                }
            }
        }
    });
}

// 產生【單一學系或全校】歷年缺額率趨勢圖（折線圖）
function drawYearLineChart2(data, canvasId, chartTitle) {
    const years = [...new Set(data.map(item => item.school_year))].sort();
    const processedData = years.map(year => {
        const yearData = data.filter(item => item.school_year === year);
        let totalVacancy = yearData.reduce((sum, item) => sum + (parseInt(item.vacancy) || 0), 0);
        let totalApproved = yearData.reduce((sum, item) => sum + (parseInt(item.approved) || 0), 0);
        return {
            year: year,
            vacancyRate: totalApproved ? (totalVacancy / totalApproved * 100).toFixed(2) : 0,
            vacancy: totalVacancy,
            approved: totalApproved
        };
    });

    if (window.lineChartInstance) window.lineChartInstance.destroy();
    window.lineChartInstance = new Chart(document.getElementById(canvasId), {
        type: 'line',
        data: {
            labels: processedData.map(d => d.year + '年'),
            datasets: [{
                label: '缺額率 (%)',
                data: processedData.map(d => d.vacancyRate),
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1,
                extraInfo: processedData.map(d => ({
                    vacancy: d.vacancy,
                    approved: d.approved
                }))
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    max: Math.max(...processedData.map(d => d.vacancyRate)) > 50 ? 100 : 50, // ✅ 自動調整 y 軸最大值
                    ticks: { callback: value => value + '%' }
                }
            },
            plugins: {
                title: Object.assign({}, chartTitleOptions, { text: chartTitle }),
                tooltip: {
                    callbacks: { label: vacancyRateTooltipCallback }
                }
            }
        }
    });
}

// 取得圖表標題（依目前篩選條件自動生成）
function getFilterTitle2() {
    let $table = $('#vacancyTable');
    let schoolYear = $.trim($table.find('select.bootstrap-table-filter-control-school_year').val() || "");
    let academy   = $.trim($table.find('select.bootstrap-table-filter-control-academy').val() || "");
    let department = $.trim($table.find('select.bootstrap-table-filter-control-department').val() || "");
    let xAxis     = $.trim($('#xAxisSelect2').val() || "");
    // 當內部 X 軸選「學系」
    if (xAxis === 'department') {
        // 如果外部同時選了學年度、學院與學系，就用 "XXX學年度XX學院XX學系缺額率"
        if (schoolYear && academy && department) {
            return `${schoolYear}學年度${academy}${department}缺額率`;
        }
        // 如果外部只選了學年度與學院（未選學系），則顯示 "XXX學年度XX學院各系所缺額率"
        if (schoolYear && academy && !department) {
            return `${schoolYear}學年度${academy}各系所缺額率`;
        }
        // 若只有學院（或其他情況），則維持原來的"歷年..."格式
        if (academy && !schoolYear) {
            return `歷年${academy}各系所缺額率`;
        }
    }
    // 當內部 X 軸選「學年度」時，保持原有邏輯
    if (xAxis === 'year') {
        if (!schoolYear && academy && !department || !schoolYear && !academy && department || !schoolYear && academy && department) {return `歷年${academy}${department}缺額率`;}
        if (!schoolYear && !academy && !department) return '全校各學年度缺額率';
        if (schoolYear && !academy && !department) return `${schoolYear}學年度全校缺額率`;
        if (schoolYear && academy && !department) return `${schoolYear}學年度${academy}缺額率`;
        if (schoolYear && !academy && department) return `${schoolYear}學年度${department}缺額率`;
        if (schoolYear && academy && department) return `${schoolYear}學年度${academy}${department}缺額率`;
    }

    // 預設：將有選的條件串起來
    let titles = [];
    if (schoolYear) titles.push(`${schoolYear}學年度`);
    if (academy) titles.push(academy);
    if (department) titles.push(department);
    return titles.length === 0 ? '缺額率' : titles.join(' ') + '缺額率';
}

// 當選擇「學系」後，若交叉分析選「學院」，改為顯示該學系所在學院的全部系所圖表
function handleDepartmentToAcademyChart(selectedDepartment, selectedSchoolYear) {
    let departmentRow = fullSchoolData.find(item => item.department === selectedDepartment);
    if (!departmentRow) {
        alert('找不到該學系所在學院資料');
        return;
    }

    let academyName = departmentRow.academy;
    let targetData = fullSchoolData.filter(item => item.academy === academyName);

    if (selectedSchoolYear) {
        targetData = targetData.filter(item => item.school_year == selectedSchoolYear);
    }

    drawAverageDepartmentVacancyChart(targetData, academyName);
    drawDepartmentBarChart(targetData);  // 用畫學系的函式
}

// 產生【單一學年度各學院缺額率】圖表
function drawAcademyBarChartForSingleYear(data, selectedYear) {
    // 取得外層選擇的學年度
    const filteredData = data.filter(item => item.school_year === selectedYear);
    const academies = [...new Set(data.map(item => item.academy))].sort();
    const { backgroundColors, borderColors } = getChartColors();
    // 取得外層選擇的學院
    let selectedAcademy = $('#vacancyTable').find('select.bootstrap-table-filter-control-academy').val();
    $('#departmentChartContainer2').empty();

    let datasets = [{
        label: `缺額率(%)`,
        backgroundColor: academies.map((_, index) => backgroundColors[index % backgroundColors.length]),
        borderColor: academies.map((academy, index) => {
            // ✅ **當該學院為選擇的學院時，Highlight 外框**
            return (selectedAcademy && academy === selectedAcademy)
                ? backgroundColors[index % backgroundColors.length].replace("0.5", "1")  // 🔥 用更不透明的顏色 Highlight
                : "transparent";  // 其他學院無外框
        }),
        borderWidth: academies.map(academy => (selectedAcademy && academy === selectedAcademy ? 2 : 0)),  // ✅ 只對選擇的學院加粗外框
        data: [],
        extraInfo: []
    }];

    let maxRate = 0; // ✅ 記錄最大缺額率，用來調整 Y 軸最大值

    academies.forEach(academy => {
        const academyData = filteredData.filter(item => item.academy === academy);
        let totalVacancy = academyData.reduce((sum, item) => sum + parseInt(item.vacancy || 0), 0);
        let totalApproved = academyData.reduce((sum, item) => sum + parseInt(item.approved || 0), 0);
        let rate = totalApproved > 0 ? (totalVacancy / totalApproved * 100).toFixed(2) : 0;

        datasets[0].data.push(rate);
        datasets[0].extraInfo.push({ vacancy: totalVacancy, approved: totalApproved });

        maxRate = Math.max(maxRate, rate); // ✅ 記錄最大缺額率
    });

    // ✅ 確保 Y 軸最大值自動調整
    let yAxisMax = maxRate > 50 ? 100 : 50;

    const chartDiv = $(` 
        <div class="col-12 mb-4">
            <div style="height: 400px;">
                <canvas id="academyChart"></canvas>
            </div>
        </div>
    `);
    $('#departmentChartContainer2').append(chartDiv);

    new Chart(document.getElementById('academyChart'), {
        type: 'bar',
        data: {
            labels: academies,
            datasets: datasets
        },
        options: {
            responsive: true,
            plugins: {
                title: Object.assign({}, chartTitleOptions, { text: `${selectedYear}學年度全校各學院缺額率` }),
                tooltip: { callbacks: { label: vacancyRateTooltipCallback } }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: yAxisMax, // ✅ Y 軸最大值根據數據自動調整
                    ticks: { callback: value => value + '%' }
                }
            }
        }
    });
}

// 學年度+學年度 專用
// 產生【單一學年度全校平均缺額率】長條圖（僅一條Bar）
function drawBarChart2(data) {
    let schoolYears = [...new Set(data.map(item => item.school_year))];
    let selectedYear = schoolYears[0];
    let customTitle = getFilterTitle2(); // ✅ 使用 `getFilterTitle2()` 生成標題

    let totalVacancy = data.reduce((sum, item) => sum + parseInt(item.vacancy || 0), 0);
    let totalApproved = data.reduce((sum, item) => sum + parseInt(item.approved || 0), 0);
    let avgVacancyRate = totalApproved > 0 ? (totalVacancy / totalApproved * 100).toFixed(2) : 0;

    $('#departmentChartContainer2').empty();

    const chartDiv = $(`
        <div class="col-12 mb-4">
            <div style="height: 400px;">
                <canvas id="selectedYearBarChart"></canvas>
            </div>
        </div>
    `);
    $('#departmentChartContainer2').append(chartDiv);

    // ✅ 這行程式碼確保 Y 軸最大值根據資料動態調整
    let yAxisMax = avgVacancyRate > 50 ? 100 : 50;

    new Chart(document.getElementById(`selectedYearBarChart`), {
        type: 'bar',
        data: {
            labels: [`${selectedYear} 學年度`],
            datasets: [{
                label: '缺額率 (%)',
                backgroundColor: 'rgba(75, 192, 192, 0.6)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1,
                data: [avgVacancyRate],
                extraInfo: [{
                    vacancy: totalVacancy,
                    approved: totalApproved
                }]
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    max: yAxisMax,  // ✅ y 軸最大值自動調整
                    ticks: {
                        callback: value => value + '%'
                    }
                }
            },
            plugins: {
                legend: { display: true },
                title: Object.assign({}, chartTitleOptions, { text: customTitle }), // ✅ 共用標題設定
                tooltip: { callbacks: { label: vacancyRateTooltipCallback } } // ✅ 共用tooltip
            }
        }
    });
}

// 從全校資料查詢特定學系所屬學院（缺額率轉學院分析時使用）
function findAcademyByDepartment(department) {
    let record = fullSchoolData.find(item => item.department === department);
    return record ? record.academy : '未知學院';
}

$(document).on('shown.bs.modal', '#vacancy_department_modal', function() {
    // 讀取外層篩選器的值，並利用 $.trim() 去除前後空白
    var schoolYear = $.trim($('#vacancyTable').find('select.bootstrap-table-filter-control-school_year').val() || "");
    var academy = $.trim($('#vacancyTable').find('select.bootstrap-table-filter-control-academy').val() || "");
    var department = $.trim($('#vacancyTable').find('select.bootstrap-table-filter-control-department').val() || "");

    var title = "";
    
    // 根據不同情況組合標題
    if (!schoolYear && !academy && !department) {
        title = "全校性缺額率";
    } else if (schoolYear && !academy && !department) {
        title = schoolYear + "學年度 全校缺額率";
    } else if (schoolYear && academy && !department) {
        title = schoolYear + "學年度 " + academy + " 缺額率";
    } else if (schoolYear && academy && department) {
        title = schoolYear + "學年度 " + academy + " " + department + " 缺額率";
    } else if (!schoolYear && !academy && department) {
        title = department + " 各學年度 缺額率";
    } else if (!schoolYear && academy && !department) {
        title = academy + " 各學年度 缺額率";
    } else if (schoolYear && !academy && department) {
        title = schoolYear + "學年度 " + department + " 缺額率";
    } else {
        // 如果其他條件混合，則將有值的部分依序組合
        var parts = [];
        if (schoolYear) parts.push(schoolYear + "學年度");
        if (academy) parts.push(academy);
        if (department) parts.push(department);
        title = parts.join(" ") + " 缺額率";
    }

    $('#departmentVacancyModalTitle').text("外層篩選：" + title);
});

// 監聽交叉分析選項變更事件，自動重新繪圖
$(document).ready(function() {
    $('#xAxisSelect2').change(function() {
        parttable2();
    });
});
</script>