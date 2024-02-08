<?php

function spa_supports()
{
    add_theme_support('title-tag');
    add_theme_support("menus");
    add_theme_support('post-thumbnails');
    register_nav_menu('header', 'En tête');
    
}


function spa_register_styles()
{
    // CSS
    wp_enqueue_style('bootstrap-css', get_template_directory_uri() . '/public/css/bootstrap.css', [], false, 'all');

    wp_enqueue_style('style', get_template_directory_uri() . '/style.css', ['bootstrap-css'], false, 'all');

    wp_enqueue_style('icon-css', get_template_directory_uri().'/public/css/all.css', ['style'], false, 'all');

    // JSS
    wp_deregister_script('jquery');

    wp_enqueue_script('jquery', get_template_directory_uri() . '/public/js/jquery.js', [], '3.7.0', true);
    wp_enqueue_script('bootstrap-js', get_template_directory_uri() . '/public/js/bootstrap.js', ['jquery'], false, true);
    wp_enqueue_script('index-js', get_template_directory_uri() . '/public/js/index.js', ['jquery'], false, true);
}
function spa_bloginfo($show) {
    $show = 'SPA CENTELL';
    return $show ;
}


// HOOK
add_action('after_setup_theme', 'spa_supports');
add_action('wp_enqueue_scripts', 'spa_register_styles');


// FILTRE
add_filter('bloginfo', 'spa_bloginfo');