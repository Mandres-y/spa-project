---
branch: "reservation"
progress: "progress-01"
created: "2026-08-11"
status: "done" # in_progress | blocked | done
plan_ref: "plan-01.md"
---

# Progress — progress-01

## Liens
- Plan: `../plans/plan-01.md`

## État actuel
- Ce qui est fait :
  - Cadre de branche initialisé (`devInit`) : `.vibe/reservation/`
  - Plan d'implémentation rédigé : `plans/plan-01.md` (statut `draft`)
  - Reconnaissance de l'existant : CPT `soin` + champs ACF, logique de tunnel déjà présente dans
    `themes/spa/assets/js/main.js`, classes CSS de la maquette déjà dans le thème
  - Constat documenté : `.context/` documente un autre projet (Immorket), aucune fiche/scénario/
    playbook applicable
  - Arbitrages Q1–Q10 obtenus et intégrés au plan (amends du 2026-08-11)
  - Plan validé et passé en `in_progress`
  - **Étapes 1 à 4 (socle)** : squelette du plugin, activation/désinstallation, CPT
    `spa_reservation` + statuts + colonnes, table des occupations avec garde d'unicité testée
  - Prérequis non prévu au plan : `.gitignore` corrigé pour rendre le plugin versionnable
  - **Étapes 5 à 8 (cœur)** : réglages du planning, moteur de disponibilité, tarification serveur
    et API REST — capacité, calcul des créneaux et anti-falsification vérifiés de bout en bout
  - **Étapes 9 à 17** : tunnel rendu et branché sur l'API, JS migré depuis le thème, gateway,
    emails, tableau de bord, page et liens, catalogue à 12 soins, RGPD, recette au vert
- Ce qui reste :
  - Commits découpés sur `mr/dev`, puis merge sur `main`

## Journal
### 2026-08-11
- ✅ Fait : Initialisation progress pour plan-01
- 🔧 Changé : création de `.vibe/reservation/` (README, plans/, progress/) puis de `plan-01.md`
- 🧪 Vérifié : aucune fiche `.context/features/*` pertinente (11 fiches parcourues via l'index,
  toutes liées au projet Laravel « Immorket ») ; aucun scénario ni playbook applicable ; absence
  de page « Réservation » en base ; ACF en édition gratuite (6.8.7), donc pas de champ répéteur
  disponible pour la configuration du planning
- ⚠️ Problème / blocage : plan initial laissé en `draft` — 8 questions ouvertes.

### 2026-08-11 (amend)
- ✅ Fait : intégration des arbitrages Q1–Q8 dans `plan-01.md` (tableau « Arbitrages validés »)
- 🔧 Changé : scope élargi de deux éléments issus des réponses — **tableau de bord admin** des
  réservations (Q6) et **migration du catalogue** vers les 12 soins de la maquette (Q8) ; plan
  passé de 15 à 17 étapes
- 🧪 Vérifié :
  - ACF gratuit expose bien `relationship` et `post_object` (seuls Repeater, Gallery et Flexible
    Content sont Pro) → une `offre` pourra déclarer les `soin` qu'elle contient en itération 2
  - le bloc `spa/soins-phares` de la page 78 référence `selectedPosts: ["28","24","26"]`, soit
    exactement les 3 soins à supprimer → la migration doit le re-pointer avant suppression
  - les 5 termes `soin_category` existent déjà (`massage`, `visage`, `corps`, `rituels`,
    `piscine-hammam`) → mapper dessus, la maquette utilise `massages` et `acces`
  - entité malgache (Q1) → Stripe et PayPal marchand exclus ; cible itération 2 = mobile money
    ou PSP couvrant la zone
- ⚠️ Problème / blocage : plan maintenu en `draft` — 2 questions restantes, dont **Q9 (capacité
  simultanée)** qui reste bloquante pour le moteur de disponibilité.

### 2026-08-11 (devRun — arrêt sur garde-fou)
- ✅ Fait : contrôle des 9 critères « Pas de code sans plan » de `devRun` → 8 remplis, seul le
  statut `draft` bloque. Arbitrages Q9 (**capacité simultanée = 3**) et Q10 (**purge du champ
  « demandes spécifiques » après 12 mois**) obtenus et intégrés.
- 🔧 Changé : `plan-01.md` — tableau des arbitrages complété (Q9, Q10), valeur par défaut de la
  capacité fixée à l'étape 5, purge planifiée ajoutée à l'étape 16 et au scope, deux points de
  recette ajoutés (saturation à 3, purge du champ de santé), section « Questions / zones floues »
  vidée.
- 🧪 Vérifié : aucun scénario ni playbook `.context/` pertinent (constat déjà établi et reconfirmé)
- ⚠️ Problème / blocage : **aucun code écrit** — `devRun` s'arrête tant que le plan est en
  `draft`. En attente de l'accord explicite pour le passer en `ready`.

### 2026-08-11 (devRun — étapes 1 à 4, socle)
- ✅ Fait : plan validé par l'utilisateur, passé en `in_progress`. Étapes 1, 2, 3 et 4
  implémentées. Scénarios/playbooks `.context/` : **aucun pertinent** (constat reconfirmé).
- 🔧 Changé :
  - **Prérequis non prévu au plan** : `.gitignore` excluait tout `wp-content/plugins/`, donc le
    plugin n'aurait pas été versionnable. La ligne `/wp-content/plugins/` de la section « Core »
    a été retirée et remplacée par `/wp-content/plugins/*` + `!wp-content/plugins/spa-reservation/`,
    sur le modèle déjà utilisé pour le thème. Les autres plugins (ACF, Akismet, hello) restent
    ignorés — vérifié par `git check-ignore`.
  - Créé `spa-reservation.php` (en-tête, constantes, chargement, `init`, helper
    `spa_reservation_get_setting()` qui fusionne avec les valeurs par défaut pour ne pas casser
    quand un réglage est ajouté après installation).
  - Créé `includes/class-installer.php` : activation, désactivation, `maybe_upgrade()` (rattrape
    une montée de version faite sans repasser par l'activation), réglages par défaut aux valeurs
    arbitrées, création de table.
  - Créé `includes/class-reservation-cpt.php` : CPT, 4 statuts métier, 4 colonnes d'admin dont
    une triable.
  - Créé `uninstall.php` : **non destructif par défaut**, purge complète seulement si
    `SPA_RESERVATION_REMOVE_ALL_DATA` est définie.
- 🧪 Vérifié :
  - `php -l` sur les 4 fichiers : aucune erreur
  - activation du plugin : OK, sans notice
  - table `spadb_spa_reservation_slots` créée, 9 colonnes, 5 index dont `uniq_slot_lane` en UNIQUE
  - CPT `spa_reservation` enregistré (`public=false`, `show_ui=true`), 4 statuts présents
  - réglages écrits : capacité 3, 09:00–19:30, pas 30 min, hold 15 min, préavis 2 h, fenêtre
    60 j, report 48 h, purge santé 12 mois ; `db_version` = 1.0.0
  - **test de la contrainte de capacité** : 3 couloirs acceptés sur le même créneau, le 4e
    (doublon de couloir) rejeté par la base, nettoyage à 0 ligne
  - front sans régression : accueil, offres et galerie en HTTP 200, aucune erreur PHP
  - `git check-ignore` : le plugin du projet est suivi, les autres plugins restent ignorés
- ⚠️ **Écarts au plan, assumés et documentés** :
  1. **Schéma de la table.** Le plan prévoyait `capacity_used` + `UNIQUE (reservation_id,
     starts_at)`. Ce modèle est faux dès que la capacité dépasse 1 : deux tenues concurrentes ont
     toutes deux `reservation_id = 0`, la contrainte se déclencherait à tort, et trois
     réservations légitimes sur le même créneau seraient indistinguables d'une collision.
     Remplacé par un modèle à **couloirs** : `UNIQUE (slot_start, lane)` avec `lane` de 0 à
     capacité-1. Pour réserver, on tente les couloirs successivement ; quand tous échouent en
     doublon, le créneau est complet. La garantie est portée par la base, pas par l'applicatif.
     Scope inchangé, risque réduit.
  2. **Nom du CPT** : `spa_reservation` et non `reservation`, trop générique et exposé aux
     collisions avec un autre plugin.
  3. **Capacités** : `capability_type => 'post'` conservé au lieu de capacités dédiées. Des
     capacités propres imposeraient de les attribuer aux rôles à l'activation, avec un risque de
     verrouiller l'accès à l'écran. À reprendre si un rôle « réception » distinct devient
     nécessaire.
- Reste à faire : étapes 5 à 17. Rien n'est commité.

### 2026-08-11 (devRun — étapes 5 à 8, cœur du plugin)
- ✅ Fait : étapes 5 (réglages), 6 (disponibilité), 7 (tarification) et 8 (REST) implémentées.
- 🔧 Changé :
  - `includes/class-settings.php` : écran de réglages sous le menu Réservations, option unique
    `spa_reservation_settings`, 11 champs. La validation **ramène au défaut au lieu de rejeter** :
    une fermeture antérieure à l'ouverture ou une capacité nulle rendrait le tunnel silencieusement
    vide, ce qui serait bien plus difficile à diagnostiquer qu'un message d'erreur.
  - `includes/class-availability.php` : découpage de la journée en cellules de `slot_minutes`,
    occupation multi-cellules dans un même couloir, exclusion des créneaux dépassant la fermeture,
    délai de prévenance, fenêtre de réservation, purge des tenues expirées.
  - `includes/class-pricing.php` : prix et durées relus **exclusivement** depuis le CPT `soin` et
    ACF, avec repli sur `get_post_meta` si ACF est désactivé. Les soins sans durée sont écartés du
    catalogue plutôt que de laisser le client buter à l'étape suivante.
  - `includes/class-rest.php` : 4 routes, nonce dédié sur les écritures, limitation de débit par IP
    (20/heure), et bascule tenue → réservation par simple `UPDATE` — donc **aucune fenêtre pendant
    laquelle le créneau serait libre**.
- 🧪 Vérifié :
  - `php -l` sur les 5 fichiers : aucune erreur
  - 4 routes exposées ; `GET /soins` renvoie les 3 soins avec durée, prix et catégorie
  - **calcul des créneaux** : 30 min → 21 créneaux (09:00→19:00) ; 90 min → 19 (09:00→18:00) ;
    180 min → 16 (09:00→16:30). La fermeture à 19:30 est respectée exactement.
  - **capacité** : 3 tenues acceptées sur le même créneau, la 4e refusée en 409
    `spa_reservation_slot_taken` ; 9 cellules occupées pour 3 couloirs × 90 min, l'occupation
    multi-cellules fonctionne
  - **falsification** : un `POST /booking` annonçant `total: 1` produit une réservation à 95 € —
    la valeur client est ignorée
  - **nonce** : `POST /hold` sans nonce → 403
  - **réglages** : 11 champs déclarés ; horaires incohérents, capacité 0, pas non numérique, purge
    à 999 mois, jour 9 et email invalide sont tous ramenés au défaut
  - front sans régression (accueil, offres : HTTP 200, aucune erreur PHP ni SQL)
- ⚠️ **Bug trouvé et corrigé pendant la recette** : les tenues en collision renvoyaient un corps
  **non parsable**. `WP_DEBUG_DISPLAY` étant actif sur cet environnement, `$wpdb->insert` imprimait
  l'erreur « Duplicata du champ » — pourtant attendue par conception, puisque c'est elle qui
  arbitre les couloirs — en HTML au milieu de la réponse JSON. Le tunnel réel aurait cassé à la
  deuxième réservation simultanée. Corrigé en isolant la boucle dans `claim_lane()`, qui met les
  erreurs SQL en sourdine et **restaure toujours** l'état précédent.
- ⚠️ Écart mineur : `POST /booking` déclenche `do_action( 'spa_reservation_created' )` mais aucun
  email ni paiement n'y est encore branché — c'est l'objet des étapes 11 et 12. La réservation est
  créée en `spa-pending`.
- Reste à faire : étapes 9 à 17. Rien n'est commité.

### 2026-08-11 (devRun — étapes 9 à 11, tunnel utilisable)
- ✅ Fait : étapes 9 (rendu), 10 (migration du JS) et 11 (paiement) implémentées.
- 🔧 Changé :
  - `templates/tunnel.php` : reprise de la structure de `maquette/reservation.html` — mêmes
    identifiants et mêmes classes, donc la feuille du thème s'applique sans modification — mais
    les soins viennent du CPT et l'étape 4 est pilotée par le moyen de paiement.
  - `includes/class-shortcode.php` : shortcode `[spa_reservation]` + bloc `spa-reservation/tunnel`
    (même rendu). Assets déclarés mais chargés **uniquement si le tunnel est réellement rendu**.
  - `assets/js/tunnel.js` : réécriture consommant l'API. Plus de 14 jours générés en dur, plus de
    « un créneau sur trois complet », plus de total calculé depuis le DOM.
  - `assets/js/block.js` : aperçu éditeur en JS natif (`wp.element.createElement`), donc **aucune
    étape de build** ajoutée au projet.
  - `includes/gateways/` : interface + implémentation « Règlement sur place », registre filtrable
    `spa_reservation_gateways`, branchés dans `POST /booking`.
  - `assets/css/fallback.css` : chargée seulement si le thème actif n'est pas `spa`. Elle porte
    notamment le masquage des panneaux, sans lequel un autre thème afficherait les quatre étapes
    empilées.
  - `themes/spa/assets/js/main.js` : bloc tunnel retiré (296 → 131 lignes), remplacé par un
    commentaire renvoyant au plugin. Navbar, sélecteur de langue, année, filtres soins, lightbox,
    validation et formulaire de contact sont intacts.
- 🧪 Vérifié :
  - `php -l` sur les 7 fichiers PHP et `node --check` sur les 3 fichiers JS : aucune erreur
  - page `/reservation/` en HTTP 200, sans erreur PHP ni SQL ; stepper, 4 panneaux, zone de
    créneaux, confirmation et libellé du moyen de paiement présents
  - **les 3 soins sont injectés depuis le CPT** avec leurs identifiants réels (28, 24, 26), leurs
    slugs et leurs prix ACF
  - **aucun prix ni durée dans le DOM** : les cases ne portent que `value="<id>"` et `data-slug`.
    Le montant affiché est du texte rendu serveur, pas une source de calcul.
  - configuration JS correctement localisée (racine REST, nonce, jours d'ouverture, fenêtre)
  - **parcours complet en API** : `hold` sur deux soins → 120 min et 145 € calculés serveur ;
    `booking` → réservation créée, statut `spa-pending`, message du moyen de paiement renvoyé,
    `_spa_payment_method = onsite`, 4 cellules `booked` (120 min / 30)
  - accueil, soins, galerie et réservation en HTTP 200 après le retrait du JS du thème
- ⚠️ Limite connue à ce stade : le parcours a été validé **au niveau de l'API**, pas dans un
  navigateur. La navigation entre étapes, le rendu des boutons de créneau et l'expiration de la
  tenue restent à confirmer visuellement.
- Reste à faire : étapes 12 à 17. Rien n'est commité.

### 2026-08-11 (devRun — étapes 12 à 14)
- ✅ Fait : étapes 12 (emails), 13 (tableau de bord) et 14 (page + liens du thème).
- 🔧 Changé :
  - `includes/class-mailer.php` : confirmation client et notification interne, accrochées sur
    `spa_reservation_created`. Le type HTML est posé **le temps d'un envoi puis retiré** — laisser
    le filtre en place affecterait tous les emails du site et des autres extensions.
  - `includes/class-dashboard.php` : écran « Aujourd'hui » / « À venir », colonne indiquant si le
    report gratuit est encore possible, et signalement visuel des demandes spécifiques.
  - `includes/class-installer.php` : `ensure_page()` à l'activation — réutilise une page existante
    au slug `reservation` au lieu d'en créer une seconde, pour qu'une réactivation ne produise pas
    de doublon ni n'écrase une mise en page.
  - `spa-reservation.php` : helpers `spa_reservation_get_url()`, `spa_reservation_datetime()` et
    `spa_reservation_format_datetime()`.
  - `themes/spa/functions.php` : helper `spa_reservation_link()` qui **retombe sur `/reservation/`
    si le plugin est désactivé** — le thème doit rester affichable seul.
  - Liens migrés dans `header.php`, `template-parts/cards/soins.php`,
    `template-parts/cards/offres.php`, `template-parts/avantages-offres/avantages.php` et
    `blocks/lumeo-soins-phares/render.php`. La carte d'un soin pointe désormais vers **son propre
    slug** au lieu du `?soin=massage-signature` codé en dur pour tous.
- 🧪 Vérifié :
  - `php -l` sur les 10 fichiers touchés
  - emails interceptés via `pre_wp_mail` : client et spa partent, le corps client porte le total,
    la notification signale la demande de santé et contient un lien d'édition fonctionnel
  - page `/reservation/` retrouvée par `ensure_page()` (#144), helpers plugin et thème concordants,
    `?soin=` correctement ajouté
  - **plus aucun `reservation.html` dans le HTML rendu** de l'accueil, des soins, des offres et de
    la réservation ; 4 à 5 liens vers la page réelle par page
  - sous-menu admin dans le bon ordre (Tableau de bord puis Réglages) et écran rendu
- ⚠️ **Deux bugs trouvés et corrigés pendant la recette** :
  1. **Décalage horaire de +2 h sur tous les affichages.** Les créneaux sont stockés en heure
     locale, mais PHP tourne en UTC sous WordPress : `strtotime()` lisait la chaîne comme de l'UTC,
     puis `wp_date()` la décalait une seconde fois vers Europe/Paris. Un rendez-vous de 10:00
     s'affichait à 12:00 dans l'email du client, la colonne d'admin et le tableau de bord. Corrigé
     par un helper unique `spa_reservation_datetime()`, désormais **seul point de conversion**.
  2. `get_edit_post_link()` renvoie `null` quand l'utilisateur courant n'a pas le droit d'éditer —
     ce qui est toujours le cas ici, la réservation étant créée par un visiteur anonyme. La
     notification partait donc avec un lien vide et une dépréciation PHP 8. URL construite
     directement avec `admin_url()`.
- Reste à faire : étapes 15 (migration du catalogue), 16 (RGPD) et 17 (recette). Rien n'est commité.

### 2026-08-11 (devRun — étapes 15 à 17, fin du plan)
- ✅ Fait : étapes 15 (catalogue), 16 (RGPD) et 17 (recette). **Plan-01 terminé.**
- 🔧 Changé :
  - Catalogue porté à **12 soins** aux valeurs de la maquette, catégorisés sur les 5 termes
    existants. Bloc `spa/soins-phares` de la page 78 re-pointé sur `[24, 152, 155, 157]`.
  - `includes/class-privacy.php` : exportateur et effaceur RGPD, plus une purge quotidienne
    (`spa_reservation_purge_health_data`) qui efface le seul champ « demandes spécifiques » au-delà
    de 12 mois. L'effacement **anonymise au lieu de supprimer** : supprimer la réservation
    libérerait un créneau passé et fausserait l'historique.
  - Désinstallation de la tâche planifiée à la désactivation du plugin.
  - `class-pricing.php` : décodage des entités HTML dans les titres et catégories.
- 🧪 Vérifié — recette automatisée, **14 contrôles, tous au vert** :
  12 soins exposés et tous avec durée ; aucune entité HTML ; soin de 240 min limité à 15:30 ;
  tenue puis réservation ; montant recalculé à 45 € alors que le client annonçait 1 € ; heure
  stockée et affichée sans décalage ; 8 cellules occupées ; export RGPD, purge santé et
  anonymisation ; table vidée. Les 5 pages publiques répondent en 200, la 404 en 404, sans erreur
  ni dépréciation. Aucun `var_dump` / `console.log` résiduel.
- ⚠️ **Écart au plan, assumé** : l'étape 15 prévoyait de **supprimer** les soins 24, 26 et 28. Le
  script s'est arrêté de lui-même avant la suppression (garde-fou : les soins phares n'étaient pas
  résolus, trois titres de la maquette existant déjà). En inspectant, **deux des trois portaient
  une image mise en avant** (#26 → 34, #28 → 29) que la suppression aurait perdue, alors que le
  seul défaut relevé en Q8 portait sur `duration` et `price`. Ils ont donc été **alignés sur la
  maquette au lieu d'être supprimés** : même résultat final, sans perte d'image.
- ⚠️ Deux bugs corrigés au passage :
  1. `get_page_by_title()` est déprécié depuis WP 6.2 et faisait sauter les 3 titres déjà présents.
  2. Les titres partaient en JSON avec leurs entités (`Coup d&rsquo;Œil`), et le tunnel les injecte
     via `textContent` : le récapitulatif aurait affiché le code source de l'apostrophe. En HTML
     l'affichage était correct — `esc_html()` ne double-encode pas — donc seul le JSON était touché.
- Reste à faire : rien sur plan-01. **Commits à faire sur `mr/dev`.**

### 2026-08-11 (correctif post-recette — nonce et icône)
- ⚠️ **Bug signalé par l'utilisateur** : « Session expirée, veuillez recharger la page » au moment
  de valider le créneau. Reproduit et corrigé.
  - **Cause** : `rest_cookie_check_errors()` (wp-includes/rest-api.php:1147) fait
    `wp_set_current_user( 0 )` quand une requête REST arrive **sans en-tête `X-WP-Nonce`**, même si
    le cookie de connexion est présent. Le tunnel n'envoyait que son propre `X-Spa-Nonce`. Pour une
    personne **connectée**, le nonce était donc généré pour son compte à l'affichage de la page,
    puis vérifié en contexte anonyme : deux valeurs différentes, d'où le 403.
  - **Pourquoi la recette ne l'avait pas vu** : elle tournait sans cookie de session, donc en
    anonyme des deux côtés — le seul cas où le bug n'apparaît pas.
  - **Correctif** : `restNonce` (`wp_create_nonce( 'wp_rest' )`) exposé dans la configuration JS et
    envoyé en `X-WP-Nonce` sur toutes les requêtes, plus `credentials: 'same-origin'` explicite.
  - **Vérifié** avec un cookie d'authentification réel : sans `X-WP-Nonce` → 403
    `spa_reservation_bad_nonce` (comportement d'avant) ; avec → 200 ; visiteur anonyme → 200,
    aucune régression.
- 🔧 Ajouté : icône de menu sur mesure pour le CPT (`assets/img/menu-icon.svg`, calendrier + fleur),
  servie en data-URI base64. SVG volontairement sans attribut `fill` pour que WordPress la recolore
  selon le thème d'administration ; repli sur `dashicons-calendar-check` si le fichier est absent.

### 2026-08-11 (correctif — cadrage du tunnel et états d'attente)
- ⚠️ **Bug d'affichage signalé (capture)** : la carte de confirmation passait sous la navbar.
  - **Cause** : en écrivant `templates/tunnel.php` j'avais omis le `<header class="page-hero">` de
    `maquette/reservation.html`. C'est lui qui porte le décalage (`padding: 6.5rem 0 3.5rem`)
    compensant la navbar `fixed-top` — toutes les autres pages du thème l'ont. Conséquence
    secondaire : la page de réservation n'avait aucun titre.
  - **Correctif** : `page-hero` rétabli, avec le surtitre, le titre et le chapô de la maquette.
- 🔧 Ajouté : états d'attente réclamés par l'utilisateur.
  - `assets/css/tunnel.css`, **toujours chargée** (contrairement à `fallback.css`) : ces styles
    appartiennent au plugin et ne dépendent d'aucun thème.
  - Voile avec rosace pendant le blocage du créneau et pendant la confirmation, plus un indicateur
    dans le bouton d'envoi ; la fonction `occuper()` mémorise le libellé initial pour le restaurer
    si la requête échoue.
  - Rosace également sur le chargement des créneaux, qui n'affichait qu'un texte.
  - `role="status"` + `aria-live="polite"` sur le voile, et `prefers-reduced-motion` respecté :
    l'animation est coupée sans masquer l'indicateur.
- 🧪 Vérifié : `node --check` et `php -l` au vert, page en 200 avec `page-hero`, voile, rosace,
  `tunnel.css` et `restNonce` présents ; recette complète relancée — **14 contrôles au vert**.

### 2026-08-11 (correctif — renvoi vers l'étape fautive)
- ⚠️ **Signalé par l'utilisateur** : un paramètre invalide devait laisser la personne sur l'étape
  « date & créneau » ou « coordonnées ».
  - **Cause** : les coordonnées ne sont validées côté serveur qu'au `POST /booking`, donc à
    l'étape 4. Un email accepté par le navigateur mais refusé par `is_email()` (`a@b`, par exemple)
    produisait un message affiché sur un écran où le champ fautif n'est même pas visible. Idem pour
    la date et le créneau.
  - **Correctif** : `api()` transporte désormais la charge utile de l'erreur, et
    `etapePourErreur()` la traduit en numéro d'étape — `data.params` pour les `rest_invalid_param`,
    code métier sinon. `renvoyerVers()` réaffiche l'étape concernée, y place le message, et
    réactive `was-validated` sur le formulaire client pour surligner le champ. Un renvoi vers
    l'étape 2 réinitialise la tenue et recharge les créneaux, qui ne sont plus fiables.
  - Les erreurs sans rapport avec un champ (nonce, limitation de débit) laissent la personne sur
    place : la renvoyer en arrière n'aiderait pas.
- 🧪 Vérifié : test du routage **exécuté sur la fonction réellement livrée** (extraite du fichier
  source, pas recopiée) sur 10 charges utiles issues des réponses réelles de l'API —
  toutes conformes. Page en 200, recette complète toujours au vert.

### 2026-08-11 (refonte de la gestion en back-office)
- ⚠️ **Bug de fond découvert en préparant l'écran** : les lignes d'occupation **survivaient à la
  suppression d'une réservation**. Le symptôme était trompeur — le créneau restait affiché
  disponible tant qu'un autre couloir était libre — mais une place était consommée définitivement.
  Après trois suppressions sur le même créneau, il serait devenu complet à vie sans qu'aucune
  réservation n'existe.
- 🔧 Changé :
  - `class-availability.php` : `release_reservation()` et `reacquire_reservation()`.
  - `class-admin.php` (nouveau) : fiche de lecture (créneau, client avec liens `mailto:`/`tel:`,
    soins détaillés, total, demandes de santé signalées), boutons Confirmer / Annuler / Non
    présentée, mêmes actions en ligne et en actions groupées, le tout sous nonce et
    `current_user_can( 'edit_post' )`.
  - Écran d'édition nettoyé : plus de boîte « champs personnalisés » (elle n'affichait rien, les
    métadonnées étant préfixées par `_`), plus d'aperçu public ni de modification rapide.
  - **« Ajouter » masqué** : une réservation saisie à la main n'occuperait aucun créneau et
    fausserait la disponibilité.
  - Cycle de vie branché **hors du garde `is_admin()`** : libérer un créneau relève de l'intégrité
    des données, une suppression par WP-CLI ou par une tâche planifiée doit produire le même effet.
- Règles retenues :
  - **Annulation** → libère le créneau, la réservation reste consultable.
  - **Non présentée** → ne libère pas : le créneau a bien été consommé, le libérer fausserait
    l'historique.
  - **Corbeille** → libère. **Restauration** → tente de reprendre le créneau ; s'il a été repris
    entre-temps, la réservation revient en « Annulée » avec un message, plutôt que de créer un
    doublon silencieux sur le planning.
- 🧪 Vérifié : **10 contrôles** sur le cycle de vie (annulation, non-présentée, corbeille,
  restauration, restauration sur créneau saturé, absence de ligne orpheline) — tous au vert.
  Rendu de la fiche et des actions contrôlé sur une réservation réelle. Recette complète relancée :
  14 contrôles au vert, page en 200.
- Note de méthode : mon premier script de test s'est piégé sur le bug de nonce corrigé plus haut —
  il créait le nonce après `wp_set_current_user( 1 )` sans envoyer de cookie. Bonne illustration du
  fait que le correctif traite un cas réel.
