<div class="col-md-6 col-lg-4">
    <article class="card card-lumeo text-center h-100">
        <img class="card-img-top" src="<?php the_post_thumbnail_url() ?>" alt="<?php the_title() ?>" loading="lazy">
        <div class="card-body p-4">
            <?php $terms = get_the_terms(get_the_ID(), 'offre_category');
            $category_name = '';

            if ($terms && !is_wp_error($terms)) {
                $category_name = $terms[0]->name;
            }
            ?>
            <span class="badge-lumeo mb-3"><?php echo $category_name ?></span>
            <h3 class="h4"><?php the_title() ?></h3>
            <p class="soin-meta"><?php the_field('short_description') ?></p>
            <p class="offre-prix mb-0"><?php the_field('promo_price') ?> €</p>
            <?php
            $pers_number = (int)get_field('pers_number');
            $text = '';
            if ($pers_number == 1) {
                $text = 'par personne';
            } else if ($pers_number >= 2) {
                $text = 'pour ' . $pers_number . ' personnes';
            }
            ?>
            <?php if ($pers_number) : ?>
                <p class="soin-meta mb-3"><?php echo $text ?> — <s><?php the_field('original_price') ?> €</s></p>
            <?php endif ?>
            <a class="btn btn-lumeo" href="<?php echo esc_url( spa_reservation_link() ); ?>">Réserver ce forfait</a>
        </div>
    </article>
</div>