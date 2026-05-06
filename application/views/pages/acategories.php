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
            <h5 class="col-sm-12 text-md-left text-center mt-0 ml-0 titre_form"><i class="fa fa-list"></i> Toutes les catégories d'ULiF</h5>
            <p class="col-sm-12 text-right">
                <button type="button" class="btn_add black btn modal-trigger text-right" data-toggle="modal" data-target="#modal_add_categorie"><i class="fa fa-plus-circle"></i> Ajouter une catégorie</button>
                <!--                <hr class="w-100"/>-->
            </p>
        </div>

        <div class="row">
            <!-- Modale de création d'une catégorie -->

            <!-- Modal -->
            <div class="modal fade" id="modal_add_categorie" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <form enctype="multipart/form-data" id="fcategorie" action="<?='add_categorie'?>" method="post">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle"><i class="fa fa-list"></i> Ajouter une catégorie</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                                <div class="form-group">
                                    <label for="libelle_cat">Libellé de la catégorie :</label>
                                    <input name="libelle_cat" type="text" class="form-control" id="libelle_cat" aria-describedby="libelle_cat" placeholder="Entrez le libellé de la catégorie">
                                </div>
                                <div class="form-group">
                                    <label for="description_cat" class="col-form-label">Description :</label>
                                    <textarea rows="5" class="form-control" name="description_cat" id="description_cat" class="w-100" placeholder="Ecrivez la description de la catégorie"></textarea>
                                </div>

                                <div class="input-group">
                                    <div class="custom-file">
                                        <input name="image" type="file" class="custom-file-input" id="img_cat" aria-describedby="img_catAddon">
                                        <label class="custom-file-label" for="img_cat">Choisir une image</label>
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
                        <th>Libelle</th>
                        <th>Description</th>
                        <th>Opérations</th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php $i = 1; foreach ($categories as $rubrique):?>
                        <tr>
                            <td><?=$i++?></td>
                            <td><img class="img-thumbnail" src="<?=$rubrique->img_cat_min?>" width="80" height="80" alt="<?=$rubrique->libelle_cat?>"></td>
                            <td><?=$rubrique->libelle_cat?>
                            </td>
                            <td><?=substr($rubrique->description_cat, 0, 40)."...";?>
                            </td>
                            <td>
                                <a class="ico_edit" href="<?=base_url().'a/cat_update/'.$rubrique->data_id?>" ><i class="fa fa-edit"></i></a>
                                <!-- Button trigger modal -->
                                <a href="#" class="ico_edit" data-toggle="modal" data-target="<?= '#preview'.$i ?>">
                                    <i class="fa fa-eye-slash"></i>
                                </a>
                                <!-- Modal -->
                                <div class="modal fade" id="<?= 'preview'.$i ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Confirmer la désactivation</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                Êtes-vous certain de vouloir désactiver cette catégorie ?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                                                <?=anchor('del_r/'.$rubrique->data_id, 'Oui', ['class'=> "btn btn-primary"]);?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
                    <style>
                        .pagination a{background-color: #8b1014; padding: 10px; margin-left: 5px; color: white; text-decoration: none; border-radius: 2px;}
                        .pagination strong{background-color: #2196F3; padding: 10px; margin-left: 5px; color: white; text-decoration: none; border-radius: 2px;}
                    </style>
                </div>

            </div>
        </div>
    </div>
</div>