<?php get_header() ?>
<?php if (have_posts()): ?>
    <article class="pb-5">
        <section>
            <div class="services">
                <h2 class="s_title"> <?php single_post_title()?> </h2>
            </div>

                <?php while (have_posts()):
                    the_post() ?>
                            <div class="container">
                               <?php the_content() ?>
                            </div>
                <?php endwhile ?>
        </section>
    </article>
<?php else: ?>
        <div class="element">
        <h1>Aucune recherche correspondante</h1>
    </div>
<?php endif; ?>

<?php get_footer() ?>