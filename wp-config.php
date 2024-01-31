<?php
/**
 * La configuration de base de votre installation WordPress.
 *
 * Ce fichier contient les réglages de configuration suivants : réglages MySQL,
 * préfixe de table, clés secrètes, langue utilisée, et ABSPATH.
 * Vous pouvez en savoir plus à leur sujet en allant sur
 * {@link https://fr.wordpress.org/support/article/editing-wp-config-php/ Modifier
 * wp-config.php}. C’est votre hébergeur qui doit vous donner vos
 * codes MySQL.
 *
 * Ce fichier est utilisé par le script de création de wp-config.php pendant
 * le processus d’installation. Vous n’avez pas à utiliser le site web, vous
 * pouvez simplement renommer ce fichier en "wp-config.php" et remplir les
 * valeurs.
 *
 * @link https://fr.wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Réglages MySQL - Votre hébergeur doit vous fournir ces informations. ** //
/** Nom de la base de données de WordPress. */
define( 'DB_NAME', 'spa' );

/** Utilisateur de la base de données MySQL. */
define( 'DB_USER', 'root' );

/** Mot de passe de la base de données MySQL. */
define( 'DB_PASSWORD', '' );

/** Adresse de l’hébergement MySQL. */
define( 'DB_HOST', 'localhost' );

/** Jeu de caractères à utiliser par la base de données lors de la création des tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** Type de collation de la base de données.
  * N’y touchez que si vous savez ce que vous faites.
  */
define('DB_COLLATE', '');

/**#@+
 * Clés uniques d’authentification et salage.
 *
 * Remplacez les valeurs par défaut par des phrases uniques !
 * Vous pouvez générer des phrases aléatoires en utilisant
 * {@link https://api.wordpress.org/secret-key/1.1/salt/ le service de clés secrètes de WordPress.org}.
 * Vous pouvez modifier ces phrases à n’importe quel moment, afin d’invalider tous les cookies existants.
 * Cela forcera également tous les utilisateurs à se reconnecter.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         '^1AP9Ww9{vMTbXoMRIM[]w^&Bwu8,k/#5=^<E}8eHMHZ]a2Oij$$GGbGf/K!ImC0' );
define( 'SECURE_AUTH_KEY',  'dxg<vWIyy;TGx~S/w1Q-&Fr1s5g:8L`[.bIW]F&8`cyrRZY$B}6]m?|H.o[Us(76' );
define( 'LOGGED_IN_KEY',    ';/50}9*:PRjfrV^qBM]=;6O<9q#k#k3ew|Yk5^D[N}IbE,UTWS~Vsb)_NH@&+zu(' );
define( 'NONCE_KEY',        'on9-2uS9<|,urtpr2SXgao.`z9kV:]4>GdRr&B&mf:U5jn`,F@+Rh$gKxKv$uZ+`' );
define( 'AUTH_SALT',        '~8c|^d*q4U5vfUI>LIC7&w]T;&$j-1/G+xB8XX%Xbt*W1-^b6.ourEkuU(YGeyWM' );
define( 'SECURE_AUTH_SALT', '8A}fIgCbxO: B{:;2#vM>yiZygQBh|S`DHzzPgIQ!$0BC7o(S6$L6k2]PDCOYMf ' );
define( 'LOGGED_IN_SALT',   '@2pGFU-+P4GB}J]5]E|O9A_#!Cf0Ksr]3#eGlmkXMJDLK6t=gdXci1#<D.bZbS-n' );
define( 'NONCE_SALT',       'Cl*d+>D|Iv2s:&3*MQ{CIW$z</4^1pO!<DF:(7_3N(IiK<}!}lk<i,!Yf zH1F.r' );
/**#@-*/

/**
 * Préfixe de base de données pour les tables de WordPress.
 *
 * Vous pouvez installer plusieurs WordPress sur une seule base de données
 * si vous leur donnez chacune un préfixe unique.
 * N’utilisez que des chiffres, des lettres non-accentuées, et des caractères soulignés !
 */
$table_prefix = 'spa_';

/**
 * Pour les développeurs et développeuses : le mode déboguage de WordPress.
 *
 * En passant la valeur suivante à "true", vous activez l’affichage des
 * notifications d’erreurs pendant vos essais.
 * Il est fortement recommandé que les développeurs et développeuses d’extensions et
 * de thèmes se servent de WP_DEBUG dans leur environnement de
 * développement.
 *
 * Pour plus d’information sur les autres constantes qui peuvent être utilisées
 * pour le déboguage, rendez-vous sur la documentation.
 *
 * @link https://fr.wordpress.org/support/article/debugging-in-wordpress/
 */
define('WP_DEBUG', false);

/* C’est tout, ne touchez pas à ce qui suit ! Bonne publication. */

/** Chemin absolu vers le dossier de WordPress. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Réglage des variables de WordPress et de ses fichiers inclus. */
require_once(ABSPATH . 'wp-settings.php');
