<div class="section_about_1">

    <div class="container">

        <div class="row">

            <h3 class="col-sm-12 text-center text-md-left sous_titre_about" style="text-transform: none;"><?=t("faq")?></h3>

            <h2 class="col-sm-12 text-center text-md-left titre_section"><?=t("freqaq")?></h2>

            <?php if(count($faqs) > 0):?>

                <div id="accordion" class="mt-5 col-sm-12">

                    <?php $i = 1; foreach ($faqs as $message):?>

                        <div class="card">

                            <div class="card-header" id="<?='heading'.$i;?>">

                                <h5 class="mb-0">

                                    <button class="d-sm-block d-md-none text-break btn btn-link <?=($i == 1)?'':' collapsed';?>" data-toggle="collapse" data-target="<?='#collapse'.$i;?>" aria-expanded="<?=($i == 1)?'true':'false';?>" aria-controls="<?='#collapse'.$i;?>">

                                    <?= (strlen(localized_db_field($message, 'libelle', $lg)) <= 30)?localized_db_field($message, 'libelle', $lg):substr(localized_db_field($message, 'libelle', $lg), 0, 30).'...' ?>

                                    </button>

                                    <button class="d-none d-md-block text-break btn btn-link <?=($i == 1)?'':' collapsed';?>" data-toggle="collapse" data-target="<?='#collapse'.$i;?>" aria-expanded="<?=($i == 1)?'true':'false';?>" aria-controls="<?='#collapse'.$i;?>">

                                        <?= (strlen(localized_db_field($message, 'libelle', $lg)) <= 100)?localized_db_field($message, 'libelle', $lg):substr(localized_db_field($message, 'libelle', $lg), 0, 100).'...' ?>

                                    </button>

                                </h5>

                            </div>



                            <div id="<?='collapse'.$i;?>" class="collapse<?=($i == 1)?' show':'';?>" aria-labelledby="<?='heading'.$i++;?>" data-parent="#accordion">

                                <div class="card-body">

                                    <strong>

                                        <?= (strlen(localized_db_field($message, 'libelle', $lg)) <= 30)?"":localized_db_field($message, 'libelle', $lg) ?>

                                        <br>

                                    </strong>

                                    <?= localized_db_text($message->description, $lg) ?>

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

        </div>

    </div>

    <br>



</div>









