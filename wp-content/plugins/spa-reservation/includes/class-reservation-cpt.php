<?php
/**
 * Type de contenu « Réservation » et ses statuts métier.
 *
 * @package spa-reservation
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enregistre le CPT des réservations et personnalise sa liste d'administration.
 */
class Spa_Reservation_Cpt {

	const POST_TYPE = 'spa_reservation';

	const STATUS_PENDING   = 'spa-pending';
	const STATUS_CONFIRMED = 'spa-confirmed';
	const STATUS_CANCELLED = 'spa-cancelled';
	const STATUS_NOSHOW    = 'spa-noshow';

	/**
	 * Clés de métadonnées, centralisées pour éviter les chaînes magiques.
	 */
	const META_STARTS_AT = '_spa_starts_at';
	const META_ENDS_AT   = '_spa_ends_at';
	const META_TOTAL     = '_spa_total';
	const META_SOINS     = '_spa_soin_ids';
	const META_CUSTOMER  = '_spa_customer';
	const META_REQUESTS  = '_spa_special_requests';

	/**
	 * Point d'entrée unique, appelé sur `init` et à l'activation.
	 */
	public static function register() {
		self::register_post_type();
		self::register_statuses();
	}

	/**
	 * Icône du menu d'administration.
	 *
	 * WordPress recolore automatiquement une icône fournie en data-URI SVG pour
	 * l'accorder au thème d'administration, à condition qu'elle soit monochrome
	 * et sans attribut `fill` explicite — d'où le SVG volontairement nu.
	 *
	 * En cas de fichier manquant, on retombe sur un dashicon plutôt que de
	 * laisser une icône vide dans le menu.
	 *
	 * @return string
	 */
	private static function menu_icon() {
		$path = SPA_RESERVATION_PATH . 'assets/img/menu-icon.svg';

		if ( ! is_readable( $path ) ) {
			return 'dashicons-calendar-check';
		}

		$svg = file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

		return $svg
			? 'data:image/svg+xml;base64,' . base64_encode( $svg ) // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode
			: 'dashicons-calendar-check';
	}

	/**
	 * Liste des statuts métier et de leur libellé.
	 *
	 * @return array
	 */
	public static function statuses() {
		return array(
			self::STATUS_PENDING   => __( 'En attente de paiement', 'spa-reservation' ),
			self::STATUS_CONFIRMED => __( 'Confirmée', 'spa-reservation' ),
			self::STATUS_CANCELLED => __( 'Annulée', 'spa-reservation' ),
			self::STATUS_NOSHOW    => __( 'Non présentée', 'spa-reservation' ),
		);
	}

	/**
	 * Déclare le type de contenu.
	 *
	 * `public => false` : une réservation n'a pas d'URL publique — c'est une
	 * donnée privée, contrairement au CPT `soin` du thème qui est un contenu
	 * éditorial. On conserve en revanche l'interface d'administration.
	 */
	private static function register_post_type() {
		$labels = array(
			'name'               => __( 'Réservations', 'spa-reservation' ),
			'singular_name'      => __( 'Réservation', 'spa-reservation' ),
			'menu_name'          => __( 'Réservations', 'spa-reservation' ),
			'name_admin_bar'     => __( 'Réservation', 'spa-reservation' ),
			'add_new'            => __( 'Ajouter', 'spa-reservation' ),
			'add_new_item'       => __( 'Ajouter une réservation', 'spa-reservation' ),
			'edit_item'          => __( 'Modifier la réservation', 'spa-reservation' ),
			'new_item'           => __( 'Nouvelle réservation', 'spa-reservation' ),
			'view_item'          => __( 'Voir la réservation', 'spa-reservation' ),
			'all_items'          => __( 'Toutes les réservations', 'spa-reservation' ),
			'search_items'       => __( 'Rechercher une réservation', 'spa-reservation' ),
			'not_found'          => __( 'Aucune réservation trouvée', 'spa-reservation' ),
			'not_found_in_trash' => __( 'Aucune réservation dans la corbeille', 'spa-reservation' ),
		);

		register_post_type(
			self::POST_TYPE,
			array(
				'labels'             => $labels,
				'public'             => false,
				'publicly_queryable' => false,
				'show_ui'            => true,
				'show_in_menu'       => true,
				'show_in_rest'       => false,
				'menu_position'      => 26,
				'menu_icon'          => self::menu_icon(),
				'hierarchical'       => false,
				'has_archive'        => false,
				'rewrite'            => false,
				'query_var'          => false,
				'supports'           => array( 'title', 'custom-fields' ),
				// Capacités par défaut volontairement conservées : des capacités
				// dédiées imposeraient de les attribuer aux rôles à l'activation,
				// avec un risque de verrouiller l'accès à l'écran. À revoir si le
				// spa a besoin d'un rôle « réception » distinct de l'administrateur.
				'capability_type'    => 'post',
				'map_meta_cap'       => true,
				// Une réservation naît du tunnel, jamais de l'admin : saisie à la
				// main elle n'occuperait aucun créneau. Interdire la création ferme
				// aussi post-new.php, que masquer le bouton en CSS laissait ouvert
				// — chaque visite y créait un `auto-draft` fantôme.
				'capabilities'       => array( 'create_posts' => 'do_not_allow' ),
			)
		);
	}

	/**
	 * Déclare les statuts métier.
	 *
	 * `internal => false` + `show_in_admin_all_list` : les réservations restent
	 * visibles dans la liste quel que soit leur statut.
	 */
	private static function register_statuses() {
		foreach ( self::statuses() as $status => $label ) {
			register_post_status(
				$status,
				array(
					'label'                     => $label,
					'public'                    => false,
					'internal'                  => false,
					'exclude_from_search'       => true,
					'show_in_admin_all_list'    => true,
					'show_in_admin_status_list' => true,
					/* translators: %s : nombre de réservations. */
					'label_count'               => _n_noop(
						$label . ' <span class="count">(%s)</span>',
						$label . ' <span class="count">(%s)</span>',
						'spa-reservation'
					),
				)
			);
		}
	}

	/**
	 * Colonnes de la liste d'administration.
	 *
	 * @param array $columns Colonnes par défaut.
	 * @return array
	 */
	public static function manage_columns( $columns ) {
		// Colonnes reconstruites plutôt que complétées : le titre reprend le nom
		// du client et l'horaire, et la colonne « Date » affiche la date de saisie
		// — deux doublons de ce qui suit, sur un écran déjà large.
		return array(
			'cb'           => isset( $columns['cb'] ) ? $columns['cb'] : '',
			'spa_schedule' => __( 'Date & créneau', 'spa-reservation' ),
			'spa_customer' => __( 'Client', 'spa-reservation' ),
			'spa_soins'    => __( 'Soins', 'spa-reservation' ),
			'spa_total'    => __( 'Montant', 'spa-reservation' ),
			'spa_status'   => __( 'Statut', 'spa-reservation' ),
		);
	}

	/**
	 * Colonne portant le lien et les actions de ligne.
	 *
	 * @return string
	 */
	public static function primary_column() {
		return 'spa_schedule';
	}

	/**
	 * Contenu des colonnes personnalisées.
	 *
	 * @param string $column  Identifiant de colonne.
	 * @param int    $post_id Réservation concernée.
	 */
	public static function render_column( $column, $post_id ) {
		switch ( $column ) {
			case 'spa_schedule':
				printf(
					'<strong><a class="row-title" href="%1$s">%2$s</a></strong>',
					esc_url( (string) get_edit_post_link( $post_id ) ),
					esc_html(
						spa_reservation_format_datetime(
							get_post_meta( $post_id, self::META_STARTS_AT, true ),
							get_option( 'date_format' ) . ' — ' . get_option( 'time_format' )
						)
					)
				);
				break;

			case 'spa_soins':
				$soin_ids = (array) get_post_meta( $post_id, self::META_SOINS, true );
				$titres   = array();

				foreach ( $soin_ids as $soin_id ) {
					$titres[] = Spa_Reservation_Pricing::get_title( (int) $soin_id );
				}

				echo $titres ? esc_html( implode( ', ', $titres ) ) : '—';

				if ( get_post_meta( $post_id, self::META_REQUESTS, true ) ) {
					echo ' <span class="dashicons dashicons-warning" style="color:#e0a800;" title="'
						. esc_attr__( 'Demandes spécifiques', 'spa-reservation' ) . '"></span>';
				}
				break;

			case 'spa_customer':
				$customer = get_post_meta( $post_id, self::META_CUSTOMER, true );
				$name     = is_array( $customer ) && ! empty( $customer['name'] ) ? $customer['name'] : '';
				echo $name ? esc_html( $name ) : '—';
				break;

			case 'spa_total':
				$total = get_post_meta( $post_id, self::META_TOTAL, true );
				echo '' !== $total ? esc_html( number_format_i18n( (float) $total, 2 ) . ' €' ) : '—';
				break;

			case 'spa_status':
				$statuses = self::statuses();
				$status   = get_post_status( $post_id );
				echo isset( $statuses[ $status ] ) ? esc_html( $statuses[ $status ] ) : esc_html( $status );
				break;
		}
	}

	/**
	 * Rend la colonne « Date & créneau » triable.
	 *
	 * @param array $columns Colonnes triables.
	 * @return array
	 */
	public static function sortable_columns( $columns ) {
		$columns['spa_schedule'] = 'spa_schedule';

		return $columns;
	}

	/**
	 * Traduit le tri sur la colonne « Date & créneau » en tri sur la métadonnée.
	 *
	 * @param WP_Query $query Requête d'administration.
	 */
	public static function sort_by_schedule( $query ) {
		if ( ! is_admin() || ! $query->is_main_query() ) {
			return;
		}

		if ( self::POST_TYPE !== $query->get( 'post_type' ) ) {
			return;
		}

		if ( 'spa_schedule' !== $query->get( 'orderby' ) ) {
			return;
		}

		$query->set( 'meta_key', self::META_STARTS_AT );
		$query->set( 'orderby', 'meta_value' );
	}
}

add_filter( 'manage_' . Spa_Reservation_Cpt::POST_TYPE . '_posts_columns', array( 'Spa_Reservation_Cpt', 'manage_columns' ) );
add_action( 'manage_' . Spa_Reservation_Cpt::POST_TYPE . '_posts_custom_column', array( 'Spa_Reservation_Cpt', 'render_column' ), 10, 2 );
add_filter( 'manage_edit-' . Spa_Reservation_Cpt::POST_TYPE . '_sortable_columns', array( 'Spa_Reservation_Cpt', 'sortable_columns' ) );
add_action( 'pre_get_posts', array( 'Spa_Reservation_Cpt', 'sort_by_schedule' ) );
add_filter( 'list_table_primary_column', array( 'Spa_Reservation_Cpt', 'primary_column' ), 10, 0 );
