# Entre nous · Dîner privé — application Laravel

Application web de réservation de dîners privés sectoriels : site public (8 pages de la maquette), réservation avec contrôle de capacité,
confirmation, partenaires, témoignages modérés, contact/FAQ, lettre d'information et **espace d'administration**.

> **Important** : ce projet a été écrit sans accès à Packagist (le dépôt Composer) ; le code a été vérifié syntaxiquement (`php -l`) mais
> **les tests automatisés n'ont pas pu être exécutés** dans l'environnement de génération. Voir `documentation/RAPPORT.md`, section « Vérifications ».
> Première action recommandée : `composer install && php artisan test`.

## Prérequis
PHP ≥ 8.2 (extensions : mbstring, xml, curl, pdo_mysql, fileinfo, gd ou imagick pour les tests d'images), Composer 2, MySQL 8 / MariaDB 10.6+.

## Installation
```bash
composer install
cp .env.example .env            # puis renseigner DB_*, APP_URL, ADMIN_EMAIL, ADMIN_PASSWORD
php artisan key:generate
# créer la base « entre_nous » (utf8mb4) puis :
php artisan migrate --seed      # secteurs, FAQ, compte administrateur
php artisan storage:link        # logos et couvertures téléversés
php artisan serve               # http://localhost:8000
```
- Site public : `/` — Administration : `/admin/connexion`.
- Si `ADMIN_PASSWORD` est vide, un mot de passe aléatoire est généré et affiché **une seule fois** dans la console du seeder.
- Données de démonstration (fictives, local uniquement) : `php artisan db:seed --class=DemoSeeder`. **Ne jamais les charger en production.**

## Tests
```bash
php artisan test        # SQLite en mémoire, aucune base MySQL requise
```

## Production
`APP_ENV=production`, `APP_DEBUG=false`, `MAIL_MAILER=smtp` (+ paramètres), HTTPS, racine web = `public/`,
`php artisan config:cache route:cache view:cache`. Sauvegardes régulières de la base et de `storage/app/public`.

## Structure utile
`app/Services/ReservationService.php` (règles métier transactionnelles) · `app/Http/Controllers` (public / Admin) ·
`resources/views` (Blade) · `public/assets` (CSS, JS, images d'origine) · `database/migrations` · `tests/` ·
`documentation/` (modélisations `.drawio`, exports PDF, documentation technique, rapport, maquette d'origine).
