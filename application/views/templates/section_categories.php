<?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Debut section categories populaires cover-flow */ ?>
<div class="section_categories ulif-section-fit"> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Conteneur section adapte au viewport */ ?>
    <div class="container ulif-section-fit__inner"> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Conteneur bootstrap interne */ ?>
        <div class="row ulif-section-fit__header"> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Zone titre compacte */ ?>
            <h2 class="titre_section w-100"><?=t("popular_cats")?></h2> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Titre reutilise classe existante */ ?>
            <div class="trait_long"></div> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Trait orange charte */ ?>
        </div> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Fin zone titre */ ?>

        <div class="row ulif-section-fit__body"> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Zone carousel full-height */ ?>
            <div class="col-12"> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Colonne pleine largeur mobile-first */ ?>
                <div class="ulif-coverflow ulif-coverflow--categories" data-ulif-coverflow="categories"> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Carousel reusable categories */ ?>
                    <?php foreach ($categories as $rubrique): ?> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Boucle categories */ ?>
                        <div class="ulif-coverflow__slide"> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Slide slick atomique */ ?>
                            <a href="<?=$lg.'/r/'.$rubrique->data_id?>" class="lien_categorie ulif-coverflow__card"> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Lien carte reutilise classe */ ?>
                                <img
                                    src="<?=$rubrique->img_cat?>"
                                    alt="<?=htmlspecialchars($rubrique->libelle_cat, ENT_QUOTES, 'UTF-8')?>"
                                    class="ulif-coverflow__img"
                                    loading="lazy"
                                > <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Image carte categorie */ ?>
                                <span class="ulif-coverflow__overlay-title"><?=$rubrique->libelle_cat?></span> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Titre flottant sur image */ ?>
                            </a> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Fin lien carte */ ?>
                        </div> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Fin slide */ ?>
                    <?php endforeach; ?> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Fin boucle categories */ ?>
                </div> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Fin carousel categories */ ?>
            </div> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Fin colonne */ ?>
        </div> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Fin zone carousel */ ?>
    </div> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Fin container */ ?>
</div> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Fin section categories populaires */ ?>
