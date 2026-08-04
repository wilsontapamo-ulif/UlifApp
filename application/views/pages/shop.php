<?php
$ulif_shop_lg = isset($lg) ? $lg : 'fr';
$ulif_shop_modules = isset($modules) && is_array($modules) ? $modules : [];
$ulif_shop_gadgets = isset($gadgets) && is_array($gadgets) ? $gadgets : [];
?>
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/shop.css' ?>?v=20260717a">

<div class="shop ulif_shop" data-ulif-shop>

    <!-- ========== Section 1 : Modules (coverflow type accueil) ========== -->
    <section class="ulif_shop_section ulif_shop_section--modules">
        <div class="container ulif_shop_inner">
            <header class="ulif-coverflow-header ulif-coverflow-header--glass ulif_shop_header">
                <div class="ulif-coverflow-header__badge" data-ulif-shop-reveal>
                    <i class="fa fa-book" aria-hidden="true"></i>
                    <?= t('check_courses') ?>
                </div>
                <?php $ulif_shop_modules_title = t('discover_all_modules'); ?>
                <h1
                    class="ulif-coverflow-header__title ulif_shop_typewriter"
                    data-ulif-shop-typewriter="<?= htmlspecialchars($ulif_shop_modules_title, ENT_QUOTES, 'UTF-8') ?>"
                    aria-label="<?= htmlspecialchars($ulif_shop_modules_title, ENT_QUOTES, 'UTF-8') ?>"
                ><span class="ulif_shop_typewriter__text"></span><span class="ulif_shop_typewriter__cursor" aria-hidden="true"></span></h1>
                <p class="ulif-coverflow-header__text" data-ulif-shop-reveal><?= t('choose_module_fit') ?></p>
                <div class="ulif-coverflow-header__separator" aria-hidden="true" data-ulif-shop-reveal>
                    <span></span>
                    <i class="fa fa-star"></i>
                    <span></span>
                </div>
            </header>

            <?php if (count($ulif_shop_modules) > 0): ?>
            <div class="ulif_shop_coverflow_wrap" data-ulif-shop-reveal>
                <div class="ulif-coverflow ulif-coverflow--courses" data-ulif-coverflow="courses" data-ulif-coverflow-visible="5">
                    <button type="button" class="ulif-coverflow__arrow ulif-coverflow__arrow--prev" aria-label="<?=t("shop_prev")?>" data-ulif-coverflow-prev>
                        <i class="fa fa-chevron-left" aria-hidden="true"></i>
                        <span class="ulif-coverflow__arrow-dot" aria-hidden="true"></span>
                    </button>

                    <div class="ulif-coverflow__stage">
                        <div class="ulif-coverflow__track">
                            <?php $ulif_coverflow_i = 0; foreach ($ulif_shop_modules as $module): ?>
                            <div class="ulif-coverflow__slide" data-ulif-coverflow-slide="<?= $ulif_coverflow_i ?>">
                                <a
                                    href="<?= base_url() . $ulif_shop_lg . '/product/' . $module->data_id ?>"
                                    class="lien_categorie ulif-coverflow__card ulif-coverflow__card--book"
                                    aria-label="<?= htmlspecialchars(localized_db_field($module, 'titre_module'), ENT_QUOTES, 'UTF-8') ?>"
                                >
                                    <img
                                        src="<?= htmlspecialchars(media_url($module->img_module), ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= htmlspecialchars(localized_db_field($module, 'titre_module'), ENT_QUOTES, 'UTF-8') ?>"
                                        class="ulif-coverflow__img ulif-coverflow__img--book"
                                        loading="lazy"
                                        onerror="this.onerror=null;this.src='<?= htmlspecialchars(base_url('importations/assets/img/ulif/service.png'), ENT_QUOTES, 'UTF-8') ?>';"
                                    >
                                    <span class="ulif_shop_book_ribbon">
                                        <?php if ((float) $module->prix == 0): ?>
                                            <?= t('access_free') ?>
                                        <?php else: ?>
                                            <?= t('access_pay') ?>
                                        <?php endif; ?>
                                    </span>
                                </a>
                            </div>
                            <?php $ulif_coverflow_i++; endforeach; ?>
                        </div>
                    </div>

                    <button type="button" class="ulif-coverflow__arrow ulif-coverflow__arrow--next" aria-label="<?=t("shop_next")?>" data-ulif-coverflow-next>
                        <i class="fa fa-chevron-right" aria-hidden="true"></i>
                        <span class="ulif-coverflow__arrow-dot" aria-hidden="true"></span>
                    </button>
                </div>
            </div>
            <?php else: ?>
            <p class="ulif_shop_empty"><?= t('no_gadget') ?></p>
            <?php endif; ?>
        </div>
    </section>

    <!-- ========== Section 2 : Merch marketplace (style boutique) ========== -->
    <section class="ulif_shop_section ulif_shop_section--merch">
        <div class="container ulif_shop_inner">
            <header class="ulif_shop_merch_header" data-ulif-shop-reveal>
                <span class="ulif_shop_merch_header__float ulif_shop_merch_header__float--1" aria-hidden="true">🛍️</span>
                <span class="ulif_shop_merch_header__float ulif_shop_merch_header__float--2" aria-hidden="true">✨</span>
                <span class="ulif_shop_merch_header__float ulif_shop_merch_header__float--3" aria-hidden="true">🔥</span>

                <div class="ulif_shop_merch_header__badge">
                    <i class="fa fa-shopping-bag" aria-hidden="true"></i>
                    <?=t("shop_official_store")?>
                </div>
                <h2 class="ulif_shop_merch_header__title">
                    <?= t('discover_gadgets') ?>
                </h2>
                <p class="ulif_shop_merch_header__text"><?= t('click_buy') ?></p>

                <ul class="ulif_shop_merch_perks" aria-hidden="true">
                    <li><i class="fa fa-truck"></i> <?=t("shop_delivery")?></li>
                    <li><i class="fa fa-shield"></i> <?=t("shop_quality")?></li>
                    <li><i class="fa fa-whatsapp"></i> <?=t("shop_whatsapp_order")?></li>
                    <li><i class="fa fa-star"></i> <?=t("shop_best_sellers")?></li>
                </ul>
            </header>

            <?php if (count($ulif_shop_gadgets) > 0): ?>
            <div class="ulif_shop_marketplace">
                <?php foreach ($ulif_shop_gadgets as $idx => $item): ?>
                <?php
                    $title = isset($item->libelle) ? (string) $item->libelle : '';
                    $desc = isset($item->description) ? (string) $item->description : '';
                    $title_short = strlen($title) > 48 ? substr($title, 0, 48) . '…' : $title;
                    $desc_short = strlen($desc) > 90 ? substr($desc, 0, 90) . '…' : $desc;
                    $wa = 'https://wa.me/237690462829?text=' . rawurlencode(t("shop_whatsapp_buy_msg") . $title);
                    $is_free = ((float) $item->prix == 0);
                    $badge_pool = [t("shop_badge_hot"), t("shop_badge_top"), t("shop_badge_new"), t("shop_badge_premium")];
                    $badge = $badge_pool[$idx % count($badge_pool)];
                ?>
                <article class="ulif_shop_product" style="--ulif-float-delay: <?= ($idx % 5) * 0.35 ?>s;" data-ulif-shop-reveal data-ulif-shop-zoom>
                    <div class="ulif_shop_product__media">
                        <span class="ulif_shop_product__badge"><?= $badge ?></span>
                        <img
                            src="<?= htmlspecialchars(media_url($item->img), ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='<?= htmlspecialchars(base_url('importations/assets/img/ulif/service.png'), ENT_QUOTES, 'UTF-8') ?>';"
                        >
                        <span class="ulif_shop_product__glow" aria-hidden="true"></span>
                    </div>
                    <div class="ulif_shop_product__body">
                        <p class="ulif_shop_product__type">
                            <i class="fa fa-tag" aria-hidden="true"></i>
                            <?= htmlspecialchars((string) $item->type, ENT_QUOTES, 'UTF-8') ?>
                        </p>
                        <h3 class="ulif_shop_product__title"><?= htmlspecialchars($title_short, ENT_QUOTES, 'UTF-8') ?></h3>
                        <p class="ulif_shop_product__desc"><?= htmlspecialchars($desc_short, ENT_QUOTES, 'UTF-8') ?></p>
                        <div class="ulif_shop_product__meta">
                            <div class="ulif_shop_product__price">
                                <?php if ($is_free): ?>
                                    <strong><?= t('free') ?></strong>
                                <?php else: ?>
                                    <strong><?= htmlspecialchars((string) $item->prix, ENT_QUOTES, 'UTF-8') ?> <small><?=t("shop_currency")?></small></strong>
                                    <span>/ $<?= htmlspecialchars((string) $item->prix_promo, ENT_QUOTES, 'UTF-8') ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="ulif_shop_product__rating" aria-hidden="true">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star-half-o"></i>
                            </div>
                        </div>
                        <a href="<?= htmlspecialchars($wa, ENT_QUOTES, 'UTF-8') ?>" class="ulif_shop_product__cta" target="_blank" rel="noopener noreferrer">
                            <i class="fa fa-whatsapp" aria-hidden="true"></i>
                            <?= t('buy') ?>
                            <span aria-hidden="true">🛒</span>
                        </a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="ulif_shop_empty_box">
                <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
                <p><?= t('no_gadget') ?></p>
            </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<script src="<?= base_url() . 'importations/assets/js/shop.js' ?>?v=20260716d"></script>
