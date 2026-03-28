<?php
include("connect.php");

// 取得 upload/csv 資料夾內所有 CSV 檔
$files = array_filter(glob("../upload/csv/*.csv"), function($filePath) {
    $fileName = basename($filePath);
    return mb_strpos($fileName, '係數') !== false;
});

if (!$files) {
    die("找不到任何 CSV 檔案");
}

// 依檔名判斷 target_type
function getTargetTypeFromFilename($filename) {
    if (mb_strpos($filename, '在校成績') !== false) return '在校成績';
    if (mb_strpos($filename, '書審成績') !== false) return '書審成績';
    if (mb_strpos($filename, '書審分數') !== false) return '書審成績';
    if (mb_strpos($filename, '書審') !== false) return '書審成績';
    return '未知';
}

// 依檔名抓學年度，例如 113_在校成績_係數.csv → 113
function getSchoolYearFromFilename($filename) {
    if (preg_match('/(\d{3})_/', $filename, $matches)) {
        return intval($matches[1]);
    }
    return 0;
}

$totalInserted = 0;

foreach ($files as $filePath) {

    $fileName = basename($filePath);
    $school_year = getSchoolYearFromFilename($fileName);
    $target_type = getTargetTypeFromFilename($fileName);

    // 如果檔名判斷失敗，可以跳過
    if ($school_year === 0 || $target_type === '未知') {
        echo "略過檔案：{$fileName}（無法判斷學年度或成績類型）<br>";
        continue;
    }

    $file = fopen($filePath, "r");
    if (!$file) {
        echo "無法開啟檔案：{$fileName}<br>";
        continue;
    }

    // 讀 header
    $headers = fgetcsv($file);
    if (!$headers) {
        echo "檔案格式錯誤或為空檔：{$fileName}<br>";
        fclose($file);
        continue;
    }

    $insertedThisFile = 0;

    while (($data = fgetcsv($file)) !== false) {

        if (!isset($data[0])) continue;

        $rowName = trim($data[0]); // 全校 / 學院 / 系所

        // 判斷層級
        if ($rowName === '全校') {
            $level_type = '全校';
            $academy = '';
            $department = '';
        } elseif (mb_strpos($rowName, '學院') !== false) {
            $level_type = '學院';
            $academy = $rowName;
            $department = '';
        } else {
            $level_type = '系所';
            $department = $rowName;
            $academy = ''; // 之後可再補系所對應學院
        }

        // 每個變數欄位
        for ($i = 1; $i < count($headers); $i++) {

            $subject = trim($headers[$i]);

            // 沒值就跳過
            if (!isset($data[$i]) || $data[$i] === '') continue;

            $coef = floatval($data[$i]);

            // 可選：跳過 0
            if ($coef == 0) continue;

            $sql = "INSERT INTO regression_coef_map
                    (school_year, target_type, level_type, academy, department, subject_name, coef_value, source_row_name)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $db_link->prepare($sql);

            if (!$stmt) {
                echo "SQL prepare 失敗：".$db_link->error."<br>";
                continue;
            }

            // 型別：i s s s s s d s
            $stmt->bind_param(
                "isssssds",
                $school_year,
                $target_type,
                $level_type,
                $academy,
                $department,
                $subject,
                $coef,
                $rowName
            );

            if ($stmt->execute()) {
                $insertedThisFile++;
                $totalInserted++;
            } else {
                echo "寫入失敗：{$fileName} / {$rowName} / {$subject} / ".$stmt->error."<br>";
            }

            $stmt->close();
        }
    }

    fclose($file);

    echo "檔案 {$fileName} 匯入完成，共新增 {$insertedThisFile} 筆。<br>";
}

echo "<hr>全部匯入完成，共新增 {$totalInserted} 筆。";

$db_link->close();
?>