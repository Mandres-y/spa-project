<?php
/**
 * Gestion des réservations en administration.
 *
 * Une réservation ne se « rédige » pas : elle se lit et change d'état. L'écran
 * d'édition par défaut de WordPress (titre + champs personnalisés) ne convient
 * donc pas — on le remplace par une fiche en lecture et des actions explicites.
 *
 * @package spa-reservation
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fiche de lecture, actions de statut et cohérence des créneaux.
 */
class Spa_Reservation_Admin {

	const ACTION_PARAM = 'spa_reservation_action';
	const NONCE_ACTION = 'spa_reservation_manage';

	/**
	 * Accroche les hooks d'administration et de cycle de vie.
	 */
	public static function init() {
		add_action( 'add_meta_boxes', array( __CLASS__, 'add_meta_boxes' ) );
		add_filter( 'post_row_actions', array( __CLASS__, 'row_actions' ), 10, 2 );
		add_action( 'admin_init', array( __CLASS__, 'handle_action' ) );
		add_action( 'admin_post_spa_reservation_manage', array( __CLASS__, 'handle_form' ) );
		add_action( 'admin_notices', array( __CLASS__, 'notices' ) );

		add_filter( 'bulk_actions-edit-' . Spa_Reservation_Cpt::POST_TYPE, array( __CLASS__, 'bulk_actions' ) );
		add_filter( 'handle_bulk_actions-edit-' . Spa_Reservation_Cpt::POST_TYPE, array( __CLASS__, 'handle_bulk' ), 10, 3 );

		add_action( 'pre_get_posts', array( __CLASS__, 'default_status_query' ) );
		add_filter( 'views_edit-' . Spa_Reservation_Cpt::POST_TYPE, array( __CLASS__, 'filter_views' ) );

		// Le sélecteur de mois filtre sur la date de saisie, pas sur celle du
		// rendez-vous : il induirait en erreur. Remplacé par un filtre de période.
		add_filter( 'disable_months_dropdown', array( __CLASS__, 'disable_months' ), 10, 2 );
		add_action( 'restrict_manage_posts', array( __CLASS__, 'period_filter' ) );
	}

	/**
	 * Cohérence des créneaux, indépendamment de l'interface.
	 *
	 * Volontairement séparé de `init()` : libérer un créneau relève de
	 * l'intégrité des données, pas de l'administration. Une suppression par
	 * WP-CLI, par une tâche planifiée ou par un autre plugin doit produire le
	 * même effet qu'un clic dans le back-office.
	 */
	public static function init_lifecycle() {
		add_action( 'trashed_post', array( __CLASS__, 'on_trash' ) );
		add_action( 'before_delete_post', array( __CLASS__, 'on_delete' ) );
		add_action( 'untrashed_post', array( __CLASS__, 'on_untrash' ) );
	}

	/**
	 * Actions proposées et libellé du bouton correspondant.
	 *
	 * @return array
	 */
	public static function actions() {
		return array(
			'confirm' => array(
				'label'  => __( 'Confirmer', 'spa-reservation' ),
				'status' => Spa_Reservation_Cpt::STATUS_CONFIRMED,
				'class'  => 'button button-primary',
				'done'   => __( 'Réservation confirmée.', 'spa-reservation' ),
			),
			'cancel'  => array(
				'label'  => __( 'Annuler', 'spa-reservation' ),
				'status' => Spa_Reservation_Cpt::STATUS_CANCELLED,
				'class'  => 'button',
				'done'   => __( 'Réservation annulée, le créneau est de nouveau disponible.', 'spa-reservation' ),
			),
			'noshow'  => array(
				'label'  => __( 'Non présentée', 'spa-reservation' ),
				'status' => Spa_Reservation_Cpt::STATUS_NOSHOW,
				'class'  => 'button',
				'done'   => __( 'Réservation marquée comme non présentée.', 'spa-reservation' ),
			),
		);
	}

	/**
	 * Force la liste à couvrir les statuts métier.
	 *
	 * Sans filtre explicite, `wp_edit_posts_query()` laisse `post_status` vide et
	 * WP_Query retombe sur `publish`. Aucune réservation n'étant « publiée »,
	 * l'écran affichait « Aucune réservation trouvée » alors que les compteurs
	 * de statuts, eux, étaient justes.
	 *
	 * @param WP_Query $query Requête d'administration.
	 */
	public static function default_status_query( $query ) {
		if ( ! is_admin() || ! $query->is_main_query() ) {
			return;
		}

		if ( Spa_Reservation_Cpt::POST_TYPE !== $query->get( 'post_type' ) ) {
			return;
		}

		// Un filtre explicite (clic sur « Confirmée », etc.) doit rester prioritaire.
		if ( ! $query->get( 'post_status' ) ) {
			$query->set( 'post_status', array_keys( Spa_Reservation_Cpt::statuses() ) );
		}

		$periode = isset( $_GET['spa_period'] ) ? sanitize_key( wp_unslash( $_GET['spa_period'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		if ( 'next' === $periode || 'past' === $periode ) {
			$query->set(
				'meta_query', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					array(
						'key'     => Spa_Reservation_Cpt::META_STARTS_AT,
						'value'   => current_time( 'mysql' ),
						'compare' => 'next' === $periode ? '>=' : '<',
						'type'    => 'DATETIME',
					),
				)
			);
		}

		// À défaut de tri demandé, l'ordre utile est celui du rendez-vous, pas
		// celui de la saisie.
		if ( ! $query->get( 'orderby' ) || 'date' === $query->get( 'orderby' ) ) {
			$query->set( 'meta_key', Spa_Reservation_Cpt::META_STARTS_AT );
			$query->set( 'orderby', 'meta_value' );
			$query->set( 'order', 'DESC' );
		}
	}

	/**
	 * Retire le filtre « Le mien » : une réservation n'a pas d'auteur au sens
	 * éditorial, tous les gestionnaires voient les mêmes.
	 *
	 * @param array $views Vues proposées.
	 * @return array
	 */
	public static function filter_views( $views ) {
		unset( $views['mine'], $views['publish'], $views['draft'] );

		return $views;
	}

	/**
	 * Désactive le sélecteur de mois sur cet écran.
	 *
	 * @param bool   $disable   Valeur courante.
	 * @param string $post_type Type de contenu.
	 * @return bool
	 */
	public static function disable_months( $disable, $post_type ) {
		return Spa_Reservation_Cpt::POST_TYPE === $post_type ? true : $disable;
	}

	/**
	 * Filtre « à venir / passées », sur la date du rendez-vous.
	 *
	 * @param string $post_type Type de contenu affiché.
	 */
	public static function period_filter( $post_type ) {
		if ( Spa_Reservation_Cpt::POST_TYPE !== $post_type ) {
			return;
		}

		$courant = isset( $_GET['spa_period'] ) ? sanitize_key( wp_unslash( $_GET['spa_period'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		$options = array(
			''     => __( 'Toutes les périodes', 'spa-reservation' ),
			'next' => __( 'À venir', 'spa-reservation' ),
			'past' => __( 'Passées', 'spa-reservation' ),
		);

		echo '<select name="spa_period">';

		foreach ( $options as $value => $label ) {
			printf(
				'<option value="%1$s"%2$s>%3$s</option>',
				esc_attr( $value ),
				selected( $courant, $value, false ),
				esc_html( $label )
			);
		}

		echo '</select>';
	}

	/**
	 * Remplace la boîte des champs personnalisés par une fiche lisible.
	 */
	public static function add_meta_boxes() {
		add_meta_box(
			'spa-reservation-details',
			__( 'Détail de la réservation', 'spa-reservation' ),
			array( __CLASS__, 'render_details' ),
			Spa_Reservation_Cpt::POST_TYPE,
			'normal',
			'high'
		);

		add_meta_box(
			'spa-reservation-actions',
			__( 'Gestion', 'spa-reservation' ),
			array( __CLASS__, 'render_actions' ),
			Spa_Reservation_Cpt::POST_TYPE,
			'side',
			'high'
		);

		add_meta_box(
			'spa-reservation-history',
			__( 'Historique', 'spa-reservation' ),
			array( 'Spa_Reservation_History', 'render' ),
			Spa_Reservation_Cpt::POST_TYPE,
			'normal',
			'default'
		);

		remove_meta_box( 'postcustom', Spa_Reservation_Cpt::POST_TYPE, 'normal' );
	}

	/**
	 * Fiche de lecture.
	 *
	 * @param WP_Post $post Réservation.
	 */
	public static function render_details( $post ) {
		$customer = get_post_meta( $post->ID, Spa_Reservation_Cpt::META_CUSTOMER, true );
		$customer = is_array( $customer ) ? $customer : array();
		$soin_ids = (array) get_post_meta( $post->ID, Spa_Reservation_Cpt::META_SOINS, true );
		$requests = (string) get_post_meta( $post->ID, Spa_Reservation_Cpt::META_REQUESTS, true );
		$total    = get_post_meta( $post->ID, Spa_Reservation_Cpt::META_TOTAL, true );
		$method   = (string) get_post_meta( $post->ID, '_spa_payment_method', true );
		?>
		<table class="widefat striped" style="border:0;">
			<tbody>
				<tr>
					<th style="width:12rem;"><?php esc_html_e( 'Créneau', 'spa-reservation' ); ?></th>
					<td>
						<strong><?php echo esc_html( spa_reservation_format_datetime( get_post_meta( $post->ID, Spa_Reservation_Cpt::META_STARTS_AT, true ), 'l j F Y — H:i' ) ); ?></strong>
						<?php
						$ends = get_post_meta( $post->ID, Spa_Reservation_Cpt::META_ENDS_AT, true );

						if ( $ends ) {
							printf(
								' <span class="description">%s %s</span>',
								esc_html__( 'jusqu\'à', 'spa-reservation' ),
								esc_html( spa_reservation_format_datetime( $ends, 'H:i' ) )
							);
						}
						?>
					</td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Client', 'spa-reservation' ); ?></th>
					<td>
						<?php echo esc_html( isset( $customer['name'] ) ? $customer['name'] : '—' ); ?>
						<?php if ( ! empty( $customer['email'] ) ) : ?>
							<br><a href="<?php echo esc_url( 'mailto:' . $customer['email'] ); ?>"><?php echo esc_html( $customer['email'] ); ?></a>
						<?php endif; ?>
						<?php if ( ! empty( $customer['phone'] ) ) : ?>
							<br><a href="<?php echo esc_url( 'tel:' . preg_replace( '/\s+/', '', $customer['phone'] ) ); ?>"><?php echo esc_html( $customer['phone'] ); ?></a>
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Soins', 'spa-reservation' ); ?></th>
					<td>
						<?php if ( $soin_ids ) : ?>
							<ul style="margin:0;">
								<?php foreach ( $soin_ids as $soin_id ) : ?>
									<li>
										<?php echo esc_html( Spa_Reservation_Pricing::get_title( (int) $soin_id ) ); ?>
										<span class="description">
											<?php
											printf(
												/* translators: 1 : durée en minutes, 2 : prix. */
												esc_html__( '— %1$d min, %2$s €', 'spa-reservation' ),
												(int) Spa_Reservation_Pricing::get_duration( (int) $soin_id ),
												esc_html( number_format_i18n( Spa_Reservation_Pricing::get_price( (int) $soin_id ), 2 ) )
											);
											?>
										</span>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php else : ?>
							—
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Total', 'spa-reservation' ); ?></th>
					<td><strong><?php echo '' !== $total ? esc_html( number_format_i18n( (float) $total, 2 ) . ' €' ) : '—'; ?></strong>
						<?php if ( $method ) : ?>
							<span class="description">— <?php echo esc_html( $method ); ?></span>
						<?php endif; ?>
					</td>
				</tr>
				<?php if ( $requests ) : ?>
					<tr>
						<th><?php esc_html_e( 'Demandes spécifiques', 'spa-reservation' ); ?></th>
						<td style="background:#fff8e5;">
							<span class="dashicons dashicons-warning" style="color:#e0a800;" aria-hidden="true"></span>
							<?php echo nl2br( esc_html( $requests ) ); ?>
							<p class="description" style="margin:.4rem 0 0;">
								<?php
								printf(
									/* translators: %d : durée de conservation en mois. */
									esc_html__( 'Donnée sensible, effacée automatiquement après %d mois.', 'spa-reservation' ),
									(int) spa_reservation_get_setting( 'health_purge_months' )
								);
								?>
							</p>
						</td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
		<?php
	}

	/**
	 * Changement d'état, avec motif et notification.
	 *
	 * Un formulaire plutôt que de simples liens : le motif d'annulation et le
	 * choix de prévenir le client se saisissent avant l'action, pas après.
	 *
	 * @param WP_Post $post Réservation.
	 */
	public static function render_actions( $post ) {
		$statuses = Spa_Reservation_Cpt::statuses();
		$current  = get_post_status( $post->ID );

		printf(
			'<p><strong>%s</strong><br>%s</p>',
			esc_html__( 'Statut actuel', 'spa-reservation' ),
			esc_html( isset( $statuses[ $current ] ) ? $statuses[ $current ] : $current )
		);
		?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="spa_reservation_manage">
			<input type="hidden" name="post" value="<?php echo (int) $post->ID; ?>">
			<?php wp_nonce_field( self::NONCE_ACTION ); ?>

			<p>
				<label for="spa-reason"><?php esc_html_e( 'Motif (facultatif)', 'spa-reservation' ); ?></label>
				<textarea
					id="spa-reason"
					name="reason"
					rows="2"
					class="widefat"
					placeholder="<?php esc_attr_e( 'Repris dans l\'email au client et conservé dans l\'historique.', 'spa-reservation' ); ?>"></textarea>
			</p>

			<p>
				<label>
					<input type="checkbox" name="notify" value="1" checked>
					<?php esc_html_e( 'Prévenir le client par email', 'spa-reservation' ); ?>
				</label>
			</p>

			<p>
				<?php
				foreach ( self::actions() as $key => $action ) {
					if ( $action['status'] === $current ) {
						continue;
					}

					printf(
						'<button type="submit" name="%1$s" value="%2$s" class="%3$s" style="margin:0 .3rem .3rem 0;">%4$s</button>',
						esc_attr( self::ACTION_PARAM ),
						esc_attr( $key ),
						esc_attr( $action['class'] ),
						esc_html( $action['label'] )
					);
				}
				?>
			</p>
		</form>

		<p class="description">
			<?php esc_html_e( 'Annuler libère immédiatement le créneau : il redevient réservable en ligne. « Non présentée » ne le libère pas et n\'envoie aucun email.', 'spa-reservation' ); ?>
		</p>
		<?php
	}

	/**
	 * URL signée d'une action.
	 *
	 * @param int    $post_id Réservation.
	 * @param string $action  Clé d'action.
	 * @return string
	 */
	private static function action_url( $post_id, $action ) {
		return wp_nonce_url(
			add_query_arg(
				array(
					self::ACTION_PARAM => $action,
					'post'             => (int) $post_id,
				),
				admin_url( 'edit.php?post_type=' . Spa_Reservation_Cpt::POST_TYPE )
			),
			self::NONCE_ACTION
		);
	}

	/**
	 * Ajoute les actions rapides dans la liste et retire celles qui n'ont
	 * pas de sens (aperçu public, modification rapide du titre).
	 *
	 * @param array   $actions Actions existantes.
	 * @param WP_Post $post    Contenu.
	 * @return array
	 */
	public static function row_actions( $actions, $post ) {
		if ( Spa_Reservation_Cpt::POST_TYPE !== $post->post_type ) {
			return $actions;
		}

		unset( $actions['view'], $actions['inline hide-if-no-js'] );

		$current = get_post_status( $post->ID );
		$ajouts  = array();

		foreach ( self::actions() as $key => $action ) {
			if ( $action['status'] === $current ) {
				continue;
			}

			$ajouts[ 'spa_' . $key ] = sprintf(
				'<a href="%s">%s</a>',
				esc_url( self::action_url( $post->ID, $key ) ),
				esc_html( $action['label'] )
			);
		}

		return array_merge( $ajouts, $actions );
	}

	/**
	 * Traite une action de statut.
	 */
	public static function handle_action() {
		if ( ! isset( $_GET[ self::ACTION_PARAM ], $_GET['post'] ) ) {
			return;
		}

		$action  = sanitize_key( wp_unslash( $_GET[ self::ACTION_PARAM ] ) );
		$post_id = (int) $_GET['post'];
		$actions = self::actions();

		if ( ! isset( $actions[ $action ] ) ) {
			return;
		}

		check_admin_referer( self::NONCE_ACTION );

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			wp_die( esc_html__( 'Vous n\'avez pas l\'autorisation de modifier cette réservation.', 'spa-reservation' ) );
		}

		// Action rapide depuis la liste : pas de motif saisi, et on prévient le
		// client par défaut — c'est le comportement attendu d'une validation.
		self::apply_status( $post_id, $actions[ $action ]['status'], '', true );

		wp_safe_redirect(
			add_query_arg(
				'spa_reservation_done',
				$action,
				admin_url( 'edit.php?post_type=' . Spa_Reservation_Cpt::POST_TYPE )
			)
		);
		exit;
	}

	/**
	 * Traite le formulaire de la fiche (motif + notification).
	 */
	public static function handle_form() {
		$action  = isset( $_POST[ self::ACTION_PARAM ] ) ? sanitize_key( wp_unslash( $_POST[ self::ACTION_PARAM ] ) ) : '';
		$post_id = isset( $_POST['post'] ) ? (int) $_POST['post'] : 0;
		$actions = self::actions();

		check_admin_referer( self::NONCE_ACTION );

		if ( ! isset( $actions[ $action ] ) || ! $post_id ) {
			wp_safe_redirect( admin_url( 'edit.php?post_type=' . Spa_Reservation_Cpt::POST_TYPE ) );
			exit;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			wp_die( esc_html__( 'Vous n\'avez pas l\'autorisation de modifier cette réservation.', 'spa-reservation' ) );
		}

		$reason = isset( $_POST['reason'] ) ? sanitize_textarea_field( wp_unslash( $_POST['reason'] ) ) : '';
		$notify = ! empty( $_POST['notify'] );

		self::apply_status( $post_id, $actions[ $action ]['status'], $reason, $notify );

		wp_safe_redirect(
			add_query_arg(
				'spa_reservation_done',
				$action,
				get_edit_post_link( $post_id, '' )
			)
		);
		exit;
	}

	/**
	 * Applique un statut, met les créneaux en cohérence, journalise et notifie.
	 *
	 * @param int    $post_id Réservation.
	 * @param string $status  Statut cible.
	 * @param string $reason  Motif éventuel, conservé dans l'historique.
	 * @param bool   $notify  Prévenir le client par email.
	 */
	public static function apply_status( $post_id, $status, $reason = '', $notify = false ) {
		$post_id = (int) $post_id;

		if ( get_post_status( $post_id ) === $status ) {
			return;
		}

		wp_update_post(
			array(
				'ID'          => $post_id,
				'post_status' => $status,
			)
		);

		// Une réservation annulée rend sa place. Une « non présentée », non : le
		// créneau a bien été consommé, et le libérer fausserait l'historique.
		if ( Spa_Reservation_Cpt::STATUS_CANCELLED === $status ) {
			Spa_Reservation_Availability::release_reservation( $post_id );
		}

		$evenements = array(
			Spa_Reservation_Cpt::STATUS_CONFIRMED => Spa_Reservation_History::EVENT_CONFIRMED,
			Spa_Reservation_Cpt::STATUS_CANCELLED => Spa_Reservation_History::EVENT_CANCELLED,
			Spa_Reservation_Cpt::STATUS_NOSHOW    => Spa_Reservation_History::EVENT_NOSHOW,
		);

		if ( isset( $evenements[ $status ] ) ) {
			Spa_Reservation_History::log( $post_id, $evenements[ $status ], $reason );
		}

		if ( $notify && Spa_Reservation_Mailer::send_status_change( $post_id, $status, $reason ) ) {
			Spa_Reservation_History::log( $post_id, Spa_Reservation_History::EVENT_NOTIFIED );
		}
	}

	/**
	 * Actions groupées disponibles.
	 *
	 * @param array $actions Actions existantes.
	 * @return array
	 */
	public static function bulk_actions( $actions ) {
		unset( $actions['edit'] );

		$actions['spa_confirm'] = __( 'Confirmer', 'spa-reservation' );
		$actions['spa_cancel']  = __( 'Annuler', 'spa-reservation' );

		return $actions;
	}

	/**
	 * Traite les actions groupées.
	 *
	 * @param string $redirect URL de retour.
	 * @param string $doaction Action demandée.
	 * @param array  $ids      Contenus sélectionnés.
	 * @return string
	 */
	public static function handle_bulk( $redirect, $doaction, $ids ) {
		$map = array(
			'spa_confirm' => Spa_Reservation_Cpt::STATUS_CONFIRMED,
			'spa_cancel'  => Spa_Reservation_Cpt::STATUS_CANCELLED,
		);

		if ( ! isset( $map[ $doaction ] ) ) {
			return $redirect;
		}

		$traites = 0;

		foreach ( $ids as $id ) {
			if ( ! current_user_can( 'edit_post', $id ) ) {
				continue;
			}

			self::apply_status( (int) $id, $map[ $doaction ] );
			$traites++;
		}

		return add_query_arg( 'spa_reservation_bulk', $traites, $redirect );
	}

	/**
	 * Messages de retour.
	 */
	public static function notices() {
		$screen = get_current_screen();

		if ( ! $screen || Spa_Reservation_Cpt::POST_TYPE !== $screen->post_type ) {
			return;
		}

		if ( isset( $_GET['spa_reservation_done'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$action  = sanitize_key( wp_unslash( $_GET['spa_reservation_done'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$actions = self::actions();

			if ( isset( $actions[ $action ] ) ) {
				printf(
					'<div class="notice notice-success is-dismissible"><p>%s</p></div>',
					esc_html( $actions[ $action ]['done'] )
				);
			}
		}

		if ( isset( $_GET['spa_reservation_bulk'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$nb = (int) $_GET['spa_reservation_bulk']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

			printf(
				'<div class="notice notice-success is-dismissible"><p>%s</p></div>',
				esc_html(
					sprintf(
						/* translators: %d : nombre de réservations traitées. */
						_n( '%d réservation mise à jour.', '%d réservations mises à jour.', $nb, 'spa-reservation' ),
						$nb
					)
				)
			);
		}

		if ( isset( $_GET['spa_reservation_conflict'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			printf(
				'<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
				esc_html__(
					'Le créneau de cette réservation a été repris entre-temps : elle a été restaurée avec le statut « Annulée ». Recontactez le client pour convenir d\'une nouvelle date.',
					'spa-reservation'
				)
			);
		}
	}

	/**
	 * Mise à la corbeille : la réservation n'est plus active, le créneau
	 * redevient disponible.
	 *
	 * @param int $post_id Contenu.
	 */
	public static function on_trash( $post_id ) {
		if ( Spa_Reservation_Cpt::POST_TYPE === get_post_type( $post_id ) ) {
			Spa_Reservation_Availability::release_reservation( $post_id );
			Spa_Reservation_History::log( $post_id, Spa_Reservation_History::EVENT_TRASHED );
		}
	}

	/**
	 * Suppression définitive.
	 *
	 * @param int $post_id Contenu.
	 */
	public static function on_delete( $post_id ) {
		if ( Spa_Reservation_Cpt::POST_TYPE === get_post_type( $post_id ) ) {
			Spa_Reservation_Availability::release_reservation( $post_id );
		}
	}

	/**
	 * Restauration : on tente de reprendre le créneau. S'il a été repris, la
	 * réservation est restaurée en « Annulée » plutôt que de créer un doublon
	 * silencieux sur le planning.
	 *
	 * @param int $post_id Contenu.
	 */
	public static function on_untrash( $post_id ) {
		if ( Spa_Reservation_Cpt::POST_TYPE !== get_post_type( $post_id ) ) {
			return;
		}

		if ( Spa_Reservation_Availability::reacquire_reservation( $post_id ) ) {
			Spa_Reservation_History::log( $post_id, Spa_Reservation_History::EVENT_RESTORED );

			return;
		}

		Spa_Reservation_History::log(
			$post_id,
			Spa_Reservation_History::EVENT_CONFLICT,
			__( 'Restaurée en « Annulée » : le créneau avait été repris.', 'spa-reservation' )
		);

		wp_update_post(
			array(
				'ID'          => (int) $post_id,
				'post_status' => Spa_Reservation_Cpt::STATUS_CANCELLED,
			)
		);

		add_filter(
			'redirect_post_location',
			static function ( $location ) {
				return add_query_arg( 'spa_reservation_conflict', 1, $location );
			}
		);
	}
}
