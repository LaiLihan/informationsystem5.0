<?php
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
$slcab = mysqli_select_db($db_link,"informationsystem");

// Check if ID parameter is provided
if(isset($_GET['id'])) {
    // 從 URL 中獲取 id 參數
    $id = $_GET['id'];

    // 對 id 參數進行過濾，以防止 SQL 注入
    $id = mysqli_real_escape_string($db_link, $id);
    // 查詢以獲取指定 id 的數據
    $sql = "SELECT file_id FROM news WHERE id = $id";

    // 執行查詢
    $result = mysqli_query($db_link, $sql);

    if($result) {
        // 如果查詢成功
        // 输出数据
        if (mysqli_num_rows($result) > 0) {
            // 输出数据
            $row = mysqli_fetch_assoc($result);
            echo '<a href="path_to_files/' . $row["file_id"] . '" class="download">' . $row["file_id"] . '</a><br>';
        } else {
            echo "暫無已上傳之文件。";
        }
    } else {
        // 如果查詢失敗，返回錯誤消息
        echo  '無法檢索數據';
    }
} else {
    // 如果 id 參數未設置，返回錯誤消息
    echo '缺少 ID 參數';
}

// 关闭数据库连接
mysqli_close($db_link);
?>
