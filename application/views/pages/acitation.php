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
            <h5 class="col-sm-12 titre_form"><i class="fa fa-user"></i> Toutes les citations sur ULiF</h5>
            <p class="col-sm-12 text-right">
                <button type="button" class="btn_add black btn modal-trigger text-right" data-toggle="modal" data-target="#modal_add_categorie"><i class="fa fa-plus-circle"></i> Ajouter une citation</button>
                <!--                <hr class="w-100"/>-->
            </p>
        </div>

        <div class="row">
            <!-- Modal -->
            <div class="modal fade" id="modal_add_categorie" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <form enctype="multipart/form-data" id="ftesti" action="<?='add_citation'?>" method="post">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle"><i class="fa fa-list"></i> Ajouter une citation</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                                <div class="form-group">
                                    <label for="libelle">Date de publication :</label>
                                    <input name="date_c" type="date" class="form-control" id="libelle" aria-describedby="libelle" placeholder="Entrez la date de publication" required>
                                </div>
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input name="image" type="file" class="custom-file-input" id="image" aria-describedby="img_auteurAddon">
                                        <label class="custom-file-label" for="image">Choisir une citation</label>
                                    </div>
                                </div>
                                <input type="hidden" name="web" value="1">

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn_add_dark" data-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn_add"> <i class="fa fa-check-circle"></i> Ajouter</button>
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
                        <th>Image</th>
                        <th>Date de publication</th>
                        <th>Opérations</th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php $i = 1; foreach ($partners as $rubrique):?>
                        <tr>
                            <td><?=$i++?></td>
                            <td><img class="img-thumbnail" src="<?=$rubrique->img_c?>" width="80" height="80" alt="img_citation"></td>
                            <td><?=$rubrique->date_c?></td>

                            <td>
                                <a class="ico_edit" href="<?=base_url().'a/citation_update/'.$rubrique->id_citation?>" ><i class="fa fa-edit"></i></a>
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
                                                Êtes-vous certain de vouloir supprimer cette citation ?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                                                <?=anchor('del_ci/'.$rubrique->id_citation, 'Oui', ['class'=> "btn btn-primary"]);?>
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
                            <li class="page-item <?=($i == $pos)?'active':''?>"><a class="page-link" href="<?=base_url().'a/alist/'.$i?>"><?=$i+1?></a></li>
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