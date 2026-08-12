<?php
/**
 * Installation, migration de schéma et désactivation.
 *
 * @package spa-reservation
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Gère la table des occupations et les options du plugin.
 */
class Spa_Reservation_Installer {

	const DB_VERSION        = '1.0.0';
	const DB_VERSION_OPTION = 'spa_reservation_db_version';
	const SETTINGS_OPTION   = 'spa_reservation_settings';
	const PAGE_OPTION       = 'spa_reservation_page_id';

	/**
	 * Nom complet de la table des occupations de créneaux.
	 *
	 * @return string
	 */
	public static function table_name() {
		global $wpdb;

		return $wpdb->prefix . 'spa_reservation_slots';
	}

	/**
	 * Réglages par défaut — valeurs arbitrées dans plan-01 (Q2, Q3, Q5, Q9, Q10).
	 *
	 * @return array
	 */
	public static function default_settings() {
		return array(
			// Jours d'ouverture au format ISO-8601 (1 = lundi … 7 = dimanche).
			'open_days'             => array( 1, 2, 3, 4, 5, 6, 7 ),
			'open_time'             => '09:00',
			'close_time'            => '19:30',
			// Pas de la grille de départs, en minutes.
			'slot_minutes'          => 30,
			// Nombre de soins pouvant se dérouler simultanément.
			'capacity'              => 3,
			// Durée de validité d'une tenue temporaire pendant le tunnel.
			'hold_minutes'          => 15,
			// Délai minimum entre maintenant et le début d'un soin.
			'min_notice_hours'      => 2,
			// Profondeur du calendrier proposé au client.
			'booking_window_days'   => 60,
			// Report gratuit jusqu'à N heures avant le rendez-vous.
			'free_reschedule_hours' => 48,
			// Effacement du champ « demandes spécifiques » après N mois.
			'health_purge_months'   => 12,
			'notification_email'    => get_option( 'admin_email' ),
		);
	}

	/**
	 * Activation : schéma, options, réécritures.
	 */
	public static function activate() {
		self::create_tables();
		self::add_default_settings();
		self::ensure_page();

		// Le CPT doit exister avant le flush, sinon ses règles ne sont pas écrites.
		Spa_Reservation_Cpt::register();
		flush_rewrite_rules();
	}

	/**
	 * Crée la page « Réservation » si elle n'existe pas.
	 *
	 * On réutilise une page existante au slug `reservation` plutôt que d'en créer
	 * une seconde : une réactivation du plugin ne doit pas produire de doublon,
	 * ni écraser une page déjà mise en page par l'éditeur.
	 *
	 * @return int Identifiant de la page.
	 */
	public static function ensure_page() {
		$stored = (int) get_option( self::PAGE_OPTION );

		if ( $stored && 'page' === get_post_type( $stored ) && 'trash' !== get_post_status( $stored ) ) {
			return $stored;
		}

		$existing = get_page_by_path( 'reservation' );

		if ( $existing ) {
			update_option( self::PAGE_OPTION, $existing->ID );

			return (int) $existing->ID;
		}

		$page_id = wp_insert_post(
			array(
				'post_title'   => __( 'Réservation', 'spa-reservation' ),
				'post_name'    => 'reservation',
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_content' => '<!-- wp:spa-reservation/tunnel /-->',
			)
		);

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_option( self::PAGE_OPTION, $page_id );

			return (int) $page_id;
		}

		return 0;
	}

	/**
	 * Désactivation.
	 *
	 * On ne supprime ni la table ni les réservations : une désactivation, même
	 * accidentelle, ne doit jamais faire perdre de donnée transactionnelle.
	 */
	public static function deactivate() {
		Spa_Reservation_Privacy::unschedule();
		flush_rewrite_rules();
	}

	/**
	 * Applique le schéma si la version enregistrée diffère de celle du code.
	 */
	public static function maybe_upgrade() {
		if ( get_option( self::DB_VERSION_OPTION ) === self::DB_VERSION ) {
			return;
		}

		self::create_tables();
		self::add_default_settings();
	}

	/**
	 * Écrit les réglages par défaut sans écraser ceux déjà personnalisés.
	 */
	public static function add_default_settings() {
		$existing = get_option( self::SETTINGS_OPTION );

		if ( ! is_array( $existing ) ) {
			$existing = array();
		}

		update_option( self::SETTINGS_OPTION, array_merge( self::default_settings(), $existing ) );
	}

	/**
	 * Crée ou met à jour la table des occupations.
	 *
	 * Modèle retenu : une ligne par (intervalle de 30 min × couloir). Un « couloir »
	 * (`lane`, de 0 à capacité-1) représente une place simultanée, pas un praticien
	 * nommé — le cahier des charges impose un planning global unique.
	 *
	 * L'unicité porte sur (slot_start, lane) : c'est elle qui rend la double
	 * réservation impossible au niveau de la base plutôt qu'au niveau applicatif.
	 * Pour réserver, on tente d'occuper les couloirs successivement ; quand tous
	 * échouent en doublon, le créneau est complet.
	 *
	 * Un soin de 90 min occupe trois intervalles consécutifs dans le même couloir,
	 * ce qui rend la libération et l'affichage triviaux.
	 */
	public static function create_tables() {
		global $wpdb;

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$table   = self::table_name();
		$collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$table} (
			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
			slot_start DATETIME NOT NULL,
			slot_end DATETIME NOT NULL,
			lane SMALLINT UNSIGNED NOT NULL DEFAULT 0,
			reservation_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
			status VARCHAR(20) NOT NULL DEFAULT 'hold',
			hold_token CHAR(64) DEFAULT NULL,
			expires_at DATETIME DEFAULT NULL,
			created_at DATETIME NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY uniq_slot_lane (slot_start, lane),
			KEY slot_range (slot_start, slot_end),
			KEY by_reservation (reservation_id),
			KEY by_expiry (status, expires_at),
			KEY by_token (hold_token)
		) {$collate};";

		dbDelta( $sql );

		update_option( self::DB_VERSION_OPTION, self::DB_VERSION );
	}
}
