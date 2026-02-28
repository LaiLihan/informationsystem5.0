<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require dirname(__FILE__) . '/mailer/Exception.php';
require dirname(__FILE__) . '/mailer/PHPMailer.php';
require dirname(__FILE__) . '/mailer/SMTP.php';

include("connect.php");
header("Content-type: text/html; charset=utf-8");


//if(!$slcab)die("資料庫選擇失敗");
$account_id=$_POST["account_id"];
$name=$_POST["name"];
$academy=$_POST["academy"];
$department=$_POST["department"];
$title=$_POST["title"];
$email=$_POST["email"];
$functions=$_POST["functions"];
$mode=$_POST["mode"];

//檢查職稱是否需要選擇學院和學系，如果不需要，將其設為空值
if ($title === '校長' || $title === '副校長' || $title === '教務長' || $title === '副教務長' || $title === '招生組' || $title === '停權') {
    $academy = '-';
    $department = '-';
} elseif ($title === '院長' || $title === '院秘') {
    //如果職稱為院長或院秘，不需要選擇具體的學系
    $department = '-';
}

//對應職權 (系統管理者 authority = 1)
$authority = 0;
switch ($title) {
    case "校長":
        $authority = 2;
        break;
    case "副校長":
        $authority = 3;
        break;
    case "教務長":
        $authority = 4;
        break;
    case "副教務長":
        $authority = 5;
        break;
    case "招生組":
        $authority = 6;
        break;
    case "院長":
        $authority = 7;
        break;
    case "院秘":
        $authority = 8;
        break;
    case "系主任":
        $authority = 9;
        break;
    case "系秘":
        $authority = 10;
        break;
    case "種子教授":
        $authority = 11;
        break;
    default:
        // 停權
        $authority = 999;
        break;
}

//檢查此帳號是否存在
$CheckSQL = "SELECT * FROM information WHERE account_id='$account_id'"; 
$result=$db_link->query($CheckSQL);

if($result){
    if($result->num_rows==0 && $mode == 'add'){
        //information 資料表
        $sql_query="INSERT INTO `information`(`account_id`, `name`, `academy`, `department`, `title`) VALUES ('".$account_id."','".$name."','".$academy."','".$department."','".$title."')";

        $finalresult=mysqli_query($db_link,$sql_query);
        if($finalresult){
            $query = "INSERT INTO `function`(`account_id`, `olap`, `enroll`, `report`, `pipeline`, `schoolingsituation`, `learningsituation`, `acceptance`, `vacancy`, `popular`, `academic`, `file`, `testresult`, `regression`, `compete`, `fileReport`, `statistic`, `student`, `studentinfo`, `studentsummary`, `ranking`, `ranking2`, `ncu`, `account`, `accountmanage`, `filemanage`, `newsmanage`) VALUES ('$account_id',";
            foreach($functions as $value){
                $query.= "'$value',";
            }
            $query = substr($query, 0, -1);
            $query.= ")";

            mysqli_query($db_link,$query);

        }else{
            echo "新增失敗";
        }
        // 生成隨機預設密碼
        $newPassword = generateRandomPassword(8);

        // 寄送新密碼至使用者信箱
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $mail = new PHPMailer(true);
            try {
                // Server settings
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = "informationsystem2024@gmail.com";
                $mail->Password = "jglvyfrrjdakjcko";
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;
                $mail->CharSet = 'UTF-8';

                // Recipients
                $mail->setFrom("informationsystem2024@gmail.com");
                $mail->addAddress($email);

                // Content
                $mail->isHTML(true);
                $mail->Subject = '招生戰情室3.0預設密碼';
                $mail->Body = "您的預設密碼是：$newPassword";

                // Send email
                $mail->send();
                
                // 寄送成功後，更新資料至account資料表
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $sql_query_account = "INSERT INTO `account`(`account`, `email`, `authority`, `password`) VALUES ('$account_id','$email',$authority,'$hashedPassword')";
                $finalresult_account = mysqli_query($db_link, $sql_query_account);
                
                if ($finalresult_account) {
                    echo "新增成功! 預設密碼已寄送至信箱";
                }else {
                    echo "新增資料至account資料表失敗"; 
                }
            } catch (Exception $e) {
                echo "郵件發送失敗: {$mail->ErrorInfo}";
            }
        } else {
            echo "信箱錯誤";
        }
    }
    else if($mode == 'edit'){
        $update_account = "UPDATE `account` SET `email`='$email',`authority`='$authority' WHERE account='$account_id'";
        $update_information = "UPDATE `information` SET `name`='$name',`academy`='$academy',`department`='$department',`title`='$title' WHERE account_id='$account_id'";
        $query = "UPDATE `function` SET `olap`='". $functions['olap'] ."',`enroll`='". $functions['enroll'] ."',`report`='". $functions['report'] ."',`pipeline`='". $functions['pipeline'] ."',`schoolingsituation`='". $functions['schoolingsituation'] ."',`learningsituation`='". $functions['learningsituation'] ."',`acceptance`='". $functions['acceptance'] ."',`vacancy`='". $functions['vacancy'] ."',`popular`='". $functions['popular'] ."',`academic`='". $functions['academic'] ."',`file`='". $functions['file'] ."',`testresult`='". $functions['testresult'] ."',`regression`='". $functions['regression'] ."',`compete`='". $functions['compete'] ."',`fileReport`='". $functions['fileReport'] ."',`statistic`='". $functions['statistic'] ."',`student`='". $functions['student'] ."',`studentinfo`='". $functions['studentinfo'] ."',`studentsummary`='". $functions['studentsummary'] ."',`ranking`='". $functions['ranking'] ."',`ranking2`='". $functions['ranking2'] ."',`ncu`='". $functions['ncu'] ."',`account`='". $functions['account'] ."',`accountmanage`='". $functions['accountmanage'] ."',`filemanage`='". $functions['filemanage'] ."',`newsmanage`='". $functions['newsmanage'] ."' WHERE account_id='$account_id'";

        mysqli_query($db_link,$update_account);
        mysqli_query($db_link,$update_information);
        mysqli_query($db_link,$query);

        echo "修改成功";
    }
    else
    {
        echo "此帳號已存在";
    }
} else {
    echo "查詢錯誤： " . mysqli_error($db_link);
}

//生成隨機預設密碼
function generateRandomPassword($length = 8)
{
    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomPassword = '';

    for ($i = 0; $i < $length; $i++) {
        $randomPassword .= $characters[rand(0, strlen($characters) - 1)];
    }

    return $randomPassword;
}
?>