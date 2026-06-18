<div class="section_cours" style="overflow: hidden">
    <div class="container">
        <div class="row">
            <h2 class="titre_section w-100"><?=t("popular_courses")?></h2>
            <div class="trait_long"></div>
        </div>
        <div class="row">
            <div class="col-sm-12 temoignages">
                <?php $i = 1; foreach ($modules as $module):?>
                    <div class="col pb-3" align="center">
                        <a href="<?=base_url().$lg.'/product/'.$module->data_id?>" class="lien_categorie">
                            <div class="card ombre carte_cours d-none d-md-block" data-aos="fade-up" data-aos-duration="1000" style="width: 19rem; position: relative">
                                <img class="card-img-top img_cours" src="<?=fix_img_url($module->img_module)?>" alt="Card image cap">
                                <span class="etiquette_cours d-none"><?=$module->libelle_cat?></span>
                                <div class="card-body">
                                    <h5 class="card-title titre_cours text-truncate">
                                        <?= (strlen($module->titre_module) <= 52)?$module->titre_module:substr($module->titre_module, 0, 53).'...'?>
                                    </h5>
                                    <p class="card-text auteur">T. G. SONFFO</p>
                                    <p class="d-none card-text text-left text-break">
                                        <?= substr($module->description_module, 0, 73)."..."?>
                                    </p>
                                    <p class="card-text titre_cours text-uppercase text-md-left">
                                        <?php if($module->prix == 0):?>
                                            <?=t("access_free")?>
                                        <?php else:?>
                                            <?=t("access_pay")?>
                                        <?php endif;?>
                                    </p>
                                </div>
                                <div class="card-footer d-none">
                                    <a href="<?=base_url().$lg.'/product/'.$module->data_id?>" class="text-left btn_cours card-link"><?=t("know_more")?></a>
                                    <a href="<?=base_url().$lg.'/f/'.$module->id_module?>" class="buy_course text-right btn_cours card-link"><?=t("follow_direct")?></a>
                                </div>
                            </div>
                        </a>
                        <a href="<?=base_url().$lg.'/product/'.$module->data_id?>" class="lien_categorie">
                            <div class="card ombre carte_cours d-sm-block d-md-none" style="width: 14rem; position: relative">
                                <img class="card-img-top img_cours" src="<?=fix_img_url($module->img_module)?>" alt="Card image cap">
                                <span class="etiquette_cours d-none"><?=$module->libelle_cat?></span>
                                <div class="card-body">
                                    <h5 class="card-title titre_cours text-truncate">
                                        <?= (strlen($module->titre_module) <= 52)?$module->titre_module:substr($module->titre_module, 0, 53).'...'?>
                                    </h5>
                                    <p class="card-text auteur">T. G. SONFFO</p>
                                    <p class="d-none card-text text-left text-break cours_description">
                                        <?= substr($module->description_module, 0, 73)."..."?>
                                    </p>
                                    <p class="card-text titre_cours text-uppercase text-md-left">
                                        <?php if($module->prix == 0):?>
                                            <?=t("access_free")?>
                                        <?php else:?>
                                            <?=t("access_pay")?>
                                        <?php endif;?>
                                    </p>
                                </div>
                                <div class="card-footer d-none">
                                    <a href="<?=base_url().$lg.'/product/'.$module->data_id?>" class="text-left btn_cours card-link"><?=t("know_more")?></a>
                                    <a href="<?=base_url().$lg.'/f/'.$module->id_module?>" class="buy_course text-right btn_cours card-link"><?=t("follow_direct")?></a>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach;?>
            </div>
        </div>
        <div class="row" data-aos="fade-up" data-aos-duration="1000">
            <a href="<?=base_url().$lg.'/shop/'?>" class="mx-auto btn btn-lg btn_consult_courses"><?=t("check_courses")?></a>
        </div>
    </div>
</div>