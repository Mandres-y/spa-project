<?php get_header() ?>
<?php if (have_posts()): ?>
    <article>
        <section>
            <div class="services">
                <h2 class="s_title"> Nos Services </h2>
                <p class="s_text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Soluta, cupiditate!</p>
            </div>
            <div class="parent_card">

                <?php while (have_posts()):
                    the_post() ?>
                    <div class="card">
                        <img src="<?php the_post_thumbnail_url() ?>">
                        <div class="card-content">
                            <div class="card-title">
                                <?php the_title() ?>
                            </div>
                            <div class="card-text">
                                <?php the_excerpt() ?>
                                <p class="tarif">
                                    <b> Tarif :</b>À partir de 50 € pour 60 minutes.
                                </p>
                            </div>
                        </div>
                        <div class="view-more">
                            <a href="<?php the_permalink() ?>">Voir plus</a>
                        </div>
                        <a href="#" name="addToChart" class="btn btn-success">Ajouter</a>

                    </div>
                <?php endwhile ?>
            </div>
        </section>
    </article>
<?php else: ?>
    <article>
        <section>
        <div class="element">
        <h1>Page intouvable</h1>
    </div>
        </section>
    </article>
<?php endif; ?>

<?php get_footer() ?>