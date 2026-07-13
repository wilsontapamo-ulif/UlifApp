<?php
$ulif_partners_list = isset($partners) ? $partners : array();
$ulif_partner_total = count($ulif_partners_list);

$ulif_bento_shapes = [
    ['class' => 'ulif_bento__cell--pill-dark', 'max' => 3],
    ['class' => 'ulif_bento__cell--wide-grad', 'max' => 6, 'large' => true],
    ['class' => 'ulif_bento__cell--square-dark', 'max' => 3],
    ['class' => 'ulif_bento__cell--hero', 'max' => 8, 'large' => true],
    ['class' => 'ulif_bento__cell--pill-orange', 'max' => 3],
    ['class' => 'ulif_bento__cell--bar-grad', 'max' => 5, 'large' => true],
    ['class' => 'ulif_bento__cell--medium-navy', 'max' => 6, 'large' => true],
];

$ulif_bento_cells = count($ulif_bento_shapes);
$ulif_bento_assignments = array_fill(0, $ulif_bento_cells, array());

if ($ulif_partner_total > 0) {
    $ulif_partner_offset = 0;
    foreach ($ulif_bento_shapes as $ulif_shape_index => $ulif_shape) {
        $ulif_logo_max = (int) $ulif_shape['max'];
        $ulif_logo_min = min(3, $ulif_partner_total);
        $ulif_logo_count = min($ulif_logo_max, max($ulif_logo_min, min($ulif_partner_total, $ulif_logo_max)));

        for ($ulif_logo_i = 0; $ulif_logo_i < $ulif_logo_count; $ulif_logo_i++) {
            $ulif_bento_assignments[$ulif_shape_index][] = $ulif_partners_list[($ulif_partner_offset + $ulif_logo_i) % $ulif_partner_total];
        }

        $ulif_partner_offset += $ulif_logo_count;
    }
}
?>
<!-- suzy tache mobapp 45 — Partenaires bento : logos statiques sur fond blanc dans chaque forme. -->
<div class="partner partner_v2 partner_v3">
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
    <div class="ulif_partner_bento" aria-label="<?= htmlspecialchars(t('titre_partners'), ENT_QUOTES, 'UTF-8') ?>">
        <?php foreach ($ulif_bento_shapes as $ulif_shape_index => $ulif_shape): ?>
            <?php $ulif_cell_partners = $ulif_bento_assignments[$ulif_shape_index]; ?>
            <div class="ulif_bento__cell <?= htmlspecialchars($ulif_shape['class'], ENT_QUOTES, 'UTF-8') ?><?= !empty($ulif_shape['large']) ? ' ulif_bento__cell--large' : '' ?>">
                <div class="ulif_bento__showcase ulif_bento__showcase--grid">
                    <?php foreach ($ulif_cell_partners as $ulif_partner): ?>
                    <a href="<?= htmlspecialchars($ulif_partner->lien, ENT_QUOTES, 'UTF-8') ?>"
                        target="_blank"
                        rel="noopener"
                        class="ulif_bento__logo-link">
                        <img class="ulif_bento__logo"
                            src="<?= htmlspecialchars($ulif_partner->img_p, ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($ulif_partner->libelle, ENT_QUOTES, 'UTF-8') ?>"
                            loading="lazy">
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
