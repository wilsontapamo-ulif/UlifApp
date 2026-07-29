<link rel="stylesheet" href="<?=base_url().'importations/assets/css/messages.css'?>?v=20260714">

<div class="col-12">
    <div class="content_userspace w-100 h-100">
        <div class="msg-page-shell" id="msg_page_shell">
        <div class="msg-page-shell__grid"></div>

        <?php if($flash_message != ""): ?>
        <div class="msg-flash msg-flash-success">
            <i class="fa fa-check-circle"></i>
            <?=$flash_message?>
        </div>
        <?php endif; ?>

        <!-- TOAST CONTAINER -->
        <div class="msg-toast-container" id="msgToastContainer"></div>

        <?php
        $message_edit = isset($message) ? $message : (isset($categorie) ? $categorie : null);
        ?>

        <div class="msg-edit-card msg-reveal" style="--msg-reveal-delay: 0ms;">
            <div class="msg-edit-header">
                <div class="messages-header-icon" style="margin: 0 auto 12px;">
                    <i class="fa fa-pencil-square-o"></i>
                </div>
                <h3><?=t('edit_message_title')?></h3>
                <p><?=t('edit_message_subtitle')?></p>
            </div>

<?php $url_prefix = base_url() . $lg . '/'; ?>
<form enctype="multipart/form-data" id="msgEditForm" action="<?=$url_prefix?>a/update_message" method="post">
                <input type="hidden" name="id_message" value="<?=$message_edit->id_message ?? ''?>">
                <input type="hidden" name="web" value="1">
                
                <div class="msg-form-group">
                    <label for="libelle">
                        <i class="fa fa-tag" style="color: var(--msg-primary);"></i> <?=t('message_title')?>
                    </label>
                    <input name="libelle" type="text" class="msg-form-control msg-form-control-modern" id="libelle" 
                           value="<?=html_escape($message_edit->libelle ?? '')?>" 
                           placeholder="<?=t('edit_message_title_placeholder')?>" required>
                </div>
                
                <div class="msg-form-group">
                    <label for="description_cat">
                        <i class="fa fa-file-text" style="color: var(--msg-primary);"></i> <?=t('edit_message_content')?>
                    </label>
                    <textarea rows="8" class="msg-form-control msg-form-control-modern" name="description" id="description_cat" 
                              placeholder="<?=t('edit_message_content_placeholder')?>"><?=html_escape($message_edit->description ?? '')?></textarea>
                </div>
                
                <div class="msg-edit-footer">
                    <a href="<?=$url_prefix?>a/amessages" class="msg-btn msg-btn-secondary">
                        <i class="fa fa-arrow-left"></i> <?=t('edit_message_return')?>
                    </a>
                    <button type="submit" class="msg-btn msg-btn-primary msg-btn-pulse">
                        <i class="fa fa-save"></i> <?=t('edit_message_save')?>
                    </button>
                </div>
            </form>
        </div>

        </div>
    </div>
</div>

<script>
// Toast notification
function showToast(message, type = 'success') {
    const container = document.getElementById('msgToastContainer');
    if (!container) return;
    const toast = document.createElement('div');
    toast.className = 'msg-toast msg-toast-' + type;
    const icon = type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle';
    toast.innerHTML = '<i class="fa ' + icon + '"></i> ' + message;
    container.appendChild(toast);
    setTimeout(() => { toast.style.opacity = '0'; toast.style.transform = 'translateX(20px)'; setTimeout(() => toast.remove(), 300); }, 3000);
}

document.addEventListener('DOMContentLoaded', function () {
    var shell = document.getElementById('msg_page_shell');
    if (shell) requestAnimationFrame(function () { shell.classList.add('is-ready'); });
    
    // Afficher le flash message en toast
    const flashMsg = document.querySelector('.msg-flash');
    if (flashMsg) {
        showToast(flashMsg.textContent.trim(), 'success');
    }
});
</script>