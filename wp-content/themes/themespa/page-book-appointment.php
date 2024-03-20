<?php

/*
Template Name: Booking Page
*/

get_header();

echo '<div class="container">';
echo do_shortcode('[bookingpress_form]');
echo '</div>';
get_footer();
?>