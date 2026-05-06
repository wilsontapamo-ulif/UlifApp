<div class="offset-md-2 col-sm-12 col-md-9">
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
            <h5 class="col-sm-12 text-md-left text-center titre_user_space mt-0" style="text-transform: none"><i class="fa fa-bar-chart"></i>  <?=t("some_numbers")?></h5>
        </div>

        <div class="row">
            <div class="col-sm-12 col-md-6 p-2">
                <p class="rounded bg-success stats_box text-center col-sm-12 col p-4">
                    <?=t("cash_out")?><br>
                    <strong><?=number_format($solde->total, 0, ',', ' ');?> </strong>FCFA
                </p>
            </div>
            <div class="col-sm-12 col-md-6 p-2">
                <p class="rounded stats_box text-center col-sm-12 p-4">
                    <?=t("followed_courses")?><br>
                    <?=$nbre_cours?>
                </p>
            </div>
        </div>

        <div class="row mt-5">
            <!-- Tableau d'affichage des modules par ordre de popularité avec Actions-->
            <h5 class="col-sm-12 text-md-left text-center titre_user_space mt-0"><i class="fa fa-bar-chart"></i> <?=t("order_progress")?></h5>

            <div class="col-sm-12 card arrondi table-responsive">
                <table class="table-striped table-hover table">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th><?=t("title")?></th>
                        <th><?=t("start_date")?></th>
                        <th><?=t("progression")?></th>
                        <th><?=t("score")?></th>
                        <th><?=t("options")?></th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php $i = 1; foreach ($user_modules as $rubrique):?>
                        <tr>
                            <td><?=$i++?></td>
                            <td><?=$rubrique->titre_module?></td>
                            <td><?=date("d-m-Y H:i:s", strtotime($rubrique->date_achat))?></td>
                            <td><?=ceil(($rubrique->niveau_progression/$rubrique->nb_lesson)*100) .' %';?></td>
                            <td><?=$rubrique->note?></td>
                            <td>
                                <a href="<?=base_url().$lg.'/f/'.$rubrique->id_module?>" class="text-left btn btn_follow"><?=t("follow_direct")?></a>
                            </td>
                        </tr>
                    <?php endforeach;?>
                    </tbody>
                </table>
            </div>
        </div>



    </div>
</div>