<div class="offset-md-2 col-sm-12 col-md-10">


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

            <h5 class="col-sm-12 text-md-left text-center mt-0 ml-0 titre_user">Bon retour parmi nous Cher administrateur,  <?=$_SESSION["nom"]?> !</h5>

        </div>

        <!-- Admin UI : bandeau solde — fond noir, montant orange (admin-ui.css). -->
        <div class="row">

            <div class="col-sm-12 rounded bg-success mb-4 ulif-admin-balance">

                <p class="text-center p-2">Solde du compte ulif.app: <br>

                    <strong><?=$solde->total?> </strong>XAF

                </p>

            </div>

        </div>



        <!-- Admin UI : cartes stats — blanc + ombre + accent orange. -->
        <div class="row ulif-admin-stats-row">

            <div class="col p-2">

                <p class="rounded stats_box text-center col-sm-12 p-4">

                    <span class="ulif-admin-stat-value"><?=$nbre_modules?></span>
                    <span class="ulif-admin-stat-label">cours disponibles</span>

                </p>

            </div>

            <div class="col p-2">

                <p class="rounded stats_box text-center col-sm-12 p-4">

                    <span class="ulif-admin-stat-value"><?=$nbre_etudiants?></span>
                    <span class="ulif-admin-stat-label">étudiants inscrits</span>

                </p>

            </div>

            <div class="col p-2">

                <p class="rounded stats_box text-center col-sm-12 p-4">

                    <span class="ulif-admin-stat-value"><?=$nbre_adhesion_m?></span>
                    <span class="ulif-admin-stat-label">adhésions mensuelles</span>

                </p>

            </div>

            <div class="col p-2">

                <p class="rounded stats_box text-center col-sm-12 p-4">

                    <span class="ulif-admin-stat-value"><?=$nbre_adhesion_a?></span>
                    <span class="ulif-admin-stat-label">adhésions annuelle</span>

                </p>

            </div>

        </div>



        <div class="row mt-5">

            <!-- Tableau d'affichage des modules par ordre de popularité avec Actions-->

            <h5 class="col-sm-12 text-md-left text-center mt-0 ml-0 titre_user"><i class="fa fa-bar-chart"></i> Classement des cours par ordre de popularité</h5>



            <!-- Admin : wrapper + table style commun moderne (admin-tables.css). -->
            <div class="col-sm-12 card arrondi table-responsive ulif-admin-table-card">

                <table class="table table-striped table-hover ulif-admin-table">

                    <thead>

                    <tr>

                        <th>#</th>

                        <th>Titre module</th>

                        <th>Nombre d'inscrits</th>

                    </tr>

                    </thead>



                    <tbody>

                    <?php $i = 1; foreach ($module_follow as $rubrique):?>

                        <tr>

                            <td><span class="ulif-admin-rank-badge"><?=$i++?></span></td>

                            <td>
                                <span class="ulif-admin-cell-title">
                                    <i class="fa fa-book" aria-hidden="true"></i>
                                    <span><?= htmlspecialchars($rubrique->titre_module, ENT_QUOTES, 'UTF-8') ?></span>
                                </span>
                            </td>

                            <td>
                                <span class="ulif-admin-cell-meta">
                                    <i class="fa fa-users" aria-hidden="true"></i>
                                    <?= (int) $rubrique->total ?>
                                </span>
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

                </div>



            </div>

        </div>







    </div>

</div>