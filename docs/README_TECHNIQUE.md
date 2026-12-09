# SMARTI — Documentation Technique & Guide de Reprise

## 1. Vue d'ensemble & Architecture
**SMARTI** est un progiciel de gestion scolaire et universitaire basé sur **CodeIgniter 3.1.11** (PHP) et **MySQL / MariaDB** (219 tables `dbs_*`).

- **Point d'entrée** : `index.php` (`CI_ENV` vaut `production` par défaut ; définir `CI_ENV=development` en local).
- **Routage** : `application/config/routes.php` (`portail` par défaut, `loginadmin`, `login_enseignant`, `login_etudiant`, `login_tuteur`).
- **Accès aux données** : modèle générique `Recordset` (`application/models/Recordset.php`, chargé automatiquement) avec requêtes préparées (`?`) et contrôle d'accès par menu (`isAuthorized($idMenu)`).
- **Mise en page** : `application/libraries/Viewloader.php` et vues sous `application/views/`.
- **Contrainte runtime PHP** : **PHP 7.4 obligatoire** en l'état (33 fichiers métiers obfusqués `/* koriss */` et `application/libraries/excel_parser/PHPExcel/` utilisent l'accès par accolades `$var{...}` supprimé en PHP 8.0+).

## 2. Installation locale (WAMP / PHP 7.4)
1. **Prérequis** : PHP **7.4.33** (avec `mysqli`, `gd`, `mbstring`, `curl`, `openssl`, `zip`), Apache (avec `mod_rewrite` et `AllowOverride All`), MySQL 8 / MariaDB 11.
2. **Dépendances** : `vendor/` est déjà présent et verrouillé par `composer.lock` (`mpdf/mpdf v8.0.7`, `phpoffice/phpword 0.17.0`, `ncjoes/office-converter v1.0.3`). Ne pas exécuter `composer update` global.
3. **Base de données locale isolée** :
   - Créer une base `smarti_local` (UTF-8).
   - Importer `application/config/dbSetup/dbTable.sql` puis `application/config/dbSetup/dbData.sql`.
   - Configurer `application/config/development/database.php` sur `127.0.0.1` / `smarti_local` (sans modifier `application/config/database.php`).
4. **Démarrage** : servir via Apache WAMP avec `SetEnv CI_ENV development` (le serveur PHP intégré `php -S` n'interprète pas les fichiers `.htaccess`).

## 3. Configuration des environnements & Sécurité
- **Secrets** : ne jamais commiter les identifiants DB (`application/config/database.php`), `encryption_key` ou `sys_license_code` (`application/config/config.php`).
- **Cookies de session** : `cookie_httponly = TRUE` et `cookie_secure` activé automatiquement lorsque `HTTPS` est actif.
- **Protection HTTP (`.htaccess`)** :
  - Accès refusé sur `application/`, `db_back_up/`, `upgradation/`, `assets/plugins/untitled folder/jQuery-File-Upload/server/` et les fichiers racine sensibles (`db_update.sql`, `composer.*`).
  - Exécution PHP désactivée dans `dbfiles/.htaccess`.
- **Téléversements** : utiliser `smarti_validate_upload_ext()` et `smarti_safe_unlink()` (`application/helpers/functions_helper.php`).
- **CSRF** : `csrf_protection` reste à `FALSE` tant que les formulaires HTML bruts et les requêtes AJAX DataTables n'incluent pas le jeton CSRF.

## 4. Inventaire des modules & Contrôleurs principaux
- **Non obfusqués (auditables)** : `Finance`, `Gestionetudiant`, `Generalite`, `Module_bourse`, `Phpmyadmin` (désactivé en HTTP 403).
- **Obfusqués (`/* koriss */`)** : `Portail`, `User`, `Logout`, `Administration`, `Institution`, `Dashboad`, `Home`, `General`, `Trash`, `Sys_upgrator`, `Userguide`, `Resultatscholaire`, `Gestion_cours`, `Resourcehumaine`, `Comptabilite`, `Bibliotheque`, `Ged`, `Messagerie`, `Gestion_archive`, `Espace_enseignant`, `Espace_etudiant`, `Espace_parent`, `Installation`, `Installation_closing`.

## 5. Procédures de test & Vérification
- **Contrôle syntaxique PHP 7.4** :
  ```powershell
  c:\wamp64\bin\php\php7.4.33\php.exe -n -l application/controllers/Finance.php
  ```
- **Vérification des routes critiques** :
  - `/index.php/phpmyadmin` doit retourner **403**.
  - Les contrôleurs admin sans session (`finance`, `gestionetudiant`, `generalite`, `module_bourse`) doivent rediriger (**302/307**) et non retourner **500**.

## 6. Historique des améliorations (Audit)
- **Lot 1** : Neutralisation de `Phpmyadmin.php` (403), blocage `jQuery-File-Upload/server/php/index.php` (403), `.htaccess` de protection (`application/`, `db_back_up/`, `upgradation/`, `dbfiles/`, racine), validation liste blanche et anti-path-traversal sur les uploads (`Gestionetudiant.php`, `Generalite.php`, `functions_helper.php`).
- **Lot 2** : Création de la base locale isolée `smarti_local` (219 tables) et de `application/config/development/database.php`, validation du runtime PHP 7.4.33.
- **Lot 3** : Remplacement des appels `$this->login()` inexistants par `redirect(base_url()); exit();`, correction de `Sms_gateway::cm_response_code()`, déduplication `<TO>` et activation TLS (`CURLOPT_SSL_VERIFYPEER => TRUE`), correction `charset=utf-8` dans `header.php` et `save_queries` conditionné à `ENVIRONMENT !== 'production'`.
- **Lot 4** : Activation de `cookie_httponly = TRUE` et `cookie_secure` dynamique dans `config.php`, création de la documentation technique.

## 7. Déploiement & Retour arrière
- **Déploiement** : vérifier `CI_ENV=production`, `AllowOverride All` sur Apache, PHP 7.4 actif, et droits d'écriture sur `dbfiles/`, `application/cache/`, `application/logs/`.
- **Retour arrière** : revenir au commit Git précédent (`git checkout <commit>`), restaurer la sauvegarde `db_back_up/` correspondante en cas de changement de schéma.
