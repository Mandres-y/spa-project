<?php
/**
 * Page de réglages du planning.
 *
 * Un seul enregistrement (`spa_reservation_settings`) porte tout le paramétrage :
 * ACF est en édition gratuite sur ce site, donc pas de champ répéteur disponible
 * pour les horaires. La Settings API suffit et évite une dépendance de plus.
 *
 * @package spa-reservation
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Écran « Réglages » sous le menu Réservations.
 */
class Spa_Reservation_Settings {

	const PAGE_SLUG = 'spa-reservation-settings';
	const GROUP     = 'spa_reservation_settings_group';
	const SECTION   = 'spa_reservation_planning';

	/**
	 * Accroche les hooks d'administration.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_page' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
	}

	/**
	 * Libellés des jours, indexés en ISO-8601 (1 = lundi).
	 *
	 * @return array
	 */
	public static function day_labels() {
		return array(
			1 => __( 'Lundi', 'spa-reservation' ),
			2 => __( 'Mardi', 'spa-reservation' ),
			3 => __( 'Mercredi', 'spa-reservation' ),
			4 => __( 'Jeudi', 'spa-reservation' ),
			5 => __( 'Vendredi', 'spa-reservation' ),
			6 => __( 'Samedi', 'spa-reservation' ),
			7 => __( 'Dimanche', 'spa-reservation' ),
		);
	}

	/**
	 * Ajoute le sous-menu sous le CPT des réservations.
	 */
	public static function add_page() {
		add_submenu_page(
			'edit.php?post_type=' . Spa_Reservation_Cpt::POST_TYPE,
			__( 'Réglages de la réservation', 'spa-reservation' ),
			__( 'Réglages', 'spa-reservation' ),
			'manage_options',
			self::PAGE_SLUG,
			array( __CLASS__, 'render_page' )
		);
	}

	/**
	 * Déclare le réglage unique et ses champs.
	 */
	public static function register() {
		register_setting(
			self::GROUP,
			Spa_Reservation_Installer::SETTINGS_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => Spa_Reservation_Installer::default_settings(),
			)
		);

		add_settings_section(
			self::SECTION,
			__( 'Planning', 'spa-reservation' ),
			array( __CLASS__, 'render_section_intro' ),
			self::PAGE_SLUG
		);

		$fields = array(
			'open_days'             => __( "Jours d'ouverture", 'spa-reservation' ),
			'open_time'             => __( 'Heure d\'ouverture', 'spa-reservation' ),
			'close_time'            => __( 'Heure de fermeture', 'spa-reservation' ),
			'slot_minutes'          => __( 'Pas des créneaux (minutes)', 'spa-reservation' ),
			'capacity'              => __( 'Soins simultanés', 'spa-reservation' ),
			'hold_minutes'          => __( 'Durée de réservation temporaire (minutes)', 'spa-reservation' ),
			'min_notice_hours'      => __( 'Délai minimum avant un soin (heures)', 'spa-reservation' ),
			'booking_window_days'   => __( 'Réservation ouverte sur (jours)', 'spa-reservation' ),
			'free_reschedule_hours' => __( 'Report gratuit jusqu\'à (heures avant)', 'spa-reservation' ),
			'health_purge_months'   => __( 'Effacement des demandes spécifiques (mois)', 'spa-reservation' ),
			'notification_email'    => __( 'Email de notification du spa', 'spa-reservation' ),
		);

		foreach ( $fields as $key => $label ) {
			add_settings_field(
				$key,
				$label,
				array( __CLASS__, 'render_field' ),
				self::PAGE_SLUG,
				self::SECTION,
				array( 'key' => $key )
			);
		}
	}

	/**
	 * Introduction de la section.
	 */
	public static function render_section_intro() {
		echo '<p>' . esc_html__(
			'Ces valeurs pilotent le calcul des créneaux proposés aux clients. Toute modification est prise en compte immédiatement, sans toucher aux réservations déjà enregistrées.',
			'spa-reservation'
		) . '</p>';
	}

	/**
	 * Affiche un champ.
	 *
	 * @param array $args Contient la clé du réglage.
	 */
	public static function render_field( $args ) {
		$key      = $args['key'];
		$value    = spa_reservation_get_setting( $key );
		$name     = Spa_Reservation_Installer::SETTINGS_OPTION . '[' . $key . ']';
		$defaults = Spa_Reservation_Installer::default_settings();

		if ( 'open_days' === $key ) {
			$selected = is_array( $value ) ? array_map( 'intval', $value ) : array();

			foreach ( self::day_labels() as $day => $label ) {
				printf(
					'<label style="margin-right:1rem;display:inline-block;"><input type="checkbox" name="%s[]" value="%d"%s> %s</label>',
					esc_attr( $name ),
					(int) $day,
					checked( in_array( $day, $selected, true ), true, false ),
					esc_html( $label )
				);
			}

			return;
		}

		if ( in_array( $key, array( 'open_time', 'close_time' ), true ) ) {
			printf(
				'<input type="time" name="%s" value="%s" required>',
				esc_attr( $name ),
				esc_attr( $value )
			);

			return;
		}

		if ( 'notification_email' === $key ) {
			printf(
				'<input type="email" class="regular-text" name="%s" value="%s">',
				esc_attr( $name ),
				esc_attr( $value )
			);

			return;
		}

		$min = ( 'capacity' === $key || 'slot_minutes' === $key ) ? 1 : 0;

		printf(
			'<input type="number" min="%d" step="1" name="%s" value="%s"> <span class="description">%s</span>',
			(int) $min,
			esc_attr( $name ),
			esc_attr( $value ),
			esc_html(
				sprintf(
					/* translators: %s : valeur par défaut du réglage. */
					__( 'Par défaut : %s', 'spa-reservation' ),
					isset( $defaults[ $key ] ) ? $defaults[ $key ] : ''
				)
			)
		);
	}

	/**
	 * Nettoie et borne l'ensemble des réglages.
	 *
	 * Les valeurs hors bornes sont ramenées au défaut plutôt que rejetées : un
	 * planning invalide (fermeture avant ouverture, capacité nulle) rendrait le
	 * tunnel silencieusement vide.
	 *
	 * @param mixed $input Valeurs postées.
	 * @return array
	 */
	public static function sanitize( $input ) {
		$defaults = Spa_Reservation_Installer::default_settings();
		$clean    = array();

		if ( ! is_array( $input ) ) {
			return $defaults;
		}

		$days = isset( $input['open_days'] ) && is_array( $input['open_days'] )
			? array_values( array_unique( array_filter( array_map( 'intval', $input['open_days'] ), array( __CLASS__, 'is_valid_day' ) ) ) )
			: array();

		$clean['open_days'] = $days ? $days : $defaults['open_days'];

		$clean['open_time']  = self::sanitize_time( isset( $input['open_time'] ) ? $input['open_time'] : '', $defaults['open_time'] );
		$clean['close_time'] = self::sanitize_time( isset( $input['close_time'] ) ? $input['close_time'] : '', $defaults['close_time'] );

		// Une fermeture antérieure à l'ouverture ne produirait aucun créneau.
		if ( strtotime( $clean['close_time'] ) <= strtotime( $clean['open_time'] ) ) {
			$clean['open_time']  = $defaults['open_time'];
			$clean['close_time'] = $defaults['close_time'];

			add_settings_error(
				Spa_Reservation_Installer::SETTINGS_OPTION,
				'spa_reservation_hours',
				__( "L'heure de fermeture doit être postérieure à l'ouverture. Les horaires par défaut ont été rétablis.", 'spa-reservation' )
			);
		}

		$numeric = array(
			'slot_minutes'          => array( 5, 240 ),
			'capacity'              => array( 1, 50 ),
			'hold_minutes'          => array( 1, 120 ),
			'min_notice_hours'      => array( 0, 720 ),
			'booking_window_days'   => array( 1, 365 ),
			'free_reschedule_hours' => array( 0, 720 ),
			'health_purge_months'   => array( 0, 120 ),
		);

		foreach ( $numeric as $key => $bounds ) {
			list( $min, $max ) = $bounds;
			$value             = isset( $input[ $key ] ) ? (int) $input[ $key ] : $defaults[ $key ];

			$clean[ $key ] = ( $value < $min || $value > $max ) ? $defaults[ $key ] : $value;
		}

		$email                        = isset( $input['notification_email'] ) ? sanitize_email( $input['notification_email'] ) : '';
		$clean['notification_email'] = is_email( $email ) ? $email : $defaults['notification_email'];

		return $clean;
	}

	/**
	 * Vérifie qu'un jour est bien au format ISO-8601.
	 *
	 * @param int $day Jour.
	 * @return bool
	 */
	public static function is_valid_day( $day ) {
		return $day >= 1 && $day <= 7;
	}

	/**
	 * Normalise une heure au format HH:MM.
	 *
	 * @param string $value    Valeur postée.
	 * @param string $fallback Valeur de repli.
	 * @return string
	 */
	private static function sanitize_time( $value, $fallback ) {
		$value = trim( (string) $value );

		return preg_match( '/^([01]\d|2[0-3]):([0-5]\d)$/', $value ) ? $value : $fallback;
	}

	/**
	 * Rend la page.
	 */
	public static function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<form method="post" action="options.php">
				<?php
				settings_fields( self::GROUP );
				do_settings_sections( self::PAGE_SLUG );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}
}
