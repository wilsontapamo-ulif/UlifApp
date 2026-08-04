<?php
$ulif_stats_lg = isset($lg) ? $lg : 'fr';
$ulif_stats_solde = (isset($solde) && isset($solde->total) && $solde->total !== null) ? (float) $solde->total : 0;
$ulif_stats_nbre = isset($nbre_cours) ? (int) $nbre_cours : 0;
$ulif_stats_modules_raw = isset($user_modules) && is_array($user_modules) ? $user_modules : [];

$ulif_stats_chart_labels = [];
$ulif_stats_chart_progress = [];
$ulif_stats_chart_notes = [];
$ulif_stats_rows = [];
$ulif_stats_sum_progress_pts = 0;
$ulif_stats_sum_lessons = 0;
$ulif_stats_sum_done = 0;
$ulif_stats_completed = 0;

foreach ($ulif_stats_modules_raw as $ulif_stats_mod) {
    $nb_lesson = max(1, (int) $ulif_stats_mod->nb_lesson);
    $niveau = (int) $ulif_stats_mod->niveau_progression;
    $pct = (int) min(100, ceil(($niveau / $nb_lesson) * 100));
    $note = is_numeric($ulif_stats_mod->note) ? (float) $ulif_stats_mod->note : 0;

    $ulif_stats_sum_progress_pts += $pct;
    $ulif_stats_sum_lessons += $nb_lesson;
    $ulif_stats_sum_done += min($niveau, $nb_lesson);
    if ($pct >= 100) {
        $ulif_stats_completed++;
    }

    $ulif_stats_chart_labels[] = localized_db_field($ulif_stats_mod, 'titre_module');
    $ulif_stats_chart_progress[] = $pct;
    $ulif_stats_chart_notes[] = $note;

    $ulif_stats_rows[] = [
        'id' => (int) $ulif_stats_mod->id_module,
        'title' => localized_db_field($ulif_stats_mod, 'titre_module'),
        'date' => date('d/m/Y', strtotime($ulif_stats_mod->date_achat)),
        'date_full' => date('d-m-Y H:i:s', strtotime($ulif_stats_mod->date_achat)),
        'last_activity_ts' => strtotime($ulif_stats_mod->date_achat),
        'pct' => $pct,
        'note' => $ulif_stats_mod->note,
        'done' => min($niveau, $nb_lesson),
        'total' => $nb_lesson,
    ];
}

$ulif_stats_count = count($ulif_stats_rows);
$ulif_stats_avg = $ulif_stats_count > 0 ? (int) round($ulif_stats_sum_progress_pts / $ulif_stats_count) : 0;
$ulif_stats_watch = $ulif_stats_sum_lessons > 0
    ? (int) min(100, round(($ulif_stats_sum_done / $ulif_stats_sum_lessons) * 100))
    : 0;
$ulif_stats_goal = $ulif_stats_avg;

usort($ulif_stats_rows, function ($a, $b) {
    return $b['pct'] <=> $a['pct'];
});

$ulif_stats_most = array_slice($ulif_stats_rows, 0, 5);

/* Modules non consultés depuis au moins 2 jours (date_achat mis à jour à chaque progression). */
$ulif_stats_inactive_limit = strtotime('-2 days');
$ulif_stats_least = array_values(array_filter($ulif_stats_rows, function ($row) use ($ulif_stats_inactive_limit) {
    return !empty($row['last_activity_ts']) && $row['last_activity_ts'] < $ulif_stats_inactive_limit;
}));
usort($ulif_stats_least, function ($a, $b) {
    return $a['last_activity_ts'] <=> $b['last_activity_ts'];
});
$ulif_stats_least = array_slice($ulif_stats_least, 0, 5);
?>
<link rel="stylesheet" href="<?= base_url() . 'importations/assets/css/stats.css' ?>?v=20260716h">

<div class="col-12 col-md-10 offset-md-2 ulif_stats_col">
    <div class="content_userspace w-100 h-100 ulif_stats_shell">

        <?php if (isset($flash_message) && $flash_message !== ''): ?>
        <div class="ulif_stats_flash" role="status">
            <i class="fa fa-check-circle" aria-hidden="true"></i>
            <?= htmlspecialchars($flash_message, ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['message'])) unset($_SESSION['message']); ?>

        <section class="ulif_stats_page" data-ulif-stats data-aos-ready>
            <div class="ulif_stats_page__grid" aria-hidden="true"></div>

            <header class="ulif_stats_hero ulif_stats_reveal" style="--ulif-stats-delay: 0ms;">
                <span class="ulif_stats_hero__badge">
                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                    <?= t('my_stats') ?>
                </span>
                <h1 class="ulif_stats_hero__title"><?=
                    str_ireplace(
                        'ulif.app',
                        '<span class="ulif_stats_hero__brand">ulif.app</span>',
                        htmlspecialchars(t('some_numbers'), ENT_QUOTES, 'UTF-8')
                    )
                ?></h1>
                <p class="ulif_stats_hero__text"><?= t('stats_page_subtitle') ?></p>
            </header>

            <?php
            $ulif_stats_completed_pct = $ulif_stats_count > 0
                ? (int) round(($ulif_stats_completed / $ulif_stats_count) * 100)
                : 0;
            $ulif_stats_most_titles = array_values(array_map(function ($row) {
                return $row['title'];
            }, $ulif_stats_most));
            $ulif_stats_least_titles = array_values(array_map(function ($row) {
                return $row['title'];
            }, $ulif_stats_least));
            $ulif_stats_gauges = [
                [
                    'value' => $ulif_stats_goal,
                    'label' => t('stats_kpi_avg_progress'),
                    'icon' => 'fa-crosshairs',
                    'tone' => 'orange',
                ],
                [
                    'value' => $ulif_stats_completed_pct,
                    'label' => t('stats_kpi_completed'),
                    'icon' => 'fa-check-circle',
                    'tone' => 'orange',
                ],
                [
                    'value' => min(100, (int) round($ulif_stats_nbre > 0 ? min(100, $ulif_stats_nbre * 10) : 0)),
                    'label' => t('followed_courses'),
                    'label_mobile' => t('stats_courses_followed_mobile'),
                    'icon' => 'fa-graduation-cap',
                    'tone' => 'dark',
                    'display' => (string) $ulif_stats_nbre,
                    'suffix' => '',
                ],
            ];
            ?>

            <div class="ulif_stats_gauges ulif_stats_reveal" style="--ulif-stats-delay: 80ms;">
                <article class="ulif_stats_gauge ulif_stats_gauge--mix" aria-label="<?= htmlspecialchars(t('stats_follow_mix'), ENT_QUOTES, 'UTF-8') ?>">
                    <div class="ulif_stats_gauge__spin" aria-hidden="true"></div>
                    <div class="ulif_stats_gauge_mix__chart">
                        <canvas
                            id="ulif_stats_chart_follow_mix"
                            aria-label="<?= htmlspecialchars(t('stats_follow_mix'), ENT_QUOTES, 'UTF-8') ?>"
                        ></canvas>
                    </div>
                    <div class="ulif_stats_gauge__center">
                        <i class="fa fa-pie-chart" aria-hidden="true"></i>
                        <strong class="ulif_stats_gauge__value"><?= count($ulif_stats_most_titles) + count($ulif_stats_least_titles) ?></strong>
                        <span class="ulif_stats_gauge_mix__label">
                            <span><?= t('stats_follow_mix_line1') ?></span>
                            <span><?= t('stats_follow_mix_line2') ?></span>
                        </span>
                    </div>
                </article>

                <?php foreach ($ulif_stats_gauges as $g): ?>
                <?php
                    $g_value = (int) max(0, min(100, $g['value']));
                    $g_display = isset($g['display']) ? $g['display'] : ($g_value . '%');
                ?>
                <article class="ulif_stats_gauge ulif_stats_gauge--<?= htmlspecialchars($g['tone'], ENT_QUOTES, 'UTF-8') ?>" data-ulif-gauge="<?= $g_value ?>">
                    <div class="ulif_stats_gauge__spin" aria-hidden="true"></div>
                    <svg class="ulif_stats_gauge__svg" viewBox="0 0 120 120" aria-hidden="true">
                        <circle class="ulif_stats_gauge__track" cx="60" cy="60" r="52"></circle>
                        <circle class="ulif_stats_gauge__progress" cx="60" cy="60" r="52"
                            data-progress="<?= $g_value ?>"></circle>
                    </svg>
                    <div class="ulif_stats_gauge__center">
                        <i class="fa <?= htmlspecialchars($g['icon'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></i>
                        <strong class="ulif_stats_gauge__value" data-ulif-count="<?= htmlspecialchars($g_display, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($g_display, ENT_QUOTES, 'UTF-8') ?></strong>
                        <?php if (!empty($g['label_mobile'])): ?>
                        <span class="ulif_stats_gauge__label ulif_stats_gauge__label--desktop"><?= htmlspecialchars($g['label'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="ulif_stats_gauge__label ulif_stats_gauge__label--mobile"><?= htmlspecialchars($g['label_mobile'], ENT_QUOTES, 'UTF-8') ?></span>
                        <?php else: ?>
                        <span><?= htmlspecialchars($g['label'], ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>

            <div class="ulif_stats_kpis">
                <article class="ulif_stats_kpi ulif_stats_reveal" style="--ulif-stats-delay: 160ms;">
                    <span class="ulif_stats_kpi__icon ulif_stats_kpi__icon--orange">
                        <i class="fa fa-money" aria-hidden="true"></i>
                    </span>
                    <div class="ulif_stats_kpi__body">
                        <p class="ulif_stats_kpi__label"><?= t('cash_out') ?></p>
                        <p class="ulif_stats_kpi__value"><?= number_format($ulif_stats_solde, 0, ',', ' ') ?> <small>FCFA</small></p>
                    </div>
                </article>

                <article class="ulif_stats_kpi ulif_stats_reveal" style="--ulif-stats-delay: 200ms;">
                    <span class="ulif_stats_kpi__icon ulif_stats_kpi__icon--dark">
                        <i class="fa fa-graduation-cap" aria-hidden="true"></i>
                    </span>
                    <div class="ulif_stats_kpi__body">
                        <p class="ulif_stats_kpi__label"><?= t('followed_courses') ?></p>
                        <p class="ulif_stats_kpi__value"><?= $ulif_stats_nbre ?></p>
                    </div>
                </article>

                <article class="ulif_stats_kpi ulif_stats_reveal" style="--ulif-stats-delay: 240ms;">
                    <span class="ulif_stats_kpi__icon ulif_stats_kpi__icon--orange">
                        <i class="fa fa-book" aria-hidden="true"></i>
                    </span>
                    <div class="ulif_stats_kpi__body">
                        <p class="ulif_stats_kpi__label"><?= t('stats_lessons_done') ?></p>
                        <p class="ulif_stats_kpi__value"><?= (int) $ulif_stats_sum_done ?>/<?= (int) $ulif_stats_sum_lessons ?></p>
                    </div>
                </article>

                <article class="ulif_stats_kpi ulif_stats_reveal" style="--ulif-stats-delay: 280ms;">
                    <span class="ulif_stats_kpi__icon ulif_stats_kpi__icon--dark">
                        <i class="fa fa-check-circle" aria-hidden="true"></i>
                    </span>
                    <div class="ulif_stats_kpi__body">
                        <p class="ulif_stats_kpi__label"><?= t('stats_kpi_completed') ?></p>
                        <p class="ulif_stats_kpi__value"><?= $ulif_stats_completed ?>/<?= $ulif_stats_count ?></p>
                    </div>
                </article>
            </div>

            <?php if ($ulif_stats_count > 0): ?>
            <div class="ulif_stats_charts">
                <article class="ulif_stats_card ulif_stats_card--full ulif_stats_reveal" style="--ulif-stats-delay: 440ms;">
                    <div class="ulif_stats_card__head">
                        <h2><i class="fa fa-bar-chart" aria-hidden="true"></i> <?= t('stats_chart_modules') ?></h2>
                        <p><?= t('stats_chart_modules_desc') ?></p>
                    </div>
                    <div class="ulif_stats_chart_wrap ulif_stats_chart_wrap--tall" id="ulif_stats_chart_bars_wrap">
                        <canvas id="ulif_stats_chart_bars" aria-label="<?= htmlspecialchars(t('stats_chart_modules'), ENT_QUOTES, 'UTF-8') ?>"></canvas>
                    </div>
                </article>

                <article class="ulif_stats_card ulif_stats_card--full ulif_stats_reveal" style="--ulif-stats-delay: 500ms;">
                    <div class="ulif_stats_card__head">
                        <h2><i class="fa fa-line-chart" aria-hidden="true"></i> <?= t('stats_chart_notes') ?></h2>
                    </div>
                    <div class="ulif_stats_chart_wrap ulif_stats_chart_wrap--tall" id="ulif_stats_chart_notes_wrap">
                        <canvas id="ulif_stats_chart_notes" aria-label="<?= htmlspecialchars(t('stats_chart_notes'), ENT_QUOTES, 'UTF-8') ?>"></canvas>
                    </div>
                </article>
            </div>

            <article class="ulif_stats_card ulif_stats_card--ranking ulif_stats_reveal" style="--ulif-stats-delay: 620ms;">
                <div class="ulif_stats_card__head">
                    <h2 class="ulif_stats_ranking_title">
                        <i class="fa fa-trophy" aria-hidden="true"></i>
                        <?= t('order_progress') ?>
                    </h2>
                    <p><?= t('stats_modules_ranking') ?></p>
                </div>

                <div class="ulif_stats_ranking_table_wrap">
                    <table class="ulif_stats_ranking_table">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col"><?= t('title') ?></th>
                                <th scope="col"><?= t('start_date') ?></th>
                                <th scope="col"><?= t('progression') ?></th>
                                <th scope="col"><?= t('score') ?></th>
                                <th scope="col"><?= t('options') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach ($ulif_stats_modules_raw as $rubrique): ?>
                            <?php
                                $nb_lesson_row = max(1, (int) $rubrique->nb_lesson);
                                $pct_row = (int) min(100, ceil(((int) $rubrique->niveau_progression / $nb_lesson_row) * 100));
                                $note_row = $rubrique->note;
                            ?>
                            <tr>
                                <td>
                                    <span class="ulif_stats_rank_badge"><?= $i++ ?></span>
                                </td>
                                <td>
                                    <div class="ulif_stats_ranking_title_cell">
                                        <i class="fa fa-book" aria-hidden="true"></i>
                                        <strong><?= htmlspecialchars(localized_db_field($rubrique, 'titre_module'), ENT_QUOTES, 'UTF-8') ?></strong>
                                    </div>
                                </td>
                                <td>
                                    <span class="ulif_stats_ranking_date">
                                        <i class="fa fa-calendar" aria-hidden="true"></i>
                                        <?= date('d-m-Y H:i:s', strtotime($rubrique->date_achat)) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="ulif_stats_table__progress">
                                        <div class="ulif_stats_table__bar">
                                            <span style="width: <?= $pct_row ?>%;"></span>
                                        </div>
                                        <em><?= $pct_row ?>%</em>
                                    </div>
                                </td>
                                <td>
                                    <span class="ulif_stats_score_pill"><?= htmlspecialchars((string) $note_row, ENT_QUOTES, 'UTF-8') ?></span>
                                </td>
                                <td>
                                    <?php if ($pct_row >= 100): ?>
                                    <span class="ulif_stats_ranking_cta ulif_stats_ranking_cta--done" aria-disabled="true">
                                        <i class="fa fa-trophy" aria-hidden="true"></i>
                                        <?= t('stats_module_done') ?>
                                        <i class="fa fa-star" aria-hidden="true"></i>
                                    </span>
                                    <?php elseif ($pct_row > 0): ?>
                                    <a href="<?= base_url() . $ulif_stats_lg . '/f/' . (int) $rubrique->id_module ?>" class="ulif_stats_ranking_cta">
                                        <i class="fa fa-book" aria-hidden="true"></i>
                                        <?= t('stats_continue_reading') ?>
                                    </a>
                                    <?php else: ?>
                                    <a href="<?= base_url() . $ulif_stats_lg . '/f/' . (int) $rubrique->id_module ?>" class="ulif_stats_ranking_cta">
                                        <i class="fa fa-play" aria-hidden="true"></i>
                                        <?= t('follow_direct') ?>
                                    </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="ulif_stats_ranking_mobile">
                    <?php $i = 1; foreach ($ulif_stats_modules_raw as $rubrique): ?>
                    <?php
                        $nb_lesson_row = max(1, (int) $rubrique->nb_lesson);
                        $pct_row = (int) min(100, ceil(((int) $rubrique->niveau_progression / $nb_lesson_row) * 100));
                    ?>
                    <article class="ulif_stats_ranking_mobile_card">
                        <div class="ulif_stats_ranking_mobile_card__top">
                            <span class="ulif_stats_rank_badge"><?= $i++ ?></span>
                            <strong><?= htmlspecialchars(localized_db_field($rubrique, 'titre_module'), ENT_QUOTES, 'UTF-8') ?></strong>
                        </div>
                        <div class="ulif_stats_ranking_mobile_card__meta">
                            <span><i class="fa fa-calendar" aria-hidden="true"></i> <?= date('d-m-Y H:i', strtotime($rubrique->date_achat)) ?></span>
                            <span><i class="fa fa-star" aria-hidden="true"></i> <?= t('score') ?> : <?= htmlspecialchars((string) $rubrique->note, ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <div class="ulif_stats_table__progress">
                            <div class="ulif_stats_table__bar">
                                <span style="width: <?= $pct_row ?>%;"></span>
                            </div>
                            <em><?= $pct_row ?>%</em>
                        </div>
                        <?php if ($pct_row >= 100): ?>
                        <span class="ulif_stats_ranking_cta ulif_stats_ranking_cta--done" aria-disabled="true">
                            <i class="fa fa-trophy" aria-hidden="true"></i>
                            <?= t('stats_module_done') ?>
                            <i class="fa fa-star" aria-hidden="true"></i>
                        </span>
                        <?php elseif ($pct_row > 0): ?>
                        <a href="<?= base_url() . $ulif_stats_lg . '/f/' . (int) $rubrique->id_module ?>" class="ulif_stats_ranking_cta">
                            <i class="fa fa-book" aria-hidden="true"></i>
                            <?= t('stats_continue_reading') ?>
                        </a>
                        <?php else: ?>
                        <a href="<?= base_url() . $ulif_stats_lg . '/f/' . (int) $rubrique->id_module ?>" class="ulif_stats_ranking_cta">
                            <i class="fa fa-play" aria-hidden="true"></i>
                            <?= t('follow_direct') ?>
                        </a>
                        <?php endif; ?>
                    </article>
                    <?php endforeach; ?>
                </div>
            </article>

            <?php else: ?>
            <div class="ulif_stats_empty ulif_stats_reveal" style="--ulif-stats-delay: 300ms;">
                <span class="ulif_stats_empty__icon"><i class="fa fa-bar-chart" aria-hidden="true"></i></span>
                <h2><?= t('stats_empty_title') ?></h2>
                <p><?= t('stats_empty') ?></p>
                <a class="ulif_stats_empty__cta" href="<?= base_url() . $ulif_stats_lg . '/u/courses/' ?>">
                    <i class="fa fa-graduation-cap" aria-hidden="true"></i>
                    <?= t('cours') ?>
                </a>
            </div>
            <?php endif; ?>
        </section>

        <script type="application/json" id="ulif_stats_data"><?=
            json_encode([
                'labels' => array_values($ulif_stats_chart_labels),
                'progress' => array_map('intval', $ulif_stats_chart_progress),
                'notes' => array_map(function ($n) { return is_numeric($n) ? (float) $n : 0; }, $ulif_stats_chart_notes),
                'goal' => (int) $ulif_stats_goal,
                'watch' => (int) $ulif_stats_watch,
                'lg' => $ulif_stats_lg,
                'mostTitles' => $ulif_stats_most_titles,
                'leastTitles' => $ulif_stats_least_titles,
                'i18n' => [
                    'most' => t('stats_most_followed'),
                    'least' => t('stats_least_followed'),
                    'none' => t('stats_none'),
                ],
            ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS)
        ?></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
        <script src="<?= base_url() . 'importations/assets/js/stats.js' ?>?v=20260716b"></script>
    </div>
</div>
