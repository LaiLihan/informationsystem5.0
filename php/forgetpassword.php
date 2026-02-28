<?php
// 引入PHPMailer所需的文件
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// 將PHPMailer的文件包含進來
require dirname(__FILE__) . '/mailer/Exception.php';
require dirname(__FILE__) . '/mailer/PHPMailer.php';
require dirname(__FILE__) . '/mailer/SMTP.php';

// 包含資料庫連接文件
include("connect.php");

// 回應為純文字（前端用 alert 顯示）
header("Content-Type: text/plain; charset=utf-8");

// ⚠️ 忘記密碼端點不應要求授權 → 直接移除 API Token 驗證
// （原本的 Authorization / API_TOKEN 驗證會導致 401）

// 選擇資料庫（如 connect.php 已選就不影響）
mysqli_select_db($db_link, "informationsystem");

// 從POST請求中獲取帳號和信箱（去除前後空白）
$account = isset($_POST["account"]) ? trim($_POST["account"]) : '';
$email   = isset($_POST["email"])   ? trim($_POST["email"])   : '';

// 檢查帳號和信箱是否為空
if ($account === '' || $email === '') {
    http_response_code(400);
    echo "請輸入帳號和信箱";
    exit;
}

// 驗證信箱格式
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo "信箱格式錯誤";
    exit;
}

// 查詢該帳號是否存在（使用 Prepared Statement）
$CheckSQL = "SELECT id, email FROM account WHERE account = ?";
$stmt = $db_link->prepare($CheckSQL);
if (!$stmt) {
    http_response_code(500);
    echo "伺服器錯誤：查詢準備失敗";
    exit;
}
$stmt->bind_param("s", $account);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $check = $result->fetch_assoc();

    // 比較提供的信箱與數據庫中的信箱是否相同（不區分大小寫）
    if (strcasecmp($email, $check['email']) === 0) {
        // 生成強度較高的隨機新密碼（8 碼：大小寫 + 數字）
        $newPassword = generateSecurePassword(8);

        // 建立 PHPMailer 實例
        $mail = new PHPMailer(true);

        try {
            // 設定郵件伺服器
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = "informationsystem2024@gmail.com"; // SMTP帳號（建議改環境變數）
            $mail->Password   = "jglvyfrrjdakjcko";                // SMTP密碼（建議改環境變數）
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;    // TLS
            $mail->Port       = 587;

            // 編碼
            $mail->CharSet = 'UTF-8';

            // 寄件/收件
            $mail->setFrom("informationsystem2024@gmail.com", "招生戰情室4.0");
            $mail->addAddress($email);

            // 內容
            $mail->isHTML(true);
            $mail->Subject = '招生戰情室4.0忘記密碼';
            $mail->Body    = "您的新密碼是：<b>{$newPassword}</b>";

            // 先寄信
            $mail->send();

            // 再更新密碼（雜湊）
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $UpdateSQL = "UPDATE account SET `password` = ? WHERE `account` = ?";
            $updateStmt = $db_link->prepare($UpdateSQL);
            if (!$updateStmt) {
                http_response_code(500);
                echo "伺服器錯誤：更新準備失敗";
                exit;
            }
            $updateStmt->bind_param("ss", $hashedPassword, $account);
            $ok = $updateStmt->execute();
            if (!$ok) {
                http_response_code(500);
                echo "伺服器錯誤：密碼更新失敗";
                exit;
            }

            // 成功訊息（維持你原本字樣）
            http_response_code(200);
            echo "新密碼已寄送至信箱，並更新至資料庫";

        } catch (Exception $e) {
            http_response_code(500);
            echo "郵件發送失敗: {$mail->ErrorInfo}";
        }

    } else {
        http_response_code(400);
        echo "信箱錯誤";
    }

} else {
    http_response_code(404);
    echo "查無此帳號";
}

$stmt->close();
$db_link->close();

/**
 * 產生更安全的隨機密碼：大小寫 + 數字
 */
function generateSecurePassword($length = 8) {
    $alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $bytes = random_bytes($length);
    $password = '';
    for ($i = 0; $i < $length; $i++) {
        // 將每個 byte 映射到字元表
        $password .= $alphabet[ord($bytes[$i]) % strlen($alphabet)];
    }
    return $password;
}



