<?php
$title = isset( $attributes['title'] ) ? $attributes['title'] : 'Les soins phares de SPA';
$intro = isset( $attributes['intro'] ) ? $attributes['intro'] : 'Quatre expériences plébiscitées par nos hôtes, à réserver en quelques clics.';
$button_text = isset( $attributes['buttonText'] ) ? $attributes['buttonText'] : 'Voir tous nos soins';
$button_url = isset( $attributes['buttonUrl'] ) ? $attributes['buttonUrl'] : 'soins.html';
$selected_posts = isset( $attributes['selectedPosts'] ) && is_array( $attributes['selectedPosts'] ) ? array_map( 'intval', $attributes['selectedPosts'] ) : array();
?>
<section class="section" aria-labelledby="titre-soins-phares">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-eyebrow">Nos incontournables</span>
            <h2 class="section-title" id="titre-soins-phares"><?php echo esc_html( $title ); ?></h2>
            <p class="section-lead mx-auto"><?php echo esc_html( $intro ); ?></p>
        </div>

        <?php if ( ! empty( $selected_posts ) ) : ?>
            <?php
            $args = array(
                'post_type'      => 'soin',
                'post_status'    => 'publish',
                'post__in'       => $selected_posts,
                'posts_per_page' => count( $selected_posts ),
                'orderby'        => 'post__in',
            );

            $soins_query = new WP_Query( $args );
            ?>
            <div class="row g-4">
                <?php if ( $soins_query->have_posts() ) : ?>
                    <?php while ( $soins_query->have_posts() ) : $soins_query->the_post(); ?>
                        <?php
                        $duration = get_field( 'duration' );
                        $price = get_field( 'price' );
                        $short_description = get_field( 'short_description' );
                        $thumbnail = get_the_post_thumbnail_url( get_the_ID(), 'large' );
                        $thumbnail_url = $thumbnail ? $thumbnail : get_template_directory_uri() . '/assets/img/massage.svg';
                        $reservation_url = home_url( '/reservation.html?soin=' . get_post_field( 'post_name', get_the_ID() ) );
                        ?>
                        <div class="col-sm-6 col-lg-3">
                            <article class="card card-lumeo h-100">
                                <img class="card-img-top" src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy">
                                <div class="card-body">
                                    <h3 class="h5"><?php the_title(); ?></h3>
                                    <?php if ( ! empty( $short_description ) ) : ?>
                                        <p class="soin-meta"><?php echo esc_html( $short_description ); ?></p>
                                    <?php endif; ?>
                                    <p class="soin-meta mb-2"><i class="bi bi-clock me-1" aria-hidden="true"></i><?php echo esc_html( $duration ? $duration . ' min' : '60 min' ); ?></p>
                                    <p class="soin-prix mb-3"><?php echo esc_html( $price ? $price . ' €' : '95 €' ); ?></p>
                                    <a class="btn btn-lumeo-outline btn-sm" href="<?php echo esc_url( $reservation_url ); ?>">Réserver ce soin</a>
                                </div>
                            </article>
                        </div>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="text-center mt-5">
            <a class="btn btn-lumeo" href="<?php echo esc_url( $button_url ); ?>"><?php echo esc_html( $button_text ); ?></a>
        </div>
    </div>
</section>
