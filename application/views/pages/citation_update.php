<div class="offset-md-2 col-sm-12 col-md-10">
    <div class="content_userspace w-100 h-100">
        <div class="row">
            <h5 class="col-sm-12 titre_form"><i class="fa fa-list"></i> <?= t('Mettre à jour cette citation');?></h5>
        </div>

        <div class="row">
            <div class="col-sm-12 ombre card bg-white">
                <form enctype="multipart/form-data" id="ucategorie" action="<?='update_citation'?>" method="post">
                    <br>
                    <input name="id_citation" type="hidden" value="<?= $partner->id_citation?>">
                    <div class="form-group">
                        <label for="libelle_cat">Date publication :</label>
                        <input name="date_c" type="date" class="form-control" id="libelle" aria-describedby="libelle_cat" placeholder="Entrez la date de publication" value="<?= $partner->date_c?>">
                    </div>

                    <div class="input-group">
                        <div class="col-sm-12 col-md-6">
                            <img src="<?= $partner->img_c?>" alt="img_citation" style="width: 100%; height: 300px;">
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