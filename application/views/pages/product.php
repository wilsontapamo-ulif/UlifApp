<div class="product">
    <div class="section_banner">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 col-md-3">
                    <img class="img-fluid img_about_3" src="<?=fix_img_url($module->img_module)?>" alt="img_about">
                </div>
                <div class="col-sm-12 col-md-6">
                    <h2 class="text-center text-md-left titre_complete_course text-truncate">
                        <?= (strlen($module->titre_module) <= 200)?$module->titre_module:substr($module->titre_module, 0, 200).'...' ?>
                    </h2>
                    <p class="text-center text-md-left">
                        <?=t("by")?><strong>T. G. SONFFO</strong>
                    </p>
                    <p class="text-justify">
                        <?= (strlen($module->description_module) <= 100)?$module->description_module:substr($module->description_module, 0, 1000).'...' ?>
                    </p>
                </div>

                <div class="col-sm-12 col-md-2 zone_enrol">
                    <p class="text-center">
                        <?=t("publish_on")?><strong><?= date("d-m-Y", strtotime($module->date_ajout))?></strong>
                    </p>
                    <p class="text-md-left text-center mt-4">
                        <a href="<?=base_url().'f/'.$module->id_module?>" class="btn btn-lg btn_enrol"><?=t("follow")?></a>
                        <?php
                            $lien = base_url().$lg.'/product/'.$module->data_id;
                        ?>
                    </p>
                    <p class="text-center mt-2" style="background-color: red">
                        <h6 class="titre_rs text-uppercase text-center" style="font-size: small"><?=t("share")?></h6>
                    </p>
                    <div align="center" class="col-sm-12">
                        <a href=<?="https://www.facebook.com/sharer/sharer.php?u=".$lien?> target="_blank" class="lien_rs">
                            <img src="<?=base_url().'importations/assets/img/fcbk.png' ?>" class="img_rs">
                        </a>
                        <a href=<?="https://api.whatsapp.com/send?text=".$lien?> target="_blank" class="lien_rs">
                            <img src="<?=base_url().'importations/assets/img/wha.png' ?>" class="img_rs">
                        </a>
                        <a href=<?="https://twitter.com/intent/tweet?url=".$lien?> target="_blank" class="lien_rs">
                            <img src="<?=base_url().'importations/assets/img/Twitter.png' ?>" class="img_rs">
                        </a>
                    </div>

                </div>


            </div>
        </div>
    </div>

    <div class="section_versions">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 col-md-9">
                    <div class="zone_about_course">
                        <div class="col-sm-12 d-none">
                            <h2 class="titre_resume">
                                <?=t("resume")?>
                            </h2>
                        </div>
                        <div class="col-sm-12">
                            <p class="about_cours text-justify d-none">
                                <?= (strlen($module->resume_module) <= 500)?$module->resume_module:substr($module->resume_module, 0, 500).'...' ?>
                            </p>
                            <h2 class="titre_resume">
                                <?=t("program")?>
                            </h2>
                            <ul id="menu_user" class="col-sm-12">
                                <?php $i=1; foreach ($lessons as $lesson):?>
                                    <li class="nav-item">
                                        <a class="nav-link text-dark" >
                                            <?php if($i > 2):?>
                                                <span class="btn btn-sm btn_follow d-none d-md-block float-right modal-trigger" data-toggle="modal" data-target="<?= '#preview'.$i ?>">
                                                    <i class="fa fa-lock"></i>
                                                </span>
                                                <span class=" btn btn-sm btn_follow d-sm-block d-md-none modal-trigger" data-toggle="modal" data-target="<?= '#preview'.$i ?>">
                                                    <i class="fa fa-lock"></i>
                                                </span>

                                                <!-- Modal Pour signaler que le contenu n'est pas accessible! -->
                                                <div class="modal fade" id="<?= 'preview'.$i ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLongTitle"><?= (strlen($lesson->titre) <= 50)?$lesson->titre:substr($lesson->titre, 0, 50).'...' ?></h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p class="text-center">
                                                                    <?=t("you_should_connect")?>
                                                                </p>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn_add" data-dismiss="modal"><?=t("close")?></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php else:?>
                                                <span class="btn btn-sm btn_follow d-none d-md-block btn float-right modal-trigger" data-toggle="modal" data-target="<?= '#preview'.$i ?>">
                                                  <i class="fa fa-eye"></i>
                                                </span>
                                                <span class="btn btn-sm btn_follow d-sm-block d-md-none modal-trigger" data-toggle="modal" data-target="<?= '#preview'.$i ?>">
                                                  <i class="fa fa-eye"></i>
                                                </span>

                                                <!-- Modal previsualisation cours en ligne -->
                                                <div class="modal fade" id="<?= 'preview'.$i ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLongTitle"><?= (strlen($lesson->titre) <= 50)?$lesson->titre:substr($lesson->titre, 0, 50).'...' ?></h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <iframe id="<?= 'if_principal'.$i ?>" src="<?= $lesson->t_pdf ?>" loading="lazy" class="w-100" style="height:400px;" frameborder="0"></iframe>                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn_add" data-dismiss="modal"><?=t("close")?></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            <?php endif;?>
                                            <span class="d-inline-block"><?= (strlen($lesson->titre) <= 50)?$lesson->titre:substr($lesson->titre, 0, 50).'...' ?></span>
                                            <?php $i++;?>
                                        </a>
                                    </li>
                                <?php endforeach;?>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-3">
                    <div class="zone_about_course">
                        <h3 class="titre_resume text-left"><?=t("some_stats")?></h3>
                        <p class="text-left">
                            <?=t("training_in_numbers")?>
                        </p>
                        <p class="text-left">
                            <span class="text-center">
                                <i class="fa fa-users" aria-hidden="true"></i>
                            </span>
                            <span class="text_contact_icone"><?=$students?> <?=t("students")?> <br></span>
                        </p>
                        <p class="text-left">
                            <span class="text-center">
                                <i class="fa fa-money" aria-hidden="true"></i>
                            </span>
                            <span class="text_contact_icone">
                                <?php if($module->prix == 0):?>
                                    <?=t("access_free")?>
                                <?php else:?>
                                    <?=t("access_pay")?>
                                <?php endif;?>
                                <br></span>
                        </p>
                        <p class="text-left">
                            <span class="text-center">
                                <i class="fa fa-clock-o" aria-hidden="true"></i>
                            </span>
                            <span class="text_contact_icone"><?=$module->duree?> H <br></span>
                        </p>
                        <p class="text-left">
                            <span class="text-center">
                                <i class="fa fa-globe" aria-hidden="true"></i>
                            </span>
                            <span class="text_contact_icone"><?=t("online")?></span>
                        </p>
                        <p class="text-left">
                            <span class="text-center">
                                <i class="fa fa-certificate" aria-hidden="true"></i>
                            </span>
                            <span class="text_contact_icone"><?=t("no_prerequiste")?><br></span>
                        </p>
                        <hr>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="different_format">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 col-md-9 zone_formats">
                    <h2 class="titre_resume">
                        <?=t("discover_others_formats")?>
                    </h2>
                    <br>
                    <?php if(isset($lesson)):?>
                    <p class="text-left">
                        <span class="icon_contact text-center">
                            <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                        </span>
                        <span class="text_contact_icone">PDF <br></span>
                        <span class="description_contact_icone col-sm-8 d-none d-md-block"><?=t("pdf_lesson")?><?= (strlen($lesson->titre) <= 50)?$lesson->titre:substr($lesson->titre, 0, 50).'...' ?></span>
                        <a onclick='load_version(<?=json_encode((string)$lesson->t_pdf)?>, "pdf")' data-toggle="modal" data-target="<?= '#preview_version' ?>" href="#" class="modal-trigger d-none d-md-block float-right btn btn_achat"> <i class="fa fa-eye"></i> <?=t("see")?></a>
                        <a onclick='load_version(<?=json_encode((string)$lesson->t_pdf)?>, "pdf")' data-toggle="modal" data-target="<?= '#preview_version' ?>" href="#" class="modal-trigger d-md-none btn btn-sm btn_follow" style="margin-left: 5px;"> <i class="fa fa-eye"></i> <?=t("see")?></a>
                    <hr>
                    </p>
                    <p class="text-left">
                        <span class="icon_contact text-center">
                            <i class="fa fa-book" aria-hidden="true"></i>
                        </span>
                        <span class="text_contact_icone">EPUB <br></span>
                        <span class="description_contact_icone col-sm-8 d-none d-md-block"><?=t("ebook_lesson")?><?= (strlen($lesson->titre) <= 50)?$lesson->titre:substr($lesson->titre, 0, 50).'...' ?></span>
                        <a target="_blank" href="<?=$module->t_ebook?>" class="d-none d-md-block float-right btn btn_achat"> <i class="fa fa-eye"></i> <?=t("see")?></a>
                        <a target="_blank" href="<?=$module->t_ebook?>" class="d-md-none btn btn-sm btn_follow" style="margin-left: 5px;"> <i class="fa fa-eye"></i> <?=t("see")?></a>
                    <hr>
                    </p>
                    <p class="text-left">
                        <span class="icon_contact text-center">
                            <i class="fa fa-file-powerpoint-o" aria-hidden="true"></i>
                        </span>
                        <span class="text_contact_icone">PPTX <br></span>
                        <span class="description_contact_icone col-sm-8 d-none d-md-block"><?=t("pptx_lesson")?><?= (strlen($lesson->titre) <= 50)?$lesson->titre:substr($lesson->titre, 0, 50).'...' ?></span>
                        <a onclick='load_version(<?=json_encode((string)$lesson->t_pptx)?>, "pptx")' data-toggle="modal" data-target="<?= '#preview_version' ?>" href="#" class="modal-trigger d-none d-md-block float-right btn btn_achat"> <i class="fa fa-eye"></i> <?=t("see")?></a>
                        <a target="_blank" href="<?=$lesson->t_pptx?>" class="d-md-none btn btn-sm btn_follow" style="margin-left: 5px;"> <i class="fa fa-eye"></i> <?=t("see")?></a>
                    <hr>
                    </p>
                    <p class="text-left">
                        <span class="icon_contact text-center">
                            <i class="fa fa-file-video-o" aria-hidden="true"></i>
                        </span>
                        <span class="text_contact_icone">VIDEO <br></span>
                        <span class="description_contact_icone col-sm-8 d-none d-md-block"><?=t("video_lesson")?><?= (strlen($lesson->titre) <= 50)?$lesson->titre:substr($lesson->titre, 0, 50).'...' ?></span>
                        <a onclick='load_version(<?=json_encode((string)$lesson->t_video)?>, "video")' data-toggle="modal" data-target="<?= '#preview_version' ?>" href="#" class="modal-trigger d-none d-md-block float-right btn btn_achat"> <i class="fa fa-eye"></i> <?=t("see")?></a>
                        <a onclick='load_version(<?=json_encode((string)$lesson->t_video)?>, "video")' data-toggle="modal" data-target="<?= '#preview_version' ?>" href="#" class="modal-trigger d-md-none btn btn-sm btn_follow" style="margin-left: 5px;"> <i class="fa fa-eye"></i> <?=t("see")?></a>
                    <hr>
                    </p>
                    <p class="text-left">
                        <span class="icon_contact text-center">
                            <i class="fa fa-file-audio-o" aria-hidden="true"></i>
                        </span>
                        <span class="text_contact_icone">AUDIO <br></span>
                        <span class="description_contact_icone col-sm-8 d-none d-md-block"><?=t("audio_lesson")?><?= (strlen($lesson->titre) <= 50)?$lesson->titre:substr($lesson->titre, 0, 50).'...' ?></span>
                        <a onclick='load_version(<?=json_encode((string)$lesson->t_audio)?>, "audio")' data-toggle="modal" data-target="<?= '#preview_version' ?>" href="#" class="modal-trigger d-none d-md-block float-right btn btn_achat"> <i class="fa fa-eye"></i> <?=t("see")?></a>
                        <a onclick='load_version(<?=json_encode((string)$lesson->t_audio)?>, "audio")' data-toggle="modal" data-target="<?= '#preview_version' ?>" href="#" class="modal-trigger d-md-none btn btn-sm btn_follow" style="margin-left: 5px;"> <i class="fa fa-eye"></i> <?=t("see")?></a>
                    <hr>
                    </p>
                    <?php else:?>
                        <?=t("no_lesson")?>
                    <?php endif;?>
                </div>
            </div>
        </div>
    </div>

    <div class="section_cours">
        <div class="container">
            <div class="row">
                <h2 class="col-sm-12 text-left titre_section_shop"><?=t("in_same_cat")?></h2>
                <div class="col-sm-12">
                    <hr class="">
                </div>
                <p class="col-sm-12 text-justify">
                    <?=t("in_same_cat_details")?>
                </p>
            </div>
            <div class="row">
                <div class="temoignages w-100">
                    <?php $i = 1; foreach ($modules as $module):?>
                        <div class="col pb-3" align="center">
                            <a href="<?=base_url().$lg.'/product/'.$module->data_id?>" class="lien_categorie">
                                <div class="card ombre carte_cours d-none d-md-block" style="width: 19rem; position: relative">
                                    <img class="card-img-top img_cours" src="<?=fix_img_url($module->img_module)?>" alt="Card image cap">
                                    <span class="etiquette_cours d-none"><?=$module->libelle_cat?></span>
                                    <div class="card-body">
                                        <h5 class="card-title titre_cours text-truncate">
                                            <?= (strlen($module->titre_module) <= 52)?$module->titre_module:substr($module->titre_module, 0, 53).'...'?>
                                        </h5>
                                        <p class="card-text auteur">T. G. SONFFO</p>
                                        <p class="d-none card-text text-left text-break">
                                            <?= substr($module->description_module, 0, 73)."..."?>
                                        </p>
                                        <p class="card-text titre_cours text-uppercase text-md-left">
                                            <?php if($module->prix == 0):?>
                                                <?=t("access_free")?>
                                            <?php else:?>
                                                <?=t("access_pay")?>
                                            <?php endif;?>
                                        </p>
                                    </div>
                                    <div class="card-footer d-none">
                                        <a href="<?=base_url().$lg.'/product/'.$module->data_id?>" class="text-left btn_cours card-link"><?=t("know_more")?></a>
                                        <a href="<?=base_url().$lg.'/f/'.$module->id_module?>" class="buy_course text-right btn_cours card-link"><?=t("follow_direct")?></a>
                                    </div>
                                </div>
                            </a>
                            <a href="<?=base_url().$lg.'/product/'.$module->data_id?>" class="lien_categorie">
                                <div class="card ombre carte_cours d-sm-block d-md-none" style="width: 14rem; position: relative">
                                    <img class="card-img-top img_cours" src="<?=fix_img_url($module->img_module)?>" alt="Card image cap">
                                    <span class="etiquette_cours d-none"><?=$module->libelle_cat?></span>
                                    <div class="card-body">
                                        <h5 class="card-title titre_cours text-truncate">
                                            <?= (strlen($module->titre_module) <= 52)?$module->titre_module:substr($module->titre_module, 0, 53).'...'?>
                                        </h5>
                                        <p class="card-text auteur">T. G. SONFFO</p>
                                        <p class="d-none card-text text-left text-break">
                                            <?= substr($module->description_module, 0, 73)."..."?>
                                        </p>
                                        <p class="card-text titre_cours text-uppercase text-md-left">
                                            <?php if($module->prix == 0):?>
                                                <?=t("access_free")?>
                                            <?php else:?>
                                                <?=t("access_pay")?>
                                            <?php endif;?>
                                        </p>
                                    </div>
                                    <div class="card-footer d-none">
                                        <a href="<?=base_url().$lg.'/product/'.$module->data_id?>" class="text-left btn_cours card-link"><?=t("know_more")?></a>
                                        <a href="<?=base_url().$lg.'/f/'.$module->id_module?>" class="buy_course text-right btn_cours card-link"><?=t("follow_direct")?></a>
                                    </div>
                                </div>
                            </a>
                        </div>

                    <?php endforeach;?>
                </div>
            </div>
            <div class="row">
                <a href="<?=base_url().$lg.'/shop/'?>" class="mx-auto btn btn-lg btn_consult_courses"><?=t("check_courses")?></a>
            </div>
            <br><br>

            <div class="row">
                <!-- Modal Pour les 5 versions ! -->
                <div class="modal fade" id="<?= 'preview_version' ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLongTitle"><?= (strlen($lesson->titre) <= 50)?$lesson->titre:substr($lesson->titre, 0, 50).'...' ?></h5>
                                <button onclick="close_version()" type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div id="product_preview_body" class="product-preview-body">
                                    <iframe id="content_version" src="" class="w-100 product-preview-frame" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
                                    <video id="product_video_player" class="product-video-player" controls playsinline preload="metadata" controlsList="nodownload"></video>
                                    <audio id="product_audio_player" class="product-audio-player" controls preload="metadata" controlsList="nodownload"></audio>
                                </div>
                                <p class="text-center">
                                    <?=t("if_not_load")?>
                                </p>
                            </div>
                            <div class="modal-footer">
                                <button onclick="close_version()" type="button" class="btn btn_add" data-dismiss="modal"><?=t("close")?></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

<style>
    .product-preview-body {
        background: #050505;
        height: 380px;
        overflow: hidden;
        position: relative;
        width: 100%;
    }

    .product-preview-frame,
    .product-video-player,
    .product-audio-player {
        border: 0;
        inset: 0;
        position: absolute;
    }

    .product-preview-frame,
    .product-video-player {
        height: 100%;
        width: 100%;
    }

    .product-video-player {
        object-fit: contain;
    }

    .product-audio-player {
        background: transparent;
        height: 54px;
        left: 24px;
        right: 24px;
        top: 50%;
        transform: translateY(-50%);
        width: calc(100% - 48px);
    }

    .product-preview-body.is-video .product-preview-frame,
    .product-preview-body.is-audio .product-preview-frame,
    .product-preview-body:not(.is-video) .product-video-player,
    .product-preview-body:not(.is-audio) .product-audio-player,
    .product-preview-body.is-video.is-video-fallback .product-video-player,
    .product-preview-body.is-audio.is-audio-fallback .product-audio-player {
        display: none;
    }

    .product-preview-body.is-video.is-video-fallback .product-preview-frame,
    .product-preview-body.is-audio.is-audio-fallback .product-preview-frame {
        display: block;
    }
</style>

<script>
    //    code JS pour initialiser le lien du iframe principal

    var pdfPrincipal = document.getElementById('if_principal1');
    var lienPrincipal = pdfPrincipal.src;

    var driveP = -1;
    driveP = lienPrincipal.search('drive.google.com/file/');
    if(driveP >=0)
    {
        // Il s'agit d'un lien google drive, donc on procède au remplacement de sharing par preview
        if(lienPrincipal.search('view?usp=sharing') >= 0)
        {
            if(lienPrincipal.search('&embedded=true') >= 0)
            {
                lienPrincipal = lienPrincipal.replaceAll('view?usp=sharing&embedded=true', 'preview');
            }else
            {
                lienPrincipal = lienPrincipal.replaceAll('view?usp=sharing', 'preview');
            }
        }else
        {
            lienPrincipal = lienPrincipal.replaceAll('view', 'preview');
        }

    }else
    {
        //    Il s'agit d'un lien normal
    }

    // Traitement du lien de la leçon 2
    pdfPrincipal.src=lienPrincipal;

    var pdfPrincipal2 = document.getElementById('if_principal2');
    lienPrincipal = pdfPrincipal2.src;

    var driveP = -1;
    driveP = lienPrincipal.search('drive.google.com/file/');
    if(driveP >=0)
    {
        // Il s'agit d'un lien google drive, donc on procède au remplacement de sharing par preview
        if(lienPrincipal.search('view?usp=sharing') >= 0)
        {
            if(lienPrincipal.search('&embedded=true') >= 0)
            {
                lienPrincipal = lienPrincipal.replaceAll('view?usp=sharing&embedded=true', 'preview');
            }else
            {
                lienPrincipal = lienPrincipal.replaceAll('view?usp=sharing', 'preview');
            }
        }else
        {
            lienPrincipal = lienPrincipal.replaceAll('view', 'preview');
        }

    }else
    {
        //    Il s'agit d'un lien normal
    }

    pdfPrincipal2.src=lienPrincipal;


    //Début de fonction pour le cas des autres versions

    function load_pdf(lien)
    {
        console.log(lien);
        pdf = document.getElementById('content_modal');
        pdf.src='https://docs.google.com/viewer?url='+lien+'&embedded=true';
        // alert ('ok');
    }

    function clean_lesson_url(lien)
    {
        return (lien || '').toString().trim();
    }

    function is_drive_file(lien)
    {
        return clean_lesson_url(lien).indexOf('drive.google.com/file/') >= 0;
    }

    function normalize_drive_preview_url(lien)
    {
        lien = clean_lesson_url(lien);

        if(is_drive_file(lien) && lien.indexOf('/preview') < 0)
            lien = lien.replace(/\/view(\?.*)?$/, '/preview');

        return lien;
    }

    function get_lesson_extension(lien)
    {
        lien = clean_lesson_url(lien).split('?')[0].split('#')[0];
        var match = lien.match(/\.([a-z0-9]+)$/i);

        return match && match[1] ? match[1].toLowerCase() : '';
    }

    function has_extension(lien, extensions)
    {
        return extensions.indexOf(get_lesson_extension(lien)) >= 0;
    }

    function get_youtube_embed_url(lien)
    {
        lien = clean_lesson_url(lien);
        var match = lien.match(/[?&]v=([^&]+)/);

        if(!match)
            match = lien.match(/youtu\.be\/([^?&]+)/);

        if(!match)
            match = lien.match(/youtube\.com\/shorts\/([^?&]+)/);

        return match && match[1] ? 'https://www.youtube.com/embed/' + match[1] : '';
    }

    function get_document_preview_url(lien, type)
    {
        lien = normalize_drive_preview_url(lien);

        if(type === 'pptx' && lien.indexOf('docs.google.com/presentation/') < 0 && !is_drive_file(lien))
            return 'https://view.officeapps.live.com/op/embed.aspx?src=' + encodeURIComponent(lien);

        return lien;
    }

    function reset_product_players()
    {
        var versionFrame = document.getElementById('content_version');
        var videoPlayer = document.getElementById('product_video_player');
        var audioPlayer = document.getElementById('product_audio_player');

        if(versionFrame)
            versionFrame.src = '';

        if(videoPlayer)
        {
            videoPlayer.pause();
            videoPlayer.onerror = null;
            videoPlayer.removeAttribute('src');
            videoPlayer.load();
        }

        if(audioPlayer)
        {
            audioPlayer.pause();
            audioPlayer.onerror = null;
            audioPlayer.removeAttribute('src');
            audioPlayer.load();
        }
    }

    function set_product_preview_mode(type)
    {
        var previewBody = document.getElementById('product_preview_body');

        if(!previewBody)
            return;

        previewBody.classList.remove('is-pdf', 'is-pptx', 'is-video', 'is-audio', 'is-document', 'is-video-fallback', 'is-audio-fallback');
        previewBody.classList.add('is-' + type);
    }

    function prepare_product_video(lien)
    {
        var previewBody = document.getElementById('product_preview_body');
        var videoPlayer = document.getElementById('product_video_player');
        var versionFrame = document.getElementById('content_version');
        var embedUrl = get_youtube_embed_url(lien);
        var fallbackLien = embedUrl || normalize_drive_preview_url(lien);

        if(!previewBody || !videoPlayer || !versionFrame)
            return;

        if(embedUrl || is_drive_file(lien) || !has_extension(lien, ['mp4', 'webm', 'ogg', 'ogv', 'mov', 'm4v']))
        {
            previewBody.classList.add('is-video-fallback');
            versionFrame.src = fallbackLien;
            return;
        }

        previewBody.classList.remove('is-video-fallback');
        videoPlayer.onerror = function() {
            previewBody.classList.add('is-video-fallback');
            videoPlayer.onerror = null;
            videoPlayer.removeAttribute('src');
            videoPlayer.load();
            versionFrame.src = fallbackLien;
        };
        videoPlayer.src = lien;
        videoPlayer.load();
    }

    function prepare_product_audio(lien)
    {
        var previewBody = document.getElementById('product_preview_body');
        var audioPlayer = document.getElementById('product_audio_player');
        var versionFrame = document.getElementById('content_version');
        var fallbackLien = normalize_drive_preview_url(lien);

        if(!previewBody || !audioPlayer || !versionFrame)
            return;

        if(is_drive_file(lien) || !has_extension(lien, ['mp3', 'm4a', 'aac', 'wav', 'ogg', 'oga', 'webm']))
        {
            previewBody.classList.add('is-audio-fallback');
            versionFrame.src = fallbackLien;
            return;
        }

        previewBody.classList.remove('is-audio-fallback');
        audioPlayer.onerror = function() {
            previewBody.classList.add('is-audio-fallback');
            audioPlayer.onerror = null;
            audioPlayer.removeAttribute('src');
            audioPlayer.load();
            versionFrame.src = fallbackLien;
        };
        audioPlayer.src = lien;
        audioPlayer.load();
    }

    function load_version(lien, type)
    {
        type = type || 'document';
        lien = clean_lesson_url(lien);

        set_product_preview_mode(type);
        reset_product_players();

        if(!lien)
            return;

        var version_u = document.getElementById('content_version');

        if(type === 'video')
        {
            prepare_product_video(lien);
        }else if(type === 'audio')
        {
            prepare_product_audio(lien);
        }else if(version_u)
        {
            version_u.src = get_document_preview_url(lien, type);
        }

        return;
        console.log(lien);
        // lien = 'https://drive.google.com/file/d/1rAZCLvQvQBIcWNpwyDJxyG3-0dHt4_9J/view?usp=sharing';

        var drive = -1;
        drive = lien.search('drive.google.com/file/');
        if(drive >=0)
        {
            // Il s'agit d'un lien google drive, donc on procède au remplacement de sharing par preview
            if(lien.search('view?usp=sharing') >= 0)
            {
                if(lien.search('&embedded=true') >= 0)
                {
                    lien = lien.replaceAll('view?usp=sharing&embedded=true', 'preview');
                }else
                {
                    lien = lien.replaceAll('view?usp=sharing', 'preview');
                }
            }else
            {
                lien = lien.replaceAll('view', 'preview');
            }

        }else
        {
        //    Il s'agit d'un lien normal
        }


        reset_product_players();
        return;

        version_u = document.getElementById('content_version');
        version_u.src=lien;
        // alert ('ok');
    }

    function close_version()
    {
        version_u = document.getElementById('content_version');
        version_u.src='';
    }



</script>
