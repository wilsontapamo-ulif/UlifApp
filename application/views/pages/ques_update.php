<div class="offset-md-2 col-sm-12 col-md-10">
    <div class="content_userspace w-100 h-100">
        <div class="row">
            <h5 class="col-sm-12 titre_form"><i class="fa fa-list"></i> <?= t('Mettre à jour cette question');?></h5>
        </div>

        <div class="row">
            <div class="col-sm-12 ombre card bg-white">
                <form enctype="multipart/form-data" id="ucategorie" action="<?='update_question'?>" method="post">
                    <div class="form-group">
                        <label for="sexeControlSelect1">Module :</label>
                        <select name="id_cours" class="form-control" id="moduleControlSelect1">
                            <?php foreach ($modules as $cat):?>
                                <td><?=$cat->titre_module?></td>
                                <option value="<?=$cat->id_module?>" <?=($cat->id_module == $question->id_cours)?"selected='selected'":''?> ><?=$cat->titre_module?></option>
                            <?php endforeach;?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="libelle">Libelle de la question :</label>
                        <textarea rows="2" class="form-control" name="libelle" id="question" class="w-100" placeholder="Ecrivez la question"><?=$question->libelle?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="libelle">Réponse de la question :</label>
                        <input name="rep1" type="text" class="form-control" id="rep1" aria-describedby="libelle" placeholder="Entrez la réponse à la question" value="<?=$question->rep1?>" required>
                    </div>
                    <div class="form-group">
                        <label for="libelle">Proposition 1 :</label>
                        <input value="<?=$question->prop1?>" name="prop1" type="text" class="form-control" id="prop1" aria-describedby="libelle" placeholder="Entrez la proposition 1" required>
                    </div>
                    <div class="form-group">
                        <label for="libelle">Proposition 2 :</label>
                        <input value="<?=$question->prop2?>" name="prop2" type="text" class="form-control" id="prop2" aria-describedby="libelle" placeholder="Entrez la proposition 2" required>
                    </div>
                    <div class="form-group">
                        <label for="libelle">Proposition 3 :</label>
                        <input value="<?=$question->prop3?>" name="prop3" type="text" class="form-control" id="prop3" aria-describedby="libelle" placeholder="Entrez la proposition 3" required>
                    </div>

                    <input type="hidden" name="id_question" value="<?=$question->id_question?>">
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