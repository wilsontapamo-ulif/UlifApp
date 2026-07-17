<link rel="stylesheet" href="<?=base_url().'importations/assets/css/messages.css'?>?v=20260714">

<div class="offset-md-2 col-sm-12 col-md-10">
    <div class="content_userspace w-100 h-100">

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
        <div class="messages-stats-grid">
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
        <div class="msg-admin-topbar">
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
        <div class="msg-filters-bar msg-admin-filters">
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
        <div class="msg-admin-wrapper">
            <!-- LISTE À GAUCHE -->
            <div class="msg-admin-list">
                <div id="msg_admin_list_items">
                    <?php $i = 0; foreach ($messages as $rubrique): $i++; 
                        $destinataires = $this->admin_model->get_message_recipients_count($rubrique);
                        $taux_ouverture = $this->admin_model->get_message_read_rate($rubrique);
                        $destinataire_label = $this->admin_model->get_message_recipient_label($rubrique);
                    ?>
                    <div class="msg-admin-list-item <?=$i == 1 ? 'active' : ''?>" 
                         onclick="msgShowDetail(<?=$i?>)" 
                         data-search="<?=strtolower(html_escape($rubrique->libelle))?>"
                         data-date="<?=date('Y-m-d', strtotime($rubrique->date_envoi))?>"
                         data-id="<?=$rubrique->id_message?>"
                         id="msg_list_item_<?=$i?>">
                        
                        <div class="msg-admin-list-item-header">
                            <p class="msg-admin-list-item-title"><?=html_escape($rubrique->libelle)?></p>
                            <?php if (!empty($rubrique->id_user)): ?>
                            <span class="msg-recipient-badge"><i class="fa fa-user"></i> <?=html_escape($destinataire_label)?></span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="msg-admin-list-item-meta">
                            <span class="msg-admin-list-item-date">
                                <i class="fa fa-calendar"></i> <?=date("d M Y", strtotime($rubrique->date_envoi))?>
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
                                &nbsp;·&nbsp; <i class="fa fa-user"></i> <?=html_escape($destinataire_label)?>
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

<!-- MODAL CRÉATION -->
<div class="modal fade msg-modal" id="modal_add_categorie" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <form enctype="multipart/form-data" id="ftesti" action="<?='add_message'?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fa fa-pencil-square-o" style="color: var(--msg-primary);"></i> 
                        Nouveau message
                    </h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="msg-form-group">
                        <label><?=t('recipient_label')?></label>
                        <div class="msg-recipient-toggle">
                            <label class="msg-recipient-option active">
                                <input type="radio" name="recipient_type" value="all" checked onchange="msgToggleRecipientMode('all')">
                                <i class="fa fa-users"></i> <?=t('recipient_all_users')?>
                            </label>
                            <label class="msg-recipient-option">
                                <input type="radio" name="recipient_type" value="specific" onchange="msgToggleRecipientMode('specific')">
                                <i class="fa fa-user"></i> <?=t('recipient_specific_user')?>
                            </label>
                        </div>

                        <div id="msg_recipient_search_block" style="display:none; margin-top: 10px;">
                            <div class="msg-recipient-search-wrapper">
                                <i class="fa fa-search"></i>
                                <input type="text" id="msg_recipient_search" placeholder="<?=t('recipient_search_placeholder')?>" autocomplete="off" oninput="msgSearchRecipient(this.value)">
                            </div>
                            <div id="msg_recipient_results" class="msg-recipient-results"></div>
                            <div id="msg_recipient_selected" class="msg-recipient-chip" style="display:none;">
                                <i class="fa fa-user-circle"></i>
                                <span id="msg_recipient_selected_label"></span>
                                <button type="button" onclick="msgClearRecipient()" aria-label="<?=t('cancel')?>"><i class="fa fa-times"></i></button>
                            </div>
                        </div>

                        <input type="hidden" name="id_user" id="msg_recipient_id" value="">
                    </div>
                    <div class="msg-form-group">
                        <label for="libelle"><?=t('message_title')?></label>
                        <input name="libelle" type="text" class="msg-form-control" id="libelle" placeholder="Ex: Mise à jour des comptes" required>
                    </div>
                    <div class="msg-form-group">
                        <label for="description_cat"><?=t('message_content')?></label>
                        <textarea rows="5" class="msg-form-control" name="description" id="description_cat" placeholder="Rédigez votre message ici..."></textarea>
                    </div>
                    <input type="hidden" name="web" value="1">
                </div>
                <div class="modal-footer">
                    <button type="button" class="msg-btn msg-btn-secondary" data-dismiss="modal">Annuler</button>
                    <button type="submit" class="msg-btn msg-btn-primary">
                        <i class="fa fa-send"></i> Envoyer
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
    document.getElementById('msg_recipient_search_block').style.display = mode === 'specific' ? 'block' : 'none';
    if (mode === 'all') msgClearRecipient();
}

let msgRecipientSearchTimeout = null;
function msgSearchRecipient(query) {
    clearTimeout(msgRecipientSearchTimeout);
    const resultsBox = document.getElementById('msg_recipient_results');
    if (query.length < 2) { resultsBox.innerHTML = ''; return; }
    msgRecipientSearchTimeout = setTimeout(() => {
        const baseUrl = '<?=base_url()?>';
        fetch(baseUrl + 'search_users?q=' + encodeURIComponent(query), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(users => {
            resultsBox.innerHTML = '';
            if (!users.length) {
                resultsBox.innerHTML = '<div class="msg-recipient-empty">' + '<?=t("recipient_no_result")?>' + '</div>';
                return;
            }
            users.forEach(u => {
                const item = document.createElement('div');
                item.className = 'msg-recipient-result-item';
                item.innerHTML = '<i class="fa fa-user-circle-o"></i> ' + u.label;
                item.onclick = () => msgSelectRecipient(u.id_user, u.label);
                resultsBox.appendChild(item);
            });
        })
        .catch(() => { resultsBox.innerHTML = ''; });
    }, 300);
}

function msgSelectRecipient(id, label) {
    document.getElementById('msg_recipient_id').value = id;
    document.getElementById('msg_recipient_selected_label').textContent = label;
    document.getElementById('msg_recipient_selected').style.display = 'flex';
    document.getElementById('msg_recipient_search').value = '';
    document.getElementById('msg_recipient_results').innerHTML = '';
    document.getElementById('msg_recipient_search_block').querySelector('.msg-recipient-search-wrapper').style.display = 'none';
}

function msgClearRecipient() {
    document.getElementById('msg_recipient_id').value = '';
    document.getElementById('msg_recipient_selected').style.display = 'none';
    const wrapper = document.querySelector('#msg_recipient_search_block .msg-recipient-search-wrapper');
    if (wrapper) wrapper.style.display = 'flex';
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
    const format = confirm('Exporter en PDF ? Cliquez OK pour PDF, Annuler pour CSV') ? 'pdf' : 'csv';
    window.location.href = '<?=base_url()?>export_messages?format=' + format;
}

// Navigation au clavier
document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
        e.preventDefault();
        const searchInput = document.getElementById('msg_admin_search');
        if (searchInput) searchInput.focus();
    }
});
</script>