<div class="offset-md-2 col-sm-12 col-md-10">
    <div class="content_userspace w-100 h-100">
        <div class="row">
            <h5 class="col-sm-12 titre_form"><i class="fa fa-list"></i> <?= t('Mettre à jour ce partenaire');?></h5>
        </div>

        <div class="row">
            <div class="col-sm-12 ombre card bg-white">
                <form enctype="multipart/form-data" id="ucategorie" action="<?='update_partner'?>" method="post">
                    <br>
                    <input name="id_partner" type="hidden" value="<?= $partner->id_partner?>">
                    <div class="form-group">
                        <label for="libelle_cat">Nom du partenaire :</label>
                        <input name="libelle" type="text" class="form-control" id="libelle" aria-describedby="libelle_cat" placeholder="Entrez le libellé du partenaire" value="<?= $partner->libelle?>">
                    </div>

                    <div class="form-group">
                        <label for="lien">Lien du partenaire :</label>
                        <input name="lien" type="text" class="form-control" id="lien" aria-describedby="lien" placeholder="Entrez le lien du partenaire" value="<?= $partner->lien?>">
                        <small id="passwordlHelp" class="form-text text-muted">Veuillez préciser le lien complet. Exemple : https://ulif.app</small>
                    </div>

                    <div class="input-group">
                        <div class="col-sm-12 col-md-6">
                            <img src="<?= $partner->img_p?>" alt="<?= $partner->libelle?>" style="width: 100%; height: 300px;">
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