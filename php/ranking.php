<?php
//用於印出資料庫中的ranking表單於網頁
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
$CheckSQL="SELECT * FROM ranking ORDER BY total DESC"; // 查詢 ranking 表中的所有數據，並根據 total 欄位降序排序
$result=$db_link->query($CheckSQL);


//建構數組
$ranking = array();
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $ranking[] = $row;
    }
}

//返回JSON格式資料
header('Content-Type: application/json');
echo json_encode($ranking);

//關閉連接
$db_link->close();
?>