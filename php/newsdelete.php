<?php
//用於刪除所選的news資料於資料庫
//連接資料庫
include("connect.php");

header("Content-type: text/html; charset=utf-8");




//建立資料庫連接
$slcab=mysqli_select_db($db_link,"informationsystem");

//檢查是否連接成功
if ($db_link->connect_error) {
    die("連接失敗: " . $db_link->connect_error);
}

// 检查是否设置了标题参数
$id = $_GET['id'];

// 准备 SQL 语句
$sql = "DELETE FROM news WHERE id = '$id'";


// 執行SQL語句
if ($db_link->query($sql) === TRUE) {
    echo json_encode("資料已刪除！");
} else {
    echo json_encode("刪除公告時出錯：" . $db_link->error);
}

// 關閉連接
$db_link->close();
?>
