<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* $categories contient en réalité des évènements (data_id, img_cat_min, libelle_cat, description_cat). */
$events_list = (!empty($categories) && is_array($categories)) ? $categories : [];
$events_count = count($events_list);
$add_action = site_url('a/add_seminar');
?>
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/settings.css' ?>?v=20260805a">
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/admin-categories.css' ?>?v=20260805b">

<div class="col-12 col-md-10 offset-md-2 ulif_settings_col">
    <div class="content_userspace w-100 h-100 ulif_settings_shell" id="admin-seminars">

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
                        <?= t('aseminars_page_badge') ?>
                    </span>
                    <h1 class="ulif_settings_hero__title">
                        <?= t('aseminars_page_title') ?>
                    </h1>
                    <p class="ulif_settings_hero__text"><?= t('aseminars_page_subtitle') ?></p>
                </div>
                <div class="ulif_settings_hero__monogram" aria-hidden="true">
                    <span>E</span>
                    <small>Event</small>
                </div>
            </header>

            <div class="ulif_acat_toolbar ulif_settings_reveal" style="--ulif-settings-delay: 60ms;">
                <div class="ulif_acat_toolbar__meta">
                    <span class="ulif_acat_toolbar__count" aria-hidden="true"><?= (int) $events_count ?></span>
                    <div class="ulif_acat_toolbar__copy">
                        <strong><?= t('aseminars_toolbar_title') ?></strong>
                        <small><?= sprintf(t('aseminars_toolbar_hint'), (int) $events_count) ?></small>
                    </div>
                </div>
                <button type="button" class="ulif_settings_btn ulif_settings_btn--primary" data-toggle="modal" data-target="#modal_add_seminar">
                    <i class="fa fa-plus" aria-hidden="true"></i>
                    <span><?= t('aseminars_add_btn') ?></span>
                </button>
            </div>

            <!-- Modal ajout -->
            <div class="modal fade ulif-acat-modal" id="modal_add_seminar" tabindex="-1" role="dialog" aria-labelledby="modal_add_seminar_title" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content ulif_acat_modal">
                        <form enctype="multipart/form-data" id="fseminar" action="<?= htmlspecialchars($add_action, ENT_QUOTES, 'UTF-8') ?>" method="post">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modal_add_seminar_title">
                                    <i class="fa fa-calendar" aria-hidden="true"></i>
                                    <?= t('aseminars_modal_add_title') ?>
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="<?= t('aseminars_close') ?>">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="ulif_acat_field">
                                    <label for="add_libelle_cat"><?= t('aseminars_label_name') ?></label>
                                    <input name="libelle_cat" type="text" class="ulif_settings_input" id="add_libelle_cat"
                                        placeholder="<?= t('aseminars_placeholder_name') ?>" required>
                                </div>
                                <div class="ulif_acat_field">
                                    <label for="add_description_cat"><?= t('aseminars_label_desc') ?></label>
                                    <textarea rows="2" class="ulif_settings_input" name="description_cat" id="add_description_cat"
                                        placeholder="<?= t('aseminars_placeholder_desc') ?>"></textarea>
                                </div>
                                <div class="ulif_acat_field_row">
                                    <div class="ulif_acat_field">
                                        <label for="add_seminar_date"><?= t('aseminars_label_date') ?></label>
                                        <input name="date" type="date" class="ulif_settings_input" id="add_seminar_date">
                                    </div>
                                    <div class="ulif_acat_field">
                                        <label for="add_seminar_image"><?= t('aseminars_label_image') ?></label>
                                        <div class="ulif_acat_file">
                                            <input name="image" type="file" id="add_seminar_image" accept="image/*" data-ulif-aseminars-file="add">
                                            <span class="ulif_acat_file__label" data-ulif-aseminars-file-label="add">
                                                <i class="fa fa-image" aria-hidden="true"></i>
                                                <span><?= t('aseminars_choose_image') ?></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="web" value="1">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="ulif_settings_btn ulif_settings_btn--ghost" data-dismiss="modal">
                                    <?= t('aseminars_cancel') ?>
                                </button>
                                <button type="submit" class="ulif_settings_btn ulif_settings_btn--primary">
                                    <i class="fa fa-check" aria-hidden="true"></i>
                                    <span><?= t('aseminars_submit_add') ?></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <?php if ($events_count === 0): ?>
            <div class="ulif_acat_empty ulif_settings_reveal" style="--ulif-settings-delay: 120ms;">
                <div>
                    <div class="ulif_acat_empty__icon" aria-hidden="true"><i class="fa fa-calendar"></i></div>
                    <strong><?= t('aseminars_empty_title') ?></strong>
                    <p><?= t('aseminars_empty_text') ?></p>
                    <button type="button" class="ulif_settings_btn ulif_settings_btn--primary" data-toggle="modal" data-target="#modal_add_seminar">
                        <i class="fa fa-plus" aria-hidden="true"></i>
                        <span><?= t('aseminars_add_btn') ?></span>
                    </button>
                </div>
            </div>
            <?php else: ?>
            <div class="ulif_acat_grid">
                <?php
                $i = 0;
                $delete_modals = '';
                foreach ($events_list as $rubrique):
                    $i++;
                    $modal_id = 'preview_event_' . $i;
                    $data_id = isset($rubrique->data_id) ? (string) $rubrique->data_id : '';
                    $label = isset($rubrique->libelle_cat) ? (string) $rubrique->libelle_cat : '';
                    $desc_raw = isset($rubrique->description_cat) ? (string) $rubrique->description_cat : '';
                    $desc_plain = trim(preg_replace('/\s+/', ' ', strip_tags($desc_raw)));
                    if (function_exists('mb_substr')) {
                        $desc_short = mb_strlen($desc_plain) > 110 ? mb_substr($desc_plain, 0, 110) . '…' : $desc_plain;
                    } else {
                        $desc_short = strlen($desc_plain) > 110 ? substr($desc_plain, 0, 110) . '…' : $desc_plain;
                    }
                    $img = !empty($rubrique->img_cat_min) ? (string) $rubrique->img_cat_min : '';
                    $delay = min(80 + ($i * 40), 360);
                    $label_esc = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
                    $modal_id_esc = htmlspecialchars($modal_id, ENT_QUOTES, 'UTF-8');
                    $edit_url = site_url('a/ev_update/' . rawurlencode($data_id));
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
                            <p class="ulif_acat_card__desc"><?= htmlspecialchars($desc_short !== '' ? $desc_short : t('aseminars_no_desc'), ENT_QUOTES, 'UTF-8') ?></p>
                            <div class="ulif_acat_card__actions">
                                <a class="ulif_acat_action" href="<?= htmlspecialchars($edit_url, ENT_QUOTES, 'UTF-8') ?>">
                                    <i class="fa fa-edit" aria-hidden="true"></i>
                                    <span><?= t('aseminars_edit') ?></span>
                                </a>
                                <a href="#" class="ulif_acat_action ulif_acat_action--danger" data-toggle="modal" data-target="#<?= $modal_id_esc ?>">
                                    <i class="fa fa-trash" aria-hidden="true"></i>
                                    <span><?= t('aseminars_delete') ?></span>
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
                                        <?= t('aseminars_delete_title') ?>
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="<?= t('aseminars_close') ?>">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <p class="ulif_acat_confirm_text">
                                        <?= sprintf(t('aseminars_delete_confirm'), $label_esc) ?>
                                    </p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="ulif_settings_btn ulif_settings_btn--ghost" data-dismiss="modal">
                                        <?= t('aseminars_cancel') ?>
                                    </button>
                                    <?= anchor('del_e/' . $data_id, t('aseminars_delete_confirm_btn'), ['class' => 'ulif_settings_btn ulif_settings_btn--danger']); ?>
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

    var fileInput = document.querySelector('[data-ulif-aseminars-file="add"]');
    var fileLabel = document.querySelector('[data-ulif-aseminars-file-label="add"] span');
    var defaultText = <?= json_encode(t('aseminars_choose_image')) ?>;
    if (fileInput && fileLabel) {
        fileInput.addEventListener('change', function () {
            var file = (fileInput.files && fileInput.files[0]) ? fileInput.files[0] : null;
            fileLabel.textContent = file ? file.name : defaultText;
        });
    }
})();
</script>
