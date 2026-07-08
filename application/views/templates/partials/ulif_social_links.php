<?php
// Partial réutilisable : boutons réseaux sociaux avec icônes Font Awesome et couleurs de marque.
// Variables attendues : $footer (objet paramètres admin : lien_f, lien_i, lien_y, lien_l).
?>
<!-- Barre réseaux sociaux modulaire (icônes FA, couleurs d'origine, animation bounce). -->
<div class="ulif_social_links" role="list" aria-label="<?=t('follow_us')?>">
    <!-- Facebook : lien admin + couleur bleue officielle. -->
    <a href="<?=htmlspecialchars($footer->lien_f, ENT_QUOTES, 'UTF-8')?>"
        target="_blank"
        rel="noopener noreferrer"
        class="ulif_social_btn ulif_social_btn--facebook"
        role="listitem"
        aria-label="Facebook">
        <i class="fa fa-facebook" aria-hidden="true"></i>
    </a>
    <!-- Instagram : lien admin + couleur rose officielle. -->
    <a href="<?=htmlspecialchars($footer->lien_i, ENT_QUOTES, 'UTF-8')?>"
        target="_blank"
        rel="noopener noreferrer"
        class="ulif_social_btn ulif_social_btn--instagram"
        role="listitem"
        aria-label="Instagram">
        <i class="fa fa-instagram" aria-hidden="true"></i>
    </a>
    <!-- YouTube : lien admin + couleur rouge officielle. -->
    <a href="<?=htmlspecialchars($footer->lien_y, ENT_QUOTES, 'UTF-8')?>"
        target="_blank"
        rel="noopener noreferrer"
        class="ulif_social_btn ulif_social_btn--youtube"
        role="listitem"
        aria-label="YouTube">
        <i class="fa fa-youtube-play" aria-hidden="true"></i>
    </a>
    <!-- Twitter / X : lien admin + couleur bleu ciel officielle. -->
    <a href="<?=htmlspecialchars($footer->lien_l, ENT_QUOTES, 'UTF-8')?>"
        target="_blank"
        rel="noopener noreferrer"
        class="ulif_social_btn ulif_social_btn--twitter"
        role="listitem"
        aria-label="Twitter">
        <i class="fa fa-twitter" aria-hidden="true"></i>
    </a>
    <!-- WhatsApp : même lien que l'ancien bouton flottant, couleur verte officielle. -->
    <a href="<?='https://wa.me/237690462829?text='.urlencode(t('msg'))?>"
        target="_blank"
        rel="noopener noreferrer"
        class="ulif_social_btn ulif_social_btn--whatsapp"
        role="listitem"
        aria-label="WhatsApp">
        <i class="fa fa-whatsapp" aria-hidden="true"></i>
    </a>
</div>
