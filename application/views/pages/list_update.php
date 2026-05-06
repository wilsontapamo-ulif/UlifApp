<div class="offset-md-2 col-sm-12 col-md-10">
    <div class="content_userspace w-100 h-100">
        <?php if($flash_message !=""):?>
            <div class="row">
                <div class="mt-3 text-center bg-success text-white col-sm-12 rounded shadow-sm p-1  col-md-8 offset-md-2" style="font-size: medium;">
                    <?=$flash_message?>
                </div>
            </div>
        <?php endif;?>
        <?php
        $pays = array("Afghanistan", "Albania", "Algeria", "American Samoa", "Andorra", "Angola", "Anguilla", "Antarctica", "Antigua and Barbuda", "Argentina", "Armenia", "Aruba", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bermuda", "Bhutan", "Bolivia", "Bosnia and Herzegowina", "Botswana", "Bouvet Island", "Brazil", "British Indian Ocean Territory", "Brunei Darussalam", "Bulgaria", "Burkina Faso", "Burundi", "Cambodia", "Cameroon", "Canada", "Cape Verde", "Cayman Islands", "Central African Republic", "Chad", "Chile", "China", "Christmas Island", "Cocos (Keeling) Islands", "Colombia", "Comoros", "Congo", "Congo, the Democratic Republic of the", "Cook Islands", "Costa Rica", "Cote d'Ivoire", "Croatia (Hrvatska)", "Cuba", "Cyprus", "Czech Republic", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "East Timor", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Ethiopia", "Falkland Islands (Malvinas)", "Faroe Islands", "Fiji", "Finland", "France", "France Metropolitan", "French Guiana", "French Polynesia", "French Southern Territories", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Gibraltar", "Greece", "Greenland", "Grenada", "Guadeloupe", "Guam", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Heard and Mc Donald Islands", "Holy See (Vatican City State)", "Honduras", "Hong Kong", "Hungary", "Iceland", "India", "Indonesia", "Iran (Islamic Republic of)", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Korea, Democratic People's Republic of", "Korea, Republic of", "Kuwait", "Kyrgyzstan", "Lao, People's Democratic Republic", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libyan Arab Jamahiriya", "Liechtenstein", "Lithuania", "Luxembourg", "Macau", "Macedonia, The Former Yugoslav Republic of", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Martinique", "Mauritania", "Mauritius", "Mayotte", "Mexico", "Micronesia, Federated States of", "Moldova, Republic of", "Monaco", "Mongolia", "Montserrat", "Morocco", "Mozambique", "Myanmar", "Namibia", "Nauru", "Nepal", "Netherlands", "Netherlands Antilles", "New Caledonia", "New Zealand", "Nicaragua", "Niger", "Nigeria", "Niue", "Norfolk Island", "Northern Mariana Islands", "Norway", "Oman", "Pakistan", "Palau", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Pitcairn", "Poland", "Portugal", "Puerto Rico", "Qatar", "Reunion", "Romania", "Russian Federation", "Rwanda", "Saint Kitts and Nevis", "Saint Lucia", "Saint Vincent and the Grenadines", "Samoa", "San Marino", "Sao Tome and Principe", "Saudi Arabia", "Senegal", "Seychelles", "Sierra Leone", "Singapore", "Slovakia (Slovak Republic)", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "South Georgia and the South Sandwich Islands", "Spain", "Sri Lanka", "St. Helena", "St. Pierre and Miquelon", "Sudan", "Suriname", "Svalbard and Jan Mayen Islands", "Swaziland", "Sweden", "Switzerland", "Syrian Arab Republic", "Taiwan, Province of China", "Tajikistan", "Tanzania, United Republic of", "Thailand", "Togo", "Tokelau", "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Turks and Caicos Islands", "Tuvalu", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States", "United States Minor Outlying Islands", "Uruguay", "Uzbekistan", "Vanuatu", "Venezuela", "Vietnam", "Virgin Islands (British)", "Virgin Islands (U.S.)", "Wallis and Futuna Islands", "Western Sahara", "Yemen", "Yugoslavia", "Zambia", "Zimbabwe");
        ?>
        <h5 class="titre_form text-center"><i class="fa fa-user"></i> Mettre à jour un compte</h5>
        <div class="row arriere_form ombre">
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
                    <label for="paysControlSelect1">Pays</label>
                    <select name="pays" class="form-control" id="paysControlSelect1" required>
                        <?php foreach ($pays as $pay):?>
                            <option value="<?=$pay?>" <?=($user->pays == $pay)?"selected='selected'":''?>><?=$pay?></option>
                        <?php endforeach;?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-sm-12 col-md-6">
                    <label for="sexeControlSelect1">Sexe</label>
                    <select name="sexe" class="form-control" id="sexeControlSelect1" >
                        <option value="F" selected="<?=($user->sexe == 'F')?'selected':''?>">Femme</option>
                        <option value="H" selected="<?=($user->sexe == 'H')?'selected':''?>">Homme</option>
                    </select>
                </div>
                <div class="form-group col-sm-12 col-md-6">
                    <label for="exampleInputProfession">Profession</label>
                    <input name="profession" type="text" class="form-control" id="exampleInputProfession" aria-describedby="payslHelp" placeholder="Entrez votre Profession" value="<?= $user->profession?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-sm-12 col-md-6">
                    <label for="exampleInputProfession">Type de compte: </label>
                    <select name="type_compte" class="form-control" id="stateControlSelect1" >
                        <option value="admin" <?=($user->type_compte == 'admin')?"selected='selected'":''?> >Admin</option>
                        <option value="user" <?=($user->type_compte == 'user')?"selected='selected'":''?> >Utilisateur simple</option>
                    </select>
                    <small id="etatlHelp2" class="form-text text-muted">admin correspond à administrateur et user correspond à utilisateur normal </small>
                </div>
                <div class="form-group col-sm-12 col-md-6">
                    <label for="exampleInputProfession">Etat du compte: </label>
                    <select name="etat" class="form-control" id="stateControlSelect1" >
                        <option value="1" <?=($user->etat == '1')?"selected='selected'":''?> >Actif</option>
                        <option value="0" <?=($user->etat == '0')?"selected='selected'":''?> >Inactif</option>
                    </select>
                    <small id="etatlHelp2" class="form-text text-muted">0 correspond à désactivé et 1 correspond à activé</small>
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
