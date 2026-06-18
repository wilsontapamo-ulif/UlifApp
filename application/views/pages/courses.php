<div class="offset-md-2 col-sm-12 col-md-10">

    <div class="content_userspace w-100 h-100">



        <?php if($flash_message !=""):?>

        <div class="row">

            <div class="mt-3 text-center bg-success text-white col-sm-12 rounded shadow-sm p-1  col-md-8 offset-md-2 rounded shadow-sm p-1"
                style="font-size: medium;">

                <?=$flash_message?>

            </div>

        </div>

        <?php endif;?>

        <?php unset($_SESSION["message_prive"]);?>



        <?php if(isset($_SESSION["resultat_c"]) && (!$_SESSION["resultat_c"])):?>

        <div class="row">

            <div class="mt-3 p-1 text-center bg-info text-white col-sm-12 rounded shadow-sm col-md-8 offset-md-2"
                style="font-size: medium;">

                <p>

                    <span class="text-center">

                        <i class="fa fa-exclamation-circle" aria-hidden="true"></i>

                    </span>

                    <?=t("result_search")?>

                </p>

            </div>

        </div>

        <?php unset($_SESSION["resultat_c"]); endif;?>


        <!--18/09/2024 ULPHAZ2-13, Violette-->
        <?php if(isset($_SESSION["resultat_c"]) && ($_SESSION["resultat_c"]) && isset($_SESSION["resultat_c_count"])):
            
                $recordCount = $_SESSION["resultat_c_count"];
            
        ?>


        <div class="row mt-4 mb-4">

            <!--16/09/2024 ULPHAZ2-13, Violette-->
            <?php 
            // $recordCount = $_SESSION["resultat_c_count"];

            // echo "Total Records: " . $recordCount;
            ?>

            <h5 class="titre_form"><?=t("result_get")." : " . $recordCount?></h5>



            <div class="col-sm-12 card rounded table-responsive">

                <table class="table-striped table table-hover">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Image</th>

                            <th><?=t("title")?></th>

                            <th><?=t("access")?></th>

                            <th><?=t("options")?></th>

                        </tr>

                    </thead>



                    <tbody>

                        <?php $i = 1; foreach ($_SESSION["resultat_c"] as $module):?>

                        <?php if ($module->is_deleted != 1):?>

                        <tr onclick="window.location='<?=base_url().$lg.'/f/'.$module->id_module?>';"
                            style="cursor: pointer;">

                            <td><?=$i++?></td>

                            <td><img class="img-thumbnail" src="<?=fix_img_url($module->img_module)?>" width="80" height="80"
                                    alt="<?=$module->titre_module?>"></td>

                            <td style="position: relative">

                                <?=$module->titre_module?>

                                <br>

                                <span class=""><strong><?=t("category")?></strong> : <?=$module->libelle_cat?></span>



                            </td>

                            <td>

                                <?php if($module->prix == 0):?>

                                <?=t("access_free")?>

                                <?php else:?>

                                <?=t("access_pay")?>

                                <?php endif;?>

                            </td>



                            <td>

                                <a href="<?=base_url().$lg.'/f/'.$module->id_module?>"
                                    class="text-left btn btn-sm btn_follow"><?=t("follow_direct")?></a>

                                <div class="w-100"></div>

                                <a href="<?=base_url().$lg.'/product/'.$module->data_id?>"
                                    class="buy_course text-right btn_cours card-link"><?=t("know_more")?></a>

                            </td>

                        </tr>

                        <?php endif;?>

                        <?php endforeach;?>

                    </tbody>

                </table>

            </div>



        </div>

        <?php unset($_SESSION["resultat_c"]); endif;?>







        <div class="row">

            <h5 class="col-sm-12 text-md-left text-center titre_user_space mt-0" style="text-transform: none"><i
                    class="fa fa-graduation-cap"></i> <?=t("all_courses")?></h5>

            <p class="col-sm-12 text-right">

                <button type="button" class="btn_add black btn modal-trigger text-right" data-toggle="modal"
                    data-target="#modal_add_categorie"><i class="fa fa-search"></i> <?=t("look_for_module")?></button>

                <!--                <hr class="w-100"/>-->

            </p>

        </div>



        <div class="row">

            <!-- Modal -->

            <div class="modal fade" id="modal_add_categorie" tabindex="-1" role="dialog"
                aria-labelledby="exampleModalCenterTitle" aria-hidden="true">

                <div class="modal-dialog modal-dialog-centered" role="document">

                    <div class="modal-content">

                        <form enctype="multipart/form-data" id="ftesti" action="<?='search'?>" method="post">

                            <div class="modal-header">

                                <h5 class="modal-title" id="exampleModalLongTitle"><i class="fa fa-search"></i>
                                    <?=t("search_module")?></h5>

                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                                    <span aria-hidden="true">&times;</span>

                                </button>

                            </div>

                            <div class="modal-body">

                                <div class="form-group">

                                    <label for="input-datalist"><?=t("keys_module")?> :</label>

                                    <input list="list-module" name="cle" type="text" class="form-control"
                                        id="input-datalist" placeholder="<?=t("keys_module")?>" required>

                                    <datalist id="list-module">

                                        <?php foreach ($courses as $module):?>

                                        <option><?=$module->titre_module?></option>

                                        <?php endforeach;?>

                                    </datalist>

                                </div>

                                <input type="hidden" name="web" value="1">

                            </div>

                            <div class="modal-footer">

                                <button type="button" class="btn btn_add_dark"
                                    data-dismiss="modal"><?=t("cancel")?></button>

                                <button type="submit" class="btn btn_add"> <i class="fa fa-check-circle"></i>
                                    <?=t("search")?></button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>





        <div class="row">

            <div class="col-sm-12">

                <p class="text-md-left text-center">

                    <?=t("consult_all_courses")?>

                </p>

            </div>

        </div>



        <div class="row">

            <!-- Tableau d'affichage des rubriques avec Actions-->

            <div class="col-sm-12 card rounded table-responsive">

                <table class="table-striped table table-hover">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Image</th>

                            <th><?=t("title")?></th>

                            <th><?=t("access")?></th>

                            <th><?=t("options")?></th>

                        </tr>

                    </thead>



                    <tbody>

                        <?php $i = 1; foreach ($courses as $module):?>

                            <tr onclick="window.location='<?=base_url().$lg.'/f/'.$module->id_module?>';"
                            style="cursor: pointer;">

                            <td><?=$i++?></td>

                            <td><img class="img-thumbnail" src="<?=fix_img_url($module->img_module)?>" width="80" height="80"
                                    alt="<?=$module->titre_module?>"></td>

                            <td style="position: relative">

                                <?=$module->titre_module?>

                                <br>

                                <span class=""><strong><?=t("category")?></strong> : <?=$module->libelle_cat?></span>



                            </td>

                            <td>

                                <?php if($module->prix == 0):?>

                                <?=t("access_free")?>

                                <?php else:?>

                                <?=t("access_pay")?>

                                <?php endif;?>

                            </td>



                            <td>

                                <a href="<?=base_url().$lg.'/f/'.$module->id_module?>"
                                    class="text-left btn btn-sm btn_follow"><?=t("follow_direct")?></a>

                                <div class="w-100"></div>

                                <a href="<?=base_url().$lg.'/product/'.$module->data_id?>"
                                    class="buy_course text-right btn_cours card-link"><?=t("know_more")?></a>

                            </td>

                        </tr>

                        <?php endforeach;?>

                    </tbody>

                </table>

                <div align="center">

                    <ul class="pagination" style="padding: 5px;">

                        <?php if (isset($links)) { ?>

                        <?php echo $links ?>

                        <?php } ?>

                    </ul>

                    <style>
                    .pagination a {
                        background-color: #8b1014;
                        padding: 10px;
                        margin-left: 5px;
                        color: white;
                        text-decoration: none;
                        border-radius: 2px;
                    }

                    .pagination strong {
                        background-color: #2196F3;
                        padding: 10px;
                        margin-left: 5px;
                        color: white;
                        text-decoration: none;
                        border-radius: 2px;
                    }
                    </style>

                </div>



            </div>

        </div>



        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.5/jszip.min.js"></script>

        <div class="row">



        </div>





    </div>

</div>