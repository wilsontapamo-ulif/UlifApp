<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$pays = array("Afghanistan", "Albania", "Algeria", "American Samoa", "Andorra", "Angola", "Anguilla", "Antarctica", "Antigua and Barbuda", "Argentina", "Armenia", "Aruba", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bermuda", "Bhutan", "Bolivia", "Bosnia and Herzegowina", "Botswana", "Bouvet Island", "Brazil", "British Indian Ocean Territory", "Brunei Darussalam", "Bulgaria", "Burkina Faso", "Burundi", "Cambodia", "Cameroon", "Canada", "Cape Verde", "Cayman Islands", "Central African Republic", "Chad", "Chile", "China", "Christmas Island", "Cocos (Keeling) Islands", "Colombia", "Comoros", "Congo", "Congo, the Democratic Republic of the", "Cook Islands", "Costa Rica", "Cote d'Ivoire", "Croatia (Hrvatska)", "Cuba", "Cyprus", "Czech Republic", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "East Timor", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Ethiopia", "Falkland Islands (Malvinas)", "Faroe Islands", "Fiji", "Finland", "France", "France Metropolitan", "French Guiana", "French Polynesia", "French Southern Territories", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Gibraltar", "Greece", "Greenland", "Grenada", "Guadeloupe", "Guam", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Heard and Mc Donald Islands", "Holy See (Vatican City State)", "Honduras", "Hong Kong", "Hungary", "Iceland", "India", "Indonesia", "Iran (Islamic Republic of)", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Korea, Democratic People's Republic of", "Korea, Republic of", "Kuwait", "Kyrgyzstan", "Lao, People's Democratic Republic", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libyan Arab Jamahiriya", "Liechtenstein", "Lithuania", "Luxembourg", "Macau", "Macedonia, The Former Yugoslav Republic of", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Martinique", "Mauritania", "Mauritius", "Mayotte", "Mexico", "Micronesia, Federated States of", "Moldova, Republic of", "Monaco", "Mongolia", "Montserrat", "Morocco", "Mozambique", "Myanmar", "Namibia", "Nauru", "Nepal", "Netherlands", "Netherlands Antilles", "New Caledonia", "New Zealand", "Nicaragua", "Niger", "Nigeria", "Niue", "Norfolk Island", "Northern Mariana Islands", "Norway", "Oman", "Pakistan", "Palau", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Pitcairn", "Poland", "Portugal", "Puerto Rico", "Qatar", "Reunion", "Romania", "Russian Federation", "Rwanda", "Saint Kitts and Nevis", "Saint Lucia", "Saint Vincent and the Grenadines", "Samoa", "San Marino", "Sao Tome and Principe", "Saudi Arabia", "Senegal", "Seychelles", "Sierra Leone", "Singapore", "Slovakia (Slovak Republic)", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "South Georgia and the South Sandwich Islands", "Spain", "Sri Lanka", "St. Helena", "St. Pierre and Miquelon", "Sudan", "Suriname", "Svalbard and Jan Mayen Islands", "Swaziland", "Sweden", "Switzerland", "Syrian Arab Republic", "Taiwan, Province of China", "Tajikistan", "Tanzania, United Republic of", "Thailand", "Togo", "Tokelau", "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Turks and Caicos Islands", "Tuvalu", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States", "United States Minor Outlying Islands", "Uruguay", "Uzbekistan", "Vanuatu", "Venezuela", "Vietnam", "Virgin Islands (British)", "Virgin Islands (U.S.)", "Wallis and Futuna Islands", "Western Sahara", "Yemen", "Yugoslavia", "Zambia", "Zimbabwe");

$parts = explode('-', isset($user->date_naissance) ? $user->date_naissance : '');
$day = isset($parts[2]) ? $parts[2] : '';
$month = isset($parts[1]) ? $parts[1] : '';
$year = isset($parts[0]) ? $parts[0] : '';

$first_name = !empty($user->prenom) ? $user->prenom : (!empty($_SESSION['prenom']) ? $_SESSION['prenom'] : '');
$last_name = !empty($user->nom) ? $user->nom : (!empty($_SESSION['nom']) ? $_SESSION['nom'] : '');
$initials = strtoupper(substr($first_name !== '' ? $first_name : 'A', 0, 1) . substr($last_name !== '' ? $last_name : 'D', 0, 1));
$settings_target_lang = ($lg === 'en') ? 'fr' : 'en';
$settings_lang_code = strtoupper($lg === 'en' ? 'en' : 'fr');
$settings_lang_label = ($lg === 'en') ? t('settings_language_english') : t('settings_language_french');
?>
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/settings.css' ?>?v=20260731a">

<div class="col-12 col-md-10 offset-md-2 ulif_settings_col">
    <div class="content_userspace w-100 h-100 ulif_settings_shell" id="account-settings">

        <?php if (!empty($flash_message)): ?>
        <div class="ulif_settings_flash" role="status">
            <i class="fa fa-check-circle" aria-hidden="true"></i>
            <?= htmlspecialchars($flash_message, ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php endif; ?>

        <section class="ulif_settings_page" data-ulif-settings data-aos-ready>
            <div class="ulif_settings_page__grid" aria-hidden="true"></div>

            <header class="ulif_settings_hero ulif_settings_reveal" style="--ulif-settings-delay: 0ms;">
                <div class="ulif_settings_hero__copy">
                    <span class="ulif_settings_hero__badge">
                        <span class="ulif_settings_hero__badge_dot" aria-hidden="true"></span>
                        <?= t('admin_menu_admin_info') ?>
                    </span>
                    <h1 class="ulif_settings_hero__title">
                        <?= t('admin_settings_page_title') ?>
                    </h1>
                    <p class="ulif_settings_hero__text"><?= t('admin_settings_page_subtitle') ?></p>
                </div>
                <div class="ulif_settings_hero__monogram" aria-hidden="true">
                    <span>A</span>
                    <small>Admin</small>
                </div>
            </header>

            <div class="ulif_settings_layout ulif_settings_layout--split">

                <article class="ulif_settings_card ulif_settings_reveal" style="--ulif-settings-delay: 80ms;">
                    <div class="ulif_settings_card__head">
                        <div class="ulif_settings_card__icon" aria-hidden="true">
                            <i class="fa fa-user"></i>
                        </div>
                        <div>
                            <span class="ulif_settings_kicker"><?= t('settings_profile_kicker') ?></span>
                            <h2><?= t('update_account') ?></h2>
                            <p><?= t('admin_settings_profile_hint') ?></p>
                        </div>
                    </div>

                    <form id="fsign_in" action="<?= 'update_user' ?>" method="post" class="ulif_settings_form">
                        <fieldset class="ulif_settings_form_section">
                            <legend>
                                <span class="ulif_settings_form_section__icon" aria-hidden="true"><i class="fa fa-address-card"></i></span>
                                <span>
                                    <strong><?= t('settings_identity_title') ?></strong>
                                    <small><?= t('settings_identity_hint') ?></small>
                                </span>
                            </legend>
                            <div class="ulif_settings_fields">
                            <div class="ulif_settings_field">
                                <label for="exampleInputNom"><?= t('your_name') ?></label>
                                <input name="nom" type="text" class="ulif_settings_input" id="exampleInputNom"
                                    placeholder="<?= t('your_name_enter') ?>"
                                    value="<?= htmlspecialchars($user->nom, ENT_QUOTES, 'UTF-8') ?>">
                            </div>

                            <div class="ulif_settings_field">
                                <label for="exampleInputPreNom"><?= t('your_surname') ?></label>
                                <input name="prenom" type="text" class="ulif_settings_input" id="exampleInputPreNom"
                                    placeholder="<?= t('your_surname_enter') ?>"
                                    value="<?= htmlspecialchars($user->prenom, ENT_QUOTES, 'UTF-8') ?>">
                            </div>

                            <div class="ulif_settings_field">
                                <label for="exampleInputEmail1"><?= t('email') ?></label>
                                <input name="email" type="email" class="ulif_settings_input is-disabled" id="exampleInputEmail1"
                                    placeholder="<?= t('email_enter') ?>"
                                    value="<?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?>" disabled>
                            </div>

                            <div class="ulif_settings_field">
                                <label for="exampleInputPhone"><?= t('phone_number') ?></label>
                                <input name="telephone" type="tel" class="ulif_settings_input" id="exampleInputPhone"
                                    placeholder="<?= t('phone_number') ?>"
                                    value="<?= htmlspecialchars($user->telephone, ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            </div>
                        </fieldset>

                        <fieldset class="ulif_settings_form_section">
                            <legend>
                                <span class="ulif_settings_form_section__icon" aria-hidden="true"><i class="fa fa-lock"></i></span>
                                <span>
                                    <strong><?= t('settings_security_title') ?></strong>
                                    <small><?= t('settings_security_hint') ?></small>
                                </span>
                            </legend>
                            <div class="ulif_settings_fields">
                            <div class="ulif_settings_field">
                                <label for="exampleInputPassword1"><?= t('password') ?></label>
                                <input name="mdp" type="password" class="ulif_settings_input" id="exampleInputPassword1"
                                    placeholder="<?= t('password_enter') ?>">
                                <small class="ulif_settings_hint"><?= t('detail_pass') ?></small>
                            </div>

                            <div class="ulif_settings_field">
                                <label for="exampleInputPassword2"><?= t('pass_confirm') ?></label>
                                <input name="passcf" type="password" class="ulif_settings_input" id="exampleInputPassword2"
                                    placeholder="<?= t('pass_confirm_enter') ?>">
                                <small class="ulif_settings_hint"><?= t('pass_detail_confirm') ?></small>
                            </div>
                            </div>
                        </fieldset>

                        <fieldset class="ulif_settings_form_section">
                            <legend>
                                <span class="ulif_settings_form_section__icon" aria-hidden="true"><i class="fa fa-compass"></i></span>
                                <span>
                                    <strong><?= t('settings_details_title') ?></strong>
                                    <small><?= t('admin_settings_details_hint') ?></small>
                                </span>
                            </legend>
                            <div class="ulif_settings_fields">
                            <div class="ulif_settings_field">
                                <label for="date_naissance"><?= t('birth_date') ?></label>
                                <div class="ulif_settings_date" id="date_naissance">
                                    <input class="ulif_settings_input date_perso" value="<?= htmlspecialchars($day, ENT_QUOTES, 'UTF-8') ?>"
                                        name="day" type="number" min="1" max="31" maxlength="2" placeholder="JJ" required>
                                    <input class="ulif_settings_input date_perso" value="<?= htmlspecialchars($month, ENT_QUOTES, 'UTF-8') ?>"
                                        name="month" type="number" min="1" max="12" maxlength="2" placeholder="MM" required>
                                    <input class="ulif_settings_input date_perso" value="<?= htmlspecialchars($year, ENT_QUOTES, 'UTF-8') ?>"
                                        name="year" type="number" min="1930" max="<?= date('Y') ?>" placeholder="AAAA" required>
                                </div>
                            </div>

                            <div class="ulif_settings_field">
                                <label for="paysControlSelect1"><?= t('country') ?></label>
                                <select name="pays" class="ulif_settings_input" id="paysControlSelect1" required>
                                    <?php foreach ($pays as $pay): ?>
                                    <option value="<?= htmlspecialchars($pay, ENT_QUOTES, 'UTF-8') ?>" <?= ($user->pays == $pay) ? "selected='selected'" : '' ?>>
                                        <?= htmlspecialchars($pay, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="ulif_settings_field">
                                <label for="sexeControlSelect1"><?= t('gender') ?></label>
                                <select name="sexe" class="ulif_settings_input" id="sexeControlSelect1">
                                    <option value="F" <?= ($user->sexe == 'F') ? "selected='selected'" : '' ?>><?= t('female') ?></option>
                                    <option value="H" <?= ($user->sexe == 'H') ? "selected='selected'" : '' ?>><?= t('male') ?></option>
                                </select>
                            </div>

                            <div class="ulif_settings_field">
                                <label for="exampleInputProfession"><?= t('profession') ?></label>
                                <input name="profession" type="text" class="ulif_settings_input" id="exampleInputProfession"
                                    placeholder="<?= t('profession_enter') ?>"
                                    value="<?= htmlspecialchars($user->profession, ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            </div>
                        </fieldset>

                        <input name="web" type="hidden" value="1">
                        <input name="id_user" type="hidden" value="<?= (int) $user->id_user ?>">

                        <button class="ulif_settings_btn ulif_settings_btn--primary" type="submit">
                            <span><?= t('update') ?></span>
                            <i class="fa fa-arrow-right" aria-hidden="true"></i>
                        </button>
                    </form>
                </article>

                <aside class="ulif_settings_side ulif_settings_side--lang-only ulif_settings_reveal" style="--ulif-settings-delay: 140ms;">
                    <div class="ulif_settings_identity_card">
                        <span class="ulif_settings_identity_card__eyebrow"><?= t('admin_menu_admin_info') ?></span>
                        <span class="ulif_settings_identity_card__orbit" aria-hidden="true"></span>
                        <span class="ulif_settings_identity_card__avatar" aria-hidden="true"><?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') ?></span>
                        <div class="ulif_settings_identity_card__copy">
                            <strong><?= htmlspecialchars(trim($first_name . ' ' . $last_name), ENT_QUOTES, 'UTF-8') ?></strong>
                            <small><?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?></small>
                        </div>
                        <div class="ulif_settings_identity_card__status">
                            <span aria-hidden="true"></span>
                            <?= t('admin_settings_role_status') ?>
                        </div>
                    </div>
                    <div class="ulif_settings_profile_chip ulif_settings_lang_chip">
                        <span class="ulif_settings_avatar" aria-hidden="true">
                            <i class="fa fa-globe"></i>
                        </span>
                        <div class="ulif_settings_lang_chip__text">
                            <strong><?= t('menu_language') ?></strong>
                            <small><?= htmlspecialchars($settings_lang_label, ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($settings_lang_code, ENT_QUOTES, 'UTF-8') ?></small>
                        </div>
                        <a class="ulif_lang_toggle ulif_settings_lang_toggle <?= ($lg === 'en') ? 'is-en' : 'is-fr' ?>"
                            href="<?= base_url() . $lg . '/change_language/' . $settings_target_lang ?>"
                            aria-label="<?= t('menu_language') ?>">
                            <span class="ulif_lang_toggle_track">
                                <span class="ulif_lang_toggle_thumb" aria-hidden="true"></span>
                                <span class="ulif_lang_toggle_label ulif_lang_toggle_label-fr">FR</span>
                                <span class="ulif_lang_toggle_label ulif_lang_toggle_label-en">EN</span>
                            </span>
                        </a>
                    </div>
                </aside>

            </div>
        </section>
    </div>
</div>

<script>
(function () {
    var page = document.querySelector('[data-ulif-settings]');
    if (!page) return;
    requestAnimationFrame(function () {
        page.classList.add('is-ready');
    });
})();
</script>
