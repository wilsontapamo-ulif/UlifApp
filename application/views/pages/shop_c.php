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



                            <img class="card-img-top img_cours" src="<?=$module->img_module?>" alt="Card image cap">



                            <span class="etiquette_cours d-none"><?=htmlspecialchars(localized_db_field($module, 'libelle_cat'), ENT_QUOTES, 'UTF-8')?></span>



                            <div class="card-body">



                                <h5 class="card-title titre_cours text-truncate">



                                    <?php $module_title = localized_db_field($module, 'titre_module'); ?>
                                    <?= (strlen($module_title) <= 52)?$module_title:substr($module_title, 0, 53).'...'?>


                                </h5>



                                <p class="card-text auteur">T. G. SONFFO</p>



                                <p class="d-none card-text text-left text-break">



                                    <?php $module_desc = !empty($module->description_module) ? localized_db_field($module, 'description_module') : localized_db_field($module, 'resume_module'); ?>
                                    <?= htmlspecialchars(mb_strlen($module_desc) <= 73 ? $module_desc : mb_substr($module_desc, 0, 73) . '...', ENT_QUOTES, 'UTF-8') ?>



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



                            <img class="card-img-top img_cours" src="<?=$module->img_module?>" alt="Card image cap">



                            <span class="etiquette_cours d-none"><?=htmlspecialchars(localized_db_field($module, 'libelle_cat'), ENT_QUOTES, 'UTF-8')?></span>



                            <div class="card-body">



                                <h5 class="card-title titre_cours text-truncate">



                                    <?php $module_title = localized_db_field($module, 'titre_module'); ?>
                                    <?= (strlen($module_title) <= 52)?$module_title:substr($module_title, 0, 53).'...'?>


                                </h5>



                                <p class="card-text auteur">T. G. SONFFO</p>



                                <p class="d-none card-text text-left text-break">



                                    <?php $module_desc = !empty($module->description_module) ? localized_db_field($module, 'description_module') : localized_db_field($module, 'resume_module'); ?>
                                    <?= htmlspecialchars(mb_strlen($module_desc) <= 73 ? $module_desc : mb_substr($module_desc, 0, 73) . '...', ENT_QUOTES, 'UTF-8') ?>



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
