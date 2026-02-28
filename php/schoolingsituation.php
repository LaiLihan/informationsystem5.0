<?php
//連接資料庫
include("connect.php");
include('token_config.php');
header("Content-Type: text/html; charset=utf-8");

// API Token 驗證
$headers = getallheaders();
$authHeader = $headers['Authorization'] ?? '';

if (!preg_match('/Bearer\s+(.*)/', $authHeader, $matches) || $matches[1] !== API_TOKEN) {
    http_response_code(401);
    echo json_encode(['error' => '未授權：缺少或錯誤的 API Token']);
    exit();
}



//建立資料庫連接
$slcab=mysqli_select_db($db_link,"informationsystem");

//檢查是否連接成功
if ($db_link->connect_error) {
    die("連接失敗: " . $db_link->connect_error);
}

//執行查詢
$CheckSQL="SELECT * FROM schoolingsituation ORDER BY school_year DESC";
$result=$db_link->query($CheckSQL);

//建構數組
$schoolingsituation = array();
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $schoolingsituation[] = $row;
    }
}
//返回JSON格式資料
header('Content-Type: application/json');
echo json_encode($schoolingsituation);

//關閉連接
$db_link->close();
?>

