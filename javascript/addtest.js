function upload_addtest() {
    // 獲取表單數據
    var school_year = document.getElementById('school_year2').value;
    var academy = document.getElementById('academy2').value;
    var department = document.getElementById('department2').value;
    var related = document.getElementById('related_select').value;
    var files = document.getElementById('upload_file_test').files;

    // 檢查是否選擇了檔案
    if (files.length === 0) {
        alert("請選擇要上傳的檔案");
        return;
    }

    // 創建 FormData 對象，用於將數據提交到伺服器
    var formData = new FormData();

    // 將表單數據添加到 FormData 對象中
    formData.append('school_year2', school_year);
    formData.append('academy2', academy);
    formData.append('department2', department);
    formData.append('related_select', related);

    // 將文件添加到 FormData 對象中
    for (var i = 0; i < files.length; i++) {
        formData.append('upload-file', files[i]);
    }

    // 輸出 FormData 的內容
    for (var pair of formData.entries()) {
        console.log(pair[0] + ', ' + pair[1]);
    }

    // 使用 XMLHttpRequest 或 fetch API 將 FormData 對象提交到伺服器
    // 這裡提供一個基本範例使用 XMLHttpRequest 的方式
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'php/addtest.php', true);
    // 請替換為你的伺服器端腳本 URL
    xhr.onload = function() {
        if (xhr.status === 200) {
            // 伺服器端回應成功
            alert(xhr.responseText); // 顯示伺服器端的回應
            // 在這裡可以添加其他你想要執行的動作
        } else {
            // 伺服器端回應失敗
            alert('伺服器端回應失敗');
        }
    };
    xhr.onerror = function() {
        // 發生錯誤時的處理
        alert('發生錯誤');
    };
    xhr.send(formData); // 發送 FormData 對象到伺服器
}
