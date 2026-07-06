<div class="offset-md-2 col-sm-12 col-md-9">

    <!-- Page temporaire hub « + » : regroupe les options du menu desktop absentes du bottom nav. -->
    <div class="content_userspace w-100 h-100">

        <?php if($flash_message !=""):?>
        <div class="row">
            <div class="mt-3 text-center bg-success text-white col-sm-12 rounded shadow-sm p-1" style="font-size: medium;">
                <?=$flash_message?>
            </div>
        </div>
        <?php endif;?>

        <div class="row">
            <!-- Titre de la page hub (masqué sur mobile : le header mobile affiche déjà le sous-titre). -->
            <h5 class="col-sm-12 text-md-left text-center mt-0 ml-0 titre_user d-none d-md-block">
                <i class="fa fa-th-large text-gold mr-2"></i> <?=t('admin_menu_more_title')?>
            </h5>
        </div>

        <div class="row mt-2">
            <div class="col-sm-12">
                <!-- Partial modulaire : grille des options supplémentaires admin. -->
                <?php $this->load->view('templates/partials/ulif_admin_more_menu', array('admin_more_menu_profile' => 'admin')); ?>
            </div>
        </div>

    </div>

</div>
