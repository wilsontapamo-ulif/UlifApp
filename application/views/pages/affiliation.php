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
            <h4 class="titre_user_space m-0 font-weight-bold text-dark"><i class="fa fa-users text-gold mr-2"></i> <?=t("Mon Espace Affiliation")?></h4>
            <p class="text-muted small m-0 mt-1">Suivez vos filleuls, vos commissions reçues et celles en attente de versement.</p>
        </div>
    </div>

    <?php if (empty($user->affiliated_code)): ?>
        <!-- Invitation to Generate Affiliate Code -->
        <div class="card border-0 shadow-sm rounded-lg p-5 text-center my-5 bg-white">
            <div class="d-flex justify-content-center align-items-center mb-4 mx-auto rounded-circle bg-gold-light" style="width: 90px; height: 90px;">
                <i class="fa fa-gift text-gold fa-3x animate-bounce"></i>
            </div>
            <h4 class="font-weight-bold text-dark mb-2">Rejoignez le programme d'affiliation ULIF.app</h4>
            <p class="text-muted mx-auto mb-4" style="max-width: 550px;">
                Gagnez des commissions exceptionnelles en recommandant notre plateforme à vos collègues et connaissances. Générez votre code unique dès maintenant et commencez à parrainer !
            </p>
            <a href="<?= base_url() ?>fr/u/settings" class="btn btn-gold text-white font-weight-bold px-4 py-2 rounded-pill shadow-sm" style="transition: all 0.2s;">
                <i class="fa fa-plus-circle mr-2"></i> Générer mon code d'affiliation
            </a>
        </div>
    <?php else: ?>
        <!-- Affiliate User stats & sharing section -->
        <?php
            $total_prospects = 0;
            $total_valides = 0;
            $sommes_recues = 0;
            if (!empty($affiliations_list)) {
                foreach ($affiliations_list as $aff) {
                    if ($aff["is_regularized"] == 1) {
                        $total_valides++;
                        $sommes_recues += $aff["paid_out_amount"];
                    } else {
                        $total_prospects++;
                    }
                }
            }
            $sommes_attendues = ($total_valides * 1000) - $sommes_recues;
            if ($sommes_attendues < 0) $sommes_attendues = 0;
            
            $aff_url = base_url() . "fr/u/pay?affiliation_code=" . $user->affiliated_code;
        ?>

        <!-- Dynamic Stats Cards -->
        <div class="row mb-4 w-100 mx-0">
            <!-- Card 1: Filleuls Prospects -->
            <div class="col-lg-3 col-md-6 col-sm-12 mb-3 px-1">
                <div class="card border-0 shadow-sm stat-card w-100">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="stat-icon-box bg-gold-light mr-3">
                            <i class="fa fa-user-plus text-gold"></i>
                        </div>
                        <div>
                            <h6 class="text-muted small m-0">Filleuls Prospects</h6>
                            <h4 class="font-weight-bold m-0 text-dark"><?= number_format($total_prospects, 0, ',', ' ') ?></h4>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Card 2: Filleuls Validés -->
            <div class="col-lg-3 col-md-6 col-sm-12 mb-3 px-1">
                <div class="card border-0 shadow-sm stat-card w-100">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="stat-icon-box bg-success-light mr-3">
                            <i class="fa fa-check-circle text-success"></i>
                        </div>
                        <div>
                            <h6 class="text-muted small m-0">Filleuls Validés</h6>
                            <h4 class="font-weight-bold m-0 text-dark"><?= number_format($total_valides, 0, ',', ' ') ?></h4>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Card 3: Sommes Reçues -->
            <div class="col-lg-3 col-md-6 col-sm-12 mb-3 px-1">
                <div class="card border-0 shadow-sm stat-card w-100">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="stat-icon-box bg-info-light mr-3">
                            <i class="fa fa-money text-info"></i>
                        </div>
                        <div>
                            <h6 class="text-muted small m-0">Sommes Reçues</h6>
                            <h4 class="font-weight-bold m-0 text-dark"><?= number_format($sommes_recues, 0, ',', ' ') ?> <span class="small font-weight-normal text-muted" style="font-size: 11px;">F CFA</span></h4>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Card 4: Sommes Attendues -->
            <div class="col-lg-3 col-md-6 col-sm-12 mb-3 px-1">
                <div class="card border-0 shadow-sm stat-card w-100">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="stat-icon-box bg-warning-light mr-3">
                            <i class="fa fa-clock-o text-warning"></i>
                        </div>
                        <div>
                            <!--ULPHAZ2-153 anguemnang commented. correct before uncommenting - 14.06.2026<h6 class="text-muted small m-0">Sommes Attendues</h6>
                            <h4 class="font-weight-bold m-0 text-dark">< ?= number_format($sommes_attendues, 0, ',', ' ') ?> <span class="small font-weight-normal text-muted" style="font-size: 11px;">F CFA</span></h4>-->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row w-100 mx-0">
            <!-- Left Side: Sharing widget -->
            <div class="col-lg-5 col-md-12 mb-4 px-1">
                <div class="card border-0 shadow-sm rounded-lg h-100 bg-white">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <div class="bg-gold-light d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 60px; height: 60px;">
                                <i class="fa fa-share-alt text-gold fa-lg"></i>
                            </div>
                            <h5 class="font-weight-bold text-dark m-0">Mon Code Affiliation</h5>
                            <p class="text-muted small">Partagez votre lien pour cumuler des gains</p>
                        </div>

                        <!-- Code display -->
                        <div class="bg-light rounded p-3 mb-4 text-center border-dashed" style="border: 2px dashed #ff9e04;">
                            <span class="d-block text-muted small text-uppercase font-weight-bold tracking-wider">Votre Code Unique</span>
                            <span class="h3 font-weight-bold text-gold my-2 d-inline-block" id="affCode"><?= htmlspecialchars($user->affiliated_code) ?></span>
                        </div>

                        <!-- Action Button: Copy link -->
                        <div class="form-group mb-4">
                            <label class="text-muted small font-weight-bold">Votre Lien d'Affiliation Personnel :</label>
                            <div class="input-group">
                                <input type="text" id="affLink" class="form-control bg-light border-0 py-2 small" readonly value="<?= $aff_url ?>">
                                <div class="input-group-append">
                                    <button class="btn btn-gold text-white font-weight-bold" type="button" onclick="copyAffLink()" id="btnCopy">
                                        <i class="fa fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Social shares -->
                        <div class="d-flex flex-column gap-2 mt-2">
                            <a href="https://api.whatsapp.com/send?text=Rejoignez-moi%20sur%20ULiF%20en%20utilisant%20mon%20code%20d%27affiliation%20<?= urlencode($user->affiliated_code) ?>%20:%20<?= urlencode($aff_url) ?>" 
                               target="_blank" 
                               class="btn btn-whatsapp text-white font-weight-bold w-100 py-2 rounded-pill shadow-sm mb-2"
                               style="background-color: #25d366; transition: all 0.2s;">
                                <i class="fa fa-whatsapp mr-2"></i> Partager sur WhatsApp
                            </a>
                            
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($aff_url) ?>" 
                               target="_blank" 
                               class="btn btn-facebook text-white font-weight-bold w-100 py-2 rounded-pill shadow-sm"
                               style="background-color: #1877f2; transition: all 0.2s;">
                                <i class="fa fa-facebook-official mr-2"></i> Partager sur Facebook
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Referrals table -->
            <div class="col-lg-7 col-md-12 mb-4 px-1">
                <div class="card border-0 shadow-sm rounded-lg h-100 bg-white">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                        <h5 class="font-weight-bold text-dark m-0"><i class="fa fa-user text-gold mr-2"></i> Mes Filleuls</h5>
                        <span class="badge badge-pill badge-gold text-white px-3 py-1 font-weight-bold" style="font-size: 11px;"><?= count($affiliations_list) ?> Filleul(s)</span>
                    </div>
                    <div class="card-body p-3">
                        <?php if (empty($affiliations_list)): ?>
                            <div class="text-center py-5">
                                <div class="text-muted mb-3">
                                    <i class="fa fa-user-times fa-3x opacity-5"></i>
                                </div>
                                <h6 class="font-weight-bold text-muted">Aucun parrainage enregistré pour le moment</h6>
                                <p class="text-muted small mb-0 mt-1">Partagez votre code ou votre lien pour attirer vos premiers filleuls !</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover table-borderless align-middle m-0">
                                    <thead>
                                        <tr class="text-muted uppercase font-weight-bold border-bottom" style="font-size: 11px;">
                                            <th class="py-3 px-3">Filleul</th>
                                            <th class="py-3 px-2">Date Inscription</th>
                                            <th class="py-3 px-2 text-center">Statut</th>
                                            <!--anguemnang commented - correct before uncommenting - 14.06.2026 <th class="py-3 px-2 text-right">Commission</th>-->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($affiliations_list as $aff): ?>
                                            <tr class="border-bottom" style="font-size: 13px;">
                                                <td class="py-3 px-3 font-weight-bold text-dark"><?= htmlspecialchars($aff["nom"]) ?></td>
                                                <td class="py-3 px-2 text-muted"><?= date("d/m/Y H:i", strtotime($aff["date"])) ?></td>
                                                <td class="py-3 px-2 text-center">
                                                    <?php if ($aff["is_regularized"] == 1): ?>
                                                        <span class="badge badge-pill badge-success px-2.5 py-1 font-weight-bold shadow-sm" style="font-size: 11px; border-radius: 20px;">Validé</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-pill badge-warning text-white px-2.5 py-1 font-weight-bold shadow-sm" style="font-size: 11px; border-radius: 20px; background-color: #ff9e04;">Prospect</span>
                                                    <?php endif; ?>
                                                </td>
                                                <!-- ULPHAZ2-153 anguemnang commented - correct before uncommenting - 14.06.2026 <td class="py-3 px-2 text-right font-weight-bold <?= $aff["is_regularized"] == 1 ? 'text-success' : 'text-muted' ?>">
                                                    < ?= $aff["is_regularized"] == 1 ? '+ 1 000' : '0' ?> F CFA
                                                    < ?php if ($aff["paid_out_amount"] > 0): ?>
                                                        <div class="small font-weight-normal text-muted" style="font-size: 10px;">
                                                            Versé le < ?= date("d/m/Y", strtotime($aff["paid_out_date"])) ?>
                                                        </div>   
                                                    < ?php elseif ($aff["is_regularized"] == 1): ?>
                                                        <div class="small font-weight-normal text-warning" style="font-size: 10px;">
                                                            En attente de versement
                                                        </div>
                                                    < ?php endif; ?>-->
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
    /* Styling elements alignment & brand gold colours */
    .text-gold {
        color: #e09620 !important;
    }
    .badge-gold {
        background-color: #e09620 !important;
    }
    .btn-gold {
        background-color: #e09620 !important;
        border-color: #e09620 !important;
    }
    .btn-gold:hover {
        background-color: #c98418 !important;
        border-color: #c98418 !important;
        transform: translateY(-2px);
    }
    .bg-gold-light {
        background-color: rgba(224, 150, 32, 0.1) !important;
    }
    .bg-success-light {
        background-color: rgba(40, 167, 69, 0.1) !important;
    }
    .bg-info-light {
        background-color: rgba(23, 162, 184, 0.1) !important;
    }
    .bg-warning-light {
        background-color: rgba(255, 193, 7, 0.1) !important;
    }
    .stat-card {
        border-radius: 12px;
        transition: all 0.25s ease;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05) !important;
    }
    .stat-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }
    .animate-bounce {
        animation: bounce 2s infinite;
    }
    @keyframes bounce {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-10px);
        }
    }
</style>

<script>
    function copyAffLink() {
        var copyText = document.getElementById("affLink");
        copyText.select();
        copyText.setSelectionRange(0, 99999); // For mobile devices
        
        try {
            document.execCommand("copy");
            var btn = document.getElementById("btnCopy");
            var oldHtml = btn.innerHTML;
            btn.innerHTML = "<i class='fa fa-check'></i> Copié !";
            btn.classList.remove("btn-gold");
            btn.classList.add("btn-success");
            
            setTimeout(function() {
                btn.innerHTML = "<i class='fa fa-copy'></i>";
                btn.classList.remove("btn-success");
                btn.classList.add("btn-gold");
            }, 2000);
        } catch (err) {
            console.error('Erreur de copie: ', err);
        }
    }
</script>
