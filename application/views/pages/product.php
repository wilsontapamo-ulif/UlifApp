<?php
$product_is_account_layout = !empty($product_in_account_layout);
$product_favorite_owner = ($product_is_account_layout && !empty($_SESSION['id_user'])) ? 'user-' . (int) $_SESSION['id_user'] : 'guest';
$product_title = trim((string) $module->titre_module);
$product_category = !empty($module->libelle_cat) ? trim((string) $module->libelle_cat) : t('library_uncategorized');
$product_description_source = !empty($module->description_module) ? $module->description_module : (!empty($module->resume_module) ? $module->resume_module : '');
$product_description = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $product_description_source), ENT_QUOTES, 'UTF-8')));
$product_long_description_source = !empty($module->resume_module) ? $module->resume_module : $product_description_source;
$product_long_description = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $product_long_description_source), ENT_QUOTES, 'UTF-8')));
$product_image = !empty($module->img_module) ? trim((string) $module->img_module) : base_url() . 'applogo.jpg';
if (!preg_match('#^(?:https?:)?//#i', $product_image) && strpos($product_image, 'data:') !== 0) {
    $product_image = base_url() . ltrim($product_image, '/');
}

$product_safe_content_url = function ($value) {
    $url = trim(html_entity_decode((string) $value, ENT_QUOTES, 'UTF-8'));
    if ($url === '') {
        return '';
    }

    if (strpos($url, '//') === 0) {
        $url = 'https:' . $url;
    }

    if (preg_match('#^[a-z][a-z0-9+.-]*:#i', $url)) {
        if (!preg_match('#^https?://#i', $url) || !filter_var($url, FILTER_VALIDATE_URL)) {
            return '';
        }
        return $url;
    }

    if (strpos($url, '#') === 0) {
        return '';
    }

    return base_url() . ltrim($url, '/');
};

$product_url = !empty($product_share_url)
    ? $product_share_url
    : base_url() . $lg . '/product/' . rawurlencode((string) $module->data_id);
$product_follow_url = base_url() . $lg . '/f/' . rawurlencode((string) $module->id_module);
$product_back_url = $product_is_account_layout
    ? ((!empty($_SESSION['type_compte']) && $_SESSION['type_compte'] === 'admin') ? site_url('a/acourses') : site_url('u/courses'))
    : base_url() . $lg . '/shop/';
$product_lessons = isset($lessons) && is_array($lessons) ? array_values($lessons) : array();
$product_lesson_count = count($product_lessons);
$product_is_free = (float) $module->prix <= 0;
$product_duration = !empty($module->duree)
    ? (is_numeric($module->duree) ? rtrim(rtrim(number_format((float) $module->duree, 1, '.', ''), '0'), '.') : (string) $module->duree)
    : '—';
$product_published_at = !empty($module->date_ajout) ? date('d/m/Y', strtotime($module->date_ajout)) : '—';
$product_students = isset($students) ? (int) $students : 0;

$product_related = array();
if (isset($modules) && is_array($modules)) {
    foreach ($modules as $related_candidate) {
        if (!is_object($related_candidate) || (string) $related_candidate->id_module === (string) $module->id_module) {
            continue;
        }
        $product_related[] = $related_candidate;
        if (count($product_related) >= 4) {
            break;
        }
    }
}

$product_format_urls = array('pdf' => '', 'pptx' => '', 'video' => '', 'audio' => '');
$product_format_available = array('pdf' => false, 'pptx' => false, 'video' => false, 'audio' => false);
$product_format_fields = array('pdf' => 't_pdf', 'pptx' => 't_pptx', 'video' => 't_video', 'audio' => 't_audio');
foreach ($product_lessons as $format_lesson_index => $format_lesson) {
    foreach ($product_format_fields as $format_type => $format_field) {
        if (!empty($format_lesson->{$format_field})) {
            $product_format_available[$format_type] = true;
        }
        if ($format_lesson_index < 2 && $product_format_urls[$format_type] === '' && !empty($format_lesson->{$format_field})) {
            $product_format_urls[$format_type] = $product_safe_content_url($format_lesson->{$format_field});
        }
    }
}
$product_epub_available = !empty($module->t_ebook);

$product_formats = array(
    array(
        'label' => 'PDF',
        'icon' => 'fa-file-pdf-o',
        'type' => 'pdf',
        'url' => $product_format_urls['pdf'],
        'available' => $product_format_available['pdf'],
        'external' => false,
    ),
    array(
        'label' => 'EPUB',
        'icon' => 'fa-book',
        'type' => 'epub',
        'url' => '',
        'available' => $product_epub_available,
        'external' => false,
    ),
    array(
        'label' => 'PPTX',
        'icon' => 'fa-file-powerpoint-o',
        'type' => 'pptx',
        'url' => $product_format_urls['pptx'],
        'available' => $product_format_available['pptx'],
        'external' => false,
    ),
    array(
        'label' => t('product_video_label'),
        'icon' => 'fa-file-video-o',
        'type' => 'video',
        'url' => $product_format_urls['video'],
        'available' => $product_format_available['video'],
        'external' => false,
    ),
    array(
        'label' => 'AUDIO',
        'icon' => 'fa-file-audio-o',
        'type' => 'audio',
        'url' => $product_format_urls['audio'],
        'available' => $product_format_available['audio'],
        'external' => false,
    ),
);
?>

<link rel="stylesheet" href="<?=import_url('css/dashboard.css')?>?v=20260716b">
<link rel="stylesheet" href="<?=import_url('css/learning-pages.css')?>?v=20260716b">

<main class="ulif-product-page<?=$product_is_account_layout ? ' is-account-layout offset-md-2 col-sm-12 col-md-10' : ''?>" aria-labelledby="product-title">
    <div class="ulif-product-shell">
        <a class="ulif-product-breadcrumb" href="<?=htmlspecialchars($product_back_url, ENT_QUOTES, 'UTF-8')?>">
            <i class="fa fa-arrow-left" aria-hidden="true"></i>
            <span><?=htmlspecialchars($product_is_account_layout ? t('product_back_library') : t('product_back_shop'), ENT_QUOTES, 'UTF-8')?></span>
        </a>

        <section class="ulif-product-hero" aria-label="<?=htmlspecialchars(t('product_overview'), ENT_QUOTES, 'UTF-8')?>">
            <div class="ulif-product-cover-stage">
                <div class="ulif-product-cover-frame">
                    <img class="ulif-product-cover" src="<?=htmlspecialchars($product_image, ENT_QUOTES, 'UTF-8')?>" alt="<?=htmlspecialchars($product_title, ENT_QUOTES, 'UTF-8')?>" fetchpriority="high">
                </div>
            </div>

            <div class="ulif-product-hero-content">
                <span class="ulif-learning-pill ulif-product-category">
                    <i class="fa fa-bookmark-o" aria-hidden="true"></i>
                    <?=htmlspecialchars($product_category, ENT_QUOTES, 'UTF-8')?>
                </span>
                <h1 id="product-title"><?=htmlspecialchars($product_title, ENT_QUOTES, 'UTF-8')?></h1>
                <p class="ulif-product-author">
                    <span aria-hidden="true">TG</span>
                    <?=htmlspecialchars(t('by'), ENT_QUOTES, 'UTF-8')?> <strong>T. G. SONFFO</strong>
                </p>
                <?php if ($product_description !== ''): ?>
                    <p class="ulif-product-summary"><?=htmlspecialchars($product_description, ENT_QUOTES, 'UTF-8')?></p>
                <?php endif; ?>

                <div class="ulif-product-actions" aria-label="<?=htmlspecialchars(t('product_actions'), ENT_QUOTES, 'UTF-8')?>">
                    <a class="ulif-learning-primary" href="<?=htmlspecialchars($product_follow_url, ENT_QUOTES, 'UTF-8')?>">
                        <i class="fa fa-play" aria-hidden="true"></i>
                        <span><?=htmlspecialchars(t('product_start'), ENT_QUOTES, 'UTF-8')?></span>
                    </a>
                    <button type="button" class="ulif-learning-icon-button" data-favorite-button aria-pressed="false" aria-label="<?=htmlspecialchars(t('product_add_favorite'), ENT_QUOTES, 'UTF-8')?>">
                        <i class="fa fa-heart-o" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="ulif-learning-icon-button" data-share-button aria-label="<?=htmlspecialchars(t('product_share'), ENT_QUOTES, 'UTF-8')?>">
                        <i class="fa fa-share-alt" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="ulif-product-quick-stats">
                    <div class="ulif-product-quick-stat">
                        <span><i class="fa fa-clock-o" aria-hidden="true"></i></span>
                        <span><strong><?=htmlspecialchars($product_duration, ENT_QUOTES, 'UTF-8')?> h</strong><small><?=htmlspecialchars(t('product_duration'), ENT_QUOTES, 'UTF-8')?></small></span>
                    </div>
                    <div class="ulif-product-quick-stat">
                        <span><i class="fa fa-list-ul" aria-hidden="true"></i></span>
                        <span><strong><?=$product_lesson_count?></strong><small><?=htmlspecialchars($product_lesson_count === 1 ? t('product_lesson') : t('product_lessons'), ENT_QUOTES, 'UTF-8')?></small></span>
                    </div>
                    <div class="ulif-product-quick-stat">
                        <span><i class="fa <?=$product_is_free ? 'fa-unlock-alt' : 'fa-star'?>" aria-hidden="true"></i></span>
                        <span><strong><?=htmlspecialchars($product_is_free ? t('library_free') : t('library_subscription'), ENT_QUOTES, 'UTF-8')?></strong><small><?=htmlspecialchars(t('product_access'), ENT_QUOTES, 'UTF-8')?></small></span>
                    </div>
                </div>
            </div>
        </section>

        <div class="ulif-product-content-grid">
            <div class="ulif-product-main-column">
                <article class="ulif-product-card">
                    <header class="ulif-product-card-header">
                        <div>
                            <span class="ulif-learning-eyebrow"><?=htmlspecialchars(t('product_about_kicker'), ENT_QUOTES, 'UTF-8')?></span>
                            <h2><?=htmlspecialchars(t('product_about'), ENT_QUOTES, 'UTF-8')?></h2>
                        </div>
                    </header>
                    <p class="ulif-product-description"><?=htmlspecialchars($product_long_description !== '' ? $product_long_description : t('product_no_description'), ENT_QUOTES, 'UTF-8')?></p>
                </article>

                <article class="ulif-product-card">
                    <header class="ulif-product-card-header">
                        <div>
                            <span class="ulif-learning-eyebrow"><?=htmlspecialchars(t('product_program_kicker'), ENT_QUOTES, 'UTF-8')?></span>
                            <h2><?=htmlspecialchars(t('product_program_title'), ENT_QUOTES, 'UTF-8')?></h2>
                            <p><?=$product_lesson_count?> <?=htmlspecialchars($product_lesson_count === 1 ? t('product_lesson') : t('product_lessons'), ENT_QUOTES, 'UTF-8')?></p>
                        </div>
                    </header>

                    <?php if (!empty($product_lessons)): ?>
                        <ol class="ulif-product-lessons" id="product-program">
                            <?php foreach ($product_lessons as $lesson_index => $product_lesson): ?>
                                <?php
                                $lesson_number = $lesson_index + 1;
                                $lesson_title = !empty($product_lesson->titre) ? trim((string) $product_lesson->titre) : t('product_lesson') . ' ' . $lesson_number;
                                $lesson_preview_url = !empty($product_lesson->t_pdf) ? $product_safe_content_url($product_lesson->t_pdf) : '';
                                $lesson_has_preview = $lesson_number <= 2 && $lesson_preview_url !== '';
                                $lesson_modal_id = 'product-lesson-modal-' . $lesson_number;
                                ?>
                                <li class="ulif-product-lesson">
                                    <span class="ulif-product-lesson-number"><?=str_pad((string) $lesson_number, 2, '0', STR_PAD_LEFT)?></span>
                                    <span class="ulif-product-lesson-copy">
                                        <strong><?=htmlspecialchars($lesson_title, ENT_QUOTES, 'UTF-8')?></strong>
                                        <small><?=htmlspecialchars($lesson_has_preview ? t('product_preview_available') : t('product_preview_locked'), ENT_QUOTES, 'UTF-8')?></small>
                                    </span>
                                    <button type="button" class="ulif-product-lesson-action<?=$lesson_has_preview ? '' : ' is-locked'?>" data-toggle="modal" data-target="#<?=htmlspecialchars($lesson_modal_id, ENT_QUOTES, 'UTF-8')?>" <?=$lesson_has_preview ? 'data-lesson-preview-url="' . htmlspecialchars($lesson_preview_url, ENT_QUOTES, 'UTF-8') . '"' : ''?> aria-label="<?=htmlspecialchars($lesson_has_preview ? t('product_preview') : t('product_locked'), ENT_QUOTES, 'UTF-8')?>">
                                        <i class="fa <?=$lesson_has_preview ? 'fa-play' : 'fa-lock'?>" aria-hidden="true"></i>
                                    </button>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    <?php else: ?>
                        <div class="ulif-courses-empty">
                            <span aria-hidden="true"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'book')); ?></span>
                            <h2><?=htmlspecialchars(t('product_no_lessons'), ENT_QUOTES, 'UTF-8')?></h2>
                            <p><?=htmlspecialchars(t('product_no_lessons_copy'), ENT_QUOTES, 'UTF-8')?></p>
                        </div>
                    <?php endif; ?>
                </article>
            </div>

            <aside class="ulif-product-side-column" aria-label="<?=htmlspecialchars(t('product_details'), ENT_QUOTES, 'UTF-8')?>">
                <section class="ulif-product-card">
                    <header class="ulif-product-card-header">
                        <div>
                            <span class="ulif-learning-eyebrow"><?=htmlspecialchars(t('product_details_kicker'), ENT_QUOTES, 'UTF-8')?></span>
                            <h2><?=htmlspecialchars(t('product_details'), ENT_QUOTES, 'UTF-8')?></h2>
                        </div>
                    </header>
                    <ul class="ulif-product-facts">
                        <li class="ulif-product-fact">
                            <span class="ulif-product-fact-icon"><i class="fa fa-users" aria-hidden="true"></i></span>
                            <span class="ulif-product-fact-copy"><small><?=htmlspecialchars(t('students'), ENT_QUOTES, 'UTF-8')?></small><strong><?=$product_students?></strong></span>
                        </li>
                        <li class="ulif-product-fact">
                            <span class="ulif-product-fact-icon"><i class="fa fa-clock-o" aria-hidden="true"></i></span>
                            <span class="ulif-product-fact-copy"><small><?=htmlspecialchars(t('product_duration'), ENT_QUOTES, 'UTF-8')?></small><strong><?=htmlspecialchars($product_duration, ENT_QUOTES, 'UTF-8')?> h</strong></span>
                        </li>
                        <li class="ulif-product-fact">
                            <span class="ulif-product-fact-icon"><i class="fa fa-globe" aria-hidden="true"></i></span>
                            <span class="ulif-product-fact-copy"><small><?=htmlspecialchars(t('product_format'), ENT_QUOTES, 'UTF-8')?></small><strong><?=htmlspecialchars(t('online'), ENT_QUOTES, 'UTF-8')?></strong></span>
                        </li>
                        <li class="ulif-product-fact">
                            <span class="ulif-product-fact-icon"><i class="fa fa-certificate" aria-hidden="true"></i></span>
                            <span class="ulif-product-fact-copy"><small><?=htmlspecialchars(t('product_prerequisite'), ENT_QUOTES, 'UTF-8')?></small><strong><?=htmlspecialchars(trim(t('no_prerequiste')), ENT_QUOTES, 'UTF-8')?></strong></span>
                        </li>
                        <li class="ulif-product-fact">
                            <span class="ulif-product-fact-icon"><i class="fa fa-calendar" aria-hidden="true"></i></span>
                            <span class="ulif-product-fact-copy"><small><?=htmlspecialchars(t('product_published'), ENT_QUOTES, 'UTF-8')?></small><strong><?=htmlspecialchars($product_published_at, ENT_QUOTES, 'UTF-8')?></strong></span>
                        </li>
                    </ul>
                </section>

                <section class="ulif-product-card">
                    <header class="ulif-product-card-header">
                        <div>
                            <span class="ulif-learning-eyebrow"><?=htmlspecialchars(t('product_formats_kicker'), ENT_QUOTES, 'UTF-8')?></span>
                            <h2><?=htmlspecialchars(t('product_formats'), ENT_QUOTES, 'UTF-8')?></h2>
                            <p><?=htmlspecialchars(t('product_formats_copy'), ENT_QUOTES, 'UTF-8')?></p>
                        </div>
                    </header>
                    <div class="ulif-product-formats">
                        <?php foreach ($product_formats as $product_format): ?>
                            <?php if ($product_format['external'] && $product_format['url'] !== ''): ?>
                                <a class="ulif-product-format" href="<?=htmlspecialchars($product_format['url'], ENT_QUOTES, 'UTF-8')?>" target="_blank" rel="noopener noreferrer">
                                    <span><i class="fa <?=htmlspecialchars($product_format['icon'], ENT_QUOTES, 'UTF-8')?>" aria-hidden="true"></i></span>
                                    <span><strong><?=htmlspecialchars($product_format['label'], ENT_QUOTES, 'UTF-8')?></strong><small><?=htmlspecialchars(t('product_open'), ENT_QUOTES, 'UTF-8')?></small></span>
                                </a>
                            <?php elseif (!$product_format['external'] && $product_format['url'] !== ''): ?>
                                <button type="button" class="ulif-product-format" data-format-preview data-preview-type="<?=htmlspecialchars($product_format['type'], ENT_QUOTES, 'UTF-8')?>" data-preview-label="<?=htmlspecialchars($product_format['label'], ENT_QUOTES, 'UTF-8')?>" data-preview-url="<?=htmlspecialchars($product_format['url'], ENT_QUOTES, 'UTF-8')?>" data-toggle="modal" data-target="#product-format-preview">
                                    <span><i class="fa <?=htmlspecialchars($product_format['icon'], ENT_QUOTES, 'UTF-8')?>" aria-hidden="true"></i></span>
                                    <span><strong><?=htmlspecialchars($product_format['label'], ENT_QUOTES, 'UTF-8')?></strong><small><?=htmlspecialchars(t('product_preview'), ENT_QUOTES, 'UTF-8')?></small></span>
                                </button>
                            <?php else: ?>
                                <span class="ulif-product-format is-disabled" aria-disabled="true">
                                    <span><i class="fa <?=htmlspecialchars($product_format['icon'], ENT_QUOTES, 'UTF-8')?>" aria-hidden="true"></i></span>
                                    <span><strong><?=htmlspecialchars($product_format['label'], ENT_QUOTES, 'UTF-8')?></strong><small><?=htmlspecialchars(!empty($product_format['available']) ? t('product_in_course') : t('product_unavailable'), ENT_QUOTES, 'UTF-8')?></small></span>
                                </span>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </section>
            </aside>
        </div>

        <?php if (!empty($product_related)): ?>
            <section class="ulif-product-related" aria-labelledby="product-related-title">
                <header class="ulif-product-related-header">
                    <div>
                        <span class="ulif-learning-eyebrow"><?=htmlspecialchars(t('product_related_kicker'), ENT_QUOTES, 'UTF-8')?></span>
                        <h2 id="product-related-title"><?=htmlspecialchars(t('product_related'), ENT_QUOTES, 'UTF-8')?></h2>
                        <p><?=htmlspecialchars(t('product_related_copy'), ENT_QUOTES, 'UTF-8')?></p>
                    </div>
                    <a class="ulif-learning-secondary" href="<?=htmlspecialchars($product_back_url, ENT_QUOTES, 'UTF-8')?>"><?=htmlspecialchars(t('check_courses'), ENT_QUOTES, 'UTF-8')?></a>
                </header>
                <div class="ulif-product-related-grid">
                    <?php foreach ($product_related as $related_item): ?>
                        <?php
                        $related_title = trim((string) $related_item->titre_module);
                        $related_image = !empty($related_item->img_module) ? trim((string) $related_item->img_module) : base_url() . 'applogo.jpg';
                        if (!preg_match('#^(?:https?:)?//#i', $related_image) && strpos($related_image, 'data:') !== 0) {
                            $related_image = base_url() . ltrim($related_image, '/');
                        }
                        $related_url = base_url() . $lg . '/product/' . rawurlencode((string) $related_item->data_id);
                        ?>
                        <a class="ulif-related-card" href="<?=htmlspecialchars($related_url, ENT_QUOTES, 'UTF-8')?>">
                            <img src="<?=htmlspecialchars($related_image, ENT_QUOTES, 'UTF-8')?>" alt="" loading="lazy" decoding="async">
                            <span class="ulif-related-card-copy">
                                <small><?=htmlspecialchars(!empty($related_item->libelle_cat) ? $related_item->libelle_cat : $product_category, ENT_QUOTES, 'UTF-8')?></small>
                                <strong><?=htmlspecialchars($related_title, ENT_QUOTES, 'UTF-8')?></strong>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </div>

    <div class="ulif-product-mobile-actions" aria-label="<?=htmlspecialchars(t('product_actions'), ENT_QUOTES, 'UTF-8')?>">
        <a class="ulif-learning-primary" href="<?=htmlspecialchars($product_follow_url, ENT_QUOTES, 'UTF-8')?>">
            <i class="fa fa-play" aria-hidden="true"></i>
            <span><?=htmlspecialchars(t('product_start'), ENT_QUOTES, 'UTF-8')?></span>
        </a>
        <button type="button" class="ulif-learning-icon-button" data-favorite-button aria-pressed="false" aria-label="<?=htmlspecialchars(t('product_add_favorite'), ENT_QUOTES, 'UTF-8')?>"><i class="fa fa-heart-o" aria-hidden="true"></i></button>
        <button type="button" class="ulif-learning-icon-button" data-share-button aria-label="<?=htmlspecialchars(t('product_share'), ENT_QUOTES, 'UTF-8')?>"><i class="fa fa-share-alt" aria-hidden="true"></i></button>
    </div>
</main>

<?php foreach ($product_lessons as $lesson_index => $product_lesson): ?>
    <?php
    $lesson_number = $lesson_index + 1;
    $lesson_title = !empty($product_lesson->titre) ? trim((string) $product_lesson->titre) : t('product_lesson') . ' ' . $lesson_number;
    $lesson_preview_url = !empty($product_lesson->t_pdf) ? $product_safe_content_url($product_lesson->t_pdf) : '';
    $lesson_has_preview = $lesson_number <= 2 && $lesson_preview_url !== '';
    $lesson_modal_id = 'product-lesson-modal-' . $lesson_number;
    ?>
    <div class="modal fade ulif-product-lesson-modal" id="<?=htmlspecialchars($lesson_modal_id, ENT_QUOTES, 'UTF-8')?>" tabindex="-1" role="dialog" aria-labelledby="<?=htmlspecialchars($lesson_modal_id, ENT_QUOTES, 'UTF-8')?>-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content ulif-product-preview-modal">
                <div class="modal-header">
                    <h2 class="modal-title" id="<?=htmlspecialchars($lesson_modal_id, ENT_QUOTES, 'UTF-8')?>-title"><?=htmlspecialchars($lesson_title, ENT_QUOTES, 'UTF-8')?></h2>
                    <button type="button" class="close" data-dismiss="modal" aria-label="<?=htmlspecialchars(t('close'), ENT_QUOTES, 'UTF-8')?>"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <?php if ($lesson_has_preview): ?>
                        <div class="ulif-product-preview-body is-frame">
                            <iframe class="ulif-product-preview-frame" title="<?=htmlspecialchars($lesson_title, ENT_QUOTES, 'UTF-8')?>" data-lesson-frame sandbox="allow-scripts allow-forms allow-popups allow-presentation" referrerpolicy="strict-origin-when-cross-origin" allow="fullscreen" loading="lazy"></iframe>
                        </div>
                    <?php else: ?>
                        <p class="ulif-product-locked-copy"><i class="fa fa-lock" aria-hidden="true"></i><br><?=htmlspecialchars(t('product_locked_copy'), ENT_QUOTES, 'UTF-8')?></p>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="ulif-learning-secondary" data-dismiss="modal"><?=htmlspecialchars(t('close'), ENT_QUOTES, 'UTF-8')?></button>
                    <a class="ulif-learning-primary" href="<?=htmlspecialchars($product_follow_url, ENT_QUOTES, 'UTF-8')?>"><?=htmlspecialchars(t('product_start'), ENT_QUOTES, 'UTF-8')?></a>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<div class="modal fade" id="product-format-preview" tabindex="-1" role="dialog" aria-labelledby="product-format-preview-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content ulif-product-preview-modal">
            <div class="modal-header">
                <h2 class="modal-title" id="product-format-preview-title"><?=htmlspecialchars(t('product_preview'), ENT_QUOTES, 'UTF-8')?></h2>
                <button type="button" class="close" data-dismiss="modal" data-format-preview-close aria-label="<?=htmlspecialchars(t('close'), ENT_QUOTES, 'UTF-8')?>"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body p-0">
                <div id="product-preview-body" class="ulif-product-preview-body is-frame">
                    <iframe id="product-preview-frame" class="ulif-product-preview-frame" title="<?=htmlspecialchars(t('product_preview'), ENT_QUOTES, 'UTF-8')?>" sandbox="allow-scripts allow-forms allow-popups allow-presentation" referrerpolicy="strict-origin-when-cross-origin" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
                    <video id="product-video-player" class="ulif-product-video-player" controls playsinline preload="metadata" controlsList="nodownload"></video>
                    <audio id="product-audio-player" class="ulif-product-audio-player" controls preload="metadata" controlsList="nodownload"></audio>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="ulif-learning-secondary" data-dismiss="modal" data-format-preview-close><?=htmlspecialchars(t('close'), ENT_QUOTES, 'UTF-8')?></button>
            </div>
        </div>
    </div>
</div>

<div class="ulif-product-share-layer" id="product-share-layer" hidden>
    <button type="button" class="ulif-product-share-backdrop" data-share-close tabindex="-1" aria-label="<?=htmlspecialchars(t('close'), ENT_QUOTES, 'UTF-8')?>"></button>
    <section class="ulif-product-share-panel" role="dialog" aria-modal="true" aria-labelledby="product-share-title">
        <header class="ulif-product-share-panel-header">
            <div class="ulif-product-share-preview">
                <img src="<?=htmlspecialchars($product_image, ENT_QUOTES, 'UTF-8')?>" alt="" aria-hidden="true">
                <div><h2 id="product-share-title"><?=htmlspecialchars(t('product_share_title'), ENT_QUOTES, 'UTF-8')?></h2><p><?=htmlspecialchars(t('product_share_copy'), ENT_QUOTES, 'UTF-8')?></p></div>
            </div>
            <button type="button" class="ulif-product-share-close" data-share-close aria-label="<?=htmlspecialchars(t('close'), ENT_QUOTES, 'UTF-8')?>"><i class="fa fa-times" aria-hidden="true"></i></button>
        </header>
        <div class="ulif-product-share-grid">
            <a class="ulif-product-share-option" href="https://api.whatsapp.com/send?text=<?=rawurlencode($product_title . ' — ' . $product_url)?>" target="_blank" rel="noopener noreferrer"><span><i class="fa fa-whatsapp" aria-hidden="true"></i></span>WhatsApp</a>
            <a class="ulif-product-share-option" href="https://www.facebook.com/sharer/sharer.php?u=<?=rawurlencode($product_url)?>" target="_blank" rel="noopener noreferrer"><span><i class="fa fa-facebook" aria-hidden="true"></i></span>Facebook</a>
            <a class="ulif-product-share-option" href="https://twitter.com/intent/tweet?url=<?=rawurlencode($product_url)?>&text=<?=rawurlencode($product_title)?>" target="_blank" rel="noopener noreferrer"><span><i class="fa fa-twitter" aria-hidden="true"></i></span>X</a>
            <button type="button" class="ulif-product-share-option" data-copy-product-link><span><i class="fa fa-link" aria-hidden="true"></i></span><?=htmlspecialchars(t('product_copy_link'), ENT_QUOTES, 'UTF-8')?></button>
        </div>
    </section>
</div>

<div class="ulif-product-toast" id="product-action-toast" role="status" aria-live="polite">
    <i class="fa fa-check-circle" aria-hidden="true"></i>
    <span></span>
</div>

<script>
(function () {
    var product = {
        id: <?=json_encode((string) $module->data_id)?>,
        moduleId: <?=json_encode((string) $module->id_module)?>,
        title: <?=json_encode($product_title)?>,
        description: <?=json_encode($product_description)?>,
        image: <?=json_encode($product_image)?>,
        url: <?=json_encode($product_url)?>
    };
    var copy = {
        favoriteAdd: <?=json_encode(t('product_add_favorite'))?>,
        favoriteRemove: <?=json_encode(t('product_remove_favorite'))?>,
        favoriteAdded: <?=json_encode(t('product_favorite_added'))?>,
        favoriteRemoved: <?=json_encode(t('product_favorite_removed'))?>,
        linkCopied: <?=json_encode(t('product_link_copied'))?>,
        preview: <?=json_encode(t('product_preview'))?>
    };
    var favoriteStorageKey = 'ulif:favorites:v1:' + <?=json_encode($product_favorite_owner)?>;
    var guestFavoriteStorageKey = 'ulif:favorites:v1:guest';
    var shareLayer = document.getElementById('product-share-layer');
    var shareButtons = document.querySelectorAll('[data-share-button]');
    var favoriteButtons = document.querySelectorAll('[data-favorite-button]');
    var toast = document.getElementById('product-action-toast');
    var toastTimer = null;
    var shareImageFile = null;
    var lastShareTrigger = null;

    function showToast(message) {
        if (!toast) { return; }
        toast.querySelector('span').textContent = message;
        toast.classList.add('is-visible');
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(function () { toast.classList.remove('is-visible'); }, 2600);
    }

    function readFavorites() {
        try {
            var parsed = JSON.parse(window.localStorage.getItem(favoriteStorageKey) || '[]');
            return Array.isArray(parsed) ? parsed : [];
        } catch (error) {
            return [];
        }
    }

    function writeFavorites(favorites) {
        try {
            window.localStorage.setItem(favoriteStorageKey, JSON.stringify(favorites));
            return true;
        } catch (error) {
            return false;
        }
    }

    function migrateGuestFavorites() {
        if (favoriteStorageKey === guestFavoriteStorageKey) { return; }
        try {
            var guestFavorites = JSON.parse(window.localStorage.getItem(guestFavoriteStorageKey) || '[]');
            var accountFavorites = readFavorites();
            if (!Array.isArray(guestFavorites) || guestFavorites.length === 0) { return; }
            guestFavorites.forEach(function (guestFavorite) {
                var alreadySaved = accountFavorites.some(function (favorite) { return String(favorite.id) === String(guestFavorite.id); });
                if (!alreadySaved) { accountFavorites.push(guestFavorite); }
            });
            if (writeFavorites(accountFavorites)) { window.localStorage.removeItem(guestFavoriteStorageKey); }
        } catch (error) {
            return;
        }
    }

    function isFavorite() {
        return readFavorites().some(function (favorite) { return String(favorite.id) === String(product.id); });
    }

    function syncFavoriteButtons(active) {
        Array.prototype.forEach.call(favoriteButtons, function (button) {
            button.classList.toggle('is-active', active);
            button.setAttribute('aria-pressed', active ? 'true' : 'false');
            button.setAttribute('aria-label', active ? copy.favoriteRemove : copy.favoriteAdd);
        });
    }

    function toggleFavorite() {
        var favorites = readFavorites();
        var active = favorites.some(function (favorite) { return String(favorite.id) === String(product.id); });
        if (active) {
            favorites = favorites.filter(function (favorite) { return String(favorite.id) !== String(product.id); });
        } else {
            favorites.push({
                id: product.id,
                moduleId: product.moduleId,
                title: product.title,
                image: product.image,
                url: product.url,
                addedAt: new Date().toISOString()
            });
        }
        if (writeFavorites(favorites)) {
            syncFavoriteButtons(!active);
            showToast(active ? copy.favoriteRemoved : copy.favoriteAdded);
        }
    }

    function openShareLayer() {
        if (!shareLayer) { return; }
        shareLayer.hidden = false;
        document.body.style.overflow = 'hidden';
        var closeButton = shareLayer.querySelector('.ulif-product-share-close');
        if (closeButton) { closeButton.focus(); }
    }

    function closeShareLayer() {
        if (!shareLayer) { return; }
        shareLayer.hidden = true;
        document.body.style.overflow = '';
        if (lastShareTrigger && document.documentElement.contains(lastShareTrigger)) {
            lastShareTrigger.focus();
        }
    }

    function getImageExtension(blob) {
        if (blob.type === 'image/png') { return 'png'; }
        if (blob.type === 'image/webp') { return 'webp'; }
        return 'jpg';
    }

    async function getShareImageFile() {
        if (!window.fetch || !window.File || !product.image) { return null; }
        try {
            var response = await window.fetch(product.image, { credentials: 'same-origin' });
            if (!response.ok) { return null; }
            var blob = await response.blob();
            if (blob.type.indexOf('image/') !== 0) { return null; }
            return new File([blob], 'couverture-ulif.' + getImageExtension(blob), { type: blob.type });
        } catch (error) {
            return null;
        }
    }

    async function shareProduct(event) {
        lastShareTrigger = event && event.currentTarget ? event.currentTarget : document.activeElement;
        if (!navigator.share) {
            openShareLayer();
            return;
        }

        var payload = { title: product.title, text: product.description, url: product.url };
        if (shareImageFile && navigator.canShare && navigator.canShare({ files: [shareImageFile] })) {
            payload.files = [shareImageFile];
        }

        try {
            await navigator.share(payload);
        } catch (error) {
            if (!error || error.name !== 'AbortError') { openShareLayer(); }
        }
    }

    function copyProductLink() {
        var fallbackCopy = function () {
            var input = document.createElement('textarea');
            input.value = product.url;
            input.setAttribute('readonly', 'readonly');
            input.style.position = 'fixed';
            input.style.opacity = '0';
            document.body.appendChild(input);
            input.select();
            document.execCommand('copy');
            document.body.removeChild(input);
        };

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(product.url).catch(fallbackCopy);
        } else {
            fallbackCopy();
        }
        closeShareLayer();
        showToast(copy.linkCopied);
    }

    Array.prototype.forEach.call(favoriteButtons, function (button) { button.addEventListener('click', toggleFavorite); });
    Array.prototype.forEach.call(shareButtons, function (button) { button.addEventListener('click', shareProduct); });
    Array.prototype.forEach.call(document.querySelectorAll('[data-share-close]'), function (button) { button.addEventListener('click', closeShareLayer); });
    Array.prototype.forEach.call(document.querySelectorAll('[data-copy-product-link]'), function (button) { button.addEventListener('click', copyProductLink); });
    document.addEventListener('keydown', function (event) {
        if (!shareLayer || shareLayer.hidden) { return; }
        if (event.key === 'Escape') {
            closeShareLayer();
            return;
        }
        if (event.key !== 'Tab') { return; }
        var sharePanel = shareLayer.querySelector('.ulif-product-share-panel');
        var focusable = sharePanel ? sharePanel.querySelectorAll('a[href], button:not([disabled]):not([tabindex="-1"])') : [];
        if (!focusable.length) { return; }
        var first = focusable[0];
        var last = focusable[focusable.length - 1];
        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });
    migrateGuestFavorites();
    syncFavoriteButtons(isFavorite());
    getShareImageFile().then(function (file) { shareImageFile = file; });

    function normalizeDrivePreviewUrl(url) {
        url = (url || '').toString().trim();
        if (url.indexOf('drive.google.com/file/') >= 0 && url.indexOf('/preview') < 0) {
            return url.replace(/\/view(?:\?.*)?$/, '/preview');
        }
        return url;
    }

    function getYouTubeEmbedUrl(url) {
        var match = (url || '').match(/[?&]v=([^&]+)/) || (url || '').match(/youtu\.be\/([^?&]+)/) || (url || '').match(/youtube\.com\/shorts\/([^?&]+)/);
        return match && match[1] ? 'https://www.youtube.com/embed/' + match[1] : '';
    }

    function getExtension(url) {
        var match = (url || '').split('?')[0].split('#')[0].match(/\.([a-z0-9]+)$/i);
        return match && match[1] ? match[1].toLowerCase() : '';
    }

    function resetFormatPreview() {
        var body = document.getElementById('product-preview-body');
        var frame = document.getElementById('product-preview-frame');
        var video = document.getElementById('product-video-player');
        var audio = document.getElementById('product-audio-player');
        if (frame) { frame.src = ''; }
        [video, audio].forEach(function (player) {
            if (!player) { return; }
            player.pause();
            player.onerror = null;
            player.removeAttribute('src');
            player.load();
        });
        if (body) { body.className = 'ulif-product-preview-body is-frame'; }
    }

    function setFramePreview(url, type) {
        var frame = document.getElementById('product-preview-frame');
        var normalized = normalizeDrivePreviewUrl(url);
        if (type === 'pptx' && normalized.indexOf('docs.google.com/presentation/') < 0 && normalized.indexOf('drive.google.com/file/') < 0) {
            normalized = 'https://view.officeapps.live.com/op/embed.aspx?src=' + encodeURIComponent(normalized);
        }
        if (frame) { frame.src = normalized; }
    }

    function prepareFormatPreview(button) {
        resetFormatPreview();
        var type = button.getAttribute('data-preview-type') || 'pdf';
        var url = button.getAttribute('data-preview-url') || '';
        var label = button.getAttribute('data-preview-label') || copy.preview;
        var body = document.getElementById('product-preview-body');
        var frame = document.getElementById('product-preview-frame');
        var video = document.getElementById('product-video-player');
        var audio = document.getElementById('product-audio-player');
        var title = document.getElementById('product-format-preview-title');
        if (title) { title.textContent = copy.preview + ' — ' + label; }
        if (!body || !url) { return; }

        if (type === 'video') {
            var youtubeUrl = getYouTubeEmbedUrl(url);
            var videoExtension = getExtension(url);
            if (youtubeUrl || url.indexOf('drive.google.com/file/') >= 0 || ['mp4', 'webm', 'ogg', 'ogv', 'mov', 'm4v'].indexOf(videoExtension) < 0) {
                body.className = 'ulif-product-preview-body is-frame';
                if (frame) { frame.src = youtubeUrl || normalizeDrivePreviewUrl(url); }
            } else if (video) {
                body.className = 'ulif-product-preview-body is-video';
                video.onerror = function () {
                    body.className = 'ulif-product-preview-body is-video is-fallback';
                    if (frame) { frame.src = normalizeDrivePreviewUrl(url); }
                };
                video.src = url;
                video.load();
            }
        } else if (type === 'audio') {
            var audioExtension = getExtension(url);
            if (url.indexOf('drive.google.com/file/') >= 0 || ['mp3', 'm4a', 'aac', 'wav', 'ogg', 'oga', 'webm'].indexOf(audioExtension) < 0) {
                body.className = 'ulif-product-preview-body is-frame';
                if (frame) { frame.src = normalizeDrivePreviewUrl(url); }
            } else if (audio) {
                body.className = 'ulif-product-preview-body is-audio';
                audio.onerror = function () {
                    body.className = 'ulif-product-preview-body is-audio is-fallback';
                    if (frame) { frame.src = normalizeDrivePreviewUrl(url); }
                };
                audio.src = url;
                audio.load();
            }
        } else {
            body.className = 'ulif-product-preview-body is-frame';
            setFramePreview(url, type);
        }
    }

    Array.prototype.forEach.call(document.querySelectorAll('[data-format-preview]'), function (button) {
        button.addEventListener('click', function () { prepareFormatPreview(button); });
    });
    Array.prototype.forEach.call(document.querySelectorAll('[data-format-preview-close]'), function (button) { button.addEventListener('click', resetFormatPreview); });
    Array.prototype.forEach.call(document.querySelectorAll('[data-lesson-preview-url]'), function (button) {
        button.addEventListener('click', function () {
            var modalSelector = button.getAttribute('data-target');
            var modal = modalSelector ? document.querySelector(modalSelector) : null;
            var frame = modal ? modal.querySelector('[data-lesson-frame]') : null;
            if (frame && !frame.getAttribute('src')) { frame.src = normalizeDrivePreviewUrl(button.getAttribute('data-lesson-preview-url')); }
        });
    });

    window.addEventListener('load', function () {
        if (window.jQuery) {
            window.jQuery('#product-format-preview').on('hidden.bs.modal', resetFormatPreview);
        }
    });
}());
</script>
