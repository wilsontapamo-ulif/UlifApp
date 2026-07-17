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
        $message_edit = isset($message) ? $message : (isset($categorie) ? $categorie : null);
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

                    <form enctype="multipart/form-data" action="<?=base_url()?>update_message" method="post">
                        <input type="hidden" name="id_message" value="<?=$message_edit->id_message ?? ''?>">
                        
                        <div class="msg-form-group">
                            <label for="libelle">Titre du message</label>
                            <input name="libelle" type="text" class="msg-form-control" id="libelle" 
                                   value="<?=html_escape($message_edit->libelle ?? '')?>" 
                                   placeholder="Ex: Mise à jour des comptes" required>
                        </div>
                        
                        <div class="msg-form-group">
                            <label for="description_cat">Contenu du message</label>
                            <textarea rows="8" class="msg-form-control" name="description" id="description_cat" 
                                      placeholder="Rédigez votre message ici..."><?=html_escape($message_edit->description ?? '')?></textarea>
                        </div>
                        
                        <input type="hidden" name="web" value="1">
                        
                        <div style="display: flex; gap: 12px; margin-top: 24px;">
                            <a href="<?=base_url()?>a/amessages" class="msg-btn msg-btn-secondary">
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