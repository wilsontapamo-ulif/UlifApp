<?php
$ulif_partners_list = isset($partners) ? $partners : array();
$ulif_partner_total = count($ulif_partners_list);
$ulif_partner_half = (int) ceil($ulif_partner_total / 2);
$ulif_partners_top = array_slice($ulif_partners_list, 0, $ulif_partner_half);
$ulif_partners_bottom = array_slice($ulif_partners_list, $ulif_partner_half);

if (empty($ulif_partners_bottom)) {
    $ulif_partners_bottom = $ulif_partners_top;
}
?>
<!-- suzy tache mobapp 45 — Section partenaires : titre centré + deux rangées en défilement continu (haut droite→gauche, bas gauche→droite). -->
<div class="partner partner_v2">
    <div class="container">
        <div class="row ulif_partner_header_row text-center">
            <h2 class="titre_section w-100"><?= t("titre_partners") ?></h2>
            <div class="trait_long"></div>
        </div>
    </div>

    <div class="ulif_partner_marquee">
        <div class="ulif_partner_track ulif_partner_track--rtl" aria-hidden="false">
            <?php for ($ulif_dup = 0; $ulif_dup < 2; $ulif_dup++): ?>
            <?php foreach ($ulif_partners_top as $partner): ?>
            <a href="<?= htmlspecialchars($partner->lien, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="ulif_partner_item">
                <img class="ulif_partner_logo" src="<?= htmlspecialchars($partner->img_p, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($partner->libelle, ENT_QUOTES, 'UTF-8') ?>">
            </a>
            <?php endforeach; ?>
            <?php endfor; ?>
        </div>

        <div class="ulif_partner_track ulif_partner_track--ltr" aria-hidden="false">
            <?php for ($ulif_dup = 0; $ulif_dup < 2; $ulif_dup++): ?>
            <?php foreach ($ulif_partners_bottom as $partner): ?>
            <a href="<?= htmlspecialchars($partner->lien, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="ulif_partner_item">
                <img class="ulif_partner_logo" src="<?= htmlspecialchars($partner->img_p, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($partner->libelle, ENT_QUOTES, 'UTF-8') ?>">
            </a>
            <?php endforeach; ?>
            <?php endfor; ?>
        </div>
    </div>
</div>
