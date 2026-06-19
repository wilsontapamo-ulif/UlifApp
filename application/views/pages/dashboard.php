<div class="col-sm-12 offset-md-2  col-md-9">
    <div class="content_userspace w-100 h-100">
        <?php if($flash_message !=""):?>
            <div class="row">
                <div class="mt-3 text-center bg-success text-white col-sm-12 rounded shadow-sm p-1 " style="font-size: medium;">
                    <?=$flash_message?>
                </div>
            </div>
        <?php endif;?>
        <?php
            if(isset($_SESSION["message"]))
                unset($_SESSION["message"]);
        ?>


        <div class="row">
            <h5 class="col-sm-12 text-md-left text-center titre_user_space mt-0"><?=t("welcome_back")?>,  <?=$_SESSION["nom"]." ".$_SESSION["prenom"]?> !</h5>
        </div>
        <div class="row">
            <div class="col-sm-12 bg-info rounded pl-0">
                <?php if($_SESSION["niveau_adhesion"] == 1):?>
                    <div class="plan_free_header">
                        <div class="plan_free_left">
                            <h5 class="titre_user"><?=t("your_free_plan")?></h5>
                            <p class="description_user mb-0"><?=t("your_free_modules")?></p>
                        </div>
                        <button type="button" class="btn btn-sm btn_join_us btn_subscribe_year" data-toggle="modal" data-target="#annuel">
                            <i class="fa fa-check-circle"></i> <?=t("je_mabonne_annuel")?>
                        </button>
                    </div>
                <?php elseif(strtotime($_SESSION["date_fin_abonnement"]) < strtotime(date("Y-m-d"))):?>
                    <div class="plan_free_header">
                        <div class="plan_free_left">
                            <h5 class="titre_user"> <?=t("expiration_plan")?> <?= date("d-m-Y", strtotime($_SESSION["date_fin_abonnement"])) ?> !</h5>
                            <p class="description_user mb-0"><?=t("Please_renew")?></p>
                        </div>
                        <button type="button" class="btn btn-sm btn_join_us btn_subscribe_year" data-toggle="modal" data-target="#annuel">
                            <i class="fa fa-check-circle"></i> <?=t("je_mabonne_annuel")?>
                        </button>
                    </div>
                    <div class="mb-3">
                        <div class="description_user mt-3 col-sm-12 ml-0 text-center text-md-left">
                            <button type="button" class="btn btn-lg btn_achat mt-1" data-toggle="modal" data-target="#annuel">
                                <i class="fa fa-check-circle"></i> <?=t("annual_renew")?>
                            </button>
                        </div>
                    </div>
                <?php elseif($_SESSION["niveau_adhesion"] == 2 || $_SESSION["niveau_adhesion"] == 3):?>
                    <h5 class="titre_user text-md-left text-center"><?=t("actual_plan")?> <?= ($_SESSION["niveau_adhesion"] == 2)? t("monthly_plan_label"):t("annual_plan_label") ?></h5>
                    <p class="description_user text-md-left text-center"><?=t("actual_offers")?>  <?= ($_SESSION["date_fin_abonnement"])? date("d-m-Y", strtotime($_SESSION["date_fin_abonnement"])):t("date_error") ?>   </p>
                <?php else:?>
                    <h5 class="titre_user text-md-left text-center"><?=t("error_system")?></h5>
                    <p class="description_user text-md-left text-center"><?=t("contact_admin_please")?></p>
                <?php endif;?>
            </div>
        </div>

        <div class="row">
            <div class="">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <h2 class="titre_user_space text-md-left text-center"><?=t("wish_to_change")?></h2>
                            <p class="text-md-left text-center">
                                <strong>N. B. :</strong>  <?=t("nota_bene")?>
                            </p>
                        </div>
                    </div>
                    <div class="row <?=($_SESSION['niveau_adhesion'] == '1')?'zone_select pb-3 mt-2 rounded':''?>">
                        <div class="col-sm-12 col-md-4">
                            <img class="img-fluid img_about_3" src="<?=base_url().'importations/assets/img/formations.jpg'?>" alt="img_about">
                        </div>
                        <div class="col-sm-12 offset-md-1 col-md-7">
                            <h2 class="titre_user_space text-md-left text-center"><?=t("free_access")?></h2>
                            <p class="text-justify">
                                <?=t("detail_free")?>
                            </p>
                            <p class="text-md-left text-center <?=($_SESSION['niveau_adhesion'] == '1')?'titre_select':'d-none'?>">
                                <?=t("automatical_renew")?>
                            </p>
                        </div>
                    </div>

                    <!-- Désactivation plan d'abonnement Mensuel en attendant la validation -->
                    <div class="d-none row <?=($_SESSION['niveau_adhesion'] == '2')?'zone_select pb-3 mt-2 rounded':''?>">
                        <div class="col-sm-12 col-md-4">
                            <img class="img-fluid img_about_3" src="<?=base_url().'importations/assets/img/coaching_personnel.jpg'?>" alt="img_about">
                        </div>
                        <div class="col-sm-12 offset-md-1 col-md-7">
                            <h2 class="titre_user_space text-md-left text-center"><?=t("plan_2$")?></h2>
                            <p class="text-justify">
                                <?=t("month_user_space1")?>
                                <br>
                                <?=t("month_user_space2")?>
                            </p>

                            <p class="text-md-left text-center <?=($_SESSION['niveau_adhesion'] == '1')?'':'d-none'?>">
                                <!-- Button trigger modal -->
                                <button type="button" class="btn btn-lg btn_join_us" data-toggle="modal" data-target="#mensuel">
                                    <i class="fa fa-check-circle"></i>
                                    <?=t("je_mabonne")?>
                                </button>
                            </p>

                            <p class="text-md-left text-center <?=($_SESSION['niveau_adhesion'] == '2')?'titre_select':'d-none'?>">
                                <?=t("you_subscribe")?><br>
                                <?=t("improve_offer")?>
                            </p>
                            <p class="text-md-left text-center <?=($_SESSION['niveau_adhesion'] == '3')?'titre_select':'d-none'?>">
                                <?=t("on_top")?>
                            </p>
                        </div>
                        <!-- Modal -->
                        <div class="modal fade" id="mensuel" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title text-md-left text-center col-sm-12 titre_select" id="exampleModalLongTitle"><?=t("what_paiement")?></h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <h5 class="text-center text-md-left titre_select"><?=t("pay_by")?></h5>
                                        <p class="text-center text-md-left"><?=t("price_2dol")?></p>
                                        <form method="post" class="mt-3 mx-auto <?=($_SESSION['niveau_adhesion'] == '2')?'d-none':''?>" action="<?='pay'?>">
                                            <input type="hidden" name="data_id" value="<?="0"?>">
                                            <input type="hidden" name="id_plan" value="1">
                                            <input type="hidden" name="version" value="<?="adhesion"?>">
                                            <input type="hidden" name="web" value="1">
                                            <p class="text-center text-md-left">
                                                <button type="submit" class="btn btn-lg btn_join_us"> <i class="fa fa-check-circle"></i> <?=t("local_pay")?></button>
                                            </p>
                                        </form>
                                        <hr>
                                        <h5 class="text-center text-md-left titre_select"><?=t("pay_card")?></h5>
                                        <p class="text-center text-md-left"><?=t("price_dol2")?></p>
                                        <form action="handleStripePayment" method="post" class="pb-2">
                                            <input name="type" id="" type="hidden" value="adhesion">
                                            <input name="id_module" id="" type="hidden" value="<?=$_SESSION['id_user']?>">
                                            <input type="hidden" name="data_id" value="<?="0"?>">
                                            <input type="hidden" name="id_plan" value="1">
                                            <input type="hidden" name="type" value="<?="adhesion"?>">
                                            <input type="hidden" name="version" value="<?="adhesion"?>">
                                            <input type="hidden" name="web" value="1">
                                            <p class="text-center text-md-left">
                                                <button class="btn btn-lg btn_add" type="submit" id="checkout-button"><i class="fa fa-check-circle"></i> <?=t("card_pay")?></button>
                                            </p>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row <?=($_SESSION['niveau_adhesion'] == '3')?'zone_select pb-3 mt-2 rounded':''?>">
                        <div class="col-sm-12 col-md-4">
                            <img class="img-fluid img_about_3" src="<?=base_url().'importations/assets/img/coaching_entreprises.jpg'?>" alt="img_about">
                        </div>
                        <div class="col-sm-12 offset-md-1 col-md-7">
                            <h2 class="titre_user_space text-md-left text-center "><?=t("plan_20$")?></h2>
                            <p class="text-justify">
                                <?=t("description_20_user1")?>
                                <?=t("description_20_user2")?>
                            </p>
                            <p class="text-md-left text-center <?=($_SESSION['niveau_adhesion'] == '2')?'':(($_SESSION['niveau_adhesion'] == '1')?'':'d-none')?>">
                                <!-- Button trigger modal -->
                                <button type="button" class="btn btn-lg btn_join_us" data-toggle="modal" data-target="#annuel">
                                    <i class="fa fa-check-circle"></i> <?=t("je_mabonne")?>
                                </button>
                            </p>
                            <p class="text-md-left text-center <?=($_SESSION['niveau_adhesion'] == '3')?'titre_select':'d-none'?>">
                                <?=t("you_subscribe")?>
                            </p>
                        </div>
                        <!-- Modal -->
                        <div class="modal fade" id="annuel" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title text-md-left text-center col-sm-12 titre_select" id="exampleModalLongTitle"><?=t("what_paiement")?></h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <hr>
                                        <h5 class="text-center text-md-left titre_select"><?=t("pay_by")?></h5>
                                        <p class="text-center text-md-left">Prix : <?php
                                            $plan_annual = null;
                                            if (!empty($plans)) {
                                                foreach ($plans as $p) {
                                                    if ($p->id_plan == 2) { $plan_annual = $p; break; }
                                                }
                                            }
                                            echo $plan_annual ? number_format($plan_annual->prix, 0, ',', ' ') . ' ' . $plan_annual->devise : t("price_20dol");
                                        ?></p>
                                        <?php if(strtotime($_SESSION["date_fin_abonnement"]) < strtotime(date("Y-m-d"))) :?>
                                        <form method="post" class="mt-3 mx-auto" action="<?='pay'?>">
                                        <?php else :?>
                                        <form method="post" class="mt-3 mx-auto <?=($_SESSION['niveau_adhesion'] == '3')?'d-none':''?>" action="<?='pay'?>">
                                        <?php endif;?>
                                            <input type="hidden" name="data_id" value="<?="0"?>">
                                            <input type="hidden" name="id_plan" value="2">
                                            <input type="hidden" name="version" value="<?="adhesion"?>">
                                            <input type="hidden" name="web" value="1">
                                            <p class="text-center text-md-left">
                                                <button type="submit" class="btn btn-lg btn_join_us"> <i class="fa fa-check-circle"></i> <?=t("local_pay")?></button>
                                            </p>
                                        </form>
                                        <hr>
                                        <h5 class="text-center text-md-left titre_select"><?=t("pay_card")?></h5>
                                        <p class="text-center text-md-left">Prix : <?php
                                            $plan_usd = null;
                                            if (!empty($plans)) {
                                                foreach ($plans as $p) {
                                                    if ($p->id_plan == 4) { $plan_usd = $p; break; }
                                                }
                                            }
                                            echo $plan_usd ? number_format($plan_usd->prix, 0, ',', ' ') . ' ' . $plan_usd->devise : t("price_dol20");
                                        ?></p>
                                        <form action="handleStripePayment2" method="post" class="pb-2">
                                            <input name="type" id="" type="hidden" value="adhesion">
                                            <input name="id_module" id="" type="hidden" value="<?=$_SESSION['id_user']?>">
                                            <input type="hidden" name="data_id" value="<?="0"?>">
                                            <input type="hidden" name="id_plan" value="2">
                                            <input type="hidden" name="type" value="<?="adhesion"?>">
                                            <input type="hidden" name="version" value="<?="adhesion"?>">
                                            <input type="hidden" name="web" value="1">
                                            <p class="text-center text-md-left">
                                                <button class="btn btn-lg btn_add" type="submit" id="checkout-button"><i class="fa fa-check-circle"></i> <?=t("card_pay")?></button>
                                            </p>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <br>
                <br>
                <br>

            </div>
        </div>


    </div>
</div>

<style>
    .zone_select
    {
        background-color: #cfd4d8;
    }

    .titre_select
    {
        color: #00a884;
        text-transform: uppercase;
        font-weight: bold;
        font-size: medium;
    }

    .plan_free_header
    {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 15px;
        width: 100%;
        flex-wrap: wrap;
        gap: 10px;
    }

    .plan_free_left
    {
        display: flex;
        flex-direction: column;
        flex: 1;
        min-width: 0;
    }

    .plan_free_left .titre_user
    {
        margin: 0;
        font-size: 1.1rem;
    }

    .plan_free_left .description_user
    {
        margin: 2px 0 0 0;
        padding: 0;
        font-size: 0.9rem;
        color: #f8f9fa;
    }

    .plan_free_header .btn_subscribe_year
    {
        margin-left: auto;
        white-space: normal;
        padding: 8px 20px;
        font-size: 0.8rem;
        min-width: auto;
        max-width: 100%;
        flex-shrink: 0;
        background-color: #28a745;
        border-color: #28a745;
        color: white;
        border-radius: 5px;
        font-weight: bold;
    }

    .plan_free_header .btn_subscribe_year:hover
    {
        background-color: #218838;
        border-color: #1e7e34;
        color: white;
    }

    @media (max-width: 700.98px)
    {
        .plan_free_header
        {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }
        
        .plan_free_header .btn_subscribe_year
        {
            margin-left: 0;
            width: 100%;
            text-align: center;
        }
        
        .plan_free_left .titre_user
        {
            text-align: center;
        }
        
        .plan_free_left .description_user
        {
            text-align: center;
        }
    }
</style>