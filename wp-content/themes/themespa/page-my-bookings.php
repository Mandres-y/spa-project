<?php

/*
Template Name: Calendar Page
*/

get_header();

echo '<div class="container">';
echo do_shortcode('[hostelpro-list]');
echo '</div>';
// [bookingpress_my_appointments] [bookingpress_form]
get_footer();
?>