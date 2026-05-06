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
            <h5 class="col-sm-12 text-md-left text-center titre_user_space mt-0" style="text-transform: none"><i class="fa fa-money"></i> <?=t("all_transactions")?></h5>
        </div>

        <div class="row">
            <!-- Tableau d'affichage des rubriques avec Actions-->
            <div class="col-sm-12 card rounded table-responsive">
                <table class="table-striped table table-hover">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th><?=t("type_operation")?></th>
                        <th><?=t("Date")?></th>
                        <th><?=t("state")?></th>
                        <th><?=t("code_op")?></th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php $i = 1; foreach ($paiements as $rubrique):?>
                        <tr>
                            <td><?=$i++?></td>
                            <td><?= t("paiement_adh")?></td>
                            <td><?=date("d-m-Y H:i:s", strtotime($rubrique->date_transaction)) ?></td>
                            <td><?=($rubrique->etat == 1)?"Succès":"Echec"?></td>
                            <td><?=$rubrique->code_transaction?></td>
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
                        .pagination a{background-color: #8b1014; padding: 10px; margin-left: 5px; color: white; text-decoration: none; border-radius: 2px;}
                        .pagination strong{background-color: #2196F3; padding: 10px; margin-left: 5px; color: white; text-decoration: none; border-radius: 2px;}
                    </style>
                </div>

            </div>
        </div>
    </div>
</div>