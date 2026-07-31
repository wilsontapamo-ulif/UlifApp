<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$categories_list = (!empty($categories) && is_array($categories)) ? $categories : [];
$categories_count = count($categories_list);
$cat_create_url = base_url('a/cat_create');
$update_action = base_url('a/update_categorie');
$add_action = base_url('a/add_categorie');
?>
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/settings.css' ?>?v=20260731j">
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/admin-categories.css' ?>?v=20260731c">

<div class="col-12 col-md-10 offset-md-2 ulif_settings_col">
    <div class="content_userspace w-100 h-100 ulif_settings_shell" id="admin-categories">

        <?php if (!empty($flash_message)): ?>
        <div class="ulif_settings_flash" role="status">
            <i class="fa fa-check-circle" aria-hidden="true"></i>
            <?= htmlspecialchars($flash_message, ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php endif; ?>

        <section class="ulif_settings_page ulif_acat_page" data-ulif-settings data-aos-ready>
            <div class="ulif_settings_page__grid" aria-hidden="true"></div>

            <header class="ulif_settings_hero ulif_settings_reveal" style="--ulif-settings-delay: 0ms;">
                <div class="ulif_settings_hero__copy">
                    <span class="ulif_settings_hero__badge">
                        <span class="ulif_settings_hero__badge_dot" aria-hidden="true"></span>
                        <?= t('acategories_page_badge') ?>
                    </span>
                    <h1 class="ulif_settings_hero__title">
                        <?= t('acategories_page_title') ?>
                    </h1>
                    <p class="ulif_settings_hero__text"><?= t('acategories_page_subtitle') ?></p>
                </div>
                <div class="ulif_settings_hero__monogram" aria-hidden="true">
                    <span>C</span>
                    <small>Cats</small>
                </div>
            </header>

            <div class="ulif_acat_toolbar ulif_settings_reveal" style="--ulif-settings-delay: 60ms;">
                <div class="ulif_acat_toolbar__meta">
                    <span class="ulif_acat_toolbar__count" aria-hidden="true"><?= (int) $categories_count ?></span>
                    <div class="ulif_acat_toolbar__copy">
                        <strong><?= t('acategories_toolbar_title') ?></strong>
                        <small><?= sprintf(t('acategories_toolbar_hint'), (int) $categories_count) ?></small>
                    </div>
                </div>
                <!-- Desktop : modal — Mobile : page dédiée -->
                <button type="button" class="ulif_settings_btn ulif_settings_btn--primary ulif_acat_desktop_only" data-toggle="modal" data-target="#modal_add_categorie">
                    <i class="fa fa-plus" aria-hidden="true"></i>
                    <span><?= t('acategories_add_btn') ?></span>
                </button>
                <a class="ulif_settings_btn ulif_settings_btn--primary ulif_acat_mobile_only" href="<?= htmlspecialchars($cat_create_url, ENT_QUOTES, 'UTF-8') ?>">
                    <i class="fa fa-plus" aria-hidden="true"></i>
                    <span><?= t('acategories_add_btn') ?></span>
                </a>
            </div>

            <!-- Modal ajout (desktop) -->
            <div class="modal fade ulif-acat-modal" id="modal_add_categorie" tabindex="-1" role="dialog" aria-labelledby="modal_add_categorie_title" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content ulif_acat_modal">
                        <form enctype="multipart/form-data" id="fcategorie" action="<?= htmlspecialchars($add_action, ENT_QUOTES, 'UTF-8') ?>" method="post">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modal_add_categorie_title">
                                    <i class="fa fa-list" aria-hidden="true"></i>
                                    <?= t('acategories_modal_add_title') ?>
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="<?= t('acategories_close') ?>">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="ulif_acat_field">
                                    <label for="add_libelle_cat"><?= t('acategories_label_name') ?></label>
                                    <input name="libelle_cat" type="text" class="ulif_settings_input" id="add_libelle_cat"
                                        placeholder="<?= t('acategories_placeholder_name') ?>" required>
                                </div>
                                <div class="ulif_acat_field">
                                    <label for="add_description_cat"><?= t('acategories_label_desc') ?></label>
                                    <textarea rows="5" class="ulif_settings_input" name="description_cat" id="add_description_cat"
                                        placeholder="<?= t('acategories_placeholder_desc') ?>"></textarea>
                                </div>
                                <div class="ulif_acat_field">
                                    <label for="add_img_cat"><?= t('acategories_label_image') ?></label>
                                    <div class="ulif_acat_file">
                                        <input name="image" type="file" id="add_img_cat" accept="image/*" data-ulif-acat-file="add">
                                        <span class="ulif_acat_file__label" data-ulif-acat-file-label="add">
                                            <i class="fa fa-image" aria-hidden="true"></i>
                                            <span><?= t('acategories_choose_image') ?></span>
                                        </span>
                                    </div>
                                </div>
                                <input type="hidden" name="web" value="1">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="ulif_settings_btn ulif_settings_btn--ghost" data-dismiss="modal">
                                    <?= t('acategories_cancel') ?>
                                </button>
                                <button type="submit" class="ulif_settings_btn ulif_settings_btn--primary">
                                    <i class="fa fa-check" aria-hidden="true"></i>
                                    <span><?= t('acategories_submit_add') ?></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal édition (desktop) -->
            <div class="modal fade ulif-acat-modal" id="modal_edit_categorie" tabindex="-1" role="dialog" aria-labelledby="modal_edit_categorie_title" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content ulif_acat_modal">
                        <form enctype="multipart/form-data" id="ecategorie" action="<?= htmlspecialchars($update_action, ENT_QUOTES, 'UTF-8') ?>" method="post">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modal_edit_categorie_title">
                                    <i class="fa fa-edit" aria-hidden="true"></i>
                                    <?= t('acategories_modal_edit_title') ?>
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="<?= t('acategories_close') ?>">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="data_id" id="edit_data_id" value="">
                                <div class="ulif_acat_field">
                                    <label for="edit_libelle_cat"><?= t('acategories_label_name') ?></label>
                                    <input name="libelle_cat" type="text" class="ulif_settings_input" id="edit_libelle_cat"
                                        placeholder="<?= t('acategories_placeholder_name') ?>" required>
                                </div>
                                <div class="ulif_acat_field">
                                    <label for="edit_description_cat"><?= t('acategories_label_desc') ?></label>
                                    <textarea rows="5" class="ulif_settings_input" name="description_cat" id="edit_description_cat"
                                        placeholder="<?= t('acategories_placeholder_desc') ?>"></textarea>
                                </div>
                                <div class="ulif_acat_field">
                                    <label for="edit_img_cat"><?= t('acategories_label_image') ?></label>
                                    <div class="ulif_acat_preview ulif_acat_preview--modal is-hidden" data-ulif-edit-preview-wrap>
                                        <img src="" alt="" id="edit_preview_img" data-ulif-edit-preview-img>
                                    </div>
                                    <div class="ulif_acat_file">
                                        <input name="image" type="file" id="edit_img_cat" accept="image/*" data-ulif-acat-file="edit">
                                        <span class="ulif_acat_file__label" data-ulif-acat-file-label="edit">
                                            <i class="fa fa-image" aria-hidden="true"></i>
                                            <span><?= t('acategories_replace_image') ?></span>
                                        </span>
                                    </div>
                                </div>
                                <input type="hidden" name="web" value="1">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="ulif_settings_btn ulif_settings_btn--ghost" data-dismiss="modal">
                                    <?= t('acategories_cancel') ?>
                                </button>
                                <button type="submit" class="ulif_settings_btn ulif_settings_btn--primary">
                                    <i class="fa fa-check" aria-hidden="true"></i>
                                    <span><?= t('acategories_submit_update') ?></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <?php if ($categories_count === 0): ?>
            <div class="ulif_acat_empty ulif_settings_reveal" style="--ulif-settings-delay: 120ms;">
                <div>
                    <div class="ulif_acat_empty__icon" aria-hidden="true"><i class="fa fa-folder-open"></i></div>
                    <strong><?= t('acategories_empty_title') ?></strong>
                    <p><?= t('acategories_empty_text') ?></p>
                    <button type="button" class="ulif_settings_btn ulif_settings_btn--primary ulif_acat_desktop_only" data-toggle="modal" data-target="#modal_add_categorie">
                        <i class="fa fa-plus" aria-hidden="true"></i>
                        <span><?= t('acategories_add_btn') ?></span>
                    </button>
                    <a class="ulif_settings_btn ulif_settings_btn--primary ulif_acat_mobile_only" href="<?= htmlspecialchars($cat_create_url, ENT_QUOTES, 'UTF-8') ?>">
                        <i class="fa fa-plus" aria-hidden="true"></i>
                        <span><?= t('acategories_add_btn') ?></span>
                    </a>
                </div>
            </div>
            <?php else: ?>
            <div class="ulif_acat_grid">
                <?php
                $i = 0;
                $disable_modals = '';
                foreach ($categories_list as $rubrique):
                    $i++;
                    $modal_id = 'preview' . $i;
                    $label = isset($rubrique->libelle_cat) ? (string) $rubrique->libelle_cat : '';
                    $desc_raw = isset($rubrique->description_cat) ? (string) $rubrique->description_cat : '';
                    $desc_plain = trim(preg_replace('/\s+/', ' ', strip_tags($desc_raw)));
                    if (function_exists('mb_substr')) {
                        $desc_short = mb_strlen($desc_plain) > 110 ? mb_substr($desc_plain, 0, 110) . '…' : $desc_plain;
                    } else {
                        $desc_short = strlen($desc_plain) > 110 ? substr($desc_plain, 0, 110) . '…' : $desc_plain;
                    }
                    $img = !empty($rubrique->img_cat_min) ? (string) $rubrique->img_cat_min : (!empty($rubrique->img_cat) ? (string) $rubrique->img_cat : '');
                    $img_full = !empty($rubrique->img_cat) ? (string) $rubrique->img_cat : $img;
                    $data_id = isset($rubrique->data_id) ? (string) $rubrique->data_id : '';
                    $delay = min(80 + ($i * 40), 360);
                    $label_esc = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
                    $modal_id_esc = htmlspecialchars($modal_id, ENT_QUOTES, 'UTF-8');
                    $edit_url = base_url('a/cat_update/' . rawurlencode($data_id));
                ?>
                    <article class="ulif_acat_card ulif_settings_reveal" style="--ulif-settings-delay: <?= (int) $delay ?>ms;">
                        <div class="ulif_acat_card__media">
                            <span class="ulif_acat_card__index">#<?= (int) $i ?></span>
                            <?php if ($img !== ''): ?>
                            <img src="<?= htmlspecialchars($img, ENT_QUOTES, 'UTF-8') ?>" alt="<?= $label_esc ?>" loading="lazy">
                            <?php endif; ?>
                        </div>
                        <div class="ulif_acat_card__body">
                            <h2 class="ulif_acat_card__title"><?= $label_esc ?></h2>
                            <p class="ulif_acat_card__desc"><?= htmlspecialchars($desc_short !== '' ? $desc_short : t('acategories_no_desc'), ENT_QUOTES, 'UTF-8') ?></p>
                            <div class="ulif_acat_card__actions">
                                <button type="button"
                                    class="ulif_acat_action ulif_acat_desktop_only"
                                    data-toggle="modal"
                                    data-target="#modal_edit_categorie"
                                    data-ulif-edit-cat
                                    data-id="<?= htmlspecialchars($data_id, ENT_QUOTES, 'UTF-8') ?>"
                                    data-label="<?= $label_esc ?>"
                                    data-desc="<?= htmlspecialchars($desc_raw, ENT_QUOTES, 'UTF-8') ?>"
                                    data-img="<?= htmlspecialchars($img_full, ENT_QUOTES, 'UTF-8') ?>">
                                    <i class="fa fa-edit" aria-hidden="true"></i>
                                    <span><?= t('acategories_edit') ?></span>
                                </button>
                                <a class="ulif_acat_action ulif_acat_mobile_only" href="<?= htmlspecialchars($edit_url, ENT_QUOTES, 'UTF-8') ?>">
                                    <i class="fa fa-edit" aria-hidden="true"></i>
                                    <span><?= t('acategories_edit') ?></span>
                                </a>
                                <a href="#" class="ulif_acat_action ulif_acat_action--danger" data-toggle="modal" data-target="#<?= $modal_id_esc ?>">
                                    <i class="fa fa-eye-slash" aria-hidden="true"></i>
                                    <span><?= t('acategories_disable') ?></span>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php
                    ob_start();
                ?>
                    <div class="modal fade ulif-acat-modal" id="<?= $modal_id_esc ?>" tabindex="-1" aria-labelledby="<?= $modal_id_esc ?>_label" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content ulif_acat_modal">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="<?= $modal_id_esc ?>_label">
                                        <i class="fa fa-eye-slash" aria-hidden="true"></i>
                                        <?= t('acategories_disable_title') ?>
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="<?= t('acategories_close') ?>">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <p class="ulif_acat_confirm_text">
                                        <?= sprintf(t('acategories_disable_confirm'), $label_esc) ?>
                                    </p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="ulif_settings_btn ulif_settings_btn--ghost" data-dismiss="modal">
                                        <?= t('acategories_cancel') ?>
                                    </button>
                                    <?= anchor('del_r/' . $data_id, t('acategories_disable_confirm_btn'), ['class' => 'ulif_settings_btn ulif_settings_btn--danger']); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                    $disable_modals .= ob_get_clean();
                endforeach;
                ?>
            </div>
            <?= $disable_modals ?>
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

    function bindFileLabel(key, defaultText) {
        var fileInput = document.querySelector('[data-ulif-acat-file="' + key + '"]');
        var fileLabel = document.querySelector('[data-ulif-acat-file-label="' + key + '"] span');
        if (!fileInput || !fileLabel) {
            return;
        }
        fileInput.addEventListener('change', function () {
            var file = (fileInput.files && fileInput.files[0]) ? fileInput.files[0] : null;
            fileLabel.textContent = file ? file.name : defaultText;

            if (key === 'edit' && file && window.FileReader) {
                var previewImg = document.querySelector('[data-ulif-edit-preview-img]');
                var previewWrap = document.querySelector('[data-ulif-edit-preview-wrap]');
                var reader = new FileReader();
                reader.onload = function (e) {
                    if (previewImg) {
                        previewImg.src = e.target.result;
                    }
                    if (previewWrap) {
                        previewWrap.classList.remove('is-hidden');
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }

    bindFileLabel('add', <?= json_encode(t('acategories_choose_image')) ?>);
    bindFileLabel('edit', <?= json_encode(t('acategories_replace_image')) ?>);

    var editButtons = document.querySelectorAll('[data-ulif-edit-cat]');
    Array.prototype.forEach.call(editButtons, function (btn) {
        btn.addEventListener('click', function () {
            var idField = document.getElementById('edit_data_id');
            var labelField = document.getElementById('edit_libelle_cat');
            var descField = document.getElementById('edit_description_cat');
            var previewImg = document.querySelector('[data-ulif-edit-preview-img]');
            var previewWrap = document.querySelector('[data-ulif-edit-preview-wrap]');
            var fileInput = document.querySelector('[data-ulif-acat-file="edit"]');
            var fileLabel = document.querySelector('[data-ulif-acat-file-label="edit"] span');

            if (idField) idField.value = btn.getAttribute('data-id') || '';
            if (labelField) labelField.value = btn.getAttribute('data-label') || '';
            if (descField) descField.value = btn.getAttribute('data-desc') || '';

            var img = btn.getAttribute('data-img') || '';
            if (previewImg && previewWrap) {
                if (img) {
                    previewImg.src = img;
                    previewImg.alt = btn.getAttribute('data-label') || '';
                    previewWrap.classList.remove('is-hidden');
                } else {
                    previewImg.src = '';
                    previewWrap.classList.add('is-hidden');
                }
            }

            if (fileInput) fileInput.value = '';
            if (fileLabel) fileLabel.textContent = <?= json_encode(t('acategories_replace_image')) ?>;
        });
    });
})();
</script>
