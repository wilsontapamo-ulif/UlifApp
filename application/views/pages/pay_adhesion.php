<div class="bg_principal">

    <div class="container">



        <?php if(isset($_SESSION["message"])):?>

            <div class="row">

                <div class="mt-3 p-3 text-center bg-info text-white col-sm-12 col-md-8 offset-md-2" style="font-size: medium;">

                    <?=$_SESSION["message"]?>

                </div>

            </div>

        <?php endif;?>

        <?php

            if(isset($_SESSION["message"]))

                unset($_SESSION["message"]);

        ?>







        <div class="row">

            <div class="col-sm-10 offset-sm-1 col-md-8 offset-md-2">

                <div class="row ombre bg-white">

                    <form id="fsign" action="<?='pay_version'?>" method="post" class="form_connexion col-sm-12">

                     <!--                        --><?//= 'Le prix est : '.$prix ?>

                        <h5 class="text-center text-secondary"><?=t("payment_membership_update_title")?> <strong><?=isset($plan) ? $plan->nom_plan : t("annual")?></strong></h5>

                        <div class="form-group">

                            <label for="prix"><?=t("payment_migration_cost")?></label>

                            <input name="prix_visible" type="text" class="form-control" id="prix" aria-describedby="prixHelp" value="<?=$prix?> <?=$devise?>" disabled>

                        </div>



                        <div class="form-group">

			                <label for="operator"><?=t("operator")?></label>

			                <div>
                                    <input type="radio" id="orange" name="operator" value="Orange" required>
                                    <label for="orange">Orange</label>
                            </div>

                            <div>
                                    <input type="radio" id="mtn" name="operator" value="MTN">
                                    <label for="mtn">MTN</label>
                            </div>


                            <label for="telephone"><?=t("payment_mobile_number_label")?></label>

                            <input name="telephone" type="tel" class="form-control" id="telephone" aria-describedby="phonelHelp" placeholder="<?=t("payment_mobile_number_placeholder")?>" value="<?=$_SESSION['telephone']?>" required pattern="[0-9]{9}">

                            <small id="phoneHelp" class="form-text text-muted">Ex: 6** *** ***</small>

                            <small id="phoneHelp2" class="form-text text-muted"><?=t("payment_mobile_number_note")?></small>

                        </div>

<!-- ULiF Phaz2 MEFOHO LAURA 09/10/2024 -->
<!-- ULiF : Correctif affiliation par session Wilson Tapamo -->
                        <?php 
                        $session_aff_code = isset($_SESSION['affiliation_code']) ? $_SESSION['affiliation_code'] : ''; 
                        $has_aff = !empty($session_aff_code);
                        ?>

                        <div class="form-check">
                            <input name="affiliation" type="checkbox" class="form-check-input" id="affiliation" onclick="toggleAffiliationField()" <?= $has_aff ? 'checked' : '' ?>>
                            <label class="form-check-label" for="affiliation"><?=t("payment_have_affiliation_code")?></label>
                        </div>

                        <div class="form-group" id="affiliation-code-group" style="display: <?= $has_aff ? 'block' : 'none' ?>;">
                               <label for="code"><?=t("Code d'affiliation")?></label>
                               <input name="affiliated_code" type="text" class="form-control" id="codeAffiliation" aria-describedby="codeAffiliation" placeholder="<?=t("payment_affiliation_code_placeholder")?>" value="<?= htmlspecialchars($session_aff_code) ?>" <?= $has_aff ? 'required' : 'disabled' ?>>
                        </div>

                                <script>
                                    function toggleAffiliationField() {
                                        const checkbox = document.getElementById('affiliation');
                                        const affiliationCodeGroup = document.getElementById('affiliation-code-group');
                                        const codeAffiliationInput = document.getElementById('codeAffiliation');
                                        
                                        if (checkbox.checked) {
                                            // Affiche la case et rend la saisie obligatoire
                                            affiliationCodeGroup.style.display = 'block';
                                            codeAffiliationInput.required = true;
                                            codeAffiliationInput.disabled = false;
                                        } else {
                                            // Cache la case et désactive le champ pour le rendre non-remplissable
                                            affiliationCodeGroup.style.display = 'none';
                                            codeAffiliationInput.required = false;
                                            codeAffiliationInput.disabled = true;
                                            codeAffiliationInput.value = ''; // Efface le contenu si décoché
                                        }
                                    }

                                    // Initialisation : s'assurer que le champ est configuré correctement si aucun code n'est pré-rempli
                                    <?php if (!$has_aff): ?>
                                    document.getElementById('codeAffiliation').disabled = true;
                                    <?php endif; ?>
                                </script>


                        <div class="input-field col s12">

                            <input name="web" id="" type="hidden" value="1">

                            <input name="id_plan" id="" type="hidden" value="<?=$id_plan?>">

                            <input name="prix" id="" type="hidden" value="<?=$prix?>">

                            <input name="reduction" id="" type="hidden" value="0">

                            <input name="type" id="" type="hidden" value="adhesion">

                            <input name="id_module" id="" type="hidden" value="<?=$_SESSION['id_user']?>">

                            <input name="version" id="" type="hidden" value="<?=$version?>">



                        </div>

                        <button type="submit" class="btn btn_form bg-success"><i class="fa fa-check-circle"></i> <?=t("pay")?></button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
