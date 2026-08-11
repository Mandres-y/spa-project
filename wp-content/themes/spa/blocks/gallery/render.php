<?php
/**
 * Rendu serveur du bloc spa/gallery.
 *
 * Les images proviennent de la médiathèque : wp_get_attachment_image() fournit
 * srcset/sizes et l'attribut alt réel de l'attachement.
 *
 * @package spa
 *
 * @var array $attributes Attributs du bloc.
 */

$spa_eyebrow     = isset( $attributes['eyebrow'] ) ? $attributes['eyebrow'] : '';
$spa_title       = isset( $attributes['title'] ) ? $attributes['title'] : '';
$spa_button_text = isset( $attributes['buttonText'] ) ? $attributes['buttonText'] : '';
$spa_button_url  = isset( $attributes['buttonUrl'] ) ? trim( (string) $attributes['buttonUrl'] ) : '';
$spa_show_button = ! empty( $attributes['showButton'] ) && '' !== $spa_button_url && '' !== $spa_button_text;

$spa_max_images = isset( $attributes['maxImages'] ) ? (int) $attributes['maxImages'] : 0;

$spa_image_ids = isset( $attributes['imageIds'] ) && is_array( $attributes['imageIds'] )
	? array_values( array_filter( array_map( 'intval', $attributes['imageIds'] ) ) )
	: array();

if ( $spa_max_images > 0 ) {
	$spa_image_ids = array_slice( $spa_image_ids, 0, $spa_max_images );
}

$spa_col_class = ( isset( $attributes['columns'] ) && 4 === (int) $attributes['columns'] )
	? 'col-6 col-md-4 col-lg-3'
	: 'col-6 col-md-4';

$spa_titre_id = wp_unique_id( 'titre-galerie-' );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'section' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-labelledby="<?php echo esc_attr( $spa_titre_id ); ?>">
	<div class="container">
		<div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
			<div>
				<?php if ( '' !== $spa_eyebrow ) : ?>
					<span class="section-eyebrow"><?php echo wp_kses_post( $spa_eyebrow ); ?></span>
				<?php endif; ?>
				<h2 class="section-title mb-0" id="<?php echo esc_attr( $spa_titre_id ); ?>">
					<?php echo wp_kses_post( $spa_title ); ?>
				</h2>
			</div>
			<?php if ( $spa_show_button ) : ?>
				<a class="btn btn-lumeo-outline" href="<?php echo esc_url( $spa_button_url ); ?>">
					<?php echo wp_kses_post( $spa_button_text ); ?>
				</a>
			<?php endif; ?>
		</div>

		<?php if ( $spa_image_ids ) : ?>
			<div class="row g-3">
				<?php foreach ( $spa_image_ids as $spa_image_id ) : ?>
					<?php
					$spa_image_html = wp_get_attachment_image(
						$spa_image_id,
						'large',
						false,
						array( 'loading' => 'lazy' )
					);

					if ( ! $spa_image_html ) {
						continue;
					}

					$spa_image_alt = trim( (string) get_post_meta( $spa_image_id, '_wp_attachment_image_alt', true ) );
					if ( '' === $spa_image_alt ) {
						$spa_image_alt = get_the_title( $spa_image_id );
					}
					?>
					<div class="<?php echo esc_attr( $spa_col_class ); ?>">
						<button
							class="galerie-item"
							type="button"
							data-lightbox
							aria-label="<?php echo esc_attr( sprintf( /* translators: %s : description de l'image. */ __( 'Agrandir : %s', 'spa' ), $spa_image_alt ) ); ?>">
							<?php echo $spa_image_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</button>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
