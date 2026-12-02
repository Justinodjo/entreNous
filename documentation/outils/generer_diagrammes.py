#!/usr/bin/env python3
"""Génère les 9 diagrammes Draw.io (documentation/modelisations) et leurs exports PDF (documentation/exports-pdf).
Usage : python3 documentation/outils/generer_diagrammes.py   (nécessite reportlab pour les PDF)
Les diagrammes décrivent le code réellement implémenté (migrations, modèles, contrôleurs, services)."""
import os, sys
sys.path.insert(0, os.path.dirname(__file__))
from diagram_lib import *

ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), '..'))
OUT_DRAWIO = os.path.join(ROOT, 'modelisations')
OUT_PDF = os.path.join(ROOT, 'exports-pdf')
os.makedirs(OUT_DRAWIO, exist_ok=True); os.makedirs(OUT_PDF, exist_ok=True)
U = lambda s: f'<u>{s}</u>'
B = lambda s: f'<b>{s}</b>'


def save(d):
    open(os.path.join(OUT_DRAWIO, d.name + '.drawio'), 'w', encoding='utf-8').write(d.to_drawio())
    d.to_pdf(os.path.join(OUT_PDF, d.name + '.pdf'))
    print('OK', d.name)


# =====================================================================================
# 1. Cas d'utilisation
# =====================================================================================
d = Diagram('cas-utilisation', "Diagramme de cas d'utilisation", "Acteurs : Visiteur, Participant, Administrateur (le rôle Gestionnaire est un administrateur sans les cas marqués « admin seul »)")
d.node('frame', 'frame', 250, 20, 960, 1010, "Application « Entre nous · Dîner privé »", stroke=NAVY)
d.node('visiteur', 'actor', 70, 330, 40, 70, 'Visiteur')
d.node('participant', 'actor', 70, 860, 40, 70, 'Participant')
d.node('admin', 'actor', 1300, 480, 40, 70, 'Administrateur')
vis = ["Consulter l'accueil", "Consulter la liste des dîners (filtre par secteur)", "Consulter le détail d'un dîner", "Consulter restaurants et partenaires",
       "Lire les témoignages", "Consulter la FAQ", "Contacter l'équipe", "S'inscrire à la lettre d'information",
       "Proposer un partenariat ou un restaurant hôte", "Soumettre un témoignage (modéré)"]
for i, t in enumerate(vis):
    d.node(f'v{i}', 'ellipse', 290, 60 + i * 66, 300, 52, t, fill='#FFFFFF')
    d.edge('visiteur', f'v{i}', arrow='none')
d.node('r1', 'ellipse', 290, 780, 300, 52, 'Réserver une place', fill=LAV)
d.node('r2', 'ellipse', 660, 780, 260, 52, 'Vérifier la disponibilité', fill='#FFFFFF')
d.node('r3', 'ellipse', 660, 850, 260, 52, "Rejoindre la liste d'attente", fill='#FFFFFF')
d.node('r4', 'ellipse', 290, 850, 300, 52, 'Consulter ma confirmation / agenda .ics', fill='#FFFFFF')
d.node('r5', 'ellipse', 290, 920, 300, 52, 'Annuler ma réservation (délai autorisé)', fill='#FFFFFF')
for t in ('r1', 'r4', 'r5'):
    d.edge('participant', t, arrow='none')
d.edge('r1', 'r2', '«include»', dashed=True)
d.edge('r3', 'r1', '«extend»', dashed=True)
d.edge('participant', 'visiteur', arrow='hollow', label='est un')
adm = ["S'authentifier (limitation des tentatives)", 'Consulter le tableau de bord', 'Gérer les dîners (créer, publier, archiver)',
       'Gérer les réservations (paiement, annulation, export CSV)', 'Gérer restaurants et partenaires', 'Modérer les témoignages',
       'Traiter les messages de contact', 'Gérer la FAQ', 'Gérer les utilisateurs (admin seul)', 'Paramétrer le site (admin seul)']
for i, t in enumerate(adm):
    d.node(f'a{i}', 'ellipse', 880, 60 + i * 66 if i > 0 else 60, 300, 52, t, fill=LAV if i == 0 else '#FFFFFF')
    d.edge('admin', f'a{i}', arrow='none')
save(d)

# =====================================================================================
# 2. Diagramme de classes
# =====================================================================================
d = Diagram('diagramme-classes', 'Diagramme de classes métier', 'Classes Eloquent (app/Models) et service de réservation (app/Services). Les énumérations sont des classes PHP (app/Enums).')
d.card('Sector', 40, 40, 300, 'Sector', ['- id : int', '- name : string', '- short_name : string?', '- slug : string', '- icon : string?', '- sort_order : int'], ['+ badgeLabel() : string'])
d.card('Dinner', 440, 40, 380, 'Dinner',
       ['- id : int', '- sector_id : int', '- partner_id : int?', '- title : string', '- title_accent : string', '- slug : string', '- headline : string?', '- intro : text?', '- chef_name : string?',
        '- starts_at : datetime', '- capacity : int', '- price_fcfa : int', '- status : DinnerStatus', '- audience : array', '- program : array', '- recap : text?', '- attendees_count : int?', '- cover_image : string?'],
       ['+ seatsTaken() : int', '+ seatsLeft() : int', '+ isFull() : bool', '+ isUpcoming() : bool', '+ isBookable() : bool', '+ formattedDateTime() : string', '+ venueLine() : string'])
d.card('Partner', 940, 40, 320, 'Partner',
       ['- id : int', '- name : string', '- type : PartnerType', '- logo_path : string?', '- description : text?', '- address : string?', '- city : string?', '- phone : string?', '- email : string?', '- website : string?', '- is_active : bool', '- sort_order : int'],
       ['+ logoUrl() : string?'])
d.card('Reservation', 440, 640, 380, 'Reservation',
       ['- id : int', '- reference : string (EN-0000)', '- dinner_id : int', '- first_name, last_name : string', '- job_title, company : string', '- phone, email : string', '- challenge : text', '- dietary_notes : string?',
        '- payment_method : PaymentMethod', '- payment_status : PaymentStatus', '- status : ReservationStatus', '- price_fcfa, service_fee_fcfa, total_fcfa : int',
        '- access_token : string', '- confidentiality_accepted_at : datetime', '- confirmed_at, cancelled_at : datetime?', '- admin_notes : text?'],
       ['+ fullName() : string', '+ isCancelled() : bool'])
d.card('ReservationService', 940, 640, 360, 'ReservationService «service»', [], ['+ create(dinnerId, data) : Reservation', '+ cancel(reservation, byGuest) : Reservation', '+ guestCanCancel(reservation) : bool', '+ markPaid(reservation) : Reservation', '+ changeStatus(reservation, status) : Reservation', '+ markRefunded(reservation) : Reservation'], fill=YEL)
d.card('Testimonial', 40, 360, 300, 'Testimonial', ['- id : int', '- sector_id : int?', '- author_name : string', '- author_role : string', '- quote : text', '- status : TestimonialStatus', '- published_at : datetime?'], ['+ scopeApproved()'])
d.card('User', 40, 760, 300, 'User', ['- id : int', '- name : string', '- email : string', '- password : string (haché)', '- role : UserRole', '- is_active : bool'], ['+ isAdmin() : bool'])
d.card('ContactMessage', 40, 1060, 300, 'ContactMessage', ['- id : int', '- source : MessageSource', '- subject : ContactSubject', '- name : string', '- email, phone, company : string?', '- message : text', '- status : MessageStatus', '- ip_address : string?'], [])
d.card('Faq', 440, 1180, 300, 'Faq', ['- id : int', '- question : string', '- answer : text', '- sort_order : int', '- is_visible : bool'], ['+ scopeVisible()', '+ scopeOrdered()'])
d.card('NewsletterSubscriber', 800, 1180, 300, 'NewsletterSubscriber', ['- id : int', '- email : string', '- ip_address : string?', '- subscribed_at : datetime'], [])
d.card('Setting', 1160, 1180, 300, 'Setting', ['- key : string', '- value : text?'], ['+ get(key) : mixed', '+ int(key) : int', '+ put(key, value)'])
d.edge('Sector', 'Dinner', 'propose', src_card='1', tgt_card='0..*', arrow='none')
d.edge('Partner', 'Dinner', 'accueille', src_card='0..1', tgt_card='0..*', arrow='none')
d.edge('Dinner', 'Reservation', 'reçoit', src_card='1', tgt_card='0..*', arrow='none', start='diamond')
d.edge('Sector', 'Testimonial', 'concerne', src_card='0..1', tgt_card='0..*', arrow='none')
d.edge('ReservationService', 'Reservation', 'gère', dashed=True, arrow='open')
d.edge('ReservationService', 'Dinner', 'verrouille / lit', dashed=True, arrow='open')
save(d)

# =====================================================================================
# 3. MCD (Merise)
# =====================================================================================
d = Diagram('mcd', 'Modèle conceptuel de données (MCD – Merise)', "Identifiants soulignés. Cardinalités au format (min,max) côté entité. Les entités sans association sont autonomes.")
d.card('E_SECTOR', 60, 60, 280, 'SECTEUR', [U('id_secteur')], ['nom', 'nom_court', 'slug', 'icone', 'ordre_affichage'], fill=LAV)
d.card('E_DINNER', 520, 60, 300, 'DÎNER', [U('id_diner')], ['titre', 'mot_accent', 'slug', 'accroche', 'presentation', 'chef', 'date_heure', 'capacite', 'prix_fcfa', 'statut', 'public_cible', 'deroule', 'compte_rendu', 'nb_convives', 'image_couverture'], fill=LAV)
d.card('E_PARTNER', 1010, 60, 280, 'PARTENAIRE', [U('id_partenaire')], ['nom', 'type (restaurant | partenaire)', 'logo', 'description', 'adresse', 'ville', 'telephone', 'email', 'site_web', 'actif', 'ordre_affichage'], fill=LAV)
d.card('E_RES', 520, 760, 300, 'RÉSERVATION', [U('id_reservation')], ['reference', 'prenom', 'nom', 'fonction', 'structure', 'telephone', 'email', 'difficulte_a_partager', 'regime_alimentaire', 'mode_paiement', 'statut_paiement', 'statut', 'prix_fcfa', 'frais_service_fcfa', 'total_fcfa', 'jeton_acces', 'engagement_confidentialite', 'date_confirmation', 'date_annulation', 'notes_internes'], fill=LAV)
d.card('E_TEM', 60, 420, 280, 'TÉMOIGNAGE', [U('id_temoignage')], ['auteur', 'fonction_auteur', 'citation', 'statut_moderation', 'date_publication'], fill=LAV)
d.node('A_APPARTENIR', 'ellipse', 360, 190, 130, 60, 'ÊTRE DU SECTEUR', fill=YEL, font=10)
d.node('A_ACCUEILLIR', 'ellipse', 860, 190, 130, 60, 'ÊTRE ACCUEILLI PAR', fill=YEL, font=10)
d.node('A_CONCERNER', 'ellipse', 640, 590, 130, 60, 'CONCERNER', fill=YEL, font=10)
d.node('A_ILLUSTRER', 'ellipse', 80, 280, 130, 60, "SE RAPPORTER À", fill=YEL, font=10)
d.edge('E_DINNER', 'A_APPARTENIR', src_card='(1,1)', arrow='none'); d.edge('A_APPARTENIR', 'E_SECTOR', tgt_card='(0,n)', arrow='none')
d.edge('E_DINNER', 'A_ACCUEILLIR', src_card='(0,1)', arrow='none'); d.edge('A_ACCUEILLIR', 'E_PARTNER', tgt_card='(0,n)', arrow='none')
d.edge('E_RES', 'A_CONCERNER', src_card='(1,1)', arrow='none'); d.edge('A_CONCERNER', 'E_DINNER', tgt_card='(0,n)', arrow='none')
d.edge('E_TEM', 'A_ILLUSTRER', src_card='(0,1)', arrow='none'); d.edge('A_ILLUSTRER', 'E_SECTOR', tgt_card='(0,n)', arrow='none')
d.card('E_USER', 1010, 520, 280, 'UTILISATEUR', [U('id_utilisateur')], ['nom', 'email', 'mot_de_passe (haché)', 'role (admin | gestionnaire)', 'actif'], fill=SOFT)
d.card('E_MSG', 1010, 780, 280, 'MESSAGE_CONTACT', [U('id_message')], ['origine (contact | partenaires)', 'objet', 'nom', 'email', 'telephone', 'structure', 'message', 'statut', 'adresse_ip'], fill=SOFT)
d.card('E_FAQ', 60, 760, 280, 'QUESTION_FAQ', [U('id_question')], ['question', 'reponse', 'ordre_affichage', 'visible'], fill=SOFT)
d.card('E_NEWS', 60, 960, 280, 'ABONNÉ_LETTRE', [U('id_abonne')], ['email', 'adresse_ip', 'date_inscription'], fill=SOFT)
d.card('E_SET', 380, 1120, 280, 'PARAMÈTRE', [U('cle')], ['valeur'], fill=SOFT)
save(d)

# =====================================================================================
# 4. MLD
# =====================================================================================
d = Diagram('mld', 'Modèle logique de données (MLD – relationnel)', 'Clé primaire soulignée, clé étrangère précédée de #. Noms de tables = migrations Laravel.')
PK = lambda s: U(s); FK = lambda s: '#' + s
d.card('sectors', 40, 40, 300, 'sectors', [PK('id'), 'name', 'short_name', 'slug', 'icon', 'sort_order'])
d.card('partners', 960, 40, 300, 'partners', [PK('id'), 'name', 'type', 'logo_path', 'description', 'address', 'city', 'phone', 'email', 'website', 'is_active', 'sort_order'])
d.card('dinners', 480, 40, 320, 'dinners', [PK('id'), FK('sector_id'), FK('partner_id'), 'title', 'title_accent', 'slug', 'headline', 'intro', 'chef_name', 'starts_at', 'capacity', 'price_fcfa', 'status', 'audience', 'program', 'recap', 'attendees_count', 'cover_image'])
d.card('reservations', 480, 640, 340, 'reservations', [PK('id'), 'reference', FK('dinner_id'), 'first_name', 'last_name', 'job_title', 'company', 'phone', 'email', 'challenge', 'dietary_notes', 'payment_method', 'payment_status', 'status', 'price_fcfa', 'service_fee_fcfa', 'total_fcfa', 'access_token', 'confidentiality_accepted_at', 'confirmed_at', 'cancelled_at', 'admin_notes'])
d.card('testimonials', 40, 420, 300, 'testimonials', [PK('id'), FK('sector_id'), 'author_name', 'author_role', 'quote', 'status', 'published_at'])
d.card('users', 960, 560, 300, 'users', [PK('id'), 'name', 'email', 'password', 'role', 'is_active', 'remember_token'])
d.card('contact_messages', 960, 800, 300, 'contact_messages', [PK('id'), 'source', 'subject', 'name', 'email', 'phone', 'company', 'message', 'status', 'ip_address'])
d.card('faqs', 40, 700, 300, 'faqs', [PK('id'), 'question', 'answer', 'sort_order', 'is_visible'])
d.card('newsletter_subscribers', 40, 920, 300, 'newsletter_subscribers', [PK('id'), 'email', 'ip_address', 'subscribed_at'])
d.card('settings', 480, 1180, 300, 'settings', [PK('key'), 'value'])
d.edge('dinners', 'sectors', 'sector_id', arrow='open', src_card='*', tgt_card='1')
d.edge('dinners', 'partners', 'partner_id', arrow='open', src_card='*', tgt_card='0..1')
d.edge('reservations', 'dinners', 'dinner_id', arrow='open', src_card='*', tgt_card='1')
d.edge('testimonials', 'sectors', 'sector_id', arrow='open', src_card='*', tgt_card='0..1')
save(d)

# =====================================================================================
# 5. MPD (MySQL / MariaDB)
# =====================================================================================
d = Diagram('mpd', 'Modèle physique de données (MPD – MySQL / MariaDB, InnoDB, utf8mb4)', 'Types SQL, contraintes, index et règles de suppression des clés étrangères (migrations database/migrations).')
d.card('sectors', 40, 40, 380, 'sectors', ['id BIGINT UNSIGNED PK AUTO_INCREMENT', 'name VARCHAR(120) NOT NULL', 'short_name VARCHAR(60) NULL', 'slug VARCHAR(120) NOT NULL UNIQUE', 'icon VARCHAR(40) NULL', 'sort_order SMALLINT UNSIGNED DEFAULT 0', 'created_at, updated_at TIMESTAMP NULL'])
d.card('partners', 1000, 40, 380, 'partners', ['id BIGINT UNSIGNED PK AUTO_INCREMENT', 'name VARCHAR(150) NOT NULL', "type ENUM('restaurant','partner') DEFAULT 'restaurant'", 'logo_path VARCHAR(255) NULL', 'description TEXT NULL', 'address VARCHAR(255) NULL', 'city VARCHAR(100) NULL', 'phone VARCHAR(30) NULL', 'email VARCHAR(255) NULL', 'website VARCHAR(255) NULL', 'is_active TINYINT(1) DEFAULT 1', 'sort_order SMALLINT UNSIGNED DEFAULT 0', 'created_at, updated_at TIMESTAMP NULL'], ['INDEX (type, is_active)'])
d.card('dinners', 500, 40, 440, 'dinners', ['id BIGINT UNSIGNED PK AUTO_INCREMENT', 'sector_id BIGINT UNSIGNED NOT NULL  FK→sectors.id ON DELETE RESTRICT', 'partner_id BIGINT UNSIGNED NULL  FK→partners.id ON DELETE RESTRICT', 'title VARCHAR(150) NOT NULL', "title_accent VARCHAR(60) DEFAULT 'à table'", 'slug VARCHAR(160) NOT NULL UNIQUE', 'headline VARCHAR(255) NULL', 'intro TEXT NULL', 'chef_name VARCHAR(120) NULL', 'starts_at DATETIME NULL', 'capacity SMALLINT UNSIGNED DEFAULT 12', 'price_fcfa INT UNSIGNED DEFAULT 0', "status ENUM('draft','published','archived') DEFAULT 'draft'", 'audience JSON NULL', 'program JSON NULL', 'recap TEXT NULL', 'attendees_count SMALLINT UNSIGNED NULL', 'cover_image VARCHAR(255) NULL', 'created_at, updated_at TIMESTAMP NULL'], ['INDEX (status, starts_at)'])
d.card('reservations', 500, 760, 460, 'reservations', ['id BIGINT UNSIGNED PK AUTO_INCREMENT', 'reference VARCHAR(20) NULL UNIQUE', 'dinner_id BIGINT UNSIGNED NOT NULL  FK→dinners.id ON DELETE RESTRICT', 'first_name VARCHAR(100), last_name VARCHAR(100) NOT NULL', 'job_title VARCHAR(150), company VARCHAR(150) NOT NULL', 'phone VARCHAR(30) NOT NULL, email VARCHAR(255) NOT NULL', 'challenge TEXT NOT NULL', 'dietary_notes VARCHAR(255) NULL', "payment_method ENUM('mtn_momo','moov_money','card') NOT NULL", "payment_status ENUM('pending','paid','refunded') DEFAULT 'pending'", "status ENUM('pending','confirmed','cancelled') DEFAULT 'pending'", 'price_fcfa INT UNSIGNED, service_fee_fcfa INT UNSIGNED DEFAULT 0', 'total_fcfa INT UNSIGNED NOT NULL', 'access_token VARCHAR(64) NOT NULL UNIQUE', 'confidentiality_accepted_at TIMESTAMP NOT NULL', 'confirmed_at, cancelled_at TIMESTAMP NULL', 'admin_notes TEXT NULL', 'created_at, updated_at TIMESTAMP NULL'], ['INDEX (dinner_id, status)', 'INDEX (email)'])
d.card('testimonials', 40, 460, 400, 'testimonials', ['id BIGINT UNSIGNED PK AUTO_INCREMENT', 'sector_id BIGINT UNSIGNED NULL  FK→sectors.id ON DELETE SET NULL', 'author_name VARCHAR(100) NOT NULL', 'author_role VARCHAR(150) NOT NULL', 'quote TEXT NOT NULL', "status ENUM('pending','approved','rejected') DEFAULT 'pending'", 'published_at TIMESTAMP NULL', 'created_at, updated_at TIMESTAMP NULL'], ['INDEX (status, published_at)'])
d.card('users', 1000, 620, 380, 'users', ['id BIGINT UNSIGNED PK AUTO_INCREMENT', 'name VARCHAR(255) NOT NULL', 'email VARCHAR(255) NOT NULL UNIQUE', 'password VARCHAR(255) NOT NULL (bcrypt)', "role ENUM('admin','manager') DEFAULT 'manager'", 'is_active TINYINT(1) DEFAULT 1', 'remember_token VARCHAR(100) NULL', 'created_at, updated_at TIMESTAMP NULL'])
d.card('contact_messages', 1000, 900, 380, 'contact_messages', ['id BIGINT UNSIGNED PK AUTO_INCREMENT', "source ENUM('contact','partenaires') DEFAULT 'contact'", 'subject VARCHAR(40) NOT NULL', 'name VARCHAR(150) NOT NULL', 'email VARCHAR(255) NULL, phone VARCHAR(30) NULL', 'company VARCHAR(150) NULL', 'message TEXT NOT NULL', "status ENUM('new','read','handled') DEFAULT 'new'", 'ip_address VARCHAR(45) NULL', 'created_at, updated_at TIMESTAMP NULL'], ['INDEX (status, created_at)'])
d.card('faqs', 40, 800, 400, 'faqs', ['id BIGINT UNSIGNED PK AUTO_INCREMENT', 'question VARCHAR(255) NOT NULL', 'answer TEXT NOT NULL', 'sort_order SMALLINT UNSIGNED DEFAULT 0', 'is_visible TINYINT(1) DEFAULT 1', 'created_at, updated_at TIMESTAMP NULL'], ['INDEX (is_visible, sort_order)'])
d.card('newsletter_subscribers', 40, 1060, 400, 'newsletter_subscribers', ['id BIGINT UNSIGNED PK AUTO_INCREMENT', 'email VARCHAR(255) NOT NULL UNIQUE', 'ip_address VARCHAR(45) NULL', 'subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP', 'created_at, updated_at TIMESTAMP NULL'])
d.card('settings', 500, 1300, 400, 'settings', ['key VARCHAR(100) PK', 'value TEXT NULL', 'created_at, updated_at TIMESTAMP NULL'])
d.edge('dinners', 'sectors', 'RESTRICT', arrow='open')
d.edge('dinners', 'partners', 'RESTRICT', arrow='open')
d.edge('reservations', 'dinners', 'RESTRICT', arrow='open')
d.edge('testimonials', 'sectors', 'SET NULL', arrow='open')
save(d)

# =====================================================================================
# 6. Séquence de réservation
# =====================================================================================
d = Diagram('sequence-reservation', 'Diagramme de séquence – Réservation d\'une place', 'Visiteur → interface (Blade) → contrôleur → service de réservation → base de données → confirmation, avec contrôles de disponibilité et cas d\'erreur.')
lanes = [('V', 'Visiteur'), ('UI', 'Interface\n(Blade / navigateur)'), ('MW', 'Middlewares\n(CSRF, throttle, Honeypot)'), ('C', 'ReservationController'), ('S', 'ReservationService'), ('DB', 'Base de données'), ('M', 'Mail')]
X0, DX, YTOP = 80, 220, 60
for i, (k, t) in enumerate(lanes):
    x = X0 + i * DX
    d.node('H_' + k, 'rect', x - 80, YTOP, 160, 46, t, fill=LAV, bold=True, font=11)
msgs = [
    ('V', 'UI', "Ouvre /reservation?dinner=slug", False),
    ('UI', 'C', 'GET reservations.create', False),
    ('C', 'DB', 'Dîners publiés à venir + places occupées', False),
    ('DB', 'C', 'Liste des dîners', True),
    ('C', 'UI', 'Vue pages.reservation (formulaire)', True),
    ('V', 'UI', 'Remplit le formulaire et valide', False),
    ('UI', 'MW', 'POST reservations.store', False),
    ('MW', 'C', 'CSRF ok, débit ok, anti-spam ok', False),
    ('C', 'C', 'Valide (StoreReservationRequest)', False),
    ('C', 'S', 'create(dinnerId, données)', False),
    ('S', 'DB', 'BEGIN + SELECT dîner FOR UPDATE', False),
    ('S', 'DB', 'Dîner publié et à venir ? places < capacité ?', False),
    ('S', 'DB', 'E-mail déjà inscrit sur ce dîner ?', False),
    ('S', 'DB', 'INSERT réservation (en attente)', False),
    ('S', 'DB', 'UPDATE reference = EN-0000 ; COMMIT', False),
    ('S', 'C', 'Reservation', True),
    ('C', 'M', 'send(ReservationReceived) — échec journalisé, non bloquant', False),
    ('C', 'UI', 'Redirection reservations.show (référence + jeton)', True),
    ('UI', 'C', 'GET reservations.show', False),
    ('C', 'DB', 'Charge la réservation, vérifie le jeton', False),
    ('C', 'UI', 'Page de confirmation', True),
    ('UI', 'V', 'Affiche « Votre place est réservée »', True),
]
y = YTOP + 100
ys = {}
for i, (a, b, t, ret) in enumerate(msgs):
    ys[i] = y
    for k in {a, b}:
        d.node(f'p{i}{k}', 'anchor', X0 + [l[0] for l in lanes].index(k) * DX - 3, y - 3, 6, 6)
    if a == b:
        d.node(f'self{i}', 'note', X0 + [l[0] for l in lanes].index(a) * DX + 14, y - 14, 220, 28, t, fill='#FFFFFF')
    else:
        d.edge(f'p{i}{a}', f'p{i}{b}', f'{i + 1}. {t}', dashed=ret, arrow='open' if ret else 'filled')
    y += 46
bottom = y + 20
for i, (k, t) in enumerate(lanes):
    d.node('B_' + k, 'anchor', X0 + i * DX - 3, bottom, 6, 6)
    d.edge('H_' + k, 'B_' + k, arrow='none', dashed=True, color='#9AA0C8')
d.node('fr_tx', 'frame', X0 + 4 * DX - 150, ys[10] - 28, 2 * DX + 90, 46 * 5 + 18, 'Transaction SQL + verrou pessimiste', stroke=RED)
d.node('err1', 'note', X0 + 2 * DX - 80, bottom + 30, 560, 96,
       "Cas d'erreur : (a) validation / anti-spam KO → retour au formulaire avec messages en français ; (b) ReservationException (dîner non réservable, complet, e-mail déjà inscrit) → ROLLBACK, retour au formulaire avec l'erreur et liste d'attente proposée ; (c) échec d'envoi du mail → journalisé, la réservation reste valide.")
save(d)

# =====================================================================================
# 7. Activité de réservation
# =====================================================================================
d = Diagram('activite-reservation', 'Diagramme d\'activité – Processus complet de réservation', 'Du choix du dîner à la confirmation, annulation et encaissement (contrôles serveur transactionnels).')
cx = 420
def act(id, y, t, w=300, h=46, kind='round', fill=LAV):
    d.node(id, kind, cx - w // 2, y, w, h, t, fill=fill, font=11)
def dec(id, y, t):
    d.node(id, 'rhombus', cx - 130, y, 260, 84, t, fill=YEL, font=10)
d.node('s', 'start', cx - 12, 20, 24, 24)
act('a1', 70, 'Choisir un dîner (liste ou fiche)')
dec('d1', 140, 'Dîner complet ?')
act('a2', 262, 'Saisir identité, difficulté, mode de paiement, engagement', h=56)
act('a3', 345, 'Envoyer le formulaire (CSRF + limitation de débit)')
dec('d2', 410, 'Anti-spam valide ?')
dec('d3', 540, 'Données valides ?')
act('a4', 670, 'Ouvrir la transaction, verrouiller le dîner')
dec('d4', 740, 'Dîner publié et à venir ?')
dec('d5', 870, 'Places disponibles ?')
dec('d6', 1000, 'E-mail déjà inscrit ?')
act('a5', 1130, 'Enregistrer la réservation (en attente) + référence EN-0000')
act('a6', 1200, 'Valider la transaction (COMMIT)')
act('a7', 1270, "Envoyer l'e-mail (échec toléré)")
act('a8', 1340, 'Afficher la confirmation (agenda, itinéraire)')
dec('d7', 1410, 'Le convive annule dans le délai ?')
act('a9', 1540, 'Équipe : marquer la réservation payée')
act('a10', 1610, 'Réservation confirmée')
d.node('e', 'end', cx - 14, 1690, 28, 28)
# branches latérales
d.node('w1', 'round', 760, 160, 240, 46, "Rejoindre la liste d'attente (Contact)", fill='#FFFFFF', font=11)
d.node('x1', 'round', 760, 430, 240, 46, 'Rejeter : message générique, retour', fill='#FFFFFF', font=11)
d.node('x2', 'round', 760, 560, 240, 46, 'Afficher les erreurs, retour saisie', fill='#FFFFFF', font=11)
d.node('x3', 'round', 760, 760, 240, 46, 'ROLLBACK : dîner non réservable', fill='#FFFFFF', font=11)
d.node('x4', 'round', 760, 890, 240, 46, 'ROLLBACK : dîner complet → liste d\'attente', fill='#FFFFFF', font=11)
d.node('x5', 'round', 760, 1020, 240, 46, 'ROLLBACK : doublon, retour formulaire', fill='#FFFFFF', font=11)
d.node('c1', 'round', 760, 1430, 240, 46, 'Annuler : place libérée, statut annulée', fill='#FFFFFF', font=11)
for a, b, l in [('s', 'a1', ''), ('a1', 'd1', ''), ('d1', 'a2', 'non'), ('d1', 'w1', 'oui'), ('a2', 'a3', ''), ('a3', 'd2', ''), ('d2', 'd3', 'oui'), ('d2', 'x1', 'non'), ('d3', 'a4', 'oui'), ('d3', 'x2', 'non'),
                ('a4', 'd4', ''), ('d4', 'd5', 'oui'), ('d4', 'x3', 'non'), ('d5', 'd6', 'oui'), ('d5', 'x4', 'non'), ('d6', 'a5', 'non'), ('d6', 'x5', 'oui'),
                ('a5', 'a6', ''), ('a6', 'a7', ''), ('a7', 'a8', ''), ('a8', 'd7', ''), ('d7', 'c1', 'oui'), ('d7', 'a9', 'non : paiement reçu par l\'équipe'), ('a9', 'a10', ''), ('a10', 'e', ''), ('c1', 'e', ''), ('w1', 'e', '')]:
    d.edge(a, b, l, arrow='open')
d.edge('x1', 'a2', 'retour', dashed=True, arrow='open'); d.edge('x2', 'a2', 'retour', dashed=True, arrow='open'); d.edge('x5', 'a2', 'retour', dashed=True, arrow='open')
save(d)

# =====================================================================================
# 8. Composants
# =====================================================================================
d = Diagram('composants', 'Diagramme de composants – Architecture Laravel', 'Blade → routes → middlewares → contrôleurs → Form Requests / services / policies → Eloquent → base de données ; messagerie et stockage.')
def comp(id, x, y, w, h, t, fill=LAV):
    d.node(id, 'rect', x, y, w, h, t, fill=fill, font=11)
d.node('f_ui', 'frame', 30, 30, 1240, 120, 'Présentation', stroke=NAVY)
comp('browser', 60, 70, 200, 60, 'Navigateur (HTML, CSS, JS)', '#FFFFFF')
comp('blade', 320, 70, 440, 60, 'Vues Blade : layouts, pages (8 pages + légal), composants, admin, mail')
comp('assets', 820, 70, 400, 60, 'public/assets : css (app, admin), js, img (ressources originales)', '#FFFFFF')
d.node('f_http', 'frame', 30, 190, 1240, 120, 'HTTP', stroke=NAVY)
comp('routes', 60, 230, 240, 60, 'routes/web.php (public + admin)')
comp('mw', 360, 230, 520, 60, 'Middlewares : SecurityHeaders, CSRF, throttle:forms, Honeypot, auth, EnsureAdmin')
comp('req', 940, 230, 280, 60, 'Form Requests (validation FR)')
d.node('f_app', 'frame', 30, 350, 1240, 270, 'Application', stroke=NAVY)
comp('ctrl_pub', 60, 390, 300, 70, 'Contrôleurs publics : Home, Dinner, Reservation, Partner, Testimonial, Contact, Newsletter, Legal')
comp('ctrl_adm', 60, 490, 300, 70, 'Contrôleurs Admin : Dashboard, Dinner, Reservation, Partner, Testimonial, ContactMessage, Faq, User, Setting + Auth\\LoginController')
comp('svc', 430, 390, 300, 70, 'Services : ReservationService (transactions, verrou), DinnerService', YEL)
comp('pol', 430, 490, 300, 70, 'Policies & Gates : DinnerPolicy, ReservationPolicy, UserPolicy, manage-settings')
comp('mail', 800, 390, 400, 70, 'Mail : ReservationReceived (mailer configurable : log / SMTP)')
comp('enums', 800, 490, 400, 70, 'Enums : statuts, modes de paiement, rôles, objets de contact', '#FFFFFF')
d.node('f_data', 'frame', 30, 660, 1240, 210, 'Données', stroke=NAVY)
comp('eloq', 60, 700, 520, 70, 'Modèles Eloquent : User, Sector, Dinner, Partner, Reservation, Testimonial, ContactMessage, Faq, NewsletterSubscriber, Setting')
comp('db', 640, 700, 280, 70, 'Base MySQL / MariaDB (InnoDB, clés étrangères)', YEL)
comp('disk', 980, 700, 240, 70, 'Stockage : disque « public » (logos, couvertures)', '#FFFFFF')
comp('mig', 60, 790, 520, 50, 'Migrations, seeders, factories', '#FFFFFF')
for a, b, l in [('browser', 'routes', 'HTTP'), ('routes', 'mw', ''), ('mw', 'ctrl_pub', ''), ('mw', 'ctrl_adm', ''), ('ctrl_pub', 'req', 'valide'), ('ctrl_pub', 'svc', ''), ('ctrl_adm', 'svc', ''), ('ctrl_adm', 'pol', 'autorise'),
                ('ctrl_pub', 'blade', 'rend'), ('ctrl_adm', 'blade', 'rend'), ('blade', 'assets', ''), ('svc', 'eloq', ''), ('ctrl_pub', 'eloq', ''), ('ctrl_adm', 'eloq', ''), ('eloq', 'db', 'SQL'), ('ctrl_pub', 'mail', ''), ('ctrl_adm', 'disk', 'upload'), ('mig', 'db', 'schéma')]:
    d.edge(a, b, l, arrow='open')
save(d)

# =====================================================================================
# 9. Déploiement
# =====================================================================================
d = Diagram('deploiement', 'Diagramme de déploiement', 'Seuls les éléments réellement utilisés figurent ici : pas de passerelle de paiement ni de service tiers autre que les polices Google Fonts de la maquette.')
d.node('client', 'cube', 40, 120, 260, 190, 'Poste client\nNavigateur web (desktop, tablette, smartphone)\nHTML / CSS / JS', fill='#FFFFFF')
d.node('web', 'cube', 420, 120, 300, 190, 'Serveur web\nNginx ou Apache\nHTTPS, racine = public/\nservit public/assets et public/storage', fill=LAV)
d.node('php', 'cube', 840, 60, 380, 330, 'Serveur d\'application\nPHP ≥ 8.2 (PHP-FPM)\nApplication Laravel 12\n  app/ (MVC, services, policies)\n  resources/views (Blade)\n  routes/, config/, vendor/ (Composer)\n.env (secrets hors dépôt)', fill=YEL)
d.node('db', 'cube', 840, 470, 380, 170, 'Serveur de base de données\nMySQL 8 / MariaDB 10.6+\nInnoDB, utf8mb4\nbase « entre_nous »', fill=LAV)
d.node('disk', 'cube', 420, 470, 300, 170, 'Stockage fichiers\nstorage/app/public\nlien symbolique public/storage\n(logos, couvertures)', fill='#FFFFFF')
d.node('smtp', 'cube', 40, 470, 300, 170, 'Serveur SMTP (optionnel)\nMAIL_MAILER=smtp en production\n(par défaut : journal storage/logs)', fill='#FFFFFF', dashed=True)
d.node('fonts', 'cube', 420, 720, 300, 150, 'Google Fonts (CDN externe)\nInter, Playfair Display, Yellowtail\n(polices de la maquette)', fill='#FFFFFF', dashed=True)
d.edge('client', 'web', 'HTTPS', arrow='open')
d.edge('web', 'php', 'FastCGI', arrow='open')
d.edge('php', 'db', 'TCP 3306 (PDO)', arrow='open')
d.edge('php', 'disk', 'fichiers', arrow='open')
d.edge('php', 'smtp', 'SMTP (optionnel)', arrow='open', dashed=True)
d.edge('client', 'fonts', 'CSS externe', arrow='open', dashed=True)
d.edge('web', 'disk', 'sert /storage', arrow='open', dashed=True)
save(d)
