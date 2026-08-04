<?php
/* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi
 * Section catégories populaires — coverflow 3D viewport-fit
 */
?>
<div class="section_categories ulif-section-fit ulif-categories-pro" data-ulif-section-reveal> <?php /* Section pleine hauteur + reveal scroll */ ?>
    <div class="container ulif-section-fit__inner"> <?php /* Conteneur interne flex */ ?>

        <div class="ulif-coverflow-header ulif-coverflow-header--glass"> <?php /* En-tête style page à propos */ ?>
            <div class="ulif-coverflow-header__badge"><?=t("discover_cats")?></div> <?php /* Badge */ ?>
            <h2 class="ulif-coverflow-header__title"><?=t("popular_cats")?></h2> <?php /* Titre */ ?>
            <p class="ulif-coverflow-header__text"><?=t("popular_cats_desc")?></p> <?php /* Description */ ?>
            <div class="ulif-coverflow-header__separator" aria-hidden="true"> <?php /* Séparateur décoratif */ ?>
                <span></span>
                <i class="fa fa-star"></i>
                <span></span>
            </div>
        </div>

        <div class="ulif-section-fit__body"> <?php /* Zone carrousel */ ?>
            <div class="ulif-coverflow ulif-coverflow--categories" data-ulif-coverflow="categories" data-ulif-coverflow-visible="5"> <?php /* Carousel 3D catégories */ ?>
                <button type="button" class="ulif-coverflow__arrow ulif-coverflow__arrow--prev" aria-label="Precedent" data-ulif-coverflow-prev> <?php /* Flèche précédente */ ?>
                    <i class="fa fa-chevron-left" aria-hidden="true"></i>
                    <span class="ulif-coverflow__arrow-dot" aria-hidden="true"></span> <?php /* Point indicateur */ ?>
                </button>

                <div class="ulif-coverflow__stage"> <?php /* Scène perspective 3D */ ?>
                    <div class="ulif-coverflow__track"> <?php /* Piste des slides */ ?>
                        <?php $ulif_coverflow_i = 0; foreach ($categories as $rubrique): ?>
                            <div class="ulif-coverflow__slide" data-ulif-coverflow-slide="<?=$ulif_coverflow_i?>">
                                <a href="<?=base_url().$lg.'/r/'.$rubrique->data_id?>" class="lien_categorie ulif-coverflow__card">
                                    <img
                                        src="<?=$rubrique->img_cat?>"
                                        alt="<?=htmlspecialchars($rubrique->libelle_cat, ENT_QUOTES, 'UTF-8')?>"
                                        class="ulif-coverflow__img"
                                        loading="lazy"
                                    >
                                    <span class="ulif-coverflow__overlay-title">
                                        <span class="ulif-coverflow__tap-hint" aria-hidden="true">
                                            <svg class="ulif-coverflow__tap-hand" viewBox="0 0 64 72" width="24" height="26" focusable="false">
                                                <g class="ulif-coverflow__tap-hand-rays" fill="none" stroke="#1a1a1a" stroke-width="2.6" stroke-linecap="round">
                                                    <path d="M42 4v7"/>
                                                    <path d="M52 10l-5 4"/>
                                                    <path d="M56 22h-7"/>
                                                    <path d="M51 34l-5-3.5"/>
                                                </g>
                                                <path fill="#E09620" stroke="#1a1a1a" stroke-width="2.6" stroke-linejoin="round" stroke-linecap="round" d="M22 6c2.4 0 4.2 1.9 4.2 4.3V28.5l2.2-1.8c1.5-1.2 3.7-1.1 5 .3 1.1 1.1 1.3 2.8.6 4.1l7.4-3.2c2.4-1 5.1.2 6.1 2.6.6 1.4.4 3-.5 4.2l4.6-.9c2.5-.5 4.9 1.2 5.3 3.8.2 1.4-.3 2.8-1.3 3.8L40.8 60.2c-2.1 2.4-5.2 3.8-8.5 3.8H21.4c-5 0-9.3-3.6-10.2-8.5L7.4 33.8c-.6-3 1.1-6 4-7 1.6-.6 3.4-.3 4.7.8V10.3C16.1 7.9 17.9 6 20.3 6H22z"/>
                                            </svg>
                                        </span>
                                        <span class="ulif-coverflow__overlay-title-text"><?=$rubrique->libelle_cat?></span>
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

    </div>
</div>
