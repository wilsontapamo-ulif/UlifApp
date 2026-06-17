# TODO - FAQ traduction EN des liens / accordéons

- [ ] Vérifier la source de données FAQ côté base (colonnes libelle/description pour FR/EN) et comment `localized_db_text()` choisit la langue.
- [ ] Corriger le rendu FAQ si une partie (ex: titres) n’utilise pas `localized_db_text()` pour l’EN.
- [ ] Ajouter/compléter les clés manquantes dans `application/language/english/vc_lang.php` si l’anglais est attendu via `t()` ou via clés de traduction.
- [ ] Tester en changeant la langue sur la page `/faq` et vérifier que les contenus “cibles” et autres ancres/links s’affichent bien en anglais.

