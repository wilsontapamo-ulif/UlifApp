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
        // Récupérer le message à éditer
        $message_edit = isset($message) ? $message : null;
        ?>

        <div class="row">
            <div class="col-sm-12">
                <div class="msg-edit-card">
                    <div class="msg-edit-header">
                        <h3>
                            <i class="fa fa-pencil-square-o" style="color: var(--msg-primary);"></i>
                            Modifier le message
                        </h3>
                        <p>Mettez à jour le contenu de votre message</p>
                    </div>

                    <form enctype="multipart/form-data" action="<?='update_message'?>" method="post">
                        <input type="hidden" name="id_message" value="<?=$message_edit->id_message??''?>">
                        
                        <div class="msg-form-group">
                            <label for="libelle">Titre du message</label>
                            <input name="libelle" type="text" class="msg-form-control" id="libelle" 
                                   value="<?=html_escape($message_edit->libelle??'')?>" 
                                   placeholder="Ex: Mise à jour des comptes" required>
                        </div>
                        
                        <div class="msg-form-group">
                            <label for="description_cat">Contenu du message</label>
                            <textarea rows="8" class="msg-form-control" name="description" id="description_cat" 
                                      placeholder="Rédigez votre message ici..."><?=html_escape($message_edit->description??'')?></textarea>
                        </div>
                        
                        <div class="msg-form-group">
                            <label>Ciblage</label>
                            <div class="msg-ciblage-options">
                                <label class="msg-checkbox">
                                    <input type="checkbox" name="tous_utilisateurs" value="1" <?=(isset($message_edit->tous_utilisateurs) && $message_edit->tous_utilisateurs) ? 'checked' : ''?>>
                                    Tous les utilisateurs
                                </label>
                                <label class="msg-checkbox">
                                    <input type="checkbox" name="groupes[]" value="etudiants" <?=(isset($message_edit->groupes) && in_array('etudiants', explode(',', $message_edit->groupes))) ? 'checked' : ''?>>
                                    Étudiants
                                </label>
                                <label class="msg-checkbox">
                                    <input type="checkbox" name="groupes[]" value="enseignants" <?=(isset($message_edit->groupes) && in_array('enseignants', explode(',', $message_edit->groupes))) ? 'checked' : ''?>>
                                    Enseignants
                                </label>
                                <label class="msg-checkbox">
                                    <input type="checkbox" name="groupes[]" value="administrateurs" <?=(isset($message_edit->groupes) && in_array('administrateurs', explode(',', $message_edit->groupes))) ? 'checked' : ''?>>
                                    Administrateurs
                                </label>
                            </div>
                        </div>
                        
                        <div class="msg-form-group">
                            <label>Statut</label>
                            <select name="statut" class="msg-form-control">
                                <option value="1" <?=(isset($message_edit->statut) && $message_edit->statut == 1) ? 'selected' : ''?>>Actif</option>
                                <option value="0" <?=(isset($message_edit->statut) && $message_edit->statut == 0) ? 'selected' : ''?>>Inactif</option>
                            </select>
                        </div>
                        
                        <div class="msg-form-group">
                            <label>Date de planification (optionnel)</label>
                            <input type="datetime-local" name="planification" class="msg-form-control" 
                                   value="<?=isset($message_edit->planification) ? date('Y-m-d\TH:i', strtotime($message_edit->planification)) : ''?>">
                        </div>
                        
                        <input type="hidden" name="web" value="1">
                        
                        <div style="display: flex; gap: 12px; margin-top: 24px;">
                            <a href="<?=base_url().'amessages'?>" class="msg-btn msg-btn-secondary">
                                <i class="fa fa-arrow-left"></i> Retour
                            </a>
                            <button type="submit" class="msg-btn msg-btn-primary" style="flex: 1;">
                                <i class="fa fa-save"></i> Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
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
</script>