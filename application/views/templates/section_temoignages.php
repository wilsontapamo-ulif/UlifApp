<!-- suzy tache mobapp 45 — Témoignages : fils décoratifs orange en haut à gauche et en bas à droite. -->
<div class="section_temoignages">
    <div class="ulif_testi_threads" aria-hidden="true">
        <span class="ulif_testi_thread ulif_testi_thread--1"></span>
        <span class="ulif_testi_thread ulif_testi_thread--2"></span>
        <span class="ulif_testi_thread ulif_testi_thread--3"></span>
        <span class="ulif_testi_thread ulif_testi_thread--4"></span>
        <span class="ulif_testi_thread ulif_testi_thread--5"></span>
        <span class="ulif_testi_thread ulif_testi_thread--6"></span>
        <span class="ulif_testi_thread ulif_testi_thread--7"></span>
        <span class="ulif_testi_thread ulif_testi_thread--8"></span>
        <span class="ulif_testi_thread ulif_testi_thread--9"></span>
        <span class="ulif_testi_thread ulif_testi_thread--10"></span>
        <span class="ulif_testi_orb ulif_testi_orb--1"></span>
        <span class="ulif_testi_orb ulif_testi_orb--2"></span>
    </div>
    <div class="container section_temoignages__inner">
        <div class="row ulif_testi_header_row text-center">
            <h2 class="titre_section_colore w-100"><?=t("titre_testi")?></h2>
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
