# Plan de travail - Refonte du système de messagerie

## Objectif
Rendre fonctionnels les éléments de l'interface message côté utilisateur et administrateur avec les données réelles du projet Ulif, améliorer le design et supprimer le mode sombre/jour.

## Tâches

### 1. Analyse et compréhension du code existant ✅
- [x] Analyser la structure BDD (table `message`)
- [x] Analyser le modèle `Admin_model.php` (fonctions messages)
- [x] Analyser le contrôleur `Pages.php` (routage messages)
- [x] Analyser les vues `messages.php`, `amessages.php`, `mess_update.php`
- [x] Analyser le CSS `messages.css`

### 2. Mise à jour du modèle (Admin_model.php)
- [ ] Ajouter la méthode `get_user_messages_by_id()` pour messages individuels
- [ ] Ajouter `toggle_archive_message()`, `toggle_pin_message()`
- [ ] Ajouter `get_unread_user_message_ids()`
- [ ] Ajouter `delete_message()`
- [ ] Ajouter `reply_message()`, `forward_message()`

### 3. Ajout des routes/endpoints AJAX (Pages.php)
- [ ] Ajouter `mark_message_read_post($id)`
- [ ] Ajouter `toggle_archive_post($id)`
- [ ] Ajouter `toggle_pin_post($id)`
- [ ] Ajouter `check_new_messages_get()`
- [ ] Ajouter `reply_message_get($id)`
- [ ] Ajouter `forward_message_get($id)`
- [ ] Ajouter `add_message_post()`
- [ ] Ajouter `update_message_post()`
- [ ] Ajouter `del_me_get($id)`

### 4. Mise à jour de la vue utilisateur (messages.php)
- [ ] Supprimer le bouton de thème sombre/clair
- [ ] Connecter les fonctions JS aux vraies routes AJAX
- [ ] Améliorer l'affichage des messages non lus
- [ ] Rendre fonctionnelles les actions (marquer lu, archiver, répondre)
- [ ] Ajouter des notifications toast feedback
- [ ] Moderniser le design

### 5. Mise à jour de la vue admin (amessages.php)
- [ ] Supprimer le bouton de thème sombre/clair
- [ ] Remplacer les données simulées (`rand()`) par les données réelles
- [ ] Connecter les actions AJAX (épingler, supprimer, éditer)
- [ ] Améliorer le tableau de bord des statistiques
- [ ] Moderniser le design

### 6. Mise à jour du CSS (messages.css)
- [ ] Supprimer toutes les références au mode sombre (.dark-theme)
- [ ] Supprimer les styles du bouton theme toggle
- [ ] Moderniser les styles pour un design plus épuré
- [ ] Améliorer la réactivité et les animations
- [ ] Ajouter des styles pour les nouvelles fonctionnalités (toast, modals)

### 7. Mise à jour de mess_update.php
- [ ] Supprimer le thème sombre/clair
- [ ] Afficher correctement les données depuis le modèle

### 8. Tests et validation
- [ ] Vérifier que les données s'affichent correctement
- [ ] Tester les actions AJAX
- [ ] Vérifier le responsive design
- [ ] Valider la suppression du mode sombre/clair

###9.
 Envoi de message à un utilisateur spécifique (sélection dans une liste)

Envoi de message à tous les utilisateurs

 Suppression de message

 Modification de message

 Notification email à l'utilisateur

Statistiques (nombre de messages, destinataires, taux d'ouverture)

 Filtres (aujourd'hui, cette semaine, ce mois)

 Recherche par titre

 amelioration du formulaire d ajout de message

 bande deroulante avec nom de tous les utlisateurs et filtrage des  utlisateurs pour envoi des emails .e

Vue fractionnée (liste + détail)

Export (PDF/CSV)


##10 Utilisateur:
 Réception d'alerte email

 Compteur de messages non lus (style WhatsApp)

 Marquer comme lu (automatique à l'ouverture)

 Archiver/Désarchiver

 Filtrer (tous, non lus, lus, archivés)

 Recherche

 Expansion du contenu

 Notifications toast

 Raccourcis clavier (Ctrl+F, Esc, Ctrl+R)

Mise à jour automatique du compteur (polling)

Design:
 Style inspiré de stats.css (orange, noir, blanc)

 Animations et transitions fluides

Effets de flou (backdrop-filter)

Mode sombre automatique

 Responsive complet

 Icônes FontAwesome

 Police Inter