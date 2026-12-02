# Documentation technique — Entre nous · Dîner privé

## 1. Pages et routes publiques
| Page | Route | Contrôleur |
|---|---|---|
| Accueil | `GET /` | HomeController |
| Les dîners (filtre `?secteur=`) | `GET /diners` | DinnerController@index |
| Fiche dîner | `GET /diners/{slug}` | DinnerController@show |
| Réservation | `GET/POST /reservation` | ReservationController |
| Confirmation / annulation / agenda | `/reservation/{réf}/{jeton}[/annuler\|/agenda.ics]` | ReservationController |
| Restaurants & partenaires | `GET/POST /partenaires` | PartnerController |
| Ils étaient à table | `GET /temoignages` (+ `/temoignages/partager`) | TestimonialController |
| Contact & FAQ | `GET/POST /contact` | ContactController |
| Lettre d'information | `POST /newsletter` | NewsletterController |
| Mentions / confidentialité | `/mentions-legales`, `/confidentialite` | LegalController |

## 2. Règles métier
- **Capacité** : 12 places par défaut (modifiable par dîner). Une réservation = 1 place. Les réservations `pending` et `confirmed` occupent une place ; `cancelled` la libère.
- **Concurrence** : `ReservationService::create` ouvre une transaction et verrouille la ligne du dîner (`SELECT … FOR UPDATE`) avant de compter les places : deux réservations simultanées ne peuvent pas dépasser la capacité.
- **Un seul e-mail par dîner** (réservations actives) ; un dîner doit être *publié* et *à venir*.
- **Référence** `EN-0001`… dérivée de la clé primaire ; **jeton d'accès** aléatoire (40 car.) pour consulter/annuler sans compte.
- **Annulation par le convive** : possible jusqu'à N jours avant le dîner (paramètre `cancellation_days`, administrable). L'équipe peut toujours annuler. Le remboursement éventuel est manuel (statut paiement « Remboursé »).
- **Paiement** : le mode (MTN MoMo, Moov Money, carte) est enregistré ; **aucune passerelle n'est intégrée** (le prestataire n'est pas défini dans la maquette). L'équipe marque la réservation « payée » → statut `confirmed`.
- **Témoignages** : toute soumission est `pending` ; seuls les `approved` sont publics.
- **Montants** : `price_fcfa` + `service_fee_fcfa` (paramètre) = `total_fcfa`, figés au moment de la réservation.

## 3. Administration (`/admin`)
Tableau de bord · Dîners (CRUD, publier/dépublier/archiver, images) · Réservations (filtres, paiement, annulation, export CSV) · Partenaires (logos) ·
Témoignages (modération) · Messages · FAQ · Utilisateurs (admin) · Paramètres (admin).
Rôles : **admin** (tout) et **manager** (tout sauf utilisateurs, paramètres et suppressions de dîners/réservations).

## 4. Sécurité
CSRF (formulaires), validation côté serveur (Form Requests, messages FR), échappement Blade, mots de passe hachés (bcrypt), limitation des tentatives de connexion (5/min par e-mail+IP),
limitation de débit des formulaires (8/min/IP), anti-spam honeypot + délai minimal, en-têtes de sécurité, upload restreint (JPG/PNG/WebP, SVG refusé), export CSV neutralisant les formules,
autorisations par policies/gates, aucun secret dans le dépôt (`.env`).

## 5. Modélisation
Diagrammes dans `documentation/modelisations/*.drawio` (modifiables dans diagrams.net) et `documentation/exports-pdf/*.pdf`.
Régénération : `python3 documentation/outils/generer_diagrammes.py`.
Cas d'utilisation · Classes · MCD · MLD · MPD · Séquence de réservation · Activité · Composants · Déploiement.

## 6. Hypothèses à confirmer (placeholders de la maquette)
| Élément | Valeur retenue | Où modifier |
|---|---|---|
| Saison `[N] · [Année]` | « Saison 1 · année courante » | Paramètres |
| Annulation gratuite `[N] jours` | 3 jours | Paramètres |
| Frais de service | 0 FCFA | Paramètres |
| Coordonnées, réseaux sociaux | vides (éléments masqués) | Paramètres |
| Prix, dates, restaurants, témoignages | saisis en administration (démo : `DemoSeeder`) | Administration |
| Prestataire de paiement | non défini → pas d'intégration | à décider |
| Textes légaux | modèles à valider | `resources/views/pages/legal.blade.php` |
