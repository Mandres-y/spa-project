<?php get_header() ?>
<?php if (have_posts()): ?>

    <article>
        <section>

            <?php if (get_post_meta(get_the_ID(), PromoMetaBox::META_KEY, true) === '1'): ?>
                <div class="alert alert-info">

                    <h1>Promotion</h1>

                </div>

            <?php endif ?>

            <div class="parent_card">

                <img src="<?php the_post_thumbnail_url('') ?>" alt="">
                <div class="cards-title">
                    <?php the_title() ?>
                </div>
                <div class="cards-text">
                    <?php the_content() ?>
                    <p class="tarif">
                        <b> Tarif :</b>À partir de 50 € pour 60 minutes.
                    </p>
                    <button class="addToChart" data-article-id="<?php the_ID(); ?>">Ajouter au panier</button>
                </div>
            </div>
            <?php
            if (comments_open() || get_comments_number()) {
                comments_template();
            }
            ?>
        </section>
    </article>


<?php else: ?>
    <div class="element">
        <h1>Page intouvable</h1>
    </div>
<?php endif; ?>
<?php get_footer() ?>