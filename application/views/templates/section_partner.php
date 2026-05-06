<div class="partner">
    <div class="container">
        <div class="row">
            <h2 class="titre_section w-100"><?=t("titre_partners")?></h2>
            <div class="trait_long"></div>
        </div>

        <div class="row">
            <div class="partners col-xs-12 col-sm-12 justify-content-center align-self-center">
                <?php $i = 1; foreach ($partners as $partner):?>
                    <div class="box_partner d-flex align-items-center">
                        <a href="<?= $partner->lien?>" target="_blank" class="lien_rs">
                            <img class="mx-auto d-block img-fluid img_partners" src="<?=$partner->img_p?>" alt="<?=$partner->libelle?>">
                        </a>
                    </div>
                <?php endforeach;?>

            </div>
        </div>
    </div>

</div>