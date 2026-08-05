<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$users_list = (!empty($users) && is_array($users)) ? $users : [];
$users_count = count($users_list);
$search_action = site_url('a/alist/search');
$has_search_results = isset($_SESSION['resultat']) && $_SESSION['resultat'];
$has_no_results = isset($_SESSION['resultat']) && !$_SESSION['resultat'];
$search_results = $has_search_results ? $_SESSION['resultat'] : [];
?>
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/settings.css' ?>?v=20260805a">
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/admin-categories.css' ?>?v=20260805a">
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/admin-list.css' ?>?v=20260805k">

<div class="col-12 col-md-10 offset-md-2 ulif_settings_col">
    <div class="content_userspace w-100 h-100 ulif_settings_shell" id="admin-list">

        <?php if (!empty($flash_message)): ?>
        <div class="ulif_settings_flash" role="status">
            <i class="fa fa-check-circle" aria-hidden="true"></i>
            <?= htmlspecialchars($flash_message, ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php endif; ?>

        <?php if ($has_no_results): ?>
        <div class="ulif_settings_flash ulif_alist_flash--info" role="status">
            <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
            <?= t('alist_no_results') ?>
        </div>
        <?php unset($_SESSION['resultat']); endif; ?>

        <section class="ulif_settings_page ulif_acat_page ulif_alist_page" data-ulif-settings data-aos-ready>
            <div class="ulif_settings_page__grid" aria-hidden="true"></div>

            <header class="ulif_settings_hero ulif_settings_reveal" style="--ulif-settings-delay: 0ms;">
                <div class="ulif_settings_hero__copy">
                    <span class="ulif_settings_hero__badge">
                        <span class="ulif_settings_hero__badge_dot" aria-hidden="true"></span>
                        <?= t('alist_page_badge') ?>
                    </span>
                    <h1 class="ulif_settings_hero__title">
                        <?= t('alist_page_title') ?>
                    </h1>
                    <p class="ulif_settings_hero__text"><?= t('alist_page_subtitle') ?></p>
                </div>
                <div class="ulif_settings_hero__monogram" aria-hidden="true">
                    <span>U</span>
                    <small>Users</small>
                </div>
            </header>

            <?php if ($has_search_results): ?>
            <div class="ulif_alist_panel ulif_settings_reveal" style="--ulif-settings-delay: 80ms;">
                <div class="ulif_alist_panel__head">
                    <div>
                        <h2><?= sprintf(t('alist_results_title'), count($search_results)) ?></h2>
                    </div>
                </div>
                <div class="ulif_alist_table_wrap">
                    <table class="ulif_alist_table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th><?= t('alist_col_name') ?></th>
                                <th><?= t('alist_col_contact') ?></th>
                                <th><?= t('alist_col_email') ?></th>
                                <th><?= t('alist_col_state') ?></th>
                                <th><?= t('alist_col_ops') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 0;
                            $search_delete_modals = '';
                            foreach ($search_results as $rubrique):
                                $i++;
                                $modal_id = 'preview_search_user_' . $i;
                                $modal_id_esc = htmlspecialchars($modal_id, ENT_QUOTES, 'UTF-8');
                                $etat_raw = isset($rubrique->etat) ? (string) $rubrique->etat : '';
                                $is_active = ($etat_raw === '1' || strtolower($etat_raw) === 'actif' || strtolower($etat_raw) === 'active');
                                $edit_url = site_url('a/list_update/' . rawurlencode((string) $rubrique->id_user));
                            ?>
                            <tr>
                                <td><span class="ulif_alist_rank">#<?= (int) $i ?></span></td>
                                <td><?= htmlspecialchars((string) $rubrique->nom, ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $rubrique->telephone, ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $rubrique->email, ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <span class="ulif_alist_status <?= $is_active ? 'ulif_alist_status--ok' : 'ulif_alist_status--neutral' ?>">
                                        <?= htmlspecialchars($etat_raw !== '' ? $etat_raw : '—', ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="ulif_alist_ops ulif-admin-ops">
                                        <a class="ico_edit" href="<?= htmlspecialchars($edit_url, ENT_QUOTES, 'UTF-8') ?>" aria-label="<?= t('alist_edit') ?>">
                                            <i class="fa fa-edit" aria-hidden="true"></i>
                                        </a>
                                        <a href="#" class="ico_edit" data-toggle="modal" data-target="#<?= $modal_id_esc ?>" aria-label="<?= t('alist_delete') ?>">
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
                                                <?= t('alist_delete_title') ?>
                                            </h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="<?= t('alist_close') ?>">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="ulif_acat_confirm_text"><?= t('alist_delete_confirm') ?></p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="ulif_settings_btn ulif_settings_btn--ghost" data-dismiss="modal">
                                                <?= t('alist_cancel') ?>
                                            </button>
                                            <?= anchor('del_user/' . $rubrique->id_user, t('alist_delete_confirm_btn'), ['class' => 'ulif_settings_btn ulif_settings_btn--danger']); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                                $search_delete_modals .= ob_get_clean();
                            endforeach;
                            unset($_SESSION['resultat']);
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?= $search_delete_modals ?>
            <?php endif; ?>

            <div class="ulif_acat_toolbar ulif_settings_reveal" style="--ulif-settings-delay: 100ms;">
                <div class="ulif_acat_toolbar__meta">
                    <span class="ulif_acat_toolbar__count" aria-hidden="true"><?= (int) $users_count ?></span>
                    <div class="ulif_acat_toolbar__copy">
                        <strong><?= t('alist_toolbar_title') ?></strong>
                        <small><?= sprintf(t('alist_toolbar_hint'), (int) $users_count) ?></small>
                    </div>
                </div>
                <div class="ulif_alist_tools">
                    <input type="text" id="myInput" class="ulif_alist_search" onkeyup="search_user()" placeholder="<?= t('alist_search_placeholder') ?>">
                    <button type="button" class="ulif_settings_btn ulif_settings_btn--ghost" data-toggle="modal" data-target="#modal_search_user">
                        <i class="fa fa-search" aria-hidden="true"></i>
                        <span><?= t('alist_search_btn') ?></span>
                    </button>
                    <a href="#" class="ulif_settings_btn ulif_settings_btn--primary" onclick="ExportToExcel('xlsx'); return false;">
                        <i class="fa fa-file-excel-o" aria-hidden="true"></i>
                        <span><?= t('alist_export') ?></span>
                    </a>
                </div>
            </div>

            <!-- Modal recherche -->
            <div class="modal fade ulif-acat-modal" id="modal_search_user" tabindex="-1" role="dialog" aria-labelledby="modal_search_user_title" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content ulif_acat_modal">
                        <form id="fsearch_user" action="<?= htmlspecialchars($search_action, ENT_QUOTES, 'UTF-8') ?>" method="post">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modal_search_user_title">
                                    <i class="fa fa-search" aria-hidden="true"></i>
                                    <?= t('alist_modal_search_title') ?>
                                </h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="<?= t('alist_close') ?>">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="ulif_acat_field">
                                    <label for="search_cle"><?= t('alist_label_key') ?></label>
                                    <input name="cle" type="text" class="ulif_settings_input" id="search_cle"
                                        placeholder="<?= t('alist_placeholder_key') ?>" required>
                                </div>
                                <input type="hidden" name="web" value="1">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="ulif_settings_btn ulif_settings_btn--ghost" data-dismiss="modal">
                                    <?= t('alist_cancel') ?>
                                </button>
                                <button type="submit" class="ulif_settings_btn ulif_settings_btn--primary">
                                    <i class="fa fa-search" aria-hidden="true"></i>
                                    <span><?= t('alist_search_btn') ?></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <?php if ($users_count === 0): ?>
            <div class="ulif_acat_empty ulif_settings_reveal" style="--ulif-settings-delay: 140ms;">
                <div>
                    <div class="ulif_acat_empty__icon" aria-hidden="true"><i class="fa fa-users"></i></div>
                    <strong><?= t('alist_empty_title') ?></strong>
                    <p><?= t('alist_empty_text') ?></p>
                </div>
            </div>
            <?php else: ?>
            <div class="ulif_alist_panel ulif_settings_reveal" style="--ulif-settings-delay: 140ms;">
                <div class="ulif_alist_panel__head">
                    <div>
                        <h2><?= t('alist_table_title') ?></h2>
                        <p><?= t('alist_table_desc') ?></p>
                    </div>
                </div>
                <div class="ulif_alist_table_wrap">
                    <table class="ulif_alist_table" id="tbl_exporttable_to_xls">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th><?= t('alist_col_name') ?></th>
                                <th><?= t('alist_col_firstname') ?></th>
                                <th><?= t('alist_col_contact') ?></th>
                                <th><?= t('alist_col_email') ?></th>
                                <th><?= t('alist_col_state') ?></th>
                                <th><?= t('alist_col_ops') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 0;
                            $delete_modals = '';
                            foreach ($users_list as $rubrique):
                                $i++;
                                $modal_id = 'preview_user_' . $i;
                                $modal_id_esc = htmlspecialchars($modal_id, ENT_QUOTES, 'UTF-8');
                                $etat_raw = isset($rubrique->etat) ? (string) $rubrique->etat : '';
                                $is_active = ($etat_raw === '1' || strtolower($etat_raw) === 'actif' || strtolower($etat_raw) === 'active');
                                $edit_url = site_url('a/list_update/' . rawurlencode((string) $rubrique->id_user));
                            ?>
                            <tr>
                                <td><span class="ulif_alist_rank">#<?= (int) $i ?></span></td>
                                <td><?= htmlspecialchars((string) $rubrique->nom, ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $rubrique->prenom, ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $rubrique->telephone, ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $rubrique->email, ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <span class="ulif_alist_status <?= $is_active ? 'ulif_alist_status--ok' : 'ulif_alist_status--neutral' ?>">
                                        <?= htmlspecialchars($etat_raw !== '' ? $etat_raw : '—', ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="ulif_alist_ops ulif-admin-ops">
                                        <a class="ico_edit" href="<?= htmlspecialchars($edit_url, ENT_QUOTES, 'UTF-8') ?>" aria-label="<?= t('alist_edit') ?>">
                                            <i class="fa fa-edit" aria-hidden="true"></i>
                                        </a>
                                        <a href="#" class="ico_edit" data-toggle="modal" data-target="#<?= $modal_id_esc ?>" aria-label="<?= t('alist_delete') ?>">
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
                                                <?= t('alist_delete_title') ?>
                                            </h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="<?= t('alist_close') ?>">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="ulif_acat_confirm_text"><?= t('alist_delete_confirm') ?></p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="ulif_settings_btn ulif_settings_btn--ghost" data-dismiss="modal">
                                                <?= t('alist_cancel') ?>
                                            </button>
                                            <?= anchor('del_user/' . $rubrique->id_user, t('alist_delete_confirm_btn'), ['class' => 'ulif_settings_btn ulif_settings_btn--danger']); ?>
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

        </section>
    </div>
</div>

<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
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

function ExportToExcel(type, fn, dl) {
    var elt = document.getElementById('tbl_exporttable_to_xls');
    if (!elt) {
        return;
    }
    var wb = XLSX.utils.table_to_book(elt, { sheet: "sheet1" });
    return dl ?
        XLSX.write(wb, { bookType: type, bookSST: true, type: 'base64' }) :
        XLSX.writeFile(wb, fn || ('Ulif_Contact.' + (type || 'xlsx')));
}

function search_user() {
    var input, filter, table, tr, td, td_2, td_3, td_4, i, txtValue;
    input = document.getElementById("myInput");
    filter = input.value.toUpperCase();
    table = document.getElementById("tbl_exporttable_to_xls");
    if (!table) {
        return;
    }
    tr = table.getElementsByTagName("tr");

    for (i = 0; i < tr.length; i++) {
        td = tr[i].getElementsByTagName("td")[1];
        td_2 = tr[i].getElementsByTagName("td")[2];
        td_3 = tr[i].getElementsByTagName("td")[3];
        td_4 = tr[i].getElementsByTagName("td")[4];

        if (td) {
            txtValue = td.textContent || td.innerText;
            var txtValue_2 = td_2.textContent || td_2.innerText;
            var txtValue_3 = td_3.textContent || td_3.innerText;
            var txtValue_4 = td_4.textContent || td_4.innerText;

            if ((txtValue.toUpperCase().indexOf(filter) > -1) || (txtValue_2.toUpperCase().indexOf(filter) > -1) ||
                (txtValue_3.toUpperCase().indexOf(filter) > -1) || (txtValue_4.toUpperCase().indexOf(filter) > -1)) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}
</script>
