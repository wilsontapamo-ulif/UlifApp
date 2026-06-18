<div class="offset-md-2 col-sm-12 col-md-10">
    <div class="content_userspace w-100 h-100">

        <?php if(isset($_SESSION["message"])):?>
        <div class="row mb-3">
            <div class="text-center bg-success text-white col-sm-12 rounded shadow-sm p-3" style="font-size: medium; font-weight: 700;">
                <?=$_SESSION["message"]?>
            </div>
        </div>
        <?php
            unset($_SESSION["message"]);
            endif;
        ?>

        <div class="row justify-content-center mt-4">
            <div class="col-md-6">
                <div class="card p-4" style="border-radius: 20px; border: 2px solid var(--ulif-primary); box-shadow: 0 8px 25px rgba(224, 150, 32, 0.08); background-color: #FFFFFF;">
                    <div class="text-center mb-4">
                        <span class="badge badge-pill mb-2" style="background-color: var(--ulif-primary); color: #FFFFFF; font-weight: 700; padding: 6px 12px;"><?=isset($plan) ? strtoupper($plan->nom_plan) : 'ABONNEMENT'?></span>
                        <h3 class="font-weight-bold mt-2" style="color: var(--ulif-text-dark);"><?=$prix?> <?=$devise?></h3>
                        <p class="text-muted" style="font-size: 13px;">Accès à tous les modules ULiF</p>
                    </div>

                    <hr style="opacity: 0.1;">

                    <!-- Paiement Mobile -->
                    <form id="fsign" action="<?='pay_version'?>" method="post">
                        <h6 class="font-weight-bold mb-3" style="color: var(--ulif-text-dark);"><i class="fa fa-mobile mr-2" style="color: var(--ulif-primary);"></i> Paiement Mobile</h6>

                        <div class="form-group">
                            <label for="operator" class="text-muted" style="font-size: 13px;"><?=t("operator")?></label>
                            <div class="d-flex" style="gap: 20px;">
                                <div class="form-check">
                                    <input type="radio" id="orange" name="operator" value="Orange" required>
                                    <label for="orange">Orange</label>
                                </div>
                                <div class="form-check">
                                    <input type="radio" id="mtn" name="operator" value="MTN">
                                    <label for="mtn">MTN</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="telephone" class="text-muted" style="font-size: 13px;"><?=t("payment_mobile_number_label")?></label>
                            <input name="telephone" type="tel" class="form-control" id="telephone" placeholder="<?=t("payment_mobile_number_placeholder")?>" value="<?=$_SESSION['telephone']?>" required pattern="[0-9]{9}" style="border-radius: 12px; padding: 10px; border: 1px solid #E0DDD8;">
                            <small class="form-text text-muted">Ex: 6** *** ***</small>
                        </div>

                        <?php 
                        $session_aff_code = isset($_SESSION['affiliation_code']) ? $_SESSION['affiliation_code'] : ''; 
                        $has_aff = !empty($session_aff_code);
                        ?>
                        <div class="form-check mb-2">
                            <input name="affiliation" type="checkbox" class="form-check-input" id="affiliation" onclick="toggleAffiliationField()" <?= $has_aff ? 'checked' : '' ?>>
                            <label class="form-check-label text-muted" style="font-size: 13px;" for="affiliation"><?=t("payment_have_affiliation_code")?></label>
                        </div>

                        <div class="form-group" id="affiliation-code-group" style="display: <?= $has_aff ? 'block' : 'none' ?>;">
                            <input name="affiliated_code" type="text" class="form-control" id="codeAffiliation" placeholder="<?=t("payment_affiliation_code_placeholder")?>" value="<?= htmlspecialchars($session_aff_code) ?>" <?= $has_aff ? 'required' : 'disabled' ?> style="border-radius: 12px; padding: 10px; border: 1px solid #E0DDD8;">
                        </div>

                        <input type="hidden" name="web" value="1">
                        <input type="hidden" name="id_plan" value="<?=$id_plan?>">
                        <input type="hidden" name="prix" value="<?=$prix?>">
                        <input type="hidden" name="reduction" value="0">
                        <input type="hidden" name="type" value="adhesion">
                        <input type="hidden" name="id_module" value="<?=$_SESSION['id_user']?>">
                        <input type="hidden" name="version" value="<?=$version?>">

                        <button type="submit" class="btn btn-block font-weight-bold mt-3" style="background-color: var(--ulif-primary); color: #FFFFFF; border-radius: 12px; padding: 12px;">
                            <i class="fa fa-check-circle mr-2"></i> <?=t("pay")?>
                        </button>
                    </form>

                    <hr style="opacity: 0.1;">

                    <!-- Paiement par Carte -->
                    <h6 class="font-weight-bold mb-3" style="color: var(--ulif-text-dark);"><i class="fa fa-credit-card mr-2" style="color: var(--ulif-primary);"></i> Paiement par Carte</h6>
                    <form action="<?=base_url()?>handleStripePayment<?=$id_plan > 1 ? '2' : ''?>" method="post">
                        <input name="type" type="hidden" value="adhesion">
                        <input name="id_module" type="hidden" value="<?=$_SESSION['id_user']?>">
                        <input type="hidden" name="data_id" value="0">
                        <input type="hidden" name="id_plan" value="<?=$id_plan?>">
                        <input type="hidden" name="version" value="adhesion">
                        <input type="hidden" name="web" value="1">
                        <button type="submit" class="btn btn-outline-secondary btn-block font-weight-bold" style="border-radius: 12px; padding: 12px;">
                            <i class="fa fa-credit-card mr-2"></i> Payer par Carte (<?=$prix?> <?=$devise?>)
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function toggleAffiliationField() {
    const checkbox = document.getElementById('affiliation');
    const affiliationCodeGroup = document.getElementById('affiliation-code-group');
    const codeAffiliationInput = document.getElementById('codeAffiliation');
    if (checkbox.checked) {
        affiliationCodeGroup.style.display = 'block';
        codeAffiliationInput.required = true;
        codeAffiliationInput.disabled = false;
    } else {
        affiliationCodeGroup.style.display = 'none';
        codeAffiliationInput.required = false;
        codeAffiliationInput.disabled = true;
        codeAffiliationInput.value = '';
    }
}
<?php if (!$has_aff): ?>
document.getElementById('codeAffiliation').disabled = true;
<?php endif; ?>
</script>
