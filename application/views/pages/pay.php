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
                        <h5 class="text-center text-secondary">Achat de la version <?=$version?> du module <strong> <?=$module->titre_module?></strong></h5>

                        <div class="form-group">
                            <label for="prix"> Prix de l'article </label>
                            <input type="number" class="form-control" id="prix" aria-describedby="prixHelp" value="<?=$module->prix?>" disabled>
                        </div>

                        <div class="form-group">
                            <label for="prix"> Montant avec réduction</label>
                            <input name="prix_visible" type="number" class="form-control" id="prix" aria-describedby="prixHelp" value="<?=$prix?>" disabled>
                        </div>

                        <div class="form-group">
                            <label for="exampleInputEmail1">Adresse e-mail de reception</label>
                            <input name="email" type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Entrez votre email" value="<?=$_SESSION['email']?>" required>
                        </div>

                        <div class="form-group">
                            <label for="telephone">Numéro OM/MOMO pour effectuer le paiement</label>
                            <input name="telephone" type="tel" class="form-control" id="telephone" aria-describedby="phonelHelp" placeholder="Entrez le numéro mobile du paiement" value="<?=$_SESSION['telephone']?>" required pattern="[0-9]{9}">
                            <small id="phoneHelp" class="form-text text-muted">Ex: 655598819</small>
                        </div>
                        <div class="input-field col s12">
                            <input name="web" id="" type="hidden" value="1">
                            <input name="reduction" id="" type="hidden" value="50">
                            <input name="type" id="" type="hidden" value="livre">
                            <input name="id_module" id="" type="hidden" value="<?=$module->id_module?>">
                            <input name="version" id="" type="hidden" value="<?=$version?>">
                            <input name="prix" id="" type="hidden" value="<?=$prix?>">

                        </div>
                        <button type="submit" class="btn btn_form bg-success"><i class="fa fa-check-circle"></i> Payer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
