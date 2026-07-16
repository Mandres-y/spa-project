---
branch: "front-design"
plan: "plan-01"
created: "2026-07-16"
status: "ready" # draft | ready (=validé, prêt pour devRun) | in_progress | done
source_of_truth: ".vibe/front-design/README.md"
---

# Plan d'implémentation — plan-01

## Pourquoi ce plan ?
Première itération de la branche : produire la maquette front statique du site spa à partir du cahier des charges, avant toute intégration WordPress.

## Travail à faire (work brief)
Avec HTML, CSS, Bootstrap et JS, réaliser le design front du site spa d'hôtel/resort selon `cahier-des-charges-site-spa.md`.
Utiliser le skill `ui-ux-pro-max` (design system généré : style "Soft UI Evolution", pattern hero-centric + social proof, typographie Playfair Display / Inter).
Front statique uniquement : pas de WordPress, pas de paiement réel, pas de backend — les étapes réservation/paiement sont maquettées côté UI.

## Objectif
Livrer un ensemble de pages HTML statiques responsives (Bootstrap 5 + CSS custom + JS vanilla) couvrant toute l'arborescence du cahier des charges (accueil, soins, réservation, à propos, offres, galerie, contact, pages légales), avec un design cohérent haut de gamme, prêt à servir de référence visuelle pour l'intégration WordPress ultérieure.

## Contexte & règles projet
**Process de développement** : @.ai-commands/dev.md (source de vérité)
- Contexte de branche : `.vibe/front-design/README.md`
- Architecture / décisions : aucune (`.vibe/front-design/architecture.md` n'existe pas ; design system généré via skill, voir ci-dessous)
- Features concernées : **aucune fiche pertinente** — la doc `.context/` présente dans le repo provient d'un autre projet (« Immorket », plateforme immobilière Laravel) et ne documente pas ce site spa. Fiches parcourues via l'index `@.context/README.md` : aucune ne correspond.
- Scénarios E2E : aucun pertinent (`@.context/scenarios/README.md` — scénarios propriétés immobilières uniquement)
- Playbooks : aucun pertinent (`@.context/meta/playbooks/README.md` — playbook validation propriété uniquement)
- Cahier des charges : `cahier-des-charges-site-spa.md` (racine du projet)
- Skill design : `.claude/skills/ui-ux-pro-max/SKILL.md` (design system généré le 2026-07-16)

## Design system (généré par ui-ux-pro-max)
- **Pattern** : Hero-Centric + Social Proof — CTA « Réserver » au-dessus de la ligne de flottaison ; sections Hero > Features > CTA
- **Style** : Soft UI Evolution — ombres douces, contrastes WCAG AA+, profondeur subtile, transitions 200-300 ms
- **Typographie** : Playfair Display (titres) + Inter (corps), Google Fonts
- **Palette validée (Q1)** : primaire `#EC4899`, secondaire `#F9A8D4`, CTA `#8B5CF6`, fond `#FDF2F8`, texte `#831843` (rose poudré + lavande luxe)
- **Marque (Q4)** : « Lumeo Spa » — logo texte en Playfair Display dans la navbar et le footer
- **Anti-patterns** : néons, animations brusques, dark mode ; pas d'emojis en guise d'icônes (SVG Bootstrap Icons/Lucide), `cursor-pointer` sur tout élément cliquable, contraste texte ≥ 4.5:1, `prefers-reduced-motion` respecté

## Existant similaire / options (legacy vs amélioration)
- Docs consultées : `@.context/README.md` (index — hors sujet, projet Immorket), `cahier-des-charges-site-spa.md` (source fonctionnelle)
- Existant repéré (points d'entrée code) :
  - `wp-content/themes/themespa/` — whitelisté dans `.gitignore:50` mais **absent du disque** (thème vide/jamais commité)
  - `.gitignore` — le repo est structuré pour WordPress, mais aucun code applicatif front n'existe actuellement
- Option A (maquette statique autonome) : créer un dossier `maquette/` de pages HTML/CSS/Bootstrap/JS pur, consultable via `http://localhost/PROJET-SPA/maquette/` — rapide, zéro dépendance WordPress, sert de référence pour l'intégration future
- Option B (directement en thème WordPress) : construire le design comme thème `themespa` (PHP/templates WP) — plus proche de la cible finale mais contredit le brief (« HTML, CSS, Bootstrap et JS ») et exige un WordPress installé
- **Décision : créer (option A)** — aucun front existant à réutiliser, et le brief demande explicitement une maquette HTML/CSS/Bootstrap/JS.

## Invariants / pièges (depuis les features)
- N/A (aucune fiche feature applicable) — invariants repris du cahier des charges :
  - CTA « Réserver » présent sur toutes les pages (navbar + hero)
  - Sélecteur de langue FR/EN visible sur toutes les pages (factice en statique)
  - Le tunnel de réservation affiche un paiement intégral obligatoire (maquette, aucune transaction réelle)
  - Responsive mobile/tablette/desktop obligatoire

## Scope
### Inclus ✅
- `maquette/index.html` — accueil : hero image + accroche + bouton « Réserver », 4 soins phares, « Pourquoi nous choisir », aperçu galerie, avis clients, bloc localisation, footer complet
- `maquette/soins.html` — catégories (massages, visage, corps, rituels, accès piscine/hammam), cartes soin (description, durée, prix, bouton « Réserver ce soin »), filtres JS catégorie/durée/prix
- `maquette/reservation.html` — tunnel maquetté en 4 étapes (soin(s) → date/créneau avec calendrier JS factice → formulaire client → paiement simulé) + écran de confirmation
- `maquette/spa.html` — à propos : philosophie, installations (piscine, hammam, sauna, salle de repos), galerie partielle
- `maquette/offres.html` — forfaits duo/journée/saisonniers
- `maquette/galerie.html` — grille photos + lightbox JS
- `maquette/contact.html` — formulaire (validation JS), coordonnées/horaires, carte (iframe Google Maps ou placeholder), réseaux sociaux
- `maquette/legal.html` — gabarit unique avec ancres : mentions légales, CGV, confidentialité, politique d'annulation
- `maquette/assets/css/style.css` — variables CSS (palette, typo), surcharges Bootstrap, composants (cartes soin, badges, hero, steps)
- `maquette/assets/js/main.js` — navbar sticky/scroll, filtres soins, stepper réservation, lightbox, validation formulaires, sélecteur FR/EN factice
- `maquette/assets/img/` — images placeholder libres de droits
- Bootstrap 5.3 + Bootstrap Icons + Google Fonts via CDN
- Responsive vérifié à 375 / 768 / 1024 / 1440 px

### Hors scope ❌
- WordPress, thème PHP, plugin de réservation
- Paiement réel (Stripe/PayPal), emails automatiques, back-office
- Traduction EN réelle (le sélecteur est présent mais factice)
- Bons cadeaux / cartes cadeaux (Q3 : partie ignorée, ni vitrine ni achat en ligne)
- Contenu définitif (textes/photos client) — textes fictifs « Lumeo Spa » + placeholders

## Approche proposée
- Dossier `maquette/` autonome à la racine du projet (servi par WAMP)
- Bootstrap 5.3 en CDN comme socle (grille, navbar, modals, forms, carousel) + `style.css` custom qui applique le design system (variables CSS `--bs-primary` surchargées, typo Playfair/Inter, ombres douces Soft UI)
- JS vanilla dans `main.js` (pas de framework) : interactions listées dans le scope
- Header/footer identiques copiés sur chaque page (statique, pas de templating) — cohérence à vérifier en recette
- Risques : divergence header/footer entre pages (checklist en recette) ; poids des images (lazy loading + placeholders compressés)

## Étapes détaillées (exécutables)
1. Créer l'arborescence `maquette/` + `assets/{css,js,img}` ; poser `style.css` avec les variables du design system (palette validée, typo, ombres) et `main.js` vide structuré
2. Construire le gabarit commun : navbar (logo, menu 7 entrées, sélecteur FR/EN, CTA « Réserver »), footer (coordonnées, réseaux sociaux, liens légaux) — le dupliquer sur une page témoin
3. `index.html` : hero plein écran + accroche + CTA, section soins phares (4 cartes), « Pourquoi nous choisir » (4 atouts avec icônes SVG), aperçu galerie (6 vignettes), avis clients (carousel Bootstrap), bloc localisation, footer
4. `soins.html` : bandeau titre, barre de filtres (catégorie/durée/prix), grille de cartes soin (~12 soins répartis en 5 catégories) avec bouton « Réserver ce soin » lié à `reservation.html?soin=...`
5. `reservation.html` : stepper 4 étapes en JS (sélection soins → calendrier/créneaux factices → formulaire client → récap + paiement simulé) + vue confirmation
6. `spa.html`, `offres.html`, `galerie.html` (lightbox), `contact.html` (formulaire validé JS + carte), `legal.html` (4 sections ancrées)
7. Finitions transverses : lazy loading images, états focus visibles, `prefers-reduced-motion`, vérification contrastes, cohérence header/footer sur les 8 pages
8. Recette responsive complète (375/768/1024/1440) + checklist pre-delivery du skill ui-ux-pro-max

## Fichiers impactés (prévisionnel)
- `maquette/index.html`, `maquette/soins.html`, `maquette/reservation.html`, `maquette/spa.html`, `maquette/offres.html`, `maquette/galerie.html`, `maquette/contact.html`, `maquette/legal.html`
- `maquette/assets/css/style.css`
- `maquette/assets/js/main.js`
- `maquette/assets/img/*` (placeholders)

## Base de données / migrations (si applicable)
- Impact DB : **non** (maquette statique, aucune base de données)

## Publication / Déploiement
- Actions de publication : **aucune** — fichiers statiques servis directement par WAMP (`http://localhost/PROJET-SPA/maquette/`)

## Tests & vérifications
- Recette manuelle (pas de commande automatisée pour du HTML statique) :
  - Ouvrir `http://localhost/PROJET-SPA/maquette/index.html` et naviguer vers les 8 pages via la navbar
- [ ] Chaque page du cahier des charges (§2.1 à §2.8) a sa page/section et son contenu maquetté
- [ ] CTA « Réserver » visible au-dessus de la ligne de flottaison sur l'accueil et dans la navbar de toutes les pages
- [ ] Filtres soins fonctionnels (catégorie/durée/prix) ; stepper réservation complet jusqu'à l'écran de confirmation
- [ ] Lightbox galerie et validation JS du formulaire de contact fonctionnelles
- [ ] Responsive sans scroll horizontal à 375 / 768 / 1024 / 1440 px (DevTools)
- [ ] Checklist pre-delivery ui-ux-pro-max : pas d'emoji-icônes, cursor-pointer, transitions 150-300 ms, contraste ≥ 4.5:1, focus visibles, `prefers-reduced-motion`
- [ ] Console navigateur sans erreur JS sur les 8 pages

## Stratégie de rollback
- Tout le livrable est isolé dans `maquette/` : suppression du dossier (ou `git checkout` / revert du commit) pour revenir à l'état antérieur ; aucun fichier existant du repo n'est modifié

## Définition of Done
- [ ] Les 8 pages couvrent l'arborescence du cahier des charges
- [ ] Design system appliqué (palette validée, Playfair/Inter, Soft UI) de façon cohérente sur toutes les pages
- [ ] Recette responsive + checklist ui-ux-pro-max passées
- [ ] Aucune erreur console ; liens internes tous fonctionnels
- [ ] Aucun fichier hors `maquette/` modifié

## Questions / zones floues
Aucune — toutes les questions ont été arbitrées le 2026-07-16 :
- Q1 : palette rose poudré + lavande ✅
- Q2 : dossier `maquette/` à la racine ✅
- Q3 : bons cadeaux ignorés (hors scope) ✅
- Q4 : nom « Lumeo Spa », logo texte ✅
