<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$ulif_affiliations = isset($affiliations_list) && is_array($affiliations_list) ? $affiliations_list : array();
$ulif_has_code = !empty($user->affiliated_code);
$total_prospects = 0;
$total_valides = 0;
$sommes_recues = 0;
$sommes_en_attente = 0;

foreach ($ulif_affiliations as $aff) {
    if ((int) $aff['is_regularized'] === 1) {
        $total_valides++;
        $sommes_recues += (float) $aff['paid_out_amount'];
    } else {
        $total_prospects++;
        $sommes_en_attente += (float) $aff['paid_out_amount'];
    }
}

$aff_url = $ulif_has_code
    ? base_url() . $lg . '/inscription?affiliation_code=' . rawurlencode($user->affiliated_code)
    : '';
?>
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/affiliation.css' ?>?v=20260722a">

<div class="col-12 col-md-10 offset-md-2 ulif_affiliation_col">
    <div class="content_userspace w-100 h-100 ulif_affiliation_shell">

        <?php if (isset($flash_message) && $flash_message !== ''): ?>
        <div class="ulif_affiliation_flash" role="status">
            <i class="fa fa-check-circle" aria-hidden="true"></i>
            <?= htmlspecialchars($flash_message, ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php endif; ?>

        <section class="ulif_affiliation_page" data-ulif-affiliation>
            <div class="ulif_affiliation_page__grid" aria-hidden="true"></div>

            <header class="ulif_affiliation_hero ulif_affiliation_reveal" style="--ulif-affiliation-delay: 0ms;">
                <div class="ulif_affiliation_hero__copy">
                    <span class="ulif_affiliation_eyebrow">
                        <span aria-hidden="true"></span>
                        <?= t('affiliate_space_title') ?>
                    </span>
                    <h1><?= t('affiliate_space_title') ?></h1>
                    <p><?= t('affiliate_space_subtitle') ?></p>
                </div>

                <?php if ($ulif_has_code): ?>
                <div class="ulif_affiliation_pass" aria-label="<?= t('affiliate_unique_code') ?>">
                    <span class="ulif_affiliation_pass__label"><?= t('affiliate_unique_code') ?></span>
                    <strong><?= htmlspecialchars($user->affiliated_code, ENT_QUOTES, 'UTF-8') ?></strong>
                    <span class="ulif_affiliation_pass__mark" aria-hidden="true">U</span>
                </div>
                <?php else: ?>
                <div class="ulif_affiliation_hero__icon" aria-hidden="true">
                    <i class="fa fa-users"></i>
                </div>
                <?php endif; ?>
            </header>

            <?php if (!$ulif_has_code): ?>
            <article class="ulif_affiliation_join ulif_affiliation_reveal" style="--ulif-affiliation-delay: 90ms;">
                <div class="ulif_affiliation_join__visual" aria-hidden="true">
                    <span><i class="fa fa-gift"></i></span>
                    <i class="fa fa-long-arrow-right"></i>
                    <span><i class="fa fa-users"></i></span>
                    <i class="fa fa-long-arrow-right"></i>
                    <span><i class="fa fa-trophy"></i></span>
                </div>
                <div class="ulif_affiliation_join__copy">
                    <span class="ulif_affiliation_section_kicker"><?= t('affiliate_space_title') ?></span>
                    <h2><?= t('affiliate_join_program_title') ?></h2>
                    <p><?= t('affiliate_join_program_description') ?></p>
                </div>
                <a href="<?= base_url() . $lg ?>/u/settings" class="ulif_affiliation_btn ulif_affiliation_btn--primary">
                    <i class="fa fa-plus-circle" aria-hidden="true"></i>
                    <?= t('affiliate_generate_my_code') ?>
                </a>
            </article>
            <?php else: ?>

            <div class="ulif_affiliation_kpis ulif_affiliation_reveal" style="--ulif-affiliation-delay: 80ms;">
                <article class="ulif_affiliation_kpi">
                    <span class="ulif_affiliation_kpi__icon"><i class="fa fa-user-plus" aria-hidden="true"></i></span>
                    <div>
                        <small><?= t('affiliate_prospect_referrals') ?></small>
                        <strong><?= number_format($total_prospects, 0, ',', ' ') ?></strong>
                    </div>
                </article>

                <article class="ulif_affiliation_kpi">
                    <span class="ulif_affiliation_kpi__icon"><i class="fa fa-check-circle" aria-hidden="true"></i></span>
                    <div>
                        <small><?= t('affiliate_validated_referrals') ?></small>
                        <strong><?= number_format($total_valides, 0, ',', ' ') ?></strong>
                    </div>
                </article>

                <article class="ulif_affiliation_kpi">
                    <span class="ulif_affiliation_kpi__icon"><i class="fa fa-money" aria-hidden="true"></i></span>
                    <div>
                        <small><?= t('affiliate_amounts_received') ?></small>
                        <strong><?= number_format($sommes_recues, 0, ',', ' ') ?> <em><?=t("aff_currency")?></em></strong>
                    </div>
                </article>

                <article class="ulif_affiliation_kpi">
                    <span class="ulif_affiliation_kpi__icon"><i class="fa fa-clock-o" aria-hidden="true"></i></span>
                    <div>
                        <small><?= t('affiliate_expected_amounts') ?></small>
                        <strong><?= number_format($sommes_en_attente, 0, ',', ' ') ?> <em><?=t("aff_currency")?></em></strong>
                    </div>
                </article>
            </div>

            <div class="ulif_affiliation_workspace">
                <article class="ulif_affiliation_share_card ulif_affiliation_reveal" style="--ulif-affiliation-delay: 150ms;">
                    <div class="ulif_affiliation_card_head">
                        <span class="ulif_affiliation_card_head__icon"><i class="fa fa-share-alt" aria-hidden="true"></i></span>
                        <div>
                            <span class="ulif_affiliation_section_kicker"><?= t('affiliate_unique_code') ?></span>
                            <h2><?= t('affiliate_my_code') ?></h2>
                            <p><?= t('affiliate_share_link_gain') ?></p>
                        </div>
                    </div>

                    <div class="ulif_affiliation_code_block">
                        <small><?= t('affiliate_unique_code') ?></small>
                        <strong id="affCode"><?= htmlspecialchars($user->affiliated_code, ENT_QUOTES, 'UTF-8') ?></strong>
                    </div>

                    <div class="ulif_affiliation_link_field">
                        <label for="affLink"><?= t('affiliate_personal_link') ?></label>
                        <div>
                            <input type="text" id="affLink" readonly value="<?= htmlspecialchars($aff_url, ENT_QUOTES, 'UTF-8') ?>">
                            <button class="ulif_affiliation_copy_btn" type="button" onclick="copyAffLink()" id="btnCopy"
                                aria-label="<?= t('affiliate_copy_link') ?>">
                                <i class="fa fa-copy" aria-hidden="true"></i>
                                <span class="ulif_affiliation_copy_btn__label"><?= t('affiliate_copy_link') ?></span>
                            </button>
                        </div>
                    </div>

                    <div class="ulif_affiliation_share_actions">
                        <a href="https://api.whatsapp.com/send?text=<?= rawurlencode(t('affiliate_whatsapp_message') . ' ' . $user->affiliated_code . ' : ' . $aff_url) ?>"
                            target="_blank" rel="noopener" class="ulif_affiliation_btn ulif_affiliation_btn--primary">
                            <i class="fa fa-whatsapp" aria-hidden="true"></i>
                            <?= t('affiliate_share_whatsapp') ?>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= rawurlencode($aff_url) ?>"
                            target="_blank" rel="noopener" class="ulif_affiliation_btn ulif_affiliation_btn--secondary">
                            <i class="fa fa-facebook-official" aria-hidden="true"></i>
                            <?= t('affiliate_share_facebook') ?>
                        </a>
                    </div>
                </article>

                <article class="ulif_affiliation_referrals ulif_affiliation_reveal" style="--ulif-affiliation-delay: 210ms;">
                    <div class="ulif_affiliation_referrals__head">
                        <div>
                            <span class="ulif_affiliation_section_kicker"><?= t('affiliate_referrals_count_label') ?></span>
                            <h2><?= t('affiliate_my_referrals') ?></h2>
                        </div>
                        <span class="ulif_affiliation_count">
                            <?= count($ulif_affiliations) ?> <?= t('affiliate_referrals_count_label') ?>
                        </span>
                    </div>

                    <?php if (empty($ulif_affiliations)): ?>
                    <div class="ulif_affiliation_empty">
                        <span aria-hidden="true"><i class="fa fa-user-plus"></i></span>
                        <h3><?= t('affiliate_no_referral_yet') ?></h3>
                        <p><?= t('affiliate_share_to_get_first') ?></p>
                    </div>
                    <?php else: ?>
                    <div class="ulif_affiliation_table_wrap">
                        <table class="ulif_affiliation_table">
                            <thead>
                                <tr>
                                    <th scope="col"><?= t('affiliate_referral') ?></th>
                                    <th scope="col"><?= t('affiliate_registration_date') ?></th>
                                    <th scope="col"><?= t('affiliate_status') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ulif_affiliations as $aff): ?>
                                <?php $is_validated = (int) $aff['is_regularized'] === 1; ?>
                                <tr>
                                    <td data-label="<?= t('affiliate_referral') ?>">
                                        <span class="ulif_affiliation_person_icon" aria-hidden="true">
                                            <?= htmlspecialchars(strtoupper(substr($aff['nom'], 0, 1)), ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                        <strong><?= htmlspecialchars($aff['nom'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    </td>
                                    <td data-label="<?= t('affiliate_registration_date') ?>">
                                        <span class="ulif_affiliation_date">
                                            <i class="fa fa-calendar" aria-hidden="true"></i>
                                            <?= date('d/m/Y H:i', strtotime($aff['date'])) ?>
                                        </span>
                                    </td>
                                    <td data-label="<?= t('affiliate_status') ?>">
                                        <span class="ulif_affiliation_status <?= $is_validated ? 'is-validated' : 'is-prospect' ?>">
                                            <i class="fa <?= $is_validated ? 'fa-check' : 'fa-clock-o' ?>" aria-hidden="true"></i>
                                            <?= $is_validated ? t('affiliate_status_validated') : t('affiliate_status_prospect') ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </article>
            </div>
            <?php endif; ?>
        </section>
    </div>
</div>

<script>
(function () {
    var page = document.querySelector('[data-ulif-affiliation]');
    if (!page) return;
    requestAnimationFrame(function () {
        page.classList.add('is-ready');
    });
})();

function copyAffLink() {
    var copyText = document.getElementById('affLink');
    var button = document.getElementById('btnCopy');
    if (!copyText || !button) return;

    function showCopiedState() {
        button.classList.add('is-copied');
        button.innerHTML = "<i class='fa fa-check' aria-hidden='true'></i><span class='ulif_affiliation_copy_btn__label'>" + <?= json_encode(t('affiliate_copied')) ?> + "</span>";
        window.setTimeout(function () {
            button.classList.remove('is-copied');
            button.innerHTML = "<i class='fa fa-copy' aria-hidden='true'></i><span class='ulif_affiliation_copy_btn__label'>" + <?= json_encode(t('affiliate_copy_link')) ?> + "</span>";
        }, 2000);
    }

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(copyText.value).then(showCopiedState).catch(function () {
            copyText.select();
            document.execCommand('copy');
            showCopiedState();
        });
        return;
    }

    copyText.select();
    copyText.setSelectionRange(0, 99999);
    try {
        document.execCommand('copy');
        showCopiedState();
    } catch (error) {
        console.error(<?= json_encode(t('affiliate_copy_error')) ?>, error);
    }
}
</script>
