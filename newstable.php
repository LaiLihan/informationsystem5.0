<table id="newstable"
    data-search="true"
    data-show-columns="true"
    data-filter-control="true"
    data-custom-sort="customSort"
    data-show-search-clear-button="true"
    data-pagination="true"
    data-sort-name="id"
    data-sort-order="desc">
    <thead>
        <tr class="table-active text-center">
            <th data-field="id" data-visible="false">id</th>
            <th data-field="title" data-filter-control="input">標題</th>
            <th data-field="content" data-filter-control="input">內容</th>
            <th data-field="publishtime" data-filter-control="input">發佈時間</th>
            <th data-field="publishmember" data-filter-control="input">發佈人</th>
            <th data-field="operation" data-formatter="operateFormatter" data-width="150">操作</th>
        </tr>
    </thead>
</table>

<script>
    var editIds;
    var newsEditId;
    document.addEventListener('DOMContentLoaded', function() {
        var newsTable = $('#newstable');
        fetch('php/newstable.php')
            .then(response => response.json())
            .then(data => {
                let news = data;
                fetch('php/getnewsfile.php')
                    .then(response => response.json())
                    .then(data => {
                        news.map(function(element){
                            ids = element.file_id.split('/');
                            var file_name = '';
                            if(ids[0] != ''){
                                for(let i=0; i<ids.length; i++){
                                    file_name += (data.find(element => element.file_id == ids[i]).filename + "/");
                                }
                                element.filename = file_name.slice(0,-1);
                            }
                            if(file_name == ''){
                                file_name = "尚未選擇檔案";
                            }
                            if(element.content.length>10){
                                element.content = element.content.substring(0, 10) + '...';
                            }
                        });
                        newsTable.bootstrapTable({data: news});
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
            })
            .catch(error => {
                console.error('Error:', error);
            });
    });

    function operateFormatter(value, row, index) {
    return [
        '<div style="text-align: center;"><button class="btn btn-danger delete-btn mt-1 mx-1" onclick="deleteRow(\'' + row.id + '\')" style="background-color:#CF9E9E; border:none;font-weight: bold;">刪除</button>',
        '<button class="btn btn-primary edit-btn mt-1" onclick="editRow(\'' + row.id + '\')" data-toggle="modal" data-bs-target="#news" style="background: #B3BAE3; border-color:#B3BAE3;font-weight: bold;">修改</button></div>',
    ].join('');
    }

    function deleteRow(id) {
        if (confirm("確定刪除這筆公告嗎？")) {
            // 发送标题到 PHP 文件执行删除操作
            fetch('php/newsdelete.php?id=' + encodeURIComponent(id), {
                method: 'GET'
            })
            .then(response => response.json())
            .then(data => {
                fetch('php/newstable.php')
                    .then(response => response.json())
                    .then(data => {
                        let news = data;
                        fetch('php/getnewsfile.php')
                            .then(response => response.json())
                            .then(data => {
                                news.map(function(element){
                                    ids = element.file_id.split('/');
                                    var file_name = '';
                                    if(ids[0] != ''){
                                        for(let i=0; i<ids.length; i++){
                                            file_name += (data.find(element => element.file_id == ids[i]).filename + "/");
                                        }
                                        element.filename = file_name.slice(0,-1);
                                    }
                                    if(file_name == ''){
                                        file_name = "尚未選擇檔案";
                                    }
                                });
                                $('#newstable').bootstrapTable('refreshOptions',{data: news});
                            })
                            .catch(error => {
                                console.error('Error:', error);
                            });
                        })
                    .catch(error => {
                        console.error('Error:', error);
                    });
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }
    }
    
    function editRow(id) {
        addNewsMode = "edit";
        newsEditId = id;
        var news;
        $('#news').modal('show');
        $("#uploadFileNameForNews").html("");
        fetch('php/newsget.php?id=' + encodeURIComponent(id), {
            method: 'GET'
        })
        .then(response => response.json())
        .then(data => {
            news = data;
            fetch('php/getnewsfile.php')
                .then(response => response.json())
                .then(data => {
                    editIds = news.file_id.split('/');
                    var file_name = '';
                    if(editIds[0] != ''){
                        for(let i=0; i<editIds.length; i++){
                            file_name += '<div class="row mt-2 px-3 py-2" id="'+ id + '_' + editIds[i] + '" style="background-color: #D4D4D4;border-radius:20px; font-weight: bold;">'+
                                         '<div class="col-10">' + data.find(element => element.file_id == editIds[i]).filename + '</div>' +
                                         '<a class="col-2 d-flex justify-content-end"' +
                                         'onclick="removeNewsFile(' + id + ',' + editIds[i] + ')" style="cursor: pointer">&times;</a></div>';
                        }
                    }
                    if(file_name == ''){
                        file_name = "尚未選擇檔案";
                    }
                    $("#addNewsLabel").text("修改公告");
                    $("#newstitle").val(news.title);
                    $("#newscontent").val(news.content);
                    $("#selectedFileNameForNews").html(file_name);
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }
    function removeNewsFile(newsid, fileid){
        const index = editIds.indexOf(fileid.toString());
        if(confirm("確定要刪除這個檔案嗎？")){
            if (index > -1) {
                editIds.splice(index, 1);
                document.getElementById(newsid + '_' + fileid).remove();
            }
        }
    }

</script>
