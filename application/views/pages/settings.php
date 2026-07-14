<div class="offset-md-2 col-sm-12 col-md-9">

    <!--ULPHAZ2-69 -Violette, 09/10/2024-->
    <div class="content_userspace w-100 h-100" id="account-settings">

        <?php if($flash_message !=""):?>

        <div class="row">

            <div class="mt-3 text-center bg-success text-white col-sm-12 rounded shadow-sm p-1 col-md-8 offset-md-2"
                style="font-size: medium;">

                <?=$flash_message?>

            </div>

        </div>

        <?php endif;?>

        <?php
        $pays = array("Afghanistan", "Albania", "Algeria", "American Samoa", "Andorra", "Angola", "Anguilla", "Antarctica", "Antigua and Barbuda", "Argentina", "Armenia", "Aruba", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bermuda", "Bhutan", "Bolivia", "Bosnia and Herzegowina", "Botswana", "Bouvet Island", "Brazil", "British Indian Ocean Territory", "Brunei Darussalam", "Bulgaria", "Burkina Faso", "Burundi", "Cambodia", "Cameroon", "Canada", "Cape Verde", "Cayman Islands", "Central African Republic", "Chad", "Chile", "China", "Christmas Island", "Cocos (Keeling) Islands", "Colombia", "Comoros", "Congo", "Congo, the Democratic Republic of the", "Cook Islands", "Costa Rica", "Cote d'Ivoire", "Croatia (Hrvatska)", "Cuba", "Cyprus", "Czech Republic", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "East Timor", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Ethiopia", "Falkland Islands (Malvinas)", "Faroe Islands", "Fiji", "Finland", "France", "France Metropolitan", "French Guiana", "French Polynesia", "French Southern Territories", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Gibraltar", "Greece", "Greenland", "Grenada", "Guadeloupe", "Guam", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Heard and Mc Donald Islands", "Holy See (Vatican City State)", "Honduras", "Hong Kong", "Hungary", "Iceland", "India", "Indonesia", "Iran (Islamic Republic of)", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Korea, Democratic People's Republic of", "Korea, Republic of", "Kuwait", "Kyrgyzstan", "Lao, People's Democratic Republic", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libyan Arab Jamahiriya", "Liechtenstein", "Lithuania", "Luxembourg", "Macau", "Macedonia, The Former Yugoslav Republic of", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Martinique", "Mauritania", "Mauritius", "Mayotte", "Mexico", "Micronesia, Federated States of", "Moldova, Republic of", "Monaco", "Mongolia", "Montserrat", "Morocco", "Mozambique", "Myanmar", "Namibia", "Nauru", "Nepal", "Netherlands", "Netherlands Antilles", "New Caledonia", "New Zealand", "Nicaragua", "Niger", "Nigeria", "Niue", "Norfolk Island", "Northern Mariana Islands", "Norway", "Oman", "Pakistan", "Palau", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Pitcairn", "Poland", "Portugal", "Puerto Rico", "Qatar", "Reunion", "Romania", "Russian Federation", "Rwanda", "Saint Kitts and Nevis", "Saint Lucia", "Saint Vincent and the Grenadines", "Samoa", "San Marino", "Sao Tome and Principe", "Saudi Arabia", "Senegal", "Seychelles", "Sierra Leone", "Singapore", "Slovakia (Slovak Republic)", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "South Georgia and the South Sandwich Islands", "Spain", "Sri Lanka", "St. Helena", "St. Pierre and Miquelon", "Sudan", "Suriname", "Svalbard and Jan Mayen Islands", "Swaziland", "Sweden", "Switzerland", "Syrian Arab Republic", "Taiwan, Province of China", "Tajikistan", "Tanzania, United Republic of", "Thailand", "Togo", "Tokelau", "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Turks and Caicos Islands", "Tuvalu", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States", "United States Minor Outlying Islands", "Uruguay", "Uzbekistan", "Vanuatu", "Venezuela", "Vietnam", "Virgin Islands (British)", "Virgin Islands (U.S.)", "Wallis and Futuna Islands", "Western Sahara", "Yemen", "Yugoslavia", "Zambia", "Zimbabwe");
        ?>

        <div class="row">

            <!-- Left Column: Update Account Form -->
            <div class="col-lg-7 col-md-12 mb-4">
                <h5 class="titre_user_space mt-0 mb-3"><i class="fa fa-cogs"></i> <?=t("update_account")?></h5>
                
                <div class="bg-white rounded shadow-sm p-4 w-100">

                    <form id="fsign_in" action="<?='update_user'?>" method="post"
                        class="form_connexion col-sm-12 w-100 p-0">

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
                        $day = isset($parts[2]) ? $parts[2] : "";
                        $month = isset($parts[1]) ? $parts[1] : "";
                        $year = isset($parts[0]) ? $parts[0] : "";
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

                                <label for="sexeControlSelect1"><?=t("gender")?></label>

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

                        <button class="btn btn_form w-100 mt-3" type="submit" style="background-color: #e09620; color: white; border: none; border-radius: 8px; padding: 12px; font-weight: bold; transition: all 0.2s ease;">

                            <?=t("update")?>

                        </button>

                    </form>

                </div>

            </div>

            <!-- Right Column: Redesigned Affiliation Block -->
            <?php if($_SESSION['niveau_adhesion'] == 3):?>
            <div class="col-lg-5 col-md-12 mb-4">
                <h5 class="titre_user_space mt-0 mb-3"><i class="fa fa-users"></i> <?=t("Espace d'affiliation")?></h5>
                
                <div class="card border-0 shadow-sm affiliation-card mt-0">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="affiliation-icon-box mr-3">
                                <i class="fa fa-users"></i>
                            </div>
                            <div>
                                <h5 class="m-0 font-weight-bold text-dark"><?=t("Code d'affiliation")?></h5>
                                <small class="text-muted"><?=t("settings_affiliate_share_and_earn")?></small>
                            </div>
                        </div>
                        
                        <form id="fgenerate_affiliated_code" action="<?='update_user'?>" method="post" class="w-100">
                            <div class="form-group">
                                <label for="affiliated_code" class="text-secondary small font-weight-bold"><?=t("Code d'affiliation")?></label>
                                <input name="affiliated_code" type="text" class="form-control affiliation-input" id="affiliated_code" 
                                    value="<?= $user->affiliated_code?>" readonly placeholder="<?=t("settings_affiliate_generate_code_placeholder")?>">
                            </div>

                            <?php if(!empty($user->affiliated_code)): ?>
                                <?php $aff_url = base_url() . $lg . '/u/pay?affiliation_code=' . $user->affiliated_code; ?>
                                <div class="form-group mb-4">
                                    <label class="text-secondary small font-weight-bold"><?=t("settings_affiliate_url")?></label>
                                    <div class="input-group">
                                        <input type="text" class="form-control affiliation-input-url" id="affiliated_url" 
                                            value="<?= $aff_url ?>" readonly style="border-right: none !important;">
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-secondary copy-btn" type="button" onclick="copyAffiliationUrl()" title="<?=t("settings_affiliate_copy_link")?>">
                                                <i class="fa fa-clone"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <span id="copy-toast" class="text-success small font-weight-bold mt-1 d-none" style="display:none !important;"><i class="fa fa-check-circle"></i> <?=t("affiliate_copied")?></span>
                                </div>

                                <div class="mt-3">
                                    <button type="button" class="btn btn-primary btn-block share-btn" data-toggle="modal" data-target="#shareAffiliationModal">
                                        <i class="fa fa-share-alt mr-2"></i> <?=t("Partager")?>
                                    </button>
                                </div>
                            <?php endif; ?>

                            <!-- Hidden fields for code generation -->
                            <div class="input-field col s12 d-none">
                                <input name="web" id="" type="hidden" value="1">
                                <input name="af_name" id="" type="hidden" value="<?= $user->nom ?>">
                                <input name="af_surname" id="" type="hidden" value="<?= $user->prenom ?>">
                                <input name="id_user" id="" type="hidden" value="<?= $user->id_user?>">
                                <input class="date_perso" value="<?=$day?>" name="day" type="hidden" required>
                                <input class="date_perso" value="<?=$month?>" name="month" type="hidden" required>
                                <input class="date_perso" value="<?=$year?>" name="year" type="hidden" required>
                            </div>

                            <?php if($user->affiliated_code == null) :?>
                                <div class="mt-4">
                                    <button class="btn btn-primary btn-block generate-btn" type="submit">
                                        <i class="fa fa-magic mr-2"></i> <?=t("Get Code")?>
                                    </button>
                                </div>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
            <?php endif; ?>

        </div> <!-- end row -->

        <!-- Bouton déconnexion mobile (déplacé depuis le header). -->
        <div class="row mt-4 mb-2 d-md-none">
            <div class="col-sm-12">
                <a href="<?=site_url('deconnexion')?>"
                    class="btn btn-block ulif_settings_logout_btn"
                    aria-label="<?=t('Déconnexion')?>">
                    <i class="fa fa-sign-out" aria-hidden="true"></i> <?=t('Déconnexion')?>
                </a>
            </div>
        </div>

    </div> <!-- end content_userspace -->

</div> <!-- end offset-md-2 -->

<!-- Sharing Modal -->
<?php if($_SESSION['niveau_adhesion'] == 3 && !empty($user->affiliated_code)): ?>
<div class="modal fade" id="shareAffiliationModal" tabindex="-1" role="dialog" aria-labelledby="shareModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow share-modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title font-weight-bold text-dark" id="shareModalLabel"><?=t("settings_affiliate_share_modal_title")?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center p-4">
                <p class="text-muted mb-4"><?=t("settings_affiliate_choose_network")?></p>
                
                <div class="d-flex justify-content-center flex-wrap share-buttons-container">
                    <a href="https://api.whatsapp.com/send?text=<?= rawurlencode(t("settings_affiliate_whatsapp_message") . " " . $aff_url) ?>" 
                       target="_blank" class="share-icon-btn whatsapp-btn mx-2 my-2 text-decoration-none">
                        <div class="share-icon-circle bg-whatsapp shadow-sm">
                            <i class="fa fa-whatsapp text-white"></i>
                        </div>
                        <span class="share-icon-label d-block mt-2 font-weight-bold">WhatsApp</span>
                    </a>
                    
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= rawurlencode($aff_url) ?>" 
                       target="_blank" class="share-icon-btn facebook-btn mx-2 my-2 text-decoration-none">
                        <div class="share-icon-circle bg-facebook shadow-sm">
                            <i class="fa fa-facebook text-white"></i>
                        </div>
                        <span class="share-icon-label d-block mt-2 font-weight-bold">Facebook</span>
                    </a>
                    
                    <a href="mailto:?subject=<?= rawurlencode(t("settings_affiliate_email_subject")) ?>&body=<?= rawurlencode(t("settings_affiliate_email_body") . "

" . $aff_url) ?>" 
                       class="share-icon-btn email-btn mx-2 my-2 text-decoration-none">
                        <div class="share-icon-circle bg-email shadow-sm">
                            <i class="fa fa-envelope text-white"></i>
                        </div>
                        <span class="share-icon-label d-block mt-2 font-weight-bold">Email</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JS for Clipboard Copy -->
<script>
function copyAffiliationUrl() {
    var copyText = document.getElementById("affiliated_url");
    copyText.select();
    copyText.setSelectionRange(0, 99999); /* For mobile devices */
    navigator.clipboard.writeText(copyText.value).then(function() {
        var toast = document.getElementById("copy-toast");
        toast.style.setProperty('display', 'block', 'important');
        setTimeout(function() {
            toast.style.setProperty('display', 'none', 'important');
        }, 2000);
    }, function(err) {
        console.error('Async: Could not copy text: ', err);
    });
}
</script>
<?php endif; ?>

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
/* Redesigned Affiliation Block Styling - Warm Gold brand colors */
.affiliation-card {
    background: #ffffff;
    border-radius: 16px !important;
    border: 1px solid rgba(224, 150, 32, 0.15) !important;
    overflow: hidden;
    box-shadow: 0 4px 15px -1px rgba(224, 150, 32, 0.05), 0 2px 4px -1px rgba(224, 150, 32, 0.03) !important;
}
.affiliation-icon-box {
    width: 48px;
    height: 48px;
    background: rgba(224, 150, 32, 0.1);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.affiliation-icon-box i {
    font-size: 20px;
    color: #e09620 !important;
}
.affiliation-input, .affiliation-input-url {
    background: #fdfbf7 !important;
    border: 1px solid #ffbc6870 !important;
    border-radius: 10px !important;
    font-size: 14px;
    font-weight: 500;
    color: #334155;
    padding: 10px 14px;
    height: auto !important;
}
.affiliation-input:focus, .affiliation-input-url:focus {
    border-color: #e09620 !important;
    box-shadow: 0 0 0 0.2rem rgba(224, 150, 32, 0.15) !important;
}
.copy-btn {
    border-radius: 0 10px 10px 0 !important;
    background: #fdfbf7;
    border: 1px solid #ffbc6870 !important;
    border-left: none !important;
    color: #e09620;
    padding: 0 16px;
    transition: all 0.2s ease;
}
.copy-btn:hover {
    background: #e09620;
    color: white;
}
.share-btn, .generate-btn {
    background: #e09620 !important;
    border: none !important;
    border-radius: 10px !important;
    color: white !important;
    font-weight: bold;
    padding: 12px 20px;
    font-size: 14px;
    text-transform: none !important;
    transition: all 0.2s ease;
    box-shadow: 0 4px 6px -1px rgba(224, 150, 32, 0.1), 0 2px 4px -1px rgba(224, 150, 32, 0.06) !important;
}
.share-btn:hover, .generate-btn:hover {
    background: #ff9e04 !important;
    transform: translateY(-1px);
    box-shadow: 0 10px 15px -3px rgba(224, 150, 32, 0.2), 0 4px 6px -2px rgba(224, 150, 32, 0.1) !important;
}
.share-modal-content {
    border-radius: 20px !important;
}
.share-icon-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    transition: all 0.2s ease;
}
.share-icon-circle i {
    font-size: 28px;
}
.bg-whatsapp {
    background: #25D366;
}
.bg-facebook {
    background: #1877F2;
}
.bg-email {
    background: #e09620;
}
.share-icon-btn {
    color: #475569;
    width: 100px;
    text-align: center;
    transition: all 0.2s ease;
}
.share-icon-btn:hover {
    color: #1e293b;
    transform: translateY(-2px);
}
.share-icon-btn:hover .share-icon-circle {
    box-shadow: 0 10px 15px -3px rgba(224, 150, 32, 0.15), 0 4px 6px -2px rgba(224, 150, 32, 0.05) !important;
}
</style>
