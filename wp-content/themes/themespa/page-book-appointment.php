<?php

/*
Template Name: Calendar Page
*/

get_header();

echo '<div class="container">';
echo do_shortcode('[bookingpress_my_appointments]');
echo '</div>';
// [bookingpress_my_appointments] [bookingpress_form]
get_footer();
?>