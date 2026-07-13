<!-- suzy tache mobapp 45 — Témoignages v4 : timeline verticale, cartes alternées gauche/droite. -->
<div class="section_temoignages section_temoignages_v3 section_temoignages_v4">
    <div class="container section_temoignages__inner">
        <div class="ulif-coverflow-header ulif-coverflow-header--glass">
            <div class="ulif-coverflow-header__badge"><?= t('badge_testi') ?></div>
            <h2 class="ulif-coverflow-header__title ulif-coverflow-header__title--shimmer"><?= t('titre_testi') ?></h2>
            <p class="ulif-coverflow-header__text"><?= t('desc_testi') ?></p>
            <div class="ulif-coverflow-header__separator" aria-hidden="true">
                <span></span>
                <i class="fa fa-star"></i>
                <span></span>
            </div>
        </div>

        <div class="ulif_testi_timeline" data-aos="fade-up" data-aos-duration="900">
            <div class="ulif_testi_timeline__axis" aria-hidden="true"></div>

            <?php $i = 1; foreach ($testis as $testi): ?>
                <?php
                    $testi_libelle = localized_db_field($testi, 'libelle');
                    $testi_description = localized_db_field($testi, 'description');
                    $ulif_testi_side = ($i % 2 === 0) ? 'right' : 'left';
                ?>
                <article class="ulif_testi_timeline__row ulif_testi_timeline__row--<?= $ulif_testi_side ?> carte_temoignage">
                    <div class="ulif_testi_timeline__profile">
                        <div class="ulif_testi_timeline__wire ulif_testi_timeline__wire--top" aria-hidden="true"></div>
                        <img class="ulif_testi_timeline__photo img_temoignage"
                            src="<?= htmlspecialchars($testi->img_auteur, ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($testi->nom_auteur, ENT_QUOTES, 'UTF-8') ?>">
                        <p class="ulif_testi_timeline__name auteur_t"><?= htmlspecialchars($testi->nom_auteur, ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="ulif_testi_timeline__role profession"><?= htmlspecialchars($testi->profession_auteur, ENT_QUOTES, 'UTF-8') ?></p>
                        <div class="ulif_testi_timeline__wire ulif_testi_timeline__wire--bottom" aria-hidden="true"></div>
                    </div>

                    <div class="ulif_testi_timeline__bubble">
                        <p class="ulif_testi_timeline__bubble-label"><?= t('testi_feedback_label') ?></p>
                        <h3 class="ulif_testi_timeline__bubble-title titre_temoignage"><?= htmlspecialchars($testi_libelle, ENT_QUOTES, 'UTF-8') ?></h3>
                        <p class="ulif_testi_timeline__bubble-text card-text text-justify" id="<?= 'testi' . $i ?>">
                            <?= substr($testi_description, 0, 200) . '...'; ?>
                            <button type="button"
                                class="ulif_testi_timeline__more modal-trigger btn btn-link p-0"
                                data-toggle="modal"
                                data-target="<?= '#preview' . $i ?>"
                                aria-label="Lire la suite">
                                <i class="fa fa-caret-down" aria-hidden="true"></i>
                            </button>
                        </p>
                        <div class="ulif_testi_timeline__stars" aria-label="5 étoiles">
                            <?php for ($s = 0; $s < 5; $s++): ?>
                                <i class="fa fa-star" aria-hidden="true"></i>
                            <?php endfor; ?>
                        </div>
                    </div>
                </article>
            <?php $i++; endforeach; ?>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-sm-12">
            <?php $i = 1; foreach ($testis as $testi): ?>
                <?php
                    $testi_libelle = localized_db_field($testi, 'libelle');
                    $testi_description = localized_db_field($testi, 'description');
                ?>
                <div class="modal fade" id="<?= 'preview' . $i ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLongTitle"><?= htmlspecialchars($testi_libelle, ENT_QUOTES, 'UTF-8') ?></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <p class="text-justify"><?= $testi_description ?></p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn_add" data-dismiss="modal"><?= t('close') ?></button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php $i++; endforeach; ?>
        </div>
    </div>
</div>
