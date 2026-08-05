<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$testi_form_mode = (!empty($testi_form_mode) && $testi_form_mode === 'create') ? 'create' : 'update';
$is_create = ($testi_form_mode === 'create');
$has_testi = (!$is_create && is_object($testi));

$label = ($has_testi && !empty($testi->libelle)) ? (string) $testi->libelle : '';
$desc = ($has_testi && isset($testi->description)) ? (string) $testi->description : '';
$author = ($has_testi && !empty($testi->nom_auteur)) ? (string) $testi->nom_auteur : '';
$job = ($has_testi && !empty($testi->profession_auteur)) ? (string) $testi->profession_auteur : '';
$img = ($has_testi && !empty($testi->img_auteur)) ? (string) $testi->img_auteur : '';
$id_t = ($has_testi && !empty($testi->id_t)) ? (string) $testi->id_t : '';

$form_action = $is_create
    ? site_url('a/add_testi')
    : site_url('a/testi_update/update_testi');

$page_badge = $is_create ? t('atesti_create_badge') : t('atesti_update_badge');
$page_title = $is_create ? t('atesti_create_title') : t('atesti_update_title');
$page_subtitle = $is_create ? t('atesti_create_subtitle') : t('atesti_update_subtitle');
$form_kicker = $is_create ? t('atesti_create_kicker') : t('atesti_update_kicker');
$form_heading = $is_create ? t('atesti_modal_add_title') : t('atesti_update_form_title');
$form_hint = $is_create ? t('atesti_create_hint') : t('atesti_update_hint');
$submit_label = $is_create ? t('atesti_submit_add') : t('atesti_submit_update');
$image_label = $is_create ? t('atesti_choose_image') : t('atesti_replace_image');
?>
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/settings.css' ?>?v=20260805a">
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/admin-categories.css' ?>?v=20260805a">
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/admin-testi.css' ?>?v=20260805a">

<div class="col-12 col-md-10 offset-md-2 ulif_settings_col">
    <div class="content_userspace w-100 h-100 ulif_settings_shell" id="admin-testi-form">

        <?php if (!empty($flash_message)): ?>
        <div class="ulif_settings_flash" role="status">
            <i class="fa fa-check-circle" aria-hidden="true"></i>
            <?= htmlspecialchars($flash_message, ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php endif; ?>

        <section class="ulif_settings_page ulif_acat_page ulif_atesti_page ulif_acat_form_page" data-ulif-settings data-aos-ready>
            <div class="ulif_settings_page__grid" aria-hidden="true"></div>

            <header class="ulif_settings_hero ulif_settings_reveal" style="--ulif-settings-delay: 0ms;">
                <div class="ulif_settings_hero__copy">
                    <a class="ulif_acat_back" href="<?= site_url('a/atesti') ?>">
                        <i class="fa fa-arrow-left" aria-hidden="true"></i>
                        <span><?= t('atesti_back_list') ?></span>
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

                <form enctype="multipart/form-data" id="<?= $is_create ? 'ftesti_page' : 'utesti' ?>"
                    action="<?= htmlspecialchars($form_action, ENT_QUOTES, 'UTF-8') ?>" method="post"
                    class="ulif_settings_form ulif_acat_form">

                    <?php if (!$is_create): ?>
                    <input name="id_t" type="hidden" value="<?= htmlspecialchars($id_t, ENT_QUOTES, 'UTF-8') ?>">
                    <?php endif; ?>

                    <div class="ulif_acat_field">
                        <label for="page_libelle"><?= t('atesti_label_name') ?></label>
                        <input name="libelle" type="text" class="ulif_settings_input" id="page_libelle"
                            placeholder="<?= t('atesti_placeholder_name') ?>"
                            value="<?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="ulif_acat_field">
                        <label for="page_description"><?= t('atesti_label_desc') ?></label>
                        <textarea rows="6" class="ulif_settings_input" name="description" id="page_description"
                            placeholder="<?= t('atesti_placeholder_desc') ?>" required><?= htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>

                    <div class="ulif_acat_field">
                        <label for="page_nom_auteur"><?= t('atesti_label_author') ?></label>
                        <input name="nom_auteur" type="text" class="ulif_settings_input" id="page_nom_auteur"
                            placeholder="<?= t('atesti_placeholder_author') ?>"
                            value="<?= htmlspecialchars($author, ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="ulif_acat_field">
                        <label for="page_profession_auteur"><?= t('atesti_label_job') ?></label>
                        <input name="profession_auteur" type="text" class="ulif_settings_input" id="page_profession_auteur"
                            placeholder="<?= t('atesti_placeholder_job') ?>"
                            value="<?= htmlspecialchars($job, ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="ulif_acat_field">
                        <label for="page_img_auteur"><?= t('atesti_label_image') ?></label>

                        <?php if ($img !== ''): ?>
                        <div class="ulif_acat_preview ulif_atesti_preview ulif_atesti_preview--avatar">
                            <img src="<?= htmlspecialchars($img, ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($author !== '' ? $author : $label, ENT_QUOTES, 'UTF-8') ?>"
                                data-ulif-atesti-preview-img>
                        </div>
                        <?php else: ?>
                        <div class="ulif_acat_preview ulif_atesti_preview ulif_atesti_preview--avatar ulif_acat_preview--empty is-hidden" data-ulif-atesti-preview-wrap>
                            <img src="" alt="" data-ulif-atesti-preview-img>
                        </div>
                        <?php endif; ?>

                        <div class="ulif_acat_file">
                            <input name="image" type="file" id="page_img_auteur" accept="image/*" data-ulif-atesti-file>
                            <span class="ulif_acat_file__label" data-ulif-atesti-file-label>
                                <i class="fa fa-image" aria-hidden="true"></i>
                                <span><?= htmlspecialchars($image_label, ENT_QUOTES, 'UTF-8') ?></span>
                            </span>
                        </div>
                    </div>

                    <input type="hidden" name="web" value="1">

                    <div class="ulif_acat_form__actions">
                        <a class="ulif_settings_btn ulif_settings_btn--ghost" href="<?= site_url('a/atesti') ?>">
                            <?= t('atesti_cancel') ?>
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

    var fileInput = document.querySelector('[data-ulif-atesti-file]');
    var fileLabel = document.querySelector('[data-ulif-atesti-file-label] span');
    var previewImg = document.querySelector('[data-ulif-atesti-preview-img]');
    var previewWrap = document.querySelector('[data-ulif-atesti-preview-wrap]');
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
