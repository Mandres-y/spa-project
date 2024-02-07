<?php get_header() ?>
<?php if (have_posts()): ?>

    <article>
        <section>

            <div class="parent_card">

                <img src="<?php the_post_thumbnail_url('xxlarge') ?>" alt="">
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

        </section>
    </article>


<?php else: ?>
    <h1>test 2</h1>
<?php endif; ?>
<?php get_footer() ?>