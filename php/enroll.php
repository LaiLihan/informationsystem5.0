<?php
include("connect.php");

header("Content-type: text/html; charset=utf-8");


// 建立資料庫連接
$slcab = mysqli_select_db($db_link, "informationsystem");
// 檢查是否連接成功
if ($db_link->connect_error) {
    die("連接失敗: " . $db_link->connect_error);
}
// 獲取登入帳號的資訊
session_start();
$account = $_SESSION['account'];

$acc2 = "SELECT authority FROM account WHERE account = '$account'";
$acc2_result = $db_link->query($acc2);

if ($acc2_result->num_rows > 0) {
    $acc_row = $acc2_result->fetch_assoc();
    $authority = intval($acc_row['authority']);
    if($authority>=1 and $authority<=6){
        $CheckSQL="SELECT * FROM enroll ORDER BY school_year DESC"; 
    }
    else if($authority==7 or $authority==8){
        $academy_query = "SELECT academy FROM information WHERE account_id = '$account'";
        $academy_result = $db_link->query($academy_query);
        if ($academy_result->num_rows > 0) {
            $academy_row = $academy_result->fetch_assoc();
            $academy = $academy_row['academy'];
            $CheckSQL = "SELECT * FROM enroll WHERE academy = '$academy' ORDER BY school_year DESC";
        }
    }
    else if($authority==9 or $authority==10 or $authority==11){
        $depart1 = "SELECT authority FROM departmentauth ORDER BY id DESC LIMIT 1";
        $depart_result = $db_link->query($depart1);
        if ($depart_result->num_rows > 0) {
            $deprow = $depart_result->fetch_assoc();
            if ($deprow['authority'] == 1) {
                $academy_query = "SELECT academy FROM information WHERE account_id = '$account'";
                $academy_result = $db_link->query($academy_query);
                if ($academy_result->num_rows > 0) {
                    $academy_row = $academy_result->fetch_assoc();
                    $academy = $academy_row['academy'];
                    $CheckSQL = "SELECT * FROM enroll WHERE academy = '$academy' ORDER BY school_year DESC";
                }
            } else {
                $department_query = "SELECT department FROM information WHERE account_id = '$account'";
                $department_result = $db_link->query($department_query);
                if ($department_result->num_rows > 0) {
                    $department_row = $department_result->fetch_assoc();
                    $department = $department_row['department'];
                    $CheckSQL = "SELECT * FROM enroll WHERE ";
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
    else if($authority==999){
        echo '此權限身份已被停用';
        }
    else{
        echo '不存在此權限身份 !';
    }
}

// 執行查詢
$result = $db_link->query($CheckSQL);

if ($result->num_rows === 0) {
    echo json_encode([]); // 返回空數組
    $db_link->close();
    return;
}
// 建構數組
$enroll = array();
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $enroll[] = $row;
    }
}

// 返回 JSON 格式資料
echo json_encode($enroll);

// 關閉連接
$db_link->close();
?>