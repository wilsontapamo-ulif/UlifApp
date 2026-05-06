<script src="https://www.google.com/recaptcha/api.js"></script>

<script>

    function onSubmit(token) {

        var form = document.getElementById("fsign_in");



        if(form.checkValidity())

        {

            // alert("Gone !");

            form.submit();

        }else

        {

            // alert("Not validated !");

            grecaptcha.reset();

            form.reportValidity();

        }

    }

</script>



<div class="bg_principal">

    <div class="container">

        <?php if(isset($_SESSION["message"])):?>

            <div class="row">

                <div class="mt-3 text-center bg-success text-white col-sm-12 col-md-8 offset-md-2 rounded shadow-sm p-1" style="font-size: medium;">

                    <?=$_SESSION["message"]?>

                </div>

            </div>

        <?php endif;?>

        <?php

            if(isset($_SESSION["message"]))

                unset($_SESSION["message"]);

        ?>



        <div class="row">

            <div class="col-sm-12 col-md-12">

                <div class="row arriere_contact">

                    <div data-aos="fade-right" data-aos-duration="1000" class="col-sm-12 col-md-6">

                        <h3 class="sous_titre_about text-md-left text-center"><?=t("contact_us_2")?></h3>

                        <h2 class="text-md-left text-center titre_form"><?=t("keep_touch")?></h2>

                        <p class="text-md-left text-center">

                            <?=t("we_stay")?>

                        </p>

                        <p class="text-md-left text-center">

                            <span class="icon_contact text-center">

                                <i class="fa fa-map-marker" aria-hidden="true"></i>

                            </span>

                            <span class="text_contact_icone"><?=t("location")?><br></span>

                            <span class="description_contact_icone">Rond-point express, St Marc</span>

                            <br>

                        </p>

                        <hr>

                        <p class="text-md-left text-center">

                            <strong class=""><?=t("phone")?></strong>

                        </p>

                        <p class="text-md-left text-center">

                            <span class="icon_contact text-center">

                                <i class="fa fa-phone" aria-hidden="true"></i>

                            </span>

                            <span class="description_contact_icone">(+237) 655 662 728</span> <br>

                            <span class="description_contact_icone">(+237) 651 648 287</span> <br>

                            

                            <br>

<!--                            <span class="icon_contact text-center">

                                <i class="fa fa-phone" aria-hidden="true"></i>

                            </span>

                            <span class="description_contact_icone">(+237) 620 423 279</span> <br>

                            <br>-->

                        </p>

                        <hr>

                        <p class="text-md-left text-center">

                            <strong class=""><?=t("on_line")?></strong>

                        </p>

                        <p class="text-md-left text-center">

                            <span class="icon_contact text-center">

                                <i class="fa fa-whatsapp" aria-hidden="true"></i>

                            </span>

                            <span class="text_contact_icone">Whatsapp <br></span>

                            <span class="description_contact_icone">(+237) 654 865 016</span>

                            <br>

                        </p>

                        <hr>

                        <p class="text-md-left text-center">

                            <?=t("more_informations")?>

                        </p>

                        <p class="text-md-left text-center">

                            <span class="icon_contact text-center">

                                <i class="fa fa-envelope" aria-hidden="true"></i>

                            </span>

                            <span class="text_contact_icone"><?=t("mail_address")?><br></span>

                            <span class="description_contact_icone">contact@ulif.app</span>

                            <br> <br>

                        </p>

                    </div>

                    <form id="fsign_in" action="<?='contact_us'?>" method="post" class="bg-white shadow-sm rounded form_connexion col-sm-12 col-md-5">

                        <div class="form-group">

                            <label for="exampleInputNom"><?=t("name")?></label>

                            <input name="nom" type="text" class="form-control" id="exampleInputNom" aria-describedby="nomHelp" placeholder="<?=t("type_name")?>" required>

                        </div>

                        <div class="form-group">

                            <label for="exampleInputEmail1"><?=t("mail_address")?></label>

                            <input name="email" type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="<?=t("type_email")?>" required>

                        </div>

                        <div class="form-group">

                            <label for="exampleInputPhone"><?=t("phone_number")?></label>

                            <input name="telephone" type="tel" class="form-control" id="exampleInputPhone" aria-describedby="phonelHelp" placeholder="<?=t("phone_number")?>" required>

                        </div>

                        <div class="form-group">

                            <textarea name="message" id="" cols="33" rows="5" class="w-100" placeholder="<?=t("your_message")?>" required></textarea>

                        </div>

                        <input type="hidden" name="web" value="1">



                        <button class="g-recaptcha btn btn_form"

                                data-sitekey="6LdgcEMlAAAAAM0UGDpun8wvUi65XFnj-R8YLuMh"

                                data-callback='onSubmit'

                                data-action='submit'>

                            <?=t("contacter")?>

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>