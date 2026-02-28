<?php
include("connect.php");

header("Content-type: text/html; charset=utf-8");



//選擇資料庫
$slcab = mysqli_select_db($db_link, "informationsystem");
if ($db_link->connect_error) {
    die("連接失敗: " . $db_link->connect_error);
}

session_start();
$account = $_SESSION['account'] ?? 'guest';  // 如果没有account，則默認為'guest'
$accountAuthSQL = "SELECT authority FROM account WHERE account = '$account'";
$accountAuthResult = $db_link->query($accountAuthSQL);
$authority = $accountAuthResult->num_rows > 0 ? $accountAuthResult->fetch_assoc()['authority'] : '0';

//選取學生資訊
$sql = "SELECT * FROM studentinfo";
// 根據用戶權限篩選資料範圍
if ($authority == '9' || $authority == '10' || $authority == '11') {
    $departmentAuthSQL = "SELECT authority FROM departmentauth ORDER BY id DESC LIMIT 1";
    $departmentAuthResult = $db_link->query($departmentAuthSQL);
    if ($departmentAuthResult->num_rows > 0) {
        $departmentAuthRow = $departmentAuthResult->fetch_assoc();
        if ($departmentAuthRow['authority'] == '1') {
            // 權限為1，設置 SQL 條件
            $sql .= " WHERE academy IN (SELECT academy FROM information WHERE account_id = '$account')";
        } else {
            // 權限不是1，僅能看到自己所屬的院系
            $department_query = "SELECT department FROM information WHERE account_id = '$account'";
            $department_result = $db_link->query($department_query);
            $department_row = $department_result->fetch_assoc();
            $department = $department_row['department'];
            $departments = explode('/',$department);
            $sql .= " WHERE (";
            foreach($departments as $value){
                $sql.= "department LIKE '%$value%' OR ";
            }
            $sql = substr($sql, 0, -3);
            $sql.= ")";
        }
    }
} elseif ($authority == '7' || $authority == '8') {
    $sql .= " WHERE academy IN (SELECT academy FROM information WHERE account_id = '$account')";
}

$sql .= " ORDER BY school_year DESC";
$result = $db_link->query($sql);

if ($result->num_rows === 0) {
    header('Content-Type: application/json');
    echo json_encode([]); // Return empty array
    $db_link->close();
    return;
}
// 初始化一個空數組用於儲存學生資料
$studentlist = [];
while ($row = $result->fetch_assoc()) {
    $studentlist[] = $row;
}

header('Content-Type: application/json');
echo json_encode($studentlist);//輸出學生資料的JSON格式

$db_link->close();
?>
