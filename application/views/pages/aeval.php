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
            <h5 class="col-sm-12 titre_form"><i class="fa fa-envelope-o"></i> Toutes les questions d'évaluation sur ULiF</h5>
            <p class="col-sm-12 text-right">
                <button type="button" class="btn_add black btn modal-trigger text-right" data-toggle="modal" data-target="#modal_add_categorie"><i class="fa fa-plus-circle"></i> Enregistrer une question</button>
                <!--                <hr class="w-100"/>-->
            </p>
        </div>

        <div class="row">
            <!-- Modal -->
            <div class="modal fade" id="modal_add_categorie" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <form enctype="multipart/form-data" id="ftesti" action="<?='add_question'?>" method="post">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle"><i class="fa fa-list"></i> Ajouter une question</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="sexeControlSelect1">Module :</label>
                                <select name="id_cours" class="form-control" id="moduleControlSelect1">
                                    <?php foreach ($modules as $cat):?>
                                        <td><?=$cat->titre_module?></td>
                                        <option value="<?=$cat->id_module?>"><?=$cat->titre_module?></option>
                                    <?php endforeach;?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="libelle">Libelle de la question :</label>
                                <textarea rows="2" class="form-control" name="libelle" id="question" class="w-100" placeholder="Ecrivez la question"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="libelle">Réponse de la question :</label>
                                <input name="rep1" type="text" class="form-control" id="rep1" aria-describedby="libelle" placeholder="Entrez la réponse à la question" required>
                            </div>
                            <div class="form-group">
                                <label for="libelle">Proposition 1 :</label>
                                <input name="prop1" type="text" class="form-control" id="prop1" aria-describedby="libelle" placeholder="Entrez la proposition 1" required>
                            </div>
                            <div class="form-group">
                                <label for="libelle">Proposition 2 :</label>
                                <input name="prop2" type="text" class="form-control" id="prop2" aria-describedby="libelle" placeholder="Entrez la proposition 2" required>
                            </div>
                            <div class="form-group">
                                <label for="libelle">Proposition 3 :</label>
                                <input name="prop3" type="text" class="form-control" id="prop3" aria-describedby="libelle" placeholder="Entrez la proposition 3" required>
                            </div>
                            <input type="hidden" name="web" value="1">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn_add_dark" data-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn_add"> <i class="fa fa-check-circle"></i> Envoyer</button>
                        </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Tableau d'affichage des rubriques avec Actions-->
            <div class="col-sm-12 card arrondi table-responsive">
                <table class="table-striped table table-hover">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Question</th>
                        <th>Module concerné</th>
                        <th>réponse</th>
                        <th>Proposition 1</th>
                        <th>Proposition 2</th>
                        <th>Proposition 3</th>
                        <th>Opérations</th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php $i = 1; foreach ($questions as $rubrique):?>
                        <tr>
                            <td><?=$i++?></td>
                            <td><?= substr($rubrique->libelle, 0, 70)."..."?></td>
                            <td><?=substr($rubrique->titre_module, 0, 50).'...'?></td>
                            <td><?=$rubrique->rep1?></td>
                            <td><?=$rubrique->prop1?></td>
                            <td><?=$rubrique->prop2?></td>
                            <td><?=$rubrique->prop3?></td>
                            <td>
                                <a class="ico_edit" href="<?=base_url().'a/ques_update/'.$rubrique->id_question?>" ><i class="fa fa-edit"></i></a>
                                <!-- Button trigger modal -->
                                <a href="#" class="ico_edit" data-toggle="modal" data-target="<?= '#preview'.$i ?>">
                                    <i class="fa fa-window-close"></i>
                                </a>
                                <!-- Modal -->
                                <div class="modal fade" id="<?= 'preview'.$i ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Confirmer la suppression</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                Êtes-vous certain de vouloir supprimer cette question ?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                                                <?=anchor('del_que/'.$rubrique->id_question, 'Oui', ['class'=> "btn btn-primary"]);?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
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
                            <li class="page-item <?=($i == $pos)?'active':''?>"><a class="page-link" href="<?=base_url().'a/aeval/'.$i?>"><?=$i+1?></a></li>
                        <?php endfor;?>
                    </ul>
                <?php endif;?>

                <style>
                    .pagination a{background-color: #333333; padding: 10px; margin-left: 5px; color: white; text-decoration: none; border-radius: 2px;}
                    .pagination strong{background-color: #2196F3; padding: 10px; margin-left: 5px; color: white; text-decoration: none; border-radius: 2px;}
                </style>
            </div>

        </div>
    </div>
</div>