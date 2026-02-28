<?php
session_start();
include("connect.php");
include('token_config.php');
header('Content-Type: application/json');

// API Token 驗證
$headers = getallheaders();
$authHeader = $headers['Authorization'] ?? '';

if (!preg_match('/Bearer\s+(.*)/', $authHeader, $matches) || $matches[1] !== API_TOKEN) {
    http_response_code(401);
    echo json_encode(['error' => '未授權：缺少或錯誤的 API Token']);
    exit();
}

// 如果資料庫連接失敗
if ($db_link->connect_errno) {
    echo json_encode(['error' => "連接失敗: " . $db_link->connect_error]);
    exit;
}
// 如果無法選擇informationsystem資料庫
if (!$db_link->select_db('informationsystem')) {
    echo json_encode(['error' => "資料庫選擇失敗: " . $db_link->error]);
    exit;
}
//從session中取得account值
$account = mysqli_real_escape_string($db_link, $_SESSION['account'] ?? '');
//查詢function資料表中與account_id匹配的資料
$sql = "SELECT * FROM function WHERE account_id = '$account'";
$result = $db_link->query($sql);

// 如果查詢結果為空
if ($result->num_rows === 0) {
    echo json_encode([]); 
    $db_link->close();
    exit;
}
//將查詢結果存入$functionList陣列
$functionList = [];
while ($row = $result->fetch_assoc()) {
    $functionList[] = $row;
}
//將$functionList轉換為JSON格式並輸出
echo json_encode($functionList);
// 關閉資料庫連接
$db_link->close();
?>

