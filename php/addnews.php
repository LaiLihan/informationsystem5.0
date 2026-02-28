<?php
session_start();
//連接資料庫
include("connect.php");

header("Content-type: text/html; charset=utf-8");


if(isset($_SESSION['account'])) {
    $publishmember = $_SESSION['account']; // Get the username from the session
}

$newstitle=$_POST["newstitle"];
$newscontent=$_POST["newscontent"];

if (isset($_FILES)) {
    $last_file_id = "";
    foreach ($_FILES as $key => $uploadfile) {
        $file_name = $uploadfile["name"];//獲取檔案名稱b
        // 构建文件路径
        $filePath =  "../upload/newsfile/" . $file_name;
        $file = $uploadfile;
        // 执行插入数据库的操作
        $insertSQL = "INSERT INTO newsfile (filename, filepath, uploadmember, uploaddate) 
        VALUES ('$file_name', '$filePath', '$publishmember', NOW())";
        // 检查是否有错误发生
        if ($file['error'] === UPLOAD_ERR_OK) {
            // 文件已成功上传
            $fileName = $file['name'];
            $fileTmpName = $file['tmp_name'];
            $fileSize = $file['size'];
            $fileType = $file['type'];

            // 进一步处理上传文件，例如移动文件到目标目录等
            move_uploaded_file($fileTmpName, "../upload/newsfile/" . $fileName);
            
        } else {
            // 上传过程中发生错误
            echo "上傳文件時發生錯誤：" . $file['error'];
        }
        if ($db_link->query($insertSQL) === TRUE) {
            $last_file_id .= (string)$db_link-> insert_id . "/"; // 獲取最後插入的自增 ID
        } else {
            echo "addnews.php錯誤！";
        }
    }
} else{
    $last_file_id='';
}

if($_POST["mode"] == 'add'){
    $last_file_id = substr($last_file_id, 0, -1);
    $CheckSQL="INSERT INTO `news`(`title`, `content`, `publishtime`, `publishmember`, `file_id`) VALUES ('".$newstitle."','".$newscontent."',NOW(),'".$publishmember."','".$last_file_id."')"; 
}
else{
    $ids = explode(",",$_POST["editIds"]);
    $id = $_POST["newsEditId"];
    for($i=0; $i<count($ids); $i++){
        $last_file_id .= $ids[$i] . "/";
    }
    $last_file_id = substr($last_file_id, 0, -1);
    $CheckSQL="UPDATE `news` SET `title`='$newstitle',`content`='$newscontent',`publishtime`=NOW(),`publishmember`='$publishmember',`file_id`='$last_file_id' WHERE `id`='$id'";
}

// 執行SQL語句
if ($db_link->query($CheckSQL) === TRUE) {
    echo "公告已成功發佈!";
} else {
    echo "addnews.php錯誤！";
}

// 關閉連接
$db_link->close();
?>

