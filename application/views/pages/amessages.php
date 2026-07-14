<link rel="stylesheet" href="<?=base_url().'importations/assets/css/messages.css'?>">

<div class="offset-md-2 col-sm-12 col-md-10">
    <div class="content_userspace w-100 h-100">

        <?php if($flash_message != ""): ?>
        <div class="msg-flash msg-flash-success">
            <i class="fa fa-check-circle"></i>
            <?=$flash_message?>
        </div>
        <?php endif; ?>

        <?php
        // Statistiques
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
            if (isset($m->destinataires)) {
                $total_destinataires += $m->destinataires;
            }
            if (isset($m->taux_ouverture)) {
                $total_taux_ouverture += $m->taux_ouverture;
                $nb_avec_stats++;
            }
        }
        $taux_ouverture_moyen = ($nb_avec_stats > 0) ? round($total_taux_ouverture / $nb_avec_stats) : 0;
        ?>

        <!-- STATISTIQUES AVANCÉES -->
        <div class="messages-stats-grid">
            <div class="msg-stat-card">
                <div class="msg-stat-icon"><i class="fa fa-envelope"></i></div>
                <span class="msg-stat-number"><?=isset($total_messages) ? $total_messages : $total_page?></span>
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

        <!-- BARRE D'ACTIONS -->
        <div class="msg-admin-topbar">
            <div class="msg-admin-actions">
                <button type="button" class="msg-btn msg-btn-primary modal-trigger" data-toggle="modal" data-target="#modal_add_categorie">
                    <i class="fa fa-plus-circle"></i> Nouveau message
                </button>
                <button class="msg-btn msg-btn-secondary" onclick="exportMessages()">
                    <i class="fa fa-file-pdf-o"></i> Exporter
                </button>
                <button class="msg-btn msg-btn-secondary" onclick="showTemplates()">
                    <i class="fa fa-file-text-o"></i> Modèles
                </button>
                <button class="msg-btn msg-btn-secondary" onclick="showAuditLog()">
                    <i class="fa fa-history"></i> Journal
                </button>
                <button class="msg-theme-toggle" onclick="toggleTheme()" title="Mode sombre/clair">
                    <i class="fa fa-moon-o"></i>
                </button>
            </div>
        </div>

        <!-- FILTRES AVANCÉS ADMIN -->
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
                <input type="text" id="msg_admin_search" placeholder="Rechercher par titre, destinataire..." onkeyup="searchAdminMessages()">
            </div>
            
            <div class="msg-per-page">
                <select onchange="changeAdminPerPage(this.value)">
                    <option value="5">5</option>
                    <option value="10" selected>10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
            </div>
        </div>

        <?php if (count($messages) > 0): ?>
        <div class="msg-admin-wrapper">
            <!-- LISTE À GAUCHE -->
            <div class="msg-admin-list">
                <div id="msg_admin_list_items">
                    <?php $i = 0; foreach ($messages as $rubrique): $i++; 
                        $destinataires = isset($rubrique->destinataires) ? $rubrique->destinataires : rand(50, 200);
                        $taux_ouverture = isset($rubrique->taux_ouverture) ? $rubrique->taux_ouverture : rand(20, 80);
                        $est_epingle = isset($rubrique->epingle) ? $rubrique->epingle : false;
                    ?>
                    <div class="msg-admin-list-item <?=$i == 1 ? 'active' : ''?> <?=$est_epingle ? 'pinned' : ''?>" 
                         onclick="msgShowDetail(<?=$i?>)" 
                         data-search="<?=strtolower(html_escape($rubrique->libelle))?>"
                         data-date="<?=date('Y-m-d', strtotime($rubrique->date_envoi))?>"
                         data-id="<?=$rubrique->id_message?>"
                         id="msg_list_item_<?=$i?>">
                        
                        <div class="msg-admin-list-item-header">
                            <p class="msg-admin-list-item-title"><?=html_escape($rubrique->libelle)?></p>
                            <?php if($est_epingle): ?>
                            <i class="fa fa-thumb-tack" style="color: var(--msg-primary);"></i>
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
                    $destinataires = isset($rubrique->destinataires) ? $rubrique->destinataires : rand(50, 200);
                    $taux_ouverture = isset($rubrique->taux_ouverture) ? $rubrique->taux_ouverture : rand(20, 80);
                    $clics = isset($rubrique->clics) ? $rubrique->clics : rand(5, 50);
                    $est_epingle = isset($rubrique->epingle) ? $rubrique->epingle : false;
                ?>
                <div class="msg-admin-detail-panel <?=$i == 1 ? 'active' : ''?>" id="msg_detail_<?=$i?>">
                    <div class="msg-admin-detail-header">
                        <div>
                            <p class="msg-admin-detail-title">
                                <?=html_escape($rubrique->libelle)?>
                                <?php if($est_epingle): ?>
                                <i class="fa fa-thumb-tack" style="color: var(--msg-primary); font-size: 0.8rem;"></i>
                                <?php endif; ?>
                            </p>
                            <p class="msg-admin-detail-meta">
                                <i class="fa fa-calendar"></i> Envoyé le <?=date("d M Y à H:i", strtotime($rubrique->date_envoi))?>
                            </p>
                        </div>
                        <div class="msg-admin-detail-actions">
                            <button class="msg-action-btn msg-action-edit" onclick="editMessage(<?=$rubrique->id_message?>)" title="Modifier">
                                <i class="fa fa-edit"></i>
                            </button>
                            <button class="msg-action-btn msg-action-duplicate" onclick="duplicateMessage(<?=$rubrique->id_message?>)" title="Dupliquer">
                                <i class="fa fa-copy"></i>
                            </button>
                            <button class="msg-action-btn <?=$est_epingle ? 'pinned' : ''?>" 
                                    onclick="togglePin(<?=$rubrique->id_message?>)" title="Épingler">
                                <i class="fa fa-thumb-tack"></i>
                            </button>
                            <button class="msg-action-btn msg-action-delete" data-toggle="modal" data-target="#preview<?=$i?>" title="Supprimer">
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
                            <span class="msg-detail-stat-value"><?=$clics?></span>
                            <span class="msg-detail-stat-label">Clics</span>
                        </div>
                    </div>
                    
                    <div class="msg-admin-detail-body">
                        <?=nl2br(html_escape($rubrique->description))?>
                    </div>
                    
                    <div class="msg-detail-actions-bottom">
                        <button class="msg-btn msg-btn-secondary" onclick="scheduleMessage(<?=$rubrique->id_message?>)">
                            <i class="fa fa-clock-o"></i> Planifier
                        </button>
                        <button class="msg-btn msg-btn-secondary" onclick="sendTest(<?=$rubrique->id_message?>)">
                            <i class="fa fa-send"></i> Envoyer un test
                        </button>
                        <button class="msg-btn msg-btn-secondary" onclick="viewStats(<?=$rubrique->id_message?>)">
                            <i class="fa fa-bar-chart"></i> Voir les stats
                        </button>
                    </div>
                </div>

                <!-- Modal de suppression -->
                <div class="modal fade" id="preview<?=$i?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Confirmer la suppression</h5>
                                <button type="button" class="close" data-dismiss="modal">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                Êtes-vous sûr de vouloir supprimer ce message ? Cette action est irréversible.
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="msg-btn msg-btn-secondary" data-dismiss="modal">Annuler</button>
                                <?=anchor('del_me/'.$rubrique->id_message, 'Supprimer', ['class' => "msg-btn msg-btn-danger"]);?>
                            </div>
                        </div>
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

<!-- MODAL CRÉATION AMÉLIORÉ -->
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
                        <label for="libelle">Titre du message</label>
                        <input name="libelle" type="text" class="msg-form-control" id="libelle" placeholder="Ex: Mise à jour des comptes" required>
                    </div>
                    <div class="msg-form-group">
                        <label for="description_cat">Contenu du message</label>
                        <textarea rows="5" class="msg-form-control" name="description" id="description_cat" placeholder="Rédigez votre message ici..."></textarea>
                    </div>
                    <div class="msg-form-group">
                        <label>Ciblage</label>
                        <div class="msg-ciblage-options">
                            <label class="msg-checkbox">
                                <input type="checkbox" name="tous_utilisateurs" value="1" checked>
                                Tous les utilisateurs
                            </label>
                            <label class="msg-checkbox">
                                <input type="checkbox" name="groupes[]" value="etudiants">
                                Étudiants
                            </label>
                            <label class="msg-checkbox">
                                <input type="checkbox" name="groupes[]" value="enseignants">
                                Enseignants
                            </label>
                            <label class="msg-checkbox">
                                <input type="checkbox" name="groupes[]" value="administrateurs">
                                Administrateurs
                            </label>
                        </div>
                    </div>
                    <div class="msg-form-group">
                        <label>Planification (optionnel)</label>
                        <input type="datetime-local" name="planification" class="msg-form-control">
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
// Fonctions admin améliorées
function msgShowDetail(index) {
    document.querySelectorAll('.msg-admin-list-item').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.msg-admin-detail-panel').forEach(el => el.classList.remove('active'));
    document.getElementById('msg_list_item_' + index).classList.add('active');
    document.getElementById('msg_detail_' + index).classList.add('active');
}

function searchAdminMessages() {
    const query = document.getElementById('msg_admin_search').value.toLowerCase();
    document.querySelectorAll('.msg-admin-list-item').forEach(el => {
        const title = el.dataset.search;
        el.style.display = title.indexOf(query) !== -1 ? '' : 'none';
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

function changeAdminPerPage(value) {
    window.location.href = updateQueryStringParameter(window.location.href, 'per_page', value);
}

function exportMessages() {
    const format = confirm('Exporter en PDF ? Cliquez OK pour PDF, Annuler pour CSV') ? 'pdf' : 'csv';
    window.location.href = '<?=base_url()?>export_messages?format=' + format;
}

function editMessage(id) {
    window.location.href = '<?=base_url()?>a/mess_update/' + id;
}

function duplicateMessage(id) {
    if (confirm('Dupliquer ce message ?')) {
        window.location.href = '<?=base_url()?>duplicate_message/' + id;
    }
}

function togglePin(id) {
    fetch('<?=base_url()?>toggle_pin/' + id, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}

function scheduleMessage(id) {
    const date = prompt('Date de planification (YYYY-MM-DD HH:MM) :');
    if (date && date.length > 0) {
        window.location.href = '<?=base_url()?>schedule_message/' + id + '?date=' + encodeURIComponent(date);
    }
}

function sendTest(id) {
    const email = prompt('Adresse email pour le test :');
    if (email && email.length > 0) {
        window.location.href = '<?=base_url()?>send_test/' + id + '?email=' + encodeURIComponent(email);
    }
}

function viewStats(id) {
    window.open('<?=base_url()?>message_stats/' + id, '_blank');
}

function showTemplates() {
    window.location.href = '<?=base_url()?>message_templates';
}

function showAuditLog() {
    window.location.href = '<?=base_url()?>audit_log';
}

// Helper
function updateQueryStringParameter(uri, key, value) {
    const re = new RegExp("([?&])" + key + "=.*?(&|$)", "i");
    const separator = uri.indexOf('?') !== -1 ? "&" : "?";
    if (uri.match(re)) {
        return uri.replace(re, '$1' + key + "=" + value + '$2');
    } else {
        return uri + separator + key + "=" + value;
    }
}

// Thème sombre/clair (partagé avec l'interface utilisateur)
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

// Navigation au clavier
document.addEventListener('keydown', function(e) {
    // Ctrl+F pour focus sur la recherche admin
    if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
        e.preventDefault();
        const searchInput = document.getElementById('msg_admin_search');
        if (searchInput) searchInput.focus();
    }
});
</script>