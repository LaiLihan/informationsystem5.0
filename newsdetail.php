<div class="row mb-6">
    <div class="col-12 announcement-header d-flex justify-content-center align-items-center">
        <a href="information.php" class="back-button" style="text-align: left;"><i class="fa-solid fa-chevron-left"></i></a>
        <h3 class="text-center flex-grow-1"><?php echo  $row['title']?></h3>
    </div>
</div>
<div class="row">
    <div class="col-12 scrollspy-example" data-bs-spy="scroll" data-bs-target="#navbar-example2" data-bs-offset="0" tabindex="0">
        <div class="announcement-detail">
            <div>
                <p class="announcements-detail-container"><?php echo  $row['content']?></p>
                <p class="date-detail-right" style="display: block; text-align: end;"><?php echo  $row['publishtime']?></p>
            </div>
            <!-- 檔案下載位置 -->
            <div class="file d-flex flex-column align-items-start">
                
                <?php
                    // 獲取文件列表
                    foreach ($file as $fileId) {
                        $stmt_file = "SELECT `filename`, `filepath` FROM `newsfile` WHERE `file_id` = '" . $fileId . "'";
                        $name = $db_link->query($stmt_file);
                        $rowname = $name->fetch_assoc();
                        if ($rowname) {  //修正href，原本是下載當下網頁的html原始碼，強制命名為pdf
                            echo '<a href="' . $rowname['filepath'] . '" class="download" onclick="trackDownload(\'' . $fileId . '\')" download="' . $rowname['filename'] . '">' . $rowname['filename'] . '</a>';
                        } 
                    }
                ?>

                <script>
                    function trackDownload(fileId) {
                        // 發送 AJAX 請求，通知服務器有文件下載
                        var xhr = new XMLHttpRequest();
                        xhr.open('POST', 'php/newsfiledownload.php', true);
                        xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
                        xhr.onload = function() {
                            if (xhr.status === 200) {//請求成功
                                console.log('下載文件:' + fileId);
                            } else {
                                console.error('下載失敗文件:' + fileId);
                            }
                        };
                        xhr.send('fileId=' + fileId);
                    }
                </script>
                
            </div>  
        </div>
    </div>
</div>