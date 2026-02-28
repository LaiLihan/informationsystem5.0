<?php
// 包含資料庫連接文件
include("connect.php");
// 設置HTTP頭為HTML格式，並指定編碼為UTF-8
header("Content-type: text/html; charset=utf-8");

// 建立資料庫連接並選擇資料庫
$slcab = mysqli_select_db($db_link, "informationsystem");
// 檢查是否成功連接到資料庫
if ($db_link->connect_error) {
    die("連接失敗: " . $db_link->connect_error);
}

// 啟動session以便獲取用戶的帳號信息
session_start();
$account = $_SESSION['account'];

// 查詢當前用戶的權限
$acc2 = "SELECT authority FROM account WHERE account = '$account'";
$acc2_result = $db_link->query($acc2);

// 如果查詢結果中存在該帳號的權限
if ($acc2_result->num_rows > 0) {
    $acc_row = $acc2_result->fetch_assoc();
    $authority = intval($acc_row['authority']);
    
    // 根據用戶的權限來決定SQL查詢語句
    if($authority >= 1 && $authority <= 6){
        $CheckSQL = "SELECT * FROM schoolfile ORDER BY school_year DESC";
    }
    else if($authority == 7 || $authority == 8){
        // 查詢用戶所屬學院
        $academy_query = "SELECT academy FROM information WHERE account_id = '$account'";
        $academy_result = $db_link->query($academy_query);
        if ($academy_result->num_rows > 0) {
            $academy_row = $academy_result->fetch_assoc();
            $academy = $academy_row['academy'];
            $CheckSQL = "SELECT * FROM schoolfile WHERE academy = '$academy' ORDER BY school_year DESC";
        }
    }
    else if($authority == 9 || $authority == 10 || $authority == 11){
        // 查詢系所權限
        $depart1 = "SELECT authority FROM departmentauth ORDER BY id DESC LIMIT 1";
        $depart_result = $db_link->query($depart1);
        if ($depart_result->num_rows > 0) {
            $deprow = $depart_result->fetch_assoc();
            if ($deprow['authority'] == 1) {
                // 查詢用戶所屬學院
                $academy_query = "SELECT academy FROM information WHERE account_id = '$account'";
                $academy_result = $db_link->query($academy_query);
                if ($academy_result->num_rows > 0) {
                    $academy_row = $academy_result->fetch_assoc();
                    $academy = $academy_row['academy'];
                    $CheckSQL = "SELECT * FROM schoolfile WHERE academy = '$academy' ORDER BY school_year DESC";
                }
            } else {
                // 查詢用戶所屬系所
                $department_query = "SELECT department FROM information WHERE account_id = '$account'";
                $department_result = $db_link->query($department_query);
                if ($department_result->num_rows > 0) {
                    $department_row = $department_result->fetch_assoc();
                    $department = $department_row['department'];
                    $CheckSQL = "SELECT * FROM schoolfile WHERE ";
                    $departments = explode('/',$department);
                    foreach($departments as $value){
                        $CheckSQL.= "department LIKE '%$value%' OR ";
                    }
                    $CheckSQL = substr($CheckSQL, 0, -3);
                    $CheckSQL.= " ORDER BY school_year DESC";
                }
            }
        }
    }
    else if($authority == 999){
        echo json_encode(['error' => '此權限身份已被停用']);
        exit;
    }
    else{
        echo json_encode(['error' => '不存在此權限身份 !']);
        exit;
    }
    
}

// 執行查詢並獲取結果
$result = $db_link->query($CheckSQL);

// 建構數組以儲存查詢結果
$newslist = array();
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $newslist[] = $row;
    }
}

// 返回JSON格式資料
echo json_encode($newslist);

// 關閉資料庫連接
$db_link->close();
?>
