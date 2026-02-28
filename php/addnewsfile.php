<?php
session_start();
include("connect.php");


//建立資料庫連接
$slcab=mysqli_select_db($db_link,"informationsystem");

if(isset($_SESSION['account'])) {
    $publishmember = $_SESSION['account']; // Get the username from the session
} else {
}

$school_year=$_POST["school_year"];
$semester_select=$_POST["semester_select"];
$academy=$_POST["academy"];
$department1=$_POST["department1"];
$filename=$_POST["filename"];
$filepath=$_POST["filepath"];
$uploadmember=$_POST["uploadmember"];
$uploaddate=$_POST["uploaddate"];
$fileInput=$_POST["fileInput"];

$CheckSQL="INSERT INTO `schoolfile`(`school_year`, `semester`, `academy`, `department`, `filename`, `filepath`, `uploadmember`, `uploaddate`) VALUES ('".$school_year."','".$semester_select."','".$academy."','".$department1."','".$filename."','".$filepath."','".$uploadmember."',NOW())"; 

// 執行SQL語句
if ($db_link->query($CheckSQL) === TRUE) {
    echo "檔案已成功發佈";
} else {
    echo "addnewsfile.php錯誤！";
}

// 關閉連接
$db_link->close();
?>
