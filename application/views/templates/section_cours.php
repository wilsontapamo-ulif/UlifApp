<?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Debut section cours populaires cover-flow */ ?>
<div class="section_cours ulif-section-fit" style="overflow: hidden"> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Conteneur section adapte au viewport */ ?>
    <div class="container ulif-section-fit__inner"> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Conteneur bootstrap interne */ ?>
        <div class="row ulif-section-fit__header"> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Zone titre compacte */ ?>
            <h2 class="titre_section w-100"><?=t("popular_courses")?></h2> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Titre reutilise classe existante */ ?>
            <div class="trait_long"></div> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Trait orange charte */ ?>
        </div> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Fin zone titre */ ?>

        <div class="row ulif-section-fit__body"> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Zone carousel full-height */ ?>
            <div class="col-12"> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Colonne pleine largeur mobile-first */ ?>
                <div class="ulif-coverflow ulif-coverflow--courses" data-ulif-coverflow="courses"> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Carousel reusable cours portrait */ ?>
                    <?php foreach ($modules as $module): ?> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Boucle modules/cours */ ?>
                        <div class="ulif-coverflow__slide"> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Slide slick atomique */ ?>
                            <a href="<?=base_url().$lg.'/product/'.$module->data_id?>" class="lien_categorie ulif-coverflow__card ulif-coverflow__card--book" aria-label="<?=htmlspecialchars($module->titre_module, ENT_QUOTES, 'UTF-8')?>"> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Lien couverture livre sans titre UI */ ?>
                                <img
                                    src="<?=$module->img_module?>"
                                    alt="<?=htmlspecialchars($module->titre_module, ENT_QUOTES, 'UTF-8')?>"
                                    class="ulif-coverflow__img ulif-coverflow__img--book"
                                    loading="lazy"
                                > <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Image couverture livre unique contenu visible */ ?>
                            </a> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Fin lien couverture */ ?>
                        </div> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Fin slide */ ?>
                    <?php endforeach; ?> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Fin boucle modules */ ?>
                </div> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Fin carousel cours */ ?>
            </div> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Fin colonne */ ?>
        </div> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Fin zone carousel */ ?>

        <div class="row ulif-section-fit__footer" data-aos="fade-up" data-aos-duration="1000"> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Zone CTA compacte */ ?>
            <a href="<?=base_url().$lg.'/shop/'?>" class="mx-auto btn btn-lg btn_consult_courses"><?=t("check_courses")?></a> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Bouton existant reutilise */ ?>
        </div> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Fin zone CTA */ ?>
    </div> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Fin container */ ?>
</div> <?php /* Ticket: MOBAPP-45 | Responsables: Ivan Asegning et Suzy Noumbissi | Fin section cours populaires */ ?>
