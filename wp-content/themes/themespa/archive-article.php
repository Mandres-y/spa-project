<?php get_header() ?>
<?php
if (have_posts()) :
?>
    <h2 class="text-center my-5">Actualités : </h2>

    <?php while (have_posts()) :
        the_post(); ?>
        <section class="light">
            <div class="container py-2">

                <div class="postcard light blue">
                    <a class="postcard__img_link" href="#">
                        <img class="postcard__img" src="<?php the_post_thumbnail_url() ?>" alt="Image Title" />
                    </a>
                    <div class="postcard__text t-dark">
                        <h1 class="postcard__title blue"><a href="#"><?php the_title() ?></a></h1>
                        <div class="postcard__subtitle small">
                            <time datetime="2020-05-25 12:00:00">
                                <i class="fas fa-calendar-alt mr-2"></i><?= get_the_date('j M Y', get_the_ID()) ?>
                            </time>
                        </div>
                        <div class="postcard__bar"></div>
                        <div class="postcard__preview-txt"><?php the_excerpt() ?> <button class="btn btn_readmore"><a href="<?php the_permalink() ?>">Lire la suite</a></button>
                        </div>
                        <ul class="postcard__tagbox">
                            <li class="tag__item"><i class="fas fa-tag mr-2"></i><?php the_category() ?></li>
                            <li class="tag__item play blue">
                                <a href="#"><i class="fas fa-user mr-2"></i><?php the_author() ?></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    <?php endwhile; ?>
    </div>
    </div>

    <div class="paginate">
        <?= spa_pagination() ?>
    </div>
    </div>
<?php else : ?>
    <p>Pas d'article disponible...</p>
<?php endif; ?>
<?php get_footer() ?>