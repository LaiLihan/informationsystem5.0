<?php
session_start();
include("connect.php");  // 確保包含正確的資料庫連接配置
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


// 建立資料庫連接並檢查是否成功
if (!mysqli_select_db($db_link, "informationsystem")) {
    die("資料庫連接失敗: " . mysqli_connect_error());
}

// 定義相對目錄
$baseDir = '../upload/compete/';

// 從表單接收數據
$academy = $_POST['academy'] ?? 'DefaultAcademy';
$schoolYear = $_POST['schoolYear'] ?? 'Default Year';
$department = $_POST['department'] ?? 'Default Department';

// 檢查是否有文件被上傳
if (isset($_FILES['fileUpload'])) {
    $fileUpload = $_FILES['fileUpload'];
    $fileNames = is_array($fileUpload['name']) ? $fileUpload['name'] : [$fileUpload['name']];
    $fileTemps = is_array($fileUpload['tmp_name']) ? $fileUpload['tmp_name'] : [$fileUpload['tmp_name']];
    
    foreach ($fileNames as $i => $fileName) {
        handleFileUpload($fileName, $fileTemps[$i]);
    }
} else {
    echo "錯誤：未選擇文件或文件上傳過程中出現問題";
}

function handleFileUpload($filename, $fileTemp) {
    global $db_link, $baseDir, $academy, $schoolYear, $department;

    // 清理文件名，允許Unicode字元
    $filename = preg_replace("/[^\w.]+/u", "", $filename);
    $academyDir = $baseDir . $academy . '/'. $department . '/';
    
    // 確保目標目錄存在
    if (!is_dir($academyDir)) {
        mkdir($academyDir, 0777, true);
    }
    
    $uploadedFile = $academyDir . $filename;

    // 嘗試移動文件到指定目錄
    if (move_uploaded_file($fileTemp, $uploadedFile)) {
        echo "{$filename} 上傳成功\n";

        // 準備SQL語句
        $sql = "INSERT INTO compete (school_year, academy, department, filename, filepath) VALUES (?, ?, ?, ?, ?)";
        $stmt = $db_link->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("sssss", $schoolYear, $academy, $department, $filename, $uploadedFile);
            if (!$stmt->execute()) {
                echo "數據插入資料庫失敗：" . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "資料庫預處理語句錯誤：" . $db_link->error;
        }
    } else {
        echo "文件 {$filename} 上傳失敗";
    }
}

// 關閉資料庫連接
$db_link->close();

?>
