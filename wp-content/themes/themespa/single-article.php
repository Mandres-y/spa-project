<?php get_header() ?>
<?php
if (have_posts()) : the_post();
?>
    <div class="container">

        <div id="articles">
            <div class="row">
                <div class="col-md-8 my-3">
                    <h4 class="card-title mt-2 text-capitalize"><?php the_title() ?></h4>
                    <img class="card-img-top" src="<?php the_post_thumbnail_url() ?>" alt="Card image">
                    <div class="card-body">
                        <div class="desc">
                            <div class="small">
                                <span class="date"><?= get_the_date('j M Y', get_the_ID()) ?></span>
                                par
                                <span class="author"><?php the_author() ?></span>
                            </div>
                        </div>
                        <div class="card-text text-justify">
                            <?php the_content() ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 my-3">
                    <h2>Actualités récent</h2>

                    <?php
                    $query = new WP_Query([
                        'post_type' => 'article',
                        'posts_per_page' => 2,
                        'post__not_in' => [get_the_ID()]
                    ]);
                    ?>
                    <?php if ($query->have_posts()) : ?>
                        <div class="posts">
                            <?php while ($query->have_posts()) : $query->the_post(); ?>
                                <div class="row card my-3">
                                    <div class="col-3">
                                        <div class="images mt-2" style="width: 80px ;">
                                            <img style="width: 100%; height: auto;" src="<?php the_post_thumbnail_url() ?>" alt="">
                                        </div>
                                    </div>
                                    <div class="col-9">
                                        <h5><?php the_title() ?></h5>
                                        <div class="content small"><?php the_excerpt() ?></div>
                                        <div class="link mb-3">
                                            <a href="<?php the_permalink() ?>" class="btn btn-success small btn_readmore">Lire la suite...</a>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>

                </div>
            <?php else : ?>
                <p>Pas d'article</p>

            <?php endif ?>
            </div>
        </div>
    </div>
<?php else : ?>
    <p>Pas d'article disponible...</p>
<?php endif; ?>
<?php get_footer() ?>