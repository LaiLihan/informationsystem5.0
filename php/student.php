<?php
// 連接資料庫
include("connect.php");
header("Content-type: text/html; charset=utf-8");
// 建立資料庫連接
$slcab = mysqli_select_db($db_link, "informationsystem");

// 檢查是否連接成功
if ($db_link->connect_error) {
    die("連接失敗: " . $db_link->connect_error);
}

// 通過 POST 方法獲取選擇的入學年度
$school_year = $_POST['school_year_select'];

// 獲取登入帳號的資訊
session_start();
$account = $_SESSION['account'];

// 根據登入帳號查詢對應的權限
$accountAuthSQL = "SELECT authority FROM account WHERE account = '$account'";
$accountAuthResult = $db_link->query($accountAuthSQL);

if ($accountAuthResult->num_rows > 0) {
    $accountAuthRow = $accountAuthResult->fetch_assoc();
    $authority = $accountAuthRow['authority'];
} else {
    // 如果無法獲取權限，設置一個默認值
    $authority = '0';
}

// 根據登入帳號的權限動態生成 SQL 查詢
$sql = "SELECT status, student_id, name, identity, school_year, semester, academy, department, pipeline, nationality, graduate FROM student WHERE school_year = '$school_year'";

// 如果權限值是9或10，查詢 departmentauth 資料表中最新一筆記錄，檢查權限是否為1
if ($authority == '9' || $authority == '10' || $authority == '11') {
    $departmentAuthSQL = "SELECT authority FROM departmentauth ORDER BY id DESC LIMIT 1";
    $departmentAuthResult = $db_link->query($departmentAuthSQL);
    if ($departmentAuthResult->num_rows > 0) {
        $departmentAuthRow = $departmentAuthResult->fetch_assoc();
        if ($departmentAuthRow['authority'] == '1') {
            // 權限為1，設置 SQL 條件
            $sql .= " AND academy IN (SELECT academy FROM information WHERE account_id = '$account')";
        } else {
            // 權限不是1，僅能看到自己所屬的院系
            $department_query = "SELECT department FROM information WHERE account_id = '$account'";
            $department_result = $db_link->query($department_query);
            $department_row = $department_result->fetch_assoc();
            $department = $department_row['department'];
            $departments = explode('/',$department);
            $sql .= " AND (";
            foreach($departments as $value){
                $sql.= "department LIKE '%$value%' OR ";
            }
            $sql = substr($sql, 0, -3);
            $sql.= ")";
        }
    }
}

// 如果權限值是7或8，可以查詢所屬學院的所有學系的資料
if ($authority == '7' || $authority == '8') {
    $sql .= " AND academy IN (SELECT academy FROM information WHERE account_id = '$account')";
}

// 執行查詢
$result = $db_link->query($sql);

if ($result->num_rows === 0) {
    echo json_encode([]); // 返回空數組
    $db_link->close();
    return;
}

// 建構數組
$studentlist = array();
while ($row = $result->fetch_assoc()) {
    $studentlist[] = $row;
}


// 返回 JSON 格式資料
header('Content-Type: application/json');
echo json_encode($studentlist);

// 關閉連接
$db_link->close();
?>