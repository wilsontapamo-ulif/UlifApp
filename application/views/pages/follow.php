<div class="offset-md-2 col-sm-12">


    <div class="content_userspace w-100 h-100">


        <?php if($flash_message !=""):?>


            <div class="row">


                <div class="mt-3 text-center bg-success text-white col-sm-12 rounded shadow-sm p-1  col-md-8 offset-md-2 mb-2" style="font-size: medium;">


                    <?=$flash_message?>


                </div>


            </div>


        <?php endif;?>


        <?php unset($_SESSION["message_prive"]);?>










        <div class="row bg-info rounded">


            <h5 class="text-center col-sm-12 titre_read_course">Module : <?= (strlen($module->titre_module) <= 100)?$module->titre_module:substr($module->titre_module, 0, 100).'...' ?>


                (<?= $lesson->position.'/'.count($lessons)?>)

            </h5>

            <span><?= (strlen($lesson->titre) <= 70)?$lesson->titre:substr($lesson->titre, 0, 70).'...' ?></span>


        </div>






        <div class="row mt-2">

            <div class="buttons-filter" >

                    <div class="mm-2">

                        <a title="<?=t('back')?>" class="lesson-format-btn lesson-format-btn-back" href="<?=site_url('u/courses')?>"><i class="fa fa-arrow-left"></i> <?=t('back')?></a>                      <button type="button" onclick='load_version(<?=json_encode((string)$lesson->t_pdf)?>, "pdf")' data-toggle="modal" data-target="<?= '#preview_version' ?>"><i class="fa fa-file-pdf-o" aria-hidden="true"></i> PDF</button>

                       <?php
// Extraire le nom du fichier depuis l'URL stockée en BD
// ex: https://ulif.app/uploads/ebook/lesson1686104611.epub → lesson1686104611.epub
$epub_filename = basename((string)$module->t_ebook);
$epub_proxy_url = site_url('ebook/serve?f=' . urlencode($epub_filename));
?>

<button type="button" 
    onclick='load_version(<?=json_encode($epub_proxy_url)?>, "epub")' 
    data-toggle="modal" 
    data-target="<?= '#preview_version' ?>">
    <i class="fa fa-book" aria-hidden="true"></i> EPUB
</button>

                        <button type="button" onclick='load_version(<?=json_encode((string)$lesson->t_pptx)?>, "pptx")' data-toggle="modal" data-target="<?= '#preview_version' ?>"><i class="fa fa-file-powerpoint-o" aria-hidden="true"></i> PPTX</button>

                        <button type="button" onclick='load_version(<?=json_encode((string)$lesson->t_video)?>, "video")' data-toggle="modal" data-target="<?= '#preview_version' ?>"><i class="fa fa-file-video-o" aria-hidden="true"></i> VIDEO</button>

                        <button type="button" onclick='load_version(<?=json_encode((string)$lesson->t_audio)?>, "audio")' data-toggle="modal" data-target="<?= '#preview_version' ?>"><i class="fa fa-file-audio-o" aria-hidden="true"></i> AUDIO</button>

                    </div>

                    <div>

                        <form method="post" action="<?='end'?>">

                            <input type="number" name="id_module" value="<?= $module->id_module?>" hidden>

                            <input type="number" name="position_current" value="<?=$lesson->position?>" hidden>

                            <input type="number" name="position_next" value="<?=$lesson->position+1?>" hidden>

                            <input type="number" name="web" value="1" hidden>


                            <button type="submit" class="ended_button"> <i class="fa fa-check-circle"></i> <?=t("i_ended")?></button>

                        </form>

                    </div>

                </div>

            <div class="col-sm-12 card ombre" style="flex: 0%;">

                <div class="card-body p-0 position-relative iframe-container">


                    <!-- Overlay to hide Google Drive pop-out & external controls -->
                    <div class="pdf-secure-overlay">
                        <img src="<?=base_url().'importations/assets/img/logo.png'?>" class="secure-overlay-logo" alt="ULiF Secure">
                    </div>

                    <iframe id="if_principal" src="<?= $lesson->t_pdf ?>" loading="lazy" class="w-100" style="height: calc(100vh - 150px); border: none;" frameborder="0"></iframe>


                </div>


            </div>


        </div>






        <div class="row">


            <!-- Modal Pour les 5 versions ! -->


            <div class="modal fade" id="<?= 'preview_version' ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">


                <div class="modal-dialog modal-dialog-centered lesson-preview-dialog" role="document">


                    <div class="modal-content lesson-preview-modal">


                        <div class="modal-header lesson-preview-header">


                            <div>
                                <span class="lesson-preview-kicker">Lecture</span>
                                <h5 class="modal-title lesson-preview-title" id="exampleModalLongTitle"><?= (strlen($lesson->titre) <= 70)?$lesson->titre:substr($lesson->titre, 0, 70).'...' ?></h5>
                            </div>


                            <div class="lesson-preview-actions">
                                <button onclick="toggle_lesson_pip()" type="button" class="lesson-preview-icon-btn" id="lesson_pip_btn" aria-label="Mode picture in picture" title="Mode flottant">
                                    <i class="fa fa-clone" aria-hidden="true"></i>
                                </button>
                                <button onclick="toggle_lesson_fullscreen()" type="button" class="lesson-preview-icon-btn" id="lesson_fs_btn" aria-label="Plein ecran" title="Plein ecran">
                                    <i class="fa fa-expand" aria-hidden="true"></i>
                                </button>
                                <button onclick="close_version()" type="button" class="lesson-preview-icon-btn" data-dismiss="modal" aria-label="Close" title="Fermer">


                                    <span aria-hidden="true">&times;</span>


                                </button>
                            </div>


                        </div>


                        <div class="modal-body p-0 position-relative modal-iframe-container lesson-preview-body">
                            
                            <!-- Overlay for secure pdf inside modal -->
                            <div class="pdf-secure-overlay modal-overlay" id="modal_secure_overlay">
                                <img src="<?=base_url().'importations/assets/img/logo.png'?>" class="secure-overlay-logo" alt="ULiF Secure">
                            </div>


                           <div class="lesson-preview-stage">
    <iframe id="content_version" src="" class="w-100 lesson-preview-frame" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen style="border: none;"></iframe>
    <video id="lesson_video_player" class="lesson-video-player" controls playsinline preload="metadata" controlsList="nodownload"></video>
    <audio id="lesson_audio_player" class="lesson-audio-player" controls preload="metadata" controlsList="nodownload"></audio>
    <div id="lesson_epub_viewer" class="lesson-epub-viewer"></div>
</div>


                            <p class="text-center lesson-preview-help">


                                <?=t("if_not_load")?>


                            </p>


                        </div>


                        <div class="modal-footer lesson-preview-footer">


                            <button onclick="close_version()" type="button" class="btn btn_add lesson-preview-close-btn" data-dismiss="modal"><?=t("close")?></button>


                        </div>


                    </div>


                </div>


            </div>


        </div>






    </div>

</div>

<!-- EPUB.js — doit être chargé AVANT tout le JS de la page -->
<script src="<?=base_url()?>importations/js/jszip.min.js"></script>
<script src="<?=base_url()?>importations/js/epub.min.js"></script>

<style>

    .buttons-filter button,
    .buttons-filter .lesson-format-btn {

        background-color: #ffffff00;

        color: #333333;

        border: 1px solid silver;

        margin-right: 5px;

        padding: 5px 10px;

        border: none;

        border-radius: 4px;

        background-color: #e09620;

        color: #fff;

        font-size: .8em;

        cursor: pointer;

        margin-bottom: 10px;

    }

    .buttons-filter .lesson-format-btn {
        display: inline-block;
        text-align: center;
        text-decoration: none;
    }

    .buttons-filter button:hover,
    .buttons-filter .lesson-format-btn:hover {

        background-color: #ff9e04;
        color: #fff;
        text-decoration: none;

    }

    .buttons-filter button .nav-link{

        padding: 0;

        color: #fff;

    }

    .buttons-filter {

        display: flex; 

        justify-content: space-between;

        margin-left: 10px;

        padding: 10px;

        background-color: #fff;

        flex-direction: column;

        border: 1px solid rgba(0, 0, 0, 0.125);

        border-radius: 0.25rem;

    }


    .row.bg-info.rounded {

        justify-content: center;

        text-align: center;

        border: 0.5px solid #ffbc6859;

        padding: 10px;

        background-color: #e096202b !important;

    }

    .titre_read_course

    {

        margin-top: 0px !important;

        padding-right: 0px !important;

        font-size: 1rem !important;

    }

    .container-fluid {

        padding-left: 0px !important;

        padding-right: 0px !important;

        overflow: hidden;

    }

    .container-fluid > .row

    {

        flex-wrap: nowrap;

        margin-right: 0px;

        margin-left: 0px;

        display: block;

    }

    .mm-2{

        display: flex;

        flex-direction: column;

    }

    .offset-md-2

    {

        width: calc(100vw - 285px);

        padding-right: 20px;

    }

    .row.bg-info.rounded + .row.mt-2

    {

        flex-wrap: nowrap;

        flex-direction: row-reverse;

    }

    @media only screen and (max-width: 768px) {

        .row.bg-info.rounded, .row.mt-2 {

            width: calc(100vw - 20px);

        }

        .buttons-filter {

            flex-direction: column;

            margin-left: 0px;

            margin-bottom: 10px;

        }

        .mm-2 {

            margin-bottom: 10px;

            display: grid;

            grid-template-columns: 50% 50%;


        }

        .buttons-filter + .col-sm-12.card.ombre

        {

            padding-left: 0px;

            padding-right: 0px;

        }

        form button 

        {

            width: 100%;

        }

        .card-body

        {

            padding: 0px !important;

        }

        .row.bg-info.rounded + .row.mt-2

        {

            flex-direction: column;

        }

        .col-md-2 {

            max-width: 220px;

        }

        .offset-md-2 {

            flex: 0 0 75%;

        }

    }

    @media (min-width: 768px) {

        .col-md-2 {

            max-width: 280px;

        }

        .offset-md-2 {

            margin-left: 280px;

            flex: 0 0 75%;

        }

    }


    /* Secure PDF Viewer Overlay Styles */
    .iframe-container, .modal-iframe-container {
        position: relative;
        overflow: hidden;
    }
    .pdf-secure-overlay {
        position: absolute;
        top: 0;
        right: 0;
        width: 80px;
        height: 80px;
        background-color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10;
        border-bottom-left-radius: 12px;
        box-shadow: -2px 2px 10px rgba(0, 0, 0, 0.05);
        pointer-events: auto;
        border-left: 1px solid rgba(0, 0, 0, 0.05);
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }
    .modal-overlay {
        width: 140px;
        height: 48px;
        border-bottom-left-radius: 8px;
    }
    .secure-overlay-logo {
        height: 32px;
        width: auto;
        object-fit: contain;
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.02));
    }

    #preview_version .lesson-preview-dialog {
        width: min(960px, calc(100vw - 32px));
        max-width: 960px;
    }

    #preview_version .lesson-preview-modal {
        border: 0;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 24px 70px rgba(0, 0, 0, 0.28);
    }

    #preview_version .lesson-preview-header {
        align-items: center;
        background: #ffffff;
        border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        color: #2d2d2d;
        display: flex;
        gap: 16px;
        justify-content: space-between;
        padding: 14px 18px;
    }

    .lesson-preview-kicker {
        color: #e09620;
        display: block;
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: 0;
        line-height: 1;
        margin-bottom: 5px;
        text-transform: uppercase;
    }

    #preview_version .lesson-preview-title {
        font-size: 1.08rem;
        font-weight: 700;
        line-height: 1.3;
        margin: 0;
    }

    .lesson-preview-actions {
        align-items: center;
        display: flex;
        flex: 0 0 auto;
        gap: 8px;
    }

    .lesson-preview-icon-btn {
        align-items: center;
        background: #f5f5f5;
        border: 1px solid rgba(0, 0, 0, 0.08);
        border-radius: 8px;
        color: #333333;
        cursor: pointer;
        display: inline-flex;
        font-size: 1rem;
        height: 36px;
        justify-content: center;
        line-height: 1;
        padding: 0;
        transition: background-color .2s ease, border-color .2s ease, color .2s ease;
        width: 36px;
    }

    .lesson-preview-icon-btn:hover,
    .lesson-preview-icon-btn:focus {
        background: #e09620;
        border-color: #e09620;
        color: #ffffff;
        outline: none;
    }

    #preview_version .lesson-preview-body {
        background: #ffffff;
    }

    .lesson-preview-stage {
        aspect-ratio: 16 / 9;
        background: #050505;
        max-height: calc(100vh - 190px);
        min-height: 260px;
        overflow: hidden;
        position: relative;
        width: 100%;
    }

    .lesson-preview-frame {
        height: 100%;
        inset: 0;
        position: absolute;
        width: 100%;
    }

    .lesson-video-player,
    .lesson-audio-player {
        background: #050505;
        inset: 0;
        position: absolute;
    }

    .lesson-video-player {
        height: 100%;
        object-fit: contain;
        width: 100%;
    }

    .lesson-audio-player {
        background: transparent;
        height: 54px;
        left: 24px;
        right: 24px;
        top: 50%;
        transform: translateY(-50%);
        width: calc(100% - 48px);
    }

    .lesson-preview-body.is-video .lesson-preview-frame,
    .lesson-preview-body.is-audio .lesson-preview-frame,
    .lesson-preview-body:not(.is-video) .lesson-video-player,
    .lesson-preview-body:not(.is-audio) .lesson-audio-player,
    .lesson-preview-body.is-audio.is-audio-fallback .lesson-audio-player,
    .lesson-preview-body.is-video.is-video-fallback .lesson-video-player {
        display: none;
    }

    .lesson-preview-body.is-video.is-video-fallback .lesson-preview-frame,
    .lesson-preview-body.is-audio.is-audio-fallback .lesson-preview-frame {
        display: block;
    }

    .lesson-preview-help {
        background: #ffffff;
        border-top: 1px solid rgba(0, 0, 0, 0.06);
        color: #555555;
        font-size: .92rem;
        line-height: 1.45;
        margin: 0;
        padding: 12px 18px;
    }

    #preview_version .lesson-preview-footer {
        background: #ffffff;
        border-top: 1px solid rgba(0, 0, 0, 0.06);
        padding: 12px 18px;
    }

    .lesson-preview-close-btn {
        border-radius: 24px;
        font-size: .88rem;
        padding: 8px 18px;
    }

    .lesson-preview-body.is-video .modal-overlay,
    .lesson-preview-body.is-audio .modal-overlay {
        display: none;
    }

    .lesson-preview-body.is-video .lesson-preview-stage,
    .lesson-preview-body.is-audio .lesson-preview-stage {
        min-height: 280px;
    }

    #preview_version .modal-overlay {
        height: 42px;
        width: 86px;
        z-index: 3;
    }

    #preview_version .modal-overlay .secure-overlay-logo {
        height: 24px;
    }

    body.lesson-pip-active {
        overflow: auto !important;
        padding-right: 0 !important;
    }

    body.lesson-pip-active .modal-backdrop {
        display: none !important;
    }

    #preview_version.lesson-pip-mode {
        background: transparent;
        pointer-events: none;
    }

    #preview_version.lesson-pip-mode .lesson-preview-dialog {
        bottom: 16px;
        left: auto;
        margin: 0;
        max-width: calc(100vw - 24px);
        pointer-events: auto;
        position: fixed;
        right: 16px;
        top: auto;
        transform: none !important;
        width: min(420px, calc(100vw - 24px));
    }

    #preview_version.lesson-pip-mode .lesson-preview-modal {
        border-radius: 8px;
        box-shadow: 0 16px 45px rgba(0, 0, 0, 0.34);
    }

    #preview_version.lesson-pip-mode .lesson-preview-header {
        background: #2f2f2f;
        border-bottom: 0;
        color: #ffffff;
        padding: 8px 10px;
    }

    #preview_version.lesson-pip-mode .lesson-preview-kicker,
    #preview_version.lesson-pip-mode .lesson-preview-help,
    #preview_version.lesson-pip-mode .lesson-preview-footer {
        display: none;
    }

    #preview_version.lesson-pip-mode .lesson-preview-title {
        color: #ffffff;
        font-size: .86rem;
        max-width: 260px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    #preview_version.lesson-pip-mode .lesson-preview-icon-btn {
        background: rgba(255, 255, 255, 0.12);
        border-color: rgba(255, 255, 255, 0.16);
        color: #ffffff;
        height: 30px;
        width: 30px;
    }

    #preview_version.lesson-pip-mode .lesson-preview-stage {
        max-height: none;
        min-height: 0;
    }

    @media only screen and (max-width: 768px) {
        #preview_version .lesson-preview-dialog {
            margin: .5rem auto;
            width: calc(100vw - 16px);
        }

        #preview_version .lesson-preview-header {
            padding: 12px;
        }

        #preview_version .lesson-preview-title {
            font-size: .96rem;
        }

        .lesson-preview-stage {
            min-height: 210px;
            max-height: calc(100vh - 175px);
        }

        .lesson-preview-help {
            font-size: .84rem;
            padding: 10px 12px;
        }

        #preview_version.lesson-pip-mode .lesson-preview-dialog {
            bottom: 10px;
            right: 10px;
            width: calc(100vw - 20px);
        }
    }

    /* ================================================================
       ULiF – Lecteur de cours · Améliorations charte v2
       Palette : #E09620 (or) · #333333 (sombre) · #53893d (vert)
       ================================================================ */

    /* Bandeau module */
    .row.bg-info.rounded {
        border: none !important;
        background: linear-gradient(135deg, rgba(224,150,32,.10), rgba(224,150,32,.03)) !important;
        border-left: 4px solid #E09620 !important;
        border-radius: 8px !important;
        padding: 10px 16px;
    }

    .titre_read_course {
        font-weight: 700;
        color: #1a1a1a;
        letter-spacing: .15px;
    }

    /* Barre d'outils latérale */
    .buttons-filter {
        margin-left: 10px;
        padding: 12px 8px;
        background: #fff;
        border: 1px solid rgba(0,0,0,.07);
        border-radius: 10px;
        box-shadow: 0 2px 14px rgba(0,0,0,.07);
        display: flex;
        flex-direction: column;
        gap: 5px;
        justify-content: space-between;
    }

    .buttons-filter button,
    .buttons-filter .lesson-format-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #f7f7f7;
        color: #444;
        border: 1px solid rgba(0,0,0,.09);
        padding: 9px 12px;
        border-radius: 8px;
        font-size: .78rem;
        font-weight: 600;
        cursor: pointer;
        transition: background .17s ease, color .17s ease, transform .17s ease, box-shadow .17s ease;
        text-decoration: none;
        width: 100%;
        margin: 0;
    }

    .buttons-filter button i,
    .buttons-filter .lesson-format-btn i {
        font-size: .95rem;
        opacity: .65;
        flex-shrink: 0;
        transition: opacity .17s ease;
    }

    .buttons-filter button:hover,
    .buttons-filter .lesson-format-btn:hover {
        background: #E09620;
        border-color: #E09620;
        color: #fff;
        text-decoration: none;
        transform: translateX(2px);
        box-shadow: 0 3px 10px rgba(224,150,32,.28);
    }

    .buttons-filter button:hover i,
    .buttons-filter .lesson-format-btn:hover i {
        opacity: 1;
    }

    /* Bouton retour — style distinct */
    .buttons-filter .lesson-format-btn-back {
        background: transparent;
        border-color: rgba(0,0,0,.09);
        color: #666;
    }

    .buttons-filter .lesson-format-btn-back:hover {
        background: #333333;
        border-color: #333333;
        color: #fff;
        transform: translateX(-2px);
        box-shadow: 0 3px 8px rgba(51,51,51,.2);
    }

    .buttons-filter button .nav-link {
        padding: 0;
        color: inherit;
        font-size: inherit;
        font-weight: inherit;
        display: contents;
    }

    /* Grille des boutons de format */
    .mm-2 {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    /* Bouton J'ai terminé */
    .ended_button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background: linear-gradient(135deg, #47890E, #5aa010);
        color: #fff;
        border: none;
        padding: 10px 12px;
        border-radius: 8px;
        font-size: .78rem;
        font-weight: 700;
        cursor: pointer;
        width: 100%;
        transition: all .18s ease;
        margin-top: 4px;
        letter-spacing: .25px;
    }

    .ended_button:hover {
        background: linear-gradient(135deg, #3c7a0a, #47890E);
        box-shadow: 0 4px 14px rgba(71,137,14,.32);
        transform: translateY(-1px);
        color: #fff;
    }

    /* Overlay sécurité */
    .pdf-secure-overlay {
        backdrop-filter: blur(6px);
        border-bottom-left-radius: 10px;
        width: 72px;
        height: 72px;
    }

    /* Modal prévisualisation */
    #preview_version .lesson-preview-modal {
        border-radius: 12px;
        box-shadow: 0 28px 80px rgba(0,0,0,.3);
    }

    .lesson-preview-kicker {
        font-weight: 800;
        letter-spacing: .08em;
    }

    /* Scène AUDIO : fond chaleureux + décoration */
    .lesson-preview-body.is-audio .lesson-preview-stage {
        background: radial-gradient(ellipse at 50% 35%, #2c1e08 0%, #1a1208 55%, #0e0c06 100%);
        min-height: 200px;
    }

    /* Anneau pulsant */
    .lesson-preview-body.is-audio:not(.is-audio-fallback) .lesson-preview-stage::before {
        content: '';
        position: absolute;
        top: calc(50% - 34px);
        left: 50%;
        transform: translate(-50%, -50%);
        width: 80px;
        height: 80px;
        border-radius: 50%;
        border: 2px solid rgba(224,150,32,.4);
        animation: ulif-audio-ring 2.2s ease-in-out infinite;
        pointer-events: none;
        z-index: 0;
    }

    @keyframes ulif-audio-ring {
        0%,100% { width: 72px;  height: 72px;  opacity: .6; }
        50%      { width: 130px; height: 130px; opacity: .08; }
    }

    /* Icône musicale au centre */
    .lesson-preview-body.is-audio:not(.is-audio-fallback) .lesson-preview-stage::after {
        content: '\f001';
        font-family: 'FontAwesome';
        position: absolute;
        top: calc(50% - 40px);
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 1.6rem;
        color: #E09620;
        opacity: .55;
        pointer-events: none;
        z-index: 1;
    }

    /* Lecteur audio positionné en bas de scène */
    .lesson-audio-player {
        top: auto;
        bottom: 14px;
        transform: none;
        z-index: 5;
    }

    /* Cacher décorations en mode fallback */
    .lesson-preview-body.is-audio.is-audio-fallback .lesson-preview-stage::before,
    .lesson-preview-body.is-audio.is-audio-fallback .lesson-preview-stage::after {
        display: none;
    }

    /* Icône PiP active */
    #preview_version.lesson-pip-mode .lesson-preview-icon-btn:hover {
        background: #E09620;
        border-color: #E09620;
    }

    /* Fullscreen uses native Fullscreen API */

    /* Responsive mobile */
    @media only screen and (max-width: 768px) {
        .mm-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px;
            margin-bottom: 10px;
        }
        .buttons-filter button,
        .buttons-filter .lesson-format-btn {
            font-size: clamp(0.7rem, 3vw, 0.9rem);
            padding: 10px 6px;
        }
        .ended_button {
            font-size: clamp(0.7rem, 3vw, 0.9rem);
            padding: 12px 6px;
        }
        /* Suppress overlay clicks on mobile (Drive pop-out too small to matter) */
        .pdf-secure-overlay {
            pointer-events: none !important;
        }


    }


    /* css epub  */
        .lesson-epub-viewer {
    background: #fff;
    height: 100%;
    inset: 0;
    overflow: auto;
    position: absolute;
    width: 100%;
}

.lesson-preview-body:not(.is-epub) .lesson-epub-viewer {
    display: none;
}

.lesson-preview-body.is-epub .lesson-preview-frame,
.lesson-preview-body.is-epub .lesson-video-player,
.lesson-preview-body.is-epub .lesson-audio-player {
    display: none;
}

/* EPUB via Drive → affiche l'iframe, cache le viewer epub */
.lesson-preview-body.is-epub.is-epub-drive .lesson-epub-viewer {
    display: none !important;
}

.lesson-preview-body.is-epub.is-epub-drive .lesson-preview-frame {
    display: block !important;
}

/* EPUB stage : fond blanc pour la lecture */
.lesson-preview-body.is-epub .lesson-preview-stage {
    background: #ffffff;
    aspect-ratio: unset;
    min-height: 500px;
    max-height: calc(100vh - 190px);
}

/* Cacher l'overlay logo sur l'epub */
.lesson-preview-body.is-epub .modal-overlay {
    display: none;
}


</style>


<script>






    //    code JS pour initialiser le lien du iframe principal






    var pdfPrincipal = document.getElementById('if_principal');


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






    pdfPrincipal.src=lienPrincipal;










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

    function reset_lesson_players()
    {
        var versionFrame = document.getElementById('content_version');
        var videoPlayer = document.getElementById('lesson_video_player');
        var audioPlayer = document.getElementById('lesson_audio_player');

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

        close_lesson_epub(); // ← AJOUTE CETTE LIGNE
    }

    function prepare_lesson_video(lien)
    {
        var previewBody = document.querySelector('#preview_version .lesson-preview-body');
        var videoPlayer = document.getElementById('lesson_video_player');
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

    function prepare_lesson_audio(lien)
    {
        var previewBody = document.querySelector('#preview_version .lesson-preview-body');
        var audioPlayer = document.getElementById('lesson_audio_player');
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

    function set_lesson_preview_mode(type)
    {
        var previewModal = document.getElementById('preview_version');
        var previewBody = document.querySelector('#preview_version .lesson-preview-body');

        if(!previewModal || !previewBody)
            return;

        previewBody.classList.remove('is-pdf', 'is-pptx', 'is-video', 'is-audio', 'is-document', 'is-epub', 'is-video-fallback', 'is-audio-fallback');
        previewBody.classList.add('is-' + type);
        previewModal.setAttribute('data-media-type', type);
    }

    var lessonPipDrag = { active: false, startX: 0, startY: 0, origLeft: 0, origTop: 0 };

    function toggle_lesson_pip()
    {
        var previewModal = document.getElementById('preview_version');

        if(!previewModal)
            return;

        if(previewModal.classList.contains('lesson-pip-mode'))
        {
            close_lesson_pip();
        }else
        {
            open_lesson_pip();
        }
    }

    function open_lesson_pip()
    {
        var previewModal = document.getElementById('preview_version');
        var pipButton = document.getElementById('lesson_pip_btn');

        if(!previewModal)
            return;

        previewModal.classList.add('lesson-pip-mode');
        document.body.classList.add('lesson-pip-active');
        close_lesson_fullscreen();

        if(pipButton)
        {
            pipButton.setAttribute('title', 'Quitter le mode flottant');
            pipButton.setAttribute('aria-label', 'Quitter le mode picture in picture');
            pipButton.innerHTML = '<i class="fa fa-compress" aria-hidden="true"></i>';
        }
    }

    function close_lesson_pip(resetButton)
    {
        var previewModal = document.getElementById('preview_version');
        var pipButton = document.getElementById('lesson_pip_btn');

        if(previewModal)
            previewModal.classList.remove('lesson-pip-mode');

        document.body.classList.remove('lesson-pip-active');

        if(pipButton && resetButton !== false)
        {
            pipButton.setAttribute('title', 'Mode flottant');
            pipButton.setAttribute('aria-label', 'Mode picture in picture');
            pipButton.innerHTML = '<i class="fa fa-clone" aria-hidden="true"></i>';
        }
    }

    function initLessonPipDrag()
    {
        var header = document.querySelector('#preview_version.lesson-pip-mode .lesson-preview-header');
        var dialog = document.querySelector('#preview_version.lesson-pip-mode .lesson-preview-dialog');
        if(!header || !dialog) return;

        header.style.cursor = 'grab';

        var onStart = function(e)
        {
            var touch = e.touches ? e.touches[0] : e;
            lessonPipDrag.active = true;
            lessonPipDrag.startX = touch.clientX;
            lessonPipDrag.startY = touch.clientY;
            lessonPipDrag.origLeft = dialog.offsetLeft;
            lessonPipDrag.origTop = dialog.offsetTop;
            header.style.cursor = 'grabbing';
            if(e.preventDefault) e.preventDefault();
        };

        var onMove = function(e)
        {
            if(!lessonPipDrag.active) return;
            var touch = e.touches ? e.touches[0] : e;
            var dx = touch.clientX - lessonPipDrag.startX;
            var dy = touch.clientY - lessonPipDrag.startY;
            dialog.style.left = (lessonPipDrag.origLeft + dx) + 'px';
            dialog.style.top = (lessonPipDrag.origTop + dy) + 'px';
            dialog.style.right = 'auto';
            dialog.style.bottom = 'auto';
            dialog.style.margin = '0';
            if(e.preventDefault) e.preventDefault();
        };

        var onEnd = function()
        {
            lessonPipDrag.active = false;
            header.style.cursor = 'grab';
        };

        header.addEventListener('mousedown', onStart);
        document.addEventListener('mousemove', onMove);
        document.addEventListener('mouseup', onEnd);
        header.addEventListener('touchstart', onStart, { passive: false });
        document.addEventListener('touchmove', onMove, { passive: false });
        document.addEventListener('touchend', onEnd);
    }

    document.addEventListener('click', function(e)
    {
        if(e.target.closest('#preview_version.lesson-pip-mode .lesson-preview-header'))
        {
            initLessonPipDrag();
        }
    });

    var lessonFullscreenActive = false;
    var lessonFsHideTimer = null;

    function toggle_lesson_fullscreen()
    {
        if(lessonFullscreenActive)
            close_lesson_fullscreen();
        else
            open_lesson_fullscreen();
    }

    function open_lesson_fullscreen()
    {
        var video = document.getElementById('lesson_video_player');
        var audio = document.getElementById('lesson_audio_player');
        var media = null;

        close_lesson_pip();

        if(video && video.src && video.style.display !== 'none')
            media = video;
        else if(audio && audio.src && audio.style.display !== 'none')
            media = audio;

        if(!media) return;

        lessonFullscreenActive = true;
        document.getElementById('lesson_fs_btn').innerHTML = '<i class="fa fa-compress" aria-hidden="true"></i>';

        var el = media;
        if(el.requestFullscreen)
            el.requestFullscreen();
        else if(el.webkitRequestFullscreen)
            el.webkitRequestFullscreen();
        else if(el.mozRequestFullScreen)
            el.mozRequestFullScreen();
        else if(el.msRequestFullscreen)
            el.msRequestFullscreen();

        try {
            if(screen.orientation && screen.orientation.lock)
                screen.orientation.lock('landscape').catch(function(){});
        }catch(e){}
    }

    function close_lesson_fullscreen()
    {
        lessonFullscreenActive = false;
        document.getElementById('lesson_fs_btn').innerHTML = '<i class="fa fa-expand" aria-hidden="true"></i>';

        if(document.exitFullscreen)
            document.exitFullscreen();
        else if(document.webkitExitFullscreen)
            document.webkitExitFullscreen();
        else if(document.mozCancelFullScreen)
            document.mozCancelFullScreen();
        else if(document.msExitFullscreen)
            document.msExitFullscreen();

        try {
            if(screen.orientation && screen.orientation.unlock)
                screen.orientation.unlock();
        }catch(e){}
    }

    document.addEventListener('fullscreenchange', function(){
        if(!document.fullscreenElement && !document.webkitFullscreenElement && !document.mozFullScreenElement && !document.msFullscreenElement)
        {
            if(lessonFullscreenActive)
            {
                lessonFullscreenActive = false;
                document.getElementById('lesson_fs_btn').innerHTML = '<i class="fa fa-expand" aria-hidden="true"></i>';
            }
        }
    });

    document.addEventListener('webkitfullscreenchange', function(){
        if(!document.webkitFullscreenElement && lessonFullscreenActive)
        {
            lessonFullscreenActive = false;
            document.getElementById('lesson_fs_btn').innerHTML = '<i class="fa fa-expand" aria-hidden="true"></i>';
        }
    });

    function load_version(lien, type)


    {
        type = type || 'document';
        lien = clean_lesson_url(lien);

        set_lesson_preview_mode(type);
        close_lesson_pip();
        reset_lesson_players();

        if(!lien)
            return;

        var version_u = document.getElementById('content_version');

        if(type === 'video')
        {
            prepare_lesson_video(lien);
        }else if(type === 'audio')
        {
           prepare_lesson_audio(lien);
    }else if(type === 'epub')          // ← AJOUTE CE BLOC
    {
        prepare_lesson_epub(lien);
    }else if(version_u)
    {
        version_u.src = get_document_preview_url(lien, type);
    }

        return;


        type = type || 'document';

        lien = normalize_drive_preview_url(lien);

        set_lesson_preview_mode(type);

        close_lesson_pip();


        console.log(lien);


        // lien = 'https://drive.google.com/file/d/1rAZCLvQvQBIcWNpwyDJxyG3-0dHt4_9J/view?usp=sharing';






        var drive = -1;


        drive = lien.search('drive.google.com/file/');


        if(drive >=0 && lien.search('/preview') < 0)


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


/*            //    Il s'agit d'un lien normal ou PPTX


            var drivepptx = -1;


            drivepptx = lien.search('docs.google.com/presentation/');






            if(drivepptx >= 0)


            {


                lien = lien.replaceAll('/edit?usp=sharing', ' ');


                var debut = lien.split(" ");






                lien = 'https://view.officeapps.live.com/op/view.aspx?src='+debut[0];


                console.log('lien : '+lien);


            }*/


        }










        version_u = document.getElementById('content_version');


        var videoPlayer = document.getElementById('lesson_video_player');

        if(videoPlayer)
        {
            videoPlayer.pause();
            videoPlayer.onerror = null;
            videoPlayer.removeAttribute('src');
            videoPlayer.load();
        }

        if(type === 'video')
        {
            prepare_lesson_video(lien, lien);
        }else
        {
            version_u.src=lien;
        }


        // alert ('ok');


    }






    function close_version()


    {
        close_lesson_pip();
        reset_lesson_players();
        return;


        version_u = document.getElementById('content_version');


        close_lesson_pip();


        var videoPlayer = document.getElementById('lesson_video_player');

        if(videoPlayer)
        {
            videoPlayer.pause();
            videoPlayer.onerror = null;
            videoPlayer.removeAttribute('src');
            videoPlayer.load();
        }


        version_u.src='';


    }

    if(window.jQuery)
    {
        $('#preview_version').on('hidden.bs.modal', function () {
            close_version();
        });
    }




// code js pour lecture de fichier epub 
var currentEpubBook = null;
var currentEpubRendition = null;


function prepare_lesson_epub(lien)
{
    var viewerDiv = document.getElementById('lesson_epub_viewer');
    var previewBody = document.querySelector('#preview_version .lesson-preview-body');

    if(!viewerDiv || !lien) return;

    // Afficher le spinner
    viewerDiv.style.display = '';
    viewerDiv.innerHTML =
        '<p style="color:#aaa;text-align:center;padding:40px;">' +
        '<i class="fa fa-spinner fa-spin" style="font-size:2rem;color:#e09620;"></i>' +
        '<br><br>Chargement du livre...</p>';

    fetch(lien, { credentials: 'same-origin' })
    .then(function(response) {
        if(!response.ok) throw new Error('Erreur HTTP ' + response.status);
        return response.arrayBuffer();
    })
    .then(function(buffer) {
        // Vérifier que c'est bien un fichier EPUB/ZIP (commence par PK)
        var bytes = new Uint8Array(buffer.slice(0, 2));
        if(bytes[0] !== 0x50 || bytes[1] !== 0x4B)
            throw new Error('Format de fichier invalide');

        viewerDiv.innerHTML = '';

        currentEpubBook = ePub(buffer);
        currentEpubRendition = currentEpubBook.renderTo(viewerDiv, {
            width:  "100%",
            height: "100%",
            flow:   "scrolled-doc"
        });

        currentEpubRendition.display();
    })
    .catch(function(err) {
        viewerDiv.innerHTML =
            '<div style="padding:30px;text-align:center;color:#555;">' +
            '<i class="fa fa-exclamation-triangle" style="font-size:2rem;color:#e09620;"></i>' +
            '<p style="margin-top:16px;">Impossible de charger le livre.</p>' +
            '<small style="color:#aaa;">' + err.message + '</small>' +
            '</div>';
        console.error('EPUB error:', err);
    });
}




function close_lesson_epub()
{
    var viewerDiv = document.getElementById('lesson_epub_viewer');
    var previewBody = document.querySelector('#preview_version .lesson-preview-body');

    if(currentEpubRendition)
    {
        try { currentEpubRendition.destroy(); } catch(e) {}
        currentEpubRendition = null;
    }
    currentEpubBook = null;

    if(viewerDiv)
    {
        viewerDiv.innerHTML = '';
        viewerDiv.style.display = '';
    }

    if(previewBody)
        previewBody.classList.remove('is-epub-drive');
}










</script>


