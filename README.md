# StageFlow

Application locale du service des stages, développée pour le module PHP et Symfony de l’EMSI. Le tableau de bord est accessible sur /dashboard. Le dossier docs contient le rapport, le support de soutenance, les captures, les sources PlantUML et le guide de démonstration.

## Installation Windows depuis Git ou le ZIP

Utiliser PHP 8.2 ou supérieur, Composer 2, Git, Symfony CLI et MySQL 8 ou MariaDB (XAMPP, WampServer ou Laragon). Activer pdo_mysql, mbstring, openssl, fileinfo, curl, dom, xml, intl et zip dans le php.ini indiqué par php --ini. Redémarrer le terminal après modification du PATH. Lancer MySQL et, pour phpMyAdmin, Apache. Le serveur Symfony remplace Apache pour l’application.

Dans PowerShell, décompresser le ZIP ou cloner le dépôt local dans un nouveau dossier avec `git clone "chemin-du-depot" StageFlow`, puis exécuter les commandes suivantes.

~~~powershell
cd StageFlow
php -v
php --ini
php -m
composer install
Copy-Item .env.local.example .env.local
php -r "echo bin2hex(random_bytes(32));"
~~~

Copier la valeur affichée dans APP_SECRET du fichier .env.local. Générer une seconde valeur indépendante pour CV_ACCESS_CODE. Ne jamais versionner ce fichier. Adapter DATABASE_URL à la version obtenue par SELECT VERSION() dans phpMyAdmin. Encoder les caractères réservés du mot de passe dans l’URL. Exemple local sans mot de passe pour MySQL 8.

~~~
DATABASE_URL="mysql://root:@127.0.0.1:3306/stageflow_db?serverVersion=8.0.37&charset=utf8mb4"
~~~

Sur le poste de préparation, .env.local utilise MariaDB 10.4.32 sur 3317. Pour relancer cette instance après arrêt, depuis le dossier StageFlow, utiliser dans une console dédiée `C:\xampp\mysql\bin\mysqld.exe --no-defaults --datadir="$PWD\..\db" --port=3317 --bind-address=127.0.0.1 --console` uniquement si le dossier db initialisé existe. L’archive utilise le serveur habituel du destinataire. Ne pas écraser une configuration locale existante.

~~~powershell
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate -n
php bin/console doctrine:schema:validate
php bin/assets.php
~~~

Pour une base de démonstration vide, charger une seule fois les fixtures. Le mode append préserve les données existantes. Le mode standard propose de purger les tables, à réserver à une base jetable.

~~~powershell
php bin/console doctrine:fixtures:load --append
symfony server:start
~~~

Ouvrir /dashboard sur l’adresse indiquée par Symfony. Alternative sans Symfony CLI, exécuter `php -S 127.0.0.1:8135 -t public` puis visiter http://127.0.0.1:8135/dashboard. Les ressources CSS et JS sont locales. Après modification des sources assets, relancer php bin/assets.php. Bootstrap 5.3.3, Chart.js 4.4.7 et Lucide 0.468.0 sont dans public/lib.

L’export docs/demo.sql contient le schéma, les migrations enregistrées et les données à la date de génération. Importer dans une base vide via phpMyAdmin en remplacement des migrations et fixtures initiales. Pour des échéances relatives à aujourd’hui, préférer les fixtures.

## Architecture et règles

Les contrôleurs spécialisés héritent du CRUD dans src/Controller/CrudController.php. Les relations sont portées par les entités et les contraintes SQL. Les types de formulaires assurent la transformation et la validation. ListeService construit les recherches et StatistiqueService utilise Doctrine DBAL QueryBuilder pour les agrégations. Les templates par module s’appuient sur templates/components. Les dates suivent Africa/Casablanca.

Une offre reste ouverte le jour de l’échéance. Le badge orange couvre aujourd’hui à J+7 inclus. Une candidature reste liée à son offre lors des corrections. Les dossiers anciens restent modifiables. La période filtre la date de candidature, bornes incluses. Avec une période ou un statut, seules les entreprises et offres ayant des dossiers correspondants sont comptées. Sans ces filtres, la moyenne inclut les offres sans dossier. La courbe présente les mois avec activité. Le classement de la page Statistiques est limité aux dix premières offres.

## Test séparé

Symfony ignore .env.local en environnement test. Si nécessaire, copier .env.test vers .env.test.local et modifier uniquement la connexion. Doctrine ajoute automatiquement le suffixe _test au nom stageflow_db. Les tests utilisent une base de test vide, sans fixtures, et annulent leur transaction.

~~~powershell
php bin/console doctrine:database:create --env=test --if-not-exists
php bin/console doctrine:migrations:migrate --env=test -n
php bin/console doctrine:schema:validate --env=test
php bin/console lint:twig templates
php bin/console lint:yaml config
php bin/console lint:container
php bin/console debug:router
php bin/phpunit
~~~

## Fonctions facultatives et sécurité

Le projet est une démonstration locale mono-utilisateur. Garder le serveur sur la boucle locale. Il ne comporte pas de comptes ni de rôles. Avant tout déploiement partagé, ajouter authentification, autorisations, HTTPS, limitation des tentatives, sauvegardes et politique de conservation des CV. Les jetons CSRF ne remplacent pas une authentification.

Les CV PDF sont facultatifs. Régler upload_max_filesize à 5M et post_max_size à 8M ou plus dans php.ini. Le serveur contrôle le MIME, l’extension et la taille, puis renomme le fichier dans var/cv. Le téléchargement sur la fiche exige le code local et le jeton CSRF. Un code vide désactive la lecture. Sauvegarder var/cv séparément de la base.

Les notifications restent désactivées. Pour une simulation locale, démarrer Mailpit avec `docker compose up -d mailpit` ou son exécutable, définir NOTIFY_MAIL=1 et MAILER_DSN=smtp://127.0.0.1:1025 dans .env.local. Consulter http://127.0.0.1:8025 puis rétablir NOTIFY_MAIL=0. Aucun relais externe requis.

## Recréer le squelette à des fins pédagogiques

Ces commandes s’exécutent dans un autre répertoire. La recette générale est `composer require webapp`. Le dépôt utilise la sélection plus ciblée suivante, dont les versions exactes figurent dans composer.lock.

~~~powershell
composer create-project symfony/skeleton:"7.4.*" StageFlow
cd StageFlow
composer require symfony/orm-pack symfony/twig-bundle symfony/form symfony/validator symfony/security-csrf symfony/translation symfony/mailer symfony/asset
composer require --dev symfony/maker-bundle doctrine/doctrine-fixtures-bundle fakerphp/faker symfony/test-pack "phpunit/phpunit:11.5.*"
~~~

Après modification des entités, exécuter `php bin/console make:migration`, relire le SQL et appliquer avec `php bin/console doctrine:migrations:migrate`. Les deux migrations livrées sont déjà générées. Pour reconstruire les images UML avec Java et PlantUML, lancer `java -jar plantuml.jar -Playout=smetana -charset UTF-8 docs/*.puml`.
