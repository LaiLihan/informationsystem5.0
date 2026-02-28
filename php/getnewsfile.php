<?php
//用於取得資料庫中的newsfile資料
// 啟動會話
session_start();
//連接資料庫
include("connect.php");


$slcab = mysqli_select_db($db_link, "informationsystem");

//執行查詢
$CheckSQL="SELECT * FROM newsfile"; 
$result=$db_link->query($CheckSQL);


//建構數組
$news = array();
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $news[] = $row;
    }
}

//返回JSON格式資料
echo json_encode($news);

//關閉連接
$db_link->close();
?>
