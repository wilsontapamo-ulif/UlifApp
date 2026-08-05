<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$has_partner = is_object($partner);
$label = ($has_partner && !empty($partner->libelle)) ? (string) $partner->libelle : '';
$lien = ($has_partner && !empty($partner->lien)) ? (string) $partner->lien : '';
$img = ($has_partner && !empty($partner->img_p)) ? (string) $partner->img_p : '';
$id_partner = ($has_partner && !empty($partner->id_partner)) ? (string) $partner->id_partner : '';

$form_action = site_url('a/partner_update/update_partner');
?>
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/settings.css' ?>?v=20260805a">
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/admin-categories.css' ?>?v=20260805a">

<div class="col-12 col-md-10 offset-md-2 ulif_settings_col">
    <div class="content_userspace w-100 h-100 ulif_settings_shell" id="admin-partner-form">

        <?php if (!empty($flash_message)): ?>
        <div class="ulif_settings_flash" role="status">
            <i class="fa fa-check-circle" aria-hidden="true"></i>
            <?= htmlspecialchars($flash_message, ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php endif; ?>

        <section class="ulif_settings_page ulif_acat_page ulif_acat_form_page" data-ulif-settings data-aos-ready>
            <div class="ulif_settings_page__grid" aria-hidden="true"></div>

            <header class="ulif_settings_hero ulif_settings_reveal" style="--ulif-settings-delay: 0ms;">
                <div class="ulif_settings_hero__copy">
                    <a class="ulif_acat_back" href="<?= site_url('a/apartner') ?>">
                        <i class="fa fa-arrow-left" aria-hidden="true"></i>
                        <span><?= t('apartner_back_list') ?></span>
                    </a>
                    <span class="ulif_settings_hero__badge">
                        <span class="ulif_settings_hero__badge_dot" aria-hidden="true"></span>
                        <?= t('apartner_update_badge') ?>
                    </span>
                    <h1 class="ulif_settings_hero__title"><?= t('apartner_update_title') ?></h1>
                    <p class="ulif_settings_hero__text"><?= t('apartner_update_subtitle') ?></p>
                </div>
                <div class="ulif_settings_hero__monogram" aria-hidden="true">
                    <span>É</span>
                    <small>Edit</small>
                </div>
            </header>

            <article class="ulif_settings_card ulif_acat_form_card ulif_settings_reveal" style="--ulif-settings-delay: 80ms;">
                <div class="ulif_settings_card__head">
                    <div class="ulif_settings_card__icon" aria-hidden="true">
                        <i class="fa fa-edit"></i>
                    </div>
                    <div>
                        <span class="ulif_settings_kicker"><?= t('apartner_update_kicker') ?></span>
                        <h2><?= t('apartner_update_form_title') ?></h2>
                        <p><?= t('apartner_update_hint') ?></p>
                    </div>
                </div>

                <form enctype="multipart/form-data" id="upartner" action="<?= htmlspecialchars($form_action, ENT_QUOTES, 'UTF-8') ?>" method="post"
                    class="ulif_settings_form ulif_acat_form">

                    <input name="id_partner" type="hidden" value="<?= htmlspecialchars($id_partner, ENT_QUOTES, 'UTF-8') ?>">

                    <div class="ulif_acat_field">
                        <label for="page_partner_libelle"><?= t('apartner_label_name') ?></label>
                        <input name="libelle" type="text" class="ulif_settings_input" id="page_partner_libelle"
                            placeholder="<?= t('apartner_placeholder_name') ?>"
                            value="<?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="ulif_acat_field">
                        <label for="page_partner_lien"><?= t('apartner_label_link') ?></label>
                        <input name="lien" type="text" class="ulif_settings_input" id="page_partner_lien"
                            placeholder="<?= t('apartner_placeholder_link') ?>"
                            value="<?= htmlspecialchars($lien, ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="ulif_acat_field">
                        <label for="page_partner_image"><?= t('apartner_label_image') ?></label>

                        <?php if ($img !== ''): ?>
                        <div class="ulif_acat_preview">
                            <img src="<?= htmlspecialchars($img, ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>"
                                data-ulif-apartner-preview-img>
                        </div>
                        <?php else: ?>
                        <div class="ulif_acat_preview ulif_acat_preview--empty is-hidden" data-ulif-apartner-preview-wrap>
                            <img src="" alt="" data-ulif-apartner-preview-img>
                        </div>
                        <?php endif; ?>

                        <div class="ulif_acat_file">
                            <input name="image" type="file" id="page_partner_image" accept="image/*" data-ulif-apartner-file>
                            <span class="ulif_acat_file__label" data-ulif-apartner-file-label>
                                <i class="fa fa-image" aria-hidden="true"></i>
                                <span><?= t('apartner_replace_image') ?></span>
                            </span>
                        </div>
                    </div>

                    <input type="hidden" name="web" value="1">

                    <div class="ulif_acat_form__actions">
                        <a class="ulif_settings_btn ulif_settings_btn--ghost" href="<?= site_url('a/apartner') ?>">
                            <?= t('apartner_cancel') ?>
                        </a>
                        <button type="submit" class="ulif_settings_btn ulif_settings_btn--primary">
                            <i class="fa fa-check" aria-hidden="true"></i>
                            <span><?= t('apartner_submit_update') ?></span>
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

    var fileInput = document.querySelector('[data-ulif-apartner-file]');
    var fileLabel = document.querySelector('[data-ulif-apartner-file-label] span');
    var previewImg = document.querySelector('[data-ulif-apartner-preview-img]');
    var previewWrap = document.querySelector('[data-ulif-apartner-preview-wrap]');
    var defaultLabel = <?= json_encode(t('apartner_replace_image')) ?>;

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
