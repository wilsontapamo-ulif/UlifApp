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

            <h5 class="col-sm-12 text-md-left text-center mt-0 ml-0 titre_form"><i class="fa fa-money"></i> Toutes les transactions effectuées sur ulif.app</h5>

        </div>



        <div class="row">

            <!-- Tableau d'affichage des rubriques avec Actions-->

            <!-- Admin : wrapper + table style commun moderne (admin-tables.css). -->
            <div class="col-sm-12 table-responsive card rounded ulif-admin-table-card">

                <table class="table table-striped table-hover ulif-admin-table">

                    <thead>

                    <tr>

                        <th>#</th>

                        <th>Type opération</th>

                        <th>Date opération</th>

                        <th>Etat </th>

                        <th>Code opération</th>

                    </tr>

                    </thead>



                    <tbody>

                    <?php $i = 1; foreach ($paiements as $rubrique):?>

                        <tr>

                            <td><?=$i++?></td>

                            <td><?='Paiement '.$rubrique->version?></td>

                            <td><?=date("d-m-Y H:i:s", strtotime($rubrique->date_transaction)) ?></td>

                            <td><?=($rubrique->etat == 1)?"Succès":"Echec"?></td>

                            <td><?=$rubrique->code_transaction?></td>

                        </tr>

                    <?php endforeach;?>

                    </tbody>

                </table>

            </div>

        </div>

        <div class="row">

            <div align="center" class="col-sm-12">

                <?php if (isset($nbre_page)) : ?>

                    <ul class="pagination mt-4 justify-content-center">

                        <?php for($i=0; $i<$nbre_page; $i++):?>

                            <li class="page-item <?=($i == $pos)?'active':''?>"><a class="page-link" href="<?=base_url().'a/apaiements/'.$i?>"><?=$i+1?></a></li>

                        <?php endfor;?>

                    </ul>

                <?php endif;?>



                

            </div>



        </div>



    </div>

</div>