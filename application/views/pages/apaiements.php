<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$paiements_list = (!empty($paiements) && is_array($paiements)) ? $paiements : [];
$paiements_count = count($paiements_list);

$kpi_success = 0;
$kpi_failed = 0;
foreach ($paiements_list as $p) {
    if (isset($p->etat) && (int) $p->etat === 1) {
        $kpi_success++;
    } else {
        $kpi_failed++;
    }
}
?>
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/settings.css' ?>?v=20260805a">
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/admin-categories.css' ?>?v=20260805a">
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/admin-list.css' ?>?v=20260805g">

<div class="col-12 col-md-10 offset-md-2 ulif_settings_col">
    <div class="content_userspace w-100 h-100 ulif_settings_shell" id="admin-paiements">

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
                        <?= t('apaiements_page_badge') ?>
                    </span>
                    <h1 class="ulif_settings_hero__title">
                        <?= t('apaiements_page_title') ?>
                    </h1>
                    <p class="ulif_settings_hero__text"><?= t('apaiements_page_subtitle') ?></p>
                </div>
                <div class="ulif_settings_hero__monogram" aria-hidden="true">
                    <span>€</span>
                    <small>Pay</small>
                </div>
            </header>

            <div class="ulif_alist_kpis ulif_alist_kpis--3 ulif_settings_reveal" style="--ulif-settings-delay: 40ms;">
                <div class="ulif_alist_kpi">
                    <span class="ulif_alist_kpi__icon ulif_alist_kpi__icon--dark" aria-hidden="true"><i class="fa fa-money"></i></span>
                    <div>
                        <p class="ulif_alist_kpi__label"><?= t('apaiements_kpi_total') ?></p>
                        <p class="ulif_alist_kpi__value"><?= (int) $paiements_count ?></p>
                    </div>
                </div>
                <div class="ulif_alist_kpi">
                    <span class="ulif_alist_kpi__icon" aria-hidden="true"><i class="fa fa-check"></i></span>
                    <div>
                        <p class="ulif_alist_kpi__label"><?= t('apaiements_kpi_success') ?></p>
                        <p class="ulif_alist_kpi__value"><?= (int) $kpi_success ?></p>
                    </div>
                </div>
                <div class="ulif_alist_kpi">
                    <span class="ulif_alist_kpi__icon ulif_alist_kpi__icon--dark" aria-hidden="true"><i class="fa fa-times"></i></span>
                    <div>
                        <p class="ulif_alist_kpi__label"><?= t('apaiements_kpi_failed') ?></p>
                        <p class="ulif_alist_kpi__value"><?= (int) $kpi_failed ?></p>
                    </div>
                </div>
            </div>

            <div class="ulif_acat_toolbar ulif_settings_reveal" style="--ulif-settings-delay: 70ms;">
                <div class="ulif_acat_toolbar__meta">
                    <span class="ulif_acat_toolbar__count" aria-hidden="true"><?= (int) $paiements_count ?></span>
                    <div class="ulif_acat_toolbar__copy">
                        <strong><?= t('apaiements_toolbar_title') ?></strong>
                        <small><?= sprintf(t('apaiements_toolbar_hint'), (int) $paiements_count) ?></small>
                    </div>
                </div>
            </div>

            <?php if ($paiements_count === 0): ?>
            <div class="ulif_acat_empty ulif_settings_reveal" style="--ulif-settings-delay: 120ms;">
                <div>
                    <div class="ulif_acat_empty__icon" aria-hidden="true"><i class="fa fa-money"></i></div>
                    <strong><?= t('apaiements_empty_title') ?></strong>
                    <p><?= t('apaiements_empty_text') ?></p>
                </div>
            </div>
            <?php else: ?>
            <div class="ulif_alist_panel ulif_settings_reveal" style="--ulif-settings-delay: 120ms;">
                <div class="ulif_alist_panel__head">
                    <div>
                        <h2><?= t('apaiements_table_title') ?></h2>
                        <p><?= t('apaiements_table_desc') ?></p>
                    </div>
                </div>
                <div class="ulif_alist_table_wrap">
                    <table class="ulif_alist_table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th><?= t('apaiements_col_type') ?></th>
                                <th><?= t('apaiements_col_date') ?></th>
                                <th><?= t('apaiements_col_state') ?></th>
                                <th><?= t('apaiements_col_code') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 0; foreach ($paiements_list as $rubrique): $i++;
                                $is_success = isset($rubrique->etat) && (int) $rubrique->etat === 1;
                                $date_display = isset($rubrique->date_transaction) ? (string) $rubrique->date_transaction : '';
                                if ($date_display !== '') {
                                    $ts = strtotime($date_display);
                                    if ($ts) {
                                        $date_display = date('d/m/Y H:i:s', $ts);
                                    }
                                }
                            ?>
                            <tr>
                                <td><span class="ulif_alist_rank">#<?= (int) $i ?></span></td>
                                <td><?= htmlspecialchars(t('apaiements_type_prefix') . ' ' . (isset($rubrique->version) ? $rubrique->version : ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($date_display, ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <span class="ulif_alist_status <?= $is_success ? 'ulif_alist_status--ok' : 'ulif_alist_status--ko' ?>">
                                        <?= $is_success ? t('apaiements_status_ok') : t('apaiements_status_ko') ?>
                                    </span>
                                </td>
                                <td><span class="ulif_alist_code"><?= htmlspecialchars((string) $rubrique->code_transaction, ENT_QUOTES, 'UTF-8') ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            <?php if (!empty($nbre_page) && $nbre_page > 1): ?>
            <div class="ulif_acat_pagination ulif_settings_reveal" style="--ulif-settings-delay: 200ms;">
                <ul class="pagination">
                    <?php for ($i = 0; $i < $nbre_page; $i++): ?>
                    <li class="page-item <?= ($i == $pos) ? 'active' : '' ?>">
                        <a class="page-link" href="<?= site_url('a/apaiements/' . $i) ?>"><?= $i + 1 ?></a>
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
})();
</script>
