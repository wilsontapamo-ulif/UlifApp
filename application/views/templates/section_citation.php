<div class="section_cours citation">
    <div class="container">
        <div class="row">
            <h2 class="titre_section w-100"><?=t("titre_citation")?></h2>
            <div class="trait_long"></div>
        </div>
        <div class="row" data-aos="fade-up" data-aos-duration="1000">
            <div class="col-sm-12 col-md-4">
                <div class="zone_citation">
                    <h3 class="titre_citation"><?=t("sub_title_citation")?></h3>
                    <p class="text-justify">
                        <?=t("description_citation")?>
                    </p>
                </div>
                <div align="center">
                    <a href="<?= $footer->lien_f?>" target="_blank" class="mx-auto btn mt-4 btn_add"><?=t("check_citation")?></a>
                </div>

            </div>
            <div id="citation" class="col-sm-12 col-md-7 mx-auto">
                <?php if($citation):?>
                    <img class="w-100 img_carousel" src="<?=$citation->img_c?>" alt="Citation du jour">
                <?php else:?>
                    <img class="w-100 img_carousel" src="<?=base_url().'importations/assets/img/citation_2.jpg'?>" alt="Second slide">
                <?php endif;?>
            </div>
        </div>
    </div>

</div>