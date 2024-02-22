<?php get_header() ?>
<?php if (have_posts()): ?>

    <header>
        <div class="contenu">
            <div class="box-header">
                <h2>
                    Booking & <i>SPA</i>.
                </h2>
                <p>
                    <?php the_content() ?>
                </p>
                <button class="booking">RESERVER ></button>

            </div>
        </div>
    </header>

    <article>
        <section>

            <div class="temoignage">
                <section>
                    <div class="contenu">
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
                            <?php while (have_posts()):
                                the_post() ?>

                                <div class="carousel-item active">
                                    <figure class="snip1390">
                                        <img src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/331810/profile-sample3.jpg"
                                            alt="profile-sample3" class="profile" />
                                        <figcaption>
                                            <h2>Eleanor Crisp</h2>
                                            <h4>UX Design</h4>
                                            <blockquote>Dad buried in landslide! Jubilant throngs fill streets! Stunned father
                                                inconsolable -
                                                demands
                                                recount!</blockquote>
                                        </figcaption>
                                    </figure>
                                </div>

                            <?php endwhile ?>
                        </div>

                </section>
    </article>

<?php endif ?>
<?php get_footer() ?>