<?php get_header() ?>
<?php
if (have_posts()):
    ?>
    <h2 class="text-center">Actualités : </h2>

    <?php while (have_posts()):
        the_post(); ?>
        <div class="offres">
            <section>
                <div class="offre-parent">
                    <div class="offre-content">
                        <img class="card-img-top" src="<?php the_post_thumbnail_url() ?>" alt="Card image">
                        <div class="offre-title">
                            <h3>
                                <?php the_title() ?>
                            </h3>
                            <p class="offre-text">
                                <?php the_excerpt() ?>
                            </p>
                            <div class="small">
                                <span class="date">
                                    <?= get_the_date('j M Y', get_the_ID()) ?>
                                </span>
                                par
                                <span class="author">
                                    <?php the_author() ?>
                                </span>
                            </div>
                            <a href="<?php the_permalink() ?>" class="btn btn-success">Lire la suite</a>

                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
    </div>
    </div>

    <div class="paginate">
        <?= spa_pagination() ?>
    </div>
    </div>
<?php else: ?>
    <p>Pas d'article disponible...</p>
<?php endif; ?>
<?php get_footer() ?>