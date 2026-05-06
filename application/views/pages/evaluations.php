<div class="offset-md-2 col-sm-12 col-md-10">
    <div class="content_userspace w-100 h-100">
        <?php if($flash_message !=""):?>
            <div class="row">
                <div class="mt-3 text-center bg-success text-white col-sm-12 rounded shadow-sm p-1  col-md-8 offset-md-2" style="font-size: medium;">
                    <?=$flash_message?>
                </div>
            </div>
        <?php endif;?>
        <h5 class="titre_form"><i class="fa fa-certificate"></i> Passez le test d'évaluation du module !</h5>
        <div class="row arriere_form ombre">
            <form id="fsign_in" action="<?='evaluate'?>" method="post" class="form_connexion col-sm-12">
                <?php if (count($questions) > 0):?>
                    <input name="cours" id="" type="hidden" value="<?=$questions[0]->id_cours?>">
                <p class="">Pour chacune des questions ci-après, selectionnez la réponse la plus juste, puis soumettez votre réponse. </p>
                    <?php $i=1; foreach ($questions as $question):?>
                    <div class="col-sm-12 col-md-6 form-group">
                        <label for="exampleInputNom"><strong><?=$i.' - '.$question->libelle?></strong></label>
                        <div class="custom-control custom-radio">
                            <input value="<?=$question->prop1?>" type="radio" id="<?='opf1'.$i?>" name="<?='opf'.$question->id_question?>" class="custom-control-input" required>
                            <label class="custom-control-label" for="<?='opf1'.$i?>"><?=$question->prop1?></label>
                        </div>
                        <div class="custom-control custom-radio">
                            <input value="<?=$question->prop2?>" type="radio" id="<?='opf2'.$i?>" name="<?='opf'.$question->id_question?>" required class="custom-control-input">
                            <label class="custom-control-label" for="<?='opf2'.$i?>"><?=$question->prop2?></label>
                        </div>
                        <div class="custom-control custom-radio">
                            <input value="<?=$question->rep1?>" type="radio" id="<?='opf3'.$i?>" name="<?='opf'.$question->id_question?>" required class="custom-control-input">
                            <label class="custom-control-label" for="<?='opf3'.$i?>"><?=$question->rep1?></label>
                        </div>
                        <div class="custom-control custom-radio">
                            <input value="<?=$question->prop3?>" type="radio" id="<?='opf4'.$i?>" name="<?='opf'.$question->id_question?>" required class="custom-control-input">
                            <label class="custom-control-label" for="<?='opf4'.$i?>"><?=$question->prop3?></label>
                        </div>
                    </div>
                <?php $i++; endforeach;?>
                    <div class="input-field col s12">
                        <input name="web" id="" type="hidden" value="1">
                    </div>
                    <button class="btn btn_form" type="submit">
                        Valider
                    </button>

                <?php else:?>
                    <div class="mt-3 p-3 text-center bg-info text-white col-sm-12" style="font-size: medium;">
                        <p>
                            <span class="text-center">
                                <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
                            </span>
                            Ce module ne contient aucune question !
                        </p>
                    </div>
                <?php endif;?>
            </form>
        </div>
    </div>
</div>
