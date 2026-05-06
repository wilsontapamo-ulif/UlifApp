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
            <h5 class="col-sm-12 titre_form"><i class="fa fa-list"></i> <?= t('Mettre à jour cette leçon');?></h5>
        </div>

        <div class="row">
            <form class="bg-white rounded col-sm-12 col-md-6" enctype="multipart/form-data" id="ucategorie" action="<?='update_lesson'?>" method="post">
                <br>
                <input name="id_cours" type="hidden" value="<?= $categorie->id_cours?>">
                <div class="form-group">
                    <label for="libelle_cat">Libellé de la leçon :</label>
                    <input name="titre" type="text" class="form-control" id="libelle_cat" aria-describedby="libelle_cat" placeholder="Entrez le titre de la leçon" value="<?= $categorie->titre?>">
                </div>
                <div class="form-group">
                    <label for="description_cat" class="col-form-label">Résumé :</label>
                    <textarea class="form-control" name="resume" id="description_cat" class="w-100" placeholder="Ecrivez le résumé" rows="5"><?= $categorie->resume?>
                        </textarea>
                </div>

                <div class="input-group">
                    <div class="col-sm-12 col-md-6">
                        <a href="<?=($categorie->description)?$categorie->description:'' ?>" alt="<?= $categorie->titre?>" style="width: 100%; height: 300px;">
                            <?= ($categorie->description)? 'Voir le fichier':'Aucun fichier' ?>
                        </a>
                    </div>
                    <div class="w-100"></div>
                    <br>
                    <div class="col-sm-12 custom-file">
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
                <br>
            </form>
        </div>
        <div class="row">
            <div class="col-sm-12 card col-md-6 mt-2">
                <!-- Section PDF -->
                <div class="col-sm-12" style="">
                    <form enctype="multipart/form-data" action="<?='update_lesson_file'?>" method="post">
                        <h5 class="titre_form mt-2">PDF de la leçon</h5>
                        <input name="id" type="hidden" value="<?= $categorie->id_cours?>">
                        <div class="form-group">
                            <label for="Lien">Lien du PDF :</label>
                            <input name="t_pdf" type="text" class="form-control" id="t_pdf" aria-describedby="t_pdf" placeholder="Entrez le lien du PDF" value="<?= ($categorie->t_pdf)?$categorie->t_pdf:''?>">
                        </div>
                        <input name="type_fichier" type="hidden" value="PDF">

                        <div class="input-group">
                            <div class="col-sm-12 col-md-6">
                                <a target="_blank" href="<?=($categorie->t_pdf)?$categorie->t_pdf:'' ?>" alt="<?= $categorie->titre?>" style="width: 100%; height: 300px;">
                                    <?= ($categorie->t_pdf)? 'Voir le fichier':'Aucun fichier' ?>
                                </a>
                            </div>
                            <div class="w-100"></div>
                            <br>
                            <div class="col-sm-12 custom-file">
                                <input name="image" type="file" class="custom-file-input" id="img_cat" aria-describedby="img_catAddon">
                                <label class="custom-file-label" for="img_cat">Mettre en ligne le fichier</label>
                            </div>
                        </div>
                        <input type="hidden" name="web" value="1">
                        <div class="input-group mt-2">
                            <button type="submit" class="btn btn_add"> <i class="fa fa-check-circle"></i> Valider le fichier</button>
                        </div>
                    </form>
                    <hr class="mt-5">
                    <!-- Section PPTX -->
                    <form class="mt-2" enctype="multipart/form-data" id="updf" action="<?='update_lesson_file'?>" method="post">
                        <h5 class="titre_form mt-2">Powerpoint de la leçon</h5>
                        <input name="id" type="hidden" value="<?= $categorie->id_cours?>">
                        <div class="form-group">
                            <label for="Lien">Lien du PPTX :</label>
                            <input name="t_pptx" type="text" class="form-control" id="t_pptx" aria-describedby="t_pptx" placeholder="Entrez le lien du powerpoint"  value="<?= ($categorie->t_pptx)?$categorie->t_pptx:''?>">
                        </div>
                        <input name="type_fichier" type="hidden" value="PPTX">

                        <div class="input-group">
                            <div class="col-sm-12 col-md-5">
                                <a target="_blank" href="<?=($categorie->t_pptx)?$categorie->t_pptx:'' ?>" alt="<?= $categorie->titre?>" style="width: 100%; height: 300px;">
                                    <?= ($categorie->t_pptx)? 'Voir le fichier':'Aucun fichier' ?>
                                </a>
                            </div>
                            <div class="w-100"></div>
                            <br>
                            <div class="col-sm-12 custom-file">
                                <input name="image" type="file" class="custom-file-input" id="img_cat" aria-describedby="img_catAddon">
                                <label class="custom-file-label" for="img_cat">Mettre en ligne le fichier</label>
                            </div>
                        </div>
                        <input type="hidden" name="web" value="1">
                        <div class="input-group mt-2">
                            <button type="submit" class="btn btn_add"> <i class="fa fa-check-circle"></i> Valider le fichier</button>
                        </div>
                        <br>

                    </form>
                </div>

            </div>
            <div class="col-sm-12 card col-md-6 mt-2">
                <!-- Section AUDIO -->
                <div class="col-sm-12" style="">
                    <form enctype="multipart/form-data" id="updf" action="<?='update_lesson_file'?>" method="post">
                        <h5 class="titre_form mt-2">Audio de la leçon</h5>
                        <input name="id" type="hidden" value="<?= $categorie->id_cours?>">
                        <div class="form-group">
                            <label for="Lien">Lien de l'audio :</label>
                            <input name="t_audio" type="text" class="form-control" id="libelle" aria-describedby="libelle" placeholder="Entrez le lien de l'audio" value="<?= ($categorie->t_audio)?$categorie->t_audio:''?>">
                        </div>
                        <input name="type_fichier" type="hidden" value="AUDIO">

                        <div class="input-group">
                            <div class="col-sm-12 col-md-6">
                                <a target="_blank" href="<?=($categorie->t_audio)?$categorie->t_audio:'' ?>" alt="<?= $categorie->titre?>" style="width: 100%; height: 300px;">
                                    <?= ($categorie->t_audio)? 'Voir le fichier':'Aucun fichier' ?>
                                </a>
                            </div>
                            <div class="w-100"></div>
                            <br>
                            <div class="col-sm-12 custom-file">
                                <input name="image" type="file" class="custom-file-input" id="img_cat" aria-describedby="img_catAddon">
                                <label class="custom-file-label" for="img_cat">Mettre en ligne le fichier</label>
                            </div>
                        </div>
                        <input type="hidden" name="web" value="1">
                        <div class="input-group mt-2">
                            <button type="submit" class="btn btn_add"> <i class="fa fa-check-circle"></i> Valider le fichier</button>
                        </div>
                    </form>
                    <hr class="mt-5">
                    <!-- Section VIDEO -->
                    <form enctype="multipart/form-data" id="updf" action="<?='update_lesson_file'?>" method="post">
                        <h5 class="titre_form mt-2">Vidéo de la leçon</h5>
                        <input name="id" type="hidden" value="<?= $categorie->id_cours?>">
                        <div class="form-group">
                            <label for="Lien">Lien de la vidéo :</label>
                            <input name="t_video" type="text" class="form-control" id="libelle" aria-describedby="libelle" placeholder="Entrez le lien de la vidéo"  value="<?= ($categorie->t_video)?$categorie->t_video:''?>">
                        </div>
                        <input name="type_fichier" type="hidden" value="VIDEO">

                        <div class="input-group">
                            <div class="col-sm-12 col-md-5">
                                <a target="_blank" href="<?=($categorie->t_video)?$categorie->t_video:'' ?>" alt="<?= $categorie->titre?>" style="width: 100%; height: 300px;">
                                    <?= ($categorie->t_video)? 'Voir le fichier':'Aucun fichier' ?>
                                </a>
                            </div>
                            <div class="w-100"></div>
                            <br>
                            <div class="col-sm-12 custom-file">
                                <input name="image" type="file" class="custom-file-input" id="img_cat" aria-describedby="img_catAddon">
                                <label class="custom-file-label" for="img_cat">Mettre en ligne le fichier</label>
                            </div>
                        </div>
                        <input type="hidden" name="web" value="1">
                        <div class="input-group mt-2 mb-5">
                            <button type="submit" class="btn btn_add"> <i class="fa fa-check-circle"></i> Valider le fichier</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>