# Lumeo Spa — thème WordPress `spa`

Thème WordPress sur mesure pour le site vitrine + réservation d'un spa d'hôtel/resort.

Il intègre la maquette statique HTML/CSS/Bootstrap sous forme de **blocs Gutenberg à rendu
serveur** (React côté éditeur, PHP côté front), complétés par des **custom post types** pour les
soins et les offres. La galerie s'appuie directement sur la médiathèque WordPress.

> Le cahier des charges (`cahier-des-charges-site-spa.md`) et la maquette statique (`maquette/`)
> se trouvent à la racine du dépôt **sur la branche `main`** ; ils ne sont pas versionnés sur
> cette branche.

Base de départ : [Underscores (`_s`)](https://underscores.me/), largement remanié.

## Auteur et contributions

Ce dépôt reflète l'historique réel du travail collectif :

- Mandresy Ravalison est auteur du plugin `spa-reservation` (tunnel de réservation, créneaux,
  historique, annulation et REST API), ainsi que du bloc Gutenberg `spa/gallery`.
- Gino Grazafindramonjy est co-auteur du reste des blocs Gutenberg et de plusieurs parties du
  thème.

Les contributions sont conservées dans l'historique Git. Cette notice ne réattribue pas les
travaux à un auteur unique.

---

## Sommaire

- [Prérequis](#prérequis)
- [Installation](#installation)
- [Développement](#développement)
- [Structure du thème](#structure-du-thème)
- [Blocs Gutenberg](#blocs-gutenberg)
- [Contenus : CPT, taxonomies et champs ACF](#contenus--cpt-taxonomies-et-champs-acf)
- [Options du thème et menus](#options-du-thème-et-menus)
- [Templates](#templates)
- [Design system et assets](#design-system-et-assets)
- [Ajouter un nouveau bloc](#ajouter-un-nouveau-bloc)
- [Limites connues](#limites-connues)
- [Licence](#licence)

---

## Prérequis

| Dépendance | Version | Rôle |
|---|---|---|
| WordPress | 6.0+ (développé sur 7.0.3) | CMS hôte (API blocs `apiVersion 2` + `render` PHP) |
| PHP | 7.4+ | `??`, `?:` — pas de syntaxe PHP 8 spécifique |
| Node.js | 16+ | Build des blocs via `@wordpress/scripts` |
| **Advanced Custom Fields** | 6.x | **Obligatoire** — les templates appellent `get_field()` / `the_field()` |

> Sans ACF activé, les archives soins/offres et le bloc « Soins phares » déclenchent des
> erreurs fatales (`Call to undefined function get_field()`).

Bootstrap 5.3 et Bootstrap Icons 1.11 sont chargés depuis le CDN jsDelivr : une connexion
internet est nécessaire, y compris en local.

---

## Installation

1. Copier le dossier dans `wp-content/themes/spa/`.
2. Activer **Advanced Custom Fields** (les groupes de champs sont synchronisés
   automatiquement depuis [json/](json/) — voir [inc/custom-fields.php](inc/custom-fields.php)).
3. Activer le thème dans _Apparence → Thèmes_.
4. Aller dans _Réglages → Permaliens_ et enregistrer, pour rafraîchir les règles de réécriture
   des CPT (`/soins`, `/offres`).
5. Renseigner _SPA → Paramètres du thème_ (adresse, téléphone, email, horaires).
6. Créer et assigner les 3 menus (voir [Options du thème et menus](#options-du-thème-et-menus)).

---

## Développement

```sh
npm install      # dépendances de build
npm run start    # build de développement + watch
npm run build    # build de production
```

Le build compile [src/index.js](src/index.js) → `build/index.js` (+ `build/index.css` pour les
styles éditeur en SCSS). Le dossier `build/` est **versionné** : il doit être régénéré et commité
après toute modification d'un fichier `blocks/*/edit.js`, `save.js` ou `*.scss`.

Les fichiers PHP (`render.php`, templates, `inc/`) ne passent pas par le build et sont pris en
compte immédiatement.

---

## Structure du thème

```
spa/
├── assets/
│   ├── css/style.css        # design system Lumeo (seule CSS chargée en front)
│   ├── js/main.js           # interactions front (navbar, filtres, lightbox, tunnel résa)
│   └── img/*.svg            # visuels de la maquette (placeholders)
├── blocks/                  # 9 blocs Gutenberg (1 dossier = 1 bloc)
│   └── <bloc>/
│       ├── block.json       # métadonnées + attributs + pointeur vers render.php
│       ├── edit.js          # UI d'édition (React)
│       ├── save.js          # return null → rendu délégué au PHP
│       └── render.php       # rendu front (SSR)
├── build/                   # bundle généré par wp-scripts (versionné)
├── inc/
│   ├── custom-fields.php    # points de save/load ACF vers json/
│   ├── register-blocks.php  # enregistrement PHP des blocs
│   ├── theme-options.php    # page d'options « SPA »
│   └── post-types/          # CPT soin / offre + taxonomies
├── json/                    # groupes de champs ACF (source de vérité, versionnée)
├── src/index.js             # point d'entrée du build : enregistrement JS des blocs
├── template-parts/          # partials de cartes et sections
├── functions.php            # supports, enqueue, includes
├── header.php / footer.php  # navbar et footer globaux
└── archive-*.php            # archives des CPT
```

---

## Blocs Gutenberg

Chaque bloc est déclaré **deux fois**, c'est le fonctionnement normal de ce thème :

- côté **PHP** dans [inc/register-blocks.php](inc/register-blocks.php) —
  `register_block_type()` lit `block.json` et branche le rendu front sur `render.php` ;
- côté **JS** dans [src/index.js](src/index.js) —
  `registerBlockType()` branche l'`edit` React. `save()` renvoie `null` : rien n'est figé dans
  le contenu du post, le HTML est régénéré à chaque affichage.

Conséquence pratique : **modifier un `render.php` met à jour les pages existantes** sans avoir à
rouvrir l'éditeur.

| Bloc | Nom technique | Catégorie | Contenu |
|---|---|---|---|
| SPA Hero | `spa/hero` | design | Titre, accroche, 2 CTA activables, média (`MediaUpload`) |
| SPA header | `spa/header` | design | En-tête de page : surtitre, titre, chapô |
| SPA Philosophie | `spa/philosophie` | design | Image éditable + 3 paragraphes + CTA |
| SPA Installations | `spa/installations` | design | Cartes (image, alt, titre, description) |
| SPA Atouts | `spa/atouts` | widgets | Liste d'atouts icône Bootstrap / titre / texte |
| SPA Soins Phares | `spa/soins-phares` | widgets | `WP_Query` sur le CPT `soin` + champs ACF |
| SPA Galerie | `spa/gallery` | design | Images de la médiathèque, lightbox, `maxImages` + `columns` |
| SPA Avis | `spa/avis` | widgets | Témoignages avec note (1–5) |
| SPA Accès | `spa/acces` | widgets | Coordonnées + carte Google Maps |

Deux mécanismes valent d'être connus :

- **`spa/acces`** ne stocke pas d'URL d'embed : elle est dérivée de l'adresse saisie
  (`https://www.google.com/maps?q=<adresse>&z=15&output=embed`). Modifier l'adresse suffit à
  déplacer la carte.
- **`spa/gallery`** stocke des IDs d'attachements choisis via `MediaUpload` et rend les images
  avec `wp_get_attachment_image()` — `srcset`, `sizes`, `width`/`height` et l'attribut `alt` de
  la médiathèque sont donc gérés automatiquement. `maxImages` (0 = toutes) et `columns` (3 ou 4)
  permettent d'utiliser le même bloc en aperçu d'accueil et en galerie complète.
- **`spa/soins-phares`** sélectionne des contenus existants via `useSelect( 'core' )` et stocke
  uniquement des IDs : les soins doivent être créés **avant** d'insérer le bloc.

---

## Contenus : CPT, taxonomies et champs ACF

| CPT | Slug d'archive | Taxonomie | Supports |
|---|---|---|---|
| `soin` | `/soins` | `soin_category` (`/categorie-soin`) | titre, image mise en avant |
| `offre` | `/offres` | `offre_category` (`/categorie-offre`) | titre, image mise en avant |

Le contenu éditorial (description, prix, durée) passe par ACF, pas par l'éditeur de contenu :

| Groupe ACF | Cible | Champs |
|---|---|---|
| Informations du soin | `soin` | `short_description`, `duration` (min), `price` (€), `booking_url` |
| Information Offres | `offre` | `short_description`, `promo_price`, `pers_number`, `original_price` |
| Avantages Offres | page ID **58** | `overline`, `title`, et 4 groupes : `herbal_tea_room`, `kellness_kit`, `water_space`, `flexible_report` |

Les groupes sont stockés en JSON dans [json/](json/) et se synchronisent automatiquement
(_ACF → Groupes de champs → Synchroniser_). **Ne pas modifier ces fichiers à la main** : éditer
dans l'admin, ACF réécrit le JSON, puis commiter le fichier modifié.

---

## Options du thème et menus

Page d'admin **SPA → Paramètres du thème** ([inc/theme-options.php](inc/theme-options.php)),
options utilisées dans le footer :

| Option | Libellé |
|---|---|
| `spa_address` | Adresse |
| `spa_phone` | Téléphone |
| `spa_email` | Email |
| `spa_schedule` | Planning |

Trois emplacements de menu sont enregistrés dans [functions.php](functions.php) :

| Emplacement | Libellé | Utilisé dans |
|---|---|---|
| `menu` | Primary | navbar ([header.php](header.php)) |
| `footer_nav` | Footer Navigation | colonne « Navigation » du footer |
| `mention` | Mention légale | colonne « Informations légales » du footer |

---

## Templates

| Fichier | Rôle |
|---|---|
| [front-page.php](front-page.php) / [page.php](page.php) | Rendent uniquement `the_content()` — la page est composée **avec les blocs** |
| [archive-soin.php](archive-soin.php) | Archive des soins + filtres catégorie / durée / budget (JS) |
| [archive-offre.php](archive-offre.php) | Archive des offres + section « Avantages » |
| `index.php`, `archive.php`, `single.php`, `search.php`, `404.php`, `comments.php`, `sidebar.php` | Hérités de `_s`, non retravaillés |

Les pages du site (Accueil, Le Spa, Contact…) n'ont pas de template dédié : elles sont
construites dans l'éditeur à partir des blocs `spa/*`.

---

## Design system et assets

Défini dans [assets/css/style.css](assets/css/style.css) — style « Soft UI Evolution » :

| Token | Valeur | Usage |
|---|---|---|
| `--lumeo-primary` | `#EC4899` | Rose principal |
| `--lumeo-secondary` | `#F9A8D4` | Rose poudré |
| `--lumeo-cta` | `#8B5CF6` | Lavande, boutons d'action |
| `--lumeo-bg` | `#FDF2F8` | Fond de page |
| `--lumeo-heading` | `#831843` | Titres |
| `--lumeo-text` | `#4A2B3A` | Corps de texte |
| `--lumeo-radius` | `1.25rem` | Rayon des cartes |

Typographie : **Playfair Display** (titres) + **Inter** (texte), via Google Fonts.
Les variables Bootstrap (`--bs-*`) sont surchargées dans le même `:root`.

La même feuille est chargée dans l'admin par `spa_editor_assets()`
(hook `enqueue_block_editor_assets`), les blocs s'affichent donc à l'identique dans l'éditeur.

> `add_theme_support('editor-styles')` est déclaré dans `functions.php` mais sans
> `add_editor_style()` associé : il ne fait rien. Le rendu correct du canvas tient uniquement au
> fait que tous les blocs sont en `apiVersion 2` (canvas non iframé). Passer un bloc en
> `apiVersion 3` ferait disparaître tout le style du thème dans l'éditeur — il faudrait alors un
> vrai `add_editor_style( 'assets/css/style.css' )`.

[assets/js/main.js](assets/js/main.js) gère : ombre de navbar au scroll, sélecteur de langue
FR/EN (factice), année du footer, filtres de l'archive soins, lightbox galerie, validation
Bootstrap et tunnel de réservation en 4 étapes (maquette, sans backend).

---

## Ajouter un nouveau bloc

1. Créer `blocks/mon-bloc/` avec `block.json`, `edit.js`, `save.js`, `render.php`.
2. Dans `block.json` : `"name": "spa/mon-bloc"`, `"textdomain": "spa"`,
   `"editorScript": "file:../../build/index.js"`, `"render": "file:./render.php"`, et déclarer
   tous les attributs avec leurs valeurs par défaut. Ajouter
   `"editorStyle": "file:../../build/index.css"` si le bloc a un `editor.scss`.
3. `save.js` → `export default function Save() { return null; }`.
4. Ajouter `register_block_type( get_template_directory() . '/blocks/mon-bloc' );` dans
   [inc/register-blocks.php](inc/register-blocks.php).
5. Importer les métadonnées + `edit` + `save` dans [src/index.js](src/index.js) et appeler
   `registerBlockType()`.
6. `npm run build`, puis commiter `build/`.

Conventions du projet : nom du dossier = slug du bloc, styles front dans
`assets/css/style.css` (classes `.section`, `.card-lumeo`, `.btn-lumeo`, `.section-eyebrow`…),
styles spécifiques à l'éditeur dans un `editor.scss` importé depuis `edit.js`.

---

## Limites connues

À traiter avant mise en production :

- ~~Liens en dur vers la maquette statique~~ — **corrigé**. Les `*.html` sont remplacés par le
  helper `spa_link()` (`functions.php`), qui résout `reservation`, `soins`, `offres`, `galerie` et
  `contact` vers les vraies URLs et retombe sur l'accueil si la cible n'existe pas. Les valeurs par
  défaut des `block.json` sont désormais vides : c'est le `render.php` qui résout, donc le front se
  corrige sans rouvrir l'éditeur.
  À noter : `esc_url()` préfixe une chaîne sans schéma ni barre oblique, donc « contact.html »
  sortait en « http://contact.html » — un lien vers un domaine externe inexistant, pas un lien
  relatif cassé.
- **Texte alternatif des images** : la galerie affiche l'`alt` réel de la médiathèque. Tant qu'il
  n'est pas renseigné, les images sortent en `alt=""` et le libellé du bouton lightbox retombe sur
  le titre de l'attachement (souvent un nom de fichier). À compléter dans _Médias_.
- **Échappement** : les items de menu dans `header.php` / `footer.php` sont concaténés sans
  `esc_url()` / `esc_html()`.
- **Groupe ACF « Avantages Offres » lié à la page ID 58**, valeur spécifique à l'environnement
  local ; le partial cible la page de slug `offres`.
- **Bilinguisme FR/EN** prévu au cahier des charges mais non implémenté (le sélecteur de langue
  affiche une alerte). L'i18n PHP est en place (text domain `spa`,
  [languages/spa.pot](languages/spa.pot)), mais **pas l'i18n JS** : aucun `block.json` ne déclare
  `"textdomain": "spa"`, donc WordPress n'appelle jamais `wp_set_script_translations()` et les
  chaînes `__()` des `edit.js` restent non traduisibles.
- **Assets d'éditeur partagés** : les 9 `block.json` pointent leur `editorScript` sur le même
  `build/index.js`, mais WordPress génère un handle distinct par bloc — le bundle est donc
  chargé et exécuté 9 fois (avertissements « Block … is already registered » en console).
  Seul `blocks/philosophie/block.json` déclare `editorStyle` : les styles éditeur des autres
  blocs ne se chargent que par effet de bord.
- **Réservation et paiement** non implémentés (le tunnel est une simulation front).
- **Reliquats de `_s`** : `style.css` / `style-rtl.css` à la racine ne sont pas chargés en front
  (seul `assets/css/style.css` l'est) mais `style.css` reste requis pour l'en-tête du thème, qui
  doit encore être renseigné (Theme Name, Description, Author, `Tested up to: 5.4`). Idem pour
  `readme.txt` et `composer.json`, toujours au nom d'Automattic/underscores.
- **Scripts npm obsolètes** : `watch`, `compile:css`, `compile:rtl` et `lint:scss` pointent vers
  un dossier `sass/` qui n'existe plus, `lint:js` vers `js/*.js` au lieu de `assets/js/`.
  Seuls `start` et `build` sont opérationnels.
- **`blocks/hero/view.js`** importe un `style.scss` inexistant et n'est référencé nulle part.

---

## Licence

GPL v2 ou ultérieure — voir [LICENSE](LICENSE).
Basé sur Underscores (© 2012-2020 Automattic, Inc.), distribué sous GPL v2 ou ultérieure.