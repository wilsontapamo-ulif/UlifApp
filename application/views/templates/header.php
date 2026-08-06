<!doctype html>

<?php

header('Content-type: text/html; charset=UTF-8');

$ulif_document_language = $this->config->item('language_abbr');
$ulif_document_language = in_array($ulif_document_language, array('fr', 'en'), true) ? $ulif_document_language : 'fr';

//header("Content-Security-Policy: script-src 'self' https://apis.google.com");

?>

<html lang="<?=htmlspecialchars($ulif_document_language, ENT_QUOTES, 'UTF-8')?>">

<head>

    <?php
    $ulif_meta_title = !empty($og_title) ? trim((string) $og_title) : 'ulif.app';
    $ulif_meta_description = !empty($og_description)
        ? trim((string) $og_description)
        : ($ulif_document_language === 'en'
            ? 'A financial education, personal growth and entrepreneurial development platform'
            : "Une plateforme d'éducation financière, de croissance personnelle et de développement entrepreneurial");
    $ulif_meta_image = !empty($og_image) ? trim((string) $og_image) : base_url() . 'importations/assets/img/logo2.png';
    $ulif_meta_url = !empty($og_url) ? trim((string) $og_url) : current_url();
    $ulif_meta_type = !empty($og_type) ? trim((string) $og_type) : 'website';
    ?>

    <!-- Google Analytics -->

<!--    <script>-->

<!--        (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){-->

<!--                (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),-->

<!--            m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)-->

<!--        })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');-->

<!---->

<!--        ga('create', 'UA-174342925-1', 'auto');-->

<!--        ga('send', 'pageview');-->

<!--    </script>-->

    <!-- End Google Analytics -->

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- <meta charset="UTF-8"> -->

    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

<!--    <meta http-equiv="Content-Security-Policy" content="script-src 'self' https://apis.google.com">-->

    <meta name="copyright" content="ulif.app" />

<!--    <meta name="google-signin-client_id" content="414180173875-ng5earr4vtletjdj253flcppgfov0r43.apps.googleusercontent.com">

-->

    <meta name="google-site-verification" content="gVVVuZJB7f0qqNFhhdFjuH-YLB9Z4oMizlw4WURdCwo" />

    <meta name="title" content="<?=htmlspecialchars($ulif_meta_title, ENT_QUOTES, 'UTF-8')?>">

    <META NAME="AUTHOR" CONTENT="ulif.app">

    <meta name="description" content="<?=htmlspecialchars($ulif_meta_description, ENT_QUOTES, 'UTF-8')?>">

    <META NAME="KEYWORDS" CONTENT="ulif.app, finances, liberté, formation, épargne, dettes">

    <META NAME="OWNER" CONTENT="ulif.app">

    <META NAME="ROBOTS" CONTENT="index,all">

    <META NAME="REVISIT-AFTER" CONTENT="15">

    <meta property="og:site_name" content="ulif.app" />
    <meta property="og:image" content="<?=htmlspecialchars($ulif_meta_image, ENT_QUOTES, 'UTF-8')?>" />
    <meta property="og:image:alt" content="<?=htmlspecialchars($ulif_meta_title, ENT_QUOTES, 'UTF-8')?>" />
    <meta property="og:title" content="<?=htmlspecialchars($ulif_meta_title, ENT_QUOTES, 'UTF-8')?>" />
    <meta property="og:description" content="<?=htmlspecialchars($ulif_meta_description, ENT_QUOTES, 'UTF-8')?>" />
    <meta property="og:type" content="<?=htmlspecialchars($ulif_meta_type, ENT_QUOTES, 'UTF-8')?>" />
    <meta property="og:url" content="<?=htmlspecialchars($ulif_meta_url, ENT_QUOTES, 'UTF-8')?>" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?=htmlspecialchars($ulif_meta_title, ENT_QUOTES, 'UTF-8')?>" />
    <meta name="twitter:description" content="<?=htmlspecialchars($ulif_meta_description, ENT_QUOTES, 'UTF-8')?>" />
    <meta name="twitter:image" content="<?=htmlspecialchars($ulif_meta_image, ENT_QUOTES, 'UTF-8')?>" />
    <link rel="canonical" href="<?=htmlspecialchars($ulif_meta_url, ENT_QUOTES, 'UTF-8')?>" />



    <link rel="shortcut icon" type="image/jpeg" href="<?=base_url().'applogo.jpg'?>"/>

    <link rel="icon" type="image/jpeg" href="<?=base_url().'applogo.jpg'?>">

    <!-- PWA Manifest & Apple Meta Tags -->
    <link rel="manifest" href="<?=base_url()?>manifest.json">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="ulif.app">
    <link rel="apple-touch-icon" href="<?=base_url().'applogo.jpg'?>">

    <link rel="stylesheet" type="text/css" href="<?=import_url('css/bootstrap.css');?>" >

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet" type="text/css" href="<?=import_url('slick/slick.css');?>"/>

    <link rel="stylesheet" type="text/css" href="<?=import_url('slick/slick-theme.css');?>">

    <link rel="stylesheet" type="text/css" href="<?=import_url('css/style.css');?>?v=20260805a"/>
    <link rel="stylesheet" type="text/css" href="<?=import_url('css/ulif-sections-v3.css');?>?v=20260805a"/>
    <?php if (isset($title) && $title === 'pay'): ?>
        <link rel="stylesheet" type="text/css" href="<?=import_url('assets/css/payment-checkout.css');?>?v=20260806a"/>
    <?php endif; ?>

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">





    <title><?=htmlspecialchars($ulif_meta_title === 'ulif.app' ? 'ulif.app' : $ulif_meta_title . ' · ulif.app', ENT_QUOTES, 'UTF-8')?></title>

<!--    <meta name="google-site-verification" content="eQA2ecPvDSN--JXmpSdVEFdtqwhTk8IrkxUayIsbTbY" />-->



    <!-- Captcha verification.html -->

<!--    <script src="https://www.google.com/recaptcha/api.js" async defer></script>-->

<!--    <script>-->

<!--        function onSubmit(data) {-->

<!--            document.getElementById("active_form").submit();-->

<!--        }-->

<!--    </script>-->

    <!-- Meta Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '983881007353925');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id=983881007353925&ev=PageView&noscript=1"
    /></noscript>
    <!-- End Meta Pixel Code -->
</head>



<?php
$ulif_body_classes = array();
if (isset($title) && $title === 'home') {
    $ulif_body_classes[] = 'ulif-home-intro';
    $ulif_body_classes[] = 'ulif-page-home';
}
?>
<body<?= !empty($ulif_body_classes) ? ' class="' . implode(' ', $ulif_body_classes) . '"' : '' ?>>
