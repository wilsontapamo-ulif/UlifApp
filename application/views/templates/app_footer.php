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



            <div class="col-6 col-md-3">



                <h3 class="titre_footer">



                    <?=t("program")?>



                </h3>



                <p class="box_lien_footer">



                    <a href="#" class="lien_footer">



                        <?=t("all_programs")?>



                    </a>



                </p>



                <p class="box_lien_footer">



                    <a href="#" class="lien_footer">



                        <?=t("download_app")?>



                    </a>



                </p>



                <p class="box_lien_footer">



                    <a href="<?=base_url().$lg.'/inscription/'?>" class="lien_footer">



                        <?=t("become_member")?>



                    </a>



                </p>



            </div>



            <div class="col-6 col-md-3">



                <h3 class="titre_footer">



                    <?=t("about")?>



                </h3>



                <p class="box_lien_footer">



                    <a href="<?=base_url().$lg.'/about/'?>" class="lien_footer">



                        <?=t("who_we_are")?>



                    </a>



                </p>







                <p class="box_lien_footer">



                    <a href="<?=base_url().$lg.'/category/'?>" class="lien_footer">



                        <?=t("ours_trainings")?>



                    </a>



                </p>



                <p class="box_lien_footer">



                    <a href="<?=base_url().$lg.'/faq/'?>" class="lien_footer">FAQs</a>



                </p>



            </div>



            <div class="col-6 col-md-3">



                <h3 class="titre_footer">



                    <?=t("events")?>



                </h3>



                <p class="box_lien_footer">



                    <a href="#" class="lien_footer"><?=t("school_en")?></a>



                </p>



                <p class="box_lien_footer">



                    <a href="#" class="lien_footer">



                        Transform-Action</a>



                </p>



                <p class="box_lien_footer">



                    <a href="<?=base_url().$lg.'/events/'?>" class="lien_footer">



                        <?=t("seminars")?>



                    </a>



                </p>



            </div>



            <div class="col-6 col-md-3">



                <h3 class="titre_footer">



                    <?=t("contact_us")?>



                </h3>



                <p class="box_lien_footer">



                    <a href="<?=base_url().$lg.'/contact/'?>" class="lien_footer">



                        <?=t("contact_us")?>



                    </a>



                </p>



                <p class="box_lien_footer">



                    <a href="<?='https://wa.me/237690462829?text='.urlencode(t('msg_partner'))?>" class="lien_footer">



                        <?=t("become_partner")?>



                    </a>



                </p>



                <p class="box_lien_footer">



                    <a href="tel:+237690462829" class="lien_footer">(+237) 690 462 829</a>



                </p>



            </div>



                </div>

            </div>



        </div>



        <!-- Ligne réseaux sociaux : libellé + icônes alignés horizontalement (partial réutilisable). -->
        <div class="row ulif_footer_social_row">



            <div class="col-12">



                <div class="ulif_footer_social_bar">



                    <span class="suivez_nous ulif_footer_social_label"><?=t("follow_us")?></span>



                    <?php $this->load->view('templates/partials/ulif_social_links'); ?>



                </div>



            </div>



        </div>



    </div>



</div>



<div class="footer">



    <div class="container">



        <div class="row">



            <div class="col-sm-12">



                <p class="copyright end_zone_description" style="font-family: 'Open Sans Light'">Copyright 2026 ulif.app -

                    All Rights Reserved</p>



            </div>



        </div>



    </div>



</div>