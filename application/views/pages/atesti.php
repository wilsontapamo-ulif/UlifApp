<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$testis_list = (!empty($testis) && is_array($testis)) ? $testis : [];
$testis_count = count($testis_list);
$testi_create_url = site_url('a/testi_create');
$add_action = site_url('a/add_testi');
?>
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/settings.css' ?>?v=20260805a">
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/admin-categories.css' ?>?v=20260805b">
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/admin-testi.css' ?>?v=20260805a">

<div class="col-12 col-md-10 offset-md-2 ulif_settings_col">
    <div class="content_userspace w-100 h-100 ulif_settings_shell" id="admin-testimonials">

        <?php if (!empty($flash_message)): ?>
        <div class="ulif_settings_flash" role="status">
            <i class="fa fa-check-circle" aria-hidden="true"></i>
            <?= htmlspecialchars($flash_message, ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php endif; ?>

        <section class="ulif_settings_page ulif_acat_page ulif_atesti_page" data-ulif-settings data-aos-ready>
            <div class="ulif_settings_page__grid" aria-hidden="true"></div>

            <header class="ulif_settings_hero ulif_settings_reveal" style="--ulif-settings-delay: 0ms;">
                <div class="ulif_settings_hero__copy">
                    <span class="ulif_settings_hero__badge">
                        <span class="ulif_settings_hero__badge_dot" aria-hidden="true"></span>
                        <?= t('atesti_page_badge') ?>
                    </span>
                    <h1 class="ulif_settings_hero__title">
                        <?= t('atesti_page_title') ?>
                    </h1>
                    <p class="ulif_settings_hero__text"><?= t('atesti_page_subtitle') ?></p>
                </div>
                <div class="ulif_settings_hero__monogram" aria-hidden="true">
                    <span>T</span>
                    <small>Testi</small>
                </div>
            </header>

            <div class="ulif_acat_toolbar ulif_settings_reveal" style="--ulif-settings-delay: 60ms;">
                <div class="ulif_acat_toolbar__meta">
                    <span class="ulif_acat_toolbar__count" aria-hidden="true"><?= (int) $testis_count ?></span>
                    <div class="ulif_acat_toolbar__copy">
                        <strong><?= t('atesti_toolbar_title') ?></strong>
                        <small><?= sprintf(t('atesti_toolbar_hint'), (int) $testis_count) ?></small>
                    </div>
                </div>
                <button type="button" class="ulif_settings_btn ulif_settings_btn--primary ulif_acat_desktop_only" data-toggle="modal" data-target="#modal_add_testi">
                    <i class="fa fa-plus" aria-hidden="true"></i>
                    <span><?= t('atesti_add_btn') ?></span>
                </button>
                <a class="ulif_settings_btn ulif_settings_btn--primary ulif_acat_mobile_only" href="<?= htmlspecialchars($testi_create_url, ENT_QUOTES, 'UTF-8') ?>">
                    <i class="fa fa-plus" aria-hidden="true"></i>
                    <span><?= t('atesti_add_btn') ?></span>
                </a>
            </div>

            <!-- Modal ajout (desktop) -->
            <div class="modal fade ulif-acat-modal" id="modal_add_testi" tabindex="-1" role="dialog" aria-labelledby="modal_add_testi_title" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content ulif_acat_modal">
                        <form enctype="multipart/form-data" id="ftesti" action="<?= htmlspecialchars($add_action, ENT_QUOTES, 'UTF-8') ?>" method="post">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modal_add_testi_title">
                                    <i class="fa fa-quote-left" aria-hidden="true"></i>
                                    <?= t('atesti_modal_add_title') ?>
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="<?= t('atesti_close') ?>">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="ulif_acat_field">
                                    <label for="add_libelle"><?= t('atesti_label_name') ?></label>
                                    <input name="libelle" type="text" class="ulif_settings_input" id="add_libelle"
                                        placeholder="<?= t('atesti_placeholder_name') ?>" required>
                                </div>
                                <div class="ulif_acat_field">
                                    <label for="add_description"><?= t('atesti_label_desc') ?></label>
                                    <textarea rows="2" class="ulif_settings_input" name="description" id="add_description"
                                        placeholder="<?= t('atesti_placeholder_desc') ?>" required></textarea>
                                </div>
                                <div class="ulif_acat_field_row">
                                    <div class="ulif_acat_field">
                                        <label for="add_nom_auteur"><?= t('atesti_label_author') ?></label>
                                        <input name="nom_auteur" type="text" class="ulif_settings_input" id="add_nom_auteur"
                                            placeholder="<?= t('atesti_placeholder_author') ?>" required>
                                    </div>
                                    <div class="ulif_acat_field">
                                        <label for="add_profession_auteur"><?= t('atesti_label_job') ?></label>
                                        <input name="profession_auteur" type="text" class="ulif_settings_input" id="add_profession_auteur"
                                            placeholder="<?= t('atesti_placeholder_job') ?>" required>
                                    </div>
                                </div>
                                <div class="ulif_acat_field">
                                    <label for="add_img_auteur"><?= t('atesti_label_image') ?></label>
                                    <div class="ulif_acat_file">
                                        <input name="image" type="file" id="add_img_auteur" accept="image/*" data-ulif-atesti-file="add">
                                        <span class="ulif_acat_file__label" data-ulif-atesti-file-label="add">
                                            <i class="fa fa-image" aria-hidden="true"></i>
                                            <span><?= t('atesti_choose_image') ?></span>
                                        </span>
                                    </div>
                                </div>
                                <input type="hidden" name="web" value="1">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="ulif_settings_btn ulif_settings_btn--ghost" data-dismiss="modal">
                                    <?= t('atesti_cancel') ?>
                                </button>
                                <button type="submit" class="ulif_settings_btn ulif_settings_btn--primary">
                                    <i class="fa fa-check" aria-hidden="true"></i>
                                    <span><?= t('atesti_submit_add') ?></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <?php if ($testis_count === 0): ?>
            <div class="ulif_acat_empty ulif_settings_reveal" style="--ulif-settings-delay: 120ms;">
                <div>
                    <div class="ulif_acat_empty__icon" aria-hidden="true"><i class="fa fa-quote-left"></i></div>
                    <strong><?= t('atesti_empty_title') ?></strong>
                    <p><?= t('atesti_empty_text') ?></p>
                    <button type="button" class="ulif_settings_btn ulif_settings_btn--primary ulif_acat_desktop_only" data-toggle="modal" data-target="#modal_add_testi">
                        <i class="fa fa-plus" aria-hidden="true"></i>
                        <span><?= t('atesti_add_btn') ?></span>
                    </button>
                    <a class="ulif_settings_btn ulif_settings_btn--primary ulif_acat_mobile_only" href="<?= htmlspecialchars($testi_create_url, ENT_QUOTES, 'UTF-8') ?>">
                        <i class="fa fa-plus" aria-hidden="true"></i>
                        <span><?= t('atesti_add_btn') ?></span>
                    </a>
                </div>
            </div>
            <?php else: ?>
            <div class="ulif_acat_grid ulif_atesti_grid">
                <?php
                $i = 0;
                $delete_modals = '';
                foreach ($testis_list as $rubrique):
                    $i++;
                    $modal_id = 'preview_testi_' . $i;
                    $id_t = isset($rubrique->id_t) ? (string) $rubrique->id_t : '';
                    $label = isset($rubrique->libelle) ? (string) $rubrique->libelle : '';
                    $desc_raw = isset($rubrique->description) ? (string) $rubrique->description : '';
                    $desc_plain = trim(preg_replace('/\s+/', ' ', strip_tags($desc_raw)));
                    if (function_exists('mb_substr')) {
                        $desc_short = mb_strlen($desc_plain) > 120 ? mb_substr($desc_plain, 0, 120) . '…' : $desc_plain;
                    } else {
                        $desc_short = strlen($desc_plain) > 120 ? substr($desc_plain, 0, 120) . '…' : $desc_plain;
                    }
                    $author = isset($rubrique->nom_auteur) ? (string) $rubrique->nom_auteur : '';
                    $job = isset($rubrique->profession_auteur) ? (string) $rubrique->profession_auteur : '';
                    $img = !empty($rubrique->img_auteur) ? (string) $rubrique->img_auteur : '';
                    $date_t = isset($rubrique->date_t) ? (string) $rubrique->date_t : '';
                    $date_display = $date_t;
                    if ($date_t !== '') {
                        $ts = strtotime($date_t);
                        if ($ts) {
                            $date_display = date('d/m/Y', $ts);
                        }
                    }
                    $delay = min(80 + ($i * 40), 360);
                    $label_esc = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
                    $author_esc = htmlspecialchars($author, ENT_QUOTES, 'UTF-8');
                    $job_esc = htmlspecialchars($job, ENT_QUOTES, 'UTF-8');
                    $modal_id_esc = htmlspecialchars($modal_id, ENT_QUOTES, 'UTF-8');
                    $edit_url = site_url('a/testi_update/' . rawurlencode($id_t));
                    $initial = $author !== '' ? strtoupper(function_exists('mb_substr') ? mb_substr($author, 0, 1) : substr($author, 0, 1)) : 'T';
                ?>
                    <article class="ulif_acat_card ulif_atesti_card ulif_settings_reveal" style="--ulif-settings-delay: <?= (int) $delay ?>ms;">
                        <div class="ulif_atesti_card__top">
                            <span class="ulif_acat_card__index">#<?= (int) $i ?></span>
                            <div class="ulif_atesti_card__avatar" aria-hidden="true">
                                <?php if ($img !== ''): ?>
                                <img src="<?= htmlspecialchars($img, ENT_QUOTES, 'UTF-8') ?>" alt="<?= $author_esc !== '' ? $author_esc : $label_esc ?>" loading="lazy">
                                <?php else: ?>
                                <span class="ulif_atesti_card__initial"><?= htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="ulif_atesti_card__quote" aria-hidden="true"><i class="fa fa-quote-left"></i></div>
                        </div>
                        <div class="ulif_acat_card__body">
                            <h2 class="ulif_acat_card__title"><?= $label_esc ?></h2>
                            <p class="ulif_acat_card__desc"><?= htmlspecialchars($desc_short !== '' ? $desc_short : t('atesti_no_desc'), ENT_QUOTES, 'UTF-8') ?></p>
                            <div class="ulif_atesti_card__meta">
                                <strong><?= $author_esc !== '' ? $author_esc : t('atesti_unknown_author') ?></strong>
                                <?php if ($job_esc !== ''): ?>
                                <span><?= $job_esc ?></span>
                                <?php endif; ?>
                                <?php if ($date_display !== ''): ?>
                                <small><?= htmlspecialchars($date_display, ENT_QUOTES, 'UTF-8') ?></small>
                                <?php endif; ?>
                            </div>
                            <div class="ulif_acat_card__actions">
                                <a class="ulif_acat_action" href="<?= htmlspecialchars($edit_url, ENT_QUOTES, 'UTF-8') ?>">
                                    <i class="fa fa-edit" aria-hidden="true"></i>
                                    <span><?= t('atesti_edit') ?></span>
                                </a>
                                <a href="#" class="ulif_acat_action ulif_acat_action--danger" data-toggle="modal" data-target="#<?= $modal_id_esc ?>">
                                    <i class="fa fa-trash" aria-hidden="true"></i>
                                    <span><?= t('atesti_delete') ?></span>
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
                                        <i class="fa fa-trash" aria-hidden="true"></i>
                                        <?= t('atesti_delete_title') ?>
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="<?= t('atesti_close') ?>">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <p class="ulif_acat_confirm_text">
                                        <?= sprintf(t('atesti_delete_confirm'), $label_esc !== '' ? $label_esc : $author_esc) ?>
                                    </p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="ulif_settings_btn ulif_settings_btn--ghost" data-dismiss="modal">
                                        <?= t('atesti_cancel') ?>
                                    </button>
                                    <?= anchor('del_t/' . $id_t, t('atesti_delete_confirm_btn'), ['class' => 'ulif_settings_btn ulif_settings_btn--danger']); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                    $delete_modals .= ob_get_clean();
                endforeach;
                ?>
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

    var fileInput = document.querySelector('[data-ulif-atesti-file="add"]');
    var fileLabel = document.querySelector('[data-ulif-atesti-file-label="add"] span');
    var defaultText = <?= json_encode(t('atesti_choose_image')) ?>;
    if (fileInput && fileLabel) {
        fileInput.addEventListener('change', function () {
            var file = (fileInput.files && fileInput.files[0]) ? fileInput.files[0] : null;
            fileLabel.textContent = file ? file.name : defaultText;
        });
    }
})();
</script>
