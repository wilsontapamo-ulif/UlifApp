<div class="offset-md-2 col-sm-12 col-md-10">
    <div class="content_userspace w-100 h-100">
        <div class="row">
            <script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
        </div>
        <?php if($flash_message !=""):?>
            <div class="row">
                <div class="mt-3 text-center bg-success text-white col-sm-12 rounded shadow-sm p-1  col-md-8 offset-md-2" style="font-size: medium;">
                    <?=$flash_message?>
                </div>
            </div>
        <?php endif;?>

        <h5 class="col-sm-12 text-md-left text-center mt-0 ml-0 titre_form"><i class="fa fa-cogs"></i> Mettre à jour les paramètres ULiF</h5>
        <div class="row bg-white shadow-sm rounded">
            <form id="fsign_in" action="<?='update_setting'?>" method="post" class="form_connexion col-sm-12">
                <h5 class="p-2 titre_form text-left col-sm-12">Mettre à jour les liens des réseaux sociaux</h5>
                <div class="form-row">
                    <div class="col-sm-12 col-md-6 form-group">
                        <label for="exampleInputNom">Votre email</label>
                        <input name="email_pro" type="email" class="form-control" id="exampleInputNom" aria-describedby="nomHelp" placeholder="Entrez votre email professionnelle" value="<?= $settings->email_pro?>">
                    </div>
                    <div class="col-sm-12 col-md-6 form-group">
                        <label for="exampleInputpreNom">Votre numéro WhatsApp professionnel</label>
                        <input name="phone_whatsapp" type="tel" class="form-control" id="phone_whatsapp" aria-describedby="phone_whatsappHelp" placeholder="Entrez votre numéro WhatsApp profesionnel" value="<?= $settings->phone_whatsapp?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-sm-12 col-md-6">
                        <label for="exampleInputPassword1">Lien application mobile</label>
                        <input name="lien_app" type="text" class="form-control" id="exampleInputPassword1" placeholder="Entrez le lien de l'application" value="<?= $settings->lien_app?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-sm-12 col-md-6">
                        <label for="">Lien YouTube</label>
                        <input name="lien_y" type="text" class="form-control" id="" placeholder="Entrez le lien YouTube" value="<?= $settings->lien_y?>">
                    </div>
                    <div class="form-group col-sm-12 col-md-6">
                        <label for="">Lien Facebook</label>
                        <input name="lien_l" type="text" class="form-control" id="" placeholder="Entrez le lien LinkedIn" value="<?= $settings->lien_f?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-sm-12 col-md-6">
                        <label for="">Lien Twitter</label>
                        <input name="lien_l" type="text" class="form-control" id="" placeholder="Entrez le lien Twitter" value="<?= $settings->lien_l?>">
                    </div>
                    <div class="form-group col-sm-12 col-md-6">
                        <label for="">Lien Instagram</label>
                        <input name="lien_i" type="text" class="form-control" id="" placeholder="Entrez le lien Instagram" value="<?= $settings->lien_i?>">
                    </div>
                </div>
                <div class="form-group">
                    <label for="description_cat" class="col-form-label">Conditions d'utilisation de ULiF :</label>
                    <textarea class="form-control" name="terms" id="description_cat" class="w-100" placeholder="Ecrivez la description du message" rows="5"><?= $settings->terms?></textarea>
                </div>

                <div class="input-field col s12">
                    <input name="web" id="" type="hidden" value="1">
                </div>
                <button class="btn btn_form">
                    Mettre à jour
                </button>

            </form>
        </div>
    </div>

</div>
<script>
    CKEDITOR.replace( 'description_cat' );
</script>