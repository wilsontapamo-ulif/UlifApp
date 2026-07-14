<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Profil du header mobile à afficher (ex. user, admin).
$mobile_header_profile = isset($mobile_header_profile) ? $mobile_header_profile : 'user';

// Charge la configuration des titres par page pour le profil demandé.
$this->config->load('mobile_header', TRUE);
$mobile_header_profiles = $this->config->item('mobile_header_profiles', 'mobile_header');
$mobile_header_pages = (isset($mobile_header_profiles[$mobile_header_profile]))
    ? $mobile_header_profiles[$mobile_header_profile]
    : array();

// Page courante transmise par le contrôleur Pages::u_get().
$mobile_header_current_page = isset($page) ? $page : '';

// Langue active pour le lien logo vers l'accueil.
$lg = $this->config->item('language_abbr');

// Nombre de messages non lus pour le badge de la cloche.
$mobile_header_unread = isset($unread_messages_count) ? (int) $unread_messages_count : 0;

// Actions supplémentaires du header (ex. profil) définies par profil dans mobile_header.php.
$mobile_header_actions_config = $this->config->item('mobile_header_actions', 'mobile_header');
$mobile_header_actions = (isset($mobile_header_actions_config[$mobile_header_profile]))
    ? $mobile_header_actions_config[$mobile_header_profile]
    : array();

// Route messagerie (cloche) selon le profil (user → u/messages, admin → a/amessages).
$mobile_header_messages_routes = $this->config->item('mobile_header_messages_routes', 'mobile_header');
$mobile_header_messages_route = (isset($mobile_header_messages_routes[$mobile_header_profile]))
    ? $mobile_header_messages_routes[$mobile_header_profile]
    : 'u/messages';

// Options d'affichage du header (logo, arc, hauteur) selon le profil.
$mobile_header_options_config = $this->config->item('mobile_header_options', 'mobile_header');
$mobile_header_options = (isset($mobile_header_options_config[$mobile_header_profile]))
    ? $mobile_header_options_config[$mobile_header_profile]
    : array('show_logo' => TRUE, 'show_arc' => TRUE, 'height_px' => 80, 'modifier' => '');
$mobile_header_show_logo = !empty($mobile_header_options['show_logo']); /* Afficher le logo selon le profil. */
$mobile_header_show_arc = !empty($mobile_header_options['show_arc']); /* Afficher l'arc orange selon le profil. */
$mobile_header_modifier = isset($mobile_header_options['modifier']) ? trim($mobile_header_options['modifier']) : ''; /* Classe CSS modificateur. */

// Résolution du titre traduit selon la page courante.
$mobile_header_title_key = '';
if (isset($mobile_header_pages[$mobile_header_current_page]['label'])) {
    $mobile_header_title_key = $mobile_header_pages[$mobile_header_current_page]['label'];
}
$mobile_header_title_full = ($mobile_header_title_key !== '') ? t($mobile_header_title_key) : ucfirst($mobile_header_current_page);

// Découpe le titre : premier mot blanc + reste noir, soulignement blanc sur toute la phrase.
$mobile_header_title_part1 = '';
$mobile_header_title_part2 = $mobile_header_title_full;
$mobile_header_title_space = strpos($mobile_header_title_full, ' ');
if ($mobile_header_title_space !== false) {
    $mobile_header_title_part1 = substr($mobile_header_title_full, 0, $mobile_header_title_space);
    $mobile_header_title_part2 = substr($mobile_header_title_full, $mobile_header_title_space + 1);
}
?>

<?php if (!empty($mobile_header_profile)): ?>
<!-- Header mobile modulaire (profil : <?=$mobile_header_profile?>). -->
<header class="ulif_mobile_header d-md-none<?=($mobile_header_modifier !== '') ? ' '.htmlspecialchars($mobile_header_modifier, ENT_QUOTES, 'UTF-8') : ''?>"
    role="banner"
    aria-label="<?=htmlspecialchars($mobile_header_title_full, ENT_QUOTES, 'UTF-8')?>">
    <?php if ($mobile_header_show_arc): ?>
    <!-- Arc décoratif orange clair (demi-cercle) côté gauche — masqué si show_arc = false. -->
    <div class="ulif_mobile_header_arc" aria-hidden="true"></div>
    <?php endif; ?>
    <div class="ulif_mobile_header_bar">
        <!-- Zone gauche : logo (optionnel) + titre de la page courante. -->
        <div class="ulif_mobile_header_brand">
            <?php if ($mobile_header_show_logo): ?>
            <a href="<?=base_url().$lg.'/'?>" class="ulif_mobile_header_logo_link">
                <img src="<?=base_url().'importations/assets/img/logo.png'?>"
                    alt="ULiF"
                    class="ulif_mobile_header_logo" />
            </a>
            <?php endif; ?>
            <p class="ulif_mobile_header_title">
                <!-- Ligne titre : soulignement blanc continu sous toute la phrase. -->
                <span class="ulif_mobile_header_title_line">
                    <?php if ($mobile_header_title_part1 !== ''): ?>
                    <span class="ulif_mobile_header_title_part1"><?=htmlspecialchars($mobile_header_title_part1, ENT_QUOTES, 'UTF-8')?></span>
                    <?php endif; ?>
                    <?php if ($mobile_header_title_part2 !== ''): ?>
                    <span class="ulif_mobile_header_title_part2"><?=($mobile_header_title_part1 !== '' ? ' ' : '')?><?=htmlspecialchars($mobile_header_title_part2, ENT_QUOTES, 'UTF-8')?></span>
                    <?php endif; ?>
                </span>
            </p>
        </div>
        <!-- Zone droite : cloche notifications + actions configurables (ex. profil). -->
        <div class="ulif_mobile_header_actions">
            <!-- Cloche notifications : route messagerie selon le profil (user ou admin). -->
            <a href="<?=site_url($mobile_header_messages_route)?>"
                class="ulif_mobile_header_action ulif_mobile_header_icon_link"
                aria-label="<?=t('Messages')?>">
                <span class="ulif_mobile_header_icon_wrap">
                    <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => 'bell')); ?>
                    <?php if ($mobile_header_unread > 0): ?>
                    <span class="ulif_mobile_header_badge"><?=$mobile_header_unread?></span>
                    <?php endif; ?>
                </span>
            </a>
            <?php foreach ($mobile_header_actions as $mobile_header_action_item): ?>
                <?php
                // Surbrillance orange lorsque la page courante correspond à l'action.
                $mobile_header_action_is_active = ($mobile_header_current_page === $mobile_header_action_item['page']);
                ?>
            <!-- Action header (icône seule, sans libellé sous l'icône) : <?=$mobile_header_action_item['route']?> -->
            <a href="<?=site_url($mobile_header_action_item['route'])?>"
                class="ulif_mobile_header_action ulif_mobile_header_icon_link<?=$mobile_header_action_is_active ? ' is-active' : ''?>"
                aria-label="<?=t($mobile_header_action_item['label'])?>">
                <span class="ulif_mobile_header_icon_wrap">
                    <?php if (!empty($mobile_header_action_item['icon_svg'])): ?>
                        <?php $this->load->view('templates/partials/ulif_icon', array('icon_name' => $mobile_header_action_item['icon_svg'])); ?>
                    <?php else: ?>
                        <i class="fa <?=$mobile_header_action_item['icon']?>" aria-hidden="true"></i>
                    <?php endif; ?>
                </span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</header>
<?php endif; ?>
