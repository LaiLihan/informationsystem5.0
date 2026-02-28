<?php
//連接資料庫
include("connect.php");


//建立資料庫連接
$slcab=mysqli_select_db($db_link,"informationsystem");

//檢查是否連接成功
if ($db_link->connect_error) {
    die("連接失敗: " . $db_link->connect_error);
}

// 檢查是否有删除請求
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'delete' && isset($_POST['account_id'])) {
    $account_id = $_POST['account_id'];
    
    // 執行刪除information表的操作
    $stmt_info = $db_link->prepare("DELETE FROM information WHERE account_id = ?");
    $stmt_info->bind_param("s", $account_id);

    // 執行刪除account表的操作
    $stmt_account = $db_link->prepare("DELETE FROM account WHERE account = ?");
    $stmt_account->bind_param("s", $account_id);

    $stmt_function = $db_link->prepare("DELETE FROM `function` WHERE account_id = ?");
    $stmt_function->bind_param("s", $account_id);

    header('Content-Type: application/json'); // 確保這行在任何輸出之前
    $success = true;
    $message = '删除成功';

    // 執行刪除操作
    if (!$stmt_info->execute()) {
        $success = false;
        $message = '删除失敗 - information表';
    }

    if (!$stmt_account->execute()) {
        $success = false;
        $message = '删除失敗 - account表';
    }

    if (!$stmt_function->execute()) {
        $success = false;
        $message = '删除失敗 - function表';
    }

    // 返回結果
    if ($success) {
        echo json_encode(['success' => true, 'message' => $message]);
    } else {
        echo json_encode(['success' => false, 'message' => $message, 'error' => $stmt_info->error]);
    }

    // 關閉連接
    $stmt_info->close();
    $stmt_account->close();
    exit(); // 終止腳本
}


$start = '2022-01-01';
$end = date('Y-m-d', strtotime("+1 day", strtotime(date('Y-m-d'))));
if(isset($_POST['start']) && isset($_POST['end'])){
    $start = $_POST['start'];
    $end = date('Y-m-d', strtotime("+1 day", strtotime($_POST['end'])));
}
//如果不是删除操作或删除操作完成後，繼續執行查詢
$CheckSQL = "SELECT information.*, account.email, `function`.*,logintime.* FROM information 
                LEFT JOIN (
                    SELECT COUNT(logintimes.account_id) AS logintime, logintimes.account_id AS loginid FROM `logintimes`
                    WHERE logintimes.logindate>='$start' AND logintimes.logindate<='$end
                    ' GROUP BY logintimes.account_id)
                    AS logintime ON information.account_id = logintime.loginid
                LEFT JOIN account ON information.account_id = account.account
                LEFT JOIN `function` ON information.account_id = function.account_id
                WHERE information.title<>'系統管理者'";
$result = $db_link->query($CheckSQL);

//檢查查詢是否成功執行
if (!$result) {
    die("查詢失敗: " . $db_link->error);
}

//建構數組
$informationlist = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $row['delete_link'] = "..\accounttable.php";
        if($row['logintime'] == null || $row['logintime'] == ''){
            $row['logintime'] = 0;
        }
        $informationlist[] = $row;
    }
}

//返回JSON格式資料
header('Content-Type: application/json');
echo json_encode($informationlist);

//關閉連接
$db_link->close();
?>
