<?php
session_start(); // 開啟紀錄登入資訊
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

// 获取 AJAX 请求中的数据
$schoolYear = $_POST['schoolYear'];
$semester = $_POST['semester'];
$academy = $_POST['academy'];
$department = $_POST['department'];
$fileName1 = $_POST['filename'];
$mode = $_POST['fileMode'];
$uploadDate = date('Y-m-d H:i:s');

if (isset($_SESSION['account'])) {
    $uploadMember = $_SESSION['account'];
} else {
    // 如果沒紀錄到帳號，則顯示上傳檔案者為匿名
    $uploadMember = "";
}

// 构建文件路径
$filePath1 =  "../upload/download/" . $academy . '/' . $fileName1;

if (isset($_FILES)) {
    foreach ($_FILES as $key => $uploadfile) {
        $file_name = $uploadfile["name"];//獲取檔案名稱b
        if ($uploadfile['error'] === UPLOAD_ERR_OK) {
            // 文件已成功上传
            $fileName = $uploadfile['name'];
            $fileTmpName = $uploadfile['tmp_name'];
            $fileSize = $uploadfile['size'];
            $fileType = $uploadfile['type'];

            // 进一步处理上传文件，例如移动文件到目标目录等
            move_uploaded_file($fileTmpName, "../upload/download/" . $academy . '/' . $fileName);
            // 执行插入数据库的操作
            if($mode == 'add'){
                $fileName1 = $uploadfile["name"];
                $filePath1 =  "../upload/download/" . $academy . '/' . $fileName1;
                $insertSQL = "INSERT INTO schoolfile (school_year, semester, academy, department, filename, filepath, uploadmember, uploaddate) VALUES ('$schoolYear', '$semester', '$academy', '$department', '$fileName1', '$filePath1', '$uploadMember', '$uploadDate')";
                $db_link->query($insertSQL);
            }
        } else {
            // 上传过程中发生错误
            echo "上傳文件時發生錯誤：" . $file['error'];
        }
    }
}

if($mode == 'edit'){
    $id = $_POST['file_id'];
    $insertSQL = "UPDATE `schoolfile` SET `school_year`='$schoolYear',`semester`='$semester',`academy`='$academy',`department`='$department',`filename`='$fileName1',`filepath`='$filePath1',`uploadmember`='$uploadMember',`uploaddate`='$uploadDate' WHERE `file_id`='$id'";
    if ($db_link->query($insertSQL) === TRUE) {
        echo '修改成功！';
    } else {
        echo "上傳文件時發生錯誤：" . $file['error'];
    }
}
else{
    echo '新增成功！';
}



//關閉連接
$db_link->close();
?>
