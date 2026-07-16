<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$ulif_pay_list = isset($paiements) && is_array($paiements) ? $paiements : [];
$ulif_pay_count = count($ulif_pay_list);
$ulif_pay_success = 0;
$ulif_pay_failed = 0;

foreach ($ulif_pay_list as $ulif_pay_row) {
    if (isset($ulif_pay_row->etat) && (int) $ulif_pay_row->etat === 1) {
        $ulif_pay_success++;
    } else {
        $ulif_pay_failed++;
    }
}
?>
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/paiements.css' ?>?v=20260716a">

<div class="col-12 col-md-10 offset-md-2 ulif_paiements_col">
    <div class="content_userspace w-100 h-100 ulif_paiements_shell">

        <?php if (isset($flash_message) && $flash_message !== ''): ?>
        <div class="ulif_paiements_flash" role="status">
            <i class="fa fa-check-circle" aria-hidden="true"></i>
            <?= htmlspecialchars($flash_message, ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['message'])) unset($_SESSION['message']); ?>

        <section class="ulif_paiements_page" data-ulif-paiements data-aos-ready>
            <div class="ulif_paiements_page__grid" aria-hidden="true"></div>

            <header class="ulif_paiements_hero ulif_paiements_reveal" style="--ulif-paiements-delay: 0ms;">
                <span class="ulif_paiements_hero__badge">
                    <i class="fa fa-money" aria-hidden="true"></i>
                    <?= t('Transactions') ?>
                </span>
                <h1 class="ulif_paiements_hero__title"><?= t('all_transactions') ?></h1>
                <p class="ulif_paiements_hero__text"><?= t('paiements_page_subtitle') ?></p>
            </header>

            <div class="ulif_paiements_kpis ulif_paiements_reveal" style="--ulif-paiements-delay: 80ms;">
                <article class="ulif_paiements_kpi">
                    <span class="ulif_paiements_kpi__icon ulif_paiements_kpi__icon--orange">
                        <i class="fa fa-list" aria-hidden="true"></i>
                    </span>
                    <div class="ulif_paiements_kpi__body">
                        <p class="ulif_paiements_kpi__label"><?= t('paiements_kpi_total') ?></p>
                        <p class="ulif_paiements_kpi__value"><?= $ulif_pay_count ?></p>
                    </div>
                </article>

                <article class="ulif_paiements_kpi">
                    <span class="ulif_paiements_kpi__icon ulif_paiements_kpi__icon--dark">
                        <i class="fa fa-check-circle" aria-hidden="true"></i>
                    </span>
                    <div class="ulif_paiements_kpi__body">
                        <p class="ulif_paiements_kpi__label"><?= t('paiements_kpi_success') ?></p>
                        <p class="ulif_paiements_kpi__value"><?= $ulif_pay_success ?></p>
                    </div>
                </article>

                <article class="ulif_paiements_kpi">
                    <span class="ulif_paiements_kpi__icon ulif_paiements_kpi__icon--orange">
                        <i class="fa fa-times-circle" aria-hidden="true"></i>
                    </span>
                    <div class="ulif_paiements_kpi__body">
                        <p class="ulif_paiements_kpi__label"><?= t('paiements_kpi_failed') ?></p>
                        <p class="ulif_paiements_kpi__value"><?= $ulif_pay_failed ?></p>
                    </div>
                </article>
            </div>

            <?php if ($ulif_pay_count > 0): ?>
            <article class="ulif_stats_card ulif_stats_card--ranking ulif_paiements_reveal" style="--ulif-paiements-delay: 160ms;">
                <div class="ulif_stats_card__head">
                    <h2 class="ulif_stats_ranking_title">
                        <i class="fa fa-credit-card" aria-hidden="true"></i>
                        <?= t('paiements_table_title') ?>
                    </h2>
                    <p><?= t('paiements_table_desc') ?></p>
                </div>

                <div class="ulif_stats_ranking_table_wrap">
                    <table class="ulif_stats_ranking_table">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col"><?= t('type_operation') ?></th>
                                <th scope="col"><?= t('Date') ?></th>
                                <th scope="col"><?= t('state') ?></th>
                                <th scope="col"><?= t('code_op') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach ($ulif_pay_list as $rubrique): ?>
                            <?php $is_success = isset($rubrique->etat) && (int) $rubrique->etat === 1; ?>
                            <tr>
                                <td>
                                    <span class="ulif_stats_rank_badge"><?= $i++ ?></span>
                                </td>
                                <td>
                                    <div class="ulif_stats_ranking_title_cell">
                                        <i class="fa fa-money" aria-hidden="true"></i>
                                        <strong><?= htmlspecialchars(t('paiement_adh'), ENT_QUOTES, 'UTF-8') ?></strong>
                                    </div>
                                </td>
                                <td>
                                    <span class="ulif_stats_ranking_date">
                                        <i class="fa fa-calendar" aria-hidden="true"></i>
                                        <?= date('d-m-Y H:i:s', strtotime($rubrique->date_transaction)) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="ulif_stats_score_pill <?= $is_success ? 'ulif_paiements_status--ok' : 'ulif_paiements_status--ko' ?>">
                                        <i class="fa <?= $is_success ? 'fa-check' : 'fa-times' ?>" aria-hidden="true"></i>
                                        <?= $is_success ? t('paiements_status_success') : t('paiements_status_failed') ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="ulif_paiements_code">
                                        <i class="fa fa-hashtag" aria-hidden="true"></i>
                                        <?= htmlspecialchars((string) $rubrique->code_transaction, ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="ulif_stats_ranking_mobile">
                    <?php $i = 1; foreach ($ulif_pay_list as $rubrique): ?>
                    <?php $is_success = isset($rubrique->etat) && (int) $rubrique->etat === 1; ?>
                    <article class="ulif_stats_ranking_mobile_card">
                        <div class="ulif_stats_ranking_mobile_card__top">
                            <span class="ulif_stats_rank_badge"><?= $i++ ?></span>
                            <strong><?= htmlspecialchars(t('paiement_adh'), ENT_QUOTES, 'UTF-8') ?></strong>
                        </div>
                        <div class="ulif_stats_ranking_mobile_card__meta">
                            <span>
                                <i class="fa fa-calendar" aria-hidden="true"></i>
                                <?= date('d-m-Y H:i', strtotime($rubrique->date_transaction)) ?>
                            </span>
                            <span>
                                <i class="fa fa-hashtag" aria-hidden="true"></i>
                                <?= htmlspecialchars((string) $rubrique->code_transaction, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </div>
                        <span class="ulif_stats_score_pill <?= $is_success ? 'ulif_paiements_status--ok' : 'ulif_paiements_status--ko' ?>">
                            <i class="fa <?= $is_success ? 'fa-check' : 'fa-times' ?>" aria-hidden="true"></i>
                            <?= $is_success ? t('paiements_status_success') : t('paiements_status_failed') ?>
                        </span>
                    </article>
                    <?php endforeach; ?>
                </div>

                <?php if (isset($links) && $links): ?>
                <nav class="ulif_paiements_pagination" aria-label="<?= htmlspecialchars(t('Transactions'), ENT_QUOTES, 'UTF-8') ?>">
                    <?= $links ?>
                </nav>
                <?php endif; ?>
            </article>

            <?php else: ?>
            <div class="ulif_paiements_empty ulif_paiements_reveal" style="--ulif-paiements-delay: 160ms;">
                <span class="ulif_paiements_empty__icon"><i class="fa fa-money" aria-hidden="true"></i></span>
                <h2><?= t('paiements_empty_title') ?></h2>
                <p><?= t('paiements_empty') ?></p>
            </div>
            <?php endif; ?>
        </section>
    </div>
</div>

<script>
(function () {
    var page = document.querySelector('[data-ulif-paiements]');
    if (!page) return;
    requestAnimationFrame(function () {
        page.classList.add('is-ready');
    });
})();
</script>
