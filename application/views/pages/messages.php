<div class="offset-md-2 col-sm-12 col-md-10">

    <div class="content_userspace w-100 h-100">



        <?php if($flash_message !=""):?>

            <div class="row">

                <div class="mt-3 text-center bg-success text-white col-sm-12 rounded shadow-sm p-1  col-md-8 offset-md-2" style="font-size: medium;">

                    <?=$flash_message?>

                </div>

            </div>

        <?php endif;?>



        <div class="row">

<h5 class="col-sm-12 text-md-left text-center titre_user_space mt-0" style="text-transform: none"><i class="fa fa-envelope-o"></i> <?=t("all_messages")?></h5>

        </div>

        <div class="row">

            <div class="col-sm-12">

                <p class="text-md-left text-center">

                    <?=t("consult_messages")?>

                </p>

            </div>

        </div>



        <div class="row">

            <!-- Tableau d'affichage des rubriques avec Actions-->

            <div class="col-sm-12 arrondi">

                <?php if(count($messages) > 0):?>

                  <div id="accordion">

                    <?php $i = 1; foreach ($messages as $message):?>

                    <div class="card">

                        <div class="card-header" id="<?='heading'.$i;?>">

                            <h5 class="mb-0">

                                <button class="d-sm-block d-md-none text-break btn btn-link <?=($i == 1)?'':' collapsed';?>" data-toggle="collapse" data-target="<?='#collapse'.$i;?>" aria-expanded="<?=($i == 1)?'true':'false';?>" aria-controls="<?='#collapse'.$i;?>">

                                    <?php $message_libelle = localized_db_field($message, 'libelle'); ?>
                                    <?= (strlen($message_libelle) <= 30)?$message_libelle:substr($message_libelle, 0, 30).'...' ?>

                                </button>

                                <button class="d-none d-md-block text-break btn btn-link <?=($i == 1)?'':' collapsed';?>" data-toggle="collapse" data-target="<?='#collapse'.$i;?>" aria-expanded="<?=($i == 1)?'true':'false';?>" aria-controls="<?='#collapse'.$i;?>">

                                    <?= (strlen($message_libelle) <= 100)?$message_libelle:substr($message_libelle, 0, 100).'...' ?>

                                </button>

                            </h5>

                        </div>



                        <div id="<?='collapse'.$i;?>" class="collapse<?=($i == 1)?' show':'';?>" aria-labelledby="<?='heading'.$i++;?>" data-parent="#accordion">

                            <div class="card-body">

                                <strong>

                                    <?= (strlen($message_libelle) <= 30)?"":$message_libelle ?>

                                    <br>

                                </strong>

                                <?=localized_db_field($message, 'description')?>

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

                            <?=t("no_messages")?>

                        </p>

                    </div>

                <?php endif;?>

                <div align="center">

                    <ul class="pagination" style="padding: 5px;">

                        <?php if (isset($links)) { ?>

                            <?php echo $links ?>

                        <?php } ?>

                    </ul>

                    <style>

                        .pagination a{background-color: #8b1014; padding: 10px; margin-left: 5px; color: white; text-decoration: none; border-radius: 2px;}

                        .pagination strong{background-color: #2196F3; padding: 10px; margin-left: 5px; color: white; text-decoration: none; border-radius: 2px;}

                    </style>

                </div>



            </div>

        </div>

    </div>

</div>