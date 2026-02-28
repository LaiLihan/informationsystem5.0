<?php
//用於記錄newfile各個檔案的下載次數並更新至資料庫
include("connect.php");

header("Content-Type: text/html; charset=utf-8");



// 建立資料庫連接
$slcab = mysqli_select_db($db_link, "informationsystem");

// 檢查是否連接成功
if ($db_link->connect_error) {
    die("連接失敗: " . $db_link->connect_error);
}

// 获取從客戶端發送的文件id
$fileId = $_POST['fileId'];

// 更新資料庫中文件的下載次數
$stmt_update = "UPDATE `newsfile` SET `downloadtimes` = `downloadtimes` + 1 WHERE `file_id` = '" . $fileId . "'";
$update_query = $db_link->query($stmt_update);

if (!$update_query) {
    echo "下載失敗或文件不存在：" . $db_link->error;
} else {
    echo "下載成功 !";
}

?>

