<!-- Button trigger modal -->
<div style="text-align: right;">
    <button type="button" onclick="resetAddNewsForm()" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#news" style="background: #B3BAE3; border-color:#B3BAE3; font-weight:bolder;">新增公告</button>
</div>                                       
<!-- Modal -->
<div class="modal fade" id="news" tabindex="-1" aria-labelledby="newsLabel" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <div class="modal-title" id="addNewsLabel"></div>
            <button type="button" class="btn-close bc" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="row mt-3">
                <div class="col-3 d-flex justify-content-end">
                    <label for="newstitle">標題：</label>
                </div>
                <div class="col-8 d-flex justify-content-start">
                    <input type="text" class="form-control" id="newstitle" name="newstitle">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-3 d-flex justify-content-end">
                    <label for="newscontent">內容：</label>
                </div>
                <div class="col-8 d-flex justify-content-start">
                    <textarea cols="30" rows="10" id="newscontent" class="form-control"></textarea>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-3 d-flex justify-content-end">
                    <label for="upload-file">檔案：</label>
                </div>
                <div class="col-8 d-flex justify-content-start">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('upload-file').click()">選擇檔案</button>
                    <input type="file" id="upload-file" style="display: none;" onchange="handleFileForNews(this.files)" multiple>
                </div>
            </div>
            <div class="row mt-1">
                <div class="col-3 d-flex justify-content-end"> 
                </div>
                <div class="col-8 justify-content-start" id="selectedFileNameForNews">
                    尚未選擇檔案
                </div>
            </div>
            <div class="row">
                <div class="col-3 d-flex justify-content-end"> 
                </div>
                <div class="col-8 justify-content-start" id="uploadFileNameForNews">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col d-flex justify-content-end">
                    <button id="addnewstBtn" class="btn btn-primary" style="background: #B3BAE3; border-color:#B3BAE3; font-weight:bold" onclick='addnews()'>送出</button>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script>
    var addNewsMode = "add";

    function handleFileForNews(files) {
        if (files.length > 0) {
            var selectedFileName = '';
            if(addNewsMode == "add"){
                $("#selectedFileNameForNews").text("");
            }
            for(let i=0; i<files.length; i++){
                selectedFileName += '<div class="row mt-2 px-3 py-2" id="upload_'+ i + '" style="background-color: #D4D4D4;border-radius:20px; font-weight: bold;">'+
                             '<div class="col-10">' + files[i].name + '</div>' +
                             '<a class="col-2 d-flex justify-content-end"' +
                             'onclick="removeUploadFile(\'upload_' + i + '\')" style="cursor: pointer">&times;</a></div>';
            }
            $("#uploadFileNameForNews").html(selectedFileName)
        }
    }

    function resetAddNewsForm(){
        addNewsMode = "add";
        $("#addNewsLabel").text("新增公告");
        $("#newstitle").val("");
        $("#newscontent").val("");
        $("#selectedFileNameForNews").text("尚未選擇檔案");
        $("#uploadFileNameForNews").html("")
    }

    function removeUploadFile(id){
        if(confirm("確定要刪除這個檔案嗎？")){
            document.getElementById(id).remove();
        }
    }

</script>


