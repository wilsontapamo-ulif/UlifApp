<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$reader_lessons = isset($lessons) && is_array($lessons) ? array_values($lessons) : array();
$reader_lesson_count = count($reader_lessons);
$reader_position = isset($lesson->position) ? (int) $lesson->position : 1;
$reader_previous_lesson = null;
$reader_next_lesson = null;
foreach ($reader_lessons as $reader_lesson_index => $reader_lesson_candidate) {
    if ((int) $reader_lesson_candidate->position !== $reader_position) { continue; }
    if ($reader_lesson_index > 0) { $reader_previous_lesson = $reader_lessons[$reader_lesson_index - 1]; }
    if ($reader_lesson_index + 1 < $reader_lesson_count) { $reader_next_lesson = $reader_lessons[$reader_lesson_index + 1]; }
    break;
}
$reader_lesson_url = function ($reader_lesson_item) use ($module, $lg) {
    return base_url() . $lg . '/l/' . rawurlencode((string) $module->id_module) . '/' . rawurlencode((string) $reader_lesson_item->position) . '/1';
};
$reader_progress = $reader_lesson_count > 0
    ? min(100, (int) round(($reader_position / $reader_lesson_count) * 100))
    : 0;
$reader_title = trim((string) localized_db_field($module, 'titre_module'));
$reader_lesson_title = trim((string) localized_db_field($lesson, 'titre'));
$reader_description_source = !empty($module->description_module)
    ? localized_db_field($module, 'description_module')
    : (!empty($module->resume_module) ? localized_db_field($module, 'resume_module') : '');
$reader_description = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $reader_description_source), ENT_QUOTES, 'UTF-8')));
if ($reader_description === '') {
    $reader_description = t("follow_default_desc");
}
$reader_duration = !empty($module->duree)
    ? (is_numeric($module->duree) ? rtrim(rtrim(number_format((float) $module->duree, 1, '.', ''), '0'), '.') : (string) $module->duree)
    : '—';

$reader_safe_url = function ($value) {
    $url = trim(html_entity_decode((string) $value, ENT_QUOTES, 'UTF-8'));
    if ($url === '') { return ''; }
    if (strpos($url, '//') === 0) { $url = 'https:' . $url; }
    if (preg_match('#^[a-z][a-z0-9+.-]*:#i', $url)) {
        return (preg_match('#^https?://#i', $url) && filter_var($url, FILTER_VALIDATE_URL)) ? $url : '';
    }
    return base_url() . ltrim($url, '/');
};

$reader_formats = array(
    array('type' => 'video', 'label' => t("follow_format_video"), 'icon' => 'fa-play-circle', 'url' => $reader_safe_url($lesson->t_video)),
    array('type' => 'pdf', 'label' => t("follow_format_pdf"), 'icon' => 'fa-file-pdf-o', 'url' => $reader_safe_url($lesson->t_pdf)),
    array('type' => 'audio', 'label' => t("follow_format_audio"), 'icon' => 'fa-headphones', 'url' => $reader_safe_url($lesson->t_audio)),
    array('type' => 'pptx', 'label' => t("follow_format_ppt"), 'icon' => 'fa-file-powerpoint-o', 'url' => $reader_safe_url($lesson->t_pptx)),
);

if (!empty($module->t_ebook)) {
    $reader_epub_path = parse_url((string) $module->t_ebook, PHP_URL_PATH);
    $reader_epub_filename = basename($reader_epub_path ? $reader_epub_path : (string) $module->t_ebook);
    if ($reader_epub_filename !== '') {
        $reader_formats[] = array(
            'type' => 'epub',
            'label' => 'EPUB',
            'icon' => 'fa-book',
            'url' => site_url('ebook/serve?f=' . urlencode($reader_epub_filename)),
        );
    }
}

$reader_available_formats = array();
foreach ($reader_formats as $reader_format) {
    if ($reader_format['url'] !== '') { $reader_available_formats[] = $reader_format; }
}
$reader_initial_format = !empty($reader_available_formats) ? $reader_available_formats[0]['type'] : '';
$reader_initials = '';
if (!empty($user->prenom)) { $reader_initials .= substr($user->prenom, 0, 1); }
if (!empty($user->nom)) { $reader_initials .= substr($user->nom, 0, 1); }
if ($reader_initials === '') { $reader_initials = 'U'; }
$reader_initials = strtoupper($reader_initials);
$reader_comments_enabled = false;
?>

<link rel="stylesheet" href="<?=import_url('css/course-reader.css')?>?v=20260731a">

<main class="ulif-reader-page offset-md-2 col-sm-12 col-md-10" id="course-reader" data-initial-format="<?=htmlspecialchars($reader_initial_format, ENT_QUOTES, 'UTF-8')?>" data-media-proxy-url="<?=htmlspecialchars(base_url().'media_proxy.php', ENT_QUOTES, 'UTF-8')?>">
    <div class="ulif-reader-mobile-toolbar d-md-none">
        <a href="<?=site_url('u/courses')?>" class="ulif-reader-mobile-back" aria-label="<?=t("follow_back_trainings")?>"><i class="fa fa-arrow-left" aria-hidden="true"></i></a>
        <div><small><?=t("follow_lesson_on")?> <?=$reader_position?> <?=t("follow_lesson_of")?> <?=$reader_lesson_count?></small><strong><?=htmlspecialchars($reader_lesson_title, ENT_QUOTES, 'UTF-8')?></strong></div>
        <button type="button" class="ulif-reader-outline-toggle" data-reader-outline-toggle aria-controls="course-outline" aria-expanded="false">
            <i class="fa fa-list-ul" aria-hidden="true"></i><span class="sr-only"><?=t("follow_open_outline")?></span>
        </button>
    </div>

    <div class="ulif-reader-shell">
        <aside class="ulif-reader-outline" id="course-outline" aria-label="<?=t("follow_outline")?>">
            <button type="button" class="ulif-reader-outline-close" data-reader-outline-toggle aria-controls="course-outline" aria-expanded="true" title="<?=t("follow_close_outline")?>">
                <i class="fa fa-chevron-left" aria-hidden="true"></i><span class="sr-only"><?=t("follow_close_outline")?></span>
            </button>

            <div class="ulif-reader-outline-content">
                <a class="ulif-reader-back" href="<?=site_url('u/courses')?>"><i class="fa fa-arrow-left" aria-hidden="true"></i> <?=t("follow_my_trainings")?></a>
                <span class="ulif-reader-kicker"><?=t("follow_current_training")?></span>
                <h1><?=htmlspecialchars($reader_title, ENT_QUOTES, 'UTF-8')?></h1>
                <p class="ulif-reader-description"><?=htmlspecialchars($reader_description, ENT_QUOTES, 'UTF-8')?></p>

                <div class="ulif-reader-stats" aria-label="<?=t("follow_stats")?>">
                    <div><i class="fa fa-book" aria-hidden="true"></i><strong><?=$reader_lesson_count?></strong><small><?=t("follow_lessons_count")?></small></div>
                    <div><i class="fa fa-line-chart" aria-hidden="true"></i><strong><?=$reader_progress?>%</strong><small><?=t("follow_progress_label")?></small></div>
                    <div><i class="fa fa-clock-o" aria-hidden="true"></i><strong><?=htmlspecialchars($reader_duration, ENT_QUOTES, 'UTF-8')?></strong><small><?=t("follow_hours_label")?></small></div>
                </div>

                <div class="ulif-reader-course-details">
                    <div class="ulif-reader-details-heading"><h2><?=t("follow_outline_title")?></h2><span><?=$reader_position?> / <?=$reader_lesson_count?></span></div>
                    <nav class="ulif-reader-lessons" aria-label="<?=t("follow_lessons")?>">
                        <?php foreach ($reader_lessons as $reader_lesson_index => $reader_lesson_item):
                            $reader_item_position = (int) $reader_lesson_item->position;
                            $reader_item_active = $reader_item_position === $reader_position;
                            $reader_item_done = $reader_item_position < $reader_position;
                        ?>
                            <a href="<?=base_url().$lg.'/l/'.$module->id_module.'/'.$reader_item_position.'/1'?>" class="ulif-reader-lesson<?=$reader_item_active ? ' is-active' : ''?><?=$reader_item_done ? ' is-done' : ''?>"<?=$reader_item_active ? ' aria-current="step"' : ''?>>
                                <span class="ulif-reader-lesson-number"><?=$reader_item_done ? '<i class="fa fa-check" aria-hidden="true"></i>' : $reader_item_position?></span>
                                <span class="ulif-reader-lesson-copy"><strong><?=htmlspecialchars(localized_db_field($reader_lesson_item, 'titre'), ENT_QUOTES, 'UTF-8')?></strong><small><?=t("follow_lesson_short")?> <?=$reader_item_position?></small></span>
                                <i class="fa <?=$reader_item_active ? 'fa-play' : 'fa-chevron-right'?>" aria-hidden="true"></i>
                            </a>
                        <?php endforeach; ?>
                    </nav>
                </div>
            </div>
        </aside>

        <section class="ulif-reader-workspace" aria-labelledby="reader-lesson-title">
            <?php if (!empty($flash_message)): ?>
                <div class="ulif-reader-alert" role="status"><?=htmlspecialchars($flash_message, ENT_QUOTES, 'UTF-8')?></div>
            <?php endif; ?>

            <header class="ulif-reader-lesson-header">
                <div><span><?=t("follow_lesson_on")?> <?=$reader_position?> · <?=$reader_lesson_count?></span><h2 id="reader-lesson-title"><?=htmlspecialchars($reader_lesson_title, ENT_QUOTES, 'UTF-8')?></h2></div>
                <button type="button" class="ulif-reader-inline-outline-toggle d-none d-md-inline-flex" data-reader-outline-toggle aria-controls="course-outline" aria-expanded="true"><i class="fa fa-columns" aria-hidden="true"></i><span><?=t("follow_hide_outline")?></span></button>
            </header>

            <div class="ulif-reader-toolbar">
                <div class="ulif-reader-format-tabs" role="tablist" aria-label="<?=t("follow_formats")?>">
                    <?php foreach ($reader_available_formats as $reader_format_index => $reader_format): ?>
                        <button type="button" role="tab" class="ulif-reader-format-tab<?=$reader_format_index === 0 ? ' is-active' : ''?>" data-reader-format="<?=htmlspecialchars($reader_format['type'], ENT_QUOTES, 'UTF-8')?>" data-reader-url="<?=htmlspecialchars($reader_format['url'], ENT_QUOTES, 'UTF-8')?>" aria-selected="<?=$reader_format_index === 0 ? 'true' : 'false'?>">
                            <i class="fa <?=htmlspecialchars($reader_format['icon'], ENT_QUOTES, 'UTF-8')?>" aria-hidden="true"></i><span><?=htmlspecialchars($reader_format['label'], ENT_QUOTES, 'UTF-8')?></span>
                        </button>
                    <?php endforeach; ?>
                    <?php if (empty($reader_available_formats)): ?><span class="ulif-reader-no-format"><?=t("follow_no_format")?></span><?php endif; ?>
                </div>

                <form method="post" action="end" class="ulif-reader-complete-form">
                    <input type="hidden" name="id_module" value="<?=htmlspecialchars($module->id_module, ENT_QUOTES, 'UTF-8')?>">
                    <input type="hidden" name="position_current" value="<?=$reader_position?>">
                    <input type="hidden" name="position_next" value="<?=$reader_position + 1?>">
                    <input type="hidden" name="web" value="1">
                    <button type="submit" class="ulif-reader-complete"><i class="fa fa-check-circle" aria-hidden="true"></i> <?=t("follow_i_finished")?></button>
                </form>
            </div>

            <div class="ulif-reader-player" data-reader-player>
                <div class="ulif-reader-player-heading">
                    <div><small id="reader-format-label"><?=t("follow_course_support")?></small><strong><?=htmlspecialchars($reader_lesson_title, ENT_QUOTES, 'UTF-8')?></strong></div>
                    <button type="button" class="ulif-reader-fullscreen" id="reader-fullscreen" aria-label="<?=t("follow_fullscreen")?>" title="<?=t("follow_fullscreen_title")?>"><i class="fa fa-expand" aria-hidden="true"></i></button>
                </div>
                <div class="ulif-reader-media-stage" id="reader-media-stage">
                    <iframe id="reader-frame" title="Support de cours" allow="autoplay; fullscreen; picture-in-picture"></iframe>
                    <video id="reader-video" controls controlsList="nodownload" playsinline preload="metadata"></video>
                    <div class="ulif-reader-video-controls" id="reader-video-controls" role="group" aria-label="<?=t("follow_video_controls")?>" hidden>
                        <button type="button" id="reader-video-play" aria-label="<?=t("follow_play_video")?>"><i class="fa fa-play" aria-hidden="true"></i></button>
                        <span class="ulif-reader-video-time" id="reader-video-current">0:00</span>
                        <input id="reader-video-progress" type="range" min="0" max="1000" value="0" step="1" aria-label="<?=t("follow_video_progress")?>">
                        <span class="ulif-reader-video-time" id="reader-video-duration">0:00</span>
                        <button type="button" id="reader-video-mute" aria-label="<?=t("follow_mute")?>"><i class="fa fa-volume-up" aria-hidden="true"></i></button>
                        <button type="button" id="reader-video-fullscreen" aria-label="<?=t("follow_fullscreen")?>"><i class="fa fa-expand" aria-hidden="true"></i></button>
                    </div>
                    <div class="ulif-reader-audio-visual" id="reader-audio-visual" aria-hidden="true"><span><i class="fa fa-headphones"></i></span><p><?=t("follow_audio_version")?></p></div>
                    <audio id="reader-audio" controls controlsList="nodownload" preload="metadata"></audio>
                    <div id="reader-epub" class="ulif-reader-epub"></div>
                    <div id="reader-empty" class="ulif-reader-media-empty"><i class="fa fa-file-o" aria-hidden="true"></i><p><?=t("follow_select_format")?></p></div>
                </div>
            </div>

            <nav class="ulif-reader-lesson-navigation" aria-label="<?=t("follow_lesson_navigation")?>">
                <?php if ($reader_previous_lesson): ?>
                <a href="<?=htmlspecialchars($reader_lesson_url($reader_previous_lesson), ENT_QUOTES, 'UTF-8')?>" class="ulif-reader-lesson-navigation__button ulif-reader-lesson-navigation__button--previous">
                    <i class="fa fa-arrow-left" aria-hidden="true"></i><span><small><?=t("follow_previous")?></small><strong><?=htmlspecialchars(localized_db_field($reader_previous_lesson, 'titre'), ENT_QUOTES, 'UTF-8')?></strong></span>
                </a>
                <?php else: ?>
                <span class="ulif-reader-lesson-navigation__button ulif-reader-lesson-navigation__button--previous is-disabled" aria-disabled="true">
                    <i class="fa fa-arrow-left" aria-hidden="true"></i><span><small><?=t("follow_previous")?></small><strong><?=t("follow_first_lesson")?></strong></span>
                </span>
                <?php endif; ?>

                <?php if ($reader_next_lesson): ?>
                <a href="<?=htmlspecialchars($reader_lesson_url($reader_next_lesson), ENT_QUOTES, 'UTF-8')?>" class="ulif-reader-lesson-navigation__button ulif-reader-lesson-navigation__button--next">
                    <span><small><?=t("follow_next")?></small><strong><?=htmlspecialchars(localized_db_field($reader_next_lesson, 'titre'), ENT_QUOTES, 'UTF-8')?></strong></span><i class="fa fa-arrow-right" aria-hidden="true"></i>
                </a>
                <?php else: ?>
                <span class="ulif-reader-lesson-navigation__button ulif-reader-lesson-navigation__button--next is-disabled" aria-disabled="true">
                    <span><small><?=t("follow_next")?></small><strong><?=t("follow_last_lesson")?></strong></span><i class="fa fa-arrow-right" aria-hidden="true"></i>
                </span>
                <?php endif; ?>
            </nav>

            <?php if ($reader_comments_enabled): ?>
            <section class="ulif-reader-comments" aria-labelledby="reader-comments-title">
                <div class="ulif-reader-comments-heading"><div><span><?=t("follow_discussion")?></span><h2 id="reader-comments-title"><?=t("follow_comments")?></h2></div><span class="ulif-reader-comment-count">2 <?=t("follow_messages_count")?></span></div>
                <div class="ulif-reader-comment-list">
                    <article class="ulif-reader-comment"><span class="ulif-reader-comment-avatar is-orange">UL</span><div><p><strong><?=t("follow_team_ulif")?></strong><time><?=t("follow_2h_ago")?></time></p><span><?=t("follow_comment_hint")?></span></div></article>
                    <article class="ulif-reader-comment"><span class="ulif-reader-comment-avatar"><?=htmlspecialchars($reader_initials, ENT_QUOTES, 'UTF-8')?></span><div><p><strong><?=t("follow_you")?></strong><time><?=t("follow_now")?></time></p><span><?=t("follow_comment_space")?></span></div></article>
                </div>
                <form class="ulif-reader-comment-form" action="#" onsubmit="return false;">
                    <span class="ulif-reader-comment-avatar"><?=htmlspecialchars($reader_initials, ENT_QUOTES, 'UTF-8')?></span>
                    <label class="sr-only" for="reader-comment-input"><?=t("follow_add_comment")?></label>
                    <textarea id="reader-comment-input" rows="2" placeholder="<?=t("follow_write_comment")?>"></textarea>
                    <button type="button" aria-label="<?=t("follow_send_comment")?>" title="<?=t("follow_coming_soon")?>"><i class="fa fa-paper-plane" aria-hidden="true"></i></button>
                </form>
            </section>
            <?php endif; ?>
        </section>
    </div>
</main>

<script src="<?=base_url()?>importations/js/jszip.min.js"></script>
<script src="<?=base_url()?>importations/js/epub.min.js"></script>
<script src="<?=import_url('js/course-reader.js')?>?v=20260731a"></script>
