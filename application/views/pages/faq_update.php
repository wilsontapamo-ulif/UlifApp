<div class="offset-md-2 col-sm-12 col-md-10">
    <div class="content_userspace w-100 h-100">
        <div class="row">
            <script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
        </div>

        <div class="row">
            <h5 class="col-sm-12 titre_form"><i class="fa fa-list"></i> <?= t('Mettre à jour cette question');?></h5>
        </div>

        <div class="row">
            <div class="col-sm-12 ombre card bg-white">
                <form enctype="multipart/form-data" id="ucategorie" action="<?='update_faq'?>" method="post">
                    <input name="id_faq" type="hidden" value="<?= $categorie->id_faq?>">
                    <div class="form-group">
                        <br>
                        <label for="libelle_cat">Libellé de la question :</label>
                        <input name="libelle" type="text" class="form-control" id="libelle_cat" aria-describedby="libelle_cat" placeholder="Entrez le libellé" value="<?= $categorie->libelle?>">
                    </div>
                    <div class="form-group">
                        <label for="description_cat" class="col-form-label">Réponse :</label>
                        <textarea class="form-control" name="description" id="description_cat" class="w-100" placeholder="Ecrivez la description du message" rows="5"><?= $categorie->description?></textarea>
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
<script>
    CKEDITOR.replace( 'description_cat' );
</script>