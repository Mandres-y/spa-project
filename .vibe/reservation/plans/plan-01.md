---
branch: "reservation"
plan: "plan-01"
created: "2026-08-11"
status: "done" # draft | ready (=validé, prêt pour devRun) | in_progress | done
source_of_truth: ".vibe/reservation/README.md"
---

# Plan d'implémentation — plan-01

## Pourquoi ce plan ?
Première itération de la branche : construire le plugin de réservation en ligne, jusqu'ici
seulement maquetté en statique (`maquette/reservation.html` + logique factice dans le `main.js`
du thème). Aucune donnée de réservation n'est persistée aujourd'hui.

_Amendé le 2026-08-11 : intégration des arbitrages Q1–Q8._

## Travail à faire (work brief)
Créer un plugin WordPress `spa-reservation` qui rend le tunnel de réservation en 4 étapes de
`maquette/reservation.html` (soins → date & créneau → coordonnées → paiement), alimenté par le
CPT `soin` du thème et ses champs ACF (`duration`, `price`, `short_description`).

Inclus : persistance des réservations, moteur de disponibilité côté serveur, endpoints REST,
recalcul serveur des montants, tableau de bord admin, emails de confirmation, interface `Gateway`
de paiement avec une implémentation « paiement sur place », et migration du catalogue de soins.

Hors scope de cette itération : intégration d'un prestataire de paiement réel, réservation des
forfaits (CPT `offre`), bilinguisme FR/EN, gestion par praticien.

Contraintes : **planning global unique** (pas de gestion par praticien) et **paiement intégral à
la réservation** (cahier des charges). Le plugin ne doit pas dépendre du thème pour fonctionner
(shortcode), même s'il en réutilise les styles quand il est présent.

## Objectif
Disposer d'un tunnel de réservation fonctionnel de bout en bout sur des données réelles :
un visiteur choisit des soins existants, voit des créneaux calculés depuis un planning
paramétrable, saisit ses coordonnées, valide, et la réservation est persistée, visible en admin et
confirmée par email — le règlement en ligne restant branchable ultérieurement sans retoucher le
tunnel.

## Contexte & règles projet
**Process de développement** : @.ai-commands/dev.md (source de vérité)
- Contexte de branche : `.vibe/reservation/README.md`
- Architecture / décisions : **aucune** — `.vibe/reservation/architecture.md` n'existe pas
  (`/devArchitect` n'a pas été utilisé sur cette branche).
- Features concernées : **aucune fiche pertinente**. Index parcouru : `@.context/README.md`.
  Les 11 fiches de `.context/features/` (`admin_properties_validation.md`,
  `property_map_geometry.md`, `auth_api_sanctum.md`, `profiles_seller_customer.md`…) documentent
  intégralement un autre projet — « Immorket », plateforme immobilière Laravel. Aucune ne
  concerne ce site WordPress. Même constat que `.vibe/front-design/plans/plan-01.md`.
- Scénarios E2E : **aucun pertinent** — `@.context/scenarios/README.md` ne contient que
  `scenario_publication_propriete.md` et `scenario_gestion_image_propriete.md`.
- Playbooks : **aucun pertinent** — `@.context/meta/playbooks/README.md` ne contient que
  `playbook_validation_propriete.md`.
- Cahier des charges : `cahier-des-charges-site-spa.md` (racine, branche `main`), sections 2.3
  (Réservation), 3 (fonctionnalités transverses) et 4 (points à valider).
- Maquette de référence : `maquette/reservation.html` (tunnel) et `maquette/soins.html`
  (catalogue et catégories).

## Arbitrages validés (2026-08-11)
| # | Sujet | Décision |
|---|---|---|
| Q1 | Entité qui encaisse | **Madagascar** uniquement pour l'instant |
| Q2 | Horaires | **7j/7, 9h00 – 19h30** (comme la maquette) |
| Q3 | Granularité | **Pas fixe de 30 min** |
| Q4 | Forfaits | **Soins seulement** cette itération (mécanisme des offres préparé, voir ci-dessous) |
| Q5 | Annulation | **Report gratuit jusqu'à 48 h** avant le rendez-vous |
| Q6 | Conservation | **Indéfinie**, avec un **tableau de bord admin** des réservations |
| Q7 | Emails | SMTP configuré **plus tard** ; recette locale par interception |
| Q8 | Catalogue | **Supprimer les 3 soins actuels**, créer les **12 de la maquette** |
| Q9 | Capacité simultanée | **3** soins en parallèle (réglable sans toucher au code) |
| Q10 | Données de santé | Réservation conservée indéfiniment, mais le champ « demandes spécifiques » **effacé après 12 mois** |

**Conséquence de Q1 :** une entité malgache exclut Stripe et PayPal marchand, qui ne couvrent pas
Madagascar pour l'encaissement. La cible réaliste en itération 2 est le **mobile money** (Mvola,
Orange Money, Airtel Money) ou un PSP couvrant la zone. C'est précisément ce que l'interface
`Gateway` permet de repousser sans bloquer cette itération.

**Conséquence de Q2 + Q3 :** 21 heures de départ possibles par jour (9h00 → 19h00 par pas de
30 min), le dernier départ dépendant de la durée demandée — 19h00 pour un soin de 30 min, mais
15h30 pour l'« Accès Piscine & Hammam » de 240 min.

**Réponse à Q4 (« comment on fait pour les offres ? ») :** ACF gratuit fournit les champs
**Relationship** et **Post Object** (vérifié : seuls Repeater, Gallery et Flexible Content sont
Pro). Une `offre` pourra donc déclarer les `soin` qu'elle contient : la durée devient la somme des
soins liés, le prix reste `promo_price` en surcharge. Rien à faire cette itération, mais deux
précautions à prendre dès maintenant pour ne pas se fermer la porte : le moteur de disponibilité
raisonne sur une **durée totale**, pas sur « un soin = un créneau », et l'endpoint de réservation
accepte une **liste d'items** plutôt qu'un soin unique. En attendant, le bouton « Réserver ce
forfait » continue de pointer vers la page réservation avec `?soin=<slug>` — la pré-sélection
existe déjà dans `main.js`.

**Conséquence de Q6 :** conservation indéfinie des réservations, mais voir la question restante
sur le champ « demandes spécifiques » (données de santé) en fin de plan.

## Existant similaire / options (legacy vs amélioration)
- Docs consultées : `@.context/README.md`, `@.context/scenarios/README.md`,
  `@.context/meta/playbooks/README.md` — aucune applicable (projet différent), constat reporté
  ci-dessus.
- Existant repéré (points d'entrée code) :
  - `wp-content/themes/spa/inc/post-types/soins.php` — patron d'enregistrement de CPT du projet
    (labels FR, `show_in_rest`, `has_archive`) ; le CPT `reservation` doit le suivre.
  - `wp-content/themes/spa/inc/theme-options.php` — patron de page de réglages via Settings API
    (`register_setting` + `add_settings_field` + `sanitize_callback`) ; à reprendre pour la
    configuration du planning.
  - `wp-content/themes/spa/assets/js/main.js` — **contient déjà toute la logique du tunnel**
    (navigation d'étapes, validation, récap, pré-sélection via `?soin=`, génération factice de
    14 jours et 7 horaires avec « un créneau sur trois complet »). Base à déplacer et brancher.
  - `wp-content/themes/spa/blocks/gallery/` — patron bloc à rendu serveur (`block.json` +
    `render.php` + `save() → null`).
  - `wp-content/themes/spa/assets/css/style.css` — `.stepper`, `.resa-panel`, `.creneau-btn`,
    `.soin-choice`, `.card-lumeo`, `.btn-lumeo` existent déjà : **aucun CSS à réécrire** si le
    thème est actif.
- Option A (alignement legacy) : tout mettre dans le thème, comme les CPT `soin` et `offre` et la
  page d'options actuels. Plus rapide, mais les réservations payées disparaîtraient de l'admin à
  tout changement de thème — dette inacceptable sur une donnée transactionnelle.
- Option B (amélioration) : plugin autonome. Les données métier survivent au thème ; coût = un
  point de couplage à gérer (styles et JS aujourd'hui dans le thème).
- **Décision : créer (option B)** — arbitrage explicite de l'utilisateur. Le couplage aux styles
  du thème est assumé et documenté (§ Approche).

## Invariants / pièges (depuis les features)
Aucune fiche `.context/` applicable ; invariants repris du cahier des charges, de la maquette et
de l'état vérifié du site :

- **Ne jamais faire confiance au client sur les montants.** La maquette porte `data-prix="95"` et
  `data-duree="60"` dans le DOM. Le serveur ne doit accepter que des **IDs de soin** et
  recalculer prix et durée depuis le CPT + ACF.
- **Planning global unique** : pas de ressource « praticien ». La contention se joue sur une
  capacité simultanée globale.
- **La durée conditionne l'occupation** : le « Rituel Lumeo Suprême » (150 min) et l'« Accès
  Piscine & Hammam » (240 min) bloquent bien plus qu'une réflexologie de 30 min. Un modèle
  « un créneau = un rendez-vous » est faux.
- **Double réservation** : un `SELECT` puis `INSERT` ne suffit pas — contrainte d'unicité en base
  et réservation temporaire pendant l'étape de paiement.
- **ACF est en version gratuite (6.8.7 vérifié)** : ni Repeater ni Gallery. La configuration
  multi-lignes (horaires par jour, fermetures) ne peut pas passer par ACF — Settings API + option
  sérialisée. En revanche Relationship et Post Object sont disponibles (utile pour les offres).
- **Supprimer les 3 soins actuels casse l'accueil** : le bloc `spa/soins-phares` de la page 78
  référence exactement `selectedPosts: ["28","24","26"]`. La migration doit le re-pointer sur les
  nouveaux IDs, sinon la section « Soins phares » se vide.
- **Les 5 termes de `soin_category` existent déjà** (`massage`, `visage`, `corps`, `rituels`,
  `piscine-hammam`). Réutiliser ces slugs — la maquette utilise `massages` et `acces`, ne pas
  créer de doublons.
- **Aucune page « Réservation » n'existe** (pages en base : `acceuil` #78, `le-spa` #104,
  `offres` #58, `galerie` #121). Toute la maquette pointe vers `reservation.html`, y compris le
  bouton « Réserver » de la navbar et les cartes soins/offres.
- **`wp_mail` n'envoie rien sur WAMP par défaut** : recette par interception tant que le SMTP
  n'est pas configuré (Q7).
- **Données de santé** : le champ « demandes spécifiques » invite explicitement à saisir allergies
  et grossesse. Voir la question restante sur sa conservation.

## Scope
### Inclus ✅
- Plugin `wp-content/plugins/spa-reservation/` autonome (activation, désactivation, désinstallation).
- CPT `reservation` avec statuts métier et colonnes d'admin.
- Table custom des occupations de créneaux, avec index d'unicité.
- Page de réglages : horaires (défaut 7j/7 9h00–19h30), pas de 30 min, capacité simultanée,
  durée de tenue d'un créneau, délai minimum de réservation, fenêtre de réservation.
- Moteur de disponibilité tenant compte de la durée cumulée des soins choisis.
- Endpoints REST : soins, créneaux d'une date, tenue temporaire, création de réservation.
- Recalcul serveur systématique du montant et de la durée.
- Rendu du tunnel : shortcode `[spa_reservation]` + bloc Gutenberg qui l'enveloppe.
- Déplacement de la logique du tunnel depuis `main.js` du thème vers le plugin, branchée sur REST.
- Interface `Gateway` + implémentation `OnSite` (paiement sur place / virement).
- **Tableau de bord admin** : réservations du jour et à venir, avec accès rapide au détail.
- Règle d'annulation/report : gratuit jusqu'à 48 h avant (affichée et contrôlée côté serveur).
- Purge planifiée du champ « demandes spécifiques » au-delà de 12 mois (données de santé), sans
  toucher au reste de la réservation.
- Emails de confirmation client et notification spa.
- **Migration du catalogue** : suppression des 3 soins actuels, création des 12 de la maquette
  avec catégories et champs ACF, et re-pointage du bloc `spa/soins-phares` de l'accueil.

### Hors scope ❌
- Intégration d'un prestataire de paiement réel (mobile money / PSP couvrant Madagascar).
- Réservation des forfaits (CPT `offre`) — mécanisme préparé, pas implémenté.
- Bons cadeaux / cartes cadeaux.
- Bilinguisme FR/EN du tunnel.
- Gestion par praticien ou par cabine nommée.
- Emails de rappel avant rendez-vous (nécessite un cron système fiable — itération suivante).
- Annulation en autonomie par le client depuis le site (la règle 48 h est contrôlée, l'action
  reste manuelle côté spa).

## Approche proposée
Plugin autonome en PHP, classes préfixées `Spa_Reservation_`, chargées par un bootstrap unique.
Pas de framework ni d'autoloader Composer : le thème n'en utilise pas, et l'ajout créerait une
étape de build pour un gain nul à cette taille.

**Stockage — modèle hybride assumé :**
- CPT `reservation` pour l'enregistrement métier : liste filtrable, recherche, métaboxes et
  révisions gratuites. Volume attendu très largement dans les capacités de `wp_posts`.
- Table `{$wpdb->prefix}spa_reservation_slots` pour l'occupation : c'est là qu'il faut un index
  unique et des requêtes par plage de dates. `postmeta` est structurellement mauvais pour ça.

**Disponibilité :** le serveur génère les départs possibles d'une date (pas de 30 min entre 9h00
et 19h30), écarte ceux qui dépasseraient la fermeture une fois la durée totale ajoutée, puis
soustrait les occupations existantes. Le client n'envoie que `[ids de soins] + date` et reçoit une
liste de créneaux réellement réservables.

**Concurrence :** une tenue temporaire (`hold`) est posée à l'entrée de l'étape 3, avec
expiration. La création définitive s'appuie sur un `INSERT` protégé par l'index unique : la
collision est capturée et traduite en « créneau plus disponible ».

**Paiement :** interface `Spa_Reservation_Gateway` (`get_id`, `get_label`, `process`,
`is_available`). L'implémentation `OnSite` marque la réservation `spa-pending` et réserve le
créneau. Un prestataire réel s'ajoutera comme seconde implémentation via le filtre
`spa_reservation_gateways`, sans toucher au tunnel ni aux endpoints.

**Couplage au thème :** réutilisation des classes CSS du thème, avec une feuille de secours
minimale chargée seulement si le thème `spa` n'est pas actif. Le JS du tunnel, lui, **quitte
définitivement le thème** pour éviter d'avoir la moitié de la logique de chaque côté.

**Risques principaux :** le moteur de disponibilité est la pièce délicate ; la migration du
catalogue touche du contenu déjà référencé par l'accueil ; et l'extraction du JS modifie un
fichier partagé avec d'autres écrans (filtres soins, lightbox) — n'extraire que le bloc `#resa`.

## Étapes détaillées (exécutables)

1. **Squelette du plugin.** `wp-content/plugins/spa-reservation/spa-reservation.php` : en-tête,
   constantes `SPA_RESERVATION_VERSION` / `_PATH` / `_URL`, garde `ABSPATH`, chargement des
   includes. Vérifier : le plugin apparaît dans _Extensions_ et s'active sans erreur.

2. **Activation / désinstallation.** `register_activation_hook` : création de la table, options
   par défaut, création de la page, `flush_rewrite_rules`. `uninstall.php` : suppression des
   options et de la table **uniquement** si une constante d'opt-in est définie — ne jamais
   détruire des réservations par accident.

3. **CPT `reservation`.** `includes/class-reservation-cpt.php`, sur le patron de
   `themes/spa/inc/post-types/soins.php` : `public => false`, `show_ui => true`, supports `title`
   + `custom-fields`. Statuts via `register_post_status` : `spa-pending`, `spa-confirmed`,
   `spa-cancelled`, `spa-noshow`. Colonnes d'admin : date/créneau, client, soins, montant, statut.

4. **Table des occupations.** `includes/class-installer.php`, via `dbDelta` :
   `id`, `reservation_id`, `starts_at` (DATETIME), `ends_at` (DATETIME), `capacity_used`,
   `status` (`hold` | `booked`), `hold_token`, `expires_at`, `created_at`.
   Index : `KEY range (starts_at, ends_at)` et `UNIQUE KEY uniq_slot (reservation_id, starts_at)`.

5. **Réglages.** `includes/class-settings.php` sur le patron de
   `themes/spa/inc/theme-options.php`. Valeurs par défaut issues des arbitrages :
   ouverture 7j/7 **09:00 → 19:30**, pas **30 min**, capacité simultanée **3**, tenue d'un `hold`
   **15 min**, délai minimum avant réservation **2 h**, fenêtre de réservation **60 jours**,
   délai de report gratuit **48 h**, purge du champ de santé **12 mois**, email de notification
   du spa.

6. **Moteur de disponibilité.** `includes/class-availability.php` :
   - `get_total_duration( array $soin_ids ) : int` — somme des ACF `duration` depuis le CPT.
   - `get_slots( string $date, int $duration ) : array` — départs par pas de 30 min, écarte ceux
     dépassant 19h30 une fois la durée ajoutée, applique le délai minimum de 2 h, puis soustrait
     les occupations `booked` et les `hold` non expirés par comparaison de plages.
   - `is_available( DateTimeImmutable $start, int $duration ) : bool` — contrôle final à l'écriture.

7. **Calcul serveur des montants.** `includes/class-pricing.php` : `get_quote( array $soin_ids )`
   renvoie lignes, total et durée, **exclusivement** depuis le CPT `soin` et les champs ACF.
   Rejeter tout ID absent, non publié ou d'un autre type de contenu.

8. **API REST.** `includes/class-rest.php`, namespace `spa-reservation/v1` :
   - `GET /soins` — liste publiée (id, titre, durée, prix, description courte, catégorie).
   - `GET /slots?date=&soins[]=` — créneaux réservables.
   - `POST /hold` — pose une tenue temporaire, renvoie un jeton et son expiration.
   - `POST /booking` — valide le jeton, revalide la disponibilité, recalcule le montant, écrit le
     CPT + la ligne `booked`, déclenche les emails.
   Accès public mais nonce REST, `args` avec `sanitize_callback` + `validate_callback`, et
   limitation de débit par IP sur `/hold` et `/booking`.

9. **Rendu du tunnel.** `templates/tunnel.php` reprenant le markup de `maquette/reservation.html`
   (stepper, quatre `.resa-panel`, récap, confirmation), soins injectés depuis le CPT au lieu des
   douze `<label>` codés en dur. Exposition via `[spa_reservation]`
   (`includes/class-shortcode.php`) et un bloc `spa-reservation/tunnel` qui l'appelle.

10. **Migration du JS.** Extraire le bloc `/* Tunnel de réservation */` de
    `themes/spa/assets/js/main.js` (de `var resa = document.getElementById('resa')` à la fin du
    bloc) vers `assets/js/tunnel.js` du plugin, réécrit pour consommer REST : plus de génération
    de 14 jours en dur, plus de « un créneau sur trois complet », plus de total calculé depuis
    `data-prix`. Conserver la pré-sélection `?soin=<slug>`. Laisser intacts navbar, filtres soins,
    lightbox et validation générique dans le thème.

11. **Paiement.** `includes/gateways/interface-gateway.php` +
    `includes/gateways/class-gateway-onsite.php`, registre filtrable `spa_reservation_gateways`.

12. **Emails.** `includes/class-mailer.php` : confirmation client (récapitulatif, date, montant,
    règle de report 48 h) et notification au spa, en HTML via `wp_mail`. Sujets et destinataire
    pilotés par les réglages.

13. **Tableau de bord admin.** `includes/class-dashboard.php` : écran « Réservations » listant le
    jour même et les prochains jours (date, créneau, client, soins, montant, statut), avec filtres
    par statut et lien vers le détail. Signaler visuellement les réservations dont le report
    gratuit est encore possible (> 48 h).

14. **Page « Réservation ».** Créée à l'activation si absente (slug `reservation`) avec le bloc,
    ID stocké en option. Helper `spa_reservation_get_url()` pour remplacer les `reservation.html`
    en dur du thème (`header.php`, `template-parts/cards/soins.php`,
    `template-parts/cards/offres.php`, `template-parts/avantages-offres/avantages.php`).

15. **Migration du catalogue de soins** (script ponctuel, sauvegarde préalable) :
    - créer les 12 soins de `maquette/reservation.html` avec `duration`, `price` et
      `short_description` (repris de `maquette/soins.html`) ;
    - affecter les catégories sur les termes **existants** : `massage` (Signature, Deep Tissue,
      Duo Complicité, Réflexologie), `visage` (Éclat, Hydra-Lumière, Anti-Âge), `corps` (Gommage,
      Enveloppement), `rituels` (Évasion Polynésienne, Lumeo Suprême), `piscine-hammam` (Accès) ;
    - **re-pointer le bloc `spa/soins-phares` de la page 78** sur 4 des nouveaux IDs avant de
      supprimer les anciens ;
    - supprimer les soins 24, 26 et 28.

16. **RGPD.** Brancher `wp_privacy_personal_data_exporters` et
    `wp_privacy_personal_data_erasers` sur le CPT `reservation` — la conservation indéfinie
    retenue ne dispense pas de l'export et de l'effacement sur demande. Ajouter une tâche
    planifiée quotidienne (`spa_reservation_purge_health_data`) qui **vide le seul champ
    « demandes spécifiques » des réservations de plus de 12 mois**, en laissant la réservation
    intacte. Délai configurable dans les réglages.

17. **Vérifications** (voir § Tests).

## Fichiers impactés (prévisionnel)

Créés :
- `wp-content/plugins/spa-reservation/spa-reservation.php`
- `wp-content/plugins/spa-reservation/uninstall.php`
- `wp-content/plugins/spa-reservation/includes/class-installer.php`
- `wp-content/plugins/spa-reservation/includes/class-reservation-cpt.php`
- `wp-content/plugins/spa-reservation/includes/class-settings.php`
- `wp-content/plugins/spa-reservation/includes/class-availability.php`
- `wp-content/plugins/spa-reservation/includes/class-pricing.php`
- `wp-content/plugins/spa-reservation/includes/class-rest.php`
- `wp-content/plugins/spa-reservation/includes/class-shortcode.php`
- `wp-content/plugins/spa-reservation/includes/class-mailer.php`
- `wp-content/plugins/spa-reservation/includes/class-dashboard.php`
- `wp-content/plugins/spa-reservation/includes/class-privacy.php`
- `wp-content/plugins/spa-reservation/includes/gateways/interface-gateway.php`
- `wp-content/plugins/spa-reservation/includes/gateways/class-gateway-onsite.php`
- `wp-content/plugins/spa-reservation/templates/tunnel.php`
- `wp-content/plugins/spa-reservation/assets/js/tunnel.js`
- `wp-content/plugins/spa-reservation/assets/css/fallback.css`
- `wp-content/plugins/spa-reservation/readme.txt`

Modifiés :
- `wp-content/themes/spa/assets/js/main.js` — retrait du bloc tunnel (étape 10)
- `wp-content/themes/spa/header.php` — bouton « Réserver » vers la vraie page
- `wp-content/themes/spa/template-parts/cards/soins.php` — lien « Réserver ce soin »
- `wp-content/themes/spa/template-parts/cards/offres.php` — lien « Réserver ce forfait »
- `wp-content/themes/spa/template-parts/avantages-offres/avantages.php` — CTA final

Contenu modifié (base, hors git) :
- CPT `soin` : suppression de 24/26/28, création de 12 entrées
- Page 78 : attribut `selectedPosts` du bloc `spa/soins-phares`

## Base de données / migrations (si applicable)
- **Impact DB : OUI.**
- Création de `{$wpdb->prefix}spa_reservation_slots` via `dbDelta` à l'activation, versionnée par
  `spa_reservation_db_version` pour permettre les migrations futures.
- Création d'entrées `wp_posts` / `wp_postmeta` (CPT `reservation`) et de statuts personnalisés
  (pas de modification de schéma).
- Options ajoutées : `spa_reservation_settings`, `spa_reservation_db_version`,
  `spa_reservation_page_id`.
- **Migration de contenu destructive** (étape 15) : suppression de 3 `soin` et de leurs métadonnées
  ACF. Sauvegarde préalable obligatoire dans le scratchpad, comme pour la migration galerie.
- Aucune modification des tables cœur.
- Désinstallation non destructive par défaut (voir étape 2).

## Publication / Déploiement
- Activer le plugin dans _Extensions_ (crée la table, les options et la page, puis
  `flush_rewrite_rules`).
- Renseigner la **capacité simultanée** avant toute recette (sans elle, aucune contention).
- Aller dans _Réglages → Permaliens_ et enregistrer, pour que les routes REST répondent.
- SMTP à configurer par l'utilisateur en fin de parcours (Q7) ; d'ici là, recette par interception.
- Aucune étape de build : le bloc du tunnel n'utilise pas JSX (rendu serveur + JS vanilla), donc
  pas de passage par `wp-scripts`.

## Tests & vérifications
- Commandes (copier/coller, depuis `c:/wamp64/www/spa-projectdev`) :
  - `php -l wp-content/plugins/spa-reservation/spa-reservation.php` (et chaque fichier modifié)
  - `php -r 'define("WP_USE_THEMES",false); require "wp-load.php"; global $wpdb; var_dump($wpdb->get_var("SHOW TABLES LIKE \"{$wpdb->prefix}spa_reservation_slots\""));'`
  - `php -r 'define("WP_USE_THEMES",false); require "wp-load.php"; var_dump(count(get_posts(["post_type"=>"soin","numberposts"=>-1])));'`
  - `curl -s "http://spa.local/wp-json/spa-reservation/v1/soins" | head -c 400`
  - `curl -s "http://spa.local/wp-json/spa-reservation/v1/slots?date=2026-08-20&soins[]=<id>" | head -c 400`
  - `curl -s -o /dev/null -w "%{http_code}\n" "http://spa.local/reservation/"`
  - Interception email (tant que le SMTP n'est pas configuré) : filtre `wp_mail` temporaire
    écrivant le message dans un fichier du scratchpad, puis lecture de ce fichier.
- Recette manuelle :
  - [ ] Syntaxe PHP valide (`php -l`) sur tous les fichiers créés/modifiés
  - [ ] Activation/désactivation du plugin sans erreur ni notice
  - [ ] Table créée à l'activation, option de version posée
  - [ ] Page « Réservation » créée et rendant le tunnel
  - [ ] Le catalogue compte bien 12 soins, catégorisés sur les termes existants
  - [ ] **La section « Soins phares » de l'accueil affiche toujours 4 soins** après migration
  - [ ] Étape 1 : les soins affichés proviennent du CPT
  - [ ] Étape 2 : départs par pas de 30 min entre 9h00 et 19h30 ; un « Accès Piscine & Hammam »
        (240 min) ne propose plus rien après 15h30
  - [ ] Le délai minimum de 2 h masque les créneaux trop proches
  - [ ] Étape 3 : la validation HTML5 bloque un email invalide
  - [ ] Étape 4 : le total affiché correspond au recalcul serveur
  - [ ] **Test de falsification** : rejouer `POST /booking` avec un montant modifié → le serveur
        ignore la valeur client
  - [ ] **Test de double réservation** : deux `POST /booking` concurrents sur le même créneau →
        un seul passe, l'autre reçoit une erreur explicite
  - [ ] Un `hold` expiré libère bien le créneau
  - [ ] La réservation apparaît dans le tableau de bord avec le bon statut
  - [ ] L'email de confirmation est bien produit (interception)
  - [ ] Avec 3 réservations sur le même créneau, le 4e client voit le créneau complet
  - [ ] La purge des données de santé vide bien le seul champ « demandes spécifiques » d'une
        réservation antérieure à 12 mois, sans altérer le reste
  - [ ] Aucun `var_dump` / `error_log` de debug résiduel
  - [ ] Le tunnel reste fonctionnel avec un autre thème actif (shortcode, styles dégradés)

## Stratégie de rollback
- Le plugin est isolé : le désactiver retire le tunnel, les endpoints, le CPT et le tableau de
  bord sans toucher au thème ni aux contenus. La page « Réservation » reste, vide.
- Les modifications du thème (étape 10 et liens) sont dans des commits séparés, réversibles par
  `git revert <sha>` sans défaire le plugin.
- La table n'est pas supprimée à la désactivation : aucune perte de réservation.
- **Migration du catalogue** : sauvegarde JSON des 3 soins et du `post_content` de la page 78 dans
  le scratchpad avant exécution, avec un script de restauration.
- Travail sur la branche `mr/dev` avec commits découpés poussés un par un — retour arrière commit
  par commit avant le merge sur `main`.

## Définition of Done
(Appliquer la checklist complète de @.ai-commands/dev.md section "Valider")
- [ ] Comportement conforme à l'objectif (tunnel complet sur données réelles)
- [ ] Syntaxe PHP valide (`php -l`) sur tous les fichiers créés/modifiés
- [ ] Endpoints REST fonctionnels et protégés (nonce, validation, limitation de débit)
- [ ] Montant et durée recalculés serveur — test de falsification passé
- [ ] Test de double réservation passé
- [ ] Catalogue migré à 12 soins, accueil intact
- [ ] Tableau de bord admin opérationnel
- [ ] Pas de `var_dump` / `print_r` résiduels
- [ ] Aucun `reservation.html` en dur restant dans le thème
- [ ] Plan et progress à jour, commits découpés et poussés sur `mr/dev`

## Questions / zones floues
**Aucune.** Les dix arbitrages (Q1–Q10) sont tranchés et reportés dans le tableau « Arbitrages
validés ». Le plan est exécutable en l'état.

Points à surveiller pendant l'exécution, sans blocage :
- Le prestataire de paiement reste à choisir pour l'itération 2 (contrainte Madagascar), mais
  l'interface `Gateway` isole cette décision.
- Le SMTP sera configuré en fin de parcours : la recette des emails passe d'ici là par
  interception via un filtre `wp_mail` temporaire.
