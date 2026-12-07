Entre Nous — Dîner privé
Application web de gestion de dîners privés, de réservations et de paiements en ligne.
� � �
Entre Nous permet de découvrir des dîners, de réserver une place et de suivre sa réservation. Une interface d'administration permet à l'équipe de gérer les événements, les réservations, les partenaires et les contenus du site.
Sommaire
Présentation
Fonctionnalités
Technologies
Architecture du projet
Prérequis
Installation locale
Configuration
Paiements FedaPay
Notifications
Commandes utiles
Tests
Tâches planifiées
Sécurité et bonnes pratiques
Documentation
Contribution
Licence
Présentation
Entre Nous est une application Laravel destinée à organiser et gérer des expériences de dîners privés.
Le projet comprend deux espaces complémentaires :
Un espace public pour présenter les dîners, informer les visiteurs et permettre les réservations.
Un espace d'administration pour piloter les événements, les réservations, les paiements et les contenus.
L'application est développée avec Laravel 12 et nécessite PHP 8.2 ou une version compatible avec les dépendances du projet.
Fonctionnalités
Espace public
Page d'accueil et présentation du concept.
Consultation des dîners disponibles et de leurs détails.
Réservation d'une place.
Pages de confirmation et de suivi de réservation.
Présentation des partenaires.
Consultation et affichage des témoignages.
Formulaire de contact et foire aux questions.
Inscription à la newsletter.
Pages d'informations légales et de confidentialité.
Réservations
Le service de réservation prend notamment en charge :
La vérification de la disponibilité et de la capacité d'un dîner.
La prévention des réservations en doublon selon les règles applicatives.
La création des réservations dans une transaction de base de données.
Le verrouillage des enregistrements concernés lors des opérations sensibles afin de limiter les conflits de réservation.
La génération d'une référence de réservation et d'un jeton d'accès.
La gestion des réservations dont le paiement n'a pas été effectué dans les délais prévus.
La capacité par défaut mentionnée dans la configuration du projet est de 12 places. Elle doit être vérifiée et ajustée selon les besoins de chaque événement.
Paiements
L'intégration FedaPay est structurée autour d'un service de paiement et d'une passerelle dédiée.
Les composants identifiés comprennent :
PaymentService
PaymentController
FedaPayWebhookController
PaymentGateway
Le traitement prévoit notamment la vérification du statut du paiement auprès de la passerelle, le contrôle du montant attendu et la validation de la signature du webhook.
Administration
L'espace d'administration est accessible via la route de connexion /admin/connexion.
Selon les fonctionnalités présentes dans le projet, les administrateurs et gestionnaires peuvent gérer :
Les dîners et leurs informations.
Les réservations.
Les partenaires.
Les témoignages et leur modération.
Les messages reçus.
Les questions fréquentes.
Les utilisateurs et leurs rôles.
Les paramètres de l'application.
L'export de certaines données au format CSV.
Les droits réellement disponibles dépendent du rôle attribué au compte connecté.
Notifications et communication
Le projet contient des services/configurations pour plusieurs canaux :
Notifications par e-mail.
Notifications push Web Push avec clés VAPID.
SMS via Twilio.
Messages WhatsApp via l'API WhatsApp Cloud.
L'activation effective de chaque canal nécessite les identifiants et paramètres du fournisseur concerné.
Technologies
Domaine
Technologie
Backend
PHP 8.2+ et Laravel 12
Interface
Blade, HTML, CSS et JavaScript
Base de données
MySQL 8 ou MariaDB compatible
Paiement
FedaPay PHP SDK
Notifications push
Minishlink Web Push
Tests
PHPUnit 11
Dépendances PHP
Composer
Dépendances frontend
npm
Les versions exactes installées sont définies dans composer.lock et, le cas échéant, package-lock.json.
Architecture du projet
Le projet suit l'organisation conventionnelle de Laravel. Les principaux répertoires sont :
entre-nous/
├── app/
│   ├── Contracts/       # Contrats, dont l'interface de passerelle de paiement
│   ├── Console/         # Commandes Artisan
│   ├── Http/
│   │   ├── Controllers/ # Contrôleurs web et webhooks
│   │   └── ...
│   ├── Providers/       # Fournisseurs de services
│   └── Services/        # Logique métier et services applicatifs
├── bootstrap/
├── config/              # Configuration Laravel et services externes
├── database/
│   ├── migrations/
│   └── seeders/
├── documentation/       # Documentation fonctionnelle et rapports
├── public/              # Point d'entrée et ressources publiques
├── resources/
│   ├── css/
│   ├── js/
│   └── views/            # Vues Blade
├── routes/
│   └── web.php
├── tests/                # Tests automatisés
├── .env.example
├── artisan
├── composer.json
└── package.json
Cette arborescence est indicative : les fichiers et sous-répertoires peuvent évoluer avec les versions du dépôt.
Prérequis
Avant l'installation, assurez-vous de disposer de :
PHP 8.2 ou supérieur, avec les extensions requises par Laravel et les dépendances Composer.
Composer 2.
MySQL 8 ou MariaDB compatible.
Node.js et npm pour compiler les ressources frontend.
Git.
Extensions PHP couramment nécessaires : ctype, curl, dom, fileinfo, filter, hash, mbstring, openssl, pcre, PDO, pdo_mysql, session, tokenizer, xml. Certaines dépendances peuvent en demander d'autres.
Installation locale
1. Récupérer le projet
git clone https://github.com/Justinodjo/entreNous.git
cd entreNous
2. Installer les dépendances PHP
composer install
3. Préparer le fichier d'environnement
cp .env.example .env
Sous Windows PowerShell :
Copy-Item .env.example .env
4. Générer la clé de l'application
php artisan key:generate
5. Configurer la base de données
Créez une base de données MySQL/MariaDB, puis renseignez les paramètres dans .env :
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=entre_nous
DB_USERNAME=root
DB_PASSWORD=
Adaptez ces valeurs à votre environnement. Ne conservez pas les identifiants d'exemple en production.
6. Exécuter les migrations
php artisan migrate
Pour charger les données initiales prévues par les seeders :
php artisan db:seed
N'utilisez migrate:fresh --seed que sur une base de développement que vous pouvez entièrement effacer.
7. Installer les dépendances frontend
npm install
npm run build
Pendant le développement, vous pouvez utiliser :
npm run dev
8. Démarrer le serveur local
php artisan serve
Ouvrez ensuite l'adresse locale affichée par Artisan, généralement http://127.0.0.1:8000.
Configuration
Les paramètres de l'application sont centralisés dans le fichier .env. Les variables ci-dessous sont des exemples à adapter. Les noms doivent correspondre aux clés effectivement lues par les fichiers de configuration du projet.
Application
APP_NAME="Entre Nous"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
En production, définissez APP_ENV=production, APP_DEBUG=false et une URL HTTPS valide.
Base de données
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=
FedaPay
FEDAPAY_SECRET_KEY=
FEDAPAY_ENVIRONMENT=sandbox
FEDAPAY_WEBHOOK_SECRET=
Utilisez les clés de test dans l'environnement sandbox et les clés de production uniquement sur le serveur de production.
Notifications
Les services externes nécessitent leurs propres identifiants. Configurez uniquement les canaux que vous souhaitez activer :
SMTP / e-mail : paramètres MAIL_*.
Web Push : clés VAPID publique et privée, selon la configuration du projet.
Twilio : identifiants de compte, jeton et numéro expéditeur.
WhatsApp Cloud API : jeton d'accès, identifiant du numéro et paramètres requis par Meta.
Consultez config/services.php, les services applicatifs et .env.example pour vérifier les noms exacts des variables attendues.
Important : le code de configuration du projet prévoit des paramètres FedaPay. Si ces paramètres ne figurent pas encore dans .env.example, ajoutez-les au modèle d'environnement et maintenez ce fichier à jour. Ne placez jamais de véritables secrets dans .env.example.
Paiements FedaPay
Pour activer les paiements :
Créez ou configurez un compte marchand FedaPay.
Récupérez les clés correspondant à l'environnement choisi.
Renseignez les variables FedaPay dans le fichier .env.
Configurez l'URL de webhook dans le tableau de bord FedaPay avec l'URL publique prévue par les routes de l'application.
Vérifiez que le serveur peut recevoir les requêtes HTTPS de FedaPay.
Effectuez des paiements de test en sandbox avant tout passage en production.
Le webhook doit être accessible publiquement et sa signature doit être vérifiée. Ne validez jamais une réservation uniquement sur la base d'une redirection du navigateur ou d'une donnée envoyée par le client.
Pour connaître le chemin exact du webhook, consultez les routes déclarées dans le projet et la configuration FedaPay. N'inventez pas l'URL : elle doit correspondre à la route réellement enregistrée.
Notifications
Les canaux de notification sont dépendants de services tiers. Pour chacun d'eux :
renseignez les secrets dans .env ;
vérifiez les noms de variables dans config/services.php ;
configurez les autorisations et URL de rappel chez le fournisseur ;
testez les envois dans un environnement non productif ;
prévoyez une gestion des erreurs et des tentatives de renvoi.
Ne publiez jamais les clés API, jetons, secrets SMTP ou clés privées VAPID.
Commandes utiles
Commande
Utilité
php artisan serve
Démarrer le serveur local
php artisan route:list
Afficher les routes enregistrées
php artisan migrate
Exécuter les migrations
php artisan db:seed
Charger les données initiales
php artisan test
Lancer les tests
php artisan optimize:clear
Vider les caches Laravel
php artisan config:cache
Mettre en cache la configuration
php artisan route:cache
Mettre en cache les routes
php artisan view:cache
Mettre en cache les vues
Une commande applicative d'expiration des réservations non payées est présente :
php artisan reservations:expire-unpaid
Vérifiez son nom via php artisan list si la commande a été renommée dans votre branche.
Tests
Le projet utilise PHPUnit. Pour exécuter la suite :
php artisan test
Ou directement :
vendor/bin/phpunit
La documentation interne du dépôt rapporte 69 tests à la date de son rapport. Ce chiffre ne garantit pas que tous les tests passent dans votre environnement actuel : exécutez la suite après installation et avant déploiement.
Pour isoler un test :
php artisan test --filter=NomDuTest
Tâches planifiées
Le projet contient une commande destinée à traiter les réservations non payées arrivées à expiration :
php artisan reservations:expire-unpaid
Si cette opération doit être automatique, vérifiez qu'elle est bien déclarée dans la planification Laravel et que le cron du serveur exécute régulièrement le planificateur, par exemple chaque minute :
* * * * * cd /chemin/vers/entre-nous && php artisan schedule:run >> /dev/null 2>&1
Remplacez le chemin et le binaire PHP par ceux de votre hébergement. La présence de la commande seule ne signifie pas que le cron est déjà configuré.
Sécurité et bonnes pratiques
Ne versionnez jamais le fichier .env ni aucun secret.
Vérifiez avec git ls-files .env que .env n'est pas suivi par Git.
Si un fichier .env contenant des secrets a déjà été envoyé sur un dépôt distant, considérez ces secrets comme compromis et régénérez-les auprès des fournisseurs concernés. Supprimer le fichier dans un commit ultérieur ne suffit pas à effacer son historique.
Gardez APP_DEBUG=false en production.
Utilisez HTTPS.
Protégez l'accès à l'administration avec des comptes individuels et des rôles adaptés.
Vérifiez les signatures des webhooks et les montants côté serveur.
Sauvegardez régulièrement la base de données.
N'exécutez pas de commandes destructrices sur une base de production sans sauvegarde et validation.
Avant un déploiement, contrôlez notamment :
git status
git ls-files .env
php artisan test
Déploiement
Pour un hébergement cPanel ou équivalent :
Vérifiez que le serveur utilise PHP 8.2 ou une version compatible avec composer.json.
Installez les dépendances avec composer install --no-dev --optimize-autoloader.
Configurez les variables d'environnement de production.
Pointez le document root du domaine vers le dossier public de Laravel.
Assurez-vous que les répertoires storage et bootstrap/cache sont accessibles en écriture par PHP.
Exécutez les migrations après sauvegarde de la base :
php artisan migrate --force
Compilez les ressources frontend si nécessaire :
npm ci
npm run build
Nettoyez et reconstruisez les caches :
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
Configurez le cron Laravel si des tâches planifiées sont nécessaires.
Vérifiez les journaux, les formulaires, les réservations et le parcours de paiement en environnement contrôlé.
Adaptez les commandes aux chemins et aux versions PHP réellement disponibles sur votre hébergement. N'exécutez pas Composer avec une version PHP inférieure à celle exigée par le projet.
Documentation
Les documents internes du dépôt se trouvent dans le répertoire documentation/, notamment :
documentation/DOCUMENTATION.md
documentation/RAPPORT.md
Ils complètent ce README avec des informations fonctionnelles et techniques. En cas de divergence, vérifiez le code actuel : la documentation peut ne pas encore refléter les dernières évolutions.
Contribution
Pour proposer une évolution :
Créez une branche dédiée.
Effectuez les modifications en respectant les conventions Laravel existantes.
Ajoutez ou mettez à jour les tests.
Exécutez les tests et les contrôles nécessaires.
Soumettez une Pull Request décrivant clairement le changement.
Exemple :
git checkout -b feature/ma-fonctionnalite
git add .
git commit -m "feat: description de la fonctionnalite"
git push -u origin feature/ma-fonctionnalite
Licence
Aucune licence open source n'est spécifiée dans les éléments du dépôt analysés. Sauf indication contraire ajoutée par le propriétaire du projet, tous les droits restent réservés. Ajoutez un fichier LICENSE si vous souhaitez définir explicitement les conditions de réutilisation et de distribution.