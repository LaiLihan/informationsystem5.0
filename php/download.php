<?php
include("connect.php");

// 開啟 session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 驗證是否登入
if (!isset($_SESSION['account'])) {
    http_response_code(403);
    echo "未授權：請先登入";
    exit;
}

// 設定編碼
header("Content-Type: text/html; charset=utf-8");

// 建立資料庫連接
$slcab = mysqli_select_db($db_link, "informationsystem");

// 檢查是否成功
if ($db_link->connect_error) {
    die("連接失敗: " . $db_link->connect_error);
}

// 取得下載檔案路徑
if (isset($_GET['filepath'])) {
    $filepath = urldecode($_GET['filepath']);

    if (file_exists($filepath)) {
        // ✅ 更新 schoolfile 表（舊邏輯保留）
        $filepath_escaped = mysqli_real_escape_string($db_link, $filepath);
        $update_schoolfile = "UPDATE schoolfile SET downloadtimes = downloadtimes + 1 WHERE filepath = '$filepath_escaped'";
        mysqli_query($db_link, $update_schoolfile);

        // ✅ 更新 employment 表（新邏輯加入）
        $stmt = $db_link->prepare("UPDATE employment SET downloadtimes = downloadtimes + 1 WHERE filepath = ?");
        $stmt->bind_param("s", $filepath);
        $stmt->execute();
        $stmt->close();

        // ✅ 傳送下載檔案
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename=' . basename($filepath));
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);
        exit;
    } else {
        echo '❌ 檔案不存在';
        exit;
    }
} else {
    echo '❌ 未提供檔案路徑';
    exit;
}
?>
