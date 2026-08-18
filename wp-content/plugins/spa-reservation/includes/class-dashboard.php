<?php
/**
 * Tableau de bord des réservations.
 *
 * La liste native du CPT sert à la recherche et à l'édition ; cet écran répond à
 * la seule question qui se pose tous les matins à l'accueil : qui vient
 * aujourd'hui, et qui vient ensuite.
 *
 * @package spa-reservation
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Écran « Tableau de bord » sous le menu Réservations.
 */
class Spa_Reservation_Dashboard {

	const PAGE_SLUG = 'spa-reservation-dashboard';

	/**
	 * Accroche le menu.
	 */
	public static function init() {
		// Priorité avancée pour que le tableau de bord précède les réglages dans
		// le sous-menu : c'est l'écran ouvert tous les jours, pas l'autre.
		add_action( 'admin_menu', array( __CLASS__, 'add_page' ), 9 );
	}

	/**
	 * Ajoute le sous-menu, en première position.
	 */
	public static function add_page() {
		add_submenu_page(
			'edit.php?post_type=' . Spa_Reservation_Cpt::POST_TYPE,
			__( 'Tableau de bord des réservations', 'spa-reservation' ),
			__( 'Tableau de bord', 'spa-reservation' ),
			'edit_posts',
			self::PAGE_SLUG,
			array( __CLASS__, 'render_page' )
		);
	}

	/**
	 * Réservations d'une plage de dates.
	 *
	 * @param string $from Début inclus, format MySQL.
	 * @param string $to   Fin exclue, format MySQL.
	 * @return WP_Post[]
	 */
	private static function fetch( $from, $to ) {
		return get_posts(
			array(
				'post_type'      => Spa_Reservation_Cpt::POST_TYPE,
				'post_status'    => array_keys( Spa_Reservation_Cpt::statuses() ),
				'posts_per_page' => 100,
				'no_found_rows'  => true,
				'meta_key'       => Spa_Reservation_Cpt::META_STARTS_AT, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'orderby'        => 'meta_value',
				'order'          => 'ASC',
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array(
						'key'     => Spa_Reservation_Cpt::META_STARTS_AT,
						'value'   => array( $from, $to ),
						'compare' => 'BETWEEN',
						'type'    => 'DATETIME',
					),
				),
			)
		);
	}

	/**
	 * Rend un tableau de réservations.
	 *
	 * @param WP_Post[] $reservations Réservations.
	 * @param string    $empty        Message si la liste est vide.
	 */
	private static function render_table( $reservations, $empty ) {
		if ( ! $reservations ) {
			echo '<p class="description">' . esc_html( $empty ) . '</p>';

			return;
		}

		$statuses  = Spa_Reservation_Cpt::statuses();
		$limit     = (int) spa_reservation_get_setting( 'free_reschedule_hours' );
		$threshold = current_datetime()->modify( '+' . $limit . ' hours' );
		?>
		<table class="wp-list-table widefat striped">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Créneau', 'spa-reservation' ); ?></th>
					<th><?php esc_html_e( 'Client', 'spa-reservation' ); ?></th>
					<th><?php esc_html_e( 'Soins', 'spa-reservation' ); ?></th>
					<th><?php esc_html_e( 'Montant', 'spa-reservation' ); ?></th>
					<th><?php esc_html_e( 'Statut', 'spa-reservation' ); ?></th>
					<th><?php esc_html_e( 'Report gratuit', 'spa-reservation' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $reservations as $reservation ) : ?>
					<?php
					$starts_at = get_post_meta( $reservation->ID, Spa_Reservation_Cpt::META_STARTS_AT, true );
					$customer  = get_post_meta( $reservation->ID, Spa_Reservation_Cpt::META_CUSTOMER, true );
					$soin_ids  = (array) get_post_meta( $reservation->ID, Spa_Reservation_Cpt::META_SOINS, true );
					$total     = get_post_meta( $reservation->ID, Spa_Reservation_Cpt::META_TOTAL, true );
					$requests  = (string) get_post_meta( $reservation->ID, Spa_Reservation_Cpt::META_REQUESTS, true );
					$status    = get_post_status( $reservation->ID );

					$titles = array();

					foreach ( $soin_ids as $soin_id ) {
						$titles[] = get_the_title( (int) $soin_id );
					}

					$start_date = spa_reservation_datetime( $starts_at );

					// Une réservation annulée ou non honorée ne se reporte plus :
					// afficher « Possible » y serait absurde.
					$terminee = in_array(
						$status,
						array( Spa_Reservation_Cpt::STATUS_CANCELLED, Spa_Reservation_Cpt::STATUS_NOSHOW ),
						true
					);

					$reschedulable = ! $terminee && $start_date && $start_date > $threshold;
					?>
					<tr>
						<td>
							<strong>
								<a href="<?php echo esc_url( (string) get_edit_post_link( $reservation->ID ) ); ?>">
									<?php echo esc_html( spa_reservation_format_datetime( $starts_at ) ); ?>
								</a>
							</strong>
						</td>
						<td>
							<?php echo esc_html( is_array( $customer ) && isset( $customer['name'] ) ? $customer['name'] : '—' ); ?>
							<?php if ( is_array( $customer ) && ! empty( $customer['phone'] ) ) : ?>
								<br><small><?php echo esc_html( $customer['phone'] ); ?></small>
							<?php endif; ?>
						</td>
						<td>
							<?php echo esc_html( $titles ? implode( ', ', $titles ) : '—' ); ?>
							<?php if ( $requests ) : ?>
								<br><span class="dashicons dashicons-warning" style="color:#e0a800;" aria-hidden="true"></span>
								<small><?php esc_html_e( 'Demandes spécifiques', 'spa-reservation' ); ?></small>
							<?php endif; ?>
						</td>
						<td><?php echo '' !== $total ? esc_html( number_format_i18n( (float) $total, 2 ) . ' €' ) : '—'; ?></td>
						<td><?php echo isset( $statuses[ $status ] ) ? esc_html( $statuses[ $status ] ) : esc_html( $status ); ?></td>
						<td><?php echo $reschedulable ? esc_html__( 'Possible', 'spa-reservation' ) : esc_html__( 'Dépassé', 'spa-reservation' ); ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<?php
	}

	/**
	 * Rend l'écran.
	 */
	public static function render_page() {
		if ( ! current_user_can( 'edit_posts' ) ) {
			return;
		}

		$today    = current_datetime()->setTime( 0, 0 );
		$tomorrow = $today->modify( '+1 day' );
		$horizon  = $today->modify( '+' . (int) spa_reservation_get_setting( 'booking_window_days' ) . ' days' );
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

			<h2><?php esc_html_e( "Aujourd'hui", 'spa-reservation' ); ?></h2>
			<?php
			self::render_table(
				self::fetch( $today->format( 'Y-m-d H:i:s' ), $tomorrow->format( 'Y-m-d H:i:s' ) ),
				__( 'Aucune réservation aujourd\'hui.', 'spa-reservation' )
			);
			?>

			<h2 style="margin-top:2rem;"><?php esc_html_e( 'À venir', 'spa-reservation' ); ?></h2>
			<?php
			self::render_table(
				self::fetch( $tomorrow->format( 'Y-m-d H:i:s' ), $horizon->format( 'Y-m-d H:i:s' ) ),
				__( 'Aucune réservation à venir.', 'spa-reservation' )
			);
			?>
		</div>
		<?php
	}
}
