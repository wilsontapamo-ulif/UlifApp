<div class="menu_droite d-none d-md-block col-sm-12 col-md-2"
    style="position: fixed; overflow-y: scroll; top: 0; bottom: 0;">

    <div class="mx-auto">

        <br>

        <h5 class="text-white text-center text-uppercase titre_read_course">

            <?=t("course_content")?>

        </h5>

        <hr>

    </div>

    <div id="menu_user">



        <?php $j=0; $i = isset($position)? $position: 1; foreach ($lessons as $lesson):?>

        <li class="nav-item <?=($i == $lesson->position)?'active':''?>">

            <a class="nav-link"
                href="<?=base_url()."l/".$module->id_module.'/'.$lesson->position.'/1'?>"><?= (strlen($lesson->titre) <= 50)?$lesson->titre:substr($lesson->titre, 0, 50).'...' ?></a>

        </li>

        <?php endforeach;?>

    </div>




</div>



<div class="dropdown show d-sm-block d-md-none" style="position: relative">

    <a style="border-radius: 50%; height: 50px; width: 50px; position: fixed; top: 65%;"
        class="menu_droite btn btn-secondary" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown"
        aria-haspopup="true" aria-expanded="false">

        <span class="navbar-toggler-icon btn_menu" role="button"><i class="fa fa-bars" aria-hidden="true"
                style="margin-top: 8px;"></i></span>

    </a>



    <div class="dropdown-menu">

        <a href="#" class="dropdown-item text-uppercase titre_read_course">

            <?=t("course_content")?>

        </a>


        <button  class="btn btn_add"><?=anchor('u/courses', '<i class="fa fa-arrow-left"></i> '.t('return_to_userspace'), ['class'=> "dropdown-item"])?></button>


        <div class="dropdown-divider"></div>

        <?php $j=0; $i = isset($position)? $position: 1; foreach ($lessons as $lesson):?>

        <a class="dropdown-item"
            href="<?=base_url()."l/".$module->id_module.'/'.$lesson->position.'/1'?>"><?= (strlen($lesson->titre) <= 40)?$lesson->titre:substr($lesson->titre, 0, 40).'...' ?></a>

        <?php endforeach;?>

        <div class="dropdown-divider"></div>


    </div>

    <div class="fixed-bottom col-sm-1" style="width: 100px;">

        <a href="<?='https://wa.me/message/VW2KBTIZRXLXH1?text='.urlencode(t('msg'))?>">

            <img class="img-fluid img_about mt-0" src="<?=base_url().'importations/assets/img/whatsapp.png'?>"
                alt="Logo WhatsApp" style="width: 60px; height: 60px; margin-left: -20px;">

        </a>

    </div>

</div>