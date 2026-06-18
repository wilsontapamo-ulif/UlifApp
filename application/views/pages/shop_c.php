<div class="shop">

    <div class="container">

        <div class="row">

            <h2 class="col-sm-12 text-center titre_section_shop"><?=t("discover_all_modules_cat")?> :
                <?=$categorie->libelle_cat?> </h2>

            <div class="col-sm-12">

                <hr class="">

            </div>





            <p class="col-sm-12 text-center">

                <?=t("choose_module_fit")?>

            </p>

        </div>

        <div class="row">

            <div class="temoignages w-100">

                <?php $i = 1; foreach ($modules as $module):?>

                <div class="col pb-3" align="center">

                    <a href="<?=base_url().$lg.'/product/'.$module->data_id?>" class="lien_categorie">

                        <div class="card ombre carte_cours d-none d-md-block" style="width: 19rem; position: relative">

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

                                <a href="<?=base_url().$lg.'/product/'.$module->data_id?>"
                                    class="text-left btn_cours card-link"><?=t("know_more")?></a>

                                <a href="<?=base_url().$lg.'/f/'.$module->id_module?>"
                                    class="buy_course text-right btn_cours card-link"><?=t("follow_direct")?></a>

                            </div>

                        </div>

                    </a>

                    <a href="<?=base_url().$lg.'/product/'.$module->data_id?>" class="lien_categorie">

                        <div class="card ombre carte_cours d-sm-block d-md-none"
                            style="width: 17rem; position: relative">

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

                                <a href="<?=base_url().$lg.'/product/'.$module->data_id?>"
                                    class="text-left btn_cours card-link"><?=t("know_more")?></a>

                                <a href="<?=base_url().$lg.'/f/'.$module->id_module?>"
                                    class="buy_course text-right btn_cours card-link"><?=t("follow_direct")?></a>

                            </div>

                        </div>

                    </a>

                </div>



                <?php endforeach;?>

            </div>

        </div>

    </div>



    <div class="container">

        <div class="row">

            <h2 class="col-sm-12 text-center titre_section_shop"><?=t("discover_gadgets")?></h2>

            <div class="col-sm-12">

                <hr class="">

            </div>

            <p class="col-sm-12 text-center">

                <?=t("click_buy")?>

            </p>

        </div>

        <div class="row">

            <?php if(count($gadgets) > 0):?>

            <div class="temoignages w-100">

                <?php $i = 1; foreach ($gadgets as $module):?>

                <div class="col pb-3" align="center">

                    <div class="card ombre carte_cours d-none d-md-block" style="width: 19rem; position: relative">

                        <img class="card-img-top img_cours" src="<?=$module->img?>" alt="Card image cap">

                        <span class="etiquette_cours d-none"><?=$module->type?></span>

                        <div class="card-body">

                            <h5 class="card-title titre_cours text-truncate">

                                <?= substr($module->libelle, 0, 53)."..."?>

                            </h5>

                            <p class="card-text text-left">

                                <?= substr($module->description, 0, 73)."..."?>

                            </p>

                            <p class="card-text prix_cours">

                                <?php if($module->prix == 0):?>

                                <?=t("free")?>

                                <?php else:?>

                                <?=$module->prix.' FCFA / $'.$module->prix_promo?>

                                <?php endif;?>

                            </p>

                        </div>

                        <div class="card-footer">

                            <a href="<?='https://wa.me/237690462829?text='.urlencode("J'aimerais acheter cet article : $module->libelle")?>"
                                class="text-center btn_cours card-link"><?=t("buy")?></a>

                        </div>

                    </div>

                    <div class="card ombre carte_cours d-sm-block d-md-none" style="width: 14rem; position: relative">

                        <img class="card-img-top img_cours" src="<?=$module->img?>" alt="Card image cap">

                        <span class="etiquette_cours d-none"><?=$module->type?></span>

                        <div class="card-body">

                            <h5 class="card-title titre_cours text-truncate">

                                <?= substr($module->libelle, 0, 53)."..."?>

                            </h5>

                            <p class="card-text text-left">

                                <?= substr($module->description, 0, 73)."..."?>

                            </p>

                            <p class="card-text prix_cours">

                                <?php if($module->prix == 0):?>

                                <?=t("free")?>

                                <?php else:?>

                                <?=$module->prix.' FCFA / $'.$module->prix_promo?>

                                <?php endif;?>

                            </p>

                        </div>

                        <div class="card-footer">

                            <a href="<?='https://wa.me/237690462829?text='.urlencode("J'aimerais acheter cet article : $module->libelle")?>"
                                class="text-center btn_cours card-link"><?=t("buy")?></a>

                        </div>

                    </div>

                </div>



                <?php endforeach;?>

            </div>

            <?php else:?>

            <div class="mt-3 p-3 text-center bg-info text-white col-sm-12" style="font-size: medium;">

                <p>

                    <span class="text-center">

                        <i class="fa fa-exclamation-circle" aria-hidden="true"></i>

                    </span>

                    <?=t("no_gadget")?>

                </p>

            </div>

            <?php endif;?>

        </div>

    </div>



    <br> <br>

</div>