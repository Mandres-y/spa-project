<?php
/**
 * API REST du tunnel de réservation.
 *
 * Le client n'envoie jamais de prix ni de durée : uniquement des identifiants de
 * soins, une date et une heure. Tout est recalculé ici.
 *
 * @package spa-reservation
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Routes publiques du tunnel.
 */
class Spa_Reservation_Rest {

	const NAMESPACE_V1 = 'spa-reservation/v1';
	const NONCE_ACTION = 'spa_reservation';

	/**
	 * Fenêtre et plafond de la limitation de débit sur les écritures.
	 */
	const RATE_LIMIT_MAX    = 20;
	const RATE_LIMIT_WINDOW = HOUR_IN_SECONDS;

	/**
	 * Accroche l'enregistrement des routes.
	 */
	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
	}

	/**
	 * Déclare les routes.
	 */
	public static function register_routes() {
		register_rest_route(
			self::NAMESPACE_V1,
			'/soins',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( __CLASS__, 'get_soins' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			self::NAMESPACE_V1,
			'/slots',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( __CLASS__, 'get_slots' ),
				'permission_callback' => '__return_true',
				'args'                => array(
					'date'  => array(
						'required'          => true,
						'type'              => 'string',
						'validate_callback' => array( __CLASS__, 'validate_date' ),
					),
					'soins' => array(
						'required' => true,
						'type'     => 'array',
						'items'    => array( 'type' => 'integer' ),
					),
				),
			)
		);

		register_rest_route(
			self::NAMESPACE_V1,
			'/hold',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( __CLASS__, 'create_hold' ),
				'permission_callback' => array( __CLASS__, 'check_write_permission' ),
				'args'                => array(
					'date'  => array(
						'required'          => true,
						'type'              => 'string',
						'validate_callback' => array( __CLASS__, 'validate_date' ),
					),
					'time'  => array(
						'required'          => true,
						'type'              => 'string',
						'validate_callback' => array( __CLASS__, 'validate_time' ),
					),
					'soins' => array(
						'required' => true,
						'type'     => 'array',
						'items'    => array( 'type' => 'integer' ),
					),
				),
			)
		);

		register_rest_route(
			self::NAMESPACE_V1,
			'/booking',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( __CLASS__, 'create_booking' ),
				'permission_callback' => array( __CLASS__, 'check_write_permission' ),
				'args'                => array(
					'hold_token' => array(
						'required' => true,
						'type'     => 'string',
					),
					'name'       => array(
						'required'          => true,
						'type'              => 'string',
						'sanitize_callback' => 'sanitize_text_field',
					),
					'email'      => array(
						'required'          => true,
						'type'              => 'string',
						'sanitize_callback' => 'sanitize_email',
						'validate_callback' => 'is_email',
					),
					'phone'      => array(
						'required'          => true,
						'type'              => 'string',
						'sanitize_callback' => 'sanitize_text_field',
					),
					'requests'   => array(
						'required'          => false,
						'type'              => 'string',
						'sanitize_callback' => 'sanitize_textarea_field',
					),
				),
			)
		);
	}

	/**
	 * Valide une date Y-m-d réelle.
	 *
	 * @param mixed $value Valeur reçue.
	 * @return bool
	 */
	public static function validate_date( $value ) {
		$date = DateTimeImmutable::createFromFormat( 'Y-m-d', (string) $value, wp_timezone() );

		return $date && $date->format( 'Y-m-d' ) === (string) $value;
	}

	/**
	 * Valide une heure H:i.
	 *
	 * @param mixed $value Valeur reçue.
	 * @return bool
	 */
	public static function validate_time( $value ) {
		return (bool) preg_match( '/^([01]\d|2[0-3]):([0-5]\d)$/', (string) $value );
	}

	/**
	 * Contrôle d'accès des routes d'écriture : nonce + limitation de débit.
	 *
	 * @param WP_REST_Request $request Requête.
	 * @return true|WP_Error
	 */
	public static function check_write_permission( WP_REST_Request $request ) {
		$nonce = $request->get_header( 'X-Spa-Nonce' );

		if ( ! $nonce ) {
			$nonce = $request->get_param( 'nonce' );
		}

		if ( ! wp_verify_nonce( $nonce, self::NONCE_ACTION ) ) {
			return new WP_Error(
				'spa_reservation_bad_nonce',
				__( 'Session expirée, veuillez recharger la page.', 'spa-reservation' ),
				array( 'status' => 403 )
			);
		}

		if ( ! self::within_rate_limit() ) {
			return new WP_Error(
				'spa_reservation_rate_limited',
				__( 'Trop de tentatives. Merci de réessayer dans quelques minutes.', 'spa-reservation' ),
				array( 'status' => 429 )
			);
		}

		return true;
	}

	/**
	 * Compte les écritures par IP sur une fenêtre glissante.
	 *
	 * @return bool
	 */
	private static function within_rate_limit() {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';

		if ( ! $ip ) {
			return true;
		}

		$key   = 'spa_resa_rl_' . md5( $ip );
		$count = (int) get_transient( $key );

		if ( $count >= self::RATE_LIMIT_MAX ) {
			return false;
		}

		set_transient( $key, $count + 1, self::RATE_LIMIT_WINDOW );

		return true;
	}

	/**
	 * GET /soins — catalogue pour l'étape 1.
	 *
	 * @return WP_REST_Response
	 */
	public static function get_soins() {
		return rest_ensure_response( Spa_Reservation_Pricing::get_catalogue() );
	}

	/**
	 * GET /slots — créneaux réservables d'une journée.
	 *
	 * @param WP_REST_Request $request Requête.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function get_slots( WP_REST_Request $request ) {
		$quote = Spa_Reservation_Pricing::get_quote( (array) $request->get_param( 'soins' ) );

		if ( is_wp_error( $quote ) ) {
			return $quote;
		}

		Spa_Reservation_Availability::purge_expired_holds();

		$slots = Spa_Reservation_Availability::get_slots(
			$request->get_param( 'date' ),
			$quote['duration']
		);

		return rest_ensure_response(
			array(
				'date'     => $request->get_param( 'date' ),
				'duration' => $quote['duration'],
				'total'    => $quote['total'],
				'slots'    => $slots,
			)
		);
	}

	/**
	 * POST /hold — pose une tenue temporaire sur un couloir.
	 *
	 * @param WP_REST_Request $request Requête.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function create_hold( WP_REST_Request $request ) {
		global $wpdb;

		$soin_ids = (array) $request->get_param( 'soins' );
		$quote    = Spa_Reservation_Pricing::get_quote( $soin_ids );

		if ( is_wp_error( $quote ) ) {
			return $quote;
		}

		Spa_Reservation_Availability::purge_expired_holds();

		$start = self::build_start( $request->get_param( 'date' ), $request->get_param( 'time' ) );

		if ( ! $start ) {
			return new WP_Error(
				'spa_reservation_bad_datetime',
				__( 'Date ou heure invalide.', 'spa-reservation' ),
				array( 'status' => 400 )
			);
		}

		if ( ! Spa_Reservation_Availability::is_within_opening( $start, $quote['duration'] ) ) {
			return new WP_Error(
				'spa_reservation_closed',
				__( 'Ce créneau est en dehors des horaires d\'ouverture.', 'spa-reservation' ),
				array( 'status' => 409 )
			);
		}

		if ( ! Spa_Reservation_Availability::respects_notice( $start ) ) {
			return new WP_Error(
				'spa_reservation_too_soon',
				__( 'Ce créneau est trop proche pour être réservé en ligne.', 'spa-reservation' ),
				array( 'status' => 409 )
			);
		}

		$token   = wp_generate_password( 40, false );
		$expires = current_datetime()->modify( '+' . (int) spa_reservation_get_setting( 'hold_minutes' ) . ' minutes' );
		$cells   = Spa_Reservation_Availability::get_cells( $start, $quote['duration'] );

		$lane = self::claim_lane( $cells, $token, $expires->format( 'Y-m-d H:i:s' ) );

		if ( null === $lane ) {
			return new WP_Error(
				'spa_reservation_slot_taken',
				__( 'Ce créneau vient d\'être réservé. Merci d\'en choisir un autre.', 'spa-reservation' ),
				array( 'status' => 409 )
			);
		}

		return rest_ensure_response(
			array(
				'hold_token' => $token,
				'expires_at' => $expires->format( DateTimeInterface::ATOM ),
				'starts_at'  => $start->format( DateTimeInterface::ATOM ),
				'duration'   => $quote['duration'],
				'total'      => $quote['total'],
				'lines'      => $quote['lines'],
			)
		);
	}

	/**
	 * Occupe le premier couloir libre pour toutes les cellules demandées.
	 *
	 * C'est l'index UNIQUE (slot_start, lane) qui arbitre les accès concurrents,
	 * pas ce code : deux requêtes simultanées ne peuvent pas obtenir le même
	 * couloir. Les échecs en doublon sont donc **attendus** et font partie de
	 * l'algorithme — d'où la mise en sourdine des erreurs SQL le temps de la
	 * boucle. Sans elle, `WP_DEBUG_DISPLAY` fait imprimer « Duplicate entry » en
	 * HTML au milieu de la réponse JSON, ce qui casse le tunnel.
	 *
	 * @param string[] $cells   Débuts de cellule à occuper.
	 * @param string   $token   Jeton de la tenue.
	 * @param string   $expires Expiration au format MySQL.
	 * @return int|null Couloir obtenu, ou null si le créneau est complet.
	 */
	private static function claim_lane( array $cells, $token, $expires ) {
		global $wpdb;

		$table    = Spa_Reservation_Installer::table_name();
		$capacity = max( 1, (int) spa_reservation_get_setting( 'capacity' ) );
		$step     = (int) spa_reservation_get_setting( 'slot_minutes' );

		$previous_suppress = $wpdb->suppress_errors( true );
		$claimed           = null;

		for ( $lane = 0; $lane < $capacity; $lane++ ) {
			$inserted = array();
			$failed   = false;

			foreach ( $cells as $cell ) {
				$ok = $wpdb->insert(
					$table,
					array(
						'slot_start' => $cell,
						'slot_end'   => gmdate( 'Y-m-d H:i:s', strtotime( $cell ) + ( $step * MINUTE_IN_SECONDS ) ),
						'lane'       => $lane,
						'status'     => Spa_Reservation_Availability::STATUS_HOLD,
						'hold_token' => $token,
						'expires_at' => $expires,
						'created_at' => current_time( 'mysql' ),
					),
					array( '%s', '%s', '%d', '%s', '%s', '%s', '%s' )
				);

				if ( false === $ok ) {
					$failed = true;
					break;
				}

				$inserted[] = (int) $wpdb->insert_id;
			}

			if ( ! $failed ) {
				$claimed = $lane;
				break;
			}

			// Couloir pris entre-temps : on libère les cellules déjà posées avant
			// d'essayer le suivant, sinon on laisserait des occupations fantômes.
			foreach ( $inserted as $row_id ) {
				$wpdb->delete( $table, array( 'id' => $row_id ), array( '%d' ) );
			}
		}

		$wpdb->suppress_errors( $previous_suppress );

		return $claimed;
	}

	/**
	 * POST /booking — transforme une tenue en réservation.
	 *
	 * @param WP_REST_Request $request Requête.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function create_booking( WP_REST_Request $request ) {
		global $wpdb;

		$token = sanitize_text_field( (string) $request->get_param( 'hold_token' ) );
		$table = Spa_Reservation_Installer::table_name();

		$rows = $wpdb->get_results(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				"SELECT * FROM {$table} WHERE hold_token = %s AND status = %s ORDER BY slot_start ASC",
				$token,
				Spa_Reservation_Availability::STATUS_HOLD
			)
		);

		if ( ! $rows ) {
			return new WP_Error(
				'spa_reservation_hold_expired',
				__( 'Votre créneau n\'est plus réservé. Merci de recommencer la sélection.', 'spa-reservation' ),
				array( 'status' => 409 )
			);
		}

		$first = $rows[0];

		if ( $first->expires_at && strtotime( $first->expires_at ) <= strtotime( current_time( 'mysql' ) ) ) {
			Spa_Reservation_Availability::purge_expired_holds();

			return new WP_Error(
				'spa_reservation_hold_expired',
				__( 'Le délai de réservation est dépassé. Merci de choisir à nouveau votre créneau.', 'spa-reservation' ),
				array( 'status' => 409 )
			);
		}

		// Le devis est recalculé ici aussi : la tenue ne mémorise pas les montants.
		$quote = Spa_Reservation_Pricing::get_quote( (array) $request->get_param( 'soins' ) );

		if ( is_wp_error( $quote ) ) {
			return $quote;
		}

		$starts_at = $first->slot_start;
		$ends_at   = gmdate( 'Y-m-d H:i:s', strtotime( $starts_at ) + ( (int) $quote['duration'] * MINUTE_IN_SECONDS ) );

		$customer = array(
			'name'  => (string) $request->get_param( 'name' ),
			'email' => (string) $request->get_param( 'email' ),
			'phone' => (string) $request->get_param( 'phone' ),
		);

		$post_id = wp_insert_post(
			array(
				'post_type'   => Spa_Reservation_Cpt::POST_TYPE,
				'post_status' => Spa_Reservation_Cpt::STATUS_PENDING,
				'post_title'  => sprintf(
					/* translators: 1 : nom du client, 2 : date et heure. */
					__( '%1$s — %2$s', 'spa-reservation' ),
					$customer['name'],
					wp_date( 'd/m/Y H:i', strtotime( $starts_at ) )
				),
			),
			true
		);

		if ( is_wp_error( $post_id ) ) {
			return $post_id;
		}

		update_post_meta( $post_id, Spa_Reservation_Cpt::META_STARTS_AT, $starts_at );
		update_post_meta( $post_id, Spa_Reservation_Cpt::META_ENDS_AT, $ends_at );
		update_post_meta( $post_id, Spa_Reservation_Cpt::META_TOTAL, $quote['total'] );
		update_post_meta( $post_id, Spa_Reservation_Cpt::META_SOINS, wp_list_pluck( $quote['lines'], 'id' ) );
		update_post_meta( $post_id, Spa_Reservation_Cpt::META_CUSTOMER, $customer );
		update_post_meta( $post_id, Spa_Reservation_Cpt::META_REQUESTS, (string) $request->get_param( 'requests' ) );

		// La tenue devient une occupation ferme : on ne réinsère rien, donc aucune
		// fenêtre pendant laquelle le créneau serait libre.
		$wpdb->update(
			$table,
			array(
				'status'         => Spa_Reservation_Availability::STATUS_BOOKED,
				'reservation_id' => $post_id,
				'expires_at'     => null,
				'hold_token'     => null,
			),
			array( 'hold_token' => $token ),
			array( '%s', '%d', '%s', '%s' ),
			array( '%s' )
		);

		$gateway = Spa_Reservation_Gateways::get( (string) $request->get_param( 'gateway' ) );
		$message = '';
		$status  = Spa_Reservation_Cpt::STATUS_PENDING;

		if ( $gateway ) {
			$result = $gateway->process( $post_id, $quote );

			if ( is_wp_error( $result ) ) {
				return $result;
			}

			$status  = isset( $result['status'] ) ? $result['status'] : $status;
			$message = isset( $result['message'] ) ? $result['message'] : '';

			if ( $status !== get_post_status( $post_id ) ) {
				wp_update_post(
					array(
						'ID'          => $post_id,
						'post_status' => $status,
					)
				);
			}
		}

		/**
		 * Réservation créée et réglée selon le moyen retenu : point d'accroche
		 * des emails.
		 *
		 * @param int   $post_id Réservation.
		 * @param array $quote   Devis recalculé.
		 */
		do_action( 'spa_reservation_created', $post_id, $quote );

		return rest_ensure_response(
			array(
				'id'        => $post_id,
				'status'    => $status,
				'message'   => $message,
				'starts_at' => ( new DateTimeImmutable( $starts_at, wp_timezone() ) )->format( DateTimeInterface::ATOM ),
				'total'     => $quote['total'],
				'lines'     => $quote['lines'],
			)
		);
	}

	/**
	 * Construit le début du soin depuis une date et une heure.
	 *
	 * @param string $date Date Y-m-d.
	 * @param string $time Heure H:i.
	 * @return DateTimeImmutable|null
	 */
	private static function build_start( $date, $time ) {
		$start = DateTimeImmutable::createFromFormat(
			'Y-m-d H:i',
			$date . ' ' . $time,
			wp_timezone()
		);

		return $start ? $start->setTime( (int) $start->format( 'H' ), (int) $start->format( 'i' ), 0 ) : null;
	}
}
