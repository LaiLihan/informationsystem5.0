<?php
//用於印出資料庫中的news資料於公告網頁
// 連接資料庫
include("connect.php");

header("Content-type: text/html; charset=utf-8"); // 設置網頁編碼為 UTF-8


// 建立資料庫連接
$slcab = mysqli_select_db($db_link, "informationsystem");

// 檢查是否連接成功
if ($db_link->connect_error) {
    die("連接失敗: " . $db_link->connect_error);
}

// 撰寫 SQL 查詢語句，按發佈時間降序排序
$sql = "SELECT id, file_id, title, content, publishtime FROM news ORDER BY publishtime DESC";
$result = $db_link->query($sql);

$announcements = array(); // 初始化一個空數組，用來存儲公告數據
if ($result->num_rows > 0) {
    // 將數據添加到 $announcements 數組中
    while($row = $result->fetch_assoc()) {
        $announcements[] = $row;
    }
}

$db_link->close(); // 關閉資料庫連接

header('Content-Type: application/json'); // 設置返回的內容類型為 JSON
echo json_encode($announcements); // 將數組轉換為 JSON 格式並輸出
?>

