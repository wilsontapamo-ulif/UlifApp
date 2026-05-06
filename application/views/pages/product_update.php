<div class="offset-md-2 col-sm-12 col-md-9">
    <div class="content_userspace w-100 h-100">
        <?php if($flash_message !=""):?>
            <div class="row">
                <div class="mt-3 text-center bg-success text-white col-sm-12 rounded shadow-sm p-1  col-md-8 offset-md-2" style="font-size: medium;">
                    <?=$flash_message?>
                </div>
            </div>
        <?php endif;?>
        <div class="row">
            <h5 class="col-sm-12 titre_form"><i class="fa fa-list"></i> <?= t('Mettre à jour ce produit');?></h5>
        </div>

        <div class="row">
            <div class="bg-white card col-sm-12">
                <form enctype="multipart/form-data" id="ucategorie" action="<?='update_product'?>" method="post">
                    <br>
                    <input name="id_gadget" type="hidden" value="<?= $categorie->id_gadget?>">
                    <div class="form-group">
                        <label for="libelle_cat">Libellé du produit :</label>
                        <input name="libelle" type="text" class="form-control" id="libelle_cat" aria-describedby="libelle_cat" placeholder="Entrez le nom du produit" value="<?= $categorie->libelle?>">
                    </div>

                    <div class="form-row">
                        <div class="form-group col-sm-6">
                            <label for="price_fr">Prix en FCFA :</label>
                            <input name="prix" type="number" class="form-control" id="price_fr" aria-describedby="libelle" placeholder="Entrez le prix en FCFA" required value="<?= $categorie->prix?>">
                        </div>

                        <div class="form-group col-sm-6">
                            <label for="price_dol">Prix en $ :</label>
                            <input name="prix_promo" type="number" class="form-control" id="price_dol" aria-describedby="price_dol" placeholder="Entrez le prix en Dollars" required value="<?= $categorie->prix_promo?>">
                        </div>
                    </div>


                    <div class="form-group">
                        <label for="description_cat" class="col-form-label">Description du produit :</label>
                        <textarea class="form-control" name="description" id="description_cat" class="w-100" placeholder="Ecrivez la description" rows="5"><?= $categorie->description?>
                        </textarea>
                    </div>

                    <div class="input-group">
                        <div class="col-sm-12 col-md-6">
                            <img src="<?= $categorie->img?>" alt="<?= $categorie->libelle?>" style="width: 70%; height: 200px;">
                        </div>
                        <div class="w-100"></div>
                        <br>
                        <div class="col-sm-12 custom-file">
                            <input name="image" type="file" class="custom-file-input" id="img_cat" aria-describedby="img_catAddon">
                            <label class="custom-file-label" for="img_cat">Remplacer l'image</label>
                        </div>
                    </div>

                    <input type="hidden" name="web" value="1">
                    <br>
                    <div class="input-group">
                        <button type="submit" class="btn btn_add"> <i class="fa fa-check-circle"></i> Mettre à jour</button>
                    </div>
                    <br>
                </form>

            </div>
        </div>


    </div>
</div>