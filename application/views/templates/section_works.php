<div class="section_works">

    <div class="container">

        <div class="row">

            <h2 class="titre_section w-100"><?=t("titre_works")?></h2>

            <div class="col-sm-2 trait_long"></div>

        </div>

        <div class="row" data-aos="fade-up" data-aos-duration="1000">

            <div class="col-sm-12 col-md-10">

                <p class="text-justify">

                    <br>

                    <?=t("description_works")?>

                </p>

            </div>

            <div class="col-sm-12 col-md-6">

                <iframe class="embed-responsive-item w-100" style="border: 3px solid #E09620; border-radius: 5px;" src="https://drive.google.com/file/d/1rAZCLvQvQBIcWNpwyDJxyG3-0dHt4_9J/preview" height="380" allow="autoplay"></iframe>

            </div>

            <div class="col-sm-12 col-md-6">

                <div class="mt-4">

                    <div class="number_works text-center">

                        1

                    </div>

                    <p class="text-md-left texte_number d_work">

                        <?=t("w_1")?>

                    </p>

                </div>

                <div>

                    <div class="number_works text-center">

                        2

                    </div>

                    <p class="text-md-left texte_number d_work">

                        <?=t("w_2")?>

                    </p>

                </div>



                <div>

                    <div class="number_works text-center">

                        3

                    </div>

                    <p class="text-md-left texte_number d_work">

                        <?=t("w_3")?>

                    </p>

                </div>



                <div>

                    <div class="number_works text-center">

                        4

                    </div>

                    <p class="text-md-left texte_number d_work">

                        <?=t("w_4")?>

                    </p>

                </div>



            </div>





        </div>



        <?php if (!isset($_SESSION["id_user"])): ?>
        <div class="row">

            <div class="col-sm-12">

                <p class="text-md-left text-center">

                    <small id="registerHelp" class="text-md-left text-center form-text text-muted">

                        <?=t("w_notice")?>

                    </small>
                    
                    
                    <a href="<?=base_url().$lg.'/inscription/'?>" class="btn btn-lg btn_join_us"><?=t("btn_inscription")?></a>
                    

                </p>

            </div>

        </div>
        <?php endif; ?>

        <br> <br>



    </div>

</div>