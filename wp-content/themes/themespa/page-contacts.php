<?php get_header() ?>
<?php if (have_posts()): ?>
    <article>
        <img src="<?php the_post_thumbnail_url() ?>" alt="" class="img-background">
        <div class="container col-6 mx-auto">
            <div class="contacts-content">

                <h1>
                    <?php the_content() ?>
                </h1>
            </div>
        </div>
        <div class="nos-contacts">
            <section>

                <div class="contact">

                    <form action="<?php echo esc_url($_SERVER['REQUEST_URI']); ?>" class="box-msg" method="post">
                        <h3 class="msg"> LEAVE A MESSAGE</h3>

                        <input class="input" type="text" placeholder="Name*" name='nom' required><br>
                        <input class="input" type="e-mail" placeholder="Email*" name='email' required><br>
                        <input class="input" type="text" placeholder="Subject*" name='subject' required><br>
                        <textarea name="message" id="" cols="30" rows="10" placeholder="Message*" required></textarea>
                        <button class="send" name='submit_formulaire_contact'>Envoyer</button>
                    </form>

                    <div class="adr1">
                        <div class="adress1">
                            <b> PHONE </b>
                            <p>
                                <?= get_admin_number() ?>
                            </p>
                        </div>
                        <div class="adress2">
                            <b>WEB</b>
                            <p>Email:
                                <?= get_option('admin_email') ?>
                            </p>
                        </div>

                    </div>

                </div>

            </section>
        </div>
    </article>


<?php else: ?>
    <h1>test 2</h1>
<?php endif; ?>
<?php get_footer() ?>