//用於獲取news資料並新增至資料庫
function addnews() {
    const form_data = new FormData(); // 創建一個新的 FormData 對象
    const upload_file = document.getElementById('upload-file').files; // 獲取上傳的文件
    
    if (upload_file != undefined) {   
        for (let i = 0; i < upload_file.length; i++) {
            form_data.append('file' + i, upload_file[i]); // 將文件對象添加到 FormData 對象中
        }
    }
    const newstitle = document.getElementById("newstitle").value; // 獲取標題
    const newscontent = document.getElementById("newscontent").value; // 獲取內容

    // 檢查標題是否為空
    if (newstitle.trim() === '') {
        alert("請填寫標題 !");
        return; // 停止執行函數
    }
    // 檢查內容是否為空
    if (newscontent.trim() === '') {
        alert("請填寫內容 !");
        return; // 停止執行函數
    }
    
    form_data.append('newstitle', newstitle); // 將標題添加到 FormData 對象中
    form_data.append('newscontent', newscontent); // 將內容添加到 FormData 對象中
    form_data.append('mode', addNewsMode); // 將模式添加到 FormData 對象中

    // 如果模式是編輯模式，添加相關的編輯ID
    if (addNewsMode == 'edit') {
        form_data.append('editIds', editIds);
        form_data.append('newsEditId', newsEditId);
    }
    
    // 發送 AJAX 請求
    $.ajax({
        type: "POST",
        url: "php/addnews.php",
        data: form_data,
        processData: false, // 不對數據進行處理
        contentType: false, // 不設置內容類型
        success: function(data) {
            alert(data);
            // 清空輸入欄位
            document.getElementById("newstitle").value = '';
            document.getElementById("newscontent").value = '';
            document.getElementById("upload-file").value = '';
            // 獲取表格數據
            fetch('php/newstable.php')
                .then(response => response.json())
                .then(data => {
                    let news = data;
                    // 獲取文件數據
                    fetch('php/getnewsfile.php')
                        .then(response => response.json())
                        .then(data => {
                            news.map(function(element) {
                                ids = element.file_id.split('/');
                                var file_name = '';
                                if (ids[0] != '') {
                                    for (let i = 0; i < ids.length; i++) {
                                        file_name += (data.find(element => element.file_id == ids[i]).filename + "/");
                                    }
                                    element.filename = file_name.slice(0, -1);
                                }
                            });
                            $('#newstable').bootstrapTable('refreshOptions', { data: news });
                        })
                        .catch(error => {
                            console.error('Error:', error); // 錯誤處理
                        });
                })
                .catch(error => {
                    console.error('Error:', error); // 錯誤處理
                });
            $('#news').modal('hide'); // 關閉模態窗口
        },
        error: function(jqXHR) {
            alert("發生錯誤狀態:" + jqXHR.readyState + "     " + jqXHR.status); // 錯誤處理
        },
    });
}
