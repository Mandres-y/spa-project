<?php
/**
 * Le template des pages 404 (contenu introuvable).
 *
 * @link https://developer.wordpress.org/themes/template-files-section/basic-template-files/#404-error-page
 *
 * @package spa
 */

get_header();

$spa_contact_page = get_page_by_path( 'contact' );
$spa_galerie_page = get_page_by_path( 'galerie' );

$spa_raccourcis = array(
	array(
		'icon'  => 'bi-flower1',
		'title' => __( 'Nos soins', 'spa' ),
		'text'  => __( 'Massages, soins du visage et du corps, rituels signature.', 'spa' ),
		'url'   => get_post_type_archive_link( 'soin' ),
	),
	array(
		'icon'  => 'bi-gift',
		'title' => __( 'Offres & forfaits', 'spa' ),
		'text'  => __( 'Formules duo, journée détente et offres saisonnières.', 'spa' ),
		'url'   => get_post_type_archive_link( 'offre' ),
	),
	array(
		'icon'  => 'bi-images',
		'title' => __( 'La galerie', 'spa' ),
		'text'  => __( 'Piscine, hammam, sauna : découvrez nos espaces en images.', 'spa' ),
		'url'   => $spa_galerie_page ? get_permalink( $spa_galerie_page ) : '',
	),
	array(
		'icon'  => 'bi-envelope',
		'title' => __( 'Nous contacter', 'spa' ),
		'text'  => __( 'Une question sur un soin ou une réservation ? Écrivez-nous.', 'spa' ),
		'url'   => $spa_contact_page ? get_permalink( $spa_contact_page ) : '',
	),
);

$spa_raccourcis = array_filter(
	$spa_raccourcis,
	static function ( $item ) {
		return ! empty( $item['url'] );
	}
);

$spa_soins_url = get_post_type_archive_link( 'soin' );
?>

<header class="page-hero text-center" aria-labelledby="titre-404">
	<div class="container">
		<span class="section-eyebrow"><?php esc_html_e( 'Erreur 404', 'spa' ); ?></span>
		<h1 class="section-title" id="titre-404"><?php esc_html_e( 'Cette page s’est évaporée', 'spa' ); ?></h1>
		<p class="section-lead mx-auto">
			<?php esc_html_e( 'La page que vous cherchez n’existe plus ou a changé d’adresse. Reprenons votre parenthèse là où elle s’est interrompue.', 'spa' ); ?>
		</p>
		<div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
			<a class="btn btn-lumeo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<i class="bi bi-house-door me-1" aria-hidden="true"></i><?php esc_html_e( 'Retour à l’accueil', 'spa' ); ?>
			</a>
			<?php if ( $spa_soins_url ) : ?>
				<a class="btn btn-lumeo-outline" href="<?php echo esc_url( $spa_soins_url ); ?>">
					<?php esc_html_e( 'Découvrir nos soins', 'spa' ); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</header>

<section class="section" aria-labelledby="titre-404-recherche">
	<div class="container">
		<div class="text-center mb-4">
			<h2 class="section-title" id="titre-404-recherche"><?php esc_html_e( 'Rechercher sur le site', 'spa' ); ?></h2>
			<p class="section-lead mx-auto"><?php esc_html_e( 'Indiquez un soin, un espace ou un mot-clé.', 'spa' ); ?></p>
		</div>

		<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="row justify-content-center">
			<div class="col-12 col-md-8 col-lg-6">
				<label class="form-label" for="recherche-404"><?php esc_html_e( 'Votre recherche', 'spa' ); ?></label>
				<div class="d-flex flex-wrap gap-2">
					<input
						type="search"
						id="recherche-404"
						name="s"
						class="form-control flex-grow-1"
						style="min-width: 12rem;"
						value="<?php echo get_search_query(); ?>"
						placeholder="<?php esc_attr_e( 'Massage, hammam, forfait duo…', 'spa' ); ?>">
					<button class="btn btn-lumeo" type="submit">
						<i class="bi bi-search me-1" aria-hidden="true"></i><?php esc_html_e( 'Rechercher', 'spa' ); ?>
					</button>
				</div>
			</div>
		</form>
	</div>
</section>

<?php if ( $spa_raccourcis ) : ?>
	<section class="section section-alt" aria-labelledby="titre-404-raccourcis">
		<div class="container">
			<div class="text-center mb-5">
				<span class="section-eyebrow"><?php esc_html_e( 'Où aller ensuite', 'spa' ); ?></span>
				<h2 class="section-title" id="titre-404-raccourcis"><?php esc_html_e( 'Reprenez par ici', 'spa' ); ?></h2>
			</div>

			<div class="row g-4 justify-content-center">
				<?php foreach ( $spa_raccourcis as $spa_raccourci ) : ?>
					<div class="col-sm-6 col-lg-3">
						<a class="card card-lumeo h-100 text-center text-decoration-none p-4" href="<?php echo esc_url( $spa_raccourci['url'] ); ?>">
							<span class="icon-circle mb-3 mx-auto">
								<i class="bi <?php echo esc_attr( $spa_raccourci['icon'] ); ?>" aria-hidden="true"></i>
							</span>
							<h3 class="h6"><?php echo esc_html( $spa_raccourci['title'] ); ?></h3>
							<p class="soin-meta mb-0"><?php echo esc_html( $spa_raccourci['text'] ); ?></p>
						</a>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
get_footer();
