<style>
    .menu_principal
    {
        margin-bottom: 110px;
    }

    @media only screen and (max-width: 600px) {
        .titre_read_course, .titre_user, .titre_resume, .titre_form, .titre_user_space, .titre_select,.btn_join_us, .titre_section, .description_cat_pop, .btn_consult_courses,
        .titre_section_colore, .titre_temoignage, .d_work, .titre_citation, .description_citation, .titre_section_shop, .btn_achat, .btn_add, .btn_enrol
        {
            font-size: medium;
        }

        .titre_cours, .auteur
        {
            font-size: small;
        }

        .titre_section_principal
        {
            font-size: large;
        }

        .trait_long
        {
            width: 20%;
            margin-left: 40%;
        }

        .number_works
        {
            border-radius: 50%;
            width: 40px;
            height: 40px;
            color: #fff;
            font-size: large;
            text-align: center;
            font-weight: bold;
            float: left;
            background-color: #E09620;
            padding-top: 1%;
        }

        .menu_principal
        {
            margin-bottom: 90px;
        }

        .etiquette_cours
        {
            font-size: xx-small;
        }

        .img_about
        {
            margin-top: 1em;
        }

        .img_about_3
        {
            margin-top: 1em;
        }

        .img_about_3s
        {
            margin-top: 1em;
            margin-bottom: 0px;
        }

    }

    .btn_follow
    {
        background-color: #333333;
        border-radius: 15px;
        color: white;
        font-weight: 500;
        width: auto;
        text-transform: uppercase;
        font-size: x-small;
    }

    .btn_follow:hover
    {
        color: white;
        transform: scale(1.05);
        -moz-transform: scale(1.05);
        -webkit-transform: scale(1.05);
        -ms-transform: scale(1.05);
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.16), 0 3px 6px rgba(0, 0, 0, 0.23);
    }

    .eye_mdp
    {
        float: right;
        margin-top: -30px;
        margin-right: 5px;
    }

</style>
<div class="">
    <script src="<?= import_url('js/jquery-3.3.1.slim.min.js'); ?>"></script>
    <script src="<?= import_url('js/popper.min.js'); ?>"></script>
    <script src="<?= import_url('js/bootstrap.min.js'); ?>"></script>
    <script src="<?= import_url('slick/slick.min.js'); ?>"></script>
    <script src="<?= import_url('js/ulif.js'); ?>"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        AOS.init();
    </script>

    <script>
        $(document).ready(function() {
            $("#show_hide_password a").on('click', function(event) {
                event.preventDefault();
                if($('#show_hide_password input').attr("type") == "text"){
                    $('#show_hide_password input').attr('type', 'password');
                    $('#show_hide_password i').addClass( "fa-eye-slash" );
                    $('#show_hide_password i').removeClass( "fa-eye" );
                }else if($('#show_hide_password input').attr("type") == "password"){
                    $('#show_hide_password input').attr('type', 'text');
                    $('#show_hide_password i').removeClass( "fa-eye-slash" );
                    $('#show_hide_password i').addClass( "fa-eye" );
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', e => {
            $('#input-datalist').autocomplete()
        }, false);
    </script>

</div>

<!-- PWA : Chargement du script d'installation -->
<script>
window.ulifBaseUrl = '<?=base_url();?>';
</script>
<?php
$current_uri = uri_string();
$is_target_page = (
    $current_uri === '' ||
    $current_uri === 'fr' ||
    $current_uri === 'en' ||
    strpos($current_uri, 'connexion') !== false ||
    strpos($current_uri, 'inscription') !== false ||
    strpos($current_uri, 'dashboard') !== false
);
$should_show_pwa = ($is_target_page || isset($_SESSION['message']));
?>
<?php if ($should_show_pwa): ?>
<script src="<?= import_url('js/pwa.js'); ?>"></script>
<?php endif; ?>

</body>
</html>