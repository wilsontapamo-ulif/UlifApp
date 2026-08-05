<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$cit_form_mode = (!empty($cit_form_mode) && $cit_form_mode === 'create') ? 'create' : 'update';
$is_create = ($cit_form_mode === 'create');
$has_cit = (!$is_create && is_object($partner));

$date_c = ($has_cit && !empty($partner->date_c)) ? (string) $partner->date_c : '';
$img = ($has_cit && !empty($partner->img_c)) ? (string) $partner->img_c : '';
$id_citation = ($has_cit && !empty($partner->id_citation)) ? (string) $partner->id_citation : '';

$form_action = $is_create
    ? base_url('a/add_citation')
    : base_url('a/citation_update/update_citation');

$page_badge = $is_create ? t('acitation_create_badge') : t('acitation_update_badge');
$page_title = $is_create ? t('acitation_create_title') : t('acitation_update_title');
$page_subtitle = $is_create ? t('acitation_create_subtitle') : t('acitation_update_subtitle');
$form_kicker = $is_create ? t('acitation_create_kicker') : t('acitation_update_kicker');
$form_heading = $is_create ? t('acitation_modal_add_title') : t('acitation_update_form_title');
$form_hint = $is_create ? t('acitation_create_hint') : t('acitation_update_hint');
$submit_label = $is_create ? t('acitation_submit_add') : t('acitation_submit_update');
$image_label = $is_create ? t('acitation_choose_image') : t('acitation_replace_image');
?>
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/settings.css' ?>?v=20260731j">
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/admin-categories.css' ?>?v=20260805b">
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/admin-citations.css' ?>?v=20260731a">

<div class="col-12 col-md-10 offset-md-2 ulif_settings_col">
    <div class="content_userspace w-100 h-100 ulif_settings_shell" id="admin-citation-form">

        <?php if (!empty($flash_message)): ?>
        <div class="ulif_settings_flash" role="status">
            <i class="fa fa-check-circle" aria-hidden="true"></i>
            <?= htmlspecialchars($flash_message, ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php endif; ?>

        <section class="ulif_settings_page ulif_acat_page ulif_acit_page ulif_acat_form_page" data-ulif-settings data-aos-ready>
            <div class="ulif_settings_page__grid" aria-hidden="true"></div>

            <header class="ulif_settings_hero ulif_settings_reveal" style="--ulif-settings-delay: 0ms;">
                <div class="ulif_settings_hero__copy">
                    <a class="ulif_acat_back" href="<?= base_url('a/acitation') ?>">
                        <i class="fa fa-arrow-left" aria-hidden="true"></i>
                        <span><?= t('acitation_back_list') ?></span>
                    </a>
                    <span class="ulif_settings_hero__badge">
                        <span class="ulif_settings_hero__badge_dot" aria-hidden="true"></span>
                        <?= htmlspecialchars($page_badge, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <h1 class="ulif_settings_hero__title"><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></h1>
                    <p class="ulif_settings_hero__text"><?= htmlspecialchars($page_subtitle, ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <div class="ulif_settings_hero__monogram" aria-hidden="true">
                    <span><?= $is_create ? '+' : 'É' ?></span>
                    <small><?= $is_create ? 'New' : 'Edit' ?></small>
                </div>
            </header>

            <article class="ulif_settings_card ulif_acat_form_card ulif_settings_reveal" style="--ulif-settings-delay: 80ms;">
                <div class="ulif_settings_card__head">
                    <div class="ulif_settings_card__icon" aria-hidden="true">
                        <i class="fa <?= $is_create ? 'fa-plus' : 'fa-edit' ?>"></i>
                    </div>
                    <div>
                        <span class="ulif_settings_kicker"><?= htmlspecialchars($form_kicker, ENT_QUOTES, 'UTF-8') ?></span>
                        <h2><?= htmlspecialchars($form_heading, ENT_QUOTES, 'UTF-8') ?></h2>
                        <p><?= htmlspecialchars($form_hint, ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                </div>

                <form enctype="multipart/form-data" id="<?= $is_create ? 'fcitation_page' : 'ucitation' ?>"
                    action="<?= htmlspecialchars($form_action, ENT_QUOTES, 'UTF-8') ?>" method="post"
                    class="ulif_settings_form ulif_acat_form">

                    <?php if (!$is_create): ?>
                    <input name="id_citation" type="hidden" value="<?= htmlspecialchars($id_citation, ENT_QUOTES, 'UTF-8') ?>">
                    <?php endif; ?>

                    <div class="ulif_acat_field">
                        <label for="page_date_c"><?= t('acitation_label_date') ?></label>
                        <input name="date_c" type="date" class="ulif_settings_input" id="page_date_c"
                            value="<?= htmlspecialchars($date_c, ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="ulif_acat_field">
                        <label for="page_img_c"><?= t('acitation_label_image') ?></label>

                        <?php if ($img !== ''): ?>
                        <div class="ulif_acat_preview ulif_acit_preview">
                            <img src="<?= htmlspecialchars($img, ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= t('acitation_img_alt') ?>"
                                data-ulif-acit-preview-img>
                        </div>
                        <?php else: ?>
                        <div class="ulif_acat_preview ulif_acit_preview ulif_acat_preview--empty is-hidden" data-ulif-acit-preview-wrap>
                            <img src="" alt="" data-ulif-acit-preview-img>
                        </div>
                        <?php endif; ?>

                        <div class="ulif_acat_file">
                            <input name="image" type="file" id="page_img_c" accept="image/*" data-ulif-acit-file
                                <?= $is_create ? 'required' : '' ?>>
                            <span class="ulif_acat_file__label" data-ulif-acit-file-label>
                                <i class="fa fa-image" aria-hidden="true"></i>
                                <span><?= htmlspecialchars($image_label, ENT_QUOTES, 'UTF-8') ?></span>
                            </span>
                        </div>
                    </div>

                    <input type="hidden" name="web" value="1">

                    <div class="ulif_acat_form__actions">
                        <a class="ulif_settings_btn ulif_settings_btn--ghost" href="<?= base_url('a/acitation') ?>">
                            <?= t('acitation_cancel') ?>
                        </a>
                        <button type="submit" class="ulif_settings_btn ulif_settings_btn--primary">
                            <i class="fa fa-check" aria-hidden="true"></i>
                            <span><?= htmlspecialchars($submit_label, ENT_QUOTES, 'UTF-8') ?></span>
                        </button>
                    </div>
                </form>
            </article>
        </section>
    </div>
</div>

<script>
(function () {
    var page = document.querySelector('[data-ulif-settings]');
    if (page) {
        page.classList.add('is-ready');
    }

    var fileInput = document.querySelector('[data-ulif-acit-file]');
    var fileLabel = document.querySelector('[data-ulif-acit-file-label] span');
    var previewImg = document.querySelector('[data-ulif-acit-preview-img]');
    var previewWrap = document.querySelector('[data-ulif-acit-preview-wrap]');
    var defaultLabel = <?= json_encode($image_label) ?>;

    if (fileInput && fileLabel) {
        fileInput.addEventListener('change', function () {
            var file = (fileInput.files && fileInput.files[0]) ? fileInput.files[0] : null;
            fileLabel.textContent = file ? file.name : defaultLabel;

            if (!file || !previewImg || !window.FileReader) {
                return;
            }

            var reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
                previewImg.alt = file.name;
                if (previewWrap) {
                    previewWrap.classList.remove('is-hidden');
                }
            };
            reader.readAsDataURL(file);
        });
    }
})();
</script>
