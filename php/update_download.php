<?php
// 连接数据库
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


// 建立資料庫連接
$slcab = mysqli_select_db($db_link, "informationsystem");

// 檢查是否連接成功
if ($db_link->connect_error) {
    die("連接失敗: " . $db_link->connect_error);
}

// 获取传递过来的文件路径
$filepath = $_POST['filepath'];

// 准备更新下载次数的 SQL 语句
$sql = "UPDATE specialized SET downloadtimes = downloadtimes + 1 WHERE filepath = ?";

// 使用预处理语句
if ($stmt = $db_link->prepare($sql)) {
    // 绑定参数
    $stmt->bind_param("s", $filepath);

    // 执行查询
    if ($stmt->execute()) {
        echo "Download count updated successfully";
    } else {
        echo "Error updating download count: " . $stmt->error;
    }

    // 关闭预处理语句
    $stmt->close();
} else {
    echo "Error preparing statement: " . $db_link->error;
}

// 关闭数据库连接
$db_link->close();
?>