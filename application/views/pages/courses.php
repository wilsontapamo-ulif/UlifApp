<?php
$courses_search_was_run = array_key_exists('resultat_c', $_SESSION);
$courses_search_query = isset($_SESSION['resultat_c_query']) ? trim((string) $_SESSION['resultat_c_query']) : '';
$courses_source = $courses_search_was_run
    ? (is_array($_SESSION['resultat_c']) ? $_SESSION['resultat_c'] : array())
    : (isset($courses) && is_array($courses) ? $courses : array());

$courses_visible = array();
$courses_categories = array();
$courses_seen = array();
$courses_module_categories = array();
foreach ($courses_source as $course_item) {
    if (!is_object($course_item) || (!empty($course_item->is_deleted) && (int) $course_item->is_deleted === 1)) {
        continue;
    }

    $course_identity = isset($course_item->id_module) ? (string) $course_item->id_module : spl_object_hash($course_item);
    $course_category_label = !empty($course_item->libelle_cat) ? trim((string) localized_db_field($course_item, 'libelle_cat')) : t('library_uncategorized');
    if (!isset($courses_categories[$course_category_label])) {
        $courses_categories[$course_category_label] = 'category-' . substr(md5($course_category_label), 0, 10);
    }
    if (!isset($courses_module_categories[$course_identity])) {
        $courses_module_categories[$course_identity] = array();
    }
    $courses_module_categories[$course_identity][$courses_categories[$course_category_label]] = true;

    if (isset($courses_seen[$course_identity])) {
        continue;
    }
    $courses_seen[$course_identity] = true;

    $courses_visible[] = $course_item;
}

$courses_count = count($courses_visible);
$courses_has_server_empty_state = $courses_search_was_run && $courses_count === 0;

unset($_SESSION['resultat_c'], $_SESSION['resultat_c_count'], $_SESSION['resultat_c_query'], $_SESSION['message_prive']);
?>

<link rel="stylesheet" href="<?=import_url('css/dashboard.css')?>?v=20260731d">
<link rel="stylesheet" href="<?=import_url('css/learning-pages.css')?>?v=20260716b">

<main class="ulif-courses-page offset-md-2 col-sm-12 col-md-10" aria-labelledby="courses-library-title">
    <header class="ulif-courses-heading">
        <div>
            <span class="ulif-learning-eyebrow"><?=htmlspecialchars(t('library_kicker'), ENT_QUOTES, 'UTF-8')?></span>
            <h1 id="courses-library-title"><?=htmlspecialchars(t('library_title_start'), ENT_QUOTES, 'UTF-8')?> <span><?=htmlspecialchars(t('library_title_accent'), ENT_QUOTES, 'UTF-8')?></span></h1>
            <p><?=htmlspecialchars(t('library_intro'), ENT_QUOTES, 'UTF-8')?></p>
        </div>
        <div class="ulif-courses-counter" aria-live="polite">
            <span aria-hidden="true"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'book')); ?></span>
            <span>
                <strong id="courses-visible-count"><?=$courses_count?></strong>
                <small id="courses-visible-label"><?=$courses_count === 1 ? htmlspecialchars(t('library_course_singular'), ENT_QUOTES, 'UTF-8') : htmlspecialchars(t('library_course_plural'), ENT_QUOTES, 'UTF-8')?></small>
            </span>
        </div>
    </header>

    <?php if ($courses_search_was_run): ?>
        <div class="ulif-courses-notice" role="status">
            <i class="fa <?=$courses_has_server_empty_state ? 'fa-info-circle' : 'fa-check-circle'?>" aria-hidden="true"></i>
            <span>
                <?=htmlspecialchars($courses_has_server_empty_state ? t('library_no_results') : t('library_results'), ENT_QUOTES, 'UTF-8')?>
                <?php if ($courses_search_query !== ''): ?>
                    <strong>“<?=htmlspecialchars($courses_search_query, ENT_QUOTES, 'UTF-8')?>”</strong>
                <?php endif; ?>
            </span>
            <a href="<?=site_url('u/courses')?>"><?=htmlspecialchars(t('library_clear_search'), ENT_QUOTES, 'UTF-8')?></a>
        </div>
    <?php elseif (!empty($flash_message)): ?>
        <div class="ulif-courses-notice" role="status">
            <i class="fa fa-check-circle" aria-hidden="true"></i>
            <span><?=htmlspecialchars($flash_message, ENT_QUOTES, 'UTF-8')?></span>
        </div>
    <?php endif; ?>

    <?php if (!empty($courses_categories)): ?>
        <section class="ulif-courses-toolbar" aria-label="<?=htmlspecialchars(t('library_filter_label'), ENT_QUOTES, 'UTF-8')?>">
            <span class="ulif-courses-filter-label"><?=htmlspecialchars(t('library_filter_label'), ENT_QUOTES, 'UTF-8')?></span>
            <div class="ulif-courses-filters" role="group" aria-label="<?=htmlspecialchars(t('library_categories'), ENT_QUOTES, 'UTF-8')?>">
                <button type="button" class="ulif-courses-filter is-active" data-course-filter="all" aria-pressed="true"><?=htmlspecialchars(t('library_all_categories'), ENT_QUOTES, 'UTF-8')?></button>
                <?php foreach ($courses_categories as $course_category_label => $course_category_key): ?>
                    <button type="button" class="ulif-courses-filter" data-course-filter="<?=htmlspecialchars($course_category_key, ENT_QUOTES, 'UTF-8')?>" aria-pressed="false"><?=htmlspecialchars($course_category_label, ENT_QUOTES, 'UTF-8')?></button>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <section class="ulif-courses-grid" id="courses-library-grid" aria-label="<?=htmlspecialchars(t('all_courses'), ENT_QUOTES, 'UTF-8')?>">
        <?php foreach ($courses_visible as $course_item): ?>
            <?php
            $course_title = trim((string) localized_db_field($course_item, 'titre_module'));
            $course_identity = isset($course_item->id_module) ? (string) $course_item->id_module : spl_object_hash($course_item);
            $course_category_label = !empty($course_item->libelle_cat) ? trim((string) localized_db_field($course_item, 'libelle_cat')) : t('library_uncategorized');
            $course_category_keys = isset($courses_module_categories[$course_identity]) ? implode(' ', array_keys($courses_module_categories[$course_identity])) : $courses_categories[$course_category_label];
            $course_product_url = base_url() . $lg . '/product/' . rawurlencode((string) $course_item->data_id);
            $course_follow_url = base_url() . $lg . '/f/' . rawurlencode((string) $course_item->id_module);
            $course_image = !empty($course_item->img_module) ? trim((string) $course_item->img_module) : base_url() . 'applogo.jpg';
            if (!preg_match('#^(?:https?:)?//#i', $course_image) && strpos($course_image, 'data:') !== 0) {
                $course_image = base_url() . ltrim($course_image, '/');
            }
            $course_is_free = (float) $course_item->prix <= 0;
            $course_duration = !empty($course_item->duree)
                ? (is_numeric($course_item->duree) ? rtrim(rtrim(number_format((float) $course_item->duree, 1, '.', ''), '0'), '.') : (string) $course_item->duree)
                : '—';
            ?>
            <article class="ulif-course-card" data-course-card data-testid="course-card" data-access="<?=$course_is_free ? 'free' : 'subscription'?>" data-category="<?=htmlspecialchars($course_category_keys, ENT_QUOTES, 'UTF-8')?>">
                <a class="ulif-course-card-cover" href="<?=htmlspecialchars($course_product_url, ENT_QUOTES, 'UTF-8')?>" aria-label="<?=htmlspecialchars($course_title, ENT_QUOTES, 'UTF-8')?>">
                    <img src="<?=htmlspecialchars($course_image, ENT_QUOTES, 'UTF-8')?>" alt="<?=htmlspecialchars($course_title, ENT_QUOTES, 'UTF-8')?>" loading="lazy" decoding="async">
                    <span class="ulif-course-card-badges">
                        <span class="ulif-course-card-badge"><?=htmlspecialchars($course_category_label, ENT_QUOTES, 'UTF-8')?></span>
                        <span class="ulif-course-card-badge ulif-course-card-badge--access"><?=htmlspecialchars($course_is_free ? t('library_free') : t('library_subscription'), ENT_QUOTES, 'UTF-8')?></span>
                    </span>
                </a>
                <div class="ulif-course-card-body">
                    <div class="ulif-course-card-meta">
                        <span><i class="fa fa-clock-o" aria-hidden="true"></i> <?=htmlspecialchars($course_duration, ENT_QUOTES, 'UTF-8')?> <?=t('courses_hours')?></span>
                        <span><i class="fa fa-globe" aria-hidden="true"></i> <?=htmlspecialchars(t('online'), ENT_QUOTES, 'UTF-8')?></span>
                    </div>
                    <a class="ulif-course-card-title" href="<?=htmlspecialchars($course_product_url, ENT_QUOTES, 'UTF-8')?>">
                        <h2><?=htmlspecialchars($course_title, ENT_QUOTES, 'UTF-8')?></h2>
                    </a>
                    <p class="ulif-course-card-author"><?=htmlspecialchars(t('by'), ENT_QUOTES, 'UTF-8')?> <strong><?=htmlspecialchars(t('courses_author'), ENT_QUOTES, 'UTF-8')?></strong></p>
                    <div class="ulif-course-card-actions">
                        <a class="ulif-learning-primary" href="<?=htmlspecialchars($course_follow_url, ENT_QUOTES, 'UTF-8')?>">
                            <i class="fa fa-play" aria-hidden="true"></i>
                            <span><?=htmlspecialchars(t('follow_direct'), ENT_QUOTES, 'UTF-8')?></span>
                        </a>
                        <a class="ulif-course-card-more" href="<?=htmlspecialchars($course_product_url, ENT_QUOTES, 'UTF-8')?>"><?=htmlspecialchars(t('know_more'), ENT_QUOTES, 'UTF-8')?></a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>

        <div class="ulif-courses-empty" id="courses-filter-empty" <?=$courses_count > 0 ? 'hidden' : ''?>>
            <span aria-hidden="true"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'search')); ?></span>
            <h2><?=htmlspecialchars(t('library_empty_title'), ENT_QUOTES, 'UTF-8')?></h2>
            <p><?=htmlspecialchars(t('library_empty_copy'), ENT_QUOTES, 'UTF-8')?></p>
            <?php if ($courses_search_was_run): ?>
                <a class="ulif-learning-primary" href="<?=site_url('u/courses')?>"><?=htmlspecialchars(t('library_clear_search'), ENT_QUOTES, 'UTF-8')?></a>
            <?php endif; ?>
        </div>
    </section>
</main>

<script>
(function () {
    var filterButtons = document.querySelectorAll('[data-course-filter]');
    var cards = document.querySelectorAll('[data-course-card]');
    var emptyState = document.getElementById('courses-filter-empty');
    var countNode = document.getElementById('courses-visible-count');
    var labelNode = document.getElementById('courses-visible-label');
    var singularLabel = <?=json_encode(t('library_course_singular'))?>;
    var pluralLabel = <?=json_encode(t('library_course_plural'))?>;

    function applyFilter(filter) {
        var visibleCount = 0;
        Array.prototype.forEach.call(cards, function (card) {
            var categories = (card.getAttribute('data-category') || '').split(/\s+/);
            var isVisible = filter === 'all' || categories.indexOf(filter) >= 0;
            card.hidden = !isVisible;
            if (isVisible) { visibleCount += 1; }
        });

        if (emptyState) { emptyState.hidden = visibleCount !== 0; }
        if (countNode) { countNode.textContent = visibleCount; }
        if (labelNode) { labelNode.textContent = visibleCount === 1 ? singularLabel : pluralLabel; }
    }

    Array.prototype.forEach.call(filterButtons, function (button) {
        button.addEventListener('click', function () {
            Array.prototype.forEach.call(filterButtons, function (item) {
                item.classList.remove('is-active');
                item.setAttribute('aria-pressed', 'false');
            });
            button.classList.add('is-active');
            button.setAttribute('aria-pressed', 'true');
            applyFilter(button.getAttribute('data-course-filter'));
        });
    });
}());
</script>
