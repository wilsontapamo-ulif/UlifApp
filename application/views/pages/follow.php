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

                        <button <?="onclick=load_version('$lesson->t_pdf')"?> data-toggle="modal" data-target="<?= '#preview_version' ?>" href="#"><i class="fa fa-file-pdf-o" aria-hidden="true"></i> PDF</button>

                        <button target="_blank" href="<?=$module->t_ebook?>"><i class="fa fa-book" aria-hidden="true"></i> EPUB</button>               

                        <button <?="onclick=load_version('$lesson->t_pptx')"?> data-toggle="modal" data-target="<?= '#preview_version' ?>" href="#"><i class="fa fa-file-powerpoint-o" aria-hidden="true"></i> PPTX</button>

                        <button <?="onclick=load_version('$lesson->t_video')"?> data-toggle="modal" data-target="<?= '#preview_version' ?>" href="#"><i class="fa fa-file-video-o" aria-hidden="true"></i> VIDEO</button>

                        <button <?="onclick=load_version('$lesson->t_audio')"?> data-toggle="modal" data-target="<?= '#preview_version' ?>" href="#"><i class="fa fa-file-audio-o" aria-hidden="true"></i> AUDIO</button>   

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



                <div class="modal-dialog modal-dialog-centered" role="document">



                    <div class="modal-content">



                        <div class="modal-header">



                            <h5 class="modal-title" id="exampleModalLongTitle"><?= (strlen($lesson->titre) <= 50)?$lesson->titre:substr($lesson->titre, 0, 50).'...' ?></h5>



                            <button onclick="close_version()" type="button" class="close" data-dismiss="modal" aria-label="Close">



                                <span aria-hidden="true">&times;</span>



                            </button>



                        </div>



                        <div class="modal-body p-0 position-relative modal-iframe-container">
                            
                            <!-- Overlay for secure pdf inside modal -->
                            <div class="pdf-secure-overlay modal-overlay">
                                <img src="<?=base_url().'importations/assets/img/logo.png'?>" class="secure-overlay-logo" alt="ULiF Secure">
                            </div>



                            <iframe id="content_version" src="" class="w-100" height="380" allow="autoplay" style="border: none;"></iframe>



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
        width: 180px;
        height: 54px;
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







    function load_version(lien)



    {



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



        version_u.src=lien;



        // alert ('ok');



    }







    function close_version()



    {



        version_u = document.getElementById('content_version');



        version_u.src='';



    }















</script>