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

$table = $_GET['name'];

$orderColumn = 'school_year';
if ($table === 'employment') {
    $orderColumn = 'survey_year';
}
$sql = "SELECT * FROM `$table` ORDER BY `$orderColumn` DESC";

$query = $db_link->query($sql);

$data = array();

if ($query->num_rows > 0) {
    while($row = $query->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data);

// 關閉連接
$db_link->close();
?>
