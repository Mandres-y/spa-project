<?php
$eyebrow = isset( $attributes['eyebrow'] ) ? $attributes['eyebrow'] : 'Spa d\'hôtel & resort';
$title = isset( $attributes['title'] ) ? $attributes['title'] : 'Une parenthèse de sérénité, au cœur de votre séjour';
$description = isset( $attributes['description'] ) ? $attributes['description'] : 'Massages signature, rituels d\'exception, piscine intérieure et hammam : Lumeo Spa vous accueille dans un écrin dédié au lâcher-prise.';
$button_text = isset( $attributes['buttonText'] ) ? $attributes['buttonText'] : 'Réserver un soin';
$button_url = ! empty( $attributes['buttonUrl'] ) ? $attributes['buttonUrl'] : spa_link( 'reservation' );
$show_primary_button = isset( $attributes['showPrimaryButton'] ) ? (bool) $attributes['showPrimaryButton'] : true;
$secondary_text = isset( $attributes['secondaryText'] ) ? $attributes['secondaryText'] : 'Découvrir nos soins';
$secondary_url = ! empty( $attributes['secondaryUrl'] ) ? $attributes['secondaryUrl'] : spa_link( 'soins' );
$show_secondary_button = isset( $attributes['showSecondaryButton'] ) ? (bool) $attributes['showSecondaryButton'] : true;
$media_url = isset( $attributes['mediaUrl'] ) && $attributes['mediaUrl'] ? $attributes['mediaUrl'] : get_template_directory_uri() . '/assets/img/hero.svg';
?>
<section class="hero" aria-label="Présentation">
    <img class="hero-media" src="<?php echo esc_url( $media_url ); ?>" alt="" aria-hidden="true">
    <div class="hero-overlay" aria-hidden="true"></div>
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-7">
                <span class="section-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
                <h1><?php echo esc_html( $title ); ?></h1>
                <p class="lead my-4"><?php echo esc_html( $description ); ?></p>
                <div class="d-flex flex-wrap gap-3">
                    <?php if ( $show_primary_button ) : ?>
                        <a class="btn btn-lumeo btn-lg" href="<?php echo esc_url( $button_url ); ?>">
                            <i class="bi bi-calendar-heart me-2" aria-hidden="true"></i><?php echo esc_html( $button_text ); ?>
                        </a>
                    <?php endif; ?>
                    <?php if ( $show_secondary_button ) : ?>
                        <a class="btn btn-lumeo-outline btn-lg" href="<?php echo esc_url( $secondary_url ); ?>"><?php echo esc_html( $secondary_text ); ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
