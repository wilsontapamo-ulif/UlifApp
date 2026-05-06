<div class="offset-md-2 col-sm-12 col-md-9">
    <div class="content_userspace w-100 h-100">
        <div class="row">
            <h5 class="col-sm-12 titre_user"><i class="fa fa-quote-left"></i> <?= t('Mettre à jour ce témoignage');?></h5>
        </div>

        <div class="row">
            <div class="col-sm-12 ombre card bg-white">
                <form enctype="multipart/form-data" id="utesti" action="<?='update_testi'?>" method="post">
                    <input name="id_t" type="hidden" value="<?= $testi->id_t?>">
                    <div class="form-group">
                        <label for="libelle">Libellé du témoignage :</label>
                        <input name="libelle" type="text" class="form-control" id="libelle" aria-describedby="libelle" placeholder="Entrez le libellé du témoignage" value="<?= $testi->libelle?>">
                    </div>
                    <div class="form-group">
                        <label for="description" class="col-form-label">Description :</label>
                        <textarea class="form-control" name="description" id="description" class="w-100" placeholder="Ecrivez la description du témoignage" rows="5"><?= $testi->description?>
                        </textarea>
                    </div>

                    <div class="form-group">
                        <label for="nom_auteur">Nom de l'auteur du témoignage :</label>
                        <input name="nom_auteur" type="text" class="form-control" id="nom_auteur" aria-describedby="nom_auteur" placeholder="Entrez le nom de l'auteur du témoignage" value="<?= $testi->nom_auteur?>">
                    </div>

                    <div class="form-group">
                        <label for="profession_auteur">Profession de l'auteur du témoignage :</label>
                        <input name="profession_auteur" type="text" class="form-control" id="profession_auteur" aria-describedby="profession_auteur" placeholder="Entrez la profession de l'auteur du témoignage" value="<?= $testi->profession_auteur?>">
                    </div>

                    <div class="input-group">
                        <div class="col-sm-12 col-md-6">
                            <img src="<?= $testi->img_auteur?>" alt="<?= $testi->libelle?>" style="width: 100%; height: 300px;">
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
                </form>

            </div>
        </div>
    </div>
</div>