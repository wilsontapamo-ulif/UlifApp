<div class="offset-md-2 col-sm-12 col-md-10">
    <div class="content_userspace w-100 h-100">
        <?php if($flash_message !=""):?>
            <div class="row">
                <div class="mt-3 p-3 text-center bg-info text-white col-sm-12 col-md-8 offset-md-2" style="font-size: medium;">
                    <?=$flash_message?>
                </div>
            </div>
        <?php endif;?>
        <div class="row">
            <div class="col-sm-10 offset-sm-1 col-md-8 offset-md-2">
                <div class="row ombre bg-white">
                    <div class="form_connexion col-sm-12">
                        <h5 class="text-center text-secondary">La correction est disponible !</h5>
                        <?php $i=1; foreach ($questions as $question):?>
                            <p>
                                <strong><?=$i.' - '.$question->libelle?></strong> <br>
                                Bonne réponse: <?=$question->rep1?>
                            </p>
                        <?php $i++; endforeach;?>

                        <a href="<?=base_url().'u/stats'?>" class="btn btn_form bg-success"><i class="fa fa-check-circle"></i> Retourner à votre espace de suivi et progression</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
