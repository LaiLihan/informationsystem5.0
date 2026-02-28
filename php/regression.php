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

//執行查詢
$CheckSQL="SELECT * FROM regression ORDER BY school_year DESC"; 
$result=$db_link->query($CheckSQL);


//建構數組
$regression = array();
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $regression[] = $row;
    }
}
//返回JSON格式資料
header('Content-Type: application/json');
echo json_encode($regression);

//關閉連接
$db_link->close();
?>
