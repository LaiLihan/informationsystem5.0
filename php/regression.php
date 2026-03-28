<?php
//連接資料庫
include("connect.php");

header("Content-type: text/html; charset=utf-8");


/*版本1
//建立資料庫連接
$slcab=mysqli_select_db($db_link,"informationsystem");

//檢查是否連接成功
if ($db_link->connect_error) {
    die("連接失敗: " . $db_link->connect_error);
}

//執行查詢
$CheckSQL="SELECT * FROM regression ORDER BY school_year DESC"; 
$result=$db_link->query($CheckSQL);


//建構數組
$regression = array();
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
    $row['coef'] = '';
    $regression[] = $row;
}
}
//返回JSON格式資料
header('Content-Type: application/json');
echo json_encode($regression);

//關閉連接
$db_link->close();
*/

/*版本2
$sql = "
SELECT 
    r.school_year,
    r.academy,
    r.department,
    r.filename,
    r.filepath,
    c.subject_name,
    c.coef_value
FROM regression r
LEFT JOIN regression_coef_map c
    ON r.school_year = c.school_year
    AND (
        (c.level_type = '系所' AND TRIM(r.department) = TRIM(c.department))
        OR
        (c.level_type = '學院' AND TRIM(r.academy) = TRIM(c.academy) AND TRIM(r.department) = '')
        OR
        (c.level_type = '全校' AND TRIM(r.academy) = '全校')
    )
ORDER BY r.school_year DESC, r.academy, r.department
";

$result = $db_link->query($sql);

$data = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data, JSON_UNESCAPED_UNICODE);
$db_link->close();
*/




include("connect.php");
header('Content-Type: application/json; charset=utf-8');

$target_types = $_GET['target_type'] ?? '在校成績';
$alpha = floatval($_GET['alpha'] ?? 0.05);

$target_types_array = array_filter(array_map('trim', explode(',', $target_types)));

if (count($target_types_array) === 0) {
    echo json_encode([], JSON_UNESCAPED_UNICODE);
    exit;
}

$placeholders = implode(',', array_fill(0, count($target_types_array), '?'));

$sql = "
SELECT 
    r.school_year,
    r.academy,
    r.department,
    r.filename,
    r.filepath,
    c.target_type,
    c.subject_name,
    c.coef_value,
    p.p_value
FROM regression r
LEFT JOIN regression_coef_map c
    ON r.school_year = c.school_year
    AND c.target_type IN ($placeholders)
    AND (
        (c.level_type = '系所' AND TRIM(r.department) <> '' AND TRIM(r.department) = TRIM(c.department))
        OR
        (c.level_type = '學院' AND TRIM(r.department) = '' AND TRIM(r.academy) = TRIM(c.academy))
        OR
        (c.level_type = '全校' AND TRIM(r.academy) = '' AND TRIM(r.department) = '' AND TRIM(c.source_row_name) = '全校')
    )
    AND (
        (c.target_type = '在校成績' AND r.filename LIKE '%在校成績%')
        OR
        (c.target_type = '書審成績' AND r.filename LIKE '%書審成績%')
        OR
        (c.target_type = '書審成績' AND r.filename LIKE '%書審分數%')
    )
LEFT JOIN regression_pvalue_map p
    ON c.school_year = p.school_year
    AND c.target_type = p.target_type
    AND c.level_type = p.level_type
    AND TRIM(c.academy) = TRIM(p.academy)
    AND TRIM(c.department) = TRIM(p.department)
    AND TRIM(c.subject_name) = TRIM(p.subject_name)
ORDER BY r.school_year DESC, r.academy, r.department, c.subject_name
";

$stmt = $db_link->prepare($sql);

$types = str_repeat('s', count($target_types_array));
$stmt->bind_param($types, ...$target_types_array);

$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data, JSON_UNESCAPED_UNICODE);

$stmt->close();
$db_link->close();

?>

