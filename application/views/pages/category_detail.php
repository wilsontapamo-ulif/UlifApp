<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$ulif_cat_lg = isset($lg) ? $lg : 'fr';
$ulif_cat = (isset($categorie) && is_object($categorie)) ? $categorie : null;
$ulif_cat_modules = (isset($modules) && is_array($modules)) ? $modules : array();
$ulif_cat_others = (isset($other_categories) && is_array($other_categories)) ? $other_categories : array();
$ulif_cat_logged_in = !empty($is_logged_in);

$ulif_cat_name = $ulif_cat && !empty($ulif_cat->libelle_cat)
    ? trim((string) $ulif_cat->libelle_cat)
    : t('library_uncategorized');
$ulif_cat_desc_raw = $ulif_cat && !empty($ulif_cat->description_cat)
    ? $ulif_cat->description_cat
    : '';
$ulif_cat_desc = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $ulif_cat_desc_raw), ENT_QUOTES, 'UTF-8')));
if ($ulif_cat_desc === '' || mb_strtolower($ulif_cat_desc) === mb_strtolower($ulif_cat_name)) {
    $ulif_cat_desc = t('cat_detail_default_desc');
}

$ulif_cat_img = '';
if ($ulif_cat) {
    if (!empty($ulif_cat->img_cat)) {
        $ulif_cat_img = (string) $ulif_cat->img_cat;
    } elseif (!empty($ulif_cat->img_cat_min)) {
        $ulif_cat_img = (string) $ulif_cat->img_cat_min;
    }
}
$ulif_cat_img = $ulif_cat_img !== '' ? media_url($ulif_cat_img) : '';

$ulif_cat_total = count($ulif_cat_modules);
$ulif_cat_free = 0;
foreach ($ulif_cat_modules as $ulif_cat_mod) {
    if (is_object($ulif_cat_mod) && (float) $ulif_cat_mod->prix <= 0) {
        $ulif_cat_free++;
    }
}
$ulif_cat_paid = max(0, $ulif_cat_total - $ulif_cat_free);
$ulif_cat_shop_url = base_url() . $ulif_cat_lg . '/shop/';
$ulif_cat_connexion_url = base_url() . $ulif_cat_lg . '/connexion';
$ulif_cat_placeholder = base_url('importations/assets/img/ulif/service.png');
?>
<link rel="stylesheet" href="<?= base_url('importations/assets/css/category-detail.css') ?>?v=20260804f">

<main class="ulif_cat" data-ulif-cat-page aria-labelledby="ulif-cat-title">
    <div class="ulif_cat_inner">
        <a class="ulif_cat_breadcrumb ulif_cat_reveal" href="<?= htmlspecialchars($ulif_cat_shop_url, ENT_QUOTES, 'UTF-8') ?>" style="--ulif-cat-delay: 0ms">
            <i class="fa fa-arrow-left" aria-hidden="true"></i>
            <?= htmlspecialchars(t('cat_detail_back_shop'), ENT_QUOTES, 'UTF-8') ?>
        </a>

        <section class="ulif_cat_hero ulif_cat_reveal" style="--ulif-cat-delay: 80ms">
            <div class="ulif_cat_hero__copy">
                <span class="ulif_cat_hero__eyebrow">
                    <i class="fa fa-bookmark" aria-hidden="true"></i>
                    <?= htmlspecialchars(t('cat_detail_eyebrow'), ENT_QUOTES, 'UTF-8') ?>
                </span>
                <p class="ulif_cat_hero__choice"><?= htmlspecialchars(t('cat_detail_choice_label'), ENT_QUOTES, 'UTF-8') ?></p>
                <h1 id="ulif-cat-title" class="ulif_cat_hero__title"><?= htmlspecialchars($ulif_cat_name, ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="ulif_cat_hero__desc"><?= htmlspecialchars($ulif_cat_desc, ENT_QUOTES, 'UTF-8') ?></p>
                <div class="ulif_cat_hero__actions">
                    <?php if ($ulif_cat_total > 0): ?>
                        <a class="ulif_cat_btn ulif_cat_btn--primary" href="#ulif-cat-books">
                            <i class="fa fa-book" aria-hidden="true"></i>
                            <?= htmlspecialchars(t('cat_detail_browse_books'), ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    <?php endif; ?>
                    <a class="ulif_cat_btn ulif_cat_btn--ghost" href="<?= htmlspecialchars($ulif_cat_shop_url, ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars(t('cat_detail_see_all_shop'), ENT_QUOTES, 'UTF-8') ?>
                    </a>
                </div>
            </div>
            <div class="ulif_cat_hero__visual" aria-hidden="true">
                <?php if ($ulif_cat_img !== ''): ?>
                    <img
                        src="<?= htmlspecialchars($ulif_cat_img, ENT_QUOTES, 'UTF-8') ?>"
                        alt=""
                        loading="eager"
                        onerror="this.onerror=null;this.remove();this.parentNode.innerHTML='<span class=&quot;ulif_cat_hero__visual-fallback&quot;><i class=&quot;fa fa-graduation-cap&quot;></i></span>';"
                    >
                <?php else: ?>
                    <span class="ulif_cat_hero__visual-fallback"><i class="fa fa-graduation-cap" aria-hidden="true"></i></span>
                <?php endif; ?>
            </div>
        </section>

        <div class="ulif_cat_stats ulif_cat_reveal" role="group" aria-label="<?= htmlspecialchars(t('cat_detail_stats_label'), ENT_QUOTES, 'UTF-8') ?>" style="--ulif-cat-delay: 160ms">
            <div class="ulif_cat_stat">
                <strong><?= (int) $ulif_cat_total ?></strong>
                <span><?= htmlspecialchars($ulif_cat_total === 1 ? t('cat_detail_book_singular') : t('cat_detail_book_plural'), ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div class="ulif_cat_stat">
                <strong><?= (int) $ulif_cat_free ?></strong>
                <span><?= htmlspecialchars(t('cat_detail_free_access'), ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div class="ulif_cat_stat">
                <strong><?= (int) $ulif_cat_paid ?></strong>
                <span><?= htmlspecialchars(t('cat_detail_premium_access'), ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        </div>

        <div class="ulif_cat_perks ulif_cat_reveal" style="--ulif-cat-delay: 240ms">
            <article class="ulif_cat_perk">
                <span class="ulif_cat_perk__icon" aria-hidden="true"><i class="fa fa-compass"></i></span>
                <div>
                    <strong><?= htmlspecialchars(t('cat_detail_perk1_title'), ENT_QUOTES, 'UTF-8') ?></strong>
                    <p><?= htmlspecialchars(t('cat_detail_perk1_text'), ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </article>
            <article class="ulif_cat_perk">
                <span class="ulif_cat_perk__icon" aria-hidden="true"><i class="fa fa-headphones"></i></span>
                <div>
                    <strong><?= htmlspecialchars(t('cat_detail_perk2_title'), ENT_QUOTES, 'UTF-8') ?></strong>
                    <p><?= htmlspecialchars(t('cat_detail_perk2_text'), ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </article>
            <article class="ulif_cat_perk">
                <span class="ulif_cat_perk__icon" aria-hidden="true"><i class="fa fa-rocket"></i></span>
                <div>
                    <strong><?= htmlspecialchars(t('cat_detail_perk3_title'), ENT_QUOTES, 'UTF-8') ?></strong>
                    <p><?= htmlspecialchars(t('cat_detail_perk3_text'), ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </article>
        </div>

        <section id="ulif-cat-books" class="ulif_cat_books ulif_cat_reveal" aria-labelledby="ulif-cat-books-title" style="--ulif-cat-delay: 320ms">
            <div class="ulif_cat_books_head">
                <div>
                    <h2 id="ulif-cat-books-title"><?= htmlspecialchars(t('cat_detail_books_title'), ENT_QUOTES, 'UTF-8') ?></h2>
                    <p><?= htmlspecialchars(t('cat_detail_books_subtitle'), ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <?php if ($ulif_cat_total > 0): ?>
                <div class="ulif_cat_filters" role="tablist" aria-label="<?= htmlspecialchars(t('cat_detail_filter_label'), ENT_QUOTES, 'UTF-8') ?>">
                    <button type="button" class="ulif_cat_filter is-active" data-ulif-cat-filter="all" role="tab" aria-selected="true"><?= htmlspecialchars(t('cat_detail_filter_all'), ENT_QUOTES, 'UTF-8') ?></button>
                    <button type="button" class="ulif_cat_filter" data-ulif-cat-filter="free" role="tab" aria-selected="false"><?= htmlspecialchars(t('library_free'), ENT_QUOTES, 'UTF-8') ?></button>
                    <button type="button" class="ulif_cat_filter" data-ulif-cat-filter="paid" role="tab" aria-selected="false"><?= htmlspecialchars(t('library_subscription'), ENT_QUOTES, 'UTF-8') ?></button>
                </div>
                <?php endif; ?>
            </div>

            <?php if ($ulif_cat_total > 0): ?>
            <div class="ulif_cat_shelf" data-ulif-cat-shelf>
                <div class="ulif_cat_grid" data-ulif-cat-grid>
                    <?php foreach ($ulif_cat_modules as $module): ?>
                        <?php
                        if (!is_object($module)) {
                            continue;
                        }
                        $book_title = trim((string) $module->titre_module);
                        $book_desc_src = !empty($module->description_module)
                            ? $module->description_module
                            : (!empty($module->resume_module) ? $module->resume_module : '');
                        $book_desc = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $book_desc_src), ENT_QUOTES, 'UTF-8')));
                        $book_is_free = (float) $module->prix <= 0;
                        $book_img = !empty($module->img_module) ? media_url($module->img_module) : $ulif_cat_placeholder;
                        $book_product_url = base_url() . $ulif_cat_lg . '/product/' . rawurlencode((string) $module->data_id);
                        $book_read_url = base_url() . $ulif_cat_lg . '/f/' . rawurlencode((string) $module->id_module);
                        ?>
                        <article
                            class="ulif_cat_book"
                            data-ulif-cat-book
                            data-ulif-cat-access="<?= $book_is_free ? 'free' : 'paid' ?>"
                        >
                            <a class="ulif_cat_book__cover" href="<?= htmlspecialchars($book_product_url, ENT_QUOTES, 'UTF-8') ?>" aria-label="<?= htmlspecialchars($book_title, ENT_QUOTES, 'UTF-8') ?>">
                                <img
                                    src="<?= htmlspecialchars($book_img, ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($book_title, ENT_QUOTES, 'UTF-8') ?>"
                                    loading="lazy"
                                    onerror="this.onerror=null;this.src='<?= htmlspecialchars($ulif_cat_placeholder, ENT_QUOTES, 'UTF-8') ?>';"
                                >
                                <span class="ulif_cat_book__ribbon<?= $book_is_free ? ' is-free' : '' ?>">
                                    <?= htmlspecialchars($book_is_free ? t('access_free') : t('access_pay'), ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </a>
                            <div class="ulif_cat_book__body">
                                <a class="ulif_cat_book__title" href="<?= htmlspecialchars($book_product_url, ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($book_title, ENT_QUOTES, 'UTF-8') ?>
                                </a>
                                <?php if ($book_desc !== ''): ?>
                                    <p class="ulif_cat_book__excerpt"><?= htmlspecialchars($book_desc, ENT_QUOTES, 'UTF-8') ?></p>
                                <?php endif; ?>
                                <div class="ulif_cat_book__actions">
                                    <a class="ulif_cat_btn ulif_cat_btn--ghost" href="<?= htmlspecialchars($book_product_url, ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars(t('know_more'), ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                    <a
                                        class="ulif_cat_btn ulif_cat_btn--primary"
                                        href="<?= htmlspecialchars($book_read_url, ENT_QUOTES, 'UTF-8') ?>"
                                        <?php if (!$ulif_cat_logged_in): ?>
                                            title="<?= htmlspecialchars(t('cat_detail_login_required'), ENT_QUOTES, 'UTF-8') ?>"
                                        <?php endif; ?>
                                    >
                                        <?= htmlspecialchars($ulif_cat_logged_in ? t('product_start') : t('cat_detail_login_to_read'), ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <?php if ($ulif_cat_total > 1): ?>
                <button
                    type="button"
                    class="ulif_cat_scroll_hint"
                    data-ulif-cat-scroll-hint
                    aria-label="<?= htmlspecialchars(t('cat_detail_scroll_hint'), ENT_QUOTES, 'UTF-8') ?>"
                >
                    <span class="ulif_cat_scroll_hint__text"><?= htmlspecialchars(t('cat_detail_scroll_hint'), ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="ulif_cat_scroll_hint__arrow" aria-hidden="true">
                        <i class="fa fa-chevron-right"></i>
                    </span>
                </button>
                <?php endif; ?>
            </div>
            <p class="ulif_cat_filter_empty" data-ulif-cat-filter-empty hidden>
                <?= htmlspecialchars(t('cat_detail_filter_empty'), ENT_QUOTES, 'UTF-8') ?>
            </p>
            <?php else: ?>
            <div class="ulif_cat_empty">
                <i class="fa fa-book" aria-hidden="true"></i>
                <strong><?= htmlspecialchars(t('cat_detail_empty_title'), ENT_QUOTES, 'UTF-8') ?></strong>
                <p><?= htmlspecialchars(t('cat_detail_empty_text'), ENT_QUOTES, 'UTF-8') ?></p>
                <a class="ulif_cat_btn ulif_cat_btn--primary" href="<?= htmlspecialchars($ulif_cat_shop_url, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars(t('cat_detail_see_all_shop'), ENT_QUOTES, 'UTF-8') ?>
                </a>
            </div>
            <?php endif; ?>
        </section>

        <?php if (!$ulif_cat_logged_in && $ulif_cat_total > 0): ?>
        <aside class="ulif_cat_nudge ulif_cat_reveal" style="--ulif-cat-delay: 400ms" aria-label="<?= htmlspecialchars(t('cat_detail_nudge_title'), ENT_QUOTES, 'UTF-8') ?>">
            <div>
                <h3><?= htmlspecialchars(t('cat_detail_nudge_title'), ENT_QUOTES, 'UTF-8') ?></h3>
                <p><?= htmlspecialchars(t('cat_detail_nudge_text'), ENT_QUOTES, 'UTF-8') ?></p>
            </div>
            <a class="ulif_cat_btn ulif_cat_btn--primary" href="<?= htmlspecialchars($ulif_cat_connexion_url, ENT_QUOTES, 'UTF-8') ?>">
                <i class="fa fa-sign-in" aria-hidden="true"></i>
                <?= htmlspecialchars(t('connexion'), ENT_QUOTES, 'UTF-8') ?>
            </a>
        </aside>
        <?php endif; ?>

        <?php if (count($ulif_cat_others) > 0): ?>
        <section class="ulif_cat_others ulif_cat_reveal" aria-labelledby="ulif-cat-others-title" style="--ulif-cat-delay: 480ms">
            <h2 id="ulif-cat-others-title"><?= htmlspecialchars(t('cat_detail_other_categories'), ENT_QUOTES, 'UTF-8') ?></h2>
            <div class="ulif_cat_chips">
                <?php foreach ($ulif_cat_others as $other_cat): ?>
                    <?php
                    if (!is_object($other_cat) || empty($other_cat->data_id)) {
                        continue;
                    }
                    $other_name = !empty($other_cat->libelle_cat) ? trim((string) $other_cat->libelle_cat) : t('library_uncategorized');
                    $other_url = base_url() . $ulif_cat_lg . '/r/' . rawurlencode((string) $other_cat->data_id);
                    $is_current = $ulif_cat && (string) $other_cat->data_id === (string) $ulif_cat->data_id;
                    ?>
                    <a
                        class="ulif_cat_chip<?= $is_current ? ' is-current' : '' ?>"
                        href="<?= htmlspecialchars($other_url, ENT_QUOTES, 'UTF-8') ?>"
                        <?= $is_current ? 'aria-current="page"' : '' ?>
                    >
                        <i class="fa fa-folder-o" aria-hidden="true"></i>
                        <?= htmlspecialchars($other_name, ENT_QUOTES, 'UTF-8') ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>
    </div>
</main>

<script>
(function () {
    var root = document.querySelector('[data-ulif-cat-page]');
    if (!root) { return; }

    requestAnimationFrame(function () {
        root.classList.add('is-ready');
    });

    var filters = root.querySelectorAll('[data-ulif-cat-filter]');
    var books = root.querySelectorAll('[data-ulif-cat-book]');
    var emptyHint = root.querySelector('[data-ulif-cat-filter-empty]');

    function applyFilter(mode) {
        var visible = 0;
        Array.prototype.forEach.call(books, function (book) {
            var access = book.getAttribute('data-ulif-cat-access') || 'all';
            var show = mode === 'all' || access === mode;
            book.hidden = !show;
            if (show) { visible += 1; }
        });
        if (emptyHint) {
            emptyHint.hidden = visible > 0;
            emptyHint.classList.toggle('is-visible', visible === 0);
        }
    }

    Array.prototype.forEach.call(filters, function (button) {
        button.addEventListener('click', function () {
            var mode = button.getAttribute('data-ulif-cat-filter') || 'all';
            Array.prototype.forEach.call(filters, function (item) {
                var active = item === button;
                item.classList.toggle('is-active', active);
                item.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            applyFilter(mode);
            syncScrollHint();
        });
    });

    var shelf = root.querySelector('[data-ulif-cat-shelf]');
    var grid = root.querySelector('[data-ulif-cat-grid]');
    var scrollHint = root.querySelector('[data-ulif-cat-scroll-hint]');

    function syncScrollHint() {
        if (!shelf || !grid || !scrollHint) { return; }
        if (window.matchMedia('(min-width: 768px)').matches) {
            scrollHint.hidden = true;
            return;
        }
        var canScroll = grid.scrollWidth > grid.clientWidth + 8;
        var atEnd = grid.scrollLeft + grid.clientWidth >= grid.scrollWidth - 12;
        scrollHint.hidden = !canScroll || atEnd;
        shelf.classList.toggle('has-more', canScroll && !atEnd);
    }

    if (grid && scrollHint) {
        scrollHint.addEventListener('click', function () {
            grid.scrollBy({ left: Math.max(220, grid.clientWidth * 0.75), behavior: 'smooth' });
        });
        grid.addEventListener('scroll', syncScrollHint, { passive: true });
        window.addEventListener('resize', syncScrollHint);
        syncScrollHint();
    }
})();
</script>
