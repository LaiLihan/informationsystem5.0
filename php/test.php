<?php
//用於依據用戶權限印出資料庫中的test表單於網頁
// 連接資料庫
include("connect.php");

header("Content-type: text/html; charset=utf-8");


// 建立資料庫連接
$slcab = mysqli_select_db($db_link, "informationsystem");

// 檢查是否連接成功
if ($db_link->connect_error) {
    die("連接失敗: " . $db_link->connect_error);
}

session_start(); // 啟動會話
$account = $_SESSION['account']; // 獲取當前用戶的帳號

// 查詢當前用戶的權限
$acc = "SELECT authority FROM account WHERE account = '$account'";
$accresult = $db_link->query($acc);

if ($accresult->num_rows > 0) {
    $accrow = $accresult->fetch_assoc();
    $authority = intval($accrow['authority']); // 將權限轉換為數值
    
    // 根據權限設置查詢 SQL 語句
    if ($authority >= 1 && $authority <= 6) {
        $CheckSQL = "SELECT * FROM test ORDER BY school_year DESC"; // 權限 1-6：查詢所有資料
    }
    else if ($authority == 7 || $authority == 8) {
        // 權限 7-8：查詢用戶所屬學院的資料
        $academy_query = "SELECT academy FROM information WHERE account_id = '$account'";
        $academy_result = $db_link->query($academy_query);
        if ($academy_result->num_rows > 0) {
            $academy_row = $academy_result->fetch_assoc();
            $academy = $academy_row['academy'];
            $CheckSQL = "SELECT * FROM test WHERE academy = '$academy' ORDER BY school_year DESC";
        }
    }
    else if ($authority == 9 || $authority == 10 || $authority == 11) {
        // 權限 9-10：根據 departmentauth 表中的權限設置查詢範圍
        $dep = "SELECT authority FROM departmentauth ORDER BY id DESC LIMIT 1";
        $depresult = $db_link->query($dep);
        if ($depresult->num_rows > 0) {
            $deprow = $depresult->fetch_assoc();
            if ($deprow['authority'] == 1) {
                // 查詢用戶所屬學院的資料
                $academy_query = "SELECT academy FROM information WHERE account_id = '$account'";
                $academy_result = $db_link->query($academy_query);
                if ($academy_result->num_rows > 0) {
                    $academy_row = $academy_result->fetch_assoc();
                    $academy = $academy_row['academy'];
                    $CheckSQL = "SELECT * FROM test WHERE academy = '$academy' ORDER BY school_year DESC";
                }
            } else {
                // 查詢用戶所屬系所的資料
                $department_query = "SELECT department FROM information WHERE account_id = '$account'";
                $department_result = $db_link->query($department_query);
                if ($department_result->num_rows > 0) {
                    $department_row = $department_result->fetch_assoc();
                    $department = $department_row['department'];
                    $CheckSQL = "SELECT * FROM test WHERE ";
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
    else if ($authority == 999) {
        echo '此權限身份已被停用'; // 權限 999：身份被停用
    }
    else {
        echo '不存在此權限身份 !'; // 無效的權限身份
    }
}

// 執行查詢並獲取結果
$result = $db_link->query($CheckSQL);

// 構建數組
$specialized = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $test[] = $row; // 將查詢結果添加到數組中
    }
}

// 返回 JSON 格式資料
header('Content-Type: application/json');
echo json_encode($test);

// 關閉連接
$db_link->close();
?>
