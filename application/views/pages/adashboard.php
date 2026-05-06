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
            <h5 class="col-sm-12 text-md-left text-center mt-0 ml-0 titre_user">Bon retour parmi nous Cher administrateur,  <?=$_SESSION["nom"]?> !</h5>
        </div>
        <div class="row">
            <div class="col-sm-12 rounded bg-success mb-4">
                <p class="text-center p-2">Solde du compte ULiF: <br>
                    <strong><?=$solde->total?> </strong>XAF
                </p>
            </div>
        </div>

        <div class="row">
            <div class="col p-2">
                <p class="rounded stats_box text-center col-sm-12 p-4">
                    <?=$nbre_modules?> <br>
                    cours disponibles
                </p>
            </div>
            <div class="col p-2">
                <p class="rounded stats_box text-center col-sm-12 p-4">
                    <?=$nbre_etudiants?> <br>
                    étudiants inscrits
                </p>
            </div>
            <div class="col p-2">
                <p class="rounded stats_box text-center col-sm-12 p-4">
                    <?=$nbre_adhesion_m?> <br>
                    adhésions mensuelles
                </p>
            </div>
            <div class="col p-2">
                <p class="rounded stats_box text-center col-sm-12 p-4">
                    <?=$nbre_adhesion_a?> <br>
                    adhésions annuelle
                </p>
            </div>
        </div>

        <div class="row mt-5">
            <!-- Tableau d'affichage des modules par ordre de popularité avec Actions-->
            <h5 class="col-sm-12 text-md-left text-center mt-0 ml-0 titre_user"><i class="fa fa-bar-chart"></i> Classement des cours par ordre de popularité</h5>

            <div class="col-sm-12 card arrondi">
                <table class="table-striped table">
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
                            <td><?=$i++?></td>
                            <td><?=$rubrique->titre_module?></td>
                            <td><?=$rubrique->total?></td>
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