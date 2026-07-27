<div class="offset-md-2 col-sm-12 col-md-10">

    <div class="content_userspace w-100 h-100">

        <?php if($flash_message !=""):?>
            <div class="row">
                <div class="mt-3 text-center bg-success text-white col-sm-12 rounded shadow-sm p-1 col-md-8 offset-md-2" style="font-size: medium;">
                    <?=$flash_message?>
                </div>
            </div>
        <?php endif;?>

        <div class="row">
            <h5 class="col-sm-12 text-md-left text-center mt-0 ml-0 titre_form">
                <i class="fa fa-university"></i> <?=t("affiliations_table")?>
            </h5>
        </div>

        <?php
            $total_prospects = 0;
            $total_reg = 0;
            $total_unpaid = 0;
            if (!empty($affiliations)) {
                foreach ($affiliations as $affiliation) {
                    $total_prospects += $affiliation["principal"]["n_prospect"];
                    $total_reg += $affiliation["principal"]["n_reg"];
                    $total_unpaid += $affiliation["principal"]["montant_total"];
                }
            }
            $total_paid = ($total_reg * 1000) - $total_unpaid;
            if ($total_paid < 0) $total_paid = 0;
        ?>

        <!-- Admin UI : cartes stats — blanc + ombre + accent orange. -->
        <div class="row ulif-admin-stats-row ulif-comptable-stats">
            <div class="col p-2">
                <p class="rounded stats_box text-center col-sm-12 p-4">
                    <span class="ulif-admin-stat-value"><?= number_format($total_prospects, 0, ',', ' ') ?></span>
                    <span class="ulif-admin-stat-label"><?=t("accounting_total_prospects")?></span>
                </p>
            </div>
            <div class="col p-2">
                <p class="rounded stats_box text-center col-sm-12 p-4">
                    <span class="ulif-admin-stat-value"><?= number_format($total_reg, 0, ',', ' ') ?></span>
                    <span class="ulif-admin-stat-label"><?=t("accounting_validated_paid")?></span>
                </p>
            </div>
            <div class="col p-2">
                <p class="rounded stats_box text-center col-sm-12 p-4">
                    <span class="ulif-admin-stat-value"><?= number_format($total_paid, 0, ',', ' ') ?></span>
                    <span class="ulif-admin-stat-label"><?=t("accounting_paid_commissions")?> (FCFA)</span>
                </p>
            </div>
            <div class="col p-2">
                <p class="rounded stats_box text-center col-sm-12 p-4">
                    <span class="ulif-admin-stat-value"><?= number_format($total_unpaid, 0, ',', ' ') ?></span>
                    <span class="ulif-admin-stat-label"><?=t("accounting_pending")?> (FCFA)</span>
                </p>
            </div>
        </div>

        <div class="row mt-4">
            <?php if (empty($affiliations)): ?>
                <div class="col-sm-12 card rounded ulif-admin-table-card p-5 text-center">
                    <p class="mb-2">
                        <i class="fa fa-folder-open-o fa-2x" style="color: #E09620;"></i>
                    </p>
                    <h5 class="font-weight-bold mb-2"><?=t("accounting_no_data")?></h5>
                    <p class="mb-0"><?=t("accounting_no_affiliation_message")?></p>
                </div>
            <?php else: ?>
                <!-- Admin : wrapper + table style commun moderne (admin-tables.css). -->
                <div class="col-sm-12 table-responsive card rounded ulif-admin-table-card ulif-comptable-table-card">
                    <table class="table table-striped table-hover ulif-admin-table ulif-comptable-table">
                        <thead>
                            <tr>
                                <th><?=t("accounting_number")?></th>
                                <th>ID</th>
                                <th><?=t("accounting_name")?></th>
                                <th><?=t("accounting_affiliation_code")?></th>
                                <th class="text-center"><?=t("accounting_prospects")?></th>
                                <th class="text-center"><?=t("accounting_regularized")?></th>
                                <th><?=t("accounting_commission")?></th>
                                <th><?=t("accounting_total_amount")?></th>
                                <th><?=t("accounting_last_payment")?></th>
                                <th class="text-center"><?=t("accounting_action")?></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $i = 1; foreach ($affiliations as $affiliation):?>
                            <tr class="main-row">
                                <td><span class="ulif-admin-rank-badge"><?= $i ?></span></td>
                                <td><?= $affiliation["principal"]["userid"] ?></td>
                                <td>
                                    <span class="ulif-admin-cell-title">
                                        <i class="fa fa-user" aria-hidden="true"></i>
                                        <span><?= htmlspecialchars($affiliation["principal"]["username"], ENT_QUOTES, 'UTF-8') ?></span>
                                    </span>
                                </td>
                                <td>
                                    <span class="js-more ulif-admin-cell-meta affiliate-code-link" code="<?= htmlspecialchars($affiliation["principal"]["code"], ENT_QUOTES, 'UTF-8') ?>" title="<?=t("accounting_view_details")?>" style="cursor:pointer;">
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
                                            <i class="fa fa-check"></i> <?=t("accounting_regularized_single")?>
                                        <?php else: ?>
                                            <i class="fa fa-credit-card"></i> <?= t("pay") ?>
                                        <?php endif; ?>
                                    </button>
                                </td>
                            </tr>

                            <tr class="sub hide head <?= htmlspecialchars($affiliation["principal"]["code"], ENT_QUOTES, 'UTF-8') ?>-sub">
                                <td></td>
                                <td colspan="2"><strong><?=t("accounting_referred_prospects")?></strong></td>
                                <td colspan="4"><strong><?=t("accounting_registration_date")?></strong></td>
                                <td colspan="3" class="text-center"><strong><?=t("accounting_referral_status")?></strong></td>
                            </tr>

                            <?php foreach ($affiliation as $aff):?>
                                <?php if(!isset($aff["code"])): ?>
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
            <?php endif; ?>
        </div>

        <?php
            $month = date('m');
            $day = date('d');
            $year = date('Y');
            $today = $year . '-' . $month . '-' . $day;
        ?>
        <div id="myModal" class="custom-payout-modal">
            <div class="modal-backdrop-blur"></div>
            <div class="custom-modal-content">
                <div class="modal-header justify-content-between align-items-center">
                    <h5 class="modal-title m-0">
                        <i class="fa fa-check-square-o"></i> <?= t("accounting_validate_payment")?>
                    </h5>
                    <button type="button" class="close-modal-btn" onclick="closeModal()" aria-label="Close">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="mb-3"><?= t("accounting_validate_payment_help")?></p>
                    <form id="fsign_in" action="<?= 'update_affiliation' ?>" method="post">
                        <div class="form-group text-left">
                            <label for="paydate"><?=t("accounting_payment_date")?></label>
                            <input name="paid_out_date" type="date" value="<?php echo $today; ?>" class="form-control" id="paydate" required>
                        </div>
                        <div class="d-none">
                            <input name="web" type="hidden" value="1">
                            <input name="affiliated_code" id="aff_code" type="hidden" value="0">
                        </div>
                        <div class="mt-3">
                            <button class="btn btn_add btn-block" type="submit">
                                <i class="fa fa-check"></i> <?=t("accounting_save_payment")?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
/* Comptabilité : texte entier visible (stats + colonnes du tableau). */
.content_userspace .ulif-comptable-stats .stats_box {
    overflow: visible !important;
    min-height: 128px;
    height: auto !important;
}
.content_userspace .ulif-comptable-stats .ulif-admin-stat-value {
    white-space: nowrap;
}
.content_userspace .ulif-comptable-stats .ulif-admin-stat-label {
    display: block;
    white-space: normal !important;
    overflow: visible !important;
    text-overflow: unset !important;
    word-break: break-word;
    line-height: 1.35;
    max-width: 100%;
    padding: 0 4px;
}
.content_userspace .ulif-comptable-table-card.ulif-admin-table-card {
    overflow: auto !important;
    -webkit-overflow-scrolling: touch;
}
.content_userspace .ulif-comptable-table {
    width: max-content;
    min-width: 100%;
    table-layout: auto;
}
.content_userspace .ulif-comptable-table thead th {
    white-space: nowrap !important;
    line-height: 1.35;
    vertical-align: middle;
    padding-left: 0.85rem !important;
    padding-right: 0.85rem !important;
}
.content_userspace .ulif-comptable-table tbody td {
    white-space: nowrap;
    overflow: visible !important;
    text-overflow: unset !important;
}
.content_userspace .ulif-comptable-table tbody td:nth-child(3) {
    white-space: normal;
    min-width: 140px;
    max-width: 220px;
}
.content_userspace .ulif-comptable-table .ulif-admin-cell-title,
.content_userspace .ulif-comptable-table .ulif-admin-cell-meta {
    white-space: inherit;
    flex-wrap: nowrap;
    max-width: none;
}
.content_userspace .ulif-comptable-table .ulif-admin-cell-title {
    display: inline-flex;
    align-items: flex-start;
}
.content_userspace .ulif-comptable-table .action-btn {
    white-space: nowrap !important;
    line-height: 1.25;
    text-transform: none !important;
    max-width: none !important;
}
.hide {
    display: none !important;
}
.custom-payout-modal {
    display: none;
    position: fixed;
    z-index: 1050;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    justify-content: center;
    align-items: center;
    overflow: hidden;
    outline: 0;
}
.modal-backdrop-blur {
    position: absolute;
    width: 100%;
    height: 100%;
    background-color: rgba(17, 17, 17, 0.45);
    z-index: -1;
}
.custom-modal-content {
    background: #ffffff;
    border: 1px solid rgba(17, 17, 17, 0.12);
    border-radius: 14px;
    width: 100%;
    max-width: 440px;
    box-shadow: 0 20px 48px rgba(0, 0, 0, 0.18);
    overflow: hidden;
}
.close-modal-btn {
    border: none;
    background: transparent;
    font-size: 18px;
    color: #111111;
    cursor: pointer;
}
.close-modal-btn:hover {
    color: #E09620;
}
.content_userspace .ulif-admin-table tbody tr.sub td {
    background-color: rgba(224, 150, 32, 0.06) !important;
    font-size: 0.85rem !important;
}
.content_userspace .ulif-admin-table tbody tr.sub.head td {
    background-color: #111111 !important;
    color: #ffffff !important;
    font-size: 0.72rem !important;
    letter-spacing: 0.06em;
    text-transform: uppercase;
}
.content_userspace .ulif-admin-table tbody tr.sub.head td strong {
    color: #ffffff;
    font-weight: 700;
}
.content_userspace .ulif-comptable-table .action-btn.btn_add,
.content_userspace .ulif-comptable-table .action-btn.btn_add_dark {
    width: auto !important;
    padding: 0.45rem 0.85rem !important;
    font-size: 0.75rem !important;
}
.content_userspace .action-btn.btn_add_dark[disabled] {
    opacity: 0.65;
    cursor: not-allowed;
    transform: none !important;
}
</style>

<script>
    function closeModal() {
        document.getElementById("myModal").style.display = "none";
    }

    const cbox = document.querySelectorAll(".action-btn");
    for (let i = 0; i < cbox.length; i++) {
        cbox[i].addEventListener("click", function() {
            let code = this.getAttribute("code");
            let montant = parseFloat(this.getAttribute("montant"));
            if (montant <= 0) {
                alert("Vous avez déjà régularisé cet utilisateur...");
            } else {
                document.getElementById("myModal").style.display = "flex";
                document.getElementById("aff_code").value = code;
            }
        });
    }

    window.onclick = function(event) {
        let modal = document.getElementById("myModal");
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }

    const morebuttons = document.querySelectorAll(".js-more");
    for (let j = 0; j < morebuttons.length; j++) {
        morebuttons[j].addEventListener("click", function() {
            let code2 = this.getAttribute("code");
            let more = document.querySelectorAll("." + code2 + "-sub");
            for (let u = 0; u < more.length; u++) {
                more[u].classList.toggle("hide");
            }
        });
    }
</script>
