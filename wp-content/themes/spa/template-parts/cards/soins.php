<div class="row g-4" id="soins-grid">
    <?php if (have_posts()) : ?>

        <?php while (have_posts()) : the_post();

            $terms = get_the_terms(get_the_ID(), 'soin_category');

            $category_slug = '';

            if ($terms && !is_wp_error($terms)) {
                $category_slug = $terms[0]->slug;
            }

        ?>
            <div class="col-sm-6 col-lg-4" data-categorie="<?php echo esc_attr($category_slug); ?>" data-duree="<?php the_field('duration') ?>" data-prix="<?php the_field('price') ?>">
                <article class="card card-lumeo h-100">
                    <img class="card-img-top" src="<?php the_post_thumbnail_url() ?>" loading="lazy">
                    <div class="card-body">
                        <?php
                        $terms = get_the_terms(get_the_ID(), 'soin_category');

                        if ($terms && !is_wp_error($terms)) :
                        ?>

                            <span class="badge-lumeo mb-2">
                                <?php echo esc_html($terms[0]->name); ?>
                            </span>

                        <?php endif; ?>
                        <h3 class="h5"><?php the_title() ?></h3>
                        <p class="soin-meta"><?php the_field('short_description'); ?></p>
                        <p class="soin-meta mb-1"><i class="bi bi-clock me-1" aria-hidden="true"></i><?php the_field('duration') ?>min</p>
                        <p class="soin-prix mb-3"><?php the_field('price'); ?> €</p>
                        <a class="btn btn-lumeo-outline btn-sm" href="<?php echo esc_url( spa_reservation_link( get_post_field( 'post_name', get_the_ID() ) ) ); ?>">Réserver ce soin</a>
                    </div>
                </article>
            </div>
        <?php endwhile; ?>

    <?php endif; ?>
</div>