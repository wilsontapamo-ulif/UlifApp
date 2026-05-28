# Plan de Vérification PWA - ULiF

## ✅ Fichiers Créés/Modifiés

1. **manifest.json** (racine) - Web App Manifest complet
2. **sw.js** (racine) - Service Worker léger
3. **header.php** - Meta tags PWA + lien manifest
4. **footer.php** - Bannière PWA + JS contrôleur

---

## 🧪 Vérification Locale (DevTools)

### 1. Vérifier le Manifest
```
Chrome DevTools → Application → Manifest
- ✓ manifest.json est chargé
- ✓ Name, Short Name, Theme Color (#E09620) sont corrects
- ✓ Start URL = "./"
- ✓ Display mode = "standalone"
- ✓ Icons sont listées
```

### 2. Vérifier le Service Worker
```
Chrome DevTools → Application → Service Workers
- ✓ sw.js est registered
- ✓ Status = "running"
- ✓ Scope = "/"
- ✓ Version = "ulif-precache-v1"
```

### 3. Vérifier la Bannière PWA

#### Sur Desktop (Emulation Mobile)
```
1. F12 → Ctrl+Shift+M (Toggle Device Toolbar)
2. Mettre en iPhone/Android mobile
3. Vérifier les URLs cibles:
   - Homepage (/)
   - /fr/connexion
   - /fr/inscription
   - /u/dashboard
   
4. Observations:
   - Bannière slide-down apparaît au top (sauf si en cache local)
   - Couleur #E09620 (Amber)
   - Logo ULiF visible
   - Bouton "Installer" visible (Android)
   - Bouton "×" ferme la bannière
   - Bannière disparaît après 15 secondes (auto-close)
   - Pas de bannière sur desktop (hide @media 769px+)
```

#### Vérifier localStorage
```
Chrome DevTools → Application → Local Storage
Après interaction:
- ✓ "pwa-banner-closed" = timestamp (3 jours de cache)
- ✓ "pwa-app-installed" = "true" (après installation)
```

---

## 📱 Test sur Appareil Réel

### Android (Chrome/Samsung Internet)

```
1. Ouvrir ulif.app sur Android
2. Aller à la page d'accueil ou /u/dashboard
3. Bannière PWA apparaît au top (slide-down animation)
4. Cliquer "Installer":
   - Prompt natif Chrome/Samsung s'affiche
   - Valider l'installation
   - Bannière se ferme automatiquement
5. Vérifier que l'app est dans:
   - App Drawer (liste des apps)
   - À côté d'autres apps natives
6. Lancer l'app depuis l'accueil:
   - Lance en mode standalone (pas d'URL bar)
   - Thème couleur #E09620 en haut
7. Vérifier offline:
   - Arrêter la connexion (mode avion)
   - L'app continue de fonctionner (Service Worker cache)
```

### iOS Safari

```
1. Ouvrir ulif.app sur iPhone Safari
2. Aller à la page d'accueil ou /u/dashboard
3. Bannière PWA apparaît avec:
   - Titre "Installez l'app ULiF"
   - Guide iOS: "Touchez ↗ puis 'Sur l'écran d'accueil'"
   - Pas de bouton "Installer" (remplacé par guide)
4. Suivre le guide:
   - Toucher le bouton Share (↗)
   - Chercher "Sur l'écran d'accueil"
   - Valider
5. L'app s'ajoute à l'accueil
6. Lancée depuis l'accueil:
   - Pas de barre Safari
   - Thème couleur #E09620
   - Icône "ULiF" visible
7. Vérifier offline:
   - Mode avion
   - L'app continue (SW cache)
```

---

## 🔍 Scénarios de Test Avancés

### Fermeture & Réapparition de Bannière

```
Test 1: Fermer = 3 jours de cache
- Cliquer "×" → Bannière disparaît
- localStorage["pwa-banner-closed"] = timestamp
- Vérifier page pendant 3 jours = bannière ne réapparaît pas
- Après 3 jours = réapparaît

Test 2: Installation = permanent
- Installer app via bannière
- localStorage["pwa-app-installed"] = "true"
- Bannière NE réapparaît JAMAIS
- Vérifier sur toutes les pages cibles
```

### Pages Cibles

```
✓ Affiche bannière:
  - / (homepage)
  - /fr/index
  - /fr/connexion
  - /fr/inscription
  - /u/dashboard
  - /fr/u/dashboard

✗ Ne montre PAS de bannière:
  - /fr/about
  - /fr/faq
  - /fr/contact
  - /fr/shop
  - /product/...
  - Autres pages non-cibles
```

### Détection Appareil

```
Android Detection:
- beforeinstallprompt event se déclenche
- Bouton "Installer" visible

iOS Detection:
- beforeinstallprompt NE se déclenche pas (normal)
- Guide iOS s'affiche automatiquement
- UA contient "iPhone", "iPad", ou "iPod"

Desktop Detection:
- beforeinstallprompt NE se déclenche pas
- Bannière est cachée (CSS @media 769px+)
```

---

## 🐛 Vérification du Service Worker

```
Tester la Mise en Cache:
1. Service Worker installé = precache rempli
   Chrome DevTools → Application → Cache Storage
   - ✓ "ulif-precache-v1" avec fichiers précachés
   - ✓ "ulif-runtime-v1" avec fichiers runtime

2. Network-First Strategy:
   - Ouvrir ulif.app online
   - Chrome DevTools → Network (F12)
   - Mettre offline (F12 → Network → Offline)
   - Recharger page (Ctrl+R)
   - Page load depuis cache (Service Worker)
   - Vérifier requests marquées "(from ServiceWorker cache)"
```

---

## 📋 Checklist de Déploiement

- [ ] Site servi en HTTPS (PWA requirement)
- [ ] manifest.json accessible à la racine
- [ ] sw.js accessible à la racine
- [ ] Icônes chargent correctement (192px + 512px)
- [ ] Tester sur Chrome Android (beforeinstallprompt fonctionne)
- [ ] Tester sur Safari iOS (guide visible)
- [ ] Test offline (Service Worker cache fonctionne)
- [ ] localStorage persist 3 jours correctement
- [ ] Timer 15s auto-close fonctionne
- [ ] Pages cibles reconnues correctement
- [ ] Pas de bannière après installation
- [ ] Pas de bannière sur desktop (768px+)

---

## 🎨 Couleurs & Design

- **Theme Color**: #E09620 (Amber/Gold - brand ULiF)
- **Background**: White (#FFFFFF)
- **Banner**: Glassmorphic (rgba + backdrop-filter blur)
- **Font**: System fonts (-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto)
- **Animations**: Slide-down on entry (0.4s cubic-bezier)

---

## 📞 Support & Troubleshooting

### beforeinstallprompt ne se déclenche pas

**Problème**: Bouton "Installer" n'apparaît pas sur Android
**Causes possibles**:
- Site non en HTTPS (PWA requirement)
- manifest.json mal formé ou inaccessible
- beforeinstallprompt s'est déclenché mais l'app est déjà installée
- Le navigateur n'est pas Chrome, Samsung Internet, ou Edge

**Solution**:
1. Vérifier HTTPS
2. DevTools → Application → Manifest (vérifier les erreurs)
3. Vider localStorage["pwa-app-installed"] pour reset
4. Utiliser Chrome/Samsung Internet/Edge sur Android

### Bannière ne ferme pas après 15s

**Problème**: Timer ne fonctionne pas
**Causes**:
- JavaScript bloqué ou erreur
- DevTools → Console (vérifier les erreurs)

**Solution**:
```javascript
// Dans DevTools Console:
localStorage.removeItem('pwa-banner-closed');
location.reload();
```

### Service Worker ne s'installe pas

**Problème**: "SW registration failed"
**Causes**:
- sw.js a une erreur syntaxe
- Site non en HTTPS

**Solution**:
1. Vérifier DevTools → Console pour erreurs SW
2. Vérifier sw.js syntaxe
3. Vérifier HTTPS
4. Force refresh (Ctrl+Shift+R)

---

## 🚀 Étapes de Finition

1. Push des commits vers `main`/`dev`
2. Déployer sur ulif.app (HTTPS obligatoire)
3. Tester sur appareils réels (Android + iOS)
4. Documenter les retours utilisateurs
5. Monitorer localStorage usage via Analytics
6. Monitorer App installations via Play Store / App Store

---

**Dernière mise à jour**: 28 mai 2026
**Statut**: ✅ Implémentation Complète + Tests Manuels
