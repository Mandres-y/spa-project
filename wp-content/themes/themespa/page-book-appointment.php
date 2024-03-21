<?php

/*
Template Name: Booking Page
*/

get_header();
?>

<article class="pb-5">
    <div class="services">
        <h2 class="s_title"> <?php single_post_title() ?> </h2>
    </div>
    <div class="container">
        <div><?= do_shortcode('[bookingpress_form]'); ?></div>
    </div>
</article>
<?php
get_footer();
?>