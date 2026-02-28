function upload_file() {
    const form_data = new FormData();
    const upload_file = document.getElementById('fileInput').files;
    
    if(upload_file != undefined){   
        for(let i=0; i<upload_file.length; i++){
            form_data.append('file' + i, upload_file[i]); // 将文件对象添加到 FormData 对象中
        }
    }

    var schoolYear = document.getElementById("school_year").value;
    var semester = document.getElementById("semester_select").value;
    var academy = document.getElementById("academy1").value;
    var department = document.getElementById("department1").value;
    
    
    if (schoolYear === "" || semester === "" || academy === "" || department === "" ||
        schoolYear === null || semester === null || academy === null || department === null) {
        alert("請填寫完整表單！");
        return;
    }

    var filename;
    if(upload_file[0] == undefined && addFileMode == 'add'){
        alert("請選擇要上傳的檔案！");
        return;
    }

    if(upload_file[0] == undefined && addFileMode == 'edit'){
        filename = $("#selectedFileName").text();
    }

    if(upload_file[0] != undefined){
        filename = upload_file[0].name;
    }
    
    form_data.append("schoolYear", schoolYear);
    form_data.append("semester", semester);
    form_data.append("academy", academy);
    form_data.append("department", department);
    form_data.append("filename", filename);
    form_data.append("file", fileInput);
    form_data.append("fileMode", addFileMode);
    if(addFileMode == 'edit'){
        form_data.append("file_id", schoolFileRow.file_id);
    }

    $.ajax({
        type: "POST",
        url: "php/schooluploadfile.php",
        data: form_data,
        processData: false, // 不对数据进行处理
        contentType: false, // 不设置内容类型
        success: function(data) {
            if(addFileMode == 'add'){
                alert("檔案上傳成功！");
            }
            else{
                alert("修改成功！");
            }
            $('#newsfile').modal('hide');
            $('#newsfiletable').bootstrapTable('refreshOptions', {
                url: 'php/newsfiletable.php'
            });
        },
        error: function(jqXHR){
            alert("發生錯誤狀態:" + jqXHR.readyState + "     " + jqXHR.status);
        },
    });
}