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

                        <h5 class="text-center text-secondary">Mise à jour de votre plan d'adhésion  <strong><?=isset($plan) ? $plan->nom_plan : t("annuel")?></strong></h5>



                        <div class="form-group">

                            <label for="prix"> Coût de la migration</label>

                            <input name="prix_visible" type="text" class="form-control" id="prix" aria-describedby="prixHelp" value="<?=$prix?> <?=$devise?>" disabled>

                        </div>



                        <div class="form-group">

                            <label for="telephone">Numéro OM/MOMO pour effectuer le paiement</label>

                            <input name="telephone" type="tel" class="form-control" id="telephone" aria-describedby="phonelHelp" placeholder="Entrez le numéro mobile du paiement" value="<?=$_SESSION['telephone']?>" required pattern="[0-9]{9}">

                            <small id="phoneHelp" class="form-text text-muted">Ex: 655598819</small>

                        </div>

                        <div class="input-field col s12">

                            <input name="web" id="" type="hidden" value="1">

                            <input name="id_plan" id="" type="hidden" value="<?=$id_plan?>">

                            <input name="prix" id="" type="hidden" value="<?=$prix?>">

                            <input name="reduction" id="" type="hidden" value="0">

                            <input name="type" id="" type="hidden" value="adhesion">

                            <input name="id_module" id="" type="hidden" value="<?=$_SESSION['id_user']?>">

                            <input name="version" id="" type="hidden" value="<?=$version?>">



                        </div>

                        <button type="submit" class="btn btn_form bg-success"><i class="fa fa-check-circle"></i> Payer</button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

