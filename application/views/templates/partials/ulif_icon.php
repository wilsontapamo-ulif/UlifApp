<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$icon_name = isset($icon_name) ? $icon_name : 'circle';
$icon_class = isset($icon_class) ? $icon_class : '';
$icon_paths = array(
    'home' => '<path d="M3 10.8 12 3l9 7.8"/><path d="M5 9.5V21h14V9.5"/><path d="M9 21v-7h6v7"/>',
    'home-solid' => '<path d="M12 2.3 2.5 10.5a1 1 0 0 0 .7 1.8H4v8.2A1.5 1.5 0 0 0 5.5 22H10v-6h4v6h4.5a1.5 1.5 0 0 0 1.5-1.5v-8.2h.8a1 1 0 0 0 .7-1.8L12 2.3Z"/>',
    'courses' => '<path d="m3 7 9-4 9 4-9 4-9-4Z"/><path d="M7 9v6c0 1.7 2.2 3 5 3s5-1.3 5-3V9"/><path d="M21 7v6"/>',
    'courses-solid' => '<path d="m2.4 6.1 9-4a1.5 1.5 0 0 1 1.2 0l9 4a.7.7 0 0 1 0 1.3l-9 4a1.5 1.5 0 0 1-1.2 0l-9-4a.7.7 0 0 1 0-1.3Z"/><path d="M6 10.3v5.2C6 18 8.7 20 12 20s6-2 6-4.5v-5.2l-4.6 2a3.5 3.5 0 0 1-2.8 0l-4.6-2Z"/><path d="M20 8.6h2v6h-2z"/>',
    'stats' => '<path d="M4 20V10"/><path d="M10 20V4"/><path d="M16 20v-7"/><path d="M22 20H2"/>',
    'stats-solid' => '<path d="M3 10.5A1.5 1.5 0 0 1 4.5 9h2A1.5 1.5 0 0 1 8 10.5V21H3V10.5ZM10 4.5A1.5 1.5 0 0 1 11.5 3h2A1.5 1.5 0 0 1 15 4.5V21h-5V4.5ZM17 13.5a1.5 1.5 0 0 1 1.5-1.5h2a1.5 1.5 0 0 1 1.5 1.5V21h-5v-7.5Z"/>',
    'messages' => '<rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/>',
    'messages-solid' => '<path d="M5 4h14a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3Z"/><path d="m4.5 7 7.5 5.5L19.5 7" fill="none" stroke="#fff" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>',
    'wallet' => '<path d="M4 6.5h13a3 3 0 0 1 3 3V18H5a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3h12"/><path d="M16 11h6v4h-6a2 2 0 0 1 0-4Z"/>',
    'wallet-solid' => '<path d="M5 3h13a2 2 0 0 1 2 2v2H5a2 2 0 0 0 0 4h17v8a2 2 0 0 1-2 2H5a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4Z"/><path d="M15 12h7v5h-7a2.5 2.5 0 0 1 0-5Z" fill="#fff"/><circle cx="16" cy="14.5" r="1"/>',
    'settings' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-2.8 2.8-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.6v.2h-4V21a1.7 1.7 0 0 0-1-1.6 1.7 1.7 0 0 0-1.9.3l-.1.1L4.2 17l.1-.1a1.7 1.7 0 0 0 .3-1.9A1.7 1.7 0 0 0 3 14H2.8v-4H3a1.7 1.7 0 0 0 1.6-1 1.7 1.7 0 0 0-.3-1.9L4.2 7 7 4.2l.1.1A1.7 1.7 0 0 0 9 4.6a1.7 1.7 0 0 0 1-1.6v-.2h4V3a1.7 1.7 0 0 0 1 1.6 1.7 1.7 0 0 0 1.9-.3l.1-.1L19.8 7l-.1.1a1.7 1.7 0 0 0-.3 1.9 1.7 1.7 0 0 0 1.6 1h.2v4H21a1.7 1.7 0 0 0-1.6 1Z"/>',
    'settings-solid' => '<path d="M21.4 10.3 19.6 10a8 8 0 0 0-.7-1.7l1.1-1.5a1 1 0 0 0-.1-1.3l-1.4-1.4a1 1 0 0 0-1.3-.1l-1.5 1.1A8 8 0 0 0 14 4.4l-.3-1.8a1 1 0 0 0-1-.8h-2a1 1 0 0 0-1 .8L9.4 4.4a8 8 0 0 0-1.7.7L6.2 4a1 1 0 0 0-1.3.1L3.5 5.5a1 1 0 0 0-.1 1.3l1.1 1.5a8 8 0 0 0-.7 1.7l-1.8.3a1 1 0 0 0-.8 1v2a1 1 0 0 0 .8 1l1.8.3a8 8 0 0 0 .7 1.7l-1.1 1.5a1 1 0 0 0 .1 1.3l1.4 1.4a1 1 0 0 0 1.3.1l1.5-1.1a8 8 0 0 0 1.7.7l.3 1.8a1 1 0 0 0 1 .8h2a1 1 0 0 0 1-.8l.3-1.8a8 8 0 0 0 1.7-.7l1.5 1.1a1 1 0 0 0 1.3-.1l1.4-1.4a1 1 0 0 0 .1-1.3l-1.1-1.5a8 8 0 0 0 .7-1.7l1.8-.3a1 1 0 0 0 .8-1v-2a1 1 0 0 0-.8-1Z"/><circle cx="11.7" cy="12.3" r="3.2" fill="#fff"/>',
    'bell' => '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/>',
    'bell-solid' => '<path d="M20.6 16.1c-1.1-1.2-1.6-2.8-1.6-4.4V9a7 7 0 0 0-14 0v2.7c0 1.6-.5 3.2-1.6 4.4L2.3 17.3A1 1 0 0 0 3 19h18a1 1 0 0 0 .7-1.7l-1.1-1.2ZM9 20a3 3 0 0 0 6 0H9Z"/>',
    'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
    'user-solid' => '<circle cx="12" cy="7.5" r="4.5"/><path d="M3 22a9 9 0 0 1 18 0H3Z"/>',
    'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
    'logout' => '<path d="M10 17l5-5-5-5"/><path d="M15 12H3"/><path d="M15 4h5a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1h-5"/>',
    'logout-solid' => '<path d="M13 2h7a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2h-7a1 1 0 0 1-1-1v-5h2v3h5V5h-5v3h-2V3a1 1 0 0 1 1-1Z"/><path d="m8.7 6.8 4.5 4.5a1 1 0 0 1 0 1.4l-4.5 4.5a1 1 0 0 1-1.7-.7V14H3a2 2 0 0 1 0-4h4V7.5a1 1 0 0 1 1.7-.7Z"/>',
    'users' => '<circle cx="9" cy="8" r="4"/><path d="M2 21a7 7 0 0 1 14 0"/><path d="M16 4a4 4 0 0 1 0 8"/><path d="M18 15a6 6 0 0 1 4 6"/>',
    'users-solid' => '<circle cx="8.5" cy="7.5" r="4.5"/><path d="M1 22a7.5 7.5 0 0 1 15 0H1Z"/><path d="M15.5 3.3a4.2 4.2 0 0 1 0 8.4 6.2 6.2 0 0 0 0-8.4ZM16.8 14.2A7 7 0 0 1 23 21v1h-5a9.5 9.5 0 0 0-3-6.9c.6-.4 1.2-.7 1.8-.9Z"/>',
    'flame' => '<path d="M12 22c4 0 7-3 7-7 0-3-1.5-5.5-4-8 .2 3-1.2 4.2-2.4 4.8.2-3.8-2-7-5-9.8.3 3.5-.7 5.7-2.7 8C3.5 11.6 3 13.2 3 15c0 4 4 7 9 7Z"/><path d="M9 18c0-2 1.2-3.2 3-5 0 2 2 2.5 2 5a2.5 2.5 0 0 1-5 0Z"/>',
    'award' => '<circle cx="12" cy="8" r="6"/><path d="m8 13-2 9 6-3 6 3-2-9"/>',
    'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    'heart' => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/>',
    'arrow' => '<path d="M5 12h14"/><path d="m14 7 5 5-5 5"/>',
    'play' => '<circle cx="12" cy="12" r="9"/><path d="m10 8 6 4-6 4V8Z"/>',
    'book' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5v14Z"/><path d="M4 19.5A2.5 2.5 0 0 0 6.5 22H20v-5"/>',
    'check' => '<path d="m5 12 4 4L19 6"/>',
    'target' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
    'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>',
    'sparkles' => '<path d="m12 3 1.2 3.8L17 8l-3.8 1.2L12 13l-1.2-3.8L7 8l3.8-1.2L12 3Z"/><path d="m19 14 .7 2.3L22 17l-2.3.7L19 20l-.7-2.3L16 17l2.3-.7L19 14Z"/><path d="m5 13 .7 2.3L8 16l-2.3.7L5 19l-.7-2.3L2 16l2.3-.7L5 13Z"/>',
    'circle' => '<circle cx="12" cy="12" r="9"/>'
);
$icon_markup = isset($icon_paths[$icon_name]) ? $icon_paths[$icon_name] : $icon_paths['circle'];
$icon_is_solid = substr($icon_name, -6) === '-solid';
?>
<svg class="ulif-icon <?=htmlspecialchars($icon_class, ENT_QUOTES, 'UTF-8')?>" viewBox="0 0 24 24" fill="<?=$icon_is_solid ? 'currentColor' : 'none'?>" stroke="<?=$icon_is_solid ? 'none' : 'currentColor'?>" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><?=$icon_markup?></svg>
