<div class="section_categories">
    <div class="container">
        <div class="row">
            <h2 class="titre_section w-100"><?=t("popular_cats")?></h2>
            <div class="trait_long"></div>
        </div>
        <div class="row">
            <?php $i = 1; foreach ($categories as $rubrique):?>
                <div class="col-sm-12 col-md-3 mt-5" align="center" data-aos="fade-up" data-aos-duration="1000">
                    <a href="<?=$lg.'/r/'.$rubrique->data_id?>" class="lien_categorie">
                        <img src="<?=$rubrique->img_cat?>" alt="<?=$rubrique->libelle_cat?>" style="width: 200px; height: 150px; padding: 0px;"  class="img-thumbnail rounded shadow-sm">
                        <p class="description_cat_pop"><?=$rubrique->libelle_cat?></p>
                    </a>
                </div>
            <?php endforeach;?>
        </div>
    </div>
</div>