<!-- Première section accueil : classe dédiée pour l'ajustement mobile du titre sous le header fixe. -->
<div class="bg_principal section_accueil_hero">

    <div class="container">



        <?php if(isset($_SESSION["message"])):?>

            <div class="row">

                <div class="mt-3 text-center bg-danger text-white col-sm-12 col-md-8 offset-md-2 rounded shadow-sm p-1" style="font-size: medium;">

                    <?=$_SESSION["message"]?>

                </div>

            </div>

        <?php endif;?>

        <?php

        if(isset($_SESSION["message"]))

            unset($_SESSION["message"]);

        ?>



        <div class="row">

            <div class="col-sm-12 col-md-5">

                <div class="zone_titre" align="left" data-aos-duration="1000" data-aos="fade-up">

                    <h2 class="titre_section_principal d-md-none">

                        <?=t("text_principal_sm")?>

                    </h2>



                    <h2 class="titre_section_principal d-none d-md-block">

                        <?=t("text_principal_md")?>

                    </h2>


                    <?php if (!isset($_SESSION["id_user"])): ?>
                    <div class="logo_rs_bg_principal d-flex">

                        <br>

                        <a href="<?=base_url().$lg.'/inscription/'?>" class="btn btn-lg btn_join_us d-none d-md-block"><?=t("btn_inscription")?></a>

                        <a href="<?=base_url().$lg.'/inscription/'?>" class="btn btn-lg btn_join_us d-md-none mx-auto"><?=t("btn_inscription")?></a>

                    </div>
                    <?php endif; ?>

                    <div>

                        <br>

                        <img src="<?=base_url().'importations/assets/img/img_fleche.png'?>" class="img_fleche d-none d-md-block" >

                    </div>

                </div>

            </div>

            <div class="col-sm-12 col-md-6" align="center" data-aos-duration="1000" data-aos="fade-bottom">

                <div class="embed-responsive embed-responsive-16by9 image_accueil">

                    <iframe style="border: 3px solid #E09620" class="embed-responsive-item cadre_video" src="https://www.youtube.com/embed/rbR_hhP7QX4" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>

                </div>

            </div>

        </div>

    </div>

</div>

