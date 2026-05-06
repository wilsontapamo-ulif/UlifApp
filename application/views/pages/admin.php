<div class="offset-md-2 col-sm-12 col-md-10">
    <div class="content_userspace w-100 h-100">
        <?php if($flash_message !=""):?>
            <div class="row">
                <div class="mt-3 text-center bg-success text-white col-sm-12 rounded shadow-sm p-1  col-md-8 offset-md-2" style="font-size: medium;">
                    <?=$flash_message?>
                </div>
            </div>
        <?php endif;?>
        <h5 class="col-sm-12 text-md-left text-center mt-0 ml-0 titre_form"><i class="fa fa-user"></i> Mettre à jour votre compte</h5>
        <div class="row bg-white rounded">
        <form id="fsign_in" action="<?='update_user'?>" method="post" class="form_connexion col-sm-12">
            <div class="form-row">
                <div class="col-sm-12 col-md-6 form-group">
                    <label for="exampleInputNom">Votre nom</label>
                    <input name="nom" type="text" class="form-control" id="exampleInputNom" aria-describedby="nomHelp" placeholder="Entrez votre nom" value="<?= $user->nom?>">
                </div>
                <div class="col-sm-12 col-md-6 form-group">
                    <label for="exampleInputpreNom">Votre prénom</label>
                    <input name="prenom" type="text" class="form-control" id="exampleInputPreNom" aria-describedby="prenomHelp" placeholder="Entrez votre prénom" value="<?= $user->prenom?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-sm-12 col-md-6">
                    <label for="exampleInputEmail1">Adresse e-mail</label>
                    <input name="email" type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Entrez email" value="<?= $user->email?>">
                </div>
                <div class="form-group col-sm-12 col-md-6">
                    <label for="exampleInputPhone">Numéro de téléphone</label>
                    <input name="telephone" type="tel" class="form-control" id="exampleInputPhone" aria-describedby="phonelHelp" placeholder="Entrez votre numéro" value="<?= $user->telephone?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-sm-12 col-md-6">
                    <label for="exampleInputPassword1">Mot de passe</label>
                    <input name="mdp" type="password" class="form-control" id="exampleInputPassword1" placeholder="Mot de passe">
                    <small id="passwordlHelp" class="form-text text-muted">Veuillez utiliser au moins 8 caractères.</small>
                </div>
                <div class="form-group col-sm-12 col-md-6">
                    <label for="exampleInputPassword2">Confirmation</label>
                    <input name="passcf" type="password" class="form-control" id="exampleInputPassword2" placeholder="Répétez le mot de passe">
                    <small id="passwordlHelp2" class="form-text text-muted">Veuillez reprendre votre mot de passe.</small>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-sm-12 col-md-6">
                    <label for="date_naissance">Date de naissance</label>
                    <input name="date_naissance" type="date" class="form-control" id="date_naissance" aria-describedby="dateNaissanceHelp" placeholder="Entrez votre date de naissance" value="<?= $user->date_naissance?>">
                </div>
                <div class="form-group col-sm-12 col-md-6">
                    <label for="exampleInputPays">Pays</label>
                    <input name="pays" type="text" class="form-control" id="exampleInputPays" aria-describedby="payslHelp" placeholder="Entrez votre Pays" value="<?= $user->pays?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-sm-12 col-md-6">
                    <label for="sexeControlSelect1">Sexe</label>
                    <select name="sexe" class="form-control" id="sexeControlSelect1" >
                        <option value="F" <?=($user->sexe == 'F')?"selected='selected'":''?> >Femme</option>
                        <option value="H" <?=($user->sexe == 'H')?"selected='selected'":''?> >Homme</option>
                    </select>
                </div>
                <div class="form-group col-sm-12 col-md-6">
                    <label for="exampleInputProfession">Profession</label>
                    <input name="profession" type="text" class="form-control" id="exampleInputProfession" aria-describedby="payslHelp" placeholder="Entrez votre Profession" value="<?= $user->profession?>">
                </div>
            </div>

            <div class="input-field col s12">
                <input name="web" id="" type="hidden" value="1">
                <input name="id_user" id="" type="hidden" value="<?= $user->id_user?>">
            </div>
            <button class="btn btn_form" type="submit">
                Mettre à jour
            </button>

        </form>
    </div>
    </div>
 </div>
