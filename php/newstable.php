<?php
//用於印出資料庫中的news表單於網頁
// 啟動會話
session_start();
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
$CheckSQL = "SELECT * FROM news ORDER BY id DESC"; // 查詢 news 表中的所有數據，並根據 id 欄位降序排序
$result=$db_link->query($CheckSQL);


//建構數組
$news = array();
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $news[] = $row;
    }
}

//返回JSON格式資料
header('Content-Type: application/json');
echo json_encode($news);

//關閉連接
$db_link->close();
?>
