<?php get_header() ?>
<?php if (have_posts()) : ?>
    <article>
        <img src="<?php the_post_thumbnail_url() ?>" alt="" class="img-background">
        <div class="container col-6 mx-auto">
            <div class="contacts-content">

                <h1><?php the_content() ?></h1>
            </div>
        </div>
        <div class="nos-contacts">
            <section>

                <div class="contact">

                    <div class="box-msg">
                        <div class="box-block">
                            <h3 class="msg"> LEAVE A MESSAGE</h3>

                            <input type="text" placeholder="Name*"><br>
                            <input type="e-mail" placeholder="Email*"><br>
                            <input type="text" placeholder="Subject*"><br>
                            <textarea name="" id="" cols="30" rows="10" placeholder="Message*"></textarea>
                            <button class="send">Envoyer</button>
                        </div>
                    </div>

                    <div class="adr1">
                        <div class="adress1">
                            <br> <b> PHONE </b><br> <br>
                            <p>+261 80 080 08</p> <br>
                            <p>+261 80 080 08</p>
                        </div>
                        <div class="adress2">
                            <br> <b>WEB</b> <br> <br>
                            <p>MaiL: akondro@gmail.com</p> <br>
                            <p>Website: driblle.com/alysaed</p>
                        </div>

                    </div>

                </div>

            </section>
        </div>
    </article>


<?php else : ?>
    <h1>test 2</h1>
<?php endif; ?>
<?php get_footer() ?>