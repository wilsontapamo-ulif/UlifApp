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
        // Statistiques réelles
        $total_page = count($messages);
        $total_ce_mois = 0;
        $debut_mois = date('Y-m-01');
        $total_destinataires = 0;
        $total_taux_ouverture = 0;
        $nb_avec_stats = 0;
        
        foreach ($messages as $m) {
            if (date('Y-m-d', strtotime($m->date_envoi)) >= $debut_mois) {
                $total_ce_mois++;
            }
            $recipients = $this->admin_model->get_message_recipients_count($m);
            $total_destinataires += $recipients;
            $read_rate = $this->admin_model->get_message_read_rate($m);
            $total_taux_ouverture += $read_rate;
            $nb_avec_stats++;
        }
        $taux_ouverture_moyen = ($nb_avec_stats > 0) ? round($total_taux_ouverture / $nb_avec_stats) : 0;
        $total_messages = isset($total_messages) ? $total_messages : $this->admin_model->count_admin_messages();
        ?>

        <!-- STATISTIQUES -->
        <div class="messages-stats-grid msg-reveal" style="--msg-reveal-delay: 0ms;">
            <div class="msg-stat-card">
                <div class="msg-stat-icon"><i class="fa fa-envelope"></i></div>
                <span class="msg-stat-number"><?=$total_messages?></span>
                <span class="msg-stat-label">Messages envoyés</span>
            </div>
            <div class="msg-stat-card">
                <div class="msg-stat-icon"><i class="fa fa-calendar"></i></div>
                <span class="msg-stat-number"><?=$total_ce_mois?></span>
                <span class="msg-stat-label">Ce mois-ci</span>
            </div>
            <div class="msg-stat-card">
                <div class="msg-stat-icon"><i class="fa fa-users"></i></div>
                <span class="msg-stat-number"><?=$total_destinataires?></span>
                <span class="msg-stat-label">Destinataires</span>
            </div>
            <div class="msg-stat-card">
                <div class="msg-stat-icon"><i class="fa fa-line-chart"></i></div>
                <span class="msg-stat-number"><?=$taux_ouverture_moyen?>%</span>
                <span class="msg-stat-label">Taux d'ouverture</span>
            </div>
        </div>

        <!-- TOAST CONTAINER -->
        <div class="msg-toast-container" id="msgToastContainer"></div>

        <!-- BARRE D'ACTIONS -->
        <div class="msg-admin-topbar msg-reveal" style="--msg-reveal-delay: 80ms;">
            <div class="msg-admin-actions">
                <button type="button" class="msg-btn msg-btn-primary modal-trigger" data-toggle="modal" data-target="#modal_add_categorie">
                    <i class="fa fa-plus-circle"></i> Nouveau message
                </button>
                <button class="msg-btn msg-btn-secondary" onclick="exportMessages()">
                    <i class="fa fa-file-pdf-o"></i> Exporter
                </button>
            </div>
        </div>

        <!-- FILTRES ADMIN -->
        <div class="msg-filters-bar msg-admin-filters msg-reveal" style="--msg-reveal-delay: 140ms;">
            <div class="msg-filters-group">
                <button class="msg-filter-btn active" data-filter="all" onclick="filterAdminMessages('all')">
                    <i class="fa fa-list"></i> Tous
                </button>
                <button class="msg-filter-btn" data-filter="today" onclick="filterAdminMessages('today')">
                    <i class="fa fa-calendar"></i> Aujourd'hui
                </button>
                <button class="msg-filter-btn" data-filter="week" onclick="filterAdminMessages('week')">
                    <i class="fa fa-calendar-week"></i> Cette semaine
                </button>
                <button class="msg-filter-btn" data-filter="month" onclick="filterAdminMessages('month')">
                    <i class="fa fa-calendar-alt"></i> Ce mois
                </button>
            </div>
            
            <div class="msg-search-wrapper">
                <i class="fa fa-search"></i>
                <input type="text" id="msg_admin_search" placeholder="Rechercher par titre..." onkeyup="searchAdminMessages()">
            </div>
        </div>

        <?php if (count($messages) > 0): ?>
        <div class="msg-admin-wrapper msg-reveal" style="--msg-reveal-delay: 200ms;">
            <!-- LISTE À GAUCHE -->
            <div class="msg-admin-list">
                <div id="msg_admin_list_items">
                    <?php $i = 0; foreach ($messages as $rubrique): $i++; 
                        $destinataires = $this->admin_model->get_message_recipients_count($rubrique);
                        $taux_ouverture = $this->admin_model->get_message_read_rate($rubrique);
                        $destinataire_label = $this->admin_model->get_message_recipient_label($rubrique);
                        $est_recent = (strtotime($rubrique->date_envoi) > strtotime('-24 hours'));
                        $temps_relatif = function_exists('getRelativeTime') ? getRelativeTime($rubrique->date_envoi) : date("d M Y", strtotime($rubrique->date_envoi));
                    ?>
                    <div class="msg-admin-list-item <?=$i == 1 ? 'active' : ''?>" 
                         onclick="msgShowDetail(<?=$i?>)" 
                         data-search="<?=strtolower(html_escape($rubrique->libelle))?>"
                         data-date="<?=date('Y-m-d', strtotime($rubrique->date_envoi))?>"
                         data-id="<?=$rubrique->id_message?>"
                         id="msg_list_item_<?=$i?>"
                         style="--msg-reveal-delay: <?=min($i * 60, 400)?>ms;">
                         
                         <div class="msg-admin-list-item-header">
                             <div style="display:flex;align-items:center;gap:8px;flex:1;min-width:0;">
                                 <span class="msg-type-icon">
                                     <?php if (!empty($rubrique->id_user)): ?>
                                         <i class="fa fa-user"></i>
                                     <?php else: ?>
                                         <i class="fa fa-globe"></i>
                                     <?php endif; ?>
                                 </span>
                                 <p class="msg-admin-list-item-title"><?=html_escape($rubrique->libelle)?></p>
                                 <?php if ($est_recent): ?>
                                 <span class="msg-new-dot" title="Envoyé dans les dernières 24h"></span>
                                 <?php endif; ?>
                             </div>
                             <?php if (!empty($rubrique->id_user)): ?>
                             <span class="msg-recipient-badge"><i class="fa fa-user"></i> <?=html_escape($destinataire_label)?></span>
                             <?php else: ?>
                             <span class="msg-recipient-badge msg-recipient-badge-broadcast"><i class="fa fa-globe"></i> Diffusion</span>
                             <?php endif; ?>
                         </div>
                         
                         <div class="msg-admin-list-item-preview">
                             <?=html_escape(mb_substr(str_replace(["\r\n", "\n", "\r"], ' ', $rubrique->description), 0, 120))?><?=mb_strlen($rubrique->description) > 120 ? '...' : ''?>
                         </div>
                         
                         <div class="msg-admin-list-item-meta">
                             <span class="msg-admin-list-item-date" title="<?=date('d M Y à H:i', strtotime($rubrique->date_envoi))?>">
                                 <i class="fa fa-clock-o"></i> <?=$temps_relatif?>
                             </span>
                             <span class="msg-admin-list-item-stats">
                                 <i class="fa fa-users"></i> <?=$destinataires?>
                             </span>
                             <span class="msg-admin-list-item-stats">
                                 <i class="fa fa-eye"></i> <?=$taux_ouverture?>%
                             </span>
                         </div>
                         
                         <div class="msg-admin-list-item-progress">
                             <div class="progress-bar" style="width: <?=$taux_ouverture?>%;"></div>
                         </div>
                     </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- APERÇU À DROITE -->
            <div class="msg-admin-detail">
                <?php $i = 0; foreach ($messages as $rubrique): $i++; 
                    $destinataires = $this->admin_model->get_message_recipients_count($rubrique);
                    $taux_ouverture = $this->admin_model->get_message_read_rate($rubrique);
                    $destinataire_label = $this->admin_model->get_message_recipient_label($rubrique);
                ?>
                <div class="msg-admin-detail-panel <?=$i == 1 ? 'active' : ''?>" id="msg_detail_<?=$i?>">
                    <div class="msg-admin-detail-header">
                        <div>
                            <p class="msg-admin-detail-title"><?=html_escape($rubrique->libelle)?></p>
                            <p class="msg-admin-detail-meta">
                                <i class="fa fa-calendar"></i> Envoyé le <?=date("d M Y à H:i", strtotime($rubrique->date_envoi))?>
                                &nbsp;·&nbsp; 
                                <?php if (!empty($rubrique->id_user)): ?>
                                    <i class="fa fa-user"></i> <?=html_escape($destinataire_label)?>
                                <?php else: ?>
                                    <i class="fa fa-globe"></i> Tous les utilisateurs
                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="msg-admin-detail-actions">
                            <button class="msg-action-btn msg-action-edit" onclick="editMessage(<?=$rubrique->id_message?>)" title="Modifier">
                                <i class="fa fa-edit"></i>
                            </button>
                            <button class="msg-action-btn msg-action-delete" onclick="confirmDelete(<?=$rubrique->id_message?>)" title="Supprimer">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- STATISTIQUES DU MESSAGE -->
                    <div class="msg-detail-stats">
                        <div class="msg-detail-stat">
                            <span class="msg-detail-stat-value"><?=$destinataires?></span>
                            <span class="msg-detail-stat-label">Destinataires</span>
                        </div>
                        <div class="msg-detail-stat">
                            <span class="msg-detail-stat-value"><?=$taux_ouverture?>%</span>
                            <span class="msg-detail-stat-label">Taux d'ouverture</span>
                        </div>
                        <div class="msg-detail-stat">
                            <span class="msg-detail-stat-value"><?=date("d/m/Y", strtotime($rubrique->date_envoi))?></span>
                            <span class="msg-detail-stat-label">Date d'envoi</span>
                        </div>
                    </div>
                    
                    <!-- TYPE BADGE -->
                    <div style="margin-bottom:16px;">
                        <?php if (!empty($rubrique->id_user)): ?>
                            <span class="msg-type-badge msg-type-targeted">
                                <i class="fa fa-user"></i> Message ciblé
                            </span>
                        <?php else: ?>
                            <span class="msg-type-badge msg-type-broadcast">
                                <i class="fa fa-globe"></i> Diffusion globale
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="msg-admin-detail-body">
                        <?=nl2br(html_escape($rubrique->description))?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- PAGINATION -->
        <?php if (isset($links)): ?>
        <div class="msg-pagination" align="center">
            <?=$links?>
        </div>
        <?php endif; ?>
        
        <?php else: ?>
            <div class="msg-empty">
                <div class="msg-empty-icon"><i class="fa fa-envelope-o"></i></div>
                <h4>Aucun message</h4>
                <p>Commencez à envoyer des messages à vos utilisateurs.</p>
            </div>
        <?php endif; ?>

        </div>
    </div>
</div>

<!-- MODAL CRÉATION MODERNE CENTRÉE -->
<div class="modal fade msg-modal msg-modal-modern" id="modal_add_categorie" tabindex="-1" role="dialog" aria-labelledby="modalMessageTitle">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content msg-modal-glass">
            <form enctype="multipart/form-data" id="ftesti" action="<?='add_message'?>" method="post">
                <div class="msg-modal-header">
                    <div class="msg-modal-header-icon">
                        <i class="fa fa-pencil-square-o"></i>
                    </div>
                    <h5 class="msg-modal-title" id="modalMessageTitle">Nouveau message</h5>
                    <p class="msg-modal-subtitle">Envoyez une notification à vos utilisateurs</p>
                    <button type="button" class="msg-modal-close" data-dismiss="modal" aria-label="Fermer">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
                <div class="msg-modal-body">
                    <!-- Sélecteur de destinataire -->
                    <div class="msg-form-group">
                        <label class="msg-form-label">
                            <i class="fa fa-users"></i> Destinataire
                        </label>
                        <div class="msg-recipient-toggle">
                            <label class="msg-recipient-option active">
                                <input type="radio" name="recipient_type" value="all" checked onchange="msgToggleRecipientMode('all')">
                                <i class="fa fa-globe"></i>
                                <span>Tous les utilisateurs</span>
                            </label>
                            <label class="msg-recipient-option">
                                <input type="radio" name="recipient_type" value="specific" onchange="msgToggleRecipientMode('specific')">
                                <i class="fa fa-user"></i>
                                <span>Un utilisateur spécifique</span>
                            </label>
                        </div>
                        <div id="msg_recipient_select_block" style="display:none; margin-top: 12px;">
                            <select name="id_user" class="msg-form-control msg-form-control-modern msg-user-select" id="msg_user_select">
                                <option value="">-- Sélectionnez un utilisateur --</option>
                                <?php 
                                $all_users = $this->admin_model->get_all_users_list();
                                foreach ($all_users as $user): 
                                    $label = trim($user->prenom . ' ' . $user->nom);
                                    if (empty($label)) $label = $user->email;
                                ?>
                                <option value="<?=$user->id_user?>"><?=html_escape($label)?> (<?=html_escape($user->email)?>)</option>
                                <?php endforeach; ?>
                            </select>
                            <div class="msg-recipient-search-wrapper" style="margin-top: 8px;">
                                <i class="fa fa-search"></i>
                                <input type="text" class="msg-recipient-filter-input" placeholder="Filtrer la liste..." oninput="filterUserSelect(this.value)">
                            </div>
                        </div>
                    </div>

                    <!-- Titre du message -->
                    <div class="msg-form-group">
                        <label class="msg-form-label" for="libelle">
                            <i class="fa fa-tag"></i> Titre du message
                        </label>
                        <input name="libelle" type="text" class="msg-form-control msg-form-control-modern" id="libelle" placeholder="Ex: Mise à jour importante des comptes" required>
                    </div>

                    <!-- Contenu du message -->
                    <div class="msg-form-group">
                        <label class="msg-form-label" for="description_cat">
                            <i class="fa fa-file-text"></i> Contenu
                        </label>
                        <textarea rows="6" class="msg-form-control msg-form-control-modern" name="description" id="description_cat" placeholder="Rédigez le contenu de votre message ici..."></textarea>
                       
                    </div>

                    <input type="hidden" name="web" value="1">
                </div>
                <div class="msg-modal-footer">
                    <button type="button" class="msg-btn msg-btn-ghost" data-dismiss="modal">
                        <i class="fa fa-times"></i> Annuler
                    </button>
                    <button type="submit" class="msg-btn msg-btn-primary msg-btn-pulse">
                        <i class="fa fa-send"></i> Envoyer le message
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>



<script>
// Sélecteur de destinataire : bascule diffusion / utilisateur spécifique
function msgToggleRecipientMode(mode) {
    document.querySelectorAll('.msg-recipient-option').forEach(el => el.classList.remove('active'));
    document.querySelector(`.msg-recipient-option input[value="${mode}"]`).closest('.msg-recipient-option').classList.add('active');
    const selectBlock = document.getElementById('msg_recipient_select_block');
    if (selectBlock) {
        selectBlock.style.display = mode === 'specific' ? 'block' : 'none';
    }
    if (mode === 'all') {
        document.getElementById('msg_user_select').value = '';
    }
}

// Filtre la liste déroulante des utilisateurs (avec debounce pour fluidité)
let filterTimeout = null;
function filterUserSelect(query) {
    clearTimeout(filterTimeout);
    filterTimeout = setTimeout(() => {
        const select = document.getElementById('msg_user_select');
        const filter = query.toLowerCase().trim();
        for (let i = 0; i < select.options.length; i++) {
            const option = select.options[i];
            if (i === 0) continue;
            const text = option.text.toLowerCase();
            option.style.display = (!filter || text.includes(filter)) ? '' : 'none';
        }
        // Si l'option sélectionnée est cachée, réinitialiser
        const selected = select.options[select.selectedIndex];
        if (selected && selected.style.display === 'none') {
            select.value = '';
        }
    }, 100);
}

// Réinitialiser le formulaire après envoi réussi
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('ftesti');
    if (form) {
        form.addEventListener('submit', function() {
            // Le formulaire sera réinitialisé après redirection (page reload)
            setTimeout(() => {
                form.reset();
                document.getElementById('msg_user_select').value = '';
                const filterInput = document.querySelector('.msg-recipient-filter-input');
                if (filterInput) filterInput.value = '';
            }, 100);
        });
    }
    
    // Compteur de caractères pour le textarea
    const textarea = document.getElementById('description_cat');
    const charCount = document.getElementById('charCount');
    if (textarea && charCount) {
        textarea.addEventListener('input', function() {
            const len = this.value.length;
            charCount.textContent = len + ' caractère' + (len > 1 ? 's' : '');
        });
    }
});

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

// Fonctions admin
function msgShowDetail(index) {
    document.querySelectorAll('.msg-admin-list-item').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.msg-admin-detail-panel').forEach(el => el.classList.remove('active'));
    const item = document.getElementById('msg_list_item_' + index);
    const detail = document.getElementById('msg_detail_' + index);
    if (item) item.classList.add('active');
    if (detail) detail.classList.add('active');
}

function searchAdminMessages() {
    const query = document.getElementById('msg_admin_search').value.toLowerCase();
    document.querySelectorAll('.msg-admin-list-item').forEach(el => {
        const search = el.dataset.search || '';
        el.style.display = search.indexOf(query) !== -1 ? '' : 'none';
    });
}

function filterAdminMessages(filter) {
    document.querySelectorAll('.msg-admin-filters .msg-filter-btn').forEach(btn => btn.classList.remove('active'));
    const activeBtn = document.querySelector(`.msg-admin-filters .msg-filter-btn[data-filter="${filter}"]`);
    if (activeBtn) activeBtn.classList.add('active');
    
    const today = new Date().toISOString().split('T')[0];
    const weekAgo = new Date(Date.now() - 7 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];
    const monthAgo = new Date(Date.now() - 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];
    
    document.querySelectorAll('.msg-admin-list-item').forEach(el => {
        const date = el.dataset.date;
        let show = true;
        if (filter === 'today') show = date === today;
        else if (filter === 'week') show = date >= weekAgo;
        else if (filter === 'month') show = date >= monthAgo;
        el.style.display = show ? '' : 'none';
    });
}

function confirmDelete(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce message ? Cette action est irréversible.')) {
        const baseUrl = '<?=base_url()?>';
        window.location.href = baseUrl + 'del_me/' + id;
    }
}

function editMessage(id) {
    window.location.href = '<?=base_url()?>a/mess_update/' + id;
}

function exportMessages() {
    window.location.href = '<?=base_url()?>export_messages?format=csv';
}

// Navigation au clavier
document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
        e.preventDefault();
        const searchInput = document.getElementById('msg_admin_search');
        if (searchInput) searchInput.focus();
    }
});

// Déclenche les animations d'entrée (façon stats.css)
document.addEventListener('DOMContentLoaded', function () {
    var shell = document.getElementById('msg_page_shell');
    if (shell) requestAnimationFrame(function () { shell.classList.add('is-ready'); });
});
</script>