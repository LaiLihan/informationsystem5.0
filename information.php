<?php
    session_start();
    function isTokenExpired() {
        if (isset($_SESSION['expiration_time']) && $_SESSION['expiration_time'] < time()) {
            return true; // Token 已過期
        } else {
            return false; // Token 未過期
        }
    }

    if (isset($_SESSION['account']) && isset($_SESSION['token']) && !empty($_SESSION['token'])) {
        if (isTokenExpired()) {
            header("Location:./login.php");
            session_destroy();
            exit();
        }
    } else {
        header("Location:./login.php");
        session_destroy();
        exit();
    }
?>

<!DOCTYPE html>
<html lang="zh-Hant">
    <head>
        <meta charset="utf-8">
        <title>輔仁大學招生戰情室4.0</title>
        <!-- 加载 jQuery -->
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <!--<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">-->
        <link rel="stylesheet" type="text/css" href="./css/informationsystem.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
        <script type="text/javascript" src="javascript/main.js"></script>
        <script type="text/javascript" src="javascript/news.js"></script>
        <script type="text/javascript" src="javascript/schooluploadfile.js"></script>
        <script type="text/javascript" src="javascript/addtest.js"></script>
        <!--<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>-->
        <!--<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>-->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <!-- Bootstrap Table -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.2/dist/bootstrap-table.min.js"></script>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.2/dist/bootstrap-table.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.2/dist/extensions/filter-control/bootstrap-table-filter-control.min.js"></script>
        <!--引入icon圖示-->
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" crossorigin="anonymous">
        <!-- 引入 Bootstrap Icons CSS 文件 -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

        <!-- 引入 Bootstrap export 文件 -->
        <script src="https://cdn.jsdelivr.net/npm/tableexport.jquery.plugin@1.29.0/tableExport.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap-table@1.22.5/dist/extensions/export/bootstrap-table-export.min.js"></script>
        <script>
            function DoCellData(cell, row, col, data) {
                if(row === 0)
                    return $(cell).find('.th-inner').text().trim();
                else
                    return data;
            }
        </script>

    </head>

    <body>
        <div class="nav flex-column" id="v-pills-tab" role="tablist" aria-orientation="vertical">
            <div class="container-fluid">
                <!-- 頂部區域 -->
                <div class="row main-header">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="header-title">輔仁大學招生戰情室4.0</span>
                            <div>
                                <a href="changepassword.php" class="btn btn-header mr-3">修改密碼</a>
                                <a href="php/logout.php" class="btn btn-header" id='logout'>登出</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 主體區域 -->
                <div class="row">
                    <!-- 左側導航欄 -->
                    <div class="col-2 sidebar" id="sidebar">
                        <!-- 導航索引 -->
                        <div>
                            <a class="link active" id="newsLink" data-bs-toggle="pill" data-bs-target="#va" 
                               type="button" role="tab" aria-controls="va" aria-selected="true">公告</a>
                        </div>       
                        <div>
                            <a class="link" id="reportLink" data-bs-toggle="collapse" href="#multi" 
                               aria-expanded="false" aria-controls="multiCollapseExample1">招生研究分析查詢</a>
                        </div>                
                        <!-- 折疊子項目 -->                
                        <div class="col">
                            <div class="collapse" id="multi">
                                <a class="list" id="enrollList" data-bs-toggle="pill" data-bs-target="#multi5" 
                                   type="button" role="tab" aria-controls="multi5" aria-selected="false">日間部新生註冊率</a>
                                <a class="list" id="pipelineList" data-bs-toggle="pill" data-bs-target="#multi1" type="button" role="tab" aria-controls="multi1" aria-selected="false">全校新生在校平均成績</a>
                                <a class="list" id="schoolingsituationList" data-bs-toggle="pill" data-bs-target="#multi2" type="button" role="tab" aria-controls="multi2" aria-selected="false">全校整體就學現況</a>
                                <a class="list" id="learningsituationList" data-bs-toggle="pill" data-bs-target="#multi3" type="button" role="tab" aria-controls="multi3" aria-selected="false">全校跨領域學習情況</a>
                                <a class="list" id="acceptanceList" data-bs-toggle="pill" data-bs-target="#multi7" type="button" role="tab" aria-controls="multi7" aria-selected="false">全校系所錄取率</a>
                                <a class="list" id="vacancyList" data-bs-toggle="pill" data-bs-target="#multi8" type="button" role="tab" aria-controls="multi8" aria-selected="false">全校系所缺額率</a>
                                <a class="list" id="popularList" data-bs-toggle="pill" data-bs-target="#multi9" type="button" role="tab" aria-controls="multi9" aria-selected="false">全校系所熱門度</a>
                                <a class="list" id="academicList" data-bs-toggle="pill" data-bs-target="#multi10" type="button" role="tab" aria-controls="multi10" aria-selected="false">全校系所學測成績分布</a>
                            </div>
                        </div>  
                        <div>
                            <a class="link" id="downloadLink" data-bs-toggle="collapse" href="#downloads" 
                               aria-expanded="false" aria-controls="multiCollapseExample3">招生分析研究報告檔案下載</a>
                        </div>
                        <div class="col">
                            <div class="collapse" id="downloads">
                                <a class="list" id="testresultList" data-bs-toggle="pill" data-bs-target="#multi4" type="button" role="tab" aria-controls="multi4" aria-selected="false">檢定結果</a>  
                                <a class="list" id="regressionList" data-bs-toggle="pill" data-bs-target="#multi12" type="button" role="tab" aria-controls="multi12" aria-selected="false">書審資料迴歸分析</a>
                                <a class="list" id="regressionOlapList" data-bs-toggle="pill" data-bs-target="#multi13" type="button" role="tab" aria-controls="multi13" aria-selected="false">書審資料OLAP</a> <!-- 加一頁書審資料OLAP_NEW -->
                                <a class="list" id="competeList" data-bs-toggle="pill" data-bs-target="#multi11" type="button" role="tab" aria-controls="multi11" aria-selected="false">競爭校系相關名單</a>
                                <a class="list" id="fileList" data-bs-toggle="pill" data-bs-target="#ve" type="button" role="tab" aria-controls="ve" aria-selected="false">招生分析研究報告</a>
                            </div>
                        </div> 
                        
                        <div>
                            <a class="link" id="employmentList" data-bs-toggle="pill" data-bs-target="#employment" type="button" role="tab" aria-controls="employment" aria-selected="false">招生專業化就業分析研究報告</a>
                        </div>
                        <div>
                            <a class="link" id="statisticLink" data-bs-toggle="collapse" href="#vc" aria-expanded="false" aria-controls="vc" aria-selected="false">最高權限專用統計報表</a>
                        </div>
                        <!-- 折疊子項目 -->                
                        <div class="col">
                            <div class="collapse" id="vc">
                                <a class="list" id="studentList" data-bs-toggle="pill" data-bs-target="#vc1" type="button" role="tab" aria-controls="vc1" aria-selected="false">日間部在學生名冊</a>
                                <a class="list" id="studentinfoList" data-bs-toggle="pill" data-bs-target="#vc2" type="button" role="tab" aria-controls="vc2" aria-selected="false">在校生入學管道生源</a>
                                <a class="list" id="studentSummaryList" data-bs-toggle="pill" data-bs-target="#vc4" type="button" role="tab" aria-controls="vc4" aria-selected="false">在校生入學管道生源彙總表</a>
                                <a class="list" id="rankingList" data-bs-toggle="pill" data-bs-target="#vc3" type="button" role="tab" aria-controls="vc3" aria-selected="false">各學年度生源前50高中學校</a>
                                <a class="list" id="rankingList2" data-bs-toggle="pill" data-bs-target="#vc5" type="button" role="tab" aria-controls="vc5" aria-selected="false">各學年度生源前50高中學校列表</a>
                            </div>
                        </div> 
                        <div>
                            <a class="link" id="NCULink" data-bs-toggle="pill" data-bs-target="#vb" type="button" role="tab" aria-controls="vb" aria-selected="false">中山大學分析輔助工具</a>
                        </div>
                        <!-- 底部固定項目 -->
                        <div style="position: absolute; bottom: 0;">
                            <a class="link" id="accountLink" data-bs-toggle="pill" data-bs-target="#vf" 
                               type="button" role="tab" aria-controls="vf" aria-selected="false">查詢使用狀況</a>
                        </div>
                    </div>
                    <div class="col-10 content">
                        <div class="container">
                            <!-- 網頁內容變動處 -->
                            <div class="tab-content" id="v-pills-tabContent">
                                <!-- 各頁面內容 -->
                                <div class="tab-pane fade show active" id="va" role="tabpanel" aria-labelledby="va-tab">
                                    <?php include('news.php')?>
                                </div>
                            <div class="tab-pane fade" id="multi1" role="tabpanel" aria-labelledby="multi1-tab">
                                    <?php include('pipeline.php')?>
                                </div>
                                <div class="tab-pane fade" id="multi2" role="tabpanel" aria-labelledby="multi2-tab">
                                    <?php include('schoolingsituation.php')?>
                                </div>
                                <div class="tab-pane fade" id="multi3" role="tabpanel" aria-labelledby="multi3-tab">
                                    <?php include('learningsituation.php')?>
                                </div>
                                <div class="tab-pane fade" id="multi4" role="tabpanel" aria-labelledby="multi4-tab">
                                    <?php include('test.php')?>
                                </div>
                                <div class="tab-pane fade" id="multi5" role="tabpanel" aria-labelledby="multi5-tab">
                                    <?php include('enroll.php')?>
                                </div>
                                <div class="tab-pane fade" id="multi7" role="tabpanel" aria-labelledby="multi7-tab">
                                    <?php include('acceptance.php')?>
                                </div>
                                <div class="tab-pane fade" id="multi8" role="tabpanel" aria-labelledby="multi8-tab">
                                    <?php include('vacancy.php')?>
                                </div>
                                <div class="tab-pane fade" id="multi9" role="tabpanel" aria-labelledby="multi9-tab">
                                    <?php include('popular.php')?>
                                </div>
                                <div class="tab-pane fade" id="multi10" role="tabpanel" aria-labelledby="multi10-tab">
                                    <?php include('gsat.php')?>
                                </div>
                                <div class="tab-pane fade" id="multi11" role="tabpanel" aria-labelledby="multi11-tab">
                                    <?php include('compete.php')?>
                                </div>
                                <div class="tab-pane fade" id="multi12" role="tabpanel" aria-labelledby="multi12-tab">
                                    <?php include('regression4_0.php');?>
                                </div>
                                <div class="tab-pane fade" id="multi13" role="tabpanel" aria-labelledby="multi13-tab"><!--新增迴歸OLAP_NEW-->
                                    <?php 
                                    
                                        include('regression.php');//新增迴歸OLAP_NEW
                                    ?>
                                </div>
                                <div class="tab-pane fade" id="vb" role="tabpanel" aria-labelledby="vb-tab">
                                    <?php include('nsyuLearning.php')?>
                                </div>
                                <div class="tab-pane fade" id="vc1" role="tabpanel" aria-labelledby="vc1-tab">
                                    <?php include('student.php')?>
                                </div>
                                <div class="tab-pane fade" id="vc2" role="tabpanel" aria-labelledby="vc2-tab">
                                    <?php include('studentinfo.php')?>  <!--表格-在校生入學管道生源-->
                                </div>
                                <div class="tab-pane fade" id="vc4" role="tabpanel" aria-labelledby="vc4-tab">
                                    <?php include('studentSummary.php')?>  <!--表格-在校生入學管道生源-->
                                </div>
                                <div class="tab-pane fade" id="vc3" role="tabpanel" aria-labelledby="vc3-tab">          
                                    <?php include('ranking.php')?>
                                </div>
                                <div class="tab-pane fade" id="vc5" role="tabpanel" aria-labelledby="vc5-tab">          
                                    <?php include('ranking2.php')?>
                                </div>
                                <div class="tab-pane fade" id="ve" role="tabpanel" aria-labelledby="ve-tab">
                                    <?php include('downloadfiles.php')?>   <!--檔案下載-->
                                </div>
                                <div class="tab-pane fade" id="employment" role="tabpanel" aria-labelledby="employment-tab">
                                    <?php include('employmentfiles.php')?>   <!--檔案下載-->
                                </div>
                                <div class="tab-pane fade" id="vf" role="tabpanel" aria-labelledby="vf-tab">
                                    <ul class="nav nav-tabs btn-group col-6" id="myTab" role="group">
                                        <button class="nav-link active btn btn-danger" id="home-tab"  data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true" style="font-size: 22px;font-weight: bold;color: white;font-family: 'Inter', sans-serif;">帳號管理</button>                
                                        <button class="nav-link btn btn-warning" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false" style="font-size: 22px;font-weight: bold;color: white;font-family: 'Inter', sans-serif;">檔案管理</button>
                                        <button class="nav-link btn btn-success" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false" style="font-size: 22px;font-weight: bold;color: white;font-family: 'Inter', sans-serif;">公告管理</button>
                                    </ul>
                                    <div class="tab-content" id="myTabContent">
                                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                            <?php include('addcount.php')?>
                                            <?php include('accounttable.php')?>
                                        </div>
                                        <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                            <?php include('newsfiletable.php')?>
                                            <?php include('addnewsfile.php')?>
                                        </div>
                                        <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                                            <?php include('newstable.php')?>
                                            <?php include('addnews.php')?>
                                        </div>
                                    </div>
                                </div> 
                            </div>
                        </div>
                    </div>
                </div>
            <img src="assets/聖母像.png" alt="聖母像" style="width: 20%; position: absolute; z-index: -1; left: -3%; bottom: 2%"/>
            </div>
        </div>
    </body>
    <!-- Bootstrap Table 繁體中文本地化 -->
    <script>
        $(function() {
            $.extend($.fn.bootstrapTable.defaults, {
                formatShowingRows: function (pageFrom, pageTo, totalRows) {
                    return '顯示第 ' + pageFrom + ' 到第 ' + pageTo + ' 筆資料，總共 ' + totalRows + ' 筆資料';
                },
                formatRecordsPerPage: function (pageNumber) {
                    return '每頁顯示 ' + pageNumber + ' 筆資料';
                },
                formatNoMatches: function () {
                    return '沒有找到匹配的資料';
                },
                formatSearch: function () {
                    return '搜尋';
                },
                formatRefresh: function () {
                    return '重新整理';
                },
                formatToggle: function () {
                    return '切換視圖';
                },
                formatColumns: function () {
                    return '欄位';
                },
                formatAllRows: function () {
                    return '所有';
                }
            });
        });
    </script>
    <script>//功能列
        //權限對應表
        var navPermissionMapping = {
            // 主父級連結
            news: "#newsLink",             // 公告
            olap: "#olapLink",             // OLAP
            report: "#reportLink",         // 招生研究分析報告
            file: "#downloadLink",         // 招生研究分析報告檔案下載
            statistic: "#statisticLink",   // 統計報表
            ncu: "#NCULink",              // 中山大學分析輔助工具
            account: "#accountLink",       // 查詢使用狀況
            
            // 折疊子項（OLAP下的子項）
            enroll: "#enrollList",         // 日間部新生註冊率
            
            // 折疊子項（招生研究分析報告下的子項）
            pipeline: "#pipelineList",             // 各年度三大入學管道
            schoolingsituation: "#schoolingsituationList",   // 全校整體就學現況
            learningsituation: "#learningsituationList",     // 全校跨領域學習情況
            acceptance: "#acceptanceList",         // 全校系所錄取率
            vacancy: "#vacancyList",              // 全校系所缺額率
            popular: "#popularList",              // 全校系所熱門度
            academic: "#academicList",            // 全校系所學測成績分布
            
            // 折疊子項（招生研究分析報告檔案下載下的子項）
            testresult: "#testresultList",    // 檢定結果
            fileReport: "#fileList",          // 招生專業化
            compete: "#competeList",          // 競爭校系相關名單
            regression: "#regressionList",    // 招生分析研究報告
            
            // 折疊子項（統計報表下的子項）
            student: "#studentList",          // 日間部在學生名冊
            studentinfo: "#studentinfoList",  // 在校生入學管道生源
            studentsummary: "#studentSummaryList",  // 在校生入學管道生源彙總表
            ranking: "#rankingList",          // 各學年度生源前50高中學校
            ranking2: "#rankingList2",        // 各學年度生源前50高中學校列表
        };
        document.addEventListener('DOMContentLoaded', function() {
            $('#sidebar').hide(); // 初始隱藏側邊欄
            $.post('php/function.php', function(response) {
                if (response && response.length > 0) {
                    var permissions = response[0]; // 獲取權限對象
                    // console.log("完整權限數據：", permissions);
                    // 遍歷權限對象，顯示或隱藏對應的導航項目
                    for (var permission in permissions) {
                        if (permissions.hasOwnProperty(permission)) {
                            var navItem = navPermissionMapping[permission];
                            if (navItem) {
                                if (permissions[permission] === '1') {
                                    $(navItem).show();
                                } else {
                                    $(navItem).hide();
                                }
                            }
                        }
                    }
                    $('#sidebar').fadeIn(500); // 顯示側邊欄
                } else {
                    console.log("未收到有效的權限數據");
                }
            }, 'json').fail(function(xhr, status, error) {
                console.error("請求權限數據失敗:", xhr.responseText);
                $('#sidebar').fadeIn(500); // 即使請求失敗也顯示側邊欄
            });
        });
    </script>
    <script>
        /*
        document.addEventListener('DOMContentLoaded', function() {
            localStorage.removeItem("activeLinkId");
            localStorage.removeItem("activeListId");
            localStorage.removeItem("activeNavListId");
        });*/
        $( document ).ready(function() {
            // 獲取當前活動連結的ID
            const activeLinkId = localStorage.getItem("activeLinkId");
            const activeListId = localStorage.getItem("activeListId");
            const activeNavListId = localStorage.getItem("activeNavListId");
            const links = document.querySelectorAll(".link");
            const lists = document.querySelectorAll(".list");
            const navLists = document.querySelectorAll(".nav-link");

            // 如果存在活動連結ID，則添加活動類
            if (activeLinkId) {
                if(activeLinkId != "newsLink"){
                    $("#newsLink").removeClass("active");
                    $("#va").removeClass("show active");
                }
                if(activeLinkId == "accountLink"){
                    $("#home-tab").removeClass("active");
                    $("#home").removeClass("show active");
                }
                switch (activeLinkId){
                    case "olapLink":
                        $("#enrollList").addClass("active");
                        $("#multi5").addClass("show active");
                        break;
                    case "reportLink":
                        $("#reportLink").addClass("active");
                        switch (activeListId){
                            case "schoolingsituationList":
                                $("#schoolingsituationList").addClass("show active");
                                $("#multi2").addClass("show active");
                                break;
                            case "learningsituationList":
                                $("#learningsituationList").addClass("show active");
                                $("#multi3").addClass("show active");
                                break;
                            case "acceptanceList":
                                $("#acceptanceList").addClass("show active");
                                $("#multi7").addClass("show active");
                                break;
                            case "vacancyList":
                                $("#vacancyList").addClass("show active");
                                $("#multi8").addClass("show active");
                                break;
                            case "popularList":
                                $("#popularList").addClass("show active");
                                $("#multi9").addClass("show active");
                                break;
                            case "academicList":
                                $("#academicList").addClass("show active");
                                $("#multi10").addClass("show active");
                                break;
                            default:
                                $("#pipelineList").addClass("show active");
                                $("#multi1").addClass("show active");
                                break;
                        }
                        break;
                    case "downloadLink":
                        $("#downloadLink").addClass("active");
                        switch (activeListId){
                            case "fileList":
                                $("#fileList").addClass("show active");
                                $("#ve").addClass("show active");
                                break;
                            case "competeList":
                                $("#competeList").addClass("show active");
                                $("#multi11").addClass("show active");
                                break;
                            case "regressionList":
                                $("#regressionList").addClass("show active");
                                $("#multi12").addClass("show active");
                                break;
                            case "regressionOlapList"://迴歸OLAP_NEW
                                $("#regressionOlapList").addClass("show active");
                                $("#multi13").addClass("show active");
                                break;
                            case "employmentList":
                                $("#employmentList").addClass("show active");
                                $("#employment").addClass("show active");
                                break;
                            default:
                                $("#testresultList").addClass("show active");
                                $("#multi4").addClass("show active");
                                break;
                        }
                        break;
                    case "NCULink":
                        $("#NCULink").addClass("active");
                        $("#vb").addClass("show active");
                        break;
                    case "statisticLink":
                        $("#statisticLink").addClass("active");
                        switch (activeListId){
                            case "studentinfoList":
                                $("#studentinfoList").addClass("show active");
                                $("#vc2").addClass("show active");
                                break;
                            case "rankingList":
                                $("#rankingList").addClass("show active");
                                $("#vc3").addClass("show active");
                                break;
                            case "studentSummaryList":
                                $("#studentSummaryList").addClass("show active");
                                $("#vc4").addClass("show active");
                                break;
                            case "rankingList2":
                                $("#rankingList2").addClass("show active");
                                $("#vc5").addClass("show active");
                                break;
                            default:
                                $("#studentList").addClass("show active");
                                $("#vc1").addClass("show active");
                                break;
                        }
                        break;
                    case "accountLink":
                        $("#accountLink").addClass("active");
                        $("#vf").addClass("show active");
                        switch (activeNavListId){
                            case "profile-tab":
                                $("#profile-tab").addClass("active");
                                $("#profile").addClass("show active");
                                break;
                            case "contact-tab":
                                $("#contact-tab").addClass("active");
                                $("#contact").addClass("show active");
                                break;
                            default:
                                $("#home-tab").addClass("active");
                                $("#home").addClass("show active");
                                break;
                        }
                        break;
                    }   
            }

            // 為所有連結添加點擊事件監聽器
            links.forEach(link => {
                link.addEventListener("click", function(event) {
                    localStorage.setItem("activeLinkId", this.id);
                });
            });
            lists.forEach(link => {
                link.addEventListener("click", function(event) {
                    localStorage.setItem("activeListId", this.id);
                    // 根據點擊的項目設置對應的活動連結ID
                    if(this.id == "schoolingsituationList" || this.id == "learningsituationList" || this.id == "pipelineList" ||
                       this.id == "acceptanceList" || this.id == "vacancyList" || this.id == "popularList" || this.id == "academicList"){
                            localStorage.setItem("activeLinkId", "reportLink");
                    }
                    
                    else if(//為了增加OLAP頁面_NEW
                        this.id == "testresultList" || 
                        this.id == "competeList" || 
                        this.id == "regressionList" || 
                        this.id == "regressionOlapList" || 
                        this.id == "fileList" ||
                        this.id == "employmentList"
                    ){
                        localStorage.setItem("activeLinkId", "downloadLink");
                    }
                    else{
                        localStorage.setItem("activeLinkId", "statisticLink");
                    }
                });
            });
            navLists.forEach(link => {
                link.addEventListener("click", function(event) {
                    localStorage.setItem("activeNavListId", this.id);
                    localStorage.setItem("activeLinkId", "accountLink");
                });
            });

            // 登出時清除本地儲存
            $('#logout').click(function(){
                localStorage.clear();
            });
        });

        // 處理表格單元格數據
         function DoCellData(cell, row, col, data) {
             if(row === 0)
                 return $(cell).find('.th-inner').text().trim();
            else
                 return data;
         }
    </script>
</html>












