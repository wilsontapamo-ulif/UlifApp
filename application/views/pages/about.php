<div class="section_about_1">

    <div class="container">

        <div class="row">

            <div class="col-sm-12 col-md-7">

                <h3 class="text-center text-md-left sous_titre_about" style="text-transform: none"><?=t("titre_about")?></h3>

                <h2 class="titre_section"><span style="text-transform: none">ulif.app,</span> <?=t("sub_titre_about")?></h2>

                <p class="text-justify">

                    <?=t("description_about")?>

                </p>

            </div>

            <div class="col-sm-12 col-md-5">

                <img class="img-fluid img_about" src="<?=base_url().'importations/assets/img/formations.jpg'?>" alt="img_about">

            </div>

        </div>

    </div>

</div>



<div class="section_categories shop">

    <div class="container">

        <div class="row">

            <div class="col">

                <h2 class="titre_section"><?=t("choose_plan")?></h2>

            </div>

        </div>

        <div class="row">

            <div class="col-sm-12 col-md-4">

                <img class="img-fluid img_about_3" src="<?=base_url().'importations/assets/img/formations.jpg'?>" alt="img_about">

            </div>

            <div class="col-sm-12 offset-md-1 col-md-7">

                <h2 class="titre_section"><?=t("plan_free")?></h2>

                <p class="text-justify">

                    <?=t("description_free")?>

                </p>

                <p class="text-md-left text-center">

                    <a href="<?=base_url().$lg.'/abonnement/'?>" class="btn btn-lg btn_join_us">

                        <?=t("je_mabonne")?></a>

                </p>

            </div>

        </div>

        <?php if(isset($plans) && !empty($plans)): ?>

            <?php foreach($plans as $plan): ?>

            <div class="row">

                <div class="col-sm-12 col-md-4">

                    <img class="img-fluid img_about_3" src="<?=base_url().'importations/assets/img/coaching_entreprises.jpg'?>" alt="img_about">

                </div>

                <div class="col-sm-12 offset-md-1 col-md-7">

                    <h2 class="titre_section"><?=$plan->nom_plan?></h2>

                    <p class="text-justify">

                        <strong><?=$plan->prix?> <?=$plan->devise?></strong> / <?=$plan->duree_mois?> mois

                    </p>

                    <p class="text-justify">

                        <?=t("description_20$")?>

                        <br>

                        <?=t("abonnement_20$")?>

                    <ol>

                        <li><?=t("avantage_1")?></li>

                        <li><?=t("avantage_2")?></li>

                        <li><?=t("avantage_3")?></li>

                        <li><?=t("avantage_4")?></li>

                    </ol>

                    </p>

                    <p class="text-md-left text-center">

                        <a href="<?=base_url().$lg.'/abonnement/'?>" class="btn btn-lg btn_join_us"><?=t("je_mabonne")?></a>

                    </p>

                </div>

            </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

    <br>

    <br>

    <br>

</div>

