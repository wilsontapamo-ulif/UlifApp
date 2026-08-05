<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$questions_list = (!empty($questions) && is_array($questions)) ? $questions : [];
$questions_count = count($questions_list);
$modules_list = (!empty($modules) && is_array($modules)) ? $modules : [];
$add_action = site_url('a/add_question');

$truncate = function ($text, $len) {
    $text = trim(preg_replace('/\s+/', ' ', (string) $text));
    if (function_exists('mb_strlen')) {
        return mb_strlen($text) > $len ? mb_substr($text, 0, $len) . '…' : $text;
    }
    return strlen($text) > $len ? substr($text, 0, $len) . '…' : $text;
};
?>
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/settings.css' ?>?v=20260805a">
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/admin-categories.css' ?>?v=20260805b">
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/admin-list.css' ?>?v=20260805k">

<div class="col-12 col-md-10 offset-md-2 ulif_settings_col">
    <div class="content_userspace w-100 h-100 ulif_settings_shell" id="admin-eval">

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
                        <?= t('aeval_page_badge') ?>
                    </span>
                    <h1 class="ulif_settings_hero__title">
                        <?= t('aeval_page_title') ?>
                    </h1>
                    <p class="ulif_settings_hero__text"><?= t('aeval_page_subtitle') ?></p>
                </div>
                <div class="ulif_settings_hero__monogram" aria-hidden="true">
                    <span>Q</span>
                    <small>Eval</small>
                </div>
            </header>

            <div class="ulif_acat_toolbar ulif_settings_reveal" style="--ulif-settings-delay: 60ms;">
                <div class="ulif_acat_toolbar__meta">
                    <span class="ulif_acat_toolbar__count" aria-hidden="true"><?= (int) $questions_count ?></span>
                    <div class="ulif_acat_toolbar__copy">
                        <strong><?= t('aeval_toolbar_title') ?></strong>
                        <small><?= sprintf(t('aeval_toolbar_hint'), (int) $questions_count) ?></small>
                    </div>
                </div>
                <button type="button" class="ulif_settings_btn ulif_settings_btn--primary" data-toggle="modal" data-target="#modal_add_question">
                    <i class="fa fa-plus" aria-hidden="true"></i>
                    <span><?= t('aeval_add_btn') ?></span>
                </button>
            </div>

            <!-- Modal ajout -->
            <div class="modal fade ulif-acat-modal" id="modal_add_question" tabindex="-1" role="dialog" aria-labelledby="modal_add_question_title" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content ulif_acat_modal">
                        <form id="fquestion" action="<?= htmlspecialchars($add_action, ENT_QUOTES, 'UTF-8') ?>" method="post">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modal_add_question_title">
                                    <i class="fa fa-list" aria-hidden="true"></i>
                                    <?= t('aeval_modal_add_title') ?>
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="<?= t('aeval_close') ?>">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="ulif_acat_field">
                                    <label for="add_id_cours"><?= t('aeval_label_module') ?></label>
                                    <select name="id_cours" class="ulif_settings_input" id="add_id_cours" required>
                                        <?php foreach ($modules_list as $mod): ?>
                                        <option value="<?= (int) $mod->id_module ?>"><?= htmlspecialchars((string) $mod->titre_module, ENT_QUOTES, 'UTF-8') ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="ulif_acat_field">
                                    <label for="add_libelle_q"><?= t('aeval_label_question') ?></label>
                                    <textarea rows="2" class="ulif_settings_input" name="libelle" id="add_libelle_q"
                                        placeholder="<?= t('aeval_placeholder_question') ?>" required></textarea>
                                </div>
                                <div class="ulif_acat_field">
                                    <label for="add_rep1"><?= t('aeval_label_answer') ?></label>
                                    <input name="rep1" type="text" class="ulif_settings_input" id="add_rep1"
                                        placeholder="<?= t('aeval_placeholder_answer') ?>" required>
                                </div>
                                <div class="ulif_acat_field_row">
                                    <div class="ulif_acat_field">
                                        <label for="add_prop1"><?= t('aeval_label_prop1') ?></label>
                                        <input name="prop1" type="text" class="ulif_settings_input" id="add_prop1"
                                            placeholder="<?= t('aeval_placeholder_prop') ?>" required>
                                    </div>
                                    <div class="ulif_acat_field">
                                        <label for="add_prop2"><?= t('aeval_label_prop2') ?></label>
                                        <input name="prop2" type="text" class="ulif_settings_input" id="add_prop2"
                                            placeholder="<?= t('aeval_placeholder_prop') ?>" required>
                                    </div>
                                </div>
                                <div class="ulif_acat_field">
                                    <label for="add_prop3"><?= t('aeval_label_prop3') ?></label>
                                    <input name="prop3" type="text" class="ulif_settings_input" id="add_prop3"
                                        placeholder="<?= t('aeval_placeholder_prop') ?>" required>
                                </div>
                                <input type="hidden" name="web" value="1">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="ulif_settings_btn ulif_settings_btn--ghost" data-dismiss="modal">
                                    <?= t('aeval_cancel') ?>
                                </button>
                                <button type="submit" class="ulif_settings_btn ulif_settings_btn--primary">
                                    <i class="fa fa-check" aria-hidden="true"></i>
                                    <span><?= t('aeval_submit_add') ?></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <?php if ($questions_count === 0): ?>
            <div class="ulif_acat_empty ulif_settings_reveal" style="--ulif-settings-delay: 120ms;">
                <div>
                    <div class="ulif_acat_empty__icon" aria-hidden="true"><i class="fa fa-question-circle"></i></div>
                    <strong><?= t('aeval_empty_title') ?></strong>
                    <p><?= t('aeval_empty_text') ?></p>
                    <button type="button" class="ulif_settings_btn ulif_settings_btn--primary" data-toggle="modal" data-target="#modal_add_question">
                        <i class="fa fa-plus" aria-hidden="true"></i>
                        <span><?= t('aeval_add_btn') ?></span>
                    </button>
                </div>
            </div>
            <?php else: ?>
            <div class="ulif_alist_panel ulif_settings_reveal" style="--ulif-settings-delay: 120ms;">
                <div class="ulif_alist_panel__head">
                    <div>
                        <h2><?= t('aeval_table_title') ?></h2>
                        <p><?= t('aeval_table_desc') ?></p>
                    </div>
                </div>
                <div class="ulif_alist_table_wrap">
                    <table class="ulif_alist_table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th><?= t('aeval_col_question') ?></th>
                                <th><?= t('aeval_col_module') ?></th>
                                <th><?= t('aeval_col_answer') ?></th>
                                <th><?= t('aeval_col_props') ?></th>
                                <th><?= t('aeval_col_ops') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 0;
                            $delete_modals = '';
                            foreach ($questions_list as $rubrique):
                                $i++;
                                $modal_id = 'preview_question_' . $i;
                                $modal_id_esc = htmlspecialchars($modal_id, ENT_QUOTES, 'UTF-8');
                                $id_question = isset($rubrique->id_question) ? (string) $rubrique->id_question : '';
                                $libelle = isset($rubrique->libelle) ? (string) $rubrique->libelle : '';
                                $module_label = isset($rubrique->titre_module) ? (string) $rubrique->titre_module : '';
                                $rep1 = isset($rubrique->rep1) ? (string) $rubrique->rep1 : '';
                                $props = array_filter([
                                    isset($rubrique->prop1) ? (string) $rubrique->prop1 : '',
                                    isset($rubrique->prop2) ? (string) $rubrique->prop2 : '',
                                    isset($rubrique->prop3) ? (string) $rubrique->prop3 : '',
                                ], function ($v) { return $v !== ''; });
                                $props_line = implode(' · ', $props);
                                $edit_url = site_url('a/ques_update/' . rawurlencode($id_question));
                                $libelle_esc = htmlspecialchars($truncate($libelle, 80), ENT_QUOTES, 'UTF-8');
                                $libelle_title = htmlspecialchars($libelle, ENT_QUOTES, 'UTF-8');
                            ?>
                            <tr>
                                <td><span class="ulif_alist_rank">#<?= (int) $i ?></span></td>
                                <td title="<?= $libelle_title ?>"><?= $libelle_esc ?></td>
                                <td><?= htmlspecialchars($truncate($module_label, 40), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><span class="ulif_alist_status ulif_alist_status--ok"><?= htmlspecialchars($rep1, ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td><span class="ulif_alist_code"><?= htmlspecialchars($truncate($props_line, 60), ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td>
                                    <div class="ulif_alist_ops ulif-admin-ops">
                                        <a class="ico_edit" href="<?= htmlspecialchars($edit_url, ENT_QUOTES, 'UTF-8') ?>" aria-label="<?= t('aeval_edit') ?>">
                                            <i class="fa fa-edit" aria-hidden="true"></i>
                                        </a>
                                        <a href="#" class="ico_edit" data-toggle="modal" data-target="#<?= $modal_id_esc ?>" aria-label="<?= t('aeval_delete') ?>">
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
                                                <?= t('aeval_delete_title') ?>
                                            </h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="<?= t('aeval_close') ?>">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="ulif_acat_confirm_text"><?= t('aeval_delete_confirm') ?></p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="ulif_settings_btn ulif_settings_btn--ghost" data-dismiss="modal">
                                                <?= t('aeval_cancel') ?>
                                            </button>
                                            <?= anchor('del_que/' . $id_question, t('aeval_delete_confirm_btn'), ['class' => 'ulif_settings_btn ulif_settings_btn--danger']); ?>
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

            <?php if (!empty($nbre_page) && $nbre_page > 1): ?>
            <div class="ulif_acat_pagination ulif_settings_reveal" style="--ulif-settings-delay: 200ms;">
                <ul class="pagination">
                    <?php for ($i = 0; $i < $nbre_page; $i++): ?>
                    <li class="page-item <?= ($i == $pos) ? 'active' : '' ?>">
                        <a class="page-link" href="<?= site_url('a/aeval/' . $i) ?>"><?= $i + 1 ?></a>
                    </li>
                    <?php endfor; ?>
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
})();
</script>
