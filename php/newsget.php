<?php
include("connect.php");

header("Content-type: text/html; charset=utf-8");



//建立資料庫連接
$slcab=mysqli_select_db($db_link,"informationsystem");

//檢查是否連接成功
if ($db_link->connect_error) {
    die("連接失敗: " . $db_link->connect_error);
}

// Check if ID parameter is provided
if(isset($_GET['id'])) {
    // 從 URL 中獲取 id 參數
    $id = $_GET['id'];
    // 對 id 參數進行過濾，以防止 SQL 注入
    $id = mysqli_real_escape_string($db_link, $id);
    // 查詢以獲取指定 id 的數據
    $sql = "SELECT * FROM news WHERE id = '$id'";

    // 執行查詢
    $result = mysqli_query($db_link, $sql);
      

    // 檢查查詢是否成功
    if($result) {

        // 將數據作為關聯數組提取
        $row = mysqli_fetch_assoc($result);

        // 將數據轉換為 JSON 格式並輸出
        echo json_encode($row);
    } else {
        // 如果查詢失敗，返回錯誤消息
        echo json_encode(array('error' => '無法檢索數據'));
    }
} else {
    // 如果 id 參數未設置，返回錯誤消息
    echo json_encode(array('error' => '缺少 ID 參數'));
}
?>