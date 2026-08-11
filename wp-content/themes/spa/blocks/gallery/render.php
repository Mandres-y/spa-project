<?php
$eyebrow = isset( $attributes['eyebrow'] ) ? $attributes['eyebrow'] : 'Nos espaces';
$title = isset( $attributes['title'] ) ? $attributes['title'] : 'Un aperçu du spa';
$button_text = isset( $attributes['buttonText'] ) ? $attributes['buttonText'] : 'Voir toute la galerie';
$button_url = isset( $attributes['buttonUrl'] ) ? $attributes['buttonUrl'] : 'galerie.html';
$selected_gallery = isset( $attributes['selectedGallery'] ) && is_array( $attributes['selectedGallery'] ) ? array_map( 'intval', $attributes['selectedGallery'] ) : array();
?>
<section class="section" aria-labelledby="titre-galerie">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
            <div>
                <span class="section-eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
                <h2 class="section-title mb-0" id="titre-galerie"><?php echo esc_html( $title ); ?></h2>
            </div>
            <a class="btn btn-lumeo-outline" href="<?php echo esc_url( $button_url ); ?>"><?php echo esc_html( $button_text ); ?></a>
        </div>

        <?php if ( ! empty( $selected_gallery ) ) : ?>
            <?php
            $gallery_args = array(
                'post_type'      => 'gallery',
                'post_status'    => 'publish',
                'post__in'       => $selected_gallery,
                'posts_per_page' => count( $selected_gallery ),
                'orderby'        => 'post__in',
            );

            $gallery_query = new WP_Query( $gallery_args );
            ?>
            <div class="row g-3">
                <?php if ( $gallery_query->have_posts() ) : ?>
                    <?php while ( $gallery_query->have_posts() ) : $gallery_query->the_post(); ?>
                        <?php
                        $image_url = get_the_post_thumbnail_url( get_the_ID(), 'large' );
                        $image_url = $image_url ? $image_url : get_template_directory_uri() . '/assets/img/massage.svg';
                        ?>
                        <div class="col-6 col-md-4">
                            <a class="galerie-item" href="<?php echo esc_url( $button_url ); ?>">
                                <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy">
                            </a>
                        </div>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
