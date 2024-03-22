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
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d120759.47626158594!2d47.5267072!3d-18.943180799999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sfr!2smg!4v1711101794178!5m2!1sfr!2smg"
                            class="map" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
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