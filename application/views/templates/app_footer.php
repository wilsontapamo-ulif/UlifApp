<footer class="ulif_site_footer">
    <style>
        /* Footer: place social icons beside label (icons first), reduce sizes and tighten vertical spacing */
        .ulif_site_footer .ulif_footer_social_bar { text-align: center; display:flex; align-items:center; justify-content:center; gap:8px; flex-wrap:wrap; }
        .ulif_site_footer .suivez_nous { display:inline-block; margin:0; font-weight:600; }
        .ulif_footer_social_icons { margin:0; display:inline-flex; gap:6px; }
        .ulif_site_footer .ulif_social_btn { display:inline-flex; align-items:center; justify-content:center; margin:0 4px; padding:4px; width:28px; height:28px; border-radius:50%; }
        .ulif_site_footer .ulif_social_btn i { font-size:12px; line-height:1; }
        /* Reduce footer vertical padding to lift footer up */
        .app_footer .container { padding-top:16px !important; padding-bottom:8px !important; }
        .footer .container { padding-top:6px; padding-bottom:8px; }

        /* Increase spacing between footer columns (no underline on titles) */
        .ulif_footer_links_row { gap: 0; display:flex; flex-wrap:wrap; width: 100%; }
        .ulif_footer_links_row .ulif_footer_col { padding: 14px 16px; }
        .ulif_footer_links_row .ulif_footer_col .titre_footer { padding-bottom:6px; display:inline-block; color: #fff; }

        /* Highlight specific words in brand summary */
        .ulif_footer_brand_summary .highlight-orange { color: #E09620; font-weight:600; }

        /* Restore subtle white top border and tighten vertical spacing */
        .ulif_footer_social_row { margin-top: 6px; padding-top: 8px; border-top: 1px solid rgba(255,255,255,0.12) !important; box-shadow: none; }
        .ulif_footer_social_bar { gap:10px; padding-left: 0; }
        .ulif_footer_social_bar .ulif_footer_social_icons { margin-right: 8px; }
        /* Reduce footer paddings to lift copyright and brand summary */
        .app_footer .container { padding-top:12px !important; padding-bottom:6px !important; }
        .footer .container { padding-top:4px; padding-bottom:6px; }
        .ulif_footer_brand_col { margin-bottom: 4px; }

        /* Desktop : marque à gauche, liens répartis équitablement sur toute la largeur */
        @media only screen and (min-width: 992px) {
            .ulif_footer_social_bar { justify-content: flex-start; }
            .ulif_footer_brand { align-items: flex-start; text-align: left; }
            .ulif_footer_links_row {
                display: flex !important;
                flex-wrap: nowrap;
                justify-content: space-between;
                align-items: flex-start;
                width: 100%;
                gap: 0 !important;
            }
            .ulif_footer_links_row .ulif_footer_col {
                flex: 1 1 0 !important;
                max-width: none !important;
                width: auto !important;
            }
        }

        /* Mobile / tablette : tout le contenu footer centré */
        @media only screen and (max-width: 991.98px) {
            .ulif_footer_brand_col,
            .ulif_footer_brand,
            .ulif_footer_brand_summary,
            .ulif_footer_links_row,
            .ulif_footer_links_row .ulif_footer_col,
            .ulif_footer_links_row .titre_footer,
            .ulif_footer_links_row .box_lien_footer,
            .ulif_footer_social_row,
            .footer .copyright {
                text-align: center !important;
            }
            .ulif_footer_brand {
                align-items: center !important;
            }
            .ulif_footer_brand_summary {
                margin-left: auto;
                margin-right: auto;
                max-width: 100%;
            }
            /* Grille 2 colonnes sans gap horizontal (évite le wrap + trait fantôme) */
            .ulif_footer_links_row {
                display: flex !important;
                flex-wrap: wrap;
                justify-content: center;
                gap: 8px 0 !important;
            }
            .ulif_footer_links_row .ulif_footer_col {
                flex: 0 0 50% !important;
                max-width: 50% !important;
                width: 50% !important;
                padding-left: 8px;
                padding-right: 8px;
                box-sizing: border-box;
            }
            .ulif_footer_links_row .titre_footer {
                display: block !important;
            }
            .ulif_footer_links_row .titre_footer::after {
                margin-left: auto !important;
                margin-right: auto !important;
            }
            .ulif_footer_social_bar {
                justify-content: center !important;
            }
            .ulif_footer_social_icons,
            .ulif_social_links {
                justify-content: center;
                margin-left: auto;
                margin-right: auto;
            }
            /* Trait vertical entre les 2 colonnes (retrait uniquement sur la 1re) */
            .ulif_footer_links_row .ulif_footer_col:first-child::before {
                display: none !important;
            }
            .ulif_footer_links_row .ulif_footer_col:nth-child(2)::before {
                display: block !important;
                content: "" !important;
                position: absolute;
                top: 6px;
                bottom: 6px;
                left: 0;
                width: 1px;
                background: #ffffff;
                opacity: 0.35;
            }
        }
    </style>
    <div class="app_footer">
        <div class="container">
            <!-- Ligne supérieure : marque ULiF + colonnes de liens en disposition compacte. -->
            <div class="row ulif_footer_main_row">
                <!-- Bloc logo + résumé (partial réutilisable). -->
                <div class="col-12 col-lg-4 ulif_footer_brand_col">
                    <?php $this->load->view('templates/partials/ulif_footer_brand'); ?>
                </div>
                <!-- Colonnes de navigation regroupées pour limiter la hauteur du footer. -->
                <div class="col-12 col-lg-8">
                    <div class="row ulif_footer_links_row">
                        <div class="col-6 col-lg-6 ulif_footer_col">
                            <h3 class="titre_footer"><?=t("about")?></h3>
                            <p class="box_lien_footer"><a href="<?=base_url().$lg.'/about/'?>" class="lien_footer"><?=t("who_we_are")?></a></p>
                            <p class="box_lien_footer"><a href="<?=base_url().$lg.'/category/'?>" class="lien_footer"><?=t("ours_trainings")?></a></p>
                            <p class="box_lien_footer"><a href="<?=base_url().$lg.'/faq/'?>" class="lien_footer">FAQs</a></p>
                        </div>
                        <div class="col-6 col-lg-6 ulif_footer_col">
                            <h3 class="titre_footer"><?=t("contact_us")?></h3>
                            <p class="box_lien_footer"><a href="<?=base_url().$lg.'/contact/'?>" class="lien_footer"><?=t("contact_us")?></a></p>
                            <p class="box_lien_footer"><a href="<?='https://wa.me/237690462829?text='.urlencode(t('msg_partner'))?>" class="lien_footer"><?=t("become_partner")?></a></p>
                            <p class="box_lien_footer"><a href="tel:+237690462829" class="lien_footer">(+237) 690 462 829</a></p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Ligne réseaux sociaux : libellé + icônes alignés horizontalement (partial réutilisable). -->
            <div class="row ulif_footer_social_row">
                <div class="col-12">
                    <div class="ulif_footer_social_bar">
                        <div class="ulif_footer_social_icons">
                            <?php $this->load->view('templates/partials/ulif_social_links'); ?>
                        </div>
                        <span class="suivez_nous ulif_footer_social_label"><?=t("follow_us")?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <p class="copyright end_zone_description">Copyright 2026 ulif.SARL - All Rights Reserved</p>
                </div>
            </div>
        </div>
    </div>
</footer>
