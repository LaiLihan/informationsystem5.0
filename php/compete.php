<?php
//連接資料庫
include("connect.php");

header("Content-type: text/html; charset=utf-8");
//建立資料庫連接
$slcab=mysqli_select_db($db_link,"informationsystem");

//檢查是否連接成功
if ($db_link->connect_error) {
    die("連接失敗: " . $db_link->connect_error);
}

//紀錄帳號
session_start();
$account = $_SESSION['account'];

//確認權限
$acc = "SELECT authority FROM account WHERE account = '$account'";
$accresult = $db_link->query($acc);

//權限判斷
if ($accresult->num_rows > 0) {
    $accrow = $accresult->fetch_assoc();
    $authority = intval($accrow['authority']);
    if($authority>=1 and $authority<=6){
        $CheckSQL="SELECT * FROM compete ORDER BY school_year DESC"; 
    }
    else if($authority==7 or $authority==8){
        $academy_query = "SELECT academy FROM information WHERE account_id = '$account'";
        $academy_result = $db_link->query($academy_query);
        if ($academy_result->num_rows > 0) {
            $academy_row = $academy_result->fetch_assoc();
            $academy = $academy_row['academy'];
            $CheckSQL = "SELECT * FROM compete WHERE academy = '$academy' ORDER BY school_year DESC";
        }
    }
    else if($authority==9 or $authority==10 or $authority==11){
        $dep = "SELECT authority FROM departmentauth ORDER BY id DESC LIMIT 1";
        $depresult = $db_link->query($dep);
        if ($depresult->num_rows > 0) {
            $deprow = $depresult->fetch_assoc();
            if ($deprow['authority'] == 1) {
                $academy_query = "SELECT academy FROM information WHERE account_id = '$account'";
                $academy_result = $db_link->query($academy_query);
                if ($academy_result->num_rows > 0) {
                    $academy_row = $academy_result->fetch_assoc();
                    $academy = $academy_row['academy'];
                    $CheckSQL = "SELECT * FROM compete WHERE academy = '$academy' ORDER BY school_year DESC";
                }
            } else {
                $department_query = "SELECT department FROM information WHERE account_id = '$account'";
                $department_result = $db_link->query($department_query);
                if ($department_result->num_rows > 0) {
                    $department_row = $department_result->fetch_assoc();
                    $department = $department_row['department'];
                    $CheckSQL = "SELECT * FROM compete WHERE ";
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
$result=$db_link->query($CheckSQL);

//建構數組
$compete = array();
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $compete[] = $row;
    }
}
//返回JSON格式資料
header('Content-Type: application/json');
echo json_encode($compete);

//關閉連接
$db_link->close();
?>
