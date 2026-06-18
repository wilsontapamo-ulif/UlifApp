<div class="offset-md-2 col-sm-12 col-md-10">
    <div class="content_userspace w-100 h-100" style="overflow: hidden">
        <?php if($flash_message !=""):?>
            <div class="row">
                <div class="mt-3 text-center bg-success text-white col-sm-12 rounded shadow-sm p-1  col-md-8 offset-md-2" style="font-size: medium;">
                    <?=$flash_message?>
                </div>
            </div>
        <?php endif;?>

        <div class="row">
            <h5 class="col-sm-12 titre_form"><i class="fa fa-list"></i> <?= t('Mettre à jour ce module');?></h5>
        </div>

        <div class="row">
            <div class="col-sm-12 col-md-7 ombre card bg-white">
                <h5 class="mt-4 titre_form">Informations principales du Module </h5>
                <form enctype="multipart/form-data" id="ucategorie" action="<?='update_module'?>" method="post">
                    <input name="data_id" type="hidden" value="<?= $module->data_id?>">

                    <div class="form-row">
                        <div class="form-group col-sm-12 col-md-6">
                            <label for="libelle">Titre du module :</label>
                            <input name="titre_module" type="text" class="form-control" id="libelle" aria-describedby="libelle" placeholder="Entrez le titre du module" required value="<?= $module->titre_module?>">
                        </div>
                        <div class="form-group col-sm-12 col-md-6">
                            <label for="duration">Durée en Heure :</label>
                            <input name="duree" type="number" class="form-control" id="duration" aria-describedby="duration" placeholder="Entrez la durée en Heure" required value="<?= $module->duree?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-sm-6">
                            <label for="price_fr">Mode d'accès :</label>
                            <select name="prix" class="form-control" id="prince_fr" >
                                <option value="0" <?=($module->prix == 0)?"selected='selected'":''?> >Gratuit</option>
                                <option value="1" <?=($module->prix > 0)?"selected='selected'":''?> >Abonnement</option>
                            </select>
                        </div>

                        <div class="form-group col-sm-6">
                            <label for="price_dol">Catégorie :</label>
                            <select name="id_cat" class="form-control" id="sexeControlSelect1">
                                <?php foreach ($categories as $cat):?>
                                    <option value="<?=$cat->id_cat?>" <?=($cat->id_cat == $module->id_cat)?"selected='selected'":''?> ><?=$cat->libelle_cat?></option>
                                <?php endforeach;?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description_cat" class="col-form-label">Description du module:</label>
                        <textarea rows="5" class="form-control" name="description_module" id="description_cat" class="w-100" placeholder="Ecrivez le résumé du module"><?= $module->description_module?></textarea>
                    </div>

                    <div class="input-group">
                        <div class="col-sm-12 col-md-6">
                            <img src="<?= fix_img_url($module->img_module)?>" alt="<?= $module->titre_module?>" style="width: 70%; height: 200px;">
                        </div>
                        <div class="form-group col-sm-12 col-md-6 custom-file">
                            <label class="custom-file-label" for="img_cat">Remplacer l'image</label>
                            <input name="image" type="file" class="custom-file-input" id="img_cat" aria-describedby="img_catAddon">
                        </div>
                    </div>
                    <input type="hidden" name="web" value="1">
                    <div class="input-group mt-2">
                        <button type="submit" class="btn btn_add  mb-4"> <i class="fa fa-check-circle"></i> Mettre à jour</button>
                    </div>
                </form>
                <br>
            </div>
            <div class="col-sm-12 col-md-5">
                <!-- Section PDF -->
                <div class="d-none col-sm-12 card arrondi" style="">
                    <form enctype="multipart/form-data" id="updf" action="<?='update_lesson_file'?>" method="post">
                        <br>
                        <h5 class="titre_form">PDF du module</h5>
                        <input name="data_id" type="hidden" value="<?= $module->data_id?>">
                        <input name="id" type="hidden" value="<?= $module->id_module?>">
                        <input name="type_fichier" type="hidden" value="PDF">

                        <div class="input-group">
                            <div class="col-sm-12 col-md-6">
                                <a target="_blank" href="<?=($module->t_pdf)?$module->t_pdf:'' ?>" alt="<?= $module->titre_module?>" style="width: 100%; height: 300px;">
                                    <?= ($module->t_pdf)? 'Voir le fichier':'Aucun fichier' ?>
                                </a>
                            </div>
                            <div class="w-100"></div>
                            <br>
                            <div class="col-sm-12 custom-file">
                                <input name="image" type="file" class="custom-file-input" id="img_cat" aria-describedby="img_catAddon" required>
                                <label class="custom-file-label" for="img_cat">Mettre en ligne le fichier</label>
                            </div>
                        </div>
                        <input type="hidden" name="web" value="1">
                        <br>
                        <div class="input-group">
                            <button type="submit" class="btn btn_add"> <i class="fa fa-check-circle"></i> Valider le fichier</button>
                        </div>
                        <br>

                    </form>
                </div>

                <!-- Section EBOOK -->
                <div class="col-sm-12 card arrondi" style="margin-top: 10px;">
                    <form enctype="multipart/form-data" id="updf" action="<?='update_lesson_file'?>" method="post">
                        <br>
                        <h5 class="titre_form">EPUB du module</h5>
                        <input name="data_id" type="hidden" value="<?= $module->data_id?>">
                        <input name="id" type="hidden" value="<?= $module->id_module?>">
                        <input name="type_fichier" type="hidden" value="EBOOK">

                        <div class="input-group">
                            <div class="col-sm-12 col-md-5">
                                <a target="_blank" href="<?=($module->t_ebook)?$module->t_ebook:'' ?>" alt="<?= $module->titre_module?>" style="width: 100%; height: 300px;">
                                    <?= ($module->t_ebook)? 'Voir le fichier':'Aucun fichier' ?>
                                </a>
                            </div>
                            <div class="w-100"></div>
                            <br>
                            <div class="col-sm-12 custom-file">
                                <input name="image" type="file" class="custom-file-input" id="img_cat" aria-describedby="img_catAddon" required>
                                <label class="custom-file-label" for="img_cat">Mettre en ligne le fichier</label>
                            </div>
                        </div>
                        <input type="hidden" name="web" value="1">
                        <br>
                        <div class="input-group">
                            <button type="submit" class="btn btn_add"> <i class="fa fa-check-circle"></i> Valider le fichier</button>
                        </div>
                        <br>

                    </form>
                </div>

                <!-- Section PPTX -->
                <div class="d-none col-sm-12 card" style="margin-top: 10px;">
                    <form enctype="multipart/form-data" id="updf" action="<?='update_lesson_file'?>" method="post">
                        <br>
                        <h5 class="titre_form">PPTX du module</h5>
                        <input name="data_id" type="hidden" value="<?= $module->data_id?>">
                        <input name="id" type="hidden" value="<?= $module->id_module?>">
                        <input name="type_fichier" type="hidden" value="PPTX">

                        <div class="input-group">
                            <div class="col-sm-12 col-md-5">
                                <a target="_blank" href="<?=($module->t_pdf)?$module->t_pptx:'' ?>" alt="<?= $module->titre_module?>" style="width: 100%; height: 300px;">
                                    <?= ($module->t_pptx)? 'Voir le fichier':'Aucun fichier' ?>
                                </a>
                            </div>
                            <div class="w-100"></div>
                            <br>
                            <div class="col-sm-12 custom-file">
                                <input name="image" type="file" class="custom-file-input" id="img_cat" aria-describedby="img_catAddon" required>
                                <label class="custom-file-label" for="img_cat">Mettre en ligne le fichier</label>
                            </div>
                        </div>
                        <input type="hidden" name="web" value="1">
                        <br>
                        <div class="input-group">
                            <button type="submit" class="btn btn_add"> <i class="fa fa-check-circle"></i> Valider le fichier</button>
                        </div>
                        <br>

                    </form>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="mt-5 col-sm-12"></div>
            <h5 class="col-sm-12 titre_section"> Leçons disponibles en ligne </h5>
            <p class="col-sm-12 text-right">
                <button type="button" class="btn_add black btn modal-trigger text-right" data-toggle="modal" data-target="#modal_add_leçon"><i class="fa fa-plus-circle"></i> Ajouter une leçon</button>
            </p>
        </div>

        <div class="row">
            <!-- Tableau d'affichage des rubriques avec Actions-->
            <div class="col-sm-12 card arrondi">
                <table class="table-striped table">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Titre</th>
                        <th>Résumé</th>
                        <th>Fichier</th>
                        <th>Opérations</th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php $i = 1; foreach ($lessons as $rubrique):?>
                        <tr>
                            <td><?=$i++?></td>
                            <td><?=$rubrique->titre?></td>
                            <td><?=$rubrique->resume?></td>
                            <td><a href="<?=$rubrique->t_pdf?>" target="_blank">Voir le fichier</a></td>

                            <td>
                                <a class="ico_edit" href="<?=base_url().'a/lesson_update/'.$rubrique->id_cours?>" ><i class="fa fa-edit"></i></a>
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
                                                Êtes-vous certain de vouloir supprimer cette leçon ?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                                                <?=anchor('del_less/'.$rubrique->id_cours, 'Oui', ['class'=> "btn btn-primary"]);?>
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

        <div class="row">
            <!-- Modal -->
            <div class="modal fade" id="modal_add_leçon" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <form enctype="multipart/form-data" id="fmodule" action="<?='add_lesson'?>" method="post">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLongTitle"><i class="fa fa-list"></i> Ajouter une leçon</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="libelle">Titre de la leçon :</label>
                                    <input name="titre" type="text" class="form-control" id="libelle" aria-describedby="libelle" placeholder="Entrez le titre de la leçon" required>
                                </div>

                                <div class="form-group">
                                    <label for="description_cat" class="col-form-label">Résumé de la leçon :</label>
                                    <textarea rows="5" class="form-control" name="resume" id="description_cat" class="w-100" placeholder="Ecrivez le résumé de la leçon"></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="position" class="col-form-label">Position de la leçon :</label>
                                    <input name="position" type="number" class="form-control" id="position" aria-describedby="position" placeholder="Entrez la position de la leçon" required>
                                </div>

                                <div class="input-group">
                                    <div class="custom-file">
                                        <input name="image" type="file" class="custom-file-input" id="image" aria-describedby="img_auteurAddon">
                                        <label class="custom-file-label" for="image">Choisir le PDF correspondant à cette leçon</label>
                                    </div>
                                </div>
                                <input type="hidden" name="web" value="1">
                                <input name="id_module" type="hidden" value="<?= $module->id_module?>">
                                <input name="data_id" type="hidden" value="<?= $module->data_id?>">

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn_add_dark" data-dismiss="modal"> Annuler</button>
                                <button type="submit" class="btn btn_add"> <i class="fa fa-check-circle"></i> Créer</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>


    </div>
</div>