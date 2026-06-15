<div class="offset-md-2 col-sm-12 col-md-10 px-md-4 py-3">
    <?php if($flash_message !=""):?>
    <div class="row">
        <div class="mt-3 text-center bg-success text-white col-sm-12 rounded shadow-sm p-3 col-md-8 offset-md-2"
            style="font-size: medium; font-weight: bold; border-radius: 12px !important; box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.2) !important;">
            <i class="fa fa-check-circle mr-2"></i> <?=$flash_message?>
        </div>
    </div>
    <?php endif;?>

    <div class="d-flex flex-md-row flex-column justify-content-between align-items-md-center align-items-start mb-4">
        <div>
            <h4 class="titre_user_space m-0 font-weight-bold text-dark"><i class="fa fa-university text-gold mr-2"></i> <?=t("affiliations_table")?></h4>
            <p class="text-muted small m-0 mt-1"><?=t("accounting_affiliation_subtitle")?></p>
        </div>
    </div>

    <!-- Dynamic Stats Section -->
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
    <div class="row mb-4 w-100 mx-0">
        <!-- Card 1: Total Prospects -->
        <div class="col-lg-3 col-md-6 col-sm-12 mb-3 px-1">
            <div class="card border-0 shadow-sm stat-card w-100">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="stat-icon-box bg-gold-light mr-3">
                        <i class="fa fa-users text-gold"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small m-0"><?=t("accounting_total_prospects")?></h6>
                        <h4 class="font-weight-bold m-0 text-dark"><?= number_format($total_prospects, 0, ',', ' ') ?></h4>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Card 2: Total Validated -->
        <div class="col-lg-3 col-md-6 col-sm-12 mb-3 px-1">
            <div class="card border-0 shadow-sm stat-card w-100">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="stat-icon-box bg-success-light mr-3">
                        <i class="fa fa-check-circle text-success"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small m-0"><?=t("accounting_validated_paid")?></h6>
                        <h4 class="font-weight-bold m-0 text-dark"><?= number_format($total_reg, 0, ',', ' ') ?></h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 3: Paid Commissions -->
        <div class="col-lg-3 col-md-6 col-sm-12 mb-3 px-1">
            <div class="card border-0 shadow-sm stat-card w-100">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="stat-icon-box bg-info-light mr-3">
                        <i class="fa fa-money text-info"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small m-0"><?=t("accounting_paid_commissions")?></h6>
                        <h4 class="font-weight-bold m-0 text-dark"><?= number_format($total_paid, 0, ',', ' ') ?> <span class="small font-weight-normal text-muted" style="font-size: 10px;">FCFA</span></h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 4: Unpaid Commissions -->
        <div class="col-lg-3 col-md-6 col-sm-12 mb-3 px-1">
            <div class="card border-0 shadow-sm stat-card w-100">
                <div class="card-body p-3 d-flex align-items-center">
                    <div class="stat-icon-box bg-danger-light mr-3">
                        <i class="fa fa-hourglass-half text-danger"></i>
                    </div>
                    <div>
                        <h6 class="text-muted small m-0"><?=t("accounting_pending")?></h6>
                        <h4 class="font-weight-bold m-0 text-dark"><?= number_format($total_unpaid, 0, ',', ' ') ?> <span class="small font-weight-normal text-muted" style="font-size: 10px;">FCFA</span></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if (empty($affiliations)): ?>
        <div class="card border-0 shadow-sm text-center p-5 table-card">
            <div class="card-body py-5">
                <div class="empty-state-icon mb-4">
                    <i class="fa fa-folder-open-o fa-3x text-gold"></i>
                </div>
                <h5 class="font-weight-bold text-dark mb-2"><?=t("accounting_no_data")?></h5>
                <p class="text-muted m-0"><?=t("accounting_no_affiliation_message")?></p>
            </div>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm table-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-align-middle m-0">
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
                            <td class="font-weight-bold text-secondary"><?= $i ?></td>
                            <td><span class="badge badge-light px-2 py-1"><?= $affiliation["principal"]["userid"] ?></span></td>
                            <td class="font-weight-bold text-dark"><?= $affiliation["principal"]["username"] ?></td>
                            <td>
                                <span class="js-more affiliate-code-badge" code="<?= $affiliation["principal"]["code"] ?>" title="<?=t("accounting_view_details")?>">
                                    <i class="fa fa-folder-open-o mr-1 text-gold"></i> <?= $affiliation["principal"]["code"] ?>
                                </span>
                            </td>
                            <td class="text-center font-weight-bold"><?= $affiliation["principal"]["n_prospect"] ?></td>
                            <td class="text-center font-weight-bold text-success"><?= $affiliation["principal"]["n_reg"] ?></td>
                            <td>1 000 FCFA</td>
                            <td class="font-weight-bold text-gold">
                                <?= number_format($affiliation["principal"]["montant_total"], 0, ',', ' ') ?> FCFA
                            </td>
                            <td>
                                <span class="text-muted small">
                                    <?= !empty($affiliation["principal"]["date"]) ? date("d/m/Y", strtotime($affiliation["principal"]["date"])) : t("accounting_none") ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm action-btn <?= ($affiliation["principal"]["montant_total"] <= 0) ? 'btn-paid' : 'btn-pay' ?>" 
                                        code="<?= $affiliation["principal"]["code"] ?>" 
                                        montant="<?= $affiliation["principal"]["montant_total"] ?>">
                                    <?php if ($affiliation["principal"]["montant_total"] <= 0): ?>
                                        <i class="fa fa-check mr-1"></i> <?=t("accounting_regularized_single")?>
                                    <?php else: ?>
                                        <i class="fa fa-credit-card mr-1"></i> <?= t("pay") ?>
                                    <?php endif; ?>
                                </button>
                            </td>
                        </tr>
                        
                        <!-- Sub details headers -->
                        <tr class="sub hide head <?= $affiliation["principal"]["code"] ?>-sub">
                            <td></td>
                            <td colspan="2" class="small font-weight-bold text-uppercase tracking-wider"><?=t("accounting_referred_prospects")?></td>
                            <td colspan="4" class="small font-weight-bold text-uppercase tracking-wider"><?=t("accounting_registration_date")?></td>
                            <td colspan="3" class="small font-weight-bold text-uppercase tracking-wider text-center"><?=t("accounting_referral_status")?></td>
                        </tr>
                        
                        <?php $u = 1; foreach ($affiliation as $aff):?>
                            <?php if(!isset($aff["code"])): ?>
                                <tr class="sub hide <?= $affiliation["principal"]["code"] ?>-sub">
                                    <td></td>
                                    <td colspan="2" class="text-secondary font-weight-bold"><?= $aff["nom"] ?></td>
                                    <td colspan="4" class="text-muted small"><?= date("d/m/Y H:i", strtotime($aff["date"])) ?></td>
                                    <td colspan="3" class="text-center">
                                        <span class="badge <?= ($aff["regularized"] == "OUI") ? 'badge-success' : 'badge-warning' ?> px-3 py-1">
                                            <?= ($aff["regularized"] == "OUI") ? t("accounting_validated") : t("accounting_pending") ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endif; ?>
                            <?php $u++; ?>
                        <?php endforeach;?>
                        <?php $i++; ?>
                    <?php endforeach;?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php endif; ?>

    <!-- Modernized Custom Payout Modal -->
    <?php 
        $month = date('m');
        $day = date('d');
        $year = date('Y');
        $today = $year . '-' . $month . '-' . $day;
    ?>
    <div id="myModal" class="custom-payout-modal">
        <div class="modal-backdrop-blur"></div>
        <div class="custom-modal-content card border-0 shadow-lg">
            <div class="modal-header border-0 pb-0 justify-content-between align-items-center">
                <h5 class="font-weight-bold text-dark m-0"><i class="fa fa-check-square-o text-success mr-2"></i> <?= t("accounting_validate_payment")?></h5>
                <button type="button" class="close-modal-btn" onclick="closeModal()">
                    <i class="fa fa-times"></i>
                </button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted small text-left mb-4"><?= t("accounting_validate_payment_help")?></p>
                
                <form id="fsign_in" action="<?='update_affiliation'?>" method="post">
                    <div class="form-group text-left">
                        <label for="paydate" class="small text-secondary font-weight-bold"><?=t("accounting_payment_date")?></label>
                        <input name="paid_out_date" type="date" value="<?php echo $today; ?>" class="form-control payout-date-input" id="paydate" required>
                    </div>
                    
                    <div class="input-field col s12 d-none">
                        <input name="web" id="" type="hidden" value="1">
                        <input name="affiliated_code" id="aff_code" type="hidden" value="0">
                    </div>
                    
                    <div class="mt-4">
                        <button class="btn btn-block submit-payout-btn" type="submit">
                            <i class="fa fa-check mr-2"></i> <?=t("accounting_save_payment")?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.table-card {
    border-radius: 16px !important;
    border: 1px solid rgba(0, 0, 0, 0.08) !important;
    overflow: hidden;
}
.table thead th {
    background: #f8fafc !important;
    color: #475569 !important;
    font-weight: 700 !important;
    text-transform: uppercase;
    font-size: 11px;
    letter-spacing: 0.05em;
    border-bottom: 2px solid #e2e8f0 !important;
    border-top: none !important;
    padding: 16px 20px !important;
}
.table tbody td {
    padding: 16px 20px !important;
    font-size: 14px;
    vertical-align: middle !important;
    color: #334155;
    border-bottom: 1px solid #f1f5f9 !important;
}
.main-row {
    transition: all 0.2s ease;
}
.main-row:hover {
    background-color: #f8fafc !important;
}
.affiliate-code-badge {
    display: inline-flex;
    align-items: center;
    background: #eef2ff;
    color: #4f46e5;
    font-weight: 700;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.2s ease;
    border: 1px solid rgba(79, 70, 229, 0.1);
}
.affiliate-code-badge:hover {
    background: #4f46e5;
    color: white;
    transform: scale(1.02);
}
.text-gold {
    color: #4f46e5 !important;
}
.btn-pay {
    background: #e09620 !important;
    color: white !important;
    font-weight: 700;
    font-size: 12px;
    padding: 8px 16px !important;
    border-radius: 8px !important;
    transition: all 0.2s ease;
    box-shadow: 0 4px 6px -1px rgba(224, 150, 32, 0.2) !important;
    border: none !important;
}
.btn-pay:hover {
    background: #c68014 !important;
    transform: translateY(-1px);
    box-shadow: 0 10px 15px -3px rgba(224, 150, 32, 0.3) !important;
}
.btn-paid {
    background: #f1f5f9 !important;
    color: #94a3b8 !important;
    font-weight: 700;
    font-size: 12px;
    padding: 8px 16px !important;
    border-radius: 8px !important;
    border: 1px solid #e2e8f0 !important;
    cursor: not-allowed;
}
.sub td {
    background-color: #fcfcfc !important;
    font-size: 13px !important;
    padding: 10px 20px !important;
    border-bottom: 1px solid #f8fafc !important;
}
.sub.head td {
    background-color: #f1f5f9 !important;
    color: #64748b !important;
    font-weight: 700 !important;
    font-size: 11px !important;
    border-bottom: 2px solid #e2e8f0 !important;
    padding: 8px 20px !important;
}
.hide {
    display: none !important;
}

/* Modern Payout Modal Styling */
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
    background-color: rgba(15, 23, 42, 0.4);
    backdrop-filter: blur(6px);
    z-index: -1;
}
.custom-modal-content {
    background-color: #ffffff;
    border-radius: 20px !important;
    width: 100%;
    max-width: 440px;
    animation: modalFadeIn 0.3s ease-out;
}
@keyframes modalFadeIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.close-modal-btn {
    border: none;
    background: transparent;
    font-size: 20px;
    color: #94a3b8;
    cursor: pointer;
    transition: color 0.2s ease;
}
.close-modal-btn:hover {
    color: #475569;
}
.payout-date-input {
    background: #f8fafc !important;
    border: 1px solid #cbd5e1 !important;
    border-radius: 10px !important;
    font-size: 14px;
    font-weight: 500;
    color: #334155;
    padding: 10px 14px;
    height: auto !important;
}
.submit-payout-btn {
    background: #10b981 !important;
    border: none !important;
    border-radius: 10px !important;
    color: white !important;
    font-weight: 700;
    padding: 12px 20px;
    font-size: 14px;
    transition: all 0.2s ease;
    box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.2) !important;
}
.submit-payout-btn:hover {
    background: #059669 !important;
    transform: translateY(-1px);
    box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3) !important;
}
    /* Brand Warm Gold adjustments */
    .text-gold {
        color: #e09620 !important;
    }
    .affiliate-code-badge {
        background: rgba(224, 150, 32, 0.1) !important;
        color: #e09620 !important;
        border: 1px solid rgba(224, 150, 32, 0.15) !important;
    }
    .affiliate-code-badge:hover {
        background: #e09620 !important;
        color: white !important;
    }

    /* Stats Cards Styles */
    .stat-card {
        border-radius: 16px !important;
        border: 1px solid rgba(224, 150, 32, 0.1) !important;
        transition: all 0.25s ease;
        background: #ffffff;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px -6px rgba(224, 150, 32, 0.1) !important;
    }
    .stat-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .bg-gold-light {
        background: rgba(224, 150, 32, 0.1);
    }
    .text-gold {
        color: #e09620 !important;
    }
    .bg-success-light {
        background: rgba(16, 185, 129, 0.1);
    }
    .bg-info-light {
        background: rgba(6, 182, 212, 0.1);
    }
    .bg-danger-light {
        background: rgba(239, 68, 68, 0.1);
    }
    .empty-state-icon {
        width: 80px;
        height: 80px;
        background: rgba(224, 150, 32, 0.08);
        color: #e09620;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }
</style>

<script>
    // Close Modal Function
    function closeModal() {
        document.getElementById("myModal").style.display = "none";
    }

    const cbox = document.querySelectorAll(".action-btn");

    for (let i = 0; i < cbox.length; i++) {
        cbox[i].addEventListener("click", function() {
            let code = this.getAttribute("code");
            let montant = parseFloat(this.getAttribute("montant"));
            
            if(montant <= 0){
                alert("Vous avez déjà régularisé cet utilisateur...");
            }else{
                document.getElementById("myModal").style.display = "flex";
                document.getElementById("aff_code").value = code;
            }
        });
    }

    // Close Modal when clicking outside
    window.onclick = function(event) {
        let modal = document.getElementById("myModal");
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }

    // Toggle more element details
    const morebuttons = document.querySelectorAll(".js-more");

    for (let j = 0; j < morebuttons.length; j++) {
        morebuttons[j].addEventListener("click", function() {
            let code2 = this.getAttribute("code");
            let more = document.querySelectorAll("." + code2 + "-sub");
            for (let u = 0; u < more.length; u++) {
                more[u].classList.toggle("hide")
            }
        });
    }
</script>
