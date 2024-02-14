<?php get_header() ?>
<?php if (have_posts()) : ?>

    <article>
        <section>

            <div class="parent_card">

                <img src="<?php the_post_thumbnail_url('') ?>" alt="">
                <div class="card-title">
                    <?php the_title() ?>
                </div>
                <div class="card-text">
                    <?php the_content() ?>
                    <p class="tarif">
                        <b> Tarif :</b>À partir de 50 € pour 60 minutes.
                    </p>
                </div>
            </div>
            <?php
            if (comments_open() || get_comments_number()) {
                comments_template();
            }
            ?>
        </section>
    </article>


<?php else : ?>
    <div class="element">
        <h1>Page intouvable</h1>
    </div>
<?php endif; ?>
<?php get_footer() ?>