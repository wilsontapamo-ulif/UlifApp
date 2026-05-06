<div class="offset-md-2 col-sm-12 col-md-10">
    <div class="content_userspace w-100 h-100">
        <div class="row">
            <h5 class="col-sm-12 titre_form"><i class="fa fa-list"></i> <?= t('Mettre à jour cet évènement');?></h5>
        </div>

        <div class="row">
            <div class="col-sm-12 ombre card bg-white">
                <form enctype="multipart/form-data" id="ucategorie" action="<?='update_ev'?>" method="post">
                    <input name="data_id" type="hidden" value="<?= $categorie->data_id?>">
                    <div class="form-group">
                        <label for="libelle_cat">Libellé de l'évènement :</label>
                        <input name="libelle_cat" type="text" class="form-control" id="libelle_cat" aria-describedby="libelle_cat" placeholder="Entrez le libellé de l'évènement" value="<?= $categorie->libelle_cat?>">
                    </div>
                    <div class="form-group">
                        <label for="description_cat" class="col-form-label">Description de l'évènement :</label>
                        <textarea class="form-control" name="description_cat" id="description_cat" class="w-100" placeholder="Ecrivez la description de l'évènement" rows="5"><?= $categorie->description_cat?>
                        </textarea>
                    </div>

                    <div class="form-group">
                        <label for="date">Date de l'évènement :</label>
                        <input name="date" type="date" class="form-control" id="date" aria-describedby="date" placeholder="Entrez la date de l'évènement" value="<?= $categorie->date?>">
                    </div>

                    <div class="input-group">
                        <div class="col-sm-12 col-md-6">
                            <img src="<?= $categorie->img_cat?>" alt="<?= $categorie->libelle_cat?>" style="width: 70%; height: 200px;">
                        </div>
                        <div class="w-100"></div>
                        <br>
                        <div class="col-sm-12 col-md-6 custom-file">
                            <input name="image" type="file" class="custom-file-input" id="img_cat" aria-describedby="img_catAddon">
                            <label class="custom-file-label" for="img_cat">Remplacer l'image</label>
                        </div>
                    </div>
                    <input type="hidden" name="web" value="1">
                    <br>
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