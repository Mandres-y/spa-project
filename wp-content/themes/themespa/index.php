<?php get_header() ?>
<?php if (have_posts()): ?>

    <div class="services">
        <h2 class="s_title"> Nos Services </h2>
        <p class="s_text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Soluta, cupiditate!</p>
    </div>

    <?php while (have_posts()):
        the_post() ?>

        <div class="parent_card">

            <div class="card">
                <img src="<?php the_post_thumbnail() ?>" alt="">
                <div class="card-content">
                    <div class="card-title"><?php the_title() ?></div>
                    <div class="card-text"><?php the_excerpt() ?>
                        <p class="tarif">
                            <b> Tarif :</b>À partir de 50 € pour 60 minutes.
                        </p>
                    </div>
                </div>
                <div class="view-more">
                    <a href="#"><?php the_permalink() ?></a>
                </div>
            </div>

        </div>


    <?php endwhile ?>

<?php else: ?>
    <h1>test 2</h1>
<?php endif; ?>
<?php get_footer() ?>