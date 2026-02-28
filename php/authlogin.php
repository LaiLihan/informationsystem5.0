<?php
include("connect.php");
include('token_config.php'); // ← 含有 API_TOKEN 常數
header('Content-Type: application/json; charset=utf-8');

session_start();

if (empty($_POST["account"]) || empty($_POST["password"])) {
    echo json_encode(["success" => false, "message" => "請輸入帳號和密碼"]);
    exit;
}

$account = $_POST["account"];
$password = $_POST["password"];

// 使用預處理防 SQL injection
$stmt = $db_link->prepare("SELECT * FROM account WHERE account = ? AND authority <> '999'");
$stmt->bind_param("s", $account);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $check = $result->fetch_assoc();

    if (password_verify($password, $check["password"])) {
        $_SESSION["account"] = $account;
        $_SESSION["authority"] = $check["authority"];
        $_SESSION["token"] = API_TOKEN; // 存 token 到 session

        echo json_encode([
            "success" => true,
            "message" => "登入成功",
            "token" => API_TOKEN // ✅ 回傳給前端
        ]);
    } else {
        echo json_encode(["success" => false, "message" => "密碼輸入錯誤"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "查無此帳號"]);
}
?>
