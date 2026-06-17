
<div class="section_about_3 d-none">
    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-md-4" data-aos-duration="1000" data-aos="fade-right">
                <img class="img-fluid img_about_3" src="<?=base_url().'importations/assets/img/formations.jpg'?>" alt="img_about">
            </div>
            <div class="col-sm-12 offset-md-1 col-md-7" data-aos-duration="1000" data-aos="fade-left">
                <h2 class="titre_section"><?=t("why_ulif")?></h2>
                <p>
                    <?=t("d_why1")?>
                    <br>
                    <?=t("d_why2")?>
                </p>
                <p class="text-md-left text-center">
                    <a href="<?=base_url().$lg.'/inscription/'?>" class="btn btn-lg btn_join_us"><?=t("btn_inscription")?></a>
                </p>
            </div>
        </div>
    </div>
    <br><br>
</div>

<div class="section_temoignages">
    <div class="container">
        <div class="row">
            <h2 class="titre_section_colore w-100">
                <?=t("titre_testi")?>
            </h2>
            <div class="trait_long"></div>
        </div>
        <div class="row" data-aos="fade-left" data-aos-duration="1000">
            <div class="temoignages w-100">
                <?php $i = 1; foreach ($testis as $testi):?>
                    <?php $testi_libelle = localized_db_field($testi, 'libelle'); $testi_description = localized_db_field($testi, 'description'); ?>
                    <div class="col-xs-12 col-sm-12 col-md-4">
                        <div class="mx-auto carte_temoignage d-none d-md-block" style="width: 20rem; position: relative">
                            <h5 class="card-title titre_temoignage"><?=$testi_libelle?></h5>
                            <p class="card-text text-justify" id="<?='testi'.$i?>">
                                <?=substr($testi_description, 0, 200)."...";?>
                                <span class="d-inline-block btn modal-trigger" data-toggle="modal" data-target="<?= '#preview'.$i ?>">
                                    <i class="fa fa-caret-down"></i>
                                </span>
                            </p>
                            <div class="zone_auteur">
                                <img class="img_temoignage" src="<?=$testi->img_auteur?>" alt="<?=$testi->nom_auteur?>">
                                <p class="card-text auteur_t"><?=$testi->nom_auteur?></p>
                                <p class="card-text profession"><?=$testi->profession_auteur?></p>
                            </div>
                        </div>
                        <div class="mx-auto carte_temoignage d-sm-block d-md-none" style="width: 17rem; position: relative">
                            <h5 class="card-title titre_temoignage"><?=$testi_libelle?></h5>
                            <p class="card-text text-justify" id="<?='testi'.$i?>">
                                <?=substr($testi_description, 0, 200)."...";?>
                                <span class="d-inline-block btn modal-trigger" data-toggle="modal" data-target="<?= '#preview'.$i ?>">
                                    <i class="fa fa-caret-down"></i>
                                </span>
                            </p>
                            <div class="zone_auteur">
                                <img class="img_temoignage" src="<?=$testi->img_auteur?>" alt="<?=$testi->nom_auteur?>">
                                <p class="card-text auteur_t"><?=$testi->nom_auteur?></p>
                                <p class="card-text profession"><?=$testi->profession_auteur?></p>
                                <?php $i++;?>
                            </div>
                        </div>
                    </div>
                <?php endforeach;?>
            </div>

        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-sm-12">
            <?php $i = 1; foreach ($testis as $testi):?>
                <?php $testi_libelle = localized_db_field($testi, 'libelle'); $testi_description = localized_db_field($testi, 'description'); ?>
                <!-- Modal Pour Afficher la totalité d'un témoignage! -->
                <div class="modal fade" id="<?= 'preview'.$i ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLongTitle"><?= $testi_libelle ?></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <p class="text-justify">
                                    <?= $testi_description;?>
                                </p>
                                <?php $i++;?>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn_add" data-dismiss="modal"><?=t("close")?></button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach;?>
        </div>
    </div>
</div>

<div class="section_about_2">
    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-md-3 box_cat" align="center" data-aos="zoom-in" data-aos-duration="1000">
                <a href="#" class="lien_categorie">
                    <img src="<?=base_url().'importations/assets/img/cours.jpg'?>" style="width: 200px; height: 150px; padding: 0px;" alt="icone main" class="img-thumbnail rounded shadow-sm mt-3">
                    <p class="description_cat_pop"><?=t("more_than_25")?></p>
                </a>
            </div>

            <div class="col-sm-12 col-md-3 box_cat" align="center" data-aos="zoom-in" data-aos-duration="1000">
                <a href="#" class="lien_categorie">
                    <img src="<?=base_url().'importations/assets/img/format.jpg'?>" style="width: 200px; height: 150px; padding: 0px;" alt="icone main" class="img-thumbnail rounded shadow-sm mt-3">
                    <p class="description_cat_pop"><?=t("5_versions")?></p>
                </a>
            </div>

            <div class="col-sm-12 col-md-3 box_cat" align="center" data-aos="zoom-in" data-aos-duration="1000">
                <a href="#" class="lien_categorie">
                    <img src="<?=base_url().'importations/assets/img/path.jpg'?>" style="width: 200px; height: 150px; padding: 0px;" alt="icone main" class="img-thumbnail rounded shadow-sm mt-3">
                    <p class="description_cat_pop"><?=t("special_path")?></p>
                </a>
            </div>

            <div class="col-sm-12 col-md-3 box_cat" align="center" data-aos="zoom-in" data-aos-duration="1000">
                <a href="#" class="lien_categorie">
                    <img src="<?=base_url().'importations/assets/img/students.jpg'?>" style="width: 200px; height: 150px; padding: 0px;" alt="icone main" class="img-thumbnail rounded shadow-sm mt-3">
                    <p class="description_cat_pop"><?=t("more_than_100")?></p>
                </a>
            </div>
        </div>
    </div>
</div>
