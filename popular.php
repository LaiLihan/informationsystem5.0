<div class="mt-3 font-weight-bold" style="display: flex; justify-content: space-between; align-items: center;">
    <p style="font-size: 30px; margin: 0; margin: bottom 5px;">全校系所熱門度</p>
    <p style="margin: 0; margin: bottom 5px; color: rgb(45, 172, 183);">熱門度公式：報名人數 ÷ 核定名額 (數值越大代表越熱門)</p>
</div>

<!-- 工具列，包含按鈕 -->
<div id="tableToolbarPOP" class="d-flex">
    <button type="button" onclick="generatePopularChart('各系各院')" class="btn btn-info custom-btn" data-bs-toggle="modal" data-bs-target="#popular_modal2">
        產生OLAP圖表
    </button>
    &nbsp;
    &nbsp;
    <button type="button" class="btn btn-info custom-btn-example" data-bs-toggle="modal" data-bs-target="#popular_example">
        <i class="bi bi-info-circle"></i>&nbsp範例
    </button>
</div>

<div class="row">
    <div class="col">
        <table id="popularTable"
            data-toolbar="#tableToolbarPOP"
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
                    <th data-field="signup" data-filter-control="input">報名人數</th>
                    <th data-field="approved" data-filter-control="input">核定名額</th>
                    <th data-field="popular" data-sortable="true">熱門度</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<div class="modal fade" id="popular_modal" tabindex="-1" aria-labelledby="popular_rate_modal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content atab">
            <div class="modal-header">
                <h5 class="modal-title">全校各系所熱門度圖表</h5>
                <button type="button" class="btn-close bc cbtn" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row d-flex justify-content-center" id="popular_rate">
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">關閉</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal各系各院圖表 --> 
<div class="modal fade" id="popular_modal2" tabindex="-1" aria-labelledby="popular_rate_modal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg"> <!-- 將 modal-dialog 的 class 修改為 modal-lg -->
        <div class="modal-content atab" style="overflow-y: auto;">
            <div class="modal-header">
                <h5 class="modal-title" id="departmentTitle">各系各院圖表</h5>
                <button type="button" class="btn-close bc cbtn" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-group mb-3">
                    <label for="xAxisSelect_pop">交叉分析：</label>
                    <select id="xAxisSelect_pop" class="form-control">
                        <option value="year">學年度</option>
                        <option value="academy">學院</option>
                        <option value="department">系所</option>
                    </select>
                </div>
                <div class="row" id="popular_rate2"></div>
            </div> 
            <div class="modal-footer d-flex justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">關閉</button>
            </div>
        </div>
    </div>
</div>

<!-- example展示 -->
<div class="modal fade" id="popular_example" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg"> <!-- 將 modal-dialog 的 class 修改為 modal-lg -->
        <div class="modal-content atab" style="overflow-y: auto;">
            <div class="modal-header">
                <h5 class="modal-title">【OLAP 使用範例】</h5>
                <button type="button" class="btn-close bc cbtn" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 class="mb-4 text-center">OLAP（Online analytical processing, 線上分析處理）說明</h4>
                <h6 class="mb-4 mx-2" style="line-height: 1.8;">使用者可以先篩選想看的條件（Z軸），再進一步挑選要比較的類型 (X軸)，產生註冊率 (Y軸) 分析圖。</h6>
                <img src="pics/example/OLAP_table6.png" alt="範例圖表" class="img-fluid mb-4 w-100">
                <div class="mb-3 accordion" id="accordionExample">
                    <!-- 第一項 -->
                    <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                        範例一：分析單一學系歷年新生熱門度
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <h6 class="mb-3">案例：歷年「統計資訊學系」新生熱門度<br>
                            分析意義：「比較各年度統計資訊系新生熱門度差異」<br>
                            ．Z軸：學系 = 統計資訊學系<br>
                            ．X軸：學年度<br>
                            ．Y軸：熱門度</h6>
                            <p>以下是操作示範影片：</p>
                            <video id="video" controls style="width:100%">
                                <source src="upload/teaching/熱門度範例一影片.mp4" type="video/mp4">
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
                         範例二：分析單一年度指定學院各系所新生熱門度
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <h6 class="mb-3">案例：「113」學年度「管理學院」各系所新生熱門度<br>
                            分析意義：「比較113學年度管理學院5系新生熱門度差異」<br>
                            ．Z軸：學年度 = 113 、學院 = 管理學院<br>
                            ．X軸：系所<br>
                            ．Y軸：熱門度</h6>
                            <p>以下是操作示範影片：</p>
                            <video id="video" controls style="width:100%">
                                <source src="upload/teaching/熱門度範例二影片.mp4" type="video/mp4">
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
Chart.defaults.plugins.title.position = 'bottom';

document.addEventListener("DOMContentLoaded", function () {
    // 設定全局默認樣式
    Chart.defaults.set({
        color: '#000000', // 全局字體顏色
        plugins: {
            title: {
                position: 'bottom',
                font: {
                    size: 16,
                },
                color: '#000000',
            },
            legend: {
                labels: {
                    font: {
                        size: 14,
                    },
                    color: '#000000',
                },
            },
            tooltip: { 
                enabled: true, // 確保啟用 tooltip
                backgroundColor: 'rgba(0, 0, 0, 0.8)', // 背景色
                bodyFont: {
                    size: 16
                },
                padding: 12, // 增大內邊距
                cornerRadius: 8, // 圓角
                titleFont: {
                    size: 18, // 調整 tooltip 標題大小
                    weight: 'bold', // 粗體
                },
                titleMarginBottom: 8, // 標題與內容的間距
                displayColors: false, // 隱藏圖例顏色方塊（可選）
            },
        },
        scales: {
            x: {
                ticks: {
                    font: {
                        size: 14,
                    },
                    color: '#000000',
                },
            },
            y: {
                ticks: {
                    font: {
                        size: 14,
                    },
                    color: '#000000',
                },
            },
        },
    });
});






$(document).ready(function() {
    // 如果 fullSchoolData 還沒被宣告，才宣告它
    if (typeof fullSchoolData === 'undefined') {
        window.fullSchoolData = [];  // 使用 window 對象來存儲全局變量
    }

    $.ajax({
        type: "GET",
        url: "php/gettable.php",
        data: {
            name: 'popular'
        },
        dataType: 'json',
        success: function(response) {
            window.fullSchoolData = response;  // 使用 window.fullSchoolData       
            $('#popularTable').bootstrapTable('destroy').bootstrapTable({
                data: response,
                exportOptions: {
                    fileName: '全校系所熱門度',
                    onCellData: DoCellData
                },
                columns: [{
                    field: 'school_year',
                    title: '學年度',
                    filterControl: 'select',
                    sortable: true
                }, {
                    field: 'academy',
                    title: '學院',
                    filterControl: 'select',
                    sortable: true
                }, {
                    field: 'department',
                    title: '學系',
                    filterControl: 'select',
                    sortable: true
                }, {
                    field: 'signup',
                    title: '報名人數',
                    filterControl: 'input'
                }, {
                    field: 'approved',
                    title: '核定名額',
                    filterControl: 'input'
                }, {
                    field: 'popular',
                    title: '熱門度',
                    sortable: true
                }]
            });
        },
        error: function() {
            alert("gettable錯誤");
        }
    });
});

function generatePopularChart(type) {
    const popular_rate = $('#popular_rate');
    popular_rate.empty();

    var chartData = [];
    var chartData_depart = [];
    $.ajax({
        type: "GET",
        url: "php/gettable.php",
        data: {
            name: 'popular'
        },
        dataType : 'json',
        success: function(response) {
            if(type == '全校'){
                var table = response;
                school_year = Array.from(new Set(table.map(e => e.school_year)));
                var count = 0;
                school_year.map(e => {
                    if(count % 6 == 0){
                        chartData.push({
                            label: [],
                            data: [],
                        });
                    }
                    var thisyear = table.filter(f => f.school_year == e);
                    var signup = 0;
                    var approved = 0;
                    thisyear.forEach(data => {
                        signup+=parseInt(data.signup);
                        approved+=parseInt(data.approved);
                    })
                    rate = Math.round((signup/approved) * 100)/100
                    if(approved == 0){
                        rate = 0;
                    }
                    chartData[chartData.length-1].label.push(e + '學年度全校熱門度');
                    chartData[chartData.length-1].data.push(rate);
                    count++;
                })
                chartData.forEach(item => {
                    item.label.reverse();  // 反轉 label
                    item.data.reverse();   // 反轉 data
                });
                var number = 0;
                chartData.forEach((element) => {
                    var html = '<div class="col-10"><canvas id="popularchart'+ (number+1) +'"></canvas><div>';
                    popular_rate.append(html);
                    var data1 = {
                        labels: chartData[number].label,
                        datasets: [{
                            label: '學年度',
                            data: chartData[number].data,
                            backgroundColor: [
                                'rgba(255, 99, 132, 0.2)',
                                'rgba(255, 159, 64, 0.2)',
                                'rgba(255, 205, 86, 0.2)',
                                'rgba(75, 192, 192, 0.2)',
                                'rgba(54, 162, 235, 0.2)',
                                'rgba(153, 102, 255, 0.2)'
                            ],
                            borderColor: [
                                'rgb(255, 99, 132)',
                                'rgb(255, 159, 64)',
                                'rgb(255, 205, 86)',
                                'rgb(75, 192, 192)',
                                'rgb(54, 162, 235)',
                                'rgb(153, 102, 255)'
                            ],
                            borderWidth: 1
                        }]
                    };
                    var config = {
                        type: 'line',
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
                                    
                                    max: 5
                                }
                            },
                            plugins: {
                                title: {
                                    display: true,
                                    text: '全校熱門度'
                                }
                            }
                        },
                    };
                    var myChart = new Chart(
                        document.getElementById('popularchart'+ (number+1)),
                        config
                    );
                    number+=1;
                });
            }
            else {
                var fullSchoolData=response;
                let xAxis = $('#xAxisSelect_pop').val();
                let title = getPopularTitle();
                $('#departmentTitle').text(title);

                const popular_rate = $('#popular_rate2');
                popular_rate.empty();
                $('#popular_rate2').empty(); 
                
                let filteredData = $('#popularTable').bootstrapTable('getData');
                // 根據X軸選擇生成不同的圖表
                school_year = Array.from(new Set(filteredData.map(e => e.school_year)));
                academy = Array.from(new Set(filteredData.map(e => e.academy)));
                department = Array.from(new Set(filteredData.map(e => e.department)));

                if(xAxis=== 'year'){
                    if(school_year.length>1){drawYearLineChart_pop(filteredData);}
                    else{drawAverageBarChart_pop(filteredData);}
                }
                else if(xAxis==='department' && academy.length===1){
                    if(school_year.length===1){drawDepartmentBarChart_pop(filteredData);}
                    else{drawDepartmentBarChart_pop(filteredData);}
                        
                }
                else if(xAxis==='department'){
                    if(school_year.length>1){
                        drawAcademyBarChart_pop(filteredData);
                    }
                    else{drawDepartmentBarChart_pop_simple(filteredData);}
                    
                }
                else if(xAxis==='academy' && department.length===1){
                    // 獲取當前選中的學院
                    const selectedAcademy = [...new Set(filteredData.map(item => item.academy))][0];
                    
                    // 宣告 academyData 變數
                    let academyData;
                    
                    // 判斷年份數量
                    if (school_year.length === 1) {
                        // 只有一個年份時，選取同院所同年份的資料
                        const selectedYear = school_year[0];
                        academyData = fullSchoolData.filter(item => 
                            item.academy === selectedAcademy && 
                            item.school_year === selectedYear
                        );
                    } else {
                        // 有多個年份時，只選取同院所的資料
                        academyData = fullSchoolData.filter(item => 
                            item.academy === selectedAcademy
                        );
                    }
                    drawDepartmentBarChart_pop(academyData);
                }
                else if(xAxis==='academy' && academy.length===1){drawAcademyPopularityChart(fullSchoolData);}
                
                else{drawAcademyComparisonChart(filteredData)}
            
            }
        },
        error: function() {
            alert("gettable錯誤");
        }
    })
}

function drawYearLineChart_pop(data) {
    // 清空圖表容器
    $('#popular_rate2').empty();
    
    // 獲取當前篩選的數據
    let filteredData = $('#popularTable').bootstrapTable('getData');
    if (!filteredData || filteredData.length === 0) return;

    // 從篩選後的數據中獲取唯一的學院和系所
    const academy = [...new Set(filteredData.map(item => item.academy))];
    const department = [...new Set(filteredData.map(item => item.department))];
    const years = [...new Set(filteredData.map(item => item.school_year))];
    
    // 設置標題文字
    let titleText = '全校各學年度';
    if (academy.length === 1) {
        titleText = '歷年'+academy[0];
        if (department.length === 1) {
            titleText += department[0];
        }
    }

    // 使用篩選後的數據進行計算
    const yearlyAverages = filteredData.reduce((acc, curr) => {
        const year = curr.school_year;
        if (!acc[year]) {
            acc[year] = {
                totalSignup: 0,  // 總報名人數
                totalApproved: 0, // 總核定名額
                count: 0 // 記錄該年度有多少條數據
            };
        }

        // 累加每個年度的報名人數和核定名額
        acc[year].totalSignup += parseInt(curr.signup) || 0;
        acc[year].totalApproved += parseInt(curr.approved) || 0;
        acc[year].count += 1;

        return acc;
    }, {});

    // 計算每年度的熱門度
    const chartData = Object.entries(yearlyAverages).map(([year, data]) => {
        // 計算每年度的熱門度
        const popularity = data.totalApproved > 0 ? 
            Math.round((data.totalSignup / data.totalApproved) * 100) / 100 : 0;
        return {
            year: year,
            popularity: popularity
        };
    })
    .sort((a, b) => a.year - b.year);  // 按年度排序

    // 創建圖表容器
    const chartDiv = $(`
        <div class="col-12">
            <div style="height: 400px;">
                <canvas id="yearLineChart"></canvas>
            </div>
        </div>
    `);
    $('#popular_rate2').append(chartDiv);
    const maxPopularity = Math.max(...chartData.map(item => item.popularity), 0);
    let yMax = maxPopularity > 10 ? 20 : 10;
    // 生成圖表
    new Chart(document.getElementById('yearLineChart'), {
        type: 'line',
        data: {
            labels: chartData.map(item => item.year+'年'),
            datasets: [{
                label: '熱門度',
                data: chartData.map(item => item.popularity),
                borderColor: "rgba(255, 20, 60, 0.5)",
                tension: 0.1,
                fill: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: yMax
                }
            },
            plugins: {
                title: {
                    display: true,
                    text: `${titleText}熱門度`,
                    font: {
                        size: 16
                    },
                    padding: 20
                },
                legend: {
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            const year = chartData[tooltipItem.dataIndex].year;
                            // 根據選中的年度過濾出該年度的資料
                            const yearData = filteredData.filter(item => item.school_year === year);
                            const totalSignup = yearData.reduce((sum, item) => sum + parseInt(item.signup), 0);
                            const totalApproved = yearData.reduce((sum, item) => sum + parseInt(item.approved), 0);
                            return [
                                `熱門度: ${tooltipItem.raw}`,
                                `總報名人數: ${totalSignup}`,
                                `總核定名額: ${totalApproved}`
                            ];
                        }
                    }
                }
            }
        }
    });
}



function drawDepartmentBarChart_pop(data) {
    // 清空圖表容器
    $('#popular_rate2').empty();
    
    // 獲取所有年度和系所
    const years = [...new Set(data.map(item => item.school_year))].sort((a, b) => a - b);
    const departments = [...new Set(data.map(item => item.department))];
    const academy = [...new Set(data.map(item => item.academy))];
    let xAxis = $('#xAxisSelect_pop').val();
    let filteredData = $('#popularTable').bootstrapTable('getData');
    
    department_selected = Array.from(new Set(filteredData.map(e => e.department)));
    // 設置顏色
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

    // 1. 創建合併年份的圖表容器
    const mergedChartDiv = $(`
        <div class="col-12 mb-4">
            <div style="height: 400px;">
                <canvas id="mergedDepartmentChart"></canvas>
            </div>
        </div>
    `);
    $('#popular_rate2').append(mergedChartDiv);

    // 計算合併年份的平均熱門度
    const mergedPopularityData = departments.map(dept => {
        // 過濾出該系所的所有資料
        const deptData = data.filter(item => item.department === dept);
        
        // 計算該系所所有年份的報名人數總和與核定名額總和
        const totalSignup = deptData.reduce((sum, item) => sum + parseInt(item.signup), 0);
        const totalApproved = deptData.reduce((sum, item) => sum + parseInt(item.approved), 0);
        
        // 計算熱門度
        const popularity = totalApproved > 0 ? totalSignup / totalApproved : 0;  // 防止除以0
        
        // 返回該系所的熱門度結果，四捨五入到小數點後兩位
        return {
            department: dept,
            popularity: Math.round(popularity * 100) / 100
        };
    });

    let title=academy[0]+'各系所';
    if(years.length===1){
        title=years[0]+'學年度'+academy[0]+'各系所'
        if(departments.length===1){
            title=years[0]+'學年度'+departments[0]
        }
    }
    mergedPopularityData.sort((a, b) => {
        const hasParenthesesA = /\(.*?\)/.test(a.department); // 判斷 A 是否含有括號
        const hasParenthesesB = /\(.*?\)/.test(b.department); // 判斷 B 是否含有括號

        if (hasParenthesesA !== hasParenthesesB) {
            return hasParenthesesA ? 1 : -1; // 有括號的往後排
        }

        return a.department.localeCompare(b.department); // 否則按名稱字母順序排序
    });

    if(departments.length===1 && years.length>1){
        title=departments[0]
    }
    const maxPopularity = Math.max(...mergedPopularityData.map(item => item.popularity), 0);
    let yMax = maxPopularity > 10 ? 20 : 10;
    // 生成合併年份圖表
    new Chart(document.getElementById('mergedDepartmentChart'), {
        type: 'bar',
        data: {
            labels: mergedPopularityData.map(item => item.department),
            datasets: [{
                label: '熱門度',
                data: mergedPopularityData.map(item => item.popularity),
                backgroundColor: mergedPopularityData.map((item, index) => 
                (department_selected.includes(item.department) && xAxis==='academy')
                    ? colors[index % colors.length].replace('0.5', '0.5') // 透明度降低
                    : colors[index % colors.length]
                ),
                borderColor: mergedPopularityData.map((_, index) => 
                    colors[index % colors.length].replace('0.5', '1')
                ),
                borderWidth: mergedPopularityData.map(item => 
                (department_selected.includes(item.department) && xAxis==='academy') ? 3 : 1  // 如果學院在列表內，外框加粗
                )
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: yMax
                }
            },
            plugins: {
                title: {
                    display: true,
                    text: (years.length > 1 ? `總計(111~112學年度)-`:'')+title + '熱門度',
                    font: {
                        size: 16
                    },
                    padding: 20
                },
                legend: {
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    callbacks: {
                    label: function(tooltipItem) {
                        const department = mergedPopularityData[tooltipItem.dataIndex].department;
                        const deptData = data.filter(item => item.department === department);
                        // 計算該系所總報名人數與總核定名額
                        const totalSignup = deptData.reduce((sum, item) => sum + parseInt(item.signup), 0);
                        const totalApproved = deptData.reduce((sum, item) => sum + parseInt(item.approved), 0);

                        return [
                            `熱門度: ${tooltipItem.raw}`,
                            `總報名人數: ${totalSignup}`,
                            `總核定名額: ${totalApproved}`
                        ];
                    }
                    }
                }

            }
        }
    });
    if(years.length>1){
        // 2. 創建年度群組圖表容器
        const groupedChartDiv = $(`
            <div class="col-12 mb-4">
                <div style="height: 400px;">
                    <canvas id="departmentChart"></canvas>
                </div>
            </div>
        `);
        $('#popular_rate2').append(groupedChartDiv);

        // 確保排序的 departments
        const sortedDepartments = [...departments].sort((a, b) => {
            const hasParenthesesA = /\(.*?\)/.test(a); // 判斷 A 是否含有括號
            const hasParenthesesB = /\(.*?\)/.test(b); // 判斷 B 是否含有括號

            // 如果 A 有括號，而 B 沒有，則 A 往後排
            if (hasParenthesesA !== hasParenthesesB) {
                return hasParenthesesA ? 1 : -1; // 有括號的往後排
            }

            // 否則按字母順序排序
            return a.localeCompare(b);
        });

        // 根據學年度和部門對 data 進行分組
        const groupedData = data.reduce((acc, item) => {
            if (!acc[item.school_year]) {
                acc[item.school_year] = {};
            }
            if (!acc[item.school_year][item.department]) {
                acc[item.school_year][item.department] = [];
            }
            acc[item.school_year][item.department].push(item);  // 根據學年度與部門分組，保存所有資料
            return acc;
        }, {});

        // 依據排序後的部門生成 datasets
        const datasets = years.map((year, index) => {
            const yearData = sortedDepartments.map(dept => {
                const deptData = groupedData[year] && groupedData[year][dept]; // 從分組後的資料中獲取對應學年度和部門的數據
                if (deptData) {
                    const totalSignup = deptData.reduce((sum, item) => sum + parseInt(item.signup), 0);
                    const totalApproved = deptData.reduce((sum, item) => sum + parseInt(item.approved), 0);
                    return totalApproved > 0 ? Math.round((totalSignup / totalApproved) * 100) / 100 : 0;
                } else {
                    return 0; // 若無數據則返回0
                }
            });

            return {
                label: `${year}學年度`,
                data: yearData,
                backgroundColor: yearData.map((_, deptIndex) => {
                    // 依學年度為每個系所分配顏色
                    let baseColor = colors[index % colors.length]; // 每個學年度使用不同的顏色
            
                    // 如果該系所在選定的部門列表中，則加深顏色
                    if (department_selected.includes(sortedDepartments[deptIndex]) && xAxis==='academy') {
                    // 加深顏色的邏輯（例如降低透明度或調整顏色亮度）
                    return baseColor.replace('0.5', '0.5'); // 假設加深顏色是將透明度從0.5提升至0.8
                    }
            
                    return baseColor; // 默認顏色
                }),

                borderColor: yearData.map((_, deptIndex) => 
                    // 邊框顏色設置為對應顏色
                    colors[index % colors.length].replace('0.5', '1') // 邊框顏色更不透明
                ),
                borderWidth: yearData.map((_, deptIndex) => 
                    // 根據部門選擇加粗外框
                    (department_selected.includes(sortedDepartments[deptIndex]) && xAxis==='academy') ? 3 : 1
                )
            };
        });




        // 生成年度群組圖表
        new Chart(document.getElementById('departmentChart'), {
            type: 'bar',
            data: {
                labels: sortedDepartments,
                datasets: datasets
            },
            options: {
                responsive: true,
                aintainAspectRatio: false,
                scales: {
                    y: {
                        max: yMax,
                        beginAtZero: true
                    }
                },
                plugins: {
                    title: {
                        display: true,
                        text: '歷年'+title+'熱門度',
                        font: {
                            size: 16
                        },
                        padding: 20
                    },
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                const department = sortedDepartments[tooltipItem.dataIndex]; // 獲取系所名稱
                                const year = years[tooltipItem.datasetIndex]; // 獲取學年度

                                // 過濾對應學年度和系所的資料
                                const deptData = data.filter(item => item.department === department && item.school_year === year);
                                // 計算該系所該學年度的總報名人數與總核定名額
                                const totalSignup = deptData.reduce((sum, item) => sum + parseInt(item.signup), 0);
                                const totalApproved = deptData.reduce((sum, item) => sum + parseInt(item.approved), 0);

                                return [
                                    `熱門度: ${tooltipItem.raw}`,
                                    `報名人數: ${totalSignup}`,
                                    `核定名額: ${totalApproved}`
                                ];
                            }
                        }
                    }
             
            }
        }
    });
    }
    
}

function getPopularTitle() {
    let $table = $('#popularTable');
    let filter = {
        school_year: $table.find('select.bootstrap-table-filter-control-school_year').val() || '',
        academy: $table.find('select.bootstrap-table-filter-control-academy').val() || '',
        department: $table.find('select.bootstrap-table-filter-control-department').val() || ''
    };
    var title = "外層篩選：";
    if(!filter.school_year && !filter.academy && !filter.department){
        title = "外層篩選：全校性熱門度";
    }else if(filter.school_year){
        if(filter.academy && !filter.department){
            title += `${filter.school_year}學年度 ${filter.academy} 熱門度`;
        }else if(!filter.academy && filter.department){
            title += `${filter.school_year}學年度 ${filter.department} 熱門度`;
        }else if(filter.academy && filter.department){
            title += `${filter.school_year}學年度 ${filter.academy} ${filter.department} 熱門度`;
        }else{
            title += `${filter.school_year}學年度 全校熱門度`;
        }
    }else if(filter.academy){
        if(filter.department && !filter.school_year){
            title += `${filter.academy} ${filter.department} 各學年度熱門度`;
        }else if(!filter.department && filter.school_year){
            title += `${filter.school_year}學年度 ${filter.academy} 熱門度`;
        }else if(filter.department && filter.school_year){
            title += `${filter.academy} ${filter.department} 各學年度熱門度`;
        }else{
            title += `${filter.academy} 各學年度熱門度`;
        }
    }else if(filter.department){
        if(filter.school_year && !filter.academy){
            title += `${filter.school_year}學年度 ${filter.department} 熱門度`;
        }else if(!filter.school_year && filter.academy){
            title += `${filter.academy} ${filter.department} 各學年度熱門度`;
        }else if(filter.school_year && filter.academy){
            title += `${filter.school_year}學年度 ${filter.academy} ${filter.department} 熱門度`;
        }else{
            title += `${filter.department} 各學年度熱門度`;
        }
    
    }
    return title;
}

// 在打開模態框時更新標題
$('#popular_modal2').on('show.bs.modal', function() {
    $('#departmentTitle').text(getPopularTitle());
});

// 修改事件監聽器，移除標題更新部分
$(document).ready(function() {
    $('#xAxisSelect_pop').change(function() {
        generatePopularChart('各系各院');
    });
});

function drawAcademyComparisonChart(data) {
    // 清空現有容器
    $('#popular_rate2').empty();
    
    // 獲取當前篩選的數據
    let filteredData = $('#popularTable').bootstrapTable('getData');
    
    // 獲取所有學院和年度
    const academies = [...new Set(data.map(item => item.academy))];
    const years = [...new Set(data.map(item => item.school_year))];
    
    // 設置顏色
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

    // 1. 合併年度的平均熱門度圖表
    const mergedPopularityData = academies.map(academy => {
    const academyData = data.filter(item => item.academy === academy);

    // 計算該學院的報名總數和核定名額總數
    const totalSignup = academyData.reduce((sum, item) => sum + parseInt(item.signup) || 0, 0);
    const totalApproved = academyData.reduce((sum, item) => sum + parseInt(item.approved) || 0, 0);

    // 計算整體熱門度
    const popularity = totalApproved > 0 ? Math.round((totalSignup / totalApproved) * 100) / 100 : 0;

        return {
            academy: academy,
            popularity: popularity
        };
    });


    // 創建合併年度圖表容器
    const mergedChartDiv = $(`
        <div class="col-12 mb-4">
            <div style="height: 400px;">
                <canvas id="mergedAcademyChart"></canvas>
            </div>
        </div>
    `);
    $('#popular_rate2').append(mergedChartDiv);

    let title;
    if (years.length === 1) {
        if(academies.length===1){title = years[0] + '學年度';}
        else{title = years[0] + '學年度全校';}  
    } else {
        title = '總計(111~112學年度)-全校';
    }
    
    // 生成合併年度圖表
    new Chart(document.getElementById('mergedAcademyChart'), {
        type: 'bar',
        data: {
            labels: mergedPopularityData.map(item => item.academy),
            datasets: [{
                label: '熱門度',
                data: mergedPopularityData.map(item => item.popularity),
                backgroundColor: colors,
                borderColor: colors.map(color => color.replace('0.6', '1')),
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 10
                }
            },
            plugins: {
                title: {
                    display: true,
                    text: title+'各學院熱門度',
                    font: {
                        size: 16
                    },
                    padding: 20
                },
                legend: {
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            // 取得學院名稱
                            const academy = tooltipItem.label;
                            // 篩選該學院的數據
                            const academyData = filteredData.filter(item => item.academy === academy);

                            // 計算該學院的報名人數和核定名額總和
                            const signup = academyData.reduce((sum, item) => sum + (parseInt(item.signup) || 0), 0);
                            const approved = academyData.reduce((sum, item) => sum + (parseInt(item.approved) || 0), 0);

                            // 返回顯示的內容
                            return [
                                `熱門度: ${tooltipItem.raw}`,  // 顯示熱門度
                                `報名人數: ${signup}`,         // 顯示報名人數
                                `核定名額: ${approved}`       // 顯示核定名額
                            ];
                        }
                    }
                }
            }
        }
    });
    if(years.length > 1){
        // 2. 各年度群組直方圖
        const groupedChartDiv = $(`
            <div class="col-12 mb-4">
                <div style="height: 400px;">
                    <canvas id="groupedAcademyChart"></canvas>
                </div>
            </div>
        `);
        $('#popular_rate2').append(groupedChartDiv);

        // 準備群組數據，修改年度順序
        const datasets = years.sort((a, b) => a - b).map((year, index) => {
            const yearData = academies.map(academy => {
                const academyYearData = data.filter(item => 
                    item.academy === academy && 
                    item.school_year === year
                );
                
                const totalPopularity = academyYearData.reduce((sum, item) => {
                    const signup = parseInt(item.signup);
                    const approved = parseInt(item.approved);
                    return sum + (approved > 0 ? signup / approved : 0);
                }, 0);
                
                return academyYearData.length > 0 ? 
                    Math.round((totalPopularity / academyYearData.length) * 100) / 100 : 0;
            });

            return {
                label: `${year}學年度`,
                data: yearData,
                backgroundColor: colors[index],
                borderColor: colors[index].replace('0.6', '1'),
                borderWidth: 1
            };
        });

        // 生成群組直方圖
        new Chart(document.getElementById('groupedAcademyChart'), {
            type: 'bar',
            data: {
                labels: academies,
                datasets: datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: getDynamicYMax(datasets)
                    }
                },
                plugins: {
                    title: {
                        display: true,
                        text: '歷年全校各學院熱門度',
                        font: {
                            size: 16
                        },
                        padding: 20
                    },
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                // 取得學院名稱
                                const academy = tooltipItem.label;
                                // 篩選該學院的數據
                                const academyData = filteredData.filter(item => academy.includes(item.academy));

                                // 計算該學院的報名人數和核定名額總和
                                const signup = academyData.reduce((sum, item) => sum + (parseInt(item.signup) || 0), 0);
                                const approved = academyData.reduce((sum, item) => sum + (parseInt(item.approved) || 0), 0);

                                // 返回顯示的內容
                                return [
                                    `熱門度: ${tooltipItem.raw}`,  // 顯示熱門度
                                    `報名人數: ${signup}`,         // 顯示報名人數
                                    `核定名額: ${approved}`       // 顯示核定名額
                                ];
                            }
                        }
                    }
                }
            }
        });
    }
}


function drawAverageBarChart_pop(data) {
    // 清空圖表容器
    $('#popular_rate2').empty();
    
    // 獲取當前篩選的數據
    let filteredData = $('#popularTable').bootstrapTable('getData');
    if (!filteredData || filteredData.length === 0) return;

 // 初始化報名人數和核定名額的加總
    const totalSignup = filteredData.reduce((sum, item) => {
        return sum + (parseInt(item.signup) || 0);  // 累加報名人數，避免 NaN
    }, 0);

    const totalApproved = filteredData.reduce((sum, item) => {
        return sum + (parseInt(item.approved) || 0);  // 累加核定名額，避免 NaN
    }, 0);

    // 計算熱門度（避免除以0）
    const totalPopularity = totalApproved > 0 ? totalSignup / totalApproved : 0;

    // 計算平均熱門度，保留兩位小數
    const averagePopularity = Math.round(totalPopularity * 100) / 100;
    const academy = [...new Set(filteredData.map(item => item.academy))];
    const department = [...new Set(filteredData.map(item => item.department))];
    const years = [...new Set(filteredData.map(item => item.school_year))];
    
    // 設置標題文字
    let titleText = years+'學年度全校';
    if (academy.length === 1) {
        titleText = years+'學年度'+academy[0];
        if (department.length === 1) {
            titleText += department[0];
        }   
    }
    
    
    // 創建圖表容器
    const chartDiv = $(` 
        <div class="col-12">
            <div style="height: 400px;">
                <canvas id="averageBarChart"></canvas>
            </div>
        </div>
    `);
    $('#popular_rate2').append(chartDiv);

    // 生成圖表
    new Chart(document.getElementById('averageBarChart'), {
        type: 'bar',
        data: {
            labels: [years+'年'],
            datasets: [{
                label: '熱門度',
                data: [averagePopularity],
                backgroundColor: 'rgba(75, 192, 192, 0.6)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: getDynamicYMax([averagePopularity])
                }
            },
            plugins: {
                title: {
                    display: true,
                    text: titleText+'熱門度',
                    font: {
                        size: 16
                    },
                    padding: 20
                },
                legend: {
                    display: true
                },
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            const years = tooltipItem.label;
                            const yearsData = filteredData.filter(item => years.includes(item.school_year));
                            const signup = yearsData.reduce((sum, item) => sum + (parseInt(item.signup) || 0), 0);
                            const approved = yearsData.reduce((sum, item) => sum + (parseInt(item.approved) || 0), 0);

                            return [
                                `熱門度: ${tooltipItem.raw}`,
                                `報名人數: ${signup}`,
                                `核定名額: ${approved}`
                            ];
                        }
                    }
                }
            }
        }
    });
}


function drawDepartmentBarChart_pop_simple(data) {
    // 清空圖表容器
    $('#popular_rate2').empty();
    
    // 獲取所有年度和學院
    const years = [...new Set(data.map(item => item.school_year))].sort((a, b) => a - b);
    const academies = [...new Set(data.map(item => item.academy))];

    // 設置顏色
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

    // 按學院分組處理數據
    academies.forEach((academy, academyIndex) => {
        // 過濾該學院的數據
        const academyData = data.filter(item => item.academy === academy);

        // 創建該學院的圖表容器
        const chartDiv = $(`
            <div class="col-12 mb-4">
                <div style="height: 400px;">
                    <canvas id="departmentChart_${academyIndex}"></canvas>
                </div>
            </div>
        `);
        $('#popular_rate2').append(chartDiv);

        // 獲取該學院的系所
        const academyDepartments = [...new Set(academyData.map(item => item.department))];
        
        // 計算該學院各系所的熱門度
        const popularityData = academyDepartments.map(dept => {
            const deptData = academyData.filter(item => item.department === dept);
            const totalPopularity = deptData.reduce((sum, item) => {
                const signup = parseInt(item.signup) || 0;
                const approved = parseInt(item.approved) || 0;
                return sum + (approved > 0 ? signup / approved : 0);
            }, 0);
            
            return {
                department: dept,
                popularity: Math.round((totalPopularity / deptData.length) * 100) / 100
            };
        });
        // 先按照是否有括號排序，讓不含括號的名稱在前
        popularityData.sort((a, b) => {
            const hasParenthesesA = /\(.*?\)/.test(a.department); // 判斷 A 是否含有括號
            const hasParenthesesB = /\(.*?\)/.test(b.department); // 判斷 B 是否含有括號

            if (hasParenthesesA !== hasParenthesesB) {
                return hasParenthesesA ? 1 : -1; // 有括號的往後排
            }

            return a.department.localeCompare(b.department); // 否則按名稱字母順序排序
        });

        const maxPopularity = Math.max(...popularityData.map(item => item.popularity), 0);
        let yMax = maxPopularity > 10 ? 20 : 10;
        
        // 生成該學院的圖表
        new Chart(document.getElementById(`departmentChart_${academyIndex}`), {
            type: 'bar',
            data: {
                labels: popularityData.map(item => item.department),
                datasets: [{
                    label: '熱門度',
                    data: popularityData.map(item => item.popularity),
                    backgroundColor: colors.slice(0, academyDepartments.length),
                    borderColor: colors.slice(0, academyDepartments.length)
                        .map(color => color.replace('0.6', '1')),
                    borderWidth: 1
                }]
            },
            
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: yMax
                    }
                },
                plugins: {
                    title: {
                        display: true,
                        text: years[0] + `學年度${academy}各系所熱門度`,
                        font: {
                            size: 16
                        },
                        padding: 20
                    },
                    legend: {
                        display: true
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                const department = tooltipItem.label;
                                const departmentData = academyData.filter(item => item.department === department);
                                const signup = departmentData.reduce((sum, item) => sum + (parseInt(item.signup) || 0), 0);
                                const approved = departmentData.reduce((sum, item) => sum + (parseInt(item.approved) || 0), 0);

                                // 返回 tooltip 顯示的內容
                                return [
                                    `熱門度: ${tooltipItem.raw}`,
                                    `報名人數: ${signup}`,
                                    `核定名額: ${approved}`
                                ];
                            }
                        }
                    }
                }
            }
        });
    });
}


function drawAcademyPopularityChart(data) {
    // 清空圖表容器
    $('#popular_rate2').empty();
    
    // 獲取所有年度和學院
    let years = [...new Set(data.map(item => item.school_year))].sort((a, b) => a - b);
    const academies = [...new Set(data.map(item => item.academy))];
    let filteredData = $('#popularTable').bootstrapTable('getData');
    let years_selected = [...new Set(filteredData.map(item => item.school_year))].sort((a, b) => a - b);
    let academy_selected = [...new Set(filteredData.map(item => item.academy))];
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


    let titleText = '總計(111~112年度)-全校各學院';
    if (years_selected.length === 1) {
        titleText = years_selected[0] + '學年度各學院';
    }

    // 1. 創建合併年度的圖表容器
    const mergedChartDiv = $(`
        <div class="col-12 mb-4">
            <div style="height: 400px;">
                <canvas id="mergedAcademyChart"></canvas>
            </div>
        </div>
    `);
    $('#popular_rate2').append(mergedChartDiv);

    if (years_selected.length === 1) {
        years = years_selected;
        data = data.filter(item => item.school_year === years_selected[0]); // 使用 let 宣告的變數可以重新賦值
    }

    // 計算合併年度的平均熱門度
    const mergedPopularityData = academies.map(academy => {
    // 過濾出該學院的所有數據
    const academyData = data.filter(item => item.academy === academy);

    // 計算該學院的報名人數總和和核定名額總和
    const total = academyData.reduce((acc, item) => {
        acc.signup += parseInt(item.signup) || 0;
        acc.approved += parseInt(item.approved) || 0;
        return acc;
    }, { signup: 0, approved: 0 });

    // 計算熱門度 (避免除以0)
    const popularity = total.approved > 0 ? Math.round((total.signup / total.approved) * 100) / 100 : 0;

    return {
        academy: academy,
        popularity: popularity
    };
    });

    // 生成合併年度圖表
    new Chart(document.getElementById('mergedAcademyChart'), {
        type: 'bar',
        data: {
            labels: mergedPopularityData.map(item => item.academy),
            datasets: [{
                label: '熱門度',
                data: mergedPopularityData.map(item => item.popularity),
                backgroundColor: mergedPopularityData.map((item, index) => 
                    academy_selected.includes(item.academy) 
                    ? colors[index % colors.length].replace('0.5', '0.5') // 透明度降低
                    : colors[index % colors.length]
                ),
                borderColor: mergedPopularityData.map((_, index) => 
                    colors[index % colors.length].replace('0.5', '1')
                ),
                borderWidth: mergedPopularityData.map(item => 
                    academy_selected.includes(item.academy) ? 3 : 1  // 如果學院在列表內，外框加粗
                )
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: getDynamicYMax(mergedPopularityData)
                }
            },
            plugins: {
                title: {
                    display: true,
                    text: titleText + '熱門度',
                    font: {
                        size: 16
                    },
                    padding: 20
                },
                legend: {
                    display: true
                },
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            const academy = mergedPopularityData[tooltipItem.dataIndex].academy;
                            const academyData = data.filter(item => item.academy === academy);
                            const totalSignup = academyData.reduce((sum, item) => sum + parseInt(item.signup), 0);
                            const totalApproved = academyData.reduce((sum, item) => sum + parseInt(item.approved), 0);
                            return [
                                `熱門度: ${tooltipItem.raw}`,
                                `總報名人數: ${totalSignup}`,
                                `總核定名額: ${totalApproved}`
                            ];
                        }
                    }
                }
            }
        }
    });

    if (years_selected.length > 1) {
        // 2. 創建年度群組圖表容器
        const groupedChartDiv = $(`
            <div class="col-12 mb-4">
                <div style="height: 400px;">
                    <canvas id="groupedAcademyChart"></canvas>
                </div>
            </div>
        `);
        $('#popular_rate2').append(groupedChartDiv);

        // 準備年度群組數據
        const datasets = years.map((year, yearIndex) => {
        const yearData = academies.map(academy => {
            // 過濾出該學院在該年度的所有數據
            const academyYearData = data.filter(item => 
                item.academy === academy && 
                item.school_year === year
            );

        // 計算該學院該年度的報名人數總和和核定名額總和
        const total = academyYearData.reduce((acc, item) => {
            acc.signup += parseInt(item.signup) || 0;
            acc.approved += parseInt(item.approved) || 0;
            return acc;
        }, { signup: 0, approved: 0 });

        // 計算熱門度 (避免除以0)
        const popularity = total.approved > 0 ? Math.round((total.signup / total.approved) * 100) / 100 : 0;

            return popularity;
        });

        return {
            label: `${year}學年度`,
            data: yearData,
            backgroundColor: academies.map((academy, index) =>
                academy_selected.includes(academy) 
                    ? colors[yearIndex].replace('0.5', '0.5') // 使選定學院的內部顏色更淡
                    : colors[yearIndex]
            ),
            borderColor: academies.map((academy, index) =>
                academy_selected.includes(academy) 
                    ? colors[yearIndex].replace('0.5', '1') // 選定學院，外框顏色加深
                    : colors[yearIndex].replace('0.5', '1')
            ),
            borderWidth: academies.map((academy, index) =>
                academy_selected.includes(academy) ? 3 : 1 // 選定學院外框加粗
            ),
        };

        });


        // 生成年度群組圖表
        new Chart(document.getElementById('groupedAcademyChart'), {
            type: 'bar',
            data: {
                labels: academies,
                datasets: datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: getDynamicYMax(datasets)
                    }
                },
                plugins: {
                    title: {
                        display: true,
                        text: '歷年全校各學院熱門度',
                        font: {
                            size: 16
                        },
                        padding: 20
                    },
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                const academy = academies[tooltipItem.dataIndex];
                                const year = years[tooltipItem.datasetIndex];
                                const academyYearData = data.filter(item => 
                                    item.academy === academy && 
                                    item.school_year === year
                                );
                                const totalSignup = academyYearData.reduce((sum, item) => sum + parseInt(item.signup), 0);
                                const totalApproved = academyYearData.reduce((sum, item) => sum + parseInt(item.approved), 0);
                                return [
                                    `熱門度: ${tooltipItem.raw}`,
                                    `報名人數: ${totalSignup}`,
                                    `核定名額: ${totalApproved}`
                                ];
                            }
                        }
                    }
                }
            }
        });
    }
}

function drawAcademyBarChart_pop(data) {
    // 清空圖表容器
    $('#popular_rate2').empty();
    
    // 獲取所有年度和學院
    let years = [...new Set(data.map(item => item.school_year))].sort((a, b) => a - b);
    const academies = [...new Set(data.map(item => item.academy))];
    let filteredData = $('#popularTable').bootstrapTable('getData');
    let years_selected = [...new Set(filteredData.map(item => item.school_year))].sort((a, b) => a - b);
    if(years_selected.length === 1) {
        years = years_selected;
    }
    
    // 設置顏色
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

    // 為每個學院創建圖表
    academies.forEach((academy, academyIndex) => {
        // 過濾該學院的數據
        const academyData = filteredData.filter(item => item.academy === academy);
        const departments = [...new Set(academyData.map(item => item.department))];

        // 排序：將帶有括號的系所移到後面
        const sortedDepartments = departments.sort((a, b) => {
            // 判斷是否包含括號，將有括號的系所排到後面
            const hasParentheses = (dept) => /\(.*\)/.test(dept);
            if (hasParentheses(a) && !hasParentheses(b)) return 1;
            if (!hasParentheses(a) && hasParentheses(b)) return -1;
            return 0; // 無括號的系所保持原順序
        });

        // 創建該學院的圖表容器
        const chartDiv = $(`
            <div class="col-12 mb-4">
                <div style="height: 400px;">
                    <canvas id="academyChart_${academyIndex}"></canvas>
                </div>
            </div>
        `);
        $('#popular_rate2').append(chartDiv);

        // 計算每個學院的報名人數和核定名額
        const totalSignupByDepartment = filteredData.reduce((acc, item) => {
            if (!acc[item.department]) acc[item.department] = { signup: 0, approved: 0 };
            acc[item.department].signup += parseInt(item.signup) || 0;
            acc[item.department].approved += parseInt(item.approved) || 0;
            return acc;
        }, {});

        // 計算每個部門的平均熱門度
        const departmentPopularity = Object.keys(totalSignupByDepartment).map(department => {
            const { signup, approved } = totalSignupByDepartment[department];
            const popularity = approved > 0 ? Math.round((signup / approved) * 100) / 100 : 0; // 計算熱門度
            return { signup, approved, popularity };
        });

        // 準備數據集
        const datasets = years.map((year, yearIndex) => {
            const yearData = sortedDepartments.map(dept => {
                const deptYearData = academyData.filter(item => 
                    item.department === dept && 
                    item.school_year === year
                );

                // 如果該部門在該年度沒有資料，返回0
                if (deptYearData.length === 0) return 0;

                // 計算該部門的報名人數和核定名額的總和
                const totalSignup = deptYearData.reduce((sum, item) => sum + parseInt(item.signup), 0);
                const totalApproved = deptYearData.reduce((sum, item) => sum + parseInt(item.approved), 0);

                // 計算熱門度，避免除以0的情況
                const popularity = totalApproved > 0 ? (totalSignup / totalApproved) : 0;

                // 返回平均熱門度
                return Math.round(popularity * 100) / 100;
            });

            return {
                label: `${year}學年度`,
                data: yearData,
                backgroundColor: colors[yearIndex],
                borderColor: colors[yearIndex].replace('0.6', '1'),
                borderWidth: 1
            };
        });

        let yMax = Math.max(...datasets.flatMap(ds => ds.data));
        yMax = yMax > 10 ? 20 : 10;

        // 生成圖表
        new Chart(document.getElementById(`academyChart_${academyIndex}`), {
            type: 'bar',
            data: {
                labels: sortedDepartments, // 使用排序後的系所
                datasets: datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: yMax
                    }
                },
                plugins: {
                    title: {
                        display: true,
                        text: years.length === 1 ? 
                            `${years[0]}學年度 ${academy} 各系所熱門度` : 
                            `歷年${academy}各系所熱門度`,
                        font: {
                            size: 16
                        },
                        padding: 20
                    },
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                const department = tooltipItem.label; // 獲取系所名稱
                                const year = tooltipItem.dataset.label.replace('學年度', ''); // 獲取學年度

                                // 過濾出該學年度 + 該系所的數據
                                const deptYearData = filteredData.filter(item => 
                                    item.department === department && 
                                    item.school_year == year
                                );

                                // 計算該學年度的報名人數 & 核定名額
                                const signup = deptYearData.reduce((sum, item) => sum + parseInt(item.signup) || 0, 0);
                                const approved = deptYearData.reduce((sum, item) => sum + parseInt(item.approved) || 0, 0);

                                return [
                                    `熱門度: ${tooltipItem.raw}`,
                                    `報名人數: ${signup}`,
                                    `核定名額: ${approved}`
                                ];
                            }
                        }
                    }
                }
            }
        });
    });
}


// 計算所有數據的最大值
function getDynamicYMax(datasets) {
    let yMax = Math.max(...datasets.flatMap(ds => ds.data));
    return yMax > 10 ? 20 : 10;
}

function popularRateTooltipCallback(tooltipItem) {
    let dataset = tooltipItem.dataset;
    let index = tooltipItem.dataIndex;
    let extraInfo = dataset.extraInfo ? dataset.extraInfo[index] : null;

    if (extraInfo) {
        return [
            `熱門度: ${tooltipItem.raw}`,
            `報名人數: ${extraInfo.signup}`,
            `核定名額: ${extraInfo.approved}`
        ];
    } else {
        return [`熱門度: ${tooltipItem.raw}`];
    }
}

</script>