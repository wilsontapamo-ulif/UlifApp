<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$affiliations_list = (!empty($affiliations) && is_array($affiliations)) ? $affiliations : [];
$affiliations_count = count($affiliations_list);

$total_prospects = 0;
$total_reg = 0;
$total_unpaid = 0;
foreach ($affiliations_list as $affiliation) {
    $total_prospects += $affiliation["principal"]["n_prospect"];
    $total_reg += $affiliation["principal"]["n_reg"];
    $total_unpaid += $affiliation["principal"]["montant_total"];
}
$total_paid = ($total_reg * 1000) - $total_unpaid;
if ($total_paid < 0) {
    $total_paid = 0;
}

$month = date('m');
$day = date('d');
$year = date('Y');
$today = $year . '-' . $month . '-' . $day;
?>
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/settings.css' ?>?v=20260805a">
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/admin-categories.css' ?>?v=20260805b">
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/admin-list.css' ?>?v=20260805k">
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/admin-comptable.css' ?>?v=20260805k">

<div class="col-12 col-md-10 offset-md-2 ulif_settings_col">
    <div class="content_userspace w-100 h-100 ulif_settings_shell" id="admin-comptable">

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
                        <?= t('acomptable_page_badge') ?>
                    </span>
                    <h1 class="ulif_settings_hero__title">
                        <?= t('acomptable_page_title') ?>
                    </h1>
                    <p class="ulif_settings_hero__text"><?= t('acomptable_page_subtitle') ?></p>
                </div>
                <div class="ulif_settings_hero__monogram" aria-hidden="true">
                    <span>C</span>
                    <small>Acc</small>
                </div>
            </header>

            <div class="ulif_alist_kpis ulif_settings_reveal" style="--ulif-settings-delay: 40ms;">
                <div class="ulif_alist_kpi">
                    <span class="ulif_alist_kpi__icon" aria-hidden="true"><i class="fa fa-users"></i></span>
                    <div>
                        <p class="ulif_alist_kpi__label"><?= t('accounting_total_prospects') ?></p>
                        <p class="ulif_alist_kpi__value"><?= number_format($total_prospects, 0, ',', ' ') ?></p>
                    </div>
                </div>
                <div class="ulif_alist_kpi">
                    <span class="ulif_alist_kpi__icon ulif_alist_kpi__icon--dark" aria-hidden="true"><i class="fa fa-check"></i></span>
                    <div>
                        <p class="ulif_alist_kpi__label"><?= t('accounting_validated_paid') ?></p>
                        <p class="ulif_alist_kpi__value"><?= number_format($total_reg, 0, ',', ' ') ?></p>
                    </div>
                </div>
                <div class="ulif_alist_kpi">
                    <span class="ulif_alist_kpi__icon" aria-hidden="true"><i class="fa fa-money"></i></span>
                    <div>
                        <p class="ulif_alist_kpi__label"><?= t('accounting_paid_commissions') ?> (FCFA)</p>
                        <p class="ulif_alist_kpi__value"><?= number_format($total_paid, 0, ',', ' ') ?></p>
                    </div>
                </div>
                <div class="ulif_alist_kpi">
                    <span class="ulif_alist_kpi__icon ulif_alist_kpi__icon--dark" aria-hidden="true"><i class="fa fa-clock-o"></i></span>
                    <div>
                        <p class="ulif_alist_kpi__label"><?= t('accounting_pending') ?> (FCFA)</p>
                        <p class="ulif_alist_kpi__value"><?= number_format($total_unpaid, 0, ',', ' ') ?></p>
                    </div>
                </div>
            </div>

            <div class="ulif_acat_toolbar ulif_settings_reveal" style="--ulif-settings-delay: 70ms;">
                <div class="ulif_acat_toolbar__meta">
                    <span class="ulif_acat_toolbar__count" aria-hidden="true"><?= (int) $affiliations_count ?></span>
                    <div class="ulif_acat_toolbar__copy">
                        <strong><?= t('acomptable_toolbar_title') ?></strong>
                        <small><?= sprintf(t('acomptable_toolbar_hint'), (int) $affiliations_count) ?></small>
                    </div>
                </div>
            </div>

            <?php if (empty($affiliations_list)): ?>
            <div class="ulif_acat_empty ulif_settings_reveal" style="--ulif-settings-delay: 120ms;">
                <div>
                    <div class="ulif_acat_empty__icon" aria-hidden="true"><i class="fa fa-folder-open-o"></i></div>
                    <strong><?= t('accounting_no_data') ?></strong>
                    <p><?= t('accounting_no_affiliation_message') ?></p>
                </div>
            </div>
            <?php else: ?>
            <div class="ulif_alist_panel ulif_settings_reveal" style="--ulif-settings-delay: 120ms;">
                <div class="ulif_alist_panel__head">
                    <div>
                        <h2><?= t('acomptable_table_title') ?></h2>
                        <p><?= t('acomptable_table_desc') ?></p>
                    </div>
                </div>
                <div class="ulif_alist_table_wrap ulif-comptable-table-card">
                    <table class="ulif_alist_table ulif-comptable-table">
                        <thead>
                            <tr>
                                <th><?= t('accounting_number') ?></th>
                                <th>ID</th>
                                <th><?= t('accounting_name') ?></th>
                                <th><?= t('accounting_affiliation_code') ?></th>
                                <th class="text-center"><?= t('accounting_prospects') ?></th>
                                <th class="text-center"><?= t('accounting_regularized') ?></th>
                                <th><?= t('accounting_commission') ?></th>
                                <th><?= t('accounting_total_amount') ?></th>
                                <th><?= t('accounting_last_payment') ?></th>
                                <th class="text-center"><?= t('accounting_action') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $i = 1; foreach ($affiliations_list as $affiliation):?>
                            <tr class="main-row">
                                <td><span class="ulif_alist_rank"><?= $i ?></span></td>
                                <td><?= $affiliation["principal"]["userid"] ?></td>
                                <td>
                                    <span class="ulif-admin-cell-title">
                                        <i class="fa fa-user" aria-hidden="true"></i>
                                        <span><?= htmlspecialchars($affiliation["principal"]["username"], ENT_QUOTES, 'UTF-8') ?></span>
                                    </span>
                                </td>
                                <td>
                                    <span class="js-more ulif-admin-cell-meta affiliate-code-link" code="<?= htmlspecialchars($affiliation["principal"]["code"], ENT_QUOTES, 'UTF-8') ?>" title="<?= t('accounting_view_details') ?>" style="cursor:pointer;">
                                        <i class="fa fa-folder-open-o" aria-hidden="true"></i>
                                        <?= htmlspecialchars($affiliation["principal"]["code"], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td class="text-center"><?= $affiliation["principal"]["n_prospect"] ?></td>
                                <td class="text-center"><?= $affiliation["principal"]["n_reg"] ?></td>
                                <td>1 000 FCFA</td>
                                <td>
                                    <span class="ulif-admin-cell-meta">
                                        <i class="fa fa-money" aria-hidden="true"></i>
                                        <?= number_format($affiliation["principal"]["montant_total"], 0, ',', ' ') ?> FCFA
                                    </span>
                                </td>
                                <td>
                                    <?= !empty($affiliation["principal"]["date"]) ? date("d/m/Y", strtotime($affiliation["principal"]["date"])) : t("accounting_none") ?>
                                </td>
                                <td class="text-center">
                                    <button type="button"
                                            class="btn btn-sm action-btn <?= ($affiliation["principal"]["montant_total"] <= 0) ? 'btn_add_dark' : 'btn_add' ?>"
                                            code="<?= htmlspecialchars($affiliation["principal"]["code"], ENT_QUOTES, 'UTF-8') ?>"
                                            montant="<?= $affiliation["principal"]["montant_total"] ?>"
                                            <?= ($affiliation["principal"]["montant_total"] <= 0) ? 'disabled' : '' ?>>
                                        <?php if ($affiliation["principal"]["montant_total"] <= 0): ?>
                                            <i class="fa fa-check"></i> <?= t("accounting_regularized_single") ?>
                                        <?php else: ?>
                                            <i class="fa fa-credit-card"></i> <?= t("pay") ?>
                                        <?php endif; ?>
                                    </button>
                                </td>
                            </tr>

                            <tr class="sub hide head <?= htmlspecialchars($affiliation["principal"]["code"], ENT_QUOTES, 'UTF-8') ?>-sub">
                                <td></td>
                                <td colspan="2"><strong><?= t("accounting_referred_prospects") ?></strong></td>
                                <td colspan="4"><strong><?= t("accounting_registration_date") ?></strong></td>
                                <td colspan="3" class="text-center"><strong><?= t("accounting_referral_status") ?></strong></td>
                            </tr>

                            <?php foreach ($affiliation as $aff):?>
                                <?php if (!isset($aff["code"])): ?>
                                    <tr class="sub hide <?= htmlspecialchars($affiliation["principal"]["code"], ENT_QUOTES, 'UTF-8') ?>-sub">
                                        <td></td>
                                        <td colspan="2"><?= htmlspecialchars($aff["nom"], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td colspan="4"><?= date("d/m/Y H:i", strtotime($aff["date"])) ?></td>
                                        <td colspan="3" class="text-center">
                                            <?php
                                                $is_reg = ($aff["regularized"] == "OUI" || $aff["regularized"] == 1 || $aff["regularized"] === "1");
                                            ?>
                                            <?= $is_reg ? t("accounting_validated") : t("accounting_pending") ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach;?>
                            <?php $i++; ?>
                        <?php endforeach;?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

        </section>
    </div>
</div>

<div id="myModal" class="custom-payout-modal">
    <div class="modal-backdrop-blur"></div>
    <div class="custom-modal-content">
        <div class="modal-header justify-content-between align-items-center">
            <h5 class="modal-title m-0">
                <i class="fa fa-check-square-o"></i> <?= t("accounting_validate_payment") ?>
            </h5>
            <button type="button" class="close-modal-btn" onclick="closeModal()" aria-label="Close">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <p class="mb-3"><?= t("accounting_validate_payment_help") ?></p>
            <form id="fsign_in" action="<?= 'update_affiliation' ?>" method="post">
                <div class="ulif_acat_field text-left">
                    <label for="paydate"><?= t("accounting_payment_date") ?></label>
                    <input name="paid_out_date" type="date" value="<?php echo $today; ?>" class="ulif_settings_input" id="paydate" required>
                </div>
                <div class="d-none">
                    <input name="web" type="hidden" value="1">
                    <input name="affiliated_code" id="aff_code" type="hidden" value="0">
                </div>
                <div class="mt-3">
                    <button class="ulif_settings_btn ulif_settings_btn--primary" style="width:100%;" type="submit">
                        <i class="fa fa-check" aria-hidden="true"></i>
                        <span><?= t("accounting_save_payment") ?></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    var page = document.querySelector('[data-ulif-settings]');
    if (page) {
        page.classList.add('is-ready');
    }

    function closeModal() {
        document.getElementById("myModal").style.display = "none";
    }
    window.closeModal = closeModal;

    var cbox = document.querySelectorAll(".action-btn");
    for (var i = 0; i < cbox.length; i++) {
        cbox[i].addEventListener("click", function () {
            var code = this.getAttribute("code");
            var montant = parseFloat(this.getAttribute("montant"));
            if (montant <= 0) {
                alert(<?= json_encode(t("Vous avez déjà régularisé cet utilisateur...")) ?>);
            } else {
                document.getElementById("myModal").style.display = "flex";
                document.getElementById("aff_code").value = code;
            }
        });
    }

    window.onclick = function (event) {
        var modal = document.getElementById("myModal");
        if (event.target == modal) {
            modal.style.display = "none";
        }
    };

    var morebuttons = document.querySelectorAll(".js-more");
    for (var j = 0; j < morebuttons.length; j++) {
        morebuttons[j].addEventListener("click", function () {
            var code2 = this.getAttribute("code");
            var more = document.querySelectorAll("." + code2 + "-sub");
            for (var u = 0; u < more.length; u++) {
                more[u].classList.toggle("hide");
            }
        });
    }
})();
</script>
