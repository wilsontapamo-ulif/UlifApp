<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$citations_list = (!empty($partners) && is_array($partners)) ? $partners : [];
$citations_count = count($citations_list);
$citation_create_url = base_url('a/citation_create');
$add_action = base_url('a/add_citation');
?>
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/settings.css' ?>?v=20260731j">
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/admin-categories.css' ?>?v=20260731c">
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/admin-citations.css' ?>?v=20260731a">

<div class="col-12 col-md-10 offset-md-2 ulif_settings_col">
    <div class="content_userspace w-100 h-100 ulif_settings_shell" id="admin-citations">

        <?php if (!empty($flash_message)): ?>
        <div class="ulif_settings_flash" role="status">
            <i class="fa fa-check-circle" aria-hidden="true"></i>
            <?= htmlspecialchars($flash_message, ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php endif; ?>

        <section class="ulif_settings_page ulif_acat_page ulif_acit_page" data-ulif-settings data-aos-ready>
            <div class="ulif_settings_page__grid" aria-hidden="true"></div>

            <header class="ulif_settings_hero ulif_settings_reveal" style="--ulif-settings-delay: 0ms;">
                <div class="ulif_settings_hero__copy">
                    <span class="ulif_settings_hero__badge">
                        <span class="ulif_settings_hero__badge_dot" aria-hidden="true"></span>
                        <?= t('acitation_page_badge') ?>
                    </span>
                    <h1 class="ulif_settings_hero__title">
                        <?= t('acitation_page_title') ?>
                    </h1>
                    <p class="ulif_settings_hero__text"><?= t('acitation_page_subtitle') ?></p>
                </div>
                <div class="ulif_settings_hero__monogram" aria-hidden="true">
                    <span>Q</span>
                    <small>Cite</small>
                </div>
            </header>

            <div class="ulif_acat_toolbar ulif_settings_reveal" style="--ulif-settings-delay: 60ms;">
                <div class="ulif_acat_toolbar__meta">
                    <span class="ulif_acat_toolbar__count" aria-hidden="true"><?= (int) $citations_count ?></span>
                    <div class="ulif_acat_toolbar__copy">
                        <strong><?= t('acitation_toolbar_title') ?></strong>
                        <small><?= sprintf(t('acitation_toolbar_hint'), (int) $citations_count) ?></small>
                    </div>
                </div>
                <button type="button" class="ulif_settings_btn ulif_settings_btn--primary ulif_acat_desktop_only" data-toggle="modal" data-target="#modal_add_citation">
                    <i class="fa fa-plus" aria-hidden="true"></i>
                    <span><?= t('acitation_add_btn') ?></span>
                </button>
                <a class="ulif_settings_btn ulif_settings_btn--primary ulif_acat_mobile_only" href="<?= htmlspecialchars($citation_create_url, ENT_QUOTES, 'UTF-8') ?>">
                    <i class="fa fa-plus" aria-hidden="true"></i>
                    <span><?= t('acitation_add_btn') ?></span>
                </a>
            </div>

            <!-- Modal ajout (desktop) -->
            <div class="modal fade ulif-acat-modal" id="modal_add_citation" tabindex="-1" role="dialog" aria-labelledby="modal_add_citation_title" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content ulif_acat_modal">
                        <form enctype="multipart/form-data" id="fcitation" action="<?= htmlspecialchars($add_action, ENT_QUOTES, 'UTF-8') ?>" method="post">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modal_add_citation_title">
                                    <i class="fa fa-quote-left" aria-hidden="true"></i>
                                    <?= t('acitation_modal_add_title') ?>
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="<?= t('acitation_close') ?>">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="ulif_acat_field">
                                    <label for="add_date_c"><?= t('acitation_label_date') ?></label>
                                    <input name="date_c" type="date" class="ulif_settings_input" id="add_date_c" required>
                                </div>
                                <div class="ulif_acat_field">
                                    <label for="add_img_c"><?= t('acitation_label_image') ?></label>
                                    <div class="ulif_acat_file">
                                        <input name="image" type="file" id="add_img_c" accept="image/*" data-ulif-acit-file="add">
                                        <span class="ulif_acat_file__label" data-ulif-acit-file-label="add">
                                            <i class="fa fa-image" aria-hidden="true"></i>
                                            <span><?= t('acitation_choose_image') ?></span>
                                        </span>
                                    </div>
                                </div>
                                <input type="hidden" name="web" value="1">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="ulif_settings_btn ulif_settings_btn--ghost" data-dismiss="modal">
                                    <?= t('acitation_cancel') ?>
                                </button>
                                <button type="submit" class="ulif_settings_btn ulif_settings_btn--primary">
                                    <i class="fa fa-check" aria-hidden="true"></i>
                                    <span><?= t('acitation_submit_add') ?></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <?php if ($citations_count === 0): ?>
            <div class="ulif_acat_empty ulif_settings_reveal" style="--ulif-settings-delay: 120ms;">
                <div>
                    <div class="ulif_acat_empty__icon" aria-hidden="true"><i class="fa fa-quote-left"></i></div>
                    <strong><?= t('acitation_empty_title') ?></strong>
                    <p><?= t('acitation_empty_text') ?></p>
                    <button type="button" class="ulif_settings_btn ulif_settings_btn--primary ulif_acat_desktop_only" data-toggle="modal" data-target="#modal_add_citation">
                        <i class="fa fa-plus" aria-hidden="true"></i>
                        <span><?= t('acitation_add_btn') ?></span>
                    </button>
                    <a class="ulif_settings_btn ulif_settings_btn--primary ulif_acat_mobile_only" href="<?= htmlspecialchars($citation_create_url, ENT_QUOTES, 'UTF-8') ?>">
                        <i class="fa fa-plus" aria-hidden="true"></i>
                        <span><?= t('acitation_add_btn') ?></span>
                    </a>
                </div>
            </div>
            <?php else: ?>
            <div class="ulif_acat_grid ulif_acit_grid">
                <?php
                $i = 0;
                $delete_modals = '';
                foreach ($citations_list as $rubrique):
                    $i++;
                    $modal_id = 'preview_ci_' . $i;
                    $id_citation = isset($rubrique->id_citation) ? (string) $rubrique->id_citation : '';
                    $date_c = isset($rubrique->date_c) ? (string) $rubrique->date_c : '';
                    $img = !empty($rubrique->img_c) ? (string) $rubrique->img_c : '';
                    $delay = min(80 + ($i * 40), 360);
                    $modal_id_esc = htmlspecialchars($modal_id, ENT_QUOTES, 'UTF-8');
                    $edit_url = base_url('a/citation_update/' . rawurlencode($id_citation));
                    $date_display = $date_c;
                    if ($date_c !== '' && preg_match('/^\d{4}-\d{2}-\d{2}/', $date_c)) {
                        $ts = strtotime($date_c);
                        if ($ts) {
                            $date_display = date('d/m/Y', $ts);
                        }
                    }
                    $date_esc = htmlspecialchars($date_display, ENT_QUOTES, 'UTF-8');
                ?>
                    <article class="ulif_acat_card ulif_acit_card ulif_settings_reveal" style="--ulif-settings-delay: <?= (int) $delay ?>ms;">
                        <div class="ulif_acat_card__media ulif_acit_card__media">
                            <span class="ulif_acat_card__index">#<?= (int) $i ?></span>
                            <?php if ($img !== ''): ?>
                            <img src="<?= htmlspecialchars($img, ENT_QUOTES, 'UTF-8') ?>" alt="<?= t('acitation_img_alt') ?>" loading="lazy">
                            <?php endif; ?>
                        </div>
                        <div class="ulif_acat_card__body">
                            <h2 class="ulif_acat_card__title"><?= $date_esc ?></h2>
                            <p class="ulif_acat_card__desc"><?= t('acitation_card_hint') ?></p>
                            <div class="ulif_acat_card__actions">
                                <a class="ulif_acat_action" href="<?= htmlspecialchars($edit_url, ENT_QUOTES, 'UTF-8') ?>">
                                    <i class="fa fa-edit" aria-hidden="true"></i>
                                    <span><?= t('acitation_edit') ?></span>
                                </a>
                                <a href="#" class="ulif_acat_action ulif_acat_action--danger" data-toggle="modal" data-target="#<?= $modal_id_esc ?>">
                                    <i class="fa fa-trash" aria-hidden="true"></i>
                                    <span><?= t('acitation_delete') ?></span>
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
                                        <?= t('acitation_delete_title') ?>
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="<?= t('acitation_close') ?>">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <p class="ulif_acat_confirm_text">
                                        <?= sprintf(t('acitation_delete_confirm'), $date_esc) ?>
                                    </p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="ulif_settings_btn ulif_settings_btn--ghost" data-dismiss="modal">
                                        <?= t('acitation_cancel') ?>
                                    </button>
                                    <?= anchor('del_ci/' . $id_citation, t('acitation_delete_confirm_btn'), ['class' => 'ulif_settings_btn ulif_settings_btn--danger']); ?>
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

    var fileInput = document.querySelector('[data-ulif-acit-file="add"]');
    var fileLabel = document.querySelector('[data-ulif-acit-file-label="add"] span');
    var defaultText = <?= json_encode(t('acitation_choose_image')) ?>;
    if (fileInput && fileLabel) {
        fileInput.addEventListener('change', function () {
            var file = (fileInput.files && fileInput.files[0]) ? fileInput.files[0] : null;
            fileLabel.textContent = file ? file.name : defaultText;
        });
    }
})();
</script>
