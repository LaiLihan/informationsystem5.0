<div class="row mb-6">
    <div class="col-12 announcement-header">
        <h3>公告</h3>
    </div>
</div>
<div class="row">
    <div class="col-12 scrollspy-example" data-bs-spy="scroll" data-bs-target="#navbar-example2" data-bs-offset="0" tabindex="0">
        <div class="announcement">
            <div id="announcements-container">
                <!-- 公告内容将在这里动态加载 -->
            </div>
        </div>
    </div>
</div>

<!-- 公告詳細內容 Modal -->
<div class="modal fade" id="newsDetailModal" tabindex="-1" aria-labelledby="newsDetailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header d-flex align-items-center">
        <h3 class="modal-title" id="newsDetailModalLabel"></h3>
        <button type="button" class="close ml-auto p-0 mr-2" data-dismiss="modal" aria-label="Close" style="font-size: 2.5rem;">
            <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p class="fs-5 fw-normal" id="newsDetailContent"></p>
        <p class="date-detail-right" id="newsDetailTime"></p>
        <div id="newsDetailFiles"></div>
      </div>
    </div>
  </div>
</div>

<script>
    // 文档加载完毕后执行
document.addEventListener('DOMContentLoaded', function() {
    // 获取内容容器
    var container = document.getElementById('announcements-container');

    // 使用fetch API请求news.php
    fetch('php/news.php')
        .then(response => response.json())  // 解析JSON数据
        .then(data => {
            // 处理每个公告
            data.forEach(announcement => {
                // 检查内容长度并在需要时截断
                var content = announcement.content;
                if (content.length > 90) {
                    content = content.substring(0, 90) + '...';
                }
                
                // 创建公告的HTML结构
                var announcementHTML = `
                <div onclick="showNewsDetail('${announcement.id}')" style="cursor: pointer;">
                    <h4>${announcement.title}</h4>
                    <p>${content}</p>
                    <span class="date-right" style="display: block; text-align: end;">${announcement.publishtime}</span>
                </div>    
                `;
                // 将公告添加到容器中
                container.innerHTML += announcementHTML;
            });
        })
        .catch(error => {
            console.error('Error:', error);
        });
});

function showNewsDetail(id) {
    // console.log(id);
    fetch('php/newsget.php?id=' + encodeURIComponent(id))
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert(data.error);
                return;
                }
            // console.log(data);
            // 設置 Modal 內容
            document.getElementById('newsDetailModalLabel').innerText = data.title;
            document.getElementById('newsDetailContent').innerText = data.content;
            document.getElementById('newsDetailTime').innerText = data.publishtime;

            // 處理附件區域
            const filesContainer = document.getElementById('newsDetailFiles');

            // 處理附件
            if (data.file_id && data.file_id !== '' && data.file_id !== null) {
                // 有附件的情況
                fetch('php/getnewsfile.php')
                    .then(res => res.json())
                    .then(files => {
                        let fileHtml = '<div class="file d-flex flex-column align-items-start p-2">';
                        const fileIds = data.file_id.split('/');
                        
                        fileIds.forEach(fid => {
                            if (fid) {
                                const file = files.find(f => f.file_id == fid);
                                if (file) { // 修正href
                                    fileHtml += `
                                        <a href="${file.filepath}" 
                                        class="d-block text-truncate text-black fs-6 py-2 px-3 mb-2 rounded w-100 text-start fw-normal"
                                        style="background-color:rgba(115, 130, 172, 0.66); font-size: 0.85rem; text-decoration: none;"
                                        onclick="trackDownload('${file.file_id}')" 
                                        download="${file.filename}">
                                        <i class="bi bi-file-earmark-text-fill"></i>
                                        ${file.filename}
                                        </a>`;
                                }
                            }
                        });
                        
                        fileHtml += '</div>';
                        filesContainer.innerHTML = fileHtml;
                    })
                    .catch(error => {
                        console.error('Error loading files:', error);
                        filesContainer.innerHTML = '<p>無法載入附件</p>';
                    });
            } else {
                // 沒有附件的情況
                // filesContainer.innerHTML = '<p>此公告無附件</p>';
            }

            // 正確初始化並顯示 Modal
            const modal = new bootstrap.Modal(document.getElementById('newsDetailModal'));
            modal.show();
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

// 下載檔案的函數
function trackDownload(fileId) {
    fetch('php/newsfiledownload.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'fileId=' + fileId
    })
    .then(response => response.text())
    .then(result => {
        console.log('下載文件:', fileId);
    })
    .catch(error => {
        console.error('下載失敗:', error);
    });
}

// 新增關閉 Modal 的函數
function closeNewsDetailModal() {
    const modal = new bootstrap.Modal(document.getElementById('newsDetailModal'));
    modal.hide();

}
</script> 