<?php
// Partial réutilisable : logo ULiF + résumé court pour le footer public.
// Variables attendues : $lg (préfixe langue URL, fourni par les vues parentes).
?>
<!-- Bloc marque ULiF réutilisable dans le footer public. -->
<div class="ulif_footer_brand">
    <!-- Lien logo vers l'accueil du site public. -->
    <a href="<?=base_url().$lg.'/'?>" class="ulif_footer_brand_logo_link" aria-label="ulif.SARL">
        <!-- Logo officiel ULiF aligné sur la charte graphique. -->
        <img src="<?=base_url().'importations/assets/img/logo.png'?>"
            alt="ulif.SARL"
            class="ulif_footer_brand_logo" />
    </a>
    <!-- Résumé court basé sur les textes « À propos » et la meta description du site. -->
    <p class="ulif_footer_brand_summary"><?=t('footer_summary')?></p>
</div>
