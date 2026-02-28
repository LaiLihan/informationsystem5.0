<?php
// 检查是否提供了文件路径
if (isset($_GET['filepath'])) {
    $filepath = $_GET['filepath'];

    // 检查文件是否存在
    if (file_exists($filepath)) {
        // 设置 HTTP 头信息
        header('Content-Type: image/jpeg'); // 修改為您圖片的 MIME 類型，例如 image/jpeg、image/png 等

        // 读取文件并发送给浏览器
        readfile($filepath);
        exit;
    } else {
        // 文件不存在时的处理
        echo '文件不存在。';
    }
} else {
    // 没有提供文件路径时的处理
    echo '未提供文件路徑。';
}
?>