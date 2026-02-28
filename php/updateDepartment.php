<?php
//連接資料庫
include("connect.php");
include('token_config.php');
header("Content-type: text/html; charset=utf-8");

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

//通過POST方法獲取選擇的入學年度
$checked = $_POST['checked'];
$date = date("Y-m-d H:i:s");

//執行查詢
$sql= "INSERT INTO `departmentauth`(`authority`, `date`) VALUES ('$checked','$date')";
$db_link->query($sql);

echo "修改成功";

//關閉連接
$db_link->close();
?>