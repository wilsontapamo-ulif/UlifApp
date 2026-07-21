<link rel="stylesheet" href="<?=base_url().'importations/assets/css/messages.css'?>?v=20260714">

<div class="offset-md-2 col-sm-12 col-md-10">
    <div class="content_userspace w-100 h-100 messages-modern-wrapper">
        <div class="msg-page-shell" id="msg_page_shell">
        <div class="msg-page-shell__grid"></div>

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

        // Récupération des IDs archivés
        $archived_ids = [];
        if (isset($archived_message_ids) && is_array($archived_message_ids)) {
            $archived_ids = $archived_message_ids;
        }

        // Traitement des messages
        $groupes = [
            'aujourdhui'    => [],
            'cette_semaine' => [],
            'plus_ancien'   => [],
        ];
        $nb_non_lus = 0;

        if (count($messages) > 0) {
            $aujourdhui = date('Y-m-d');
            $debut_semaine = date('Y-m-d', strtotime('monday this week'));

            foreach ($messages as $message) {
                $date_msg = date('Y-m-d', strtotime($message->date_envoi));
                
                // Statut de lecture réel depuis is_read_user
                $message->est_non_lu = !(int)$message->is_read_user;
                $message->est_archive = in_array($message->id_message, $archived_ids);
                
                if ($message->est_non_lu) {
                    $nb_non_lus++;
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
            'aujourdhui'    => "Aujourd'hui",
            'cette_semaine' => 'Cette semaine',
            'plus_ancien'   => 'Plus ancien',
        ];
        ?>

        <!-- EN-TÊTE -->
        <div class="messages-header msg-reveal" style="--msg-reveal-delay: 0ms;">
            <div class="messages-header-left">
                <div class="messages-header-icon">
                    <i class="fa fa-envelope"></i>
                </div>
                <div>
                    <h5 class="messages-header-title">Mes messages</h5>
                    <p class="messages-header-subtitle">Consultez vos notifications et annonces</p>
                </div>
            </div>
            <div class="messages-header-right">
                <?php if ($nb_non_lus > 0): ?>
                <span class="msg-badge-count">
                    <i class="fa fa-bell"></i>
                    <?=$nb_non_lus?> nouveau<?=$nb_non_lus > 1 ? 'x' : ''?>
                </span>
                <?php endif; ?>
            </div>
        </div>

        <!-- FILTRES AVANCÉS -->
        <div class="msg-filters-bar msg-reveal" style="--msg-reveal-delay: 100ms;">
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
        </div>

        <?php
        // Compter les messages par catégorie pour les filtres
        $nb_total = count($messages);
        $nb_lus = 0;
        $nb_archives = 0;
        foreach ($messages as $m) {
            if ($m->est_archive) $nb_archives++;
            if (!(int)$m->is_read_user && !in_array($m->id_message, $archived_ids)) $nb_lus++;
        }
        $nb_non_lus_calc = $nb_total - $nb_archives - $nb_lus;
        if ($nb_non_lus_calc < 0) $nb_non_lus_calc = 0;
        $nb_lus_calc = $nb_total - $nb_non_lus_calc - $nb_archives;
        ?>

        <!-- TOAST CONTAINER -->
        <div class="msg-toast-container" id="msgToastContainer"></div>

        <!-- LISTE DES MESSAGES -->
        <?php if (count($messages) > 0): ?>
            <div class="messages-inbox msg-reveal" id="messagesContainer" style="--msg-reveal-delay: 180ms;">
                <?php foreach ($groupes as $cle => $liste_messages): ?>
                    <?php if (count($liste_messages) > 0): ?>
                        <p class="msg-date-group-label" data-group="<?=$cle?>"><?=$labels_groupes[$cle]?></p>
                        <?php foreach ($liste_messages as $message):
                            $libelle = isset($message->libelle) ? $message->libelle : 'Sans titre';
                            $description = strip_tags(isset($message->description) ? $message->description : '');
                            $preview = (strlen($description) > 110) ? substr($description, 0, 110) . '...' : $description;
                            
                            $status_class = '';
                            $status_icon = 'fa-circle-o';
                            $status_color = '#ccc';
                            if ($message->est_non_lu) {
                                $status_class = 'msg-card-unread';
                                $status_icon = 'fa-circle';
                                $status_color = 'var(--msg-primary)';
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
                                    <i class="fa <?=$status_icon?>" style="color: <?=$status_color?>;"></i>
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
                                    <button class="msg-action-btn msg-action-mark-read" onclick="event.stopPropagation(); markAsRead(<?=$message->id_message?>)" title="Marquer comme lu">
                                        <i class="fa fa-check"></i>
                                    </button>
                                    <?php endif; ?>
                                    <button class="msg-action-btn msg-action-archive" onclick="event.stopPropagation(); toggleArchive(<?=$message->id_message?>)" title="<?=$message->est_archive ? 'Désarchiver' : 'Archiver'?>">
                                        <i class="fa <?=$message->est_archive ? 'fa-undo' : 'fa-archive'?>"></i>
                                    </button>
                                    <button class="msg-action-btn msg-action-delete" onclick="event.stopPropagation(); deleteUserMessage(<?=$message->id_message?>)" title="Supprimer">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- CONTENU EXPANDÉ -->
                            <div class="msg-card-expanded" id="msg_expand_<?=$message->id_message?>">
                                <div class="msg-card-expanded-content">
                                    <?=nl2br(html_escape($description))?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="msg-empty">
                <div class="msg-empty-icon">
                    <i class="fa fa-envelope-o"></i>
                </div>
                <h4>Aucun message</h4>
                <p>Vous n'avez reçu aucun message pour le moment.</p>
            </div>
        <?php endif; ?>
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
    if (diff < 3600) return 'Il y a ' + Math.floor(diff / 60) + ' min';
    if (diff < 86400) return 'Il y a ' + Math.floor(diff / 3600) + 'h';
    if (diff < 604800) return 'Il y a ' + Math.floor(diff / 86400) + ' jours';
    return past.toLocaleDateString('fr-FR');
}

// Toast notification
function showToast(message, type = 'success') {
    const container = document.getElementById('msgToastContainer');
    if (!container) return;
    const toast = document.createElement('div');
    toast.className = 'msg-toast msg-toast-' + type;
    const icon = type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle';
    toast.innerHTML = '<i class="fa ' + icon + '"></i> ' + message;
    container.appendChild(toast);
    setTimeout(() => { toast.style.opacity = '0'; toast.style.transform = 'translateX(20px)'; setTimeout(() => toast.remove(), 300); }, 3000);
}

// Filtrage des messages
function filterMessages(filter) {
    document.querySelectorAll('.msg-filter-btn').forEach(btn => btn.classList.remove('active'));
    const activeBtn = document.querySelector(`.msg-filter-btn[data-filter="${filter}"]`);
    if (activeBtn) activeBtn.classList.add('active');
    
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
    const baseUrl = '<?=base_url() . $lg . '/'?>';
    showToast('Mise à jour...', 'info');
    fetch(baseUrl + 'mark_message_read/' + id, {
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
            if (card) {
                card.classList.remove('msg-card-unread');
                card.dataset.status = 'read';
                const icon = card.querySelector('.msg-card-status i');
                if (icon) { icon.className = 'fa fa-circle-o'; icon.style.color = '#ccc'; }
                updateUnreadCount();
            }
            showToast(data.message || 'Message marqué comme lu', 'success');
        } else {
            showToast(data.message || 'Erreur lors du marquage', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Erreur de connexion', 'error');
    });
}

// Archiver/Désarchiver
function toggleArchive(id) {
    const baseUrl = '<?=base_url() . $lg . '/'?>';
    showToast('Mise à jour...', 'info');
    fetch(baseUrl + 'toggle_archive/' + id, {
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
            if (card) {
                card.dataset.status = data.archived ? 'archived' : 'read';
                const btn = card.querySelector('.msg-action-archive i');
                if (btn) btn.className = data.archived ? 'fa fa-undo' : 'fa fa-archive';
                if (data.archived) {
                    card.classList.add('msg-card-archived');
                } else {
                    card.classList.remove('msg-card-archived');
                }
                updateUnreadCount();
            }
            showToast(data.message || (data.archived ? 'Message archivé' : 'Message désarchivé'), data.archived ? 'info' : 'success');
        } else {
            showToast(data.message || 'Erreur lors de l\'archivage', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Erreur de connexion', 'error');
    });
}

// Suppression côté utilisateur (soft delete, ne touche pas les autres destinataires)
function deleteUserMessage(id) {
    if (!confirm('Supprimer ce message ? Cette action est irréversible pour vous.')) return;
    const baseUrl = '<?=base_url() . $lg . '/'?>';
    showToast('Suppression en cours...', 'info');
    fetch(baseUrl + 'delete_user_message/' + id, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const card = document.querySelector(`.msg-card[data-id="${id}"]`);
            if (card) {
                card.style.opacity = '0';
                card.style.transform = 'translateX(20px)';
                setTimeout(() => { card.remove(); updateUnreadCount(); }, 250);
            }
            showToast(data.message || 'Message supprimé', 'success');
        } else {
            showToast(data.message || 'Erreur lors de la suppression', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Erreur de connexion', 'error');
    });
}

// Mise à jour du compteur de non lus
function updateUnreadCount() {
    const unreadCount = document.querySelectorAll('.msg-card[data-status="unread"]').length;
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
            const count = document.createElement('span');
            count.className = 'msg-filter-count';
            count.textContent = unreadCount;
            filterBtn.appendChild(count);
        }
    } else {
        if (badge) badge.style.display = 'none';
        if (filterCount) filterCount.remove();
    }
}

// Navigation au clavier
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.msg-card.open').forEach(card => {
            card.classList.remove('open');
        });
    }
    if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
        e.preventDefault();
        const searchInput = document.getElementById('msg_search_input');
        if (searchInput) searchInput.focus();
    }
});

// Déclenche les animations d'entrée (façon stats.css)
document.addEventListener('DOMContentLoaded', function () {
    var shell = document.getElementById('msg_page_shell');
    if (shell) requestAnimationFrame(function () { shell.classList.add('is-ready'); });
});
</script>