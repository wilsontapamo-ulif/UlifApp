<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$pays = array("Afghanistan", "Albania", "Algeria", "American Samoa", "Andorra", "Angola", "Anguilla", "Antarctica", "Antigua and Barbuda", "Argentina", "Armenia", "Aruba", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bermuda", "Bhutan", "Bolivia", "Bosnia and Herzegowina", "Botswana", "Bouvet Island", "Brazil", "British Indian Ocean Territory", "Brunei Darussalam", "Bulgaria", "Burkina Faso", "Burundi", "Cambodia", "Cameroon", "Canada", "Cape Verde", "Cayman Islands", "Central African Republic", "Chad", "Chile", "China", "Christmas Island", "Cocos (Keeling) Islands", "Colombia", "Comoros", "Congo", "Congo, the Democratic Republic of the", "Cook Islands", "Costa Rica", "Cote d'Ivoire", "Croatia (Hrvatska)", "Cuba", "Cyprus", "Czech Republic", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "East Timor", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Ethiopia", "Falkland Islands (Malvinas)", "Faroe Islands", "Fiji", "Finland", "France", "France Metropolitan", "French Guiana", "French Polynesia", "French Southern Territories", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Gibraltar", "Greece", "Greenland", "Grenada", "Guadeloupe", "Guam", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Heard and Mc Donald Islands", "Holy See (Vatican City State)", "Honduras", "Hong Kong", "Hungary", "Iceland", "India", "Indonesia", "Iran (Islamic Republic of)", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Korea, Democratic People's Republic of", "Korea, Republic of", "Kuwait", "Kyrgyzstan", "Lao, People's Democratic Republic", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libyan Arab Jamahiriya", "Liechtenstein", "Lithuania", "Luxembourg", "Macau", "Macedonia, The Former Yugoslav Republic of", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Martinique", "Mauritania", "Mauritius", "Mayotte", "Mexico", "Micronesia, Federated States of", "Moldova, Republic of", "Monaco", "Mongolia", "Montserrat", "Morocco", "Mozambique", "Myanmar", "Namibia", "Nauru", "Nepal", "Netherlands", "Netherlands Antilles", "New Caledonia", "New Zealand", "Nicaragua", "Niger", "Nigeria", "Niue", "Norfolk Island", "Northern Mariana Islands", "Norway", "Oman", "Pakistan", "Palau", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Pitcairn", "Poland", "Portugal", "Puerto Rico", "Qatar", "Reunion", "Romania", "Russian Federation", "Rwanda", "Saint Kitts and Nevis", "Saint Lucia", "Saint Vincent and the Grenadines", "Samoa", "San Marino", "Sao Tome and Principe", "Saudi Arabia", "Senegal", "Seychelles", "Sierra Leone", "Singapore", "Slovakia (Slovak Republic)", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "South Georgia and the South Sandwich Islands", "Spain", "Sri Lanka", "St. Helena", "St. Pierre and Miquelon", "Sudan", "Suriname", "Svalbard and Jan Mayen Islands", "Swaziland", "Sweden", "Switzerland", "Syrian Arab Republic", "Taiwan, Province of China", "Tajikistan", "Tanzania, United Republic of", "Thailand", "Togo", "Tokelau", "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Turks and Caicos Islands", "Tuvalu", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States", "United States Minor Outlying Islands", "Uruguay", "Uzbekistan", "Vanuatu", "Venezuela", "Vietnam", "Virgin Islands (British)", "Virgin Islands (U.S.)", "Wallis and Futuna Islands", "Western Sahara", "Yemen", "Yugoslavia", "Zambia", "Zimbabwe");

$parts = explode('-', isset($user->date_naissance) ? $user->date_naissance : '');
$day = isset($parts[2]) ? $parts[2] : '';
$month = isset($parts[1]) ? $parts[1] : '';
$year = isset($parts[0]) ? $parts[0] : '';

$first_name = !empty($user->prenom) ? $user->prenom : (!empty($_SESSION['prenom']) ? $_SESSION['prenom'] : '');
$last_name = !empty($user->nom) ? $user->nom : (!empty($_SESSION['nom']) ? $_SESSION['nom'] : '');
$initials = strtoupper(substr($first_name !== '' ? $first_name : 'U', 0, 1) . substr($last_name !== '' ? $last_name : 'L', 0, 1));
$has_affiliate = isset($_SESSION['niveau_adhesion']) && (int) $_SESSION['niveau_adhesion'] === 3;
$aff_url = '';
if ($has_affiliate && !empty($user->affiliated_code)) {
    $aff_url = base_url() . $lg . '/inscription?affiliation_code=' . rawurlencode($user->affiliated_code);
}
$settings_target_lang = ($lg === 'en') ? 'fr' : 'en';
$settings_lang_code = strtoupper($lg === 'en' ? 'en' : 'fr');
$settings_lang_label = ($lg === 'en') ? t('settings_language_english') : t('settings_language_french');
?>
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/settings.css' ?>?v=20260722a">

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
                        <?= t('settings_page_badge') ?>
                    </span>
                    <h1 class="ulif_settings_hero__title">
                        <?= t('settings_page_title') ?>
                    </h1>
                    <p class="ulif_settings_hero__text"><?= t('settings_page_subtitle') ?></p>
                </div>
                <div class="ulif_settings_hero__monogram" aria-hidden="true">
                    <span>U</span>
                    <small>Profile</small>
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
                            <p><?= t('settings_profile_hint') ?></p>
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
                                    <small><?= t('settings_details_hint') ?></small>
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

                <?php if ($has_affiliate): ?>
                <aside class="ulif_settings_side ulif_settings_reveal" style="--ulif-settings-delay: 140ms;">
                    <div class="ulif_settings_identity_card">
                        <span class="ulif_settings_identity_card__eyebrow"><?= t('settings_profile_kicker') ?></span>
                        <span class="ulif_settings_identity_card__orbit" aria-hidden="true"></span>
                        <span class="ulif_settings_identity_card__avatar" aria-hidden="true"><?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') ?></span>
                        <div class="ulif_settings_identity_card__copy">
                            <strong><?= htmlspecialchars(trim($first_name . ' ' . $last_name), ENT_QUOTES, 'UTF-8') ?></strong>
                            <small><?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?></small>
                        </div>
                        <div class="ulif_settings_identity_card__status">
                            <span aria-hidden="true"></span>
                            <?= t('settings_affiliate_chip') ?>
                        </div>
                    </div>

                    <article class="ulif_settings_card ulif_settings_card--affiliate">
                        <div class="ulif_settings_card__head">
                            <div class="ulif_settings_card__icon" aria-hidden="true">
                                <i class="fa fa-users"></i>
                            </div>
                            <div>
                                <span class="ulif_settings_kicker"><?= t("Espace d'affiliation") ?></span>
                                <h2><?= t("Code d'affiliation") ?></h2>
                                <p><?= t('settings_affiliate_share_and_earn') ?></p>
                            </div>
                        </div>

                        <form id="fgenerate_affiliated_code" action="<?= 'update_user' ?>" method="post" class="ulif_settings_form">
                            <div class="ulif_settings_field">
                                <label for="affiliated_code"><?= t("Code d'affiliation") ?></label>
                                <input name="affiliated_code" type="text" class="ulif_settings_input" id="affiliated_code"
                                    value="<?= htmlspecialchars($user->affiliated_code, ENT_QUOTES, 'UTF-8') ?>"
                                    readonly placeholder="<?= t('settings_affiliate_generate_code_placeholder') ?>">
                            </div>

                            <?php if (!empty($user->affiliated_code)): ?>
                            <div class="ulif_settings_field">
                                <label for="affiliated_url"><?= t('settings_affiliate_url') ?></label>
                                <div class="ulif_settings_copy_row">
                                    <input type="text" class="ulif_settings_input" id="affiliated_url"
                                        value="<?= htmlspecialchars($aff_url, ENT_QUOTES, 'UTF-8') ?>" readonly>
                                    <button class="ulif_settings_copy_btn" type="button" onclick="copyAffiliationUrl()"
                                        title="<?= t('settings_affiliate_copy_link') ?>">
                                        <i class="fa fa-clone" aria-hidden="true"></i>
                                    </button>
                                </div>
                                <span id="copy-toast" class="ulif_settings_copy_toast d-none">
                                    <i class="fa fa-check-circle" aria-hidden="true"></i> <?= t('affiliate_copied') ?>
                                </span>
                            </div>

                            <button type="button" class="ulif_settings_btn ulif_settings_btn--primary" data-toggle="modal" data-target="#shareAffiliationModal">
                                <i class="fa fa-share-alt" aria-hidden="true"></i>
                                <?= t('Partager') ?>
                            </button>
                            <?php endif; ?>

                            <div class="d-none">
                                <input name="web" type="hidden" value="1">
                                <input name="af_name" type="hidden" value="<?= htmlspecialchars($user->nom, ENT_QUOTES, 'UTF-8') ?>">
                                <input name="af_surname" type="hidden" value="<?= htmlspecialchars($user->prenom, ENT_QUOTES, 'UTF-8') ?>">
                                <input name="id_user" type="hidden" value="<?= (int) $user->id_user ?>">
                                <input class="date_perso" value="<?= htmlspecialchars($day, ENT_QUOTES, 'UTF-8') ?>" name="day" type="hidden" required>
                                <input class="date_perso" value="<?= htmlspecialchars($month, ENT_QUOTES, 'UTF-8') ?>" name="month" type="hidden" required>
                                <input class="date_perso" value="<?= htmlspecialchars($year, ENT_QUOTES, 'UTF-8') ?>" name="year" type="hidden" required>
                            </div>

                            <?php if ($user->affiliated_code == null): ?>
                            <button class="ulif_settings_btn ulif_settings_btn--primary" type="submit">
                                <i class="fa fa-magic" aria-hidden="true"></i>
                                <?= t('Get Code') ?>
                            </button>
                            <?php endif; ?>
                        </form>
                    </article>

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
                <?php else: ?>
                <aside class="ulif_settings_side ulif_settings_side--lang-only ulif_settings_reveal" style="--ulif-settings-delay: 140ms;">
                    <div class="ulif_settings_identity_card">
                        <span class="ulif_settings_identity_card__eyebrow"><?= t('settings_profile_kicker') ?></span>
                        <span class="ulif_settings_identity_card__orbit" aria-hidden="true"></span>
                        <span class="ulif_settings_identity_card__avatar" aria-hidden="true"><?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') ?></span>
                        <div class="ulif_settings_identity_card__copy">
                            <strong><?= htmlspecialchars(trim($first_name . ' ' . $last_name), ENT_QUOTES, 'UTF-8') ?></strong>
                            <small><?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?></small>
                        </div>
                        <div class="ulif_settings_identity_card__status">
                            <span aria-hidden="true"></span>
                            <?= t('settings_profile_hint') ?>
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
                <?php endif; ?>

            </div>
        </section>
    </div>
</div>

<?php if ($has_affiliate && !empty($user->affiliated_code)): ?>
<div class="modal fade" id="shareAffiliationModal" tabindex="-1" role="dialog" aria-labelledby="shareModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content ulif_settings_modal">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title" id="shareModalLabel"><?= t('settings_affiliate_share_modal_title') ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center p-4">
                <p class="ulif_settings_modal__text"><?= t('settings_affiliate_choose_network') ?></p>
                <div class="ulif_settings_share_grid">
                    <a href="https://api.whatsapp.com/send?text=<?= rawurlencode(t('settings_affiliate_whatsapp_message') . ' ' . $aff_url) ?>"
                       target="_blank" rel="noopener" class="ulif_settings_share_item">
                        <span class="ulif_settings_share_circle ulif_settings_share_circle--whatsapp">
                            <i class="fa fa-whatsapp" aria-hidden="true"></i>
                        </span>
                        <span>WhatsApp</span>
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= rawurlencode($aff_url) ?>"
                       target="_blank" rel="noopener" class="ulif_settings_share_item">
                        <span class="ulif_settings_share_circle ulif_settings_share_circle--facebook">
                            <i class="fa fa-facebook" aria-hidden="true"></i>
                        </span>
                        <span>Facebook</span>
                    </a>
                    <a href="mailto:?subject=<?= rawurlencode(t('settings_affiliate_email_subject')) ?>&body=<?= rawurlencode(t('settings_affiliate_email_body') . "\n\n" . $aff_url) ?>"
                       class="ulif_settings_share_item">
                        <span class="ulif_settings_share_circle ulif_settings_share_circle--email">
                            <i class="fa fa-envelope" aria-hidden="true"></i>
                        </span>
                        <span>Email</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyAffiliationUrl() {
    var copyText = document.getElementById('affiliated_url');
    if (!copyText) return;
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(copyText.value).then(function () {
        var toast = document.getElementById('copy-toast');
        if (!toast) return;
        toast.classList.remove('d-none');
        toast.classList.add('is-visible');
        setTimeout(function () {
            toast.classList.add('d-none');
            toast.classList.remove('is-visible');
        }, 2000);
    });
}
</script>
<?php endif; ?>

<script>
(function () {
    var page = document.querySelector('[data-ulif-settings]');
    if (!page) return;
    requestAnimationFrame(function () {
        page.classList.add('is-ready');
    });
})();
</script>
