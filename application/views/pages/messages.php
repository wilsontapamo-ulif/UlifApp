<link rel="stylesheet" href="<?=base_url().'importations/assets/css/messages.css'?>?v=20260721b">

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
                
                if ($message->est_non_lu && !$message->est_archive) {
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
            'aujourdhui'    => t('group_today'),
            'cette_semaine' => t('group_this_week'),
            'plus_ancien'   => t('group_older'),
        ];
        ?>

        <!-- EN-TÊTE -->
        <div class="messages-header msg-reveal" style="--msg-reveal-delay: 0ms;">
            <div class="messages-header-left">
                <div class="messages-header-icon">
                    <i class="fa fa-envelope"></i>
                </div>
                <div>
                    <h5 class="messages-header-title"><?=t('user_messages_title')?></h5>
                    <p class="messages-header-subtitle"><?=t('user_messages_subtitle')?></p>
                </div>
            </div>
            <div class="messages-header-right">
                <span class="msg-badge-count" id="msgBadgeCount" style="<?=$nb_non_lus > 0 ? '' : 'display:none;'?>">
                    <i class="fa fa-bell"></i>
                    <span id="msgBadgeCountText"><?=$nb_non_lus?> <?=$nb_non_lus > 1 ? t('user_new_plural') : t('user_new')?></span>
                </span>
                <?php if ($nb_non_lus > 0): ?>
                <button type="button" class="msg-btn msg-btn-secondary msg-btn-sm" id="msgMarkAllReadBtn" onclick="markAllAsRead()" title="Tout marquer comme lu">
                    <i class="fa fa-check-square-o"></i> <?=t('user_mark_all_read')?>
                </button>
                <?php endif; ?>
            </div>
        </div>

        <!-- FILTRES AVANCÉS -->
        <div class="msg-filters-bar msg-reveal" style="--msg-reveal-delay: 100ms;">
            <div class="msg-filters-group" id="msg_user_filters_group">
                <span class="msg-filter-slider" id="msg_user_filter_slider"></span>
                <button class="msg-filter-btn active" data-filter="all" onclick="filterMessages('all')">
                    <i class="fa fa-list"></i> <?=t('all_messages_short')?>
                </button>
                <button class="msg-filter-btn" data-filter="unread" onclick="filterMessages('unread')">
                    <i class="fa fa-circle" style="color: var(--msg-primary);"></i> <?=t('unread')?>
                    <span class="msg-filter-count" id="msgFilterUnreadCount" style="<?=$nb_non_lus > 0 ? '' : 'display:none;'?>"><?=$nb_non_lus?></span>
                </button>
                <button class="msg-filter-btn" data-filter="read" onclick="filterMessages('read')">
                    <i class="fa fa-circle-o"></i> <?=t('read')?>
                </button>
                <button class="msg-filter-btn" data-filter="archived" onclick="filterMessages('archived')">
                    <i class="fa fa-archive"></i> <?=t('archived')?>
                </button>
            </div>
            
            <div class="msg-search-wrapper">
                <i class="fa fa-search"></i>
                <input type="text" id="msg_search_input" placeholder="<?=t('search_message_placeholder')?>" onkeyup="searchMessages()">
            </div>
        </div>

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
                            if ($message->est_archive) {
                                $status_class = 'msg-card-archived';
                                $status_icon = 'fa-archive';
                            } elseif ($message->est_non_lu) {
                                $status_class = 'msg-card-unread';
                                $status_icon = 'fa-circle';
                                $status_color = 'var(--msg-primary)';
                            }
                            $data_status = $message->est_archive ? 'archived' : ($message->est_non_lu ? 'unread' : 'read');
                        ?>
                        <div class="msg-card <?=$status_class?>" 
                             data-id="<?=$message->id_message?>"
                             data-status="<?=$data_status?>"
                             onclick="toggleMessageExpand(<?=$message->id_message?>)">
                            
                            <div class="msg-card-top">
                                <div class="msg-card-status">
                                    <i class="fa <?=$status_icon?>" style="color: <?=$status_color?>;"></i>
                                </div>
                                <div class="msg-card-avatar">
                                    <i class="fa <?=$message->est_non_lu && !$message->est_archive ? 'fa-bell' : 'fa-envelope-open-o'?>"></i>
                                </div>
                                <div class="msg-card-content">
                                    <div class="msg-card-title-row">
                                        <p class="msg-card-title"><?=html_escape($libelle)?></p>
                                        <span class="msg-card-date"><?=$message->date_relative?></span>
                                    </div>
                                    <p class="msg-card-preview"><?=html_escape($preview)?></p>
                                </div>
                                <div class="msg-card-actions">
                                    <?php if($message->est_non_lu && !$message->est_archive): ?>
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
            <div class="msg-empty" id="msgEmptyState" style="display:none;">
                <div class="msg-empty-icon">
                    <i class="fa fa-envelope-o"></i>
                </div>
                <h4><?=t('admin_no_message')?></h4>
                <p><?=t('user_no_messages_view')?></p>
            </div>
        <?php else: ?>
            <div class="msg-empty" id="msgEmptyState">
                <div class="msg-empty-icon">
                    <i class="fa fa-envelope-o"></i>
                </div>
                <h4><?=t('admin_no_message')?></h4>
                <p><?=t('user_no_messages_yet')?></p>
            </div>
        <?php endif; ?>
        </div>
    </div>
</div>

<script>
var MSG_BASE_URL = '<?=base_url() . $lg . '/'?>';
var msgBusyIds = {};

function showToast(message, type) {
    type = type || 'success';
    var container = document.getElementById('msgToastContainer');
    if (!container) return;
    var toast = document.createElement('div');
    toast.className = 'msg-toast msg-toast-' + type;
    var icon = type === 'success' ? 'fa-check-circle' : (type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle');
    toast.innerHTML = '<i class="fa ' + icon + '"></i> <span>' + message + '</span>';
    container.appendChild(toast);
    setTimeout(function () {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(20px)';
        setTimeout(function () { toast.remove(); }, 300);
    }, 3200);
}

function msgPost(url) {
    return fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        credentials: 'same-origin'
    }).then(function (response) {
        return response.text().then(function (text) {
            try {
                return JSON.parse(text);
            } catch (e) {
                throw new Error('Réponse invalide du serveur');
            }
        });
    });
}

function filterMessages(filter) {
    document.querySelectorAll('.msg-filter-btn').forEach(function (btn) {
        btn.classList.remove('active');
    });
    var activeBtn = document.querySelector('.msg-filter-btn[data-filter="' + filter + '"]');
    if (activeBtn) activeBtn.classList.add('active');
    msgSlideUserFilterIndicator(activeBtn);

    document.querySelectorAll('.msg-card').forEach(function (card) {
        if (filter === 'all') {
            card.style.display = '';
        } else {
            card.style.display = card.dataset.status === filter ? '' : 'none';
        }
    });
    refreshEmptyState();
}

function msgSlideUserFilterIndicator(btn) {
    var slider = document.getElementById('msg_user_filter_slider');
    var group = document.getElementById('msg_user_filters_group');
    if (!slider || !btn || !group) return;
    var groupRect = group.getBoundingClientRect();
    var btnRect = btn.getBoundingClientRect();
    slider.style.width = btnRect.width + 'px';
    slider.style.height = btnRect.height + 'px';
    slider.style.transform = 'translateX(' + (btnRect.left - groupRect.left) + 'px)';
}

document.addEventListener('DOMContentLoaded', function () {
    var activeBtn = document.querySelector('#msg_user_filters_group .msg-filter-btn.active');
    if (activeBtn) msgSlideUserFilterIndicator(activeBtn);
    window.addEventListener('resize', function () {
        var current = document.querySelector('#msg_user_filters_group .msg-filter-btn.active');
        if (current) msgSlideUserFilterIndicator(current);
    });
});

function searchMessages() {
    var query = (document.getElementById('msg_search_input').value || '').toLowerCase();
    document.querySelectorAll('.msg-card').forEach(function (card) {
        var title = card.querySelector('.msg-card-title').textContent.toLowerCase();
        var preview = card.querySelector('.msg-card-preview').textContent.toLowerCase();
        card.style.display = (title.indexOf(query) !== -1 || preview.indexOf(query) !== -1) ? '' : 'none';
    });
    refreshEmptyState();
}

function toggleMessageExpand(id) {
    var expand = document.getElementById('msg_expand_' + id);
    if (!expand) return;
    var card = expand.closest('.msg-card');
    card.classList.toggle('open');

    if (card.classList.contains('msg-card-unread') && card.dataset.status === 'unread') {
        markAsRead(id, true);
    }
}

function applyReadUi(card) {
    if (!card) return;
    card.classList.remove('msg-card-unread');
    if (card.dataset.status !== 'archived') {
        card.dataset.status = 'read';
    }
    var icon = card.querySelector('.msg-card-status i');
    if (icon && card.dataset.status !== 'archived') {
        icon.className = 'fa fa-circle-o';
        icon.style.color = '#ccc';
    }
    var avatar = card.querySelector('.msg-card-avatar i');
    if (avatar) avatar.className = 'fa fa-envelope-open-o';
    var markBtn = card.querySelector('.msg-action-mark-read');
    if (markBtn) markBtn.remove();
}

function markAsRead(id, silent) {
    if (msgBusyIds['read_' + id]) return;
    msgBusyIds['read_' + id] = true;
    if (!silent) showToast('Marquage en cours...', 'info');

    msgPost(MSG_BASE_URL + 'mark_message_read/' + id)
        .then(function (data) {
            if (data.success) {
                applyReadUi(document.querySelector('.msg-card[data-id="' + id + '"]'));
                updateUnreadCount(typeof data.unread_count === 'number' ? data.unread_count : null);
                if (!silent) showToast(data.message || 'Message marqué comme lu', 'success');
            } else {
                showToast(data.message || 'Erreur lors du marquage', 'error');
            }
        })
        .catch(function () {
            showToast('Erreur de connexion', 'error');
        })
        .finally(function () {
            delete msgBusyIds['read_' + id];
        });
}

function markAllAsRead() {
    if (msgBusyIds['read_all']) return;
    msgBusyIds['read_all'] = true;
    showToast('Marquage de tous les messages...', 'info');

    msgPost(MSG_BASE_URL + 'mark_all_messages_read')
        .then(function (data) {
            if (data.success) {
                document.querySelectorAll('.msg-card[data-status="unread"]').forEach(function (card) {
                    applyReadUi(card);
                });
                updateUnreadCount(0);
                var btn = document.getElementById('msgMarkAllReadBtn');
                if (btn) btn.remove();
                showToast(data.message || 'Tous les messages ont été marqués comme lus', 'success');
            } else {
                showToast(data.message || 'Erreur lors du marquage', 'error');
            }
        })
        .catch(function () {
            showToast('Erreur de connexion', 'error');
        })
        .finally(function () {
            delete msgBusyIds['read_all'];
        });
}

function toggleArchive(id) {
    if (msgBusyIds['archive_' + id]) return;
    msgBusyIds['archive_' + id] = true;
    showToast('Mise à jour...', 'info');

    msgPost(MSG_BASE_URL + 'toggle_archive/' + id)
        .then(function (data) {
            if (data.success) {
                var card = document.querySelector('.msg-card[data-id="' + id + '"]');
                if (card) {
                    applyReadUi(card);
                    card.dataset.status = data.archived ? 'archived' : 'read';
                    var btnIcon = card.querySelector('.msg-action-archive i');
                    var btn = card.querySelector('.msg-action-archive');
                    if (btnIcon) btnIcon.className = data.archived ? 'fa fa-undo' : 'fa fa-archive';
                    if (btn) btn.title = data.archived ? 'Désarchiver' : 'Archiver';
                    var statusIcon = card.querySelector('.msg-card-status i');
                    if (data.archived) {
                        card.classList.add('msg-card-archived');
                        card.classList.remove('msg-card-unread');
                        if (statusIcon) {
                            statusIcon.className = 'fa fa-archive';
                            statusIcon.style.color = '';
                        }
                    } else {
                        card.classList.remove('msg-card-archived');
                        if (statusIcon) {
                            statusIcon.className = 'fa fa-circle-o';
                            statusIcon.style.color = '#ccc';
                        }
                    }
                    updateUnreadCount(typeof data.unread_count === 'number' ? data.unread_count : null);
                    refreshEmptyState();
                }
                showToast(data.message || (data.archived ? 'Message archivé' : 'Message désarchivé'), data.archived ? 'info' : 'success');
            } else {
                showToast(data.message || 'Erreur lors de l\'archivage', 'error');
            }
        })
        .catch(function () {
            showToast('Erreur de connexion', 'error');
        })
        .finally(function () {
            delete msgBusyIds['archive_' + id];
        });
}

function deleteUserMessage(id) {
    if (!confirm('<?=t('user_confirm_delete')?>')) return;
    if (msgBusyIds['delete_' + id]) return;
    msgBusyIds['delete_' + id] = true;
    showToast('Suppression en cours...', 'info');

    msgPost(MSG_BASE_URL + 'delete_user_message/' + id)
        .then(function (data) {
            if (data.success) {
                var card = document.querySelector('.msg-card[data-id="' + id + '"]');
                if (card) {
                    card.style.opacity = '0';
                    card.style.transform = 'translateX(20px)';
                    setTimeout(function () {
                        card.remove();
                        cleanupEmptyGroups();
                        updateUnreadCount(typeof data.unread_count === 'number' ? data.unread_count : null);
                        refreshEmptyState();
                    }, 250);
                }
                showToast(data.message || 'Message supprimé', 'success');
            } else {
                showToast(data.message || 'Erreur lors de la suppression', 'error');
            }
        })
        .catch(function () {
            showToast('Erreur de connexion', 'error');
        })
        .finally(function () {
            delete msgBusyIds['delete_' + id];
        });
}

function cleanupEmptyGroups() {
    document.querySelectorAll('.msg-date-group-label').forEach(function (label) {
        var next = label.nextElementSibling;
        if (!next || !next.classList.contains('msg-card')) {
            label.remove();
        }
    });
}

function refreshEmptyState() {
    var cards = Array.prototype.slice.call(document.querySelectorAll('.msg-card'));
    var visible = cards.filter(function (c) { return c.style.display !== 'none'; });
    var empty = document.getElementById('msgEmptyState');
    var inbox = document.getElementById('messagesContainer');
    if (!empty) return;
    if (visible.length === 0) {
        empty.style.display = '';
        if (inbox) inbox.style.display = cards.length === 0 ? 'none' : '';
    } else {
        empty.style.display = 'none';
        if (inbox) inbox.style.display = '';
    }
}

function updateUnreadCount(forcedCount) {
    var unreadCount = (typeof forcedCount === 'number')
        ? forcedCount
        : document.querySelectorAll('.msg-card[data-status="unread"]').length;

    var badge = document.getElementById('msgBadgeCount');
    var badgeText = document.getElementById('msgBadgeCountText');
    var filterCount = document.getElementById('msgFilterUnreadCount');
    var markAllBtn = document.getElementById('msgMarkAllReadBtn');

    if (unreadCount > 0) {
        if (badge) badge.style.display = 'inline-flex';
        if (badgeText) badgeText.textContent = unreadCount + ' nouveau' + (unreadCount > 1 ? 'x' : '');
        if (filterCount) {
            filterCount.style.display = '';
            filterCount.textContent = unreadCount;
        }
        if (markAllBtn) markAllBtn.style.display = '';
    } else {
        if (badge) badge.style.display = 'none';
        if (filterCount) filterCount.style.display = 'none';
        if (markAllBtn) markAllBtn.remove();
    }

    // Badges menu / topbar si présents
    document.querySelectorAll('.msg-nav-badge, .ulif-msg-badge, [data-msg-unread-badge]').forEach(function (el) {
        if (unreadCount > 0) {
            el.textContent = unreadCount;
            el.style.display = '';
        } else {
            el.style.display = 'none';
        }
    });
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.msg-card.open').forEach(function (card) {
            card.classList.remove('open');
        });
    }
    if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
        e.preventDefault();
        var searchInput = document.getElementById('msg_search_input');
        if (searchInput) searchInput.focus();
    }
});

document.addEventListener('DOMContentLoaded', function () {
    var shell = document.getElementById('msg_page_shell');
    if (shell) requestAnimationFrame(function () { shell.classList.add('is-ready'); });
});
</script>