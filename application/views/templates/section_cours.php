<?php
/* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi
 * Section cours populaires — coverflow 3D livres portrait viewport-fit
 */
?>
<div class="section_cours ulif-section-fit ulif-courses-compact" data-ulif-section-reveal> <?php /* Section compacte + reveal scroll */ ?>
    <div class="container ulif-section-fit__inner"> <?php /* Conteneur interne flex */ ?>

        <div class="ulif-coverflow-header ulif-coverflow-header--glass"> <?php /* En-tête style page à propos */ ?>
            <div class="ulif-coverflow-header__badge"><?=t("check_courses")?></div> <?php /* Badge */ ?>
            <h2 class="ulif-coverflow-header__title ulif-coverflow-header__title--shimmer"><?=t("popular_courses")?></h2> <?php /* Titre */ ?>
            <p class="ulif-coverflow-header__text"><?=t("popular_courses_desc")?></p> <?php /* Description */ ?>
            <div class="ulif-coverflow-header__separator" aria-hidden="true"> <?php /* Séparateur décoratif */ ?>
                <span></span>
                <i class="fa fa-star"></i>
                <span></span>
            </div>
        </div>

        <div class="ulif-section-fit__body"> <?php /* Zone carrousel */ ?>
            <div class="ulif-coverflow ulif-coverflow--courses" data-ulif-coverflow="courses" data-ulif-coverflow-visible="5"> <?php /* Carousel 3D livres */ ?>
                <button type="button" class="ulif-coverflow__arrow ulif-coverflow__arrow--prev" aria-label="Precedent" data-ulif-coverflow-prev> <?php /* Flèche précédente */ ?>
                    <i class="fa fa-chevron-left" aria-hidden="true"></i>
                    <span class="ulif-coverflow__arrow-dot" aria-hidden="true"></span>
                </button>

                <div class="ulif-coverflow__stage"> <?php /* Scène perspective 3D */ ?>
                    <div class="ulif-coverflow__track"> <?php /* Piste des slides */ ?>
                        <?php $ulif_coverflow_i = 0; foreach ($modules as $module): ?>
                            <div class="ulif-coverflow__slide" data-ulif-coverflow-slide="<?=$ulif_coverflow_i?>">
                                <a href="<?=base_url().$lg.'/product/'.$module->data_id?>" class="lien_categorie ulif-coverflow__card ulif-coverflow__card--book" aria-label="<?=htmlspecialchars(localized_db_field($module, 'titre_module'), ENT_QUOTES, 'UTF-8')?>">
                                    <img
                                        src="<?=$module->img_module?>"
                                        alt="<?=htmlspecialchars(localized_db_field($module, 'titre_module'), ENT_QUOTES, 'UTF-8')?>"
                                        class="ulif-coverflow__img ulif-coverflow__img--book"
                                        loading="lazy"
                                    >
                                    <span class="ulif-coverflow__tap-hint ulif-coverflow__tap-hint--solo" aria-hidden="true">
                                        <img
                                            class="ulif-coverflow__tap-hand"
                                            src="<?= base_url('importations/assets/img/image.png') ?>"
                                            alt=""
                                            width="24"
                                            height="26"
                                            loading="lazy"
                                        >
                                    </span>
                                </a>
                            </div>
                        <?php $ulif_coverflow_i++; endforeach; ?>
                    </div>
                </div>

                <button type="button" class="ulif-coverflow__arrow ulif-coverflow__arrow--next" aria-label="Suivant" data-ulif-coverflow-next> <?php /* Flèche suivante */ ?>
                    <i class="fa fa-chevron-right" aria-hidden="true"></i>
                    <span class="ulif-coverflow__arrow-dot" aria-hidden="true"></span>
                </button>
            </div>
        </div>

        <div class="ulif-section-fit__footer"> <?php /* Zone CTA */ ?>
            <a href="<?=base_url().$lg.'/shop/'?>" class="mx-auto btn btn-lg btn_consult_courses"><?=t("check_courses")?></a>
        </div>

    </div>
</div>
