<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$messages_list = (!empty($messages) && is_array($messages)) ? $messages : [];
$messages_count = count($messages_list);
$add_action = site_url('a/add_faq');

$truncate = function ($text, $len) {
    $text = trim(preg_replace('/\s+/', ' ', strip_tags((string) $text)));
    if (function_exists('mb_strlen')) {
        return mb_strlen($text) > $len ? mb_substr($text, 0, $len) . '…' : $text;
    }
    return strlen($text) > $len ? substr($text, 0, $len) . '…' : $text;
};
?>
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/settings.css' ?>?v=20260805a">
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/admin-categories.css' ?>?v=20260805a">
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/admin-list.css' ?>?v=20260805g">
<script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>

<div class="col-12 col-md-10 offset-md-2 ulif_settings_col">
    <div class="content_userspace w-100 h-100 ulif_settings_shell" id="admin-faq">

        <?php if (!empty($flash_message)): ?>
        <div class="ulif_settings_flash" role="status">
            <i class="fa fa-check-circle" aria-hidden="true"></i>
            <?= htmlspecialchars($flash_message, ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php endif; ?>

        <section class="ulif_settings_page ulif_acat_page ulif_alist_page" data-ulif-settings data-aos-ready>
            <div class="ulif_settings_page__grid" aria-hidden="true"></div>

            <header class="ulif_settings_hero ulif_settings_reveal" style="--ulif-settings-delay: 0ms;">
                <div class="ulif_settings_hero__copy">
                    <span class="ulif_settings_hero__badge">
                        <span class="ulif_settings_hero__badge_dot" aria-hidden="true"></span>
                        <?= t('afaq_page_badge') ?>
                    </span>
                    <h1 class="ulif_settings_hero__title">
                        <?= t('afaq_page_title') ?>
                    </h1>
                    <p class="ulif_settings_hero__text"><?= t('afaq_page_subtitle') ?></p>
                </div>
                <div class="ulif_settings_hero__monogram" aria-hidden="true">
                    <span>F</span>
                    <small>FAQ</small>
                </div>
            </header>

            <div class="ulif_acat_toolbar ulif_settings_reveal" style="--ulif-settings-delay: 60ms;">
                <div class="ulif_acat_toolbar__meta">
                    <span class="ulif_acat_toolbar__count" aria-hidden="true"><?= (int) $messages_count ?></span>
                    <div class="ulif_acat_toolbar__copy">
                        <strong><?= t('afaq_toolbar_title') ?></strong>
                        <small><?= sprintf(t('afaq_toolbar_hint'), (int) $messages_count) ?></small>
                    </div>
                </div>
                <button type="button" class="ulif_settings_btn ulif_settings_btn--primary" data-toggle="modal" data-target="#modal_add_faq">
                    <i class="fa fa-plus" aria-hidden="true"></i>
                    <span><?= t('afaq_add_btn') ?></span>
                </button>
            </div>

            <!-- Modal ajout -->
            <div class="modal fade ulif-acat-modal" id="modal_add_faq" tabindex="-1" role="dialog" aria-labelledby="modal_add_faq_title" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content ulif_acat_modal">
                        <form id="ffaq" action="<?= htmlspecialchars($add_action, ENT_QUOTES, 'UTF-8') ?>" method="post">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modal_add_faq_title">
                                    <i class="fa fa-list" aria-hidden="true"></i>
                                    <?= t('afaq_modal_add_title') ?>
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="<?= t('afaq_close') ?>">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="ulif_acat_field">
                                    <label for="add_libelle_faq"><?= t('afaq_label_question') ?></label>
                                    <input name="libelle" type="text" class="ulif_settings_input" id="add_libelle_faq"
                                        placeholder="<?= t('afaq_placeholder_question') ?>" required>
                                </div>
                                <div class="ulif_acat_field">
                                    <label for="add_description_faq"><?= t('afaq_label_answer') ?></label>
                                    <textarea rows="5" class="ulif_settings_input" name="description" id="add_description_faq"
                                        placeholder="<?= t('afaq_placeholder_answer') ?>"></textarea>
                                </div>
                                <input type="hidden" name="web" value="1">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="ulif_settings_btn ulif_settings_btn--ghost" data-dismiss="modal">
                                    <?= t('afaq_cancel') ?>
                                </button>
                                <button type="submit" class="ulif_settings_btn ulif_settings_btn--primary">
                                    <i class="fa fa-check" aria-hidden="true"></i>
                                    <span><?= t('afaq_submit_add') ?></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <?php if ($messages_count === 0): ?>
            <div class="ulif_acat_empty ulif_settings_reveal" style="--ulif-settings-delay: 120ms;">
                <div>
                    <div class="ulif_acat_empty__icon" aria-hidden="true"><i class="fa fa-question"></i></div>
                    <strong><?= t('afaq_empty_title') ?></strong>
                    <p><?= t('afaq_empty_text') ?></p>
                    <button type="button" class="ulif_settings_btn ulif_settings_btn--primary" data-toggle="modal" data-target="#modal_add_faq">
                        <i class="fa fa-plus" aria-hidden="true"></i>
                        <span><?= t('afaq_add_btn') ?></span>
                    </button>
                </div>
            </div>
            <?php else: ?>
            <div class="ulif_alist_panel ulif_settings_reveal" style="--ulif-settings-delay: 120ms;">
                <div class="ulif_alist_panel__head">
                    <div>
                        <h2><?= t('afaq_table_title') ?></h2>
                        <p><?= t('afaq_table_desc') ?></p>
                    </div>
                </div>
                <div class="ulif_alist_table_wrap">
                    <table class="ulif_alist_table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th><?= t('afaq_col_question') ?></th>
                                <th><?= t('afaq_col_answer') ?></th>
                                <th><?= t('afaq_col_date') ?></th>
                                <th><?= t('afaq_col_ops') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 0;
                            $delete_modals = '';
                            foreach ($messages_list as $rubrique):
                                $i++;
                                $modal_id = 'preview_faq_' . $i;
                                $modal_id_esc = htmlspecialchars($modal_id, ENT_QUOTES, 'UTF-8');
                                $id_faq = isset($rubrique->id_faq) ? (string) $rubrique->id_faq : '';
                                $libelle = isset($rubrique->libelle) ? (string) $rubrique->libelle : '';
                                $description = isset($rubrique->description) ? (string) $rubrique->description : '';
                                $date_envoi = isset($rubrique->date_envoi) ? (string) $rubrique->date_envoi : '';
                                $date_display = $date_envoi;
                                if ($date_envoi !== '') {
                                    $ts = strtotime($date_envoi);
                                    if ($ts) {
                                        $date_display = date('d/m/Y H:i', $ts);
                                    }
                                }
                                $edit_url = site_url('a/faq_update/' . rawurlencode($id_faq));
                            ?>
                            <tr>
                                <td><span class="ulif_alist_rank">#<?= (int) $i ?></span></td>
                                <td title="<?= htmlspecialchars($libelle, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($truncate($libelle, 80), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($truncate($description, 80), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($date_display, ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <div class="ulif_alist_ops ulif-admin-ops">
                                        <a class="ico_edit" href="<?= htmlspecialchars($edit_url, ENT_QUOTES, 'UTF-8') ?>" aria-label="<?= t('afaq_edit') ?>">
                                            <i class="fa fa-edit" aria-hidden="true"></i>
                                        </a>
                                        <a href="#" class="ico_edit" data-toggle="modal" data-target="#<?= $modal_id_esc ?>" aria-label="<?= t('afaq_delete') ?>">
                                            <i class="fa fa-trash" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php
                                ob_start();
                            ?>
                            <div class="modal fade ulif-acat-modal" id="<?= $modal_id_esc ?>" tabindex="-1" aria-labelledby="<?= $modal_id_esc ?>_label" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content ulif_acat_modal">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="<?= $modal_id_esc ?>_label">
                                                <i class="fa fa-trash" aria-hidden="true"></i>
                                                <?= t('afaq_delete_title') ?>
                                            </h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="<?= t('afaq_close') ?>">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="ulif_acat_confirm_text"><?= t('afaq_delete_confirm') ?></p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="ulif_settings_btn ulif_settings_btn--ghost" data-dismiss="modal">
                                                <?= t('afaq_cancel') ?>
                                            </button>
                                            <?= anchor('del_faq/' . $id_faq, t('afaq_delete_confirm_btn'), ['class' => 'ulif_settings_btn ulif_settings_btn--danger']); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                                $delete_modals .= ob_get_clean();
                            endforeach;
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?= $delete_modals ?>
            <?php endif; ?>

            <?php if (!empty($links)): ?>
            <div class="ulif_acat_pagination ulif_settings_reveal" style="--ulif-settings-delay: 200ms;">
                <ul class="pagination">
                    <?= $links ?>
                </ul>
            </div>
            <?php endif; ?>

        </section>
    </div>
</div>

<script>
(function () {
    var page = document.querySelector('[data-ulif-settings]');
    if (page) {
        page.classList.add('is-ready');
    }

    var modals = document.querySelectorAll('.ulif-acat-modal');
    Array.prototype.forEach.call(modals, function (modal) {
        if (modal.parentNode !== document.body) {
            document.body.appendChild(modal);
        }
    });

    var ckReady = false;
    function initCkEditor() {
        if (ckReady || typeof CKEDITOR === 'undefined') {
            return;
        }
        if (!CKEDITOR.instances['add_description_faq']) {
            CKEDITOR.replace('add_description_faq');
        }
        ckReady = true;
    }

    if (window.jQuery) {
        jQuery('#modal_add_faq').on('shown.bs.modal', initCkEditor);
    } else {
        var addModal = document.getElementById('modal_add_faq');
        if (addModal) {
            addModal.addEventListener('shown.bs.modal', initCkEditor);
        }
        window.addEventListener('load', initCkEditor);
    }
})();
</script>
