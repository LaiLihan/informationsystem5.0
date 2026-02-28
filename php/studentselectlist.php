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

//從資料庫中選取學年度
$sql = "SELECT DISTINCT `school_year` FROM `student`";
$result = $db_link->query($sql);

//建構數組
$studentselectlist = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $studentselectlist[] = $row['school_year'];
    }
}

//返回JSON格式資料
header('Content-Type: application/json');

//關閉連接
$db_link->close();

$studentselectlist_html = '';
foreach ($studentselectlist as $option) {
    $studentselectlist_html .= '<option value="' . $option . '">' . $option . '</option>';
}
echo $studentselectlist_html;
?>