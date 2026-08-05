<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$courses_list = (!empty($courses) && is_array($courses)) ? $courses : [];
$courses_count = count($courses_list);
$categories_list = (!empty($categories) && is_array($categories)) ? $categories : [];
$add_action = site_url('a/add_module');
?>
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/settings.css' ?>?v=20260805a">
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/admin-categories.css' ?>?v=20260805b">

<div class="col-12 col-md-10 offset-md-2 ulif_settings_col">
    <div class="content_userspace w-100 h-100 ulif_settings_shell" id="admin-courses">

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
                        <?= t('acourses_page_badge') ?>
                    </span>
                    <h1 class="ulif_settings_hero__title">
                        <?= t('acourses_page_title') ?>
                    </h1>
                    <p class="ulif_settings_hero__text"><?= t('acourses_page_subtitle') ?></p>
                </div>
                <div class="ulif_settings_hero__monogram" aria-hidden="true">
                    <span>M</span>
                    <small>Mods</small>
                </div>
            </header>

            <div class="ulif_acat_toolbar ulif_settings_reveal" style="--ulif-settings-delay: 60ms;">
                <div class="ulif_acat_toolbar__meta">
                    <span class="ulif_acat_toolbar__count" aria-hidden="true"><?= (int) $courses_count ?></span>
                    <div class="ulif_acat_toolbar__copy">
                        <strong><?= t('acourses_toolbar_title') ?></strong>
                        <small><?= sprintf(t('acourses_toolbar_hint'), (int) $courses_count) ?></small>
                    </div>
                </div>
                <button type="button" class="ulif_settings_btn ulif_settings_btn--primary" data-toggle="modal" data-target="#modal_add_module">
                    <i class="fa fa-plus" aria-hidden="true"></i>
                    <span><?= t('acourses_add_btn') ?></span>
                </button>
            </div>

            <!-- Modal ajout -->
            <div class="modal fade ulif-acat-modal" id="modal_add_module" tabindex="-1" role="dialog" aria-labelledby="modal_add_module_title" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content ulif_acat_modal">
                        <form enctype="multipart/form-data" id="fmodule" action="<?= htmlspecialchars($add_action, ENT_QUOTES, 'UTF-8') ?>" method="post">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modal_add_module_title">
                                    <i class="fa fa-graduation-cap" aria-hidden="true"></i>
                                    <?= t('acourses_modal_add_title') ?>
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="<?= t('acourses_close') ?>">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="ulif_acat_field">
                                    <label for="add_titre_module"><?= t('acourses_label_title') ?></label>
                                    <input name="titre_module" type="text" class="ulif_settings_input" id="add_titre_module"
                                        placeholder="<?= t('acourses_placeholder_title') ?>" required>
                                </div>
                                <div class="ulif_acat_field_row">
                                    <div class="ulif_acat_field">
                                        <label for="add_id_cat"><?= t('acourses_label_category') ?></label>
                                        <select name="id_cat" class="ulif_settings_input" id="add_id_cat" required>
                                            <?php foreach ($categories_list as $cat): ?>
                                            <option value="<?= htmlspecialchars((string) $cat->id_cat, ENT_QUOTES, 'UTF-8') ?>">
                                                <?= htmlspecialchars((string) $cat->libelle_cat, ENT_QUOTES, 'UTF-8') ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="ulif_acat_field">
                                        <label for="add_duree"><?= t('acourses_label_duration') ?></label>
                                        <input name="duree" type="number" class="ulif_settings_input" id="add_duree"
                                            placeholder="<?= t('acourses_label_duration') ?>" required>
                                    </div>
                                </div>
                                <div class="ulif_acat_field_row">
                                    <div class="ulif_acat_field">
                                        <label for="add_prix"><?= t('acourses_label_price_fcfa') ?></label>
                                        <input name="prix" type="number" class="ulif_settings_input" id="add_prix"
                                            placeholder="<?= t('acourses_label_price_fcfa') ?>" required>
                                    </div>
                                    <div class="ulif_acat_field">
                                        <label for="add_prix_promo"><?= t('acourses_label_price_usd') ?></label>
                                        <input name="prix_promo" type="number" class="ulif_settings_input" id="add_prix_promo"
                                            placeholder="<?= t('acourses_label_price_usd') ?>" required>
                                    </div>
                                </div>
                                <div class="ulif_acat_field">
                                    <label for="add_description_module"><?= t('acourses_label_desc') ?></label>
                                    <textarea rows="2" class="ulif_settings_input" name="description_module" id="add_description_module"
                                        placeholder="<?= t('acourses_placeholder_desc') ?>"></textarea>
                                </div>
                                <div class="ulif_acat_field">
                                    <label for="add_module_image"><?= t('acourses_label_image') ?></label>
                                    <div class="ulif_acat_file">
                                        <input name="image" type="file" id="add_module_image" accept="image/*" data-ulif-acourses-file="add">
                                        <span class="ulif_acat_file__label" data-ulif-acourses-file-label="add">
                                            <i class="fa fa-image" aria-hidden="true"></i>
                                            <span><?= t('acourses_choose_image') ?></span>
                                        </span>
                                    </div>
                                </div>
                                <input type="hidden" name="web" value="1">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="ulif_settings_btn ulif_settings_btn--ghost" data-dismiss="modal">
                                    <?= t('acourses_cancel') ?>
                                </button>
                                <button type="submit" class="ulif_settings_btn ulif_settings_btn--primary">
                                    <i class="fa fa-check" aria-hidden="true"></i>
                                    <span><?= t('acourses_submit_add') ?></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <?php if ($courses_count === 0): ?>
            <div class="ulif_acat_empty ulif_settings_reveal" style="--ulif-settings-delay: 120ms;">
                <div>
                    <div class="ulif_acat_empty__icon" aria-hidden="true"><i class="fa fa-graduation-cap"></i></div>
                    <strong><?= t('acourses_empty_title') ?></strong>
                    <p><?= t('acourses_empty_text') ?></p>
                    <button type="button" class="ulif_settings_btn ulif_settings_btn--primary" data-toggle="modal" data-target="#modal_add_module">
                        <i class="fa fa-plus" aria-hidden="true"></i>
                        <span><?= t('acourses_add_btn') ?></span>
                    </button>
                </div>
            </div>
            <?php else: ?>
            <div class="ulif_acat_grid">
                <?php
                $i = 0;
                $disable_modals = '';
                foreach ($courses_list as $rubrique):
                    $i++;
                    $modal_id = 'preview_module_' . $i;
                    $id_module = isset($rubrique->id_module) ? (string) $rubrique->id_module : '';
                    $data_id = isset($rubrique->data_id) ? (string) $rubrique->data_id : '';
                    $label = isset($rubrique->titre_module) ? (string) $rubrique->titre_module : '';
                    $img = !empty($rubrique->img_module) ? (string) $rubrique->img_module : '';
                    $delay = min(80 + ($i * 40), 360);
                    $label_esc = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
                    $modal_id_esc = htmlspecialchars($modal_id, ENT_QUOTES, 'UTF-8');
                    $edit_url = site_url('a/module_update/' . rawurlencode($data_id));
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
                            <div class="ulif_acat_card__actions">
                                <a class="ulif_acat_action" href="<?= htmlspecialchars($edit_url, ENT_QUOTES, 'UTF-8') ?>">
                                    <i class="fa fa-edit" aria-hidden="true"></i>
                                    <span><?= t('acourses_edit') ?></span>
                                </a>
                                <a href="#" class="ulif_acat_action ulif_acat_action--danger" data-toggle="modal" data-target="#<?= $modal_id_esc ?>">
                                    <i class="fa fa-eye-slash" aria-hidden="true"></i>
                                    <span><?= t('acourses_disable') ?></span>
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
                                        <?= t('acourses_disable_title') ?>
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="<?= t('acourses_close') ?>">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <p class="ulif_acat_confirm_text">
                                        <?= sprintf(t('acourses_disable_confirm'), $label_esc) ?>
                                    </p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="ulif_settings_btn ulif_settings_btn--ghost" data-dismiss="modal">
                                        <?= t('acourses_cancel') ?>
                                    </button>
                                    <?= anchor('del_m/' . $id_module, t('acourses_disable_confirm_btn'), ['class' => 'ulif_settings_btn ulif_settings_btn--danger']); ?>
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

    var fileInput = document.querySelector('[data-ulif-acourses-file="add"]');
    var fileLabel = document.querySelector('[data-ulif-acourses-file-label="add"] span');
    var defaultText = <?= json_encode(t('acourses_choose_image')) ?>;
    if (fileInput && fileLabel) {
        fileInput.addEventListener('change', function () {
            var file = (fileInput.files && fileInput.files[0]) ? fileInput.files[0] : null;
            fileLabel.textContent = file ? file.name : defaultText;
        });
    }
})();
</script>
