<?php
/**
 * Rendu du tunnel de réservation.
 *
 * Reprend la structure de `maquette/reservation.html` — mêmes identifiants et
 * mêmes classes, pour réutiliser telle quelle la feuille de style du thème — mais
 * la liste des soins vient du CPT et l'étape de paiement est pilotée par les
 * moyens de paiement déclarés.
 *
 * @package spa-reservation
 *
 * @var array                                   $catalogue Soins proposables.
 * @var Spa_Reservation_Gateway_Interface|null  $gateway   Moyen de paiement retenu.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<?php
// Le `page-hero` du thème porte le décalage qui compense la navbar `fixed-top`.
// Sans lui, le tunnel passe sous la barre de navigation.
?>
<header class="page-hero" aria-label="<?php esc_attr_e( 'Titre de page', 'spa-reservation' ); ?>">
	<div class="container">
		<span class="section-eyebrow"><?php esc_html_e( 'Réservation en ligne', 'spa-reservation' ); ?></span>
		<h1 class="section-title"><?php esc_html_e( 'Réservez votre moment de détente', 'spa-reservation' ); ?></h1>
		<p class="section-lead"><?php esc_html_e( 'Choisissez vos soins et votre créneau : votre place est bloquée immédiatement.', 'spa-reservation' ); ?></p>
	</div>
</header>

<section class="section pt-4" id="resa" aria-label="<?php esc_attr_e( 'Tunnel de réservation', 'spa-reservation' ); ?>">
	<div class="container" style="max-width: 56rem;">

		<div class="resa-overlay" id="resa-overlay" role="status" aria-live="polite">
			<span class="resa-spinner" aria-hidden="true"></span>
			<p id="resa-overlay-text"></p>
		</div>

		<div id="resa-tunnel">
			<ol class="stepper list-unstyled mb-5" aria-label="<?php esc_attr_e( 'Étapes de la réservation', 'spa-reservation' ); ?>">
				<li class="step is-active" data-etape="1"><span class="step-num">1</span><?php esc_html_e( 'Soins', 'spa-reservation' ); ?></li>
				<li class="step" data-etape="2"><span class="step-num">2</span><?php esc_html_e( 'Date &amp; créneau', 'spa-reservation' ); ?></li>
				<li class="step" data-etape="3"><span class="step-num">3</span><?php esc_html_e( 'Vos coordonnées', 'spa-reservation' ); ?></li>
				<li class="step" data-etape="4"><span class="step-num">4</span><?php esc_html_e( 'Confirmation', 'spa-reservation' ); ?></li>
			</ol>

			<!-- Étape 1 : soins -->
			<div class="resa-panel is-active" data-etape="1">
				<h2 class="h4 mb-1"><?php esc_html_e( 'Sélectionnez un ou plusieurs soins', 'spa-reservation' ); ?></h2>

				<?php if ( empty( $catalogue ) ) : ?>
					<p class="soin-meta mb-4"><?php esc_html_e( 'Aucun soin n\'est proposé à la réservation pour le moment.', 'spa-reservation' ); ?></p>
				<?php else : ?>
					<p class="soin-meta mb-4"><?php esc_html_e( 'La durée totale détermine les créneaux qui vous seront proposés.', 'spa-reservation' ); ?></p>

					<div class="list-group mb-3">
						<?php foreach ( $catalogue as $soin ) : ?>
							<label class="list-group-item d-flex gap-3 align-items-center">
								<input
									class="form-check-input flex-shrink-0"
									type="checkbox"
									name="soin"
									value="<?php echo esc_attr( $soin['id'] ); ?>"
									data-slug="<?php echo esc_attr( $soin['slug'] ); ?>">
								<span class="flex-grow-1">
									<?php echo esc_html( $soin['title'] ); ?>
									<small class="text-muted">
										<?php
										printf(
											/* translators: %d : durée du soin en minutes. */
											esc_html__( '— %d min', 'spa-reservation' ),
											(int) $soin['duration']
										);
										?>
									</small>
								</span>
								<strong><?php echo esc_html( number_format_i18n( $soin['price'], 0 ) ); ?> €</strong>
							</label>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<p class="text-danger d-none resa-erreur" role="alert"></p>
				<div class="d-flex justify-content-end">
					<button class="btn btn-lumeo" type="button" data-suivant<?php disabled( empty( $catalogue ) ); ?>>
						<?php esc_html_e( 'Continuer', 'spa-reservation' ); ?><i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
					</button>
				</div>
			</div>

			<!-- Étape 2 : date et créneau -->
			<div class="resa-panel" data-etape="2">
				<h2 class="h4 mb-1"><?php esc_html_e( 'Choisissez votre date et votre créneau', 'spa-reservation' ); ?></h2>
				<p class="soin-meta mb-4"><?php esc_html_e( 'Les disponibilités affichées tiennent compte de la durée de vos soins.', 'spa-reservation' ); ?></p>

				<div class="card card-lumeo p-3 p-md-4 mb-4">
					<div class="mb-4">
						<label class="form-label" for="resa-date"><?php esc_html_e( 'Date souhaitée', 'spa-reservation' ); ?></label>
						<select class="form-select" id="resa-date">
							<option value="" selected><?php esc_html_e( '— Sélectionner une date —', 'spa-reservation' ); ?></option>
						</select>
					</div>
					<fieldset>
						<legend class="form-label fs-6"><?php esc_html_e( 'Créneaux disponibles', 'spa-reservation' ); ?></legend>
						<div id="resa-creneaux" aria-live="polite"></div>
					</fieldset>
				</div>

				<p class="text-danger d-none resa-erreur" role="alert"></p>
				<div class="d-flex justify-content-between">
					<button class="btn btn-lumeo-outline" type="button" data-precedent><i class="bi bi-arrow-left me-2" aria-hidden="true"></i><?php esc_html_e( 'Retour', 'spa-reservation' ); ?></button>
					<button class="btn btn-lumeo" type="button" data-suivant><?php esc_html_e( 'Continuer', 'spa-reservation' ); ?><i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></button>
				</div>
			</div>

			<!-- Étape 3 : coordonnées -->
			<div class="resa-panel" data-etape="3">
				<h2 class="h4 mb-1"><?php esc_html_e( 'Vos coordonnées', 'spa-reservation' ); ?></h2>
				<p class="soin-meta mb-4" id="resa-hold-info" aria-live="polite"></p>

				<form class="card card-lumeo p-3 p-md-4 mb-4" id="resa-form-client" novalidate>
					<div class="row g-3">
						<div class="col-md-6">
							<label class="form-label" for="client-nom"><?php esc_html_e( 'Nom complet *', 'spa-reservation' ); ?></label>
							<input class="form-control" type="text" id="client-nom" required autocomplete="name">
							<div class="invalid-feedback"><?php esc_html_e( 'Merci d\'indiquer votre nom.', 'spa-reservation' ); ?></div>
						</div>
						<div class="col-md-6">
							<label class="form-label" for="client-email"><?php esc_html_e( 'Email *', 'spa-reservation' ); ?></label>
							<input class="form-control" type="email" id="client-email" required autocomplete="email">
							<div class="invalid-feedback"><?php esc_html_e( 'Merci d\'indiquer un email valide (la confirmation y sera envoyée).', 'spa-reservation' ); ?></div>
						</div>
						<div class="col-md-6">
							<label class="form-label" for="client-tel"><?php esc_html_e( 'Téléphone *', 'spa-reservation' ); ?></label>
							<input class="form-control" type="tel" id="client-tel" required autocomplete="tel" pattern="[0-9+ ]{6,20}">
							<div class="invalid-feedback"><?php esc_html_e( 'Merci d\'indiquer un numéro de téléphone valide.', 'spa-reservation' ); ?></div>
						</div>
						<div class="col-12">
							<label class="form-label" for="client-demandes">
								<?php esc_html_e( 'Demandes spécifiques', 'spa-reservation' ); ?>
								<span class="fw-normal text-muted"><?php esc_html_e( '(optionnel)', 'spa-reservation' ); ?></span>
							</label>
							<textarea class="form-control" id="client-demandes" rows="3" placeholder="<?php esc_attr_e( 'Allergies, femme enceinte, préférence d\'intensité du massage…', 'spa-reservation' ); ?>"></textarea>
							<div class="form-text">
								<?php
								printf(
									/* translators: %d : durée de conservation en mois. */
									esc_html__( 'Ces informations sont transmises à votre praticien et effacées automatiquement après %d mois.', 'spa-reservation' ),
									(int) spa_reservation_get_setting( 'health_purge_months' )
								);
								?>
							</div>
						</div>
					</div>
				</form>

				<p class="text-danger d-none resa-erreur" role="alert"></p>
				<div class="d-flex justify-content-between">
					<button class="btn btn-lumeo-outline" type="button" data-precedent><i class="bi bi-arrow-left me-2" aria-hidden="true"></i><?php esc_html_e( 'Retour', 'spa-reservation' ); ?></button>
					<button class="btn btn-lumeo" type="button" data-suivant><?php esc_html_e( 'Continuer', 'spa-reservation' ); ?><i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></button>
				</div>
			</div>

			<!-- Étape 4 : récapitulatif et règlement -->
			<div class="resa-panel" data-etape="4">
				<h2 class="h4 mb-4"><?php esc_html_e( 'Récapitulatif &amp; confirmation', 'spa-reservation' ); ?></h2>
				<div class="row g-4">
					<div class="col-lg-6">
						<div class="card card-lumeo p-3 p-md-4 h-100">
							<h3 class="h6 text-uppercase" style="letter-spacing:.08em;"><?php esc_html_e( 'Votre réservation', 'spa-reservation' ); ?></h3>
							<ul class="list-group list-group-flush mb-3" id="recap-soins"></ul>
							<p class="mb-1"><i class="bi bi-calendar3 me-2" aria-hidden="true"></i><span id="recap-date">—</span></p>
							<p class="mb-3"><i class="bi bi-person me-2" aria-hidden="true"></i><span id="recap-client">—</span></p>
							<p class="d-flex justify-content-between border-top pt-3 mb-0">
								<strong><?php esc_html_e( 'Total', 'spa-reservation' ); ?></strong><span class="soin-prix" id="recap-total">0 €</span>
							</p>
						</div>
					</div>
					<div class="col-lg-6">
						<form class="card card-lumeo p-3 p-md-4 h-100" id="resa-form-paiement" novalidate>
							<h3 class="h6 text-uppercase" style="letter-spacing:.08em;">
								<?php echo $gateway ? esc_html( $gateway->get_label() ) : esc_html__( 'Règlement', 'spa-reservation' ); ?>
								<i class="bi bi-shield-lock ms-1" aria-hidden="true"></i>
							</h3>

							<div class="flex-grow-1 mb-3">
								<?php
								if ( $gateway ) {
									$gateway->render_fields();
								} else {
									echo '<p class="text-danger mb-0">' . esc_html__( 'Aucun moyen de règlement n\'est configuré. Merci de contacter le spa.', 'spa-reservation' ) . '</p>';
								}
								?>
							</div>

							<p class="text-danger d-none resa-erreur" role="alert"></p>

							<button class="btn btn-lumeo w-100" type="submit"<?php disabled( ! $gateway ); ?>>
								<i class="bi bi-check2-circle me-2" aria-hidden="true"></i><?php esc_html_e( 'Confirmer ma réservation', 'spa-reservation' ); ?>
							</button>
						</form>
					</div>
				</div>
				<div class="d-flex justify-content-start mt-4">
					<button class="btn btn-lumeo-outline" type="button" data-precedent><i class="bi bi-arrow-left me-2" aria-hidden="true"></i><?php esc_html_e( 'Retour', 'spa-reservation' ); ?></button>
				</div>
			</div>
		</div>

		<!-- Confirmation -->
		<div class="d-none text-center" id="resa-confirmation">
			<div class="card card-lumeo p-4 p-md-5">
				<div class="icon-circle mx-auto mb-3" style="width:4.5rem;height:4.5rem;font-size:2rem;"><i class="bi bi-check-lg" aria-hidden="true"></i></div>
				<h2 class="section-title"><?php esc_html_e( 'Réservation enregistrée', 'spa-reservation' ); ?></h2>
				<p class="section-lead mx-auto mb-1">
					<?php esc_html_e( 'Nous vous attendons le', 'spa-reservation' ); ?> <strong id="conf-date"></strong>.
				</p>
				<p class="section-lead mx-auto" id="conf-message"></p>
				<p class="soin-meta">
					<?php
					printf(
						/* translators: %d : nombre d'heures avant le rendez-vous. */
						esc_html__( 'Report gratuit jusqu\'à %d h avant votre venue.', 'spa-reservation' ),
						(int) spa_reservation_get_setting( 'free_reschedule_hours' )
					);
					?>
				</p>
				<div class="d-flex justify-content-center gap-3 mt-3 flex-wrap">
					<a class="btn btn-lumeo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Retour à l\'accueil', 'spa-reservation' ); ?></a>
				</div>
			</div>
		</div>

	</div>
</section>
