<?php
include("connect.php");

header('Content-Type: application/json; charset=utf-8');

$slcab = mysqli_select_db($db_link, "informationsystem");

if ($db_link->connect_error) {
    die("連接失敗: " . $db_link->connect_error);
}

$CheckSQL = "SELECT * FROM regression ORDER BY school_year DESC";
$result = $db_link->query($CheckSQL);

$regression = array();
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $regression[] = $row;
    }
}

echo json_encode($regression, JSON_UNESCAPED_UNICODE);

$db_link->close();
?>