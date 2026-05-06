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
            <h5 class="col-sm-12 titre_form"><i class="fa fa-certificate"></i> Tous les produits (gadgets)</h5>
            <p class="col-sm-12 text-right">
                <button type="button" class="btn_add black btn modal-trigger text-right" data-toggle="modal" data-target="#modal_add_categorie"><i class="fa fa-plus-circle"></i> Ajouter un produit</button>
                <!--                <hr class="w-100"/>-->
            </p>
        </div>

        <div class="row">
            <!-- Modal -->
            <div class="modal fade" id="modal_add_categorie" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <form enctype="multipart/form-data" id="fmodule" action="<?='add_product'?>" method="post">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLongTitle"><i class="fa fa-list"></i> Ajouter un produit</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="libelle">Nom du produit :</label>
                                    <input name="libelle" type="text" class="form-control" id="libelle" aria-describedby="libelle" placeholder="Entrez le nom" required>
                                </div>

                                <div class="form-group">
                                    <label for="libelle">Type de produit :</label>
                                    <input name="type" type="text" class="form-control" id="type" aria-describedby="libelle" placeholder="Entrez le type du produit" required>
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-sm-6">
                                        <label for="price_fr">Prix en FCFA :</label>
                                        <input name="prix" type="number" class="form-control" id="price_fr" aria-describedby="libelle" placeholder="Entrez le prix en FCFA" required>
                                    </div>

                                    <div class="form-group col-sm-6">
                                        <label for="price_dol">Prix en $ :</label>
                                        <input name="prix_promo" type="number" class="form-control" id="price_dol" aria-describedby="price_dol" placeholder="Entrez le prix en Dollars" required>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="description_cat" class="col-form-label">Description du produit:</label>
                                    <textarea rows="5" class="form-control" name="description" id="description_cat" class="w-100" placeholder="Ecrivez la description du module"></textarea>
                                </div>


                                <div class="input-group">
                                    <div class="custom-file">
                                        <input name="image" type="file" class="custom-file-input" id="image" aria-describedby="img_auteurAddon">
                                        <label class="custom-file-label" for="image">Choisir une image</label>
                                    </div>
                                </div>
                                <input type="hidden" name="web" value="1">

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

        <div class="row">
            <!-- Tableau d'affichage des rubriques avec Actions-->
            <div class="col-sm-12 card arrondi table-responsive">
                <table class="table-striped table table-hover">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Nom</th>
                        <th>Opérations</th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php $i = 1; foreach ($gadgets as $rubrique):?>
                        <tr>
                            <td><?=$i++?></td>
                            <td><img class="img-thumbnail" src="<?=$rubrique->img?>" width="80" height="80" alt="<?=$rubrique->libelle?>"></td>
                            <td><?=$rubrique->libelle?></td>

                            <td>
                                <a class="ico_edit" href="<?=base_url().'a/product_update/'.$rubrique->id_gadget?>" ><i class="fa fa-edit"></i></a>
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
                                                Êtes-vous certain de vouloir désactiver ce gadget ?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                                                <?=anchor('del_pro/'.$rubrique->id_gadget, 'Oui', ['class'=> "btn btn-primary"]);?>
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