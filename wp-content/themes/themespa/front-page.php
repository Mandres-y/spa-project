<?php get_header(); ?>
<?php if (have_posts()) : ?>

    <header>
        <div class="contenu">
            <div class="box-header">
                <h2>
                    Booking & <i>SPA</i>.
                </h2>
                <p>
                    <?php the_content(); ?>
                </p>
                <a href="http://spa.local/book-appointment/"> <button class="booking"> RESERVER ></button></a>
            </div>
        </div>
    </header>

    <!-- <article class="pb-5">
    <section>
        <?php
        $query = new WP_Query([
            'post_type' => '', // Ajoutez ici votre type de publication personnalisé
            'posts_per_page' => 3,
            'post__not_in' => [get_the_ID()],
        ]);
        ?>
        <?php if ($query->have_posts()) : ?>
            <div class="services">
                <h2 class="mt-5">Nos services</h2>
            </div>
            <div class="parent_card">
                <?php while ($query->have_posts()) : $query->the_post(); ?>
                    <div class="cards">
                        <div class="card-thumbnails">
                            <img src="<?php the_post_thumbnail_url() ?>">
                            <?php if (get_post_meta(get_the_ID(), PromoMetaBox::META_KEY, true) === '1') : ?>
                                <div class="promo">promo</div>
                            <?php endif ?>
                        </div>
                        <div class="cards-content">
                            <div class="cards-title">
                                <?php the_title() ?>
                            </div>
                            <div class="cards-text">
                                <?php the_excerpt() ?>
                                <p class="tarif">
                                    <b>Tarif :</b> À partir de <?= show_meta_price() ?>
                                </p>
                            </div>
                        </div>
                        <div class="view-more">
                            <a href="<?php the_permalink() ?>" class="btn btn_readmore">Voir plus</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            <?php
            // Vérifier si le nombre total d'articles est supérieur à 3 pour afficher la pagination
            if ($query->found_posts > 3) {
                echo spa_pagination();
            }
            ?>
        <?php else : ?>
            <p>Pas d'article</p>
        <?php endif ?>
    </section>
</article> -->



    <article>
        <section>
            <div class="temoignage pb-5">
                <section>
                    <div class="contenu mb-3">
                        <h2>Ce que nos clients disent</h2>
                    </div>

                    <div id="demo" class="carousel slide" data-ride="carousel">
                        <!-- Indicators -->
                        <ul class="carousel-indicators">
                            <li data-target="#demo" data-slide-to="0" class="active"></li>
                            <li data-target="#demo" data-slide-to="1"></li>
                            <li data-target="#demo" data-slide-to="2"></li>
                        </ul>
                        <div class="carousel-inner">

                            <?php
                            // Récupérer tous les commentaires
                            $comments = get_comments();

                            // Vérifier s'il y a des commentaires
                            if ($comments) {
                                // Initialiser un compteur pour suivre l'index du commentaire
                                $comment_index = 0;

                                // Boucle à travers chaque commentaire
                                foreach ($comments as $comment) : setup_postdata($comment);
                                    // Obtenez le texte du commentaire
                                    $comment_text = get_comment_text($comment);
                            ?>
                                    <div class="carousel-item <?php echo ($comment_index === 0) ? 'active' : ''; ?>">
                                        <figure class="snip1390">
                                            <img src="<?php echo get_avatar_url($comment->comment_author_email); ?>" alt="profile-sample3" class="profile" />
                                            <figcaption>
                                                <h2><?php echo $comment->comment_author; ?></h2>
                                                <blockquote>
                                                    <?php echo '<p>' . $comment_text . '</p>'; ?>
                                                </blockquote>
                                            </figcaption>
                                        </figure>
                                    </div>
                            <?php
                                    // Incrémenter le compteur
                                    $comment_index++;
                                endforeach;
                            } else {
                                // Aucun commentaire trouvé.
                                echo '<p>Aucun commentaire trouvé.</p>';
                            }
                            ?>

                        </div>
                        <!-- Left and right controls -->
                        <a class="carousel-control-prev arrow-left" href="#demo" data-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </a>
                        <a class="carousel-control-next arrow-rigth" href="#demo" data-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </a>
                    </div>
                </section>
            </div>
        </section>
    </article>

<?php endif; ?>
<?php get_footer(); ?>