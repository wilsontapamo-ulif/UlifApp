<?php
$ulif_partners_list = isset($partners) ? $partners : array();
$ulif_partner_total = count($ulif_partners_list);
$ulif_partner_row_rtl = array();
$ulif_partner_row_ltr = array();

if ($ulif_partner_total > 0) {
    foreach ($ulif_partners_list as $ulif_partner_index => $ulif_partner) {
        if ($ulif_partner_index % 2 === 0) {
            $ulif_partner_row_rtl[] = $ulif_partner;
        } else {
            $ulif_partner_row_ltr[] = $ulif_partner;
        }
    }

    if (empty($ulif_partner_row_ltr)) {
        $ulif_partner_row_ltr = $ulif_partner_row_rtl;
    }

    if (empty($ulif_partner_row_rtl)) {
        $ulif_partner_row_rtl = $ulif_partner_row_ltr;
    }

    $ulif_partner_min_per_row = 4;
    while (count($ulif_partner_row_rtl) < $ulif_partner_min_per_row) {
        $ulif_partner_row_rtl = array_merge($ulif_partner_row_rtl, $ulif_partner_row_rtl);
    }
    while (count($ulif_partner_row_ltr) < $ulif_partner_min_per_row) {
        $ulif_partner_row_ltr = array_merge($ulif_partner_row_ltr, $ulif_partner_row_ltr);
    }
}
?>
<!-- suzy tache mobapp 45 — Partenaires : deux bandes défilantes (RTL + LTR). -->
<div class="partner partner_v2 partner_v3" data-ulif-partner-reveal>
    <div class="container">
        <div class="ulif-coverflow-header ulif-coverflow-header--glass">
            <div class="ulif-coverflow-header__badge"><?= t('badge_partners') ?></div>
            <h2 class="ulif-coverflow-header__title"><?= t('titre_partners') ?></h2>
            <p class="ulif-coverflow-header__text"><?= t('desc_partners') ?></p>
            <div class="ulif-coverflow-header__separator" aria-hidden="true">
                <span></span>
                <i class="fa fa-star"></i>
                <span></span>
            </div>
        </div>
    </div>

    <?php if ($ulif_partner_total > 0): ?>
    <div class="ulif_partner_marquee" aria-label="<?= htmlspecialchars(t('titre_partners'), ENT_QUOTES, 'UTF-8') ?>">
        <div class="ulif_partner_marquee__row">
            <div class="ulif_partner_track ulif_partner_track--rtl">
                <?php for ($ulif_dup = 0; $ulif_dup < 2; $ulif_dup++): ?>
                    <?php foreach ($ulif_partner_row_rtl as $ulif_partner): ?>
                    <a href="<?= htmlspecialchars($ulif_partner->lien, ENT_QUOTES, 'UTF-8') ?>"
                        target="_blank"
                        rel="noopener"
                        class="ulif_partner_item">
                        <img class="ulif_partner_logo"
                            src="<?= htmlspecialchars($ulif_partner->img_p, ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($ulif_partner->libelle, ENT_QUOTES, 'UTF-8') ?>"
                            loading="lazy">
                    </a>
                    <?php endforeach; ?>
                <?php endfor; ?>
            </div>
        </div>

        <div class="ulif_partner_marquee__row">
            <div class="ulif_partner_track ulif_partner_track--ltr">
                <?php for ($ulif_dup = 0; $ulif_dup < 2; $ulif_dup++): ?>
                    <?php foreach ($ulif_partner_row_ltr as $ulif_partner): ?>
                    <a href="<?= htmlspecialchars($ulif_partner->lien, ENT_QUOTES, 'UTF-8') ?>"
                        target="_blank"
                        rel="noopener"
                        class="ulif_partner_item">
                        <img class="ulif_partner_logo"
                            src="<?= htmlspecialchars($ulif_partner->img_p, ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($ulif_partner->libelle, ENT_QUOTES, 'UTF-8') ?>"
                            loading="lazy">
                    </a>
                    <?php endforeach; ?>
                <?php endfor; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
