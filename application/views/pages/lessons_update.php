<div class="col-sm-12 col-md-9">

    <div class="content_userspace w-100 h-100">

        <div class="row">

            <h5 class="col-sm-12 titre_user"><i class="fa fa-list"></i> <?= t('update_lesson_title');?></h5>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <form enctype="multipart/form-data" id="ucategorie" action="<?='update_lesson'?>" method="post">
                    <input name="id_cours" type="hidden" value="<?= $lesson->id_cours?>">
                    <div class="form-group">
                        <label for="libelle"><?= t('lesson_title_label');?></label>
                        <input name="titre" type="text" class="form-control" id="libelle" aria-describedby="libelle" placeholder="<?= t('lesson_title_placeholder');?>" required value="<?= localized_db_field($lesson, 'titre', $lg);?>">
                    </div>

                    <div class="form-group">
                        <label for="description_cat" class="col-form-label"><?= t('lesson_resume_label');?></label>
                        <textarea rows="5" class="form-control" name="resume" id="description_cat" class="w-100" placeholder="<?= t('lesson_resume_placeholder');?>"><?= localized_db_field($lesson, 'resume', $lg);?></textarea>
                    </div>




                    <div class="input-group">

                        <div class="col-sm-12 col-md-6">

                            <a href="<?= $lesson->description?>" target="_blank" title="<?= $lesson->titre?>">Voir le fichier</a>

                        </div>

                        <div class="w-100"></div>

                        <br>

                        <div class="col-sm-12 col-md-6 custom-file">

                            <input name="image" type="file" class="custom-file-input" id="img_cat" aria-describedby="img_catAddon">

                            <label class="custom-file-label" for="img_cat">Remplacer le fichier</label>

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