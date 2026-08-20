<?php
$files = [
    'd:/xampp/htdocs/EnglishDoAn/app/views/admin/news/create.php',
    'd:/xampp/htdocs/EnglishDoAn/app/views/admin/news/edit.php',
    'd:/xampp/htdocs/EnglishDoAn/app/views/admin/documents/create.php',
    'd:/xampp/htdocs/EnglishDoAn/app/views/admin/documents/edit.php'
];

foreach ($files as $file) {
    if (!file_exists($file)) continue;
    $content = file_get_contents($file);
    
    $module = strpos($file, 'news') !== false ? 'news' : 'documents';

    $modalHtml = '
<!-- Modal Chèn Nội Dung CKEditor -->
<div class="modal fade" id="insertMediaModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header border-bottom-0 pb-0">
        <h5 class="modal-title fw-bold" id="insertMediaTitle">Chèn Nội Dung</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="insertMediaForm">
            <input type="hidden" id="insertMediaType" value="">
            
            <div class="mb-3">
                <label class="form-label fw-bold" style="font-size:0.9rem;">Tiêu đề <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-custom shadow-sm" id="insertMediaTitleInput" placeholder="Nhập tiêu đề..." required>
            </div>

            <div class="mb-3" id="insertMediaFileGroup">
                <label class="form-label fw-bold" style="font-size:0.9rem;" id="insertMediaFileLabel">Chọn File</label>
                <input type="file" class="form-control form-control-custom shadow-sm" id="insertMediaFileInput">
            </div>

            <div class="mb-3 d-none" id="insertMediaLinkGroup">
                <label class="form-label fw-bold" style="font-size:0.9rem;">Đường dẫn Video Youtube</label>
                <input type="text" class="form-control form-control-custom shadow-sm" id="insertMediaLinkInput" placeholder="https://youtu.be/...">
            </div>
        </form>
      </div>
      <div class="modal-footer border-top-0 pt-0">
        <button type="button" class="btn btn-light rounded-pill fw-bold" data-bs-dismiss="modal">Hủy</button>
        <button type="button" class="btn btn-primary rounded-pill fw-bold px-4" id="btnConfirmInsertMedia">
            Chèn vào bài viết
        </button>
      </div>
    </div>
  </div>
</div>
';

    // Insert modal html right before <style>
    if (strpos($content, '<!-- Modal Chèn Nội Dung CKEditor -->') === false) {
        $content = str_replace('<style>', $modalHtml . "\n<style>", $content);
    }

    $jsNew = "
    // 2. Các nút chèn nội dung có Title (Sử dụng Modal)
    document.getElementById('btn-add-image')?.addEventListener('click', function() {
        openInsertModal('image', 'Chèn Ảnh', 'image/*');
    });

    document.getElementById('btn-add-youtube')?.addEventListener('click', function() {
        openInsertModal('youtube', 'Chèn Video Youtube', '');
    });

    document.getElementById('btn-add-pdf')?.addEventListener('click', function() {
        openInsertModal('file', 'Chèn File PDF/DOC', '.pdf,.doc,.docx');
    });

    const insertMediaModalEl = document.getElementById('insertMediaModal');
    let insertMediaModal;
    if (insertMediaModalEl) {
        insertMediaModal = new bootstrap.Modal(insertMediaModalEl);
    }

    const insertMediaType = document.getElementById('insertMediaType');
    const insertMediaTitleInput = document.getElementById('insertMediaTitleInput');
    const insertMediaFileGroup = document.getElementById('insertMediaFileGroup');
    const insertMediaFileInput = document.getElementById('insertMediaFileInput');
    const insertMediaLinkGroup = document.getElementById('insertMediaLinkGroup');
    const insertMediaLinkInput = document.getElementById('insertMediaLinkInput');
    const btnConfirmInsertMedia = document.getElementById('btnConfirmInsertMedia');

    function openInsertModal(type, title, accept) {
        if(!insertMediaModal) return;
        document.getElementById('insertMediaTitle').textContent = title;
        insertMediaType.value = type;
        insertMediaTitleInput.value = '';
        insertMediaFileInput.value = '';
        insertMediaLinkInput.value = '';

        if (type === 'youtube') {
            insertMediaFileGroup.classList.add('d-none');
            insertMediaLinkGroup.classList.remove('d-none');
        } else {
            insertMediaFileGroup.classList.remove('d-none');
            insertMediaLinkGroup.classList.add('d-none');
            insertMediaFileInput.setAttribute('accept', accept);
        }
        
        insertMediaModal.show();
    }

    if (btnConfirmInsertMedia) {
        btnConfirmInsertMedia.addEventListener('click', function() {
            const type = insertMediaType.value;
            const title = insertMediaTitleInput.value.trim();
            
            if (!title) {
                alert('Vui lòng nhập tiêu đề!');
                insertMediaTitleInput.focus();
                return;
            }

            if (type === 'youtube') {
                const urlPrompt = insertMediaLinkInput.value.trim();
                if (!urlPrompt) {
                    alert('Vui lòng nhập link Youtube!');
                    insertMediaLinkInput.focus();
                    return;
                }

                let videoId = '';
                const regExp = /(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^\"&?\/\s]{11})/i;
                const match = urlPrompt.match(regExp);
                if (match && match[1].length === 11) {
                    videoId = match[1];
                }

                if (videoId) {
                    const videoHtml = '<div style=\"margin:20px 0; text-align:center;\"><h4 style=\"margin-bottom:10px;\">' + title + '</h4>' +
                                    '<div class=\"video-container\" style=\"position:relative; padding-bottom:56.25%; height:0; overflow:hidden; max-width:800px; margin:0 auto;\">' +
                                    '<iframe src=\"https://www.youtube.com/embed/' + videoId + '\" style=\"position:absolute; top:0; left:0; width:100%; height:100%; border:0;\" allowfullscreen></iframe>' +
                                    '</div></div><p></p>';
                    editor.insertHtml(videoHtml);
                    insertMediaModal.hide();
                } else {
                    alert('Đường dẫn Youtube không hợp lệ. Vui lòng thử lại!');
                }
            } else {
                const file = insertMediaFileInput.files[0];
                if (!file) {
                    alert('Vui lòng chọn file!');
                    return;
                }
                
                btnConfirmInsertMedia.disabled = true;
                btnConfirmInsertMedia.innerHTML = '<span class=\"spinner-border spinner-border-sm me-2\"></span> Đang tải...';

                let uploadUrl = (type === 'image') ? '<?= url(\"admin/{$module}/upload-image\") ?>' : '<?= url(\"admin/{$module}/upload-file\") ?>';
                
                const formData = new FormData();
                formData.append(type === 'image' ? 'image' : 'file', file);
                
                fetch(uploadUrl, {
                    method: 'POST',
                    body: formData
                })
                .then(response => { 
                    if (!response.ok) throw new Error('Server error: ' + response.status);
                    return response.json(); 
                })
                .then(result => {
                    if (result.success && result.url) {
                        let html = '';
                        if (type === 'image') {
                            html = '<div style=\"margin:20px 0; text-align:center;\"><h4 style=\"margin-bottom:10px;\">' + title + '</h4><img src=\"' + result.url + '\" alt=\"' + title + '\" style=\"max-width:100%; height:auto; display:inline-block;\" /></div><p></p>';
                        } else {
                            html = '<div style=\"margin:15px 0; padding:15px; background:#f0f4f8; border-left:4px solid #1976d2;\"><h4 style=\"margin:0 0 5px 0;\">' + title + '</h4><a href=\"' + result.url + '\" target=\"_blank\" style=\"text-decoration:none; font-weight:bold; color:#1976d2;\">📄 Xem / Tải file</a></div><p></p>';
                        }
                        editor.insertHtml(html);
                        insertMediaModal.hide();
                    } else {
                        alert(result.message || 'Không thể tải lên.');
                    }
                })
                .catch(error => {
                    console.error('Upload error:', error);
                    alert('Lỗi tải lên. Vui lòng kiểm tra lại.');
                })
                .finally(() => {
                    btnConfirmInsertMedia.disabled = false;
                    btnConfirmInsertMedia.innerHTML = 'Chèn vào bài viết';
                });
            }
        });
    }
";

    // Replace JS block
    // It's from "// 2. Các nút chèn nội dung có Title" to "// Submit handler"
    $pattern = '/\/\/ 2\. Các nút chèn nội dung có Title[\s\S]*?(?=\/\/ Submit handler)/m';
    if (preg_match($pattern, $content)) {
        $content = preg_replace($pattern, $jsNew . "\n\n    ", $content);
    } else {
        // Fallback if the comment "// 2. Các nút chèn nội dung có Title" doesn't exist
        $content = str_replace('// Submit handler', $jsNew . "\n\n    // Submit handler", $content);
    }

    file_put_contents($file, $content);
}
