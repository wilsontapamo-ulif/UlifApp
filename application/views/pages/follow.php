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

                        <button title="Retourner en arrière"><?=anchor('u/courses', '<i class="fa fa-arrow-left"></i> '.t(''), ['class'=> "nav-link"])?></button>

                        <button type="button" <?="onclick=load_version('$lesson->t_pdf', 'pdf')"?> data-toggle="modal" data-target="<?= '#preview_version' ?>" href="#"><i class="fa fa-file-pdf-o" aria-hidden="true"></i> PDF</button>

                        <button target="_blank" href="<?=$module->t_ebook?>"><i class="fa fa-book" aria-hidden="true"></i> EPUB</button>               

                        <button type="button" <?="onclick=load_version('$lesson->t_pptx', 'pptx')"?> data-toggle="modal" data-target="<?= '#preview_version' ?>" href="#"><i class="fa fa-file-powerpoint-o" aria-hidden="true"></i> PPTX</button>

                        <button type="button" <?="onclick=load_version('$lesson->t_video', 'video')"?> data-toggle="modal" data-target="<?= '#preview_version' ?>" href="#"><i class="fa fa-file-video-o" aria-hidden="true"></i> VIDEO</button>

                        <button type="button" <?="onclick=load_version('$lesson->t_audio', 'audio')"?> data-toggle="modal" data-target="<?= '#preview_version' ?>" href="#"><i class="fa fa-file-audio-o" aria-hidden="true"></i> AUDIO</button>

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

<style>

    .buttons-filter button {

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

    .buttons-filter button:hover{

        background-color: #ff9e04;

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

    .lesson-video-player {
        background: #050505;
        height: 100%;
        inset: 0;
        object-fit: contain;
        position: absolute;
        width: 100%;
    }

    .lesson-preview-body.is-video .lesson-preview-frame,
    .lesson-preview-body:not(.is-video) .lesson-video-player,
    .lesson-preview-body.is-video.is-video-fallback .lesson-video-player {
        display: none;
    }

    .lesson-preview-body.is-video.is-video-fallback .lesson-preview-frame {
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

    .lesson-preview-body.is-video .lesson-preview-stage {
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







    function normalize_drive_preview_url(lien)
    {
        var drive = lien.search('drive.google.com/file/');

        if(drive >=0 && lien.search('/preview') < 0)
        {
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
        }

        return lien;
    }

    function get_drive_file_id(lien)
    {
        var match = lien.match(/\/file\/d\/([^\/]+)/);

        if(match && match[1])
            return match[1];

        match = lien.match(/[?&]id=([^&]+)/);

        if(match && match[1])
            return match[1];

        return '';
    }

    function get_video_source_url(lien)
    {
        var driveId = get_drive_file_id(lien);

        if(driveId !== '')
            return 'https://drive.google.com/uc?export=download&id=' + driveId;

        return lien;
    }

    function prepare_lesson_video(lien, fallbackLien)
    {
        var previewBody = document.querySelector('#preview_version .lesson-preview-body');
        var videoPlayer = document.getElementById('lesson_video_player');
        var versionFrame = document.getElementById('content_version');

        if(!previewBody || !videoPlayer || !versionFrame)
            return;

        previewBody.classList.remove('is-video-fallback');
        versionFrame.src = '';
        videoPlayer.onerror = function() {
            previewBody.classList.add('is-video-fallback');
            videoPlayer.onerror = null;
            videoPlayer.removeAttribute('src');
            videoPlayer.load();
            versionFrame.src = fallbackLien;
        };
        videoPlayer.src = get_video_source_url(lien);
        videoPlayer.load();
    }

    function set_lesson_preview_mode(type)
    {
        var previewModal = document.getElementById('preview_version');
        var previewBody = document.querySelector('#preview_version .lesson-preview-body');

        if(!previewModal || !previewBody)
            return;

        previewBody.classList.remove('is-pdf', 'is-pptx', 'is-video', 'is-audio', 'is-document', 'is-video-fallback');
        previewBody.classList.add('is-' + type);
        previewModal.setAttribute('data-media-type', type);
    }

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

    function load_version(lien, type)



    {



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















</script>
