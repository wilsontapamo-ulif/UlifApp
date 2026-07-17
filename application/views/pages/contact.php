<link rel="stylesheet" href="<?=base_url().'importations/assets/css/contact.css'?>?v=20260714c">

<div class="page-contact">
    <div class="page-contact__grid" aria-hidden="true"></div>

<!-- =========================================================
     EN-TÊTE
     ========================================================= -->
<div class="section-contact-hero">
    <div class="container text-center">
        <span class="contact-badge" data-aos="fade-up" data-aos-duration="600"><?=t("contact_us_2")?></span>
        <h1 class="contact-titre" data-aos="fade-up" data-aos-duration="700" data-aos-delay="100"><?=t("keep_touch")?></h1>
        <p class="contact-soustitre" data-aos="fade-up" data-aos-duration="700" data-aos-delay="200"><?=t("we_stay")?></p>
    </div>
</div>

<!-- =========================================================
     CORPS — PANNEAU INFOS + FORMULAIRE
     ========================================================= -->
<div class="section-contact-body">
    <div class="container">

        <?php if(isset($_SESSION["message"])): ?>
        <div class="row">
            <div class="col-sm-12 col-md-8 offset-md-2">
                <div class="contact-flash-message" data-aos="fade-down" data-aos-duration="500">
                    <i class="fa fa-check-circle"></i> <?=$_SESSION["message"]?>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <?php if(isset($_SESSION["message"])) unset($_SESSION["message"]); ?>

        <div class="contact-split">

            <!-- ---------- PANNEAU INFOS (fond sombre) ---------- -->
            <div class="contact-info-panel" data-aos="fade-right" data-aos-duration="800">

                <div class="contact-info-item" style="animation-delay:0.15s;">
                    <div class="contact-info-icon">
                        <i class="fa fa-phone" aria-hidden="true"></i>
                    </div>
                    <div>
                        <p class="contact-info-label"><?=t("phone")?></p>
                        <p class="contact-info-value">(+237) 690 462 829</p>
                    </div>
                </div>

                <div class="contact-info-item" style="animation-delay:0.25s;">
                    <div class="contact-info-icon contact-info-icon-whatsapp">
                        <i class="fa fa-whatsapp" aria-hidden="true"></i>
                        <span class="contact-pulse-dot"></span>
                    </div>
                    <div>
                        <p class="contact-info-label"><?=t("on_line")?></p>
                        <p class="contact-info-value">(+237) 690 462 829</p>
                    </div>
                </div>

                <div class="contact-info-item" style="animation-delay:0.35s;">
                    <div class="contact-info-icon">
                        <i class="fa fa-envelope" aria-hidden="true"></i>
                    </div>
                    <div>
                        <p class="contact-info-label"><?=t("mail_address")?></p>
                        <p class="contact-info-value">training@ulif.app</p>
                    </div>
                </div>

                <div class="contact-response-badge" data-aos="fade-up" data-aos-duration="500" data-aos-delay="450">
                    <i class="fa fa-clock-o"></i> <?=t("reponse_24h")?>
                </div>

                <div class="contact-trust-row" data-aos="fade-up" data-aos-duration="500" data-aos-delay="550">
                    <div class="contact-trust-item">
                        <i class="fa fa-shield"></i>
                        <span><?=t("trust_securise")?></span>
                    </div>
                    <div class="contact-trust-item">
                        <i class="fa fa-bolt"></i>
                        <span><?=t("trust_rapide")?></span>
                    </div>
                    <div class="contact-trust-item">
                        <i class="fa fa-users"></i>
                        <span><?=t("trust_humain")?></span>
                    </div>
                </div>
            </div>

            <!-- ---------- FORMULAIRE (carte élevée) ---------- -->
            <div class="contact-form-panel" data-aos="fade-left" data-aos-duration="800">
                <form id="fsign_in" action="<?='contact_us'?>" method="post">

                    <div class="contact-field-group">
                        <label for="input_nom"><?=t("name")?></label>
                        <div class="contact-field-wrapper">
                            <i class="fa fa-user"></i>
                            <input name="nom" type="text" id="input_nom" placeholder="<?=t("type_name")?>" required>
                        </div>
                    </div>

                    <div class="contact-field-group">
                        <label for="input_email"><?=t("mail_address")?></label>
                        <div class="contact-field-wrapper">
                            <i class="fa fa-at"></i>
                            <input name="email" type="email" id="input_email" placeholder="<?=t("type_email")?>" required>
                        </div>
                    </div>

                    <div class="contact-field-group">
                        <label for="input_tel"><?=t("phone_number")?></label>
                        <div class="contact-field-wrapper">
                            <i class="fa fa-phone"></i>
                            <input name="telephone" type="tel" id="input_tel" placeholder="<?=t("phone_number")?>" required>
                        </div>
                    </div>

                    <div class="contact-field-group">
                        <label for="input_message"><?=t("your_message")?></label>
                        <div class="contact-field-wrapper contact-field-wrapper-textarea">
                            <textarea name="message" id="input_message" rows="4" placeholder="<?=t("your_message")?>" required></textarea>
                        </div>
                    </div>

                    <!-- Champ piège anti-spam (remplace le reCAPTCHA) : invisible pour un humain, rempli automatiquement par la plupart des bots -->
                    <div class="contact-honeypot" aria-hidden="true">
                        <label for="site_web">Site web</label>
                        <input type="text" name="site_web" id="site_web" tabindex="-1" autocomplete="off">
                    </div>

                    <input type="hidden" name="web" value="1">

                    <button type="submit" class="contact-btn-submit">
                        <span><?=t("contacter")?></span> <i class="fa fa-paper-plane"></i>
                    </button>

                    <!-- <p class="contact-form-footnote"><?=t("contact_footnote")?></p> -->
                </form>
            </div>

        </div>

        <!-- ---------- CARTE ---------- -->
        <div class="contact-map-wrap" data-aos="fade-up" data-aos-duration="700">
            <div class="contact-map-frame">
                <iframe
                    class="contact-map-iframe"
                    title="<?= ($lg === 'en') ? 'Emombo 2e, top floor above Boulangerie Kelvis — Yaoundé, Cameroon' : 'Emombo 2e, dernier étage au-dessus de la boulangerie Kelvis — Yaoundé, Cameroun' ?>"
                    src="https://www.openstreetmap.org/export/embed.html?bbox=11.53592%2C3.85458%2C11.55592%2C3.87458&amp;layer=mapnik&amp;marker=3.86458%2C11.54592"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen></iframe>
            </div>
            <p class="contact-map-caption">
                <i class="fa fa-map-marker" aria-hidden="true"></i>
                <?= ($lg === 'en') ? 'Emombo 2e, top floor above Boulangerie Kelvis — Yaoundé, Cameroon' : 'Emombo 2e, dernier étage au-dessus de la boulangerie Kelvis — Yaoundé, Cameroun' ?>
                <a href="https://www.openstreetmap.org/?mlat=3.86458&amp;mlon=11.54592#map=16/3.86458/11.54592"
                   target="_blank"
                   rel="noopener noreferrer"><?= ($lg === 'en') ? 'Open map' : 'Ouvrir la carte' ?></a>
            </p>
        </div>
    </div>
</div>

</div><!-- /.page-contact -->