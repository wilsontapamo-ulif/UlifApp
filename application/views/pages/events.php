<div class="section_categories">

    <div class="container">

        <div class="row">

            <div class="col-sm-12 col-md-7">

                <h2 class="titre_section"><?=t("titre_events")?></h2>

            </div>

        </div>



        <?php $i = 1; foreach ($categories as $rubrique):?>

        <div class="row">

            <div class="col-sm-12 col-md-5">

                <img class="w-100 mt-5" style="height: 300px;" src="<?=$rubrique->img_cat?>"
                    alt="<?=$rubrique->libelle_cat?>">

            </div>

            <div class="col-sm-12 col-md-7">

                <br>

                <h2 class="titre_section"><?=$rubrique->libelle_cat?></h2>

                <p class="text-justify"><?=$rubrique->description_cat?></p>

                <p class="text-justify">Date : <?=date("d-m-Y", strtotime($rubrique->date))?></p>

                <p class="text-md-left text-center">

                    <a target="_blank"
                        href="<?='https://wa.me/message/VW2KBTIZRXLXH1?text='.urlencode("Je réserve ma place pour l'évènement : ".$rubrique->libelle_cat."du ".date("d-m-Y", strtotime($rubrique->date)))?>"
                        class="btn btn-lg btn_join_us"><?=t("je_reserve")?></a>

                </p>

            </div>

        </div>

        <?php endforeach;?>



    </div>

    <br>

    <br>

</div>