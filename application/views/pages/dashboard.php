<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$modules = isset($dashboard_user_modules) && is_array($dashboard_user_modules) ? $dashboard_user_modules : array();
$announcements = isset($dashboard_announcements) && is_array($dashboard_announcements) ? $dashboard_announcements : array();
$suggested_courses = isset($dashboard_courses) && is_array($dashboard_courses) ? $dashboard_courses : array();
$current_module = !empty($modules) ? $modules[0] : null;
$started_count = count($modules);
$completed_modules = 0;
$completed_lessons = 0;
$total_lessons = 0;
$activity_days = array();

foreach ($modules as $dashboard_module) {
    $lesson_count = max(0, (int) $dashboard_module->nb_lesson);
    $lesson_position = min($lesson_count, max(0, (int) $dashboard_module->niveau_progression));
    $total_lessons += $lesson_count;
    $completed_lessons += $lesson_position;
    if ($lesson_count > 0 && $lesson_position >= $lesson_count) {
        $completed_modules++;
    }
    if (!empty($dashboard_module->date_achat)) {
        $activity_days[date('Y-m-d', strtotime($dashboard_module->date_achat))] = true;
    }
}

$global_progress = $total_lessons > 0 ? min(100, (int) round(($completed_lessons / $total_lessons) * 100)) : 0;
$points = ($completed_lessons * 20) + ($completed_modules * 100);
$levels = array(
    array('name' => t("dash_level_debutant"), 'min' => 0),
    array('name' => t("dash_level_explorateur"), 'min' => 300),
    array('name' => t("dash_level_batisseur"), 'min' => 700),
    array('name' => t("dash_level_entrepreneur"), 'min' => 1200),
    array('name' => t("dash_level_investisseur"), 'min' => 2000),
    array('name' => t("dash_level_strategie"), 'min' => 3200),
    array('name' => t("dash_level_mentor"), 'min' => 5000),
    array('name' => t("dash_level_ambassadeur"), 'min' => 7500),
);
$level_index = 0;
foreach ($levels as $index => $level) {
    if ($points >= $level['min']) { $level_index = $index; }
}
$current_level = $levels[$level_index];
$next_level = isset($levels[$level_index + 1]) ? $levels[$level_index + 1] : null;
$level_progress = $next_level
    ? (int) round((($points - $current_level['min']) / max(1, $next_level['min'] - $current_level['min'])) * 100)
    : 100;

$streak = 0;
$streak_cursor = new DateTime('today');
if (!isset($activity_days[$streak_cursor->format('Y-m-d')])) {
    $streak_cursor->modify('-1 day');
}
while (isset($activity_days[$streak_cursor->format('Y-m-d')])) {
    $streak++;
    $streak_cursor->modify('-1 day');
}
$week_start = new DateTime('monday this week');
$week_days = array();
$weekly_active = 0;
for ($day_index = 0; $day_index < 7; $day_index++) {
    $day_date = clone $week_start;
    $day_date->modify('+' . $day_index . ' day');
    $day_key = $day_date->format('Y-m-d');
    $is_active_day = isset($activity_days[$day_key]);
    if ($is_active_day) { $weekly_active++; }
    $week_days[] = array('date' => $day_date, 'active' => $is_active_day);
}

$first_name = !empty($user->prenom) ? $user->prenom : (!empty($_SESSION['prenom']) ? $_SESSION['prenom'] : t("dash_learner"));
$last_name = !empty($user->nom) ? $user->nom : (!empty($_SESSION['nom']) ? $_SESSION['nom'] : '');
$initials = strtoupper(substr($first_name, 0, 1) . substr($last_name, 0, 1));
$profile_photo = '';
foreach (array('photo', 'photo_profil', 'avatar', 'img_user') as $photo_field) {
    if (!empty($user->{$photo_field})) { $profile_photo = $user->{$photo_field}; break; }
}
$membership_level = isset($_SESSION['niveau_adhesion']) ? (int) $_SESSION['niveau_adhesion'] : 1;
$subscription_end = !empty($_SESSION['date_fin_abonnement']) ? strtotime($_SESSION['date_fin_abonnement']) : false;
$subscription_active = $membership_level > 1 && $subscription_end && $subscription_end >= strtotime('today');
$subscription_expired = $membership_level > 1 && !$subscription_active;
$days_remaining = $subscription_active ? max(0, (int) ceil(($subscription_end - strtotime('today')) / 86400)) : 0;
$subscription_contract_days = $membership_level === 3 ? 365 : 30;
$subscription_grace_days = $membership_level === 3 ? 30 : 7;
$subscription_term_days = $subscription_contract_days - $subscription_grace_days;
$subscription_fill = $subscription_active ? min(100, max(1, (int) round(($days_remaining / $subscription_term_days) * 100))) : 0;
$current_progress = 0;
if ($current_module && (int) $current_module->nb_lesson > 0) {
    $current_progress = min(100, (int) round(((int) $current_module->niveau_progression / (int) $current_module->nb_lesson) * 100));
}
$current_lesson_title = '';
if (!empty($dashboard_current_lesson)) {
    foreach (array('titre_lesson', 'titre_lecon', 'titre', 'libelle') as $lesson_field) {
        if (!empty($dashboard_current_lesson->{$lesson_field})) {
            $current_lesson_title = $dashboard_current_lesson->{$lesson_field};
            break;
        }
    }
}
if ($current_lesson_title === '' && $current_module) {
    $current_lesson_title = t("dash_module_on") . ' ' . max(1, (int) $current_module->niveau_progression) . ' ' . t("dash_module_of") . ' ' . max(1, (int) $current_module->nb_lesson);
}
$date_formatter = class_exists('IntlDateFormatter')
    ? new IntlDateFormatter('fr_FR', IntlDateFormatter::LONG, IntlDateFormatter::NONE)
    : null;
?>

<link rel="stylesheet" href="<?=import_url('css/dashboard.css')?>?v=20260731c">

<main class="ulif-dashboard offset-md-2 col-sm-12 col-md-10" aria-label="<?=t("dash_my_learning_space")?>">
    <?php if (!empty($flash_message)): ?>
        <div class="ulif-dashboard-alert" role="status"><?=htmlspecialchars($flash_message, ENT_QUOTES, 'UTF-8')?></div>
    <?php endif; ?>

    <header class="ulif-dashboard-topbar">
        <form class="ulif-global-search" action="<?=site_url('u/search')?>" method="post" role="search" data-live-search data-search-endpoint="<?=site_url('u/search/suggestions')?>" data-fallback-image="<?=base_url('applogo.jpg')?>">
            <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'search')); ?>
<<<<<<< Updated upstream
            <label class="sr-only" for="dashboard-search">Rechercher une formation</label>
            <input id="dashboard-search" name="cle" type="search" placeholder="Rechercher une formation, un module..." autocomplete="off" aria-autocomplete="list" aria-controls="dashboard-search-results" aria-expanded="false">
            <span class="ulif-search-shortcut" aria-hidden="true">Ctrl K</span>
=======
            <label class="sr-only" for="dashboard-search"><?=t("dash_search_label")?></label>
            <input id="dashboard-search" name="cle" type="search" placeholder="<?=t("dash_search_placeholder")?>" autocomplete="off">
>>>>>>> Stashed changes
            <input type="hidden" name="web" value="1">
            <div class="ulif-search-panel" id="dashboard-search-results" hidden>
                <div class="ulif-search-panel-head">
                    <span class="ulif-search-status" role="status" aria-live="polite">Commencez à écrire pour explorer les formations</span>
                    <span class="ulif-search-count" aria-hidden="true"></span>
                </div>
                <div class="ulif-search-list" role="listbox" aria-label="Suggestions de formations"></div>
                <button type="submit" class="ulif-search-all" hidden>
                    <span>Voir tous les résultats</span>
                    <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'arrow')); ?>
                </button>
            </div>
        </form>
        <div class="ulif-topbar-actions">
            <div class="ulif-topbar-dropdown">
                <button type="button" class="ulif-icon-button ulif-dropdown-toggle" aria-label="<?=t("dash_notifications")?>" aria-haspopup="true" aria-expanded="false" aria-controls="dashboard-notifications-menu">
                    <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'bell-solid')); ?>
                    <?php if (!empty($unread_messages_count)): ?><span class="ulif-notification-dot"><?=min(99, (int) $unread_messages_count)?></span><?php endif; ?>
                </button>
                <div id="dashboard-notifications-menu" class="ulif-dropdown-menu ulif-notifications-menu" role="menu" hidden>
                    <div class="ulif-dropdown-header"><div><small><?=t("dash_notifications")?></small><strong><?=t("dash_latest_messages")?></strong></div><?php if (!empty($unread_messages_count)): ?><span><?=$unread_messages_count?> <?=$unread_messages_count > 1 ? t("dash_unread_plural") : t("dash_unread")?></span><?php endif; ?></div>
                    <div class="ulif-dropdown-messages">
                        <?php if (!empty($announcements)): foreach (array_slice($announcements, 0, 3) as $topbar_announcement): ?>
                            <a href="<?=site_url('u/messages')?>" role="menuitem" class="ulif-dropdown-message">
                                <span><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'messages')); ?></span>
                                <div><strong><?=htmlspecialchars(localized_db_field($topbar_announcement, 'libelle'), ENT_QUOTES, 'UTF-8')?></strong><small><?=!empty($topbar_announcement->date_envoi) ? date('d/m/Y', strtotime($topbar_announcement->date_envoi)) : 'Ulif'?></small></div>
                            </a>
                        <?php endforeach; else: ?>
                            <div class="ulif-dropdown-empty"><?=t("dash_no_new_messages")?></div>
                        <?php endif; ?>
                    </div>
                    <a href="<?=site_url('u/messages')?>" role="menuitem" class="ulif-dropdown-footer"><?=t("dash_view_all")?> <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'arrow')); ?></a>
                </div>
            </div>
            <div class="ulif-topbar-dropdown">
                <button type="button" class="ulif-profile-pill ulif-dropdown-toggle" aria-haspopup="true" aria-expanded="false" aria-controls="dashboard-profile-menu">
                    <span class="ulif-avatar"><?php if ($profile_photo !== ''): ?><img src="<?=htmlspecialchars($profile_photo, ENT_QUOTES, 'UTF-8')?>" alt=""><?php else: ?><?=htmlspecialchars($initials, ENT_QUOTES, 'UTF-8')?><?php endif; ?></span>
                    <span class="ulif-profile-copy"><strong><?=htmlspecialchars(trim($first_name . ' ' . $last_name), ENT_QUOTES, 'UTF-8')?></strong><small><?=htmlspecialchars($current_level['name'], ENT_QUOTES, 'UTF-8')?></small></span>
                    <span class="ulif-profile-chevron"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'arrow')); ?></span>
                </button>
                <div id="dashboard-profile-menu" class="ulif-dropdown-menu ulif-profile-menu" role="menu" hidden>
                    <div class="ulif-dropdown-user"><span class="ulif-avatar"><?=htmlspecialchars($initials, ENT_QUOTES, 'UTF-8')?></span><div><strong><?=htmlspecialchars(trim($first_name . ' ' . $last_name), ENT_QUOTES, 'UTF-8')?></strong><small><?=htmlspecialchars($current_level['name'], ENT_QUOTES, 'UTF-8')?></small></div></div>
                    <a href="<?=site_url('u/settings')?>" role="menuitem"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'user')); ?><span><?=t("dash_profile")?></span></a>
                    <a href="<?=site_url('u/settings')?>#account-settings" role="menuitem"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'settings')); ?><span><?=t("dash_settings")?></span></a>
                    <a href="<?=site_url('deconnexion')?>" role="menuitem" class="is-danger"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'logout')); ?><span><?=t("dash_logout")?></span></a>
                </div>
            </div>
        </div>
    </header>

    <section class="ulif-welcome">
        <div>
            <p class="ulif-eyebrow"><?=date('d/m/Y')?> · <?=t("dash_welcome_back")?></p>
            <h1><?=t("dash_hello")?>, <span><?=htmlspecialchars($first_name, ENT_QUOTES, 'UTF-8')?>.</span></h1>
            <p><?=t("dash_subtitle")?></p>
        </div>
        <div class="ulif-level-summary">
            <span class="ulif-level-icon"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'sparkles')); ?></span>
            <div><small><?=t("dash_current_level")?></small><strong><?=htmlspecialchars($current_level['name'], ENT_QUOTES, 'UTF-8')?></strong></div>
            <div class="ulif-points"><strong><?=number_format($points, 0, ',', ' ')?></strong><small><?=t("dash_points")?></small></div>
        </div>
    </section>

    <section class="ulif-dashboard-grid ulif-dashboard-grid--hero">
<<<<<<< Updated upstream
        <article class="ulif-plan-card <?=$subscription_active ? 'is-active' : ($subscription_expired ? 'is-expired' : 'is-free')?>" style="--subscription-fill: <?=$subscription_fill?>%;" data-subscription-card<?=$subscription_active ? ' data-subscription-active' : ''?>>
            <?php if ($subscription_active): ?>
                <span class="ulif-plan-liquid" aria-hidden="true">
                    <i></i><i></i><i></i><i></i><i></i>
                </span>
            <?php endif; ?>
            <div class="ulif-plan-main">
                <div class="ulif-plan-copy">
                    <span class="ulif-plan-badge"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => $subscription_active ? 'award' : 'sparkles')); ?> <?=$subscription_active ? (($membership_level === 3 ? 'Plan annuel' : 'Plan mensuel') . ' — actif') : ($subscription_expired ? 'Plan expiré' : 'Formule découverte')?></span>
                    <h2><?=$subscription_active ? ($membership_level === 3 ? 'Plan annuel' : 'Plan mensuel') : ($subscription_expired ? 'Plan expiré' : 'Plan gratuit')?></h2>
                    <p><?=$subscription_active ? 'Accès à tous les modules.' : ($subscription_expired ? 'Renouvelez votre formule pour retrouver tous les modules.' : 'Accès à 2 modules gratuits.')?></p>
                </div>
            </div>
            <div class="ulif-plan-meta">
                <?php if ($subscription_active): ?>
                    <div><small>Prochain renouvellement</small><strong><?=date('d/m/Y', $subscription_end)?></strong></div>
                    <div class="ulif-plan-days"><small>Temps restant</small><strong><?=$days_remaining?> jour<?=$days_remaining === 1 ? '' : 's'?></strong></div>
                    <a href="<?=site_url('u/paiements')?>" class="ulif-button ulif-button--glass">Gérer mon plan <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'arrow')); ?></a>
                <?php else: ?>
                    <div><small>Plan actuel</small><strong><?=$subscription_expired ? 'Inactif' : 'Gratuit'?></strong></div>
                    <button type="button" class="ulif-button ulif-button--subscribe" data-toggle="modal" data-target="#annuel"><span><strong>S’abonner au plan annuel</strong><small>Débloquer tous les modules</small></span><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'arrow')); ?></button>
=======
        <article class="ulif-plan-card <?=$subscription_active ? 'is-active' : ($subscription_expired ? 'is-expired' : 'is-free')?>">
            <div class="ulif-plan-copy">
                <span class="ulif-plan-badge"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => $subscription_active ? 'award' : 'sparkles')); ?> <?=$subscription_active ? (($membership_level === 3 ? t("dash_plan_annual_title") : t("dash_plan_monthly_title")) . ' — ' . t("dash_plan_active")) : ($subscription_expired ? t("dash_plan_expired") : t("dash_plan_free"))?></span>
                <h2><?=$subscription_active ? ($membership_level === 3 ? t("dash_plan_annual_title") : t("dash_plan_monthly_title")) : ($subscription_expired ? t("dash_plan_expired_title") : t("dash_plan_free_title"))?></h2>
                <p><?=$subscription_active ? t("dash_plan_active_desc") : t("dash_plan_inactive_desc")?></p>
            </div>
            <div class="ulif-plan-meta">
                <?php if ($subscription_active): ?>
                    <div><small><?=t("dash_expires_on")?></small><strong><?=date('d/m/Y', $subscription_end)?></strong></div>
                    <div><small><?=t("dash_days_remaining")?></small><strong><?=$days_remaining?> <?=t("dash_days")?></strong></div>
                    <a href="<?=site_url('u/paiements')?>" class="ulif-button ulif-button--light"><?=t("dash_manage_plan")?> <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'arrow')); ?></a>
                <?php else: ?>
                    <div><small><?=t("dash_plan_current")?></small><strong><?=$subscription_expired ? t("dash_inactive") : t("dash_free")?></strong></div>
                    <button type="button" class="ulif-button ulif-button--light" data-toggle="modal" data-target="#annuel"><?=t("dash_subscribe")?> <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'arrow')); ?></button>
>>>>>>> Stashed changes
                <?php endif; ?>
            </div>
        </article>

        <article class="ulif-streak-card ulif-card">
            <div class="ulif-card-heading">
                <div><span class="ulif-section-kicker"><?=t("dash_learning_streak")?></span><h2><strong><?=$streak?></strong> <?=$streak === 1 ? t("dash_day") : t("dash_days_short")?></h2></div>
                <span class="ulif-round-icon"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'flame')); ?></span>
            </div>
            <div class="ulif-week-calendar">
                <?php $day_names = array('L', 'M', 'M', 'J', 'V', 'S', 'D'); foreach ($week_days as $index => $week_day): ?>
                    <div class="ulif-day <?=$week_day['active'] ? 'is-active' : ''?> <?=$week_day['date']->format('Y-m-d') === date('Y-m-d') ? 'is-today' : ''?>">
                        <span><?=(int) $week_day['date']->format('d')?></span><small><?=$day_names[$index]?></small>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="ulif-streak-meta"><span><strong><?=$weekly_active?>/5</strong> <?=t("dash_weekly_goal")?></span><span><strong><?=$streak?></strong> <?=t("dash_current_record")?></span><span><strong>—</strong> <?=t("dash_time_this_week")?></span></div>
        </article>
    </section>

    <section class="ulif-dashboard-grid ulif-dashboard-grid--learning">
        <article class="ulif-continue-card ulif-card">
            <div class="ulif-section-header"><div><span class="ulif-section-kicker"><?=t("dash_resume_training")?></span><h2><?=t("dash_continue_training")?></h2></div><a href="<?=site_url('u/courses')?>"><?=t("dash_all_trainings")?></a></div>
            <?php if ($current_module): ?>
                <div class="ulif-current-course">
                    <a class="ulif-course-cover" href="<?=base_url().$lg.'/f/'.$current_module->id_module?>">
                        <img src="<?=htmlspecialchars($current_module->img_module, ENT_QUOTES, 'UTF-8')?>" alt="">
                        <span><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'play')); ?></span>
                    </a>
                    <div class="ulif-current-course-copy<?=$current_progress >= 100 ? ' is-completed' : ''?>">
                        <span class="ulif-course-label"><?=$current_progress >= 100 ? t("dash_completed") : t("dash_in_progress")?></span>
                        <h3><?=htmlspecialchars($current_module->titre_module, ENT_QUOTES, 'UTF-8')?></h3>
                        <p class="ulif-trainer"><?=t("dash_trainer")?></p>
                        <?php if ($current_progress >= 100): ?>
                            <div class="ulif-course-complete-message" role="status">
                                <span class="ulif-course-complete-icon"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'award')); ?></span>
                                <div><strong><?=t("dash_congratulations")?></strong><p><?=t("dash_course_completed_msg")?></p></div>
                            </div>
                            <a href="<?=site_url('u/courses')?>" class="ulif-button ulif-button--dark"><?=t("dash_follow_another")?> <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'arrow')); ?></a>
                        <?php else: ?>
                            <p class="ulif-module-now"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'book')); ?> <?=htmlspecialchars($current_lesson_title, ENT_QUOTES, 'UTF-8')?></p>
                            <div class="ulif-progress-line"><span><strong><?=$current_progress?>%</strong> <?=t("dash_completed_pct")?></span><span><?=t("dash_last_activity")?> : <?=date('d/m/Y', strtotime($current_module->date_achat))?></span></div>
                            <div class="ulif-progress"><span style="width: <?=$current_progress?>%"></span></div>
                            <a href="<?=base_url().$lg.'/f/'.$current_module->id_module?>" class="ulif-button ulif-button--dark"><?=t("dash_continue")?> <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'arrow')); ?></a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="ulif-empty-state"><span><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'courses')); ?></span><div><h3><?=t("dash_start_first_training")?></h3><p><?=t("dash_choose_course")?></p></div><a href="<?=site_url('u/courses')?>" class="ulif-button ulif-button--dark"><?=t("dash_explore_courses")?></a></div>
            <?php endif; ?>
        </article>

        <article class="ulif-progress-card ulif-card">
            <div class="ulif-card-heading"><div><span class="ulif-section-kicker"><?=t("dash_your_evolution")?></span><h2><?=t("dash_global_progress")?></h2></div><div class="ulif-progress-ring" style="--progress: <?=$global_progress?>"><strong><?=$global_progress?>%</strong></div></div>
            <div class="ulif-stat-list">
                <div><span class="ulif-stat-icon"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'courses')); ?></span><p><strong><?=$started_count?></strong><small><?=t("dash_courses_started")?></small></p></div>
                <div><span class="ulif-stat-icon"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'check')); ?></span><p><strong><?=$completed_lessons?></strong><small><?=t("dash_modules_completed")?></small></p></div>
                <div><span class="ulif-stat-icon"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'award')); ?></span><p><strong><?=$completed_modules?></strong><small><?=t("dash_paths_completed")?></small></p></div>
                <div><span class="ulif-stat-icon"><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'award')); ?></span><p><strong>0</strong><small><?=t("dash_certificates")?></small></p></div>
            </div>
        </article>
    </section>

    <section class="ulif-dashboard-grid ulif-dashboard-grid--content">
        <article class="ulif-gamification-card ulif-card">
            <div class="ulif-section-header"><div><span class="ulif-section-kicker"><?=t("dash_level_rewards")?></span><h2><?=t("dash_your_progress")?></h2></div><strong class="ulif-score"><?=number_format($points, 0, ',', ' ')?> <?=t("dash_pts")?></strong></div>
            <div class="ulif-level-track"><div><strong><?=htmlspecialchars($current_level['name'], ENT_QUOTES, 'UTF-8')?></strong><span><?=$next_level ? htmlspecialchars($next_level['name'], ENT_QUOTES, 'UTF-8') : t("dash_max_level")?></span></div><div class="ulif-progress"><span style="width: <?=$level_progress?>%"></span></div><?php if ($next_level): ?><small><?=max(0, $next_level['min'] - $points)?> <?=t("dash_points_before_next")?></small><?php endif; ?></div>
            <div class="ulif-badges">
                <?php
                $badges = array(
                    array(t("dash_badge_first_course"), $completed_modules >= 1, 'award'),
                    array(t("dash_badge_first_week"), $streak >= 7, 'flame'),
                    array(t("dash_badge_10_modules"), $completed_lessons >= 10, 'check'),
                    array(t("dash_badge_future_investor"), $points >= 2000, 'sparkles'),
                );
                foreach ($badges as $badge): ?>
                    <div class="ulif-badge <?=$badge[1] ? 'is-earned' : ''?>"><span><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => $badge[2])); ?></span><small><?=htmlspecialchars($badge[0], ENT_QUOTES, 'UTF-8')?></small></div>
                <?php endforeach; ?>
            </div>
        </article>

        <article class="ulif-announcements-card ulif-card">
            <div class="ulif-section-header"><div><span class="ulif-section-kicker"><?=t("dash_stay_informed")?></span><h2><?=t("dash_latest_announcements")?></h2></div><a href="<?=site_url('u/messages')?>"><?=t("dash_see_all")?></a></div>
            <div class="ulif-announcement-list">
                <?php if (!empty($announcements)): foreach ($announcements as $announcement): ?>
                    <a href="<?=site_url('u/messages')?>" class="ulif-announcement"><span><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'bell')); ?></span><div><strong><?=htmlspecialchars(localized_db_field($announcement, 'libelle'), ENT_QUOTES, 'UTF-8')?></strong><small><?=!empty($announcement->date_envoi) ? date('d/m/Y', strtotime($announcement->date_envoi)) : 'Ulif'?></small></div><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'arrow')); ?></a>
                <?php endforeach; else: ?>
                    <div class="ulif-empty-compact"><span><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'bell')); ?></span><p><strong><?=t("dash_you_are_up_to_date")?></strong><small><?=t("dash_new_announcements_here")?></small></p></div>
                <?php endif; ?>
            </div>
        </article>
    </section>

    <section class="ulif-dashboard-grid ulif-dashboard-grid--footer">
        <article class="ulif-favorites-card ulif-card">
            <div class="ulif-section-header"><div><span class="ulif-section-kicker"><?=t("dash_keep_close")?></span><h2><?=t("dash_my_favorites")?></h2></div></div>
            <div id="ulif-dashboard-favorites" data-storage-key="ulif:favorites:v1:user-<?=(int) $_SESSION['id_user']?>">
                <div class="ulif-empty-compact" data-favorites-empty><span><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'heart')); ?></span><p><strong><?=t("dash_no_favorites")?></strong><small><?=t("dash_add_favorites_hint")?></small></p></div>
                <div class="ulif-dashboard-favorites-list" data-favorites-list hidden></div>
            </div>
        </article>
        <article class="ulif-discover-card ulif-card">
            <div class="ulif-section-header"><div><span class="ulif-section-kicker"><?=t("dash_go_further")?></span><h2><?=t("dash_to_discover")?></h2></div><a href="<?=site_url('u/courses')?>"><?=t("dash_view_courses")?></a></div>
            <div class="ulif-mini-courses">
                <?php foreach (array_slice($suggested_courses, 0, 3) as $course): ?>
                    <a href="<?=base_url().$lg.'/f/'.$course->id_module?>"><img src="<?=htmlspecialchars($course->img_module, ENT_QUOTES, 'UTF-8')?>" alt=""><span><strong><?=htmlspecialchars($course->titre_module, ENT_QUOTES, 'UTF-8')?></strong><small><?=t("dash_trainer")?></small></span><?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'arrow')); ?></a>
                <?php endforeach; ?>
            </div>
        </article>
    </section>
</main>

<script>
(function () {
    var dropdowns = document.querySelectorAll('.ulif-topbar-dropdown');
    var favoritesHost = document.getElementById('ulif-dashboard-favorites');
    var liveSearchForm = document.querySelector('[data-live-search]');
    var subscriptionCard = document.querySelector('[data-subscription-card]');

    if (subscriptionCard && subscriptionCard.hasAttribute('data-subscription-active')) {
        var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (!prefersReducedMotion) {
            subscriptionCard.classList.add('is-liquid-primed');
            void subscriptionCard.offsetWidth;
            window.requestAnimationFrame(function () {
                window.requestAnimationFrame(function () {
                    subscriptionCard.classList.add('is-liquid-ready');
                });
            });

            var subscriptionLiquid = subscriptionCard.querySelector('.ulif-plan-liquid');
            if (subscriptionLiquid) {
                subscriptionLiquid.addEventListener('transitionend', function () {
                    subscriptionCard.classList.remove('is-liquid-primed');
                }, { once: true });
            }
        } else {
            subscriptionCard.classList.add('is-liquid-ready');
        }
    }

    if (liveSearchForm) {
        var searchInput = liveSearchForm.querySelector('input[type="search"]');
        var searchPanel = liveSearchForm.querySelector('.ulif-search-panel');
        var searchList = liveSearchForm.querySelector('.ulif-search-list');
        var searchStatus = liveSearchForm.querySelector('.ulif-search-status');
        var searchCount = liveSearchForm.querySelector('.ulif-search-count');
        var searchAllButton = liveSearchForm.querySelector('.ulif-search-all');
        var searchEndpoint = liveSearchForm.getAttribute('data-search-endpoint');
        var fallbackImage = liveSearchForm.getAttribute('data-fallback-image');
        var searchTimer = null;
        var searchController = null;
        var searchRequestId = 0;
        var searchOptions = [];
        var activeSearchIndex = -1;

        function setSearchOpen(isOpen) {
            searchPanel.hidden = !isOpen;
            searchInput.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            if (!isOpen) {
                searchInput.removeAttribute('aria-activedescendant');
                activeSearchIndex = -1;
            }
        }

        function renderSearchFeedback(message, isLoading) {
            searchList.textContent = '';
            searchOptions = [];
            activeSearchIndex = -1;
            var feedback = document.createElement('div');
            feedback.className = 'ulif-search-feedback';
            if (isLoading) {
                var loader = document.createElement('span');
                loader.className = 'ulif-search-loader';
                loader.setAttribute('aria-hidden', 'true');
                feedback.appendChild(loader);
            }
            var copy = document.createElement('span');
            copy.textContent = message;
            feedback.appendChild(copy);
            searchList.appendChild(feedback);
        }

        function appendHighlightedText(host, value, query) {
            var textValue = String(value || '');
            var position = textValue.toLocaleLowerCase().indexOf(query.toLocaleLowerCase());
            if (position < 0) {
                host.textContent = textValue;
                return;
            }
            host.appendChild(document.createTextNode(textValue.slice(0, position)));
            var mark = document.createElement('mark');
            mark.textContent = textValue.slice(position, position + query.length);
            host.appendChild(mark);
            host.appendChild(document.createTextNode(textValue.slice(position + query.length)));
        }

        function renderSearchResults(results, query) {
            searchList.textContent = '';
            searchOptions = [];
            activeSearchIndex = -1;

            if (!results.length) {
                searchStatus.textContent = 'Aucun module trouvé pour « ' + query + ' »';
                searchCount.textContent = '0 résultat';
                renderSearchFeedback('Essayez un autre nom de module ou une catégorie.', false);
                searchAllButton.hidden = true;
                return;
            }

            searchStatus.textContent = 'Suggestions pour « ' + query + ' »';
            searchCount.textContent = results.length + (results.length === 1 ? ' résultat' : ' résultats');
            searchAllButton.hidden = false;

            results.forEach(function (result, index) {
                var link = document.createElement('a');
                link.className = 'ulif-search-item';
                link.href = result.url;
                link.id = 'ulif-search-option-' + index;
                link.setAttribute('role', 'option');
                link.setAttribute('aria-selected', 'false');

                var picture = document.createElement('img');
                picture.src = result.image || fallbackImage;
                picture.alt = '';
                picture.loading = 'lazy';
                picture.addEventListener('error', function () {
                    if (picture.src !== fallbackImage) { picture.src = fallbackImage; }
                });

                var copy = document.createElement('span');
                copy.className = 'ulif-search-item-copy';
                var title = document.createElement('strong');
                appendHighlightedText(title, result.title, query);
                var categories = document.createElement('small');
                appendHighlightedText(categories, (result.categories || []).join(' · ') || 'Formation Ulif', query);
                var access = document.createElement('span');
                access.className = 'ulif-search-item-access';
                access.textContent = result.access || 'Formation';
                copy.appendChild(title);
                copy.appendChild(categories);
                copy.appendChild(access);

                var arrow = document.createElement('span');
                arrow.className = 'ulif-search-item-arrow';
                arrow.setAttribute('aria-hidden', 'true');
                arrow.textContent = '→';

                link.appendChild(picture);
                link.appendChild(copy);
                link.appendChild(arrow);
                searchList.appendChild(link);
                searchOptions.push(link);
            });
        }

        function selectSearchOption(index) {
            if (!searchOptions.length) { return; }
            activeSearchIndex = (index + searchOptions.length) % searchOptions.length;
            searchOptions.forEach(function (option, optionIndex) {
                var isActive = optionIndex === activeSearchIndex;
                option.classList.toggle('is-active', isActive);
                option.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });
            searchInput.setAttribute('aria-activedescendant', searchOptions[activeSearchIndex].id);
            searchOptions[activeSearchIndex].scrollIntoView({ block: 'nearest' });
        }

        function runLiveSearch() {
            var query = searchInput.value.trim();
            window.clearTimeout(searchTimer);
            if (searchController) { searchController.abort(); }

            if (!query) {
                setSearchOpen(false);
                searchAllButton.hidden = true;
                return;
            }

            setSearchOpen(true);
            searchStatus.textContent = 'Recherche en cours…';
            searchCount.textContent = '';
            searchAllButton.hidden = true;
            renderSearchFeedback('Nous cherchons les modules les plus proches.', true);

            searchTimer = window.setTimeout(function () {
                var requestId = ++searchRequestId;
                searchController = window.AbortController ? new AbortController() : null;
                fetch(searchEndpoint + '?q=' + encodeURIComponent(query), {
                    credentials: 'same-origin',
                    headers: { 'Accept': 'application/json' },
                    signal: searchController ? searchController.signal : undefined
                })
                    .then(function (response) {
                        if (!response.ok) { throw new Error('Search request failed'); }
                        return response.json();
                    })
                    .then(function (payload) {
                        if (requestId !== searchRequestId || searchInput.value.trim() !== query) { return; }
                        renderSearchResults(Array.isArray(payload.results) ? payload.results : [], query);
                    })
                    .catch(function (error) {
                        if (error.name === 'AbortError' || requestId !== searchRequestId) { return; }
                        searchStatus.textContent = 'La recherche instantanée est indisponible';
                        searchCount.textContent = '';
                        renderSearchFeedback('Validez avec Entrée pour lancer la recherche complète.', false);
                        searchAllButton.hidden = false;
                    });
            }, 220);
        }

        searchInput.addEventListener('input', runLiveSearch);
        searchInput.addEventListener('focus', function () {
            if (searchInput.value.trim()) { runLiveSearch(); }
        });
        searchInput.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowDown') {
                event.preventDefault();
                selectSearchOption(activeSearchIndex + 1);
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                selectSearchOption(activeSearchIndex < 0 ? searchOptions.length - 1 : activeSearchIndex - 1);
            } else if (event.key === 'Enter' && activeSearchIndex >= 0) {
                event.preventDefault();
                searchOptions[activeSearchIndex].click();
            } else if (event.key === 'Escape') {
                setSearchOpen(false);
            }
        });
        liveSearchForm.addEventListener('submit', function (event) {
            if (!searchInput.value.trim()) { event.preventDefault(); }
        });
        document.addEventListener('click', function (event) {
            if (!liveSearchForm.contains(event.target)) { setSearchOpen(false); }
        });
        document.addEventListener('keydown', function (event) {
            if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
                event.preventDefault();
                searchInput.focus();
            }
        });
    }

    if (favoritesHost) {
        var favorites = [];
        var favoritesStorageKey = favoritesHost.getAttribute('data-storage-key');
        try {
            favorites = JSON.parse(window.localStorage.getItem(favoritesStorageKey) || '[]');
            if (!Array.isArray(favorites)) { favorites = []; }
            var guestFavorites = JSON.parse(window.localStorage.getItem('ulif:favorites:v1:guest') || '[]');
            if (Array.isArray(guestFavorites) && guestFavorites.length > 0) {
                guestFavorites.forEach(function (guestFavorite) {
                    var alreadySaved = favorites.some(function (favorite) { return String(favorite.id) === String(guestFavorite.id); });
                    if (!alreadySaved) { favorites.push(guestFavorite); }
                });
                window.localStorage.setItem(favoritesStorageKey, JSON.stringify(favorites));
                window.localStorage.removeItem('ulif:favorites:v1:guest');
            }
        } catch (error) {
            favorites = [];
        }

        if (favorites.length > 0) {
            var favoritesEmpty = favoritesHost.querySelector('[data-favorites-empty]');
            var favoritesList = favoritesHost.querySelector('[data-favorites-list]');
            if (favoritesEmpty) { favoritesEmpty.hidden = true; }
            if (favoritesList) {
                favoritesList.hidden = false;
                favorites.slice(-3).reverse().forEach(function (favorite) {
                    var link = document.createElement('a');
                    var image = document.createElement('img');
                    var copyNode = document.createElement('span');
                    var titleNode = document.createElement('strong');
                    var metaNode = document.createElement('small');
                    try {
                        var href = new URL(favorite.url || '', window.location.origin);
                        link.href = /^https?:$/.test(href.protocol) ? href.href : '#';
                    } catch (error) {
                        link.href = '#';
                    }
                    try {
                        var imageUrl = new URL(favorite.image || '', window.location.origin);
                        if (/^https?:$/.test(imageUrl.protocol)) { image.src = imageUrl.href; }
                    } catch (error) {
                        image.removeAttribute('src');
                    }
                    image.alt = '';
                    titleNode.textContent = favorite.title || 'Formation Ulif';
                    metaNode.textContent = 'Favori';
                    copyNode.appendChild(titleNode);
                    copyNode.appendChild(metaNode);
                    link.appendChild(image);
                    link.appendChild(copyNode);
                    favoritesList.appendChild(link);
                });
            }
        }
    }

    function closeDropdown(dropdown) {
        var toggle = dropdown.querySelector('.ulif-dropdown-toggle');
        var menu = dropdown.querySelector('.ulif-dropdown-menu');
        if (!toggle || !menu) { return; }
        toggle.setAttribute('aria-expanded', 'false');
        menu.hidden = true;
        dropdown.classList.remove('is-open');
    }

    Array.prototype.forEach.call(dropdowns, function (dropdown) {
        var toggle = dropdown.querySelector('.ulif-dropdown-toggle');
        var menu = dropdown.querySelector('.ulif-dropdown-menu');
        if (!toggle || !menu) { return; }
        toggle.addEventListener('click', function (event) {
            event.stopPropagation();
            var willOpen = menu.hidden;
            Array.prototype.forEach.call(dropdowns, closeDropdown);
            if (willOpen) {
                menu.hidden = false;
                toggle.setAttribute('aria-expanded', 'true');
                dropdown.classList.add('is-open');
            }
        });
    });

    document.addEventListener('click', function (event) {
        Array.prototype.forEach.call(dropdowns, function (dropdown) {
            if (!dropdown.contains(event.target)) { closeDropdown(dropdown); }
        });
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') { Array.prototype.forEach.call(dropdowns, closeDropdown); }
    });
}());
</script>

<div class="modal fade" id="annuel" tabindex="-1" role="dialog" aria-labelledby="annualPlanTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document"><div class="modal-content ulif-plan-modal">
        <div class="modal-header"><div><span class="ulif-section-kicker"><?=t("dash_subscription_ulif")?></span><h5 class="modal-title" id="annualPlanTitle"><?=t("dash_plan_modal_title")?></h5></div><button type="button" class="close" data-dismiss="modal" aria-label="<?=t("dash_close")?>"><span aria-hidden="true">&times;</span></button></div>
        <div class="modal-body">
            <?php
            $plan_annual = null; $plan_usd = null;
            if (!empty($plans)) { foreach ($plans as $plan) { if ((int) $plan->id_plan === 2) { $plan_annual = $plan; } if ((int) $plan->id_plan === 4) { $plan_usd = $plan; } } }
            ?>
            <div class="ulif-payment-option"><div><strong><?=t("dash_local_payment")?></strong><span><?=$plan_annual ? number_format($plan_annual->prix, 0, ',', ' ') . ' ' . $plan_annual->devise : t("dash_plan_annual_full")?></span></div><form method="post" action="pay"><input type="hidden" name="data_id" value="0"><input type="hidden" name="id_plan" value="2"><input type="hidden" name="version" value="adhesion"><input type="hidden" name="web" value="1"><button type="submit" class="ulif-button ulif-button--dark"><?=t("dash_continue_btn")?></button></form></div>
            <div class="ulif-payment-option"><div><strong><?=t("dash_card_payment")?></strong><span><?=$plan_usd ? number_format($plan_usd->prix, 0, ',', ' ') . ' ' . $plan_usd->devise : t("dash_plan_annual_full")?></span></div><form action="handleStripePayment2" method="post"><input type="hidden" name="id_module" value="<?=$_SESSION['id_user']?>"><input type="hidden" name="data_id" value="0"><input type="hidden" name="id_plan" value="2"><input type="hidden" name="type" value="adhesion"><input type="hidden" name="version" value="adhesion"><input type="hidden" name="web" value="1"><button class="ulif-button ulif-button--dark" type="submit"><?=t("dash_continue_btn")?></button></form></div>
        </div>
    </div></div>
</div>
