<?php get_header() ?>
<?php if (have_posts()): ?>

    <div class="container">
    <?php if (get_post_meta(get_the_ID(), PromoMetaBox::META_KEY, true) === '1'): ?>
        <div class="alert alert-info text-center mt-4">

            <h4 class="font-weight-bold">Promotion</h4>

        </div>

    <?php endif ?>
        <?php if (have_posts()):
            while (have_posts()):
                the_post(); ?>
                <h1 class="text-center my-3">
                    <?php the_title() ?>
                </h1>
                <p>
                    <img src="<?php the_post_thumbnail_url() ?>" alt="" style="width: 100%; heigth=auto">
                </p>
                <?php the_content() ?>
            <?php endwhile;
        endif; ?>
        <div class="alert alert-warning text-center">
        <b> Tarif :</b> À partir de<?= show_meta_price() ?>
        </div>
        <?php
        if (comments_open() || get_comments_number()) {
            comments_template();
        }
        ?>
    </div>
<?php else: ?>
    <div class="element">
        <h1>Page intouvable</h1>
    </div>
<?php endif; ?>
<?php get_footer() ?>