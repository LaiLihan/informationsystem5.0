<?php
//用於獲取test資料並新增至資料庫
session_start(); // 啟動會話
include("connect.php"); // 包含資料庫連接文件

// 建立資料庫連接
$slcab = mysqli_select_db($db_link, "informationsystem");
if ($db_link === false) {
    die("資料庫連接失敗: " . mysqli_connect_error()); // 如果連接失敗，顯示錯誤信息並終止執行
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $school_year = $_POST["school_year2"]; // 獲取學年
    $academy = $_POST["academy2"]; // 獲取學院
    $department = $_POST["department2"]; // 獲取系所
    $related = $_POST["related_select"]; // 獲取相關選項
    $related_2 = explode("-", $related); // 將相關選項拆分為陣列

    if (isset($_FILES['upload_file_test'])) {
        $fileUpload = $_FILES['upload_file_test']; // 獲取上傳的文件信息
        $fileNames = is_array($fileUpload['name']) ? $fileUpload['name'] : [$fileUpload['name']]; // 獲取文件名
        $fileTemps = is_array($fileUpload['tmp_name']) ? $fileUpload['tmp_name'] : [$fileUpload['tmp_name']]; // 獲取臨時文件名

        foreach ($fileNames as $i => $filename) {
            $filetmp = $fileTemps[$i]; // 獲取對應的臨時文件名

            // 根據 $related_2 的第一個元素來動態設置文件路徑
            if ($related_2[0] === "校") {
                $filepath = "../upload/test/全校/$related_2[1]/$filename";
            } elseif ($related_2[0] === "院") {
                $filepath = "../upload/test/$academy/$related_2[1]/$filename";
            } elseif ($related_2[0] === "系") {
                $filepath = "../upload/test/$academy/$department/$related_2[1]/$filename";
            } else {
                // 如果 $related_2[0] 不是 "校"、"院"、"系"
                echo "Invalid related option"; // 顯示無效選項錯誤
                exit; // 終止程式執行
            }

            // 將上傳的臨時文件移動到指定位置
            move_uploaded_file($filetmp, $filepath);

            // 構建插入資料庫的 SQL 語句
            $CheckSQL = "INSERT INTO `test`(`school_year`, `academy`, `department`, `related`, `filepath`) 
                        VALUES ('$school_year', '$academy', '$department', '$related', '$filepath')";

            // 執行 SQL 語句
            if ($db_link->query($CheckSQL) === TRUE) {
                echo "檔案已成功發佈<br>"; // 顯示成功信息
            } else {
                echo "Error: " . $CheckSQL . "<br>" . $db_link->error; // 顯示錯誤信息
            }
        }
    } else {
        echo "錯誤：未選擇文件或文件上傳過程中出現問題"; // 顯示文件上傳錯誤信息
    }
}

// 關閉資料庫連接
$db_link->close();
?>
