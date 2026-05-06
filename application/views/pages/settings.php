<div class="offset-md-2 col-sm-12 col-md-9">

    <!--ULPHAZ2-69 -Violette, 09/10/2024-->
    <div class="fcontainer">

        <div class="form-row">


            <div class="content_userspace w-100 h-100">

                <?php if($flash_message !=""):?>

                <div class="row">

                    <div class="mt-3 text-center bg-success text-white col-sm-12 rounded shadow-sm p-1  col-md-8 offset-md-2"
                        style="font-size: medium;">

                        <?=$flash_message?>

                    </div>

                </div>

                <?php endif;?>

                <?php
        $pays = array("Afghanistan", "Albania", "Algeria", "American Samoa", "Andorra", "Angola", "Anguilla", "Antarctica", "Antigua and Barbuda", "Argentina", "Armenia", "Aruba", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bermuda", "Bhutan", "Bolivia", "Bosnia and Herzegowina", "Botswana", "Bouvet Island", "Brazil", "British Indian Ocean Territory", "Brunei Darussalam", "Bulgaria", "Burkina Faso", "Burundi", "Cambodia", "Cameroon", "Canada", "Cape Verde", "Cayman Islands", "Central African Republic", "Chad", "Chile", "China", "Christmas Island", "Cocos (Keeling) Islands", "Colombia", "Comoros", "Congo", "Congo, the Democratic Republic of the", "Cook Islands", "Costa Rica", "Cote d'Ivoire", "Croatia (Hrvatska)", "Cuba", "Cyprus", "Czech Republic", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "East Timor", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Ethiopia", "Falkland Islands (Malvinas)", "Faroe Islands", "Fiji", "Finland", "France", "France Metropolitan", "French Guiana", "French Polynesia", "French Southern Territories", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Gibraltar", "Greece", "Greenland", "Grenada", "Guadeloupe", "Guam", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Heard and Mc Donald Islands", "Holy See (Vatican City State)", "Honduras", "Hong Kong", "Hungary", "Iceland", "India", "Indonesia", "Iran (Islamic Republic of)", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Korea, Democratic People's Republic of", "Korea, Republic of", "Kuwait", "Kyrgyzstan", "Lao, People's Democratic Republic", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libyan Arab Jamahiriya", "Liechtenstein", "Lithuania", "Luxembourg", "Macau", "Macedonia, The Former Yugoslav Republic of", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Martinique", "Mauritania", "Mauritius", "Mayotte", "Mexico", "Micronesia, Federated States of", "Moldova, Republic of", "Monaco", "Mongolia", "Montserrat", "Morocco", "Mozambique", "Myanmar", "Namibia", "Nauru", "Nepal", "Netherlands", "Netherlands Antilles", "New Caledonia", "New Zealand", "Nicaragua", "Niger", "Nigeria", "Niue", "Norfolk Island", "Northern Mariana Islands", "Norway", "Oman", "Pakistan", "Palau", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Pitcairn", "Poland", "Portugal", "Puerto Rico", "Qatar", "Reunion", "Romania", "Russian Federation", "Rwanda", "Saint Kitts and Nevis", "Saint Lucia", "Saint Vincent and the Grenadines", "Samoa", "San Marino", "Sao Tome and Principe", "Saudi Arabia", "Senegal", "Seychelles", "Sierra Leone", "Singapore", "Slovakia (Slovak Republic)", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "South Georgia and the South Sandwich Islands", "Spain", "Sri Lanka", "St. Helena", "St. Pierre and Miquelon", "Sudan", "Suriname", "Svalbard and Jan Mayen Islands", "Swaziland", "Sweden", "Switzerland", "Syrian Arab Republic", "Taiwan, Province of China", "Tajikistan", "Tanzania, United Republic of", "Thailand", "Togo", "Tokelau", "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Turks and Caicos Islands", "Tuvalu", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States", "United States Minor Outlying Islands", "Uruguay", "Uzbekistan", "Vanuatu", "Venezuela", "Vietnam", "Virgin Islands (British)", "Virgin Islands (U.S.)", "Wallis and Futuna Islands", "Western Sahara", "Yemen", "Yugoslavia", "Zambia", "Zimbabwe");

        ?>

                <h5 class="col-sm-12 text-md-left text-center titre_user_space mt-0"><i class="fa fa-cogs"></i>
                    <?=t("update_account")?></h5>


                <div class="col-md-7 bg-white rounded shadow-sm me-3" style="min-width: 100%;">

                    <form id="fsign_in" action="<?='update_user'?>" method="post"
                        class="form_connexion col-sm-12 w-100">

                        <div class="form-row">

                            <div class="col-sm-12 col-md-6 form-group">

                                <label for="exampleInputNom"><?=t("your_name")?></label>

                                <input name="nom" type="text" class="form-control" id="exampleInputNom"
                                    aria-describedby="nomHelp" placeholder="<?=t("your_name_enter")?>"
                                    value="<?= $user->nom?>">

                            </div>

                            <div class="col-sm-12 col-md-6 form-group">

                                <label for="exampleInputpreNom"><?=t("your_surname")?></label>

                                <input name="prenom" type="text" class="form-control" id="exampleInputPreNom"
                                    aria-describedby="prenomHelp" placeholder="<?=t("your_surname_enter")?>"
                                    value="<?= $user->prenom?>">

                            </div>

                        </div>

                        <div class="form-row">

                            <div class="form-group col-sm-12 col-md-6">

                                <label for="exampleInputEmail1"><?=t("email")?></label>

                                <input name="email" type="email" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp" placeholder="<?=t("email_enter")?>"
                                    value="<?= $user->email?>" disabled>

                            </div>

                            <div class="form-group col-sm-12 col-md-6">

                                <label for="exampleInputPhone"><?=t("phone_number")?></label>

                                <input name="telephone" type="tel" class="form-control" id="exampleInputPhone"
                                    aria-describedby="phonelHelp" placeholder="<?=t("phone_number")?>"
                                    value="<?= $user->telephone?>">

                            </div>

                        </div>



                        <div class="form-row">

                            <div class="form-group col-sm-12 col-md-6">

                                <label for="exampleInputPassword1"><?=t("password")?></label>

                                <input name="mdp" type="password" class="form-control" id="exampleInputPassword1"
                                    placeholder="<?=t("password_enter")?>">

                                <small id="passwordlHelp" class="form-text text-muted"><?=t("detail_pass")?></small>

                            </div>

                            <div class="form-group col-sm-12 col-md-6">

                                <label for="exampleInputPassword2"><?=t("pass_confirm")?></label>

                                <input name="passcf" type="password" class="form-control" id="exampleInputPassword2"
                                    placeholder="<?=t("pass_confirm_enter")?>">

                                <small id="passwordlHelp2"
                                    class="form-text text-muted"><?=t("pass_detail_confirm")?></small>

                            </div>

                        </div>

                        <?php

                $parts = explode('-', $user->date_naissance);

                $day = $parts[2];

                $month = $parts[1];

                $year = $parts[0];



                ?>



                        <div class="form-row">

                            <div class="form-group col-sm-12 col-md-6 w-100">

                                <label for="date_naissance"><?=t("birth_date")?></label>

                                <br>

                                <input class="date_perso" value="<?=$day?>" name="day" type="number" min="1" max="31"
                                    maxlength="2" placeholder="DD" style="width: 70px;" required>

                                <input class="date_perso" value="<?=$month?>" name="month" type="number" min="1"
                                    max="12" maxlength="2" placeholder="MM" style="width: 70px;" required>

                                <input class="date_perso" value="<?=$year?>" name="year" type="number" min="1930"
                                    max="<?= date('Y')?>" placeholder="YYYY" style="width: 90px;" required>

                            </div>

                            <div class="form-group col-sm-12 col-md-6">

                                <label for="exampleInputPays"><?=t("country")?></label>

                                <select name="pays" class="form-control" id="paysControlSelect1" required>

                                    <?php foreach ($pays as $pay):?>

                                    <option value="<?=$pay?>" <?=($user->pays == $pay)?"selected='selected'":''?>>
                                        <?=$pay?></option>

                                    <?php endforeach;?>

                                </select>

                            </div>

                        </div>



                        <div class="form-row">

                            <div class="form-group col-sm-12 col-md-6">

                                <label for="sexeControlSelect1">Sexe</label>

                                <select name="sexe" class="form-control" id="sexeControlSelect1">

                                    <option value="F" <?=($user->sexe == 'F')?"selected='selected'":''?>>
                                        <?=t("female")?></option>

                                    <option value="H" <?=($user->sexe == 'H')?"selected='selected'":''?>><?=t("male")?>
                                    </option>

                                </select>

                            </div>

                            <div class="form-group col-sm-12 col-md-6">

                                <label for="exampleInputProfession"><?=t("profession")?></label>

                                <input name="profession" type="text" class="form-control" id="exampleInputProfession"
                                    aria-describedby="payslHelp" placeholder="<?=t("profession_enter")?>"
                                    value="<?= $user->profession?>">

                            </div>

                        </div>



                        <div class="input-field col s12">

                            <input name="web" id="" type="hidden" value="1">

                            <input name="id_user" id="" type="hidden" value="<?= $user->id_user?>">

                        </div>

                        <button class="btn btn_form" type="submit">

                            <?=t("update")?>

                        </button>



                    </form>

                </div>

            </div>

        </div>

        <!--ULPHAZ2-69 -Violette, 30/10/2024*-->
        <?php if($_SESSION['niveau_adhesion'] == 3):?>

        <!--ULPHAZ2-69 -Violette, 10/10/2024*-->
        <div class="col-md-5 bg-white rounded shadow-sm form-group" style="max-height: min-content; margin: 37px 0px 0px;
    padding: 0px;">


            <form id="fgenerate_affiliated_code" action="<?='update_user'?>" method="post" 
                class="form_affiliation col-sm-12 w-100 mb-5">

                    <div class="form-group col-sm-12 col-md-12">

                        <label for="affiliated_code" style="padding: 20px 0px 0px 0px;"><?=t("Affliate Code")?></label>

                        <input name="affiliated_code" type="text" class="form-control" id="affiliated_code" aria-describedby=""
                            placeholder="<?=t("Affiliate Code")?>" value="<?= $user->affiliated_code?>" readonly>

                    </div>
                    <div class="form-group col-sm-12 col-md-12">
                        <label>Affiliation URL</label>
                        <input name="affiliated_URL" type="text" class="form-control" id="affiliated_url" aria-describedby=""
                            placeholder="<?=t("Affiliate URL")?>" value="https://test.ulif.app/en/u/pay?affiliation_code=<?= $user->affiliated_code?>" disabled>
                        

                    </div>
                    <!--
                    * ------------------------------------------------------------------------------------------------------------------------------
                    * ULPHAZ2-61 Generate Affiliation code - As a subscribed user - I want to generate an affiliation code from my profile page 
                    * Wilson Tapamo 
                    * 17/10/2024
                    * -->
                    <div class="input-field col s12">
                        <input name="web" id="" type="hidden" value="1">
                        <input name="af_name" id="" type="hidden" value="<?= $user->nom ?>">
                        <input name="af_surname" id="" type="hidden" value="<?= $user->prenom ?>">
                        <input name="id_user" id="" type="hidden" value="<?= $user->id_user?>">
                        <input class="date_perso" value="<?=$day?>" name="day" type="hidden" min="1" max="31"
                                    maxlength="2" placeholder="DD" style="width: 70px;" required>

                                <input class="date_perso" value="<?=$month?>" name="month" type="hidden" min="1"
                                    max="12" maxlength="2" placeholder="MM" style="width: 70px;" required>

                                <input class="date_perso" value="<?=$year?>" name="year" type="hidden" min="1930"
                                    max="<?= date('Y')?>" placeholder="YYYY" style="width: 90px;" required>
                    </div>
                    <!----------------------------------------------------------------------------------------------------------------------------------------------------->
                    <div class="form-row">

                    <?php if($user->affiliated_code == null) :?>

                        <button class="btn btn_form" type="submit" style="margin-top: 40px;">

                            <?=t("Get Code")?>

                        </button>

                    <?php endif;?>


                    </div>

            </form>

        </div>
    <?php endif;?>
    </div>
</div>
<style>
.date_perso {

    display: inline-block;

    width: 100%;

    height: calc(2.25rem + 2px);

    padding: 0.375rem 0.75rem;

    font-size: 1rem;

    line-height: 1.5;

    color: #495057;

    background-color: #fff;

    background-clip: padding-box;

    border: 1px solid #ced4da;

    border-radius: 0.25rem;

    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;

}
/*ULPHAZ2-69 -Violette, 30/10/2024*/
<?php if($_SESSION["niveau_adhesion"] == 3):?>
/*ULPHAZ2-69 -Violette, 09/10/2024*/
.fcontainer {
    display: flex;
}
<?php endif;?>
</style>