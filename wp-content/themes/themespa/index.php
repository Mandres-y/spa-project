<?php get_header() ?>
<?php if (have_posts()) : ?>

    <article class="pb-5">
        <section>
            <div class="services">
                <h2 class="s_title"> <?php single_post_title() ?> </h2>
                <p class="s_text"><?php the_content() ?></p>
            </div>
            <div class="parent_card">

                <?php while (have_posts()) :
                    the_post() ?>
                    <div class="cards">
                        <div class="card-thumbnails">
                            <img src="<?php the_post_thumbnail_url() ?>">
                            <?php if (get_post_meta(get_the_ID(), PromoMetaBox::META_KEY, true) === '1') : ?>
                                <div class="promo">
                                    promo
                                </div>
                            <?php endif ?>

                        </div>
                        <div class="cards-content">
                            <div class="cards-title">
                                <?php the_title() ?>
                            </div>
                            <div class="cards-text">
                                <?php the_excerpt() ?>
                                <p class="tarif">
                                    <b> Tarif :</b> À partir de<?= show_meta_price() ?>
                                </p>
                            </div>
                        </div>
                        <div class="view-more">
                            <a href="<?php the_permalink() ?>" class=" btn btn_readmore">Voir plus</a>
                        </div>

                    </div>
                <?php endwhile ?>
            </div>
            <?= spa_pagination();?>
        </section>
    </article>
<?php else : ?>
    <div class="element">
        <h1>Aucune recherche correspondante</h1>
    </div>
<?php endif; ?>

<?php get_footer() ?>