---
branch: "front-design"
progress: "progress-01"
created: "2026-07-16"
status: "done" # in_progress | blocked | done
plan_ref: "plan-01.md"
---

# Progress — progress-01

## Liens
- Plan: `../plans/plan-01.md`

## État actuel
- Ce qui est fait :
  - Initialisation de la branche `.vibe/front-design/` (devInit)
  - Design system généré via skill ui-ux-pro-max (Soft UI Evolution, Playfair Display/Inter, palette rose poudré + lavande)
  - Plan-01 rédigé, amendé avec les arbitrages utilisateur (Q1–Q4), validé (`ready`)
  - Maquette complète implémentée dans `maquette/` : 8 pages HTML + CSS + JS + 11 images SVG placeholder
  - Recette structurelle passée (liens, IDs, slugs, syntaxe JS, équilibre des balises)
- Ce qui reste :
  - Vérification visuelle dans le navigateur par l'utilisateur (responsive 375/768/1024/1440)
  - Remplacement des placeholders (photos réelles, textes définitifs, carte Google Maps) lors de l'intégration WordPress

## Journal
### 2026-07-16
- ✅ Fait : Initialisation progress pour plan-01
- ✅ Fait : Plan validé par l'utilisateur → `status: "ready"` ; démarrage devRun, étapes 1 à 8 (toutes)
- 📝 Note : aucun scénario/playbook `.context/` pertinent (doc d'un autre projet — Immorket)
- 🔧 Changé (étape 1) : `maquette/assets/css/style.css` (design system complet), `maquette/assets/js/main.js`, 11 SVG placeholder dans `maquette/assets/img/`
- 🔧 Changé (étapes 2-3) : `maquette/index.html` — navbar/footer communs, hero + CTA, 4 soins phares, atouts, aperçu galerie, carousel d'avis, bloc localisation
- 🔧 Changé (étape 4) : `maquette/soins.html` — 12 soins en 5 catégories, filtres JS catégorie/durée/budget avec compteur
- 🔧 Changé (étape 5) : `maquette/reservation.html` — stepper 4 étapes (soins → date/créneaux factices → coordonnées → récap/paiement simulé) + écran de confirmation ; pré-sélection via `?soin=slug`
- 🔧 Changé (étape 6) : `maquette/spa.html` (philosophie + 4 installations), `maquette/offres.html` (3 forfaits, sans bons cadeaux), `maquette/galerie.html` (12 photos + lightbox), `maquette/contact.html` (formulaire validé JS + consentement RGPD), `maquette/legal.html` (mentions/CGV/confidentialité/annulation ancrées)
- 🧪 Vérifié (étapes 7-8) :
  - Tous les liens/`src` locaux résolvent vers un fichier existant (0 manquant)
  - Tous les slugs `?soin=` des pages soins/index/offres ont une case correspondante dans le tunnel de réservation
  - Tous les IDs requis par `main.js` présents dans les pages concernées
  - `node --check assets/js/main.js` : syntaxe OK
  - Balises `<div>`/`<section>` équilibrées sur les 8 pages ; meta viewport présent partout
  - Checklist ui-ux-pro-max : icônes SVG (Bootstrap Icons, aucun emoji-icône), cursor-pointer, transitions 200-300 ms, focus visibles, `prefers-reduced-motion`, contrastes texte ≥ 4.5:1, lazy loading images
- ⚠️ Blocage : aucun. Vérification navigateur (rendu visuel responsive) à faire par l'utilisateur : `http://localhost/PROJET-SPA/maquette/`

### 2026-07-16 — correctif bug d'affichage (page contact)
- ⚠️ Bug signalé : cartes de la colonne droite (Coordonnées/Horaires/Suivez-nous) démesurément étirées, chevauchant la carte et le footer
- 🔎 Cause : `height: 100%` sur `.card-lumeo` (style.css) — avec plusieurs cartes empilées dans une colonne flex étirée, chaque carte prenait 100 % de la hauteur de colonne
- 🔧 Changé : retrait de `height: 100%` de `.card-lumeo` ; ajout de la classe utilitaire `h-100` sur les cartes en grille (index ×4, soins ×12, spa ×4, offres ×3 — reservation l'avait déjà)
- 🔧 Changé (au passage) : liens texte bleus au lieu du rose de la charte — surcharge de `--bs-link-color-rgb` / `--bs-link-hover-color-rgb` (Bootstrap 5.3 colore les liens via les variables -rgb)
- 🧪 Vérifié : captures headless Chrome — contact desktop 1440 px OK (plus de chevauchement), soins 1440 px OK (hauteurs égales conservées), contact 500 px OK (pas de débordement, burger visible, liens roses)
- 📝 Note recette : Chrome headless impose une largeur de fenêtre minimale (~484 px) et recadre les captures plus étroites — la vérification 375 px doit se faire dans les DevTools du navigateur (fausse alerte de débordement écartée via page de calibrage)

### 2026-07-16 — amélioration du menu mobile
- ⚠️ Bug signalé : le menu déroulant de langue (Français/English) s'ouvrait hors écran à gauche sur mobile (`left: auto` de Bootstrap sur `.dropdown-menu-end[data-bs-popper]`)
- 🔧 Changé : `style.css` — ajout d'un bloc `@media (max-width: 991.98px)` (sans toucher au CDN Bootstrap) :
  - `.dropdown-menu` passe en `position: static` → le sélecteur de langue s'affiche dans le flux du menu, neutralisant le `left: auto`
  - panneau déplié en carte blanche arrondie + ombre, items espacés avec fond au survol/actif
  - zone d'actions séparée par un filet, sélecteur de langue et bouton Réserver en pleine largeur
- 🧪 Vérifié : capture mobile (menu + dropdown ouverts) → langue entièrement visible, mise en page propre ; capture desktop 1280 px → dropdown aligné sous FR, navbar inchangée (règle cloisonnée < 992 px)
