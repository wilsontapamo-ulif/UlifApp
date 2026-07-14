<link rel="stylesheet" href="<?=base_url().'importations/assets/css/messages.css'?>?v=20260714">

<div class="offset-md-2 col-sm-12 col-md-10">
    <div class="content_userspace w-100 h-100 messages-modern-wrapper">

        <?php if($flash_message != ""): ?>
        <div class="msg-flash msg-flash-success">
            <i class="fa fa-check-circle"></i>
            <?=$flash_message?>
        </div>
        <?php endif; ?>

        <?php
        // Fonction pour le temps relatif
        function getRelativeTime($date) {
            $now = new DateTime();
            $past = new DateTime($date);
            $diff = $now->diff($past);
            
            if ($diff->y > 0) return 'Il y a ' . $diff->y . ' an' . ($diff->y > 1 ? 's' : '');
            if ($diff->m > 0) return 'Il y a ' . $diff->m . ' mois';
            if ($diff->d > 7) return $past->format('d/m/Y');
            if ($diff->d > 0) return 'Il y a ' . $diff->d . ' jour' . ($diff->d > 1 ? 's' : '');
            if ($diff->h > 0) return 'Il y a ' . $diff->h . ' heure' . ($diff->h > 1 ? 's' : '');
            if ($diff->i > 0) return 'Il y a ' . $diff->i . ' minute' . ($diff->i > 1 ? 's' : '');
            return 'À l\'instant';
        }

        // Traitement des messages
        $groupes = [
            'aujourdhui'    => [],
            'cette_semaine' => [],
            'plus_ancien'   => [],
        ];
        $nb_non_lus = 0;
        $messages_non_lus = [];

        if (count($messages) > 0) {
            $aujourdhui = date('Y-m-d');
            $debut_semaine = date('Y-m-d', strtotime('monday this week'));

            foreach ($messages as $message) {
                $date_msg = date('Y-m-d', strtotime($message->date_envoi));
                
                // Gestion du statut de lecture (ajoutez ces champs dans votre table si nécessaire)
                $message->est_non_lu = isset($message->lu) ? !$message->lu : true;
                $message->est_archive = isset($message->archive) ? $message->archive : false;
                
                if ($message->est_non_lu) {
                    $nb_non_lus++;
                    $messages_non_lus[] = $message->id_message;
                }

                // Date relative
                $message->date_relative = getRelativeTime($message->date_envoi);

                if ($date_msg === $aujourdhui) {
                    $groupes['aujourdhui'][] = $message;
                } elseif ($date_msg >= $debut_semaine) {
                    $groupes['cette_semaine'][] = $message;
                } else {
                    $groupes['plus_ancien'][] = $message;
                }
            }
        }

        $labels_groupes = [
            'aujourdhui'    => t("group_today"),
            'cette_semaine' => t("group_this_week"),
            'plus_ancien'   => t("group_older"),
        ];
        ?>

        <!-- EN-TÊTE MODERNE -->
        <div class="messages-header">
            <div class="messages-header-left">
                <div class="messages-header-icon">
                    <i class="fa fa-envelope"></i>
                </div>
                <div>
                    <h5 class="messages-header-title"><?=t("all_messages")?></h5>
                    <p class="messages-header-subtitle"><?=t("consult_messages")?></p>
                </div>
            </div>
            <div class="messages-header-right">
                <?php if ($nb_non_lus > 0): ?>
                <span class="msg-badge-count">
                    <i class="fa fa-bell"></i>
                    <?=$nb_non_lus?> <?=($nb_non_lus > 1 ? t("new_plural") : t("new_singular"))?>
                </span>
                <?php endif; ?>
                <button class="msg-theme-toggle" onclick="toggleTheme()" title="Mode sombre/clair">
                    <i class="fa fa-moon-o"></i>
                </button>
            </div>
        </div>

        <!-- FILTRES AVANCÉS -->
        <div class="msg-filters-bar">
            <div class="msg-filters-group">
                <button class="msg-filter-btn active" data-filter="all" onclick="filterMessages('all')">
                    <i class="fa fa-list"></i> Tous
                </button>
                <button class="msg-filter-btn" data-filter="unread" onclick="filterMessages('unread')">
                    <i class="fa fa-circle" style="color: var(--msg-primary);"></i> Non lus
                    <?php if($nb_non_lus > 0): ?>
                    <span class="msg-filter-count"><?=$nb_non_lus?></span>
                    <?php endif; ?>
                </button>
                <button class="msg-filter-btn" data-filter="read" onclick="filterMessages('read')">
                    <i class="fa fa-circle-o"></i> Lus
                </button>
                <button class="msg-filter-btn" data-filter="archived" onclick="filterMessages('archived')">
                    <i class="fa fa-archive"></i> Archivés
                </button>
            </div>
            
            <div class="msg-search-wrapper">
                <i class="fa fa-search"></i>
                <input type="text" id="msg_search_input" placeholder="Rechercher un message..." onkeyup="searchMessages()">
            </div>
            
            <div class="msg-per-page">
                <label>Afficher :</label>
                <select onchange="changePerPage(this.value)">
                    <option value="10">10</option>
                    <option value="25" selected>25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
        </div>

        <!-- LISTE DES MESSAGES -->
        <?php if (count($messages) > 0): ?>
            <div class="messages-inbox" id="messagesContainer">
                <?php foreach ($groupes as $cle => $liste_messages): ?>
                    <?php if (count($liste_messages) > 0): ?>
                        <p class="msg-date-group-label" data-group="<?=$cle?>"><?=$labels_groupes[$cle]?></p>
                        <?php foreach ($liste_messages as $message):
                            $libelle = localized_db_field($message, 'libelle');
                            $description = strip_tags(localized_db_field($message, 'description'));
                            $preview = (strlen($description) > 110) ? substr($description, 0, 110) . '...' : $description;
                            
                            $status_class = '';
                            $status_icon = 'fa-circle-o';
                            if ($message->est_non_lu) {
                                $status_class = 'msg-card-unread';
                                $status_icon = 'fa-circle';
                            } elseif ($message->est_archive) {
                                $status_class = 'msg-card-archived';
                                $status_icon = 'fa-archive';
                            }
                        ?>
                        <div class="msg-card <?=$status_class?>" 
                             data-id="<?=$message->id_message?>"
                             data-status="<?=$message->est_non_lu ? 'unread' : ($message->est_archive ? 'archived' : 'read')?>"
                             onclick="toggleMessageExpand(<?=$message->id_message?>)">
                            
                            <div class="msg-card-top">
                                <div class="msg-card-status">
                                    <i class="fa <?=$status_icon?>" style="color: <?=$message->est_non_lu ? 'var(--msg-primary)' : '#ccc'?>;"></i>
                                </div>
                                <div class="msg-card-avatar">
                                    <i class="fa <?=$message->est_non_lu ? 'fa-bell' : 'fa-envelope-open-o'?>"></i>
                                </div>
                                <div class="msg-card-content">
                                    <div class="msg-card-title-row">
                                        <p class="msg-card-title"><?=html_escape($libelle)?></p>
                                        <span class="msg-card-date"><?=$message->date_relative?></span>
                                    </div>
                                    <p class="msg-card-preview"><?=html_escape($preview)?></p>
                                </div>
                                <div class="msg-card-actions">
                                    <?php if($message->est_non_lu): ?>
                                    <button class="msg-action-btn msg-action-mark-read" onclick="event.stopPropagation(); markAsRead(<?=$message->id_message?>)">
                                        <i class="fa fa-check"></i>
                                    </button>
                                    <?php endif; ?>
                                    <button class="msg-action-btn msg-action-archive" onclick="event.stopPropagation(); toggleArchive(<?=$message->id_message?>)">
                                        <i class="fa <?=$message->est_archive ? 'fa-undo' : 'fa-archive'?>"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- CONTENU EXPANDÉ -->
                            <div class="msg-card-expanded" id="msg_expand_<?=$message->id_message?>">
                                <div class="msg-card-expanded-content">
                                    <?=nl2br(html_escape($description))?>
                                </div>
                                <div class="msg-card-expanded-actions">
                                    <button class="msg-btn msg-btn-secondary" onclick="event.stopPropagation(); replyMessage(<?=$message->id_message?>)">
                                        <i class="fa fa-reply"></i> Répondre
                                    </button>
                                    <button class="msg-btn msg-btn-secondary" onclick="event.stopPropagation(); forwardMessage(<?=$message->id_message?>)">
                                        <i class="fa fa-share"></i> Transférer
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            
            <!-- CHARGEMENT INFINI / PAGINATION -->
            <div class="msg-infinite-scroll" id="infiniteScroll">
                <div class="msg-loader" style="display: none;">
                    <i class="fa fa-spinner fa-spin"></i> Chargement...
                </div>
                <?php if (isset($links)): ?>
                <div class="msg-pagination" align="center">
                    <?=$links?>
                </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="msg-empty">
                <div class="msg-empty-icon">
                    <i class="fa fa-envelope-o"></i>
                </div>
                <h4><?=t("no_messages")?></h4>
                <p><?=t("no_messages_description")?></p>
            </div>
        <?php endif; ?>

        <!-- INDICATEUR DE CONNEXION WEBSOCKET -->
        <div class="msg-connection-status" id="connectionStatus">
            <i class="fa fa-circle" style="color: #28a745;"></i>
            <span>Connecté</span>
        </div>

    </div>
</div>

<script>
// Fonction pour obtenir le temps relatif (JS)
function getRelativeTimeJS(date) {
    const now = new Date();
    const past = new Date(date);
    const diff = Math.floor((now - past) / 1000);
    
    if (diff < 60) return 'À l\'instant';
    if (diff < 3600) return 'Il y a ' + Math.floor(diff / 60) + ' minutes';
    if (diff < 86400) return 'Il y a ' + Math.floor(diff / 3600) + ' heures';
    if (diff < 604800) return 'Il y a ' + Math.floor(diff / 86400) + ' jours';
    return past.toLocaleDateString('fr-FR');
}

// Filtrage des messages
function filterMessages(filter) {
    document.querySelectorAll('.msg-filter-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelector(`.msg-filter-btn[data-filter="${filter}"]`).classList.add('active');
    
    document.querySelectorAll('.msg-card').forEach(card => {
        if (filter === 'all') {
            card.style.display = '';
        } else {
            card.style.display = card.dataset.status === filter ? '' : 'none';
        }
    });
}

// Recherche de messages
function searchMessages() {
    const query = document.getElementById('msg_search_input').value.toLowerCase();
    document.querySelectorAll('.msg-card').forEach(card => {
        const title = card.querySelector('.msg-card-title').textContent.toLowerCase();
        const preview = card.querySelector('.msg-card-preview').textContent.toLowerCase();
        card.style.display = (title.includes(query) || preview.includes(query)) ? '' : 'none';
    });
}

// Expansion des messages
function toggleMessageExpand(id) {
    const expand = document.getElementById('msg_expand_' + id);
    const card = expand.closest('.msg-card');
    card.classList.toggle('open');
    
    // Marquer comme lu automatiquement
    if (card.classList.contains('msg-card-unread')) {
        markAsRead(id);
    }
}

// Marquer comme lu
function markAsRead(id) {
    fetch('<?=base_url()?>mark_message_read/' + id, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const card = document.querySelector(`.msg-card[data-id="${id}"]`);
            card.classList.remove('msg-card-unread');
            card.dataset.status = 'read';
            const icon = card.querySelector('.msg-card-status i');
            icon.className = 'fa fa-circle-o';
            icon.style.color = '#ccc';
            // Mise à jour du compteur
            updateUnreadCount();
        }
    })
    .catch(error => console.error('Error:', error));
}

// Archiver/Désarchiver
function toggleArchive(id) {
    fetch('<?=base_url()?>toggle_archive/' + id, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const card = document.querySelector(`.msg-card[data-id="${id}"]`);
            card.dataset.status = data.archived ? 'archived' : 'read';
            const btn = card.querySelector('.msg-action-archive i');
            btn.className = data.archived ? 'fa fa-undo' : 'fa fa-archive';
            if (data.archived) {
                card.classList.add('msg-card-archived');
            } else {
                card.classList.remove('msg-card-archived');
            }
        }
    })
    .catch(error => console.error('Error:', error));
}

// Répondre à un message
function replyMessage(id) {
    window.location.href = '<?=base_url()?>reply_message/' + id;
}

// Transférer un message
function forwardMessage(id) {
    window.location.href = '<?=base_url()?>forward_message/' + id;
}

// Mise à jour du compteur de non lus
function updateUnreadCount() {
    const unreadCount = document.querySelectorAll('.msg-card-unread').length;
    const badge = document.querySelector('.msg-badge-count');
    const filterCount = document.querySelector('.msg-filter-count');
    const filterBtn = document.querySelector('.msg-filter-btn[data-filter="unread"]');
    
    if (unreadCount > 0) {
        if (badge) {
            badge.innerHTML = '<i class="fa fa-bell"></i> ' + unreadCount + ' nouveau' + (unreadCount > 1 ? 'x' : '');
            badge.style.display = 'inline-flex';
        }
        if (filterCount) {
            filterCount.textContent = unreadCount;
        }
        if (filterBtn && !filterBtn.querySelector('.msg-filter-count')) {
            filterBtn.innerHTML += '<span class="msg-filter-count">' + unreadCount + '</span>';
        }
    } else {
        if (badge) badge.style.display = 'none';
        if (filterCount) filterCount.remove();
    }
}

// Changement du nombre d'éléments par page
function changePerPage(value) {
    window.location.href = updateQueryStringParameter(window.location.href, 'per_page', value);
}

// Helper pour mettre à jour les paramètres URL
function updateQueryStringParameter(uri, key, value) {
    const re = new RegExp("([?&])" + key + "=.*?(&|$)", "i");
    const separator = uri.indexOf('?') !== -1 ? "&" : "?";
    if (uri.match(re)) {
        return uri.replace(re, '$1' + key + "=" + value + '$2');
    } else {
        return uri + separator + key + "=" + value;
    }
}

// Thème sombre/clair
function toggleTheme() {
    document.body.classList.toggle('dark-theme');
    const icon = document.querySelector('.msg-theme-toggle i');
    if (document.body.classList.contains('dark-theme')) {
        icon.className = 'fa fa-sun-o';
        localStorage.setItem('theme', 'dark');
    } else {
        icon.className = 'fa fa-moon-o';
        localStorage.setItem('theme', 'light');
    }
}

// Rétablir le thème sauvegardé
if (localStorage.getItem('theme') === 'dark') {
    document.body.classList.add('dark-theme');
    const icon = document.querySelector('.msg-theme-toggle i');
    if (icon) icon.className = 'fa fa-sun-o';
}

// WebSocket pour notifications en temps réel
let ws = null;
let reconnectAttempts = 0;
const maxReconnectAttempts = 10;

function connectWebSocket() {
    const statusEl = document.getElementById('connectionStatus');
    if (!statusEl) return;
    
    const protocol = window.location.protocol === 'https:' ? 'wss:' : 'ws:';
    const wsUrl = protocol + '//' + window.location.host + '/ws/messages';
    
    try {
        ws = new WebSocket(wsUrl);
        
        ws.onopen = function() {
            statusEl.querySelector('i').style.color = '#28a745';
            statusEl.querySelector('span').textContent = 'Connecté';
            reconnectAttempts = 0;
        };
        
        ws.onmessage = function(event) {
            try {
                const data = JSON.parse(event.data);
                if (data.type === 'new_message') {
                    // Afficher une notification
                    if (Notification.permission === 'granted') {
                        new Notification('Nouveau message', {
                            body: data.message || 'Vous avez reçu un nouveau message',
                            icon: '<?=base_url()?>assets/img/icon.png'
                        });
                    }
                    // Recharger pour afficher le nouveau message
                    setTimeout(() => location.reload(), 2000);
                }
            } catch (e) {
                console.error('Erreur de traitement du message WebSocket:', e);
            }
        };
        
        ws.onclose = function() {
            statusEl.querySelector('i').style.color = '#ff4444';
            statusEl.querySelector('span').textContent = 'Déconnecté';
            // Reconnexion automatique
            if (reconnectAttempts < maxReconnectAttempts) {
                reconnectAttempts++;
                setTimeout(connectWebSocket, 5000);
            }
        };
        
        ws.onerror = function(error) {
            console.error('Erreur WebSocket:', error);
            ws.close();
        };
    } catch (e) {
        console.error('Erreur de connexion WebSocket:', e);
        setTimeout(connectWebSocket, 5000);
    }
}

// Démarrer la connexion WebSocket
connectWebSocket();

// Auto-refresh toutes les 5 minutes
setInterval(function() {
    if (document.hidden) return;
    fetch('<?=base_url()?>check_new_messages', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.new_messages > 0) {
            // Afficher une notification
            if (Notification.permission === 'granted') {
                new Notification('Nouveaux messages', {
                    body: 'Vous avez ' + data.new_messages + ' nouveau(x) message(s)',
                    icon: '<?=base_url()?>assets/img/icon.png'
                });
            }
            // Recharger pour afficher les nouveaux messages
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}, 300000); // 5 minutes

// Demander la permission pour les notifications
if ('Notification' in window && Notification.permission === 'default') {
    Notification.requestPermission();
}

// Navigation au clavier - Accessibilité
document.addEventListener('keydown', function(e) {
    // Échap pour fermer les messages expandés
    if (e.key === 'Escape') {
        document.querySelectorAll('.msg-card.open').forEach(card => {
            card.classList.remove('open');
        });
    }
    
    // Ctrl+F pour focus sur la recherche
    if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
        e.preventDefault();
        document.getElementById('msg_search_input').focus();
    }
});
</script>