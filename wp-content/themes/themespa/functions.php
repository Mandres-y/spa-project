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

    wp_enqueue_style('icon-css', get_template_directory_uri() . '/public/css/all.css', ['style'], false, 'all');

    // JSS
    wp_deregister_script('jquery');

    wp_enqueue_script('jquery', get_template_directory_uri() . '/public/js/jquery.js', [], '3.7.0', true);
    wp_enqueue_script('bootstrap-js', get_template_directory_uri() . '/public/js/bootstrap.js', ['jquery'], false, true);
    wp_enqueue_script('index-js', get_template_directory_uri() . '/public/js/index.js', ['jquery'], false, true);
}
function spa_bloginfo($show)
{
    $show = 'SPA CENTELL';
    return $show;
}

function spa_add_custom_box()
{
    add_meta_box('spa_promo', 'promotion', 'spa_render_promo_box', 'post', 'side');
}

function spa_render_promo_box()
{
    ?>
    <input type="hidden" value="0" name="spa_promo">
    <input type="checkbox" value="1" name="spa_promo">
    <label for="spa_promo">Promotion</label>
<?php
}

function spa_save_promo($post_id)
{
    if (array_key_exists('spa_promo', $_POST)) {
        // if($_POST['spa_promo'] === '0') {
        //     delete_post_meta($post_id , 'spa_promo');
        // }
        // else {
        //     update_post_meta($post_id, 'spa_promo', 1);
        // }
        var_dump($_POST);
        die();
    }
}


// HOOK
add_action('after_setup_theme', 'spa_supports');
add_action('wp_enqueue_scripts', 'spa_register_styles');
add_action('add_meta_boxes', 'spa_add_custom_box');
add_action('save_post', 'spa_save_promo');


// FILTRE
add_filter('bloginfo', 'spa_bloginfo');
add_filter('comment_form_submit_button', 'spa_custom_submit_button');
add_filter('comment_form_fields', function ($fields) {

    $fields['comment'] = <<<HTML
    <div class="form-group w-50">
      <label for="comment"> Votre commentaire * :</label>
      <textarea class="form-control" id="comment" name="comment" required></textarea>
    </div>
HTML;
    $fields['author'] = <<<HTML
<div class="form-group w-50">
<label for="author">Nom * :</label>
<input type="author" class="form-control" id="author" name="author" required>
</div>
HTML;
    $fields['email'] = <<<HTML
    <div class="form-group w-50">
  <label for="email">Email * :</label>
  <input type="email" class="form-control" id="email" name="email" required>
</div>
HTML;

    $fields['url'] = <<<HTML
<div class="form-group w-50">
<label for="url">Votre site Web :</label>
<input type="url" class="form-control" id="url" name="url">
</div>
HTML;
    $fields['cookies'] = null;
    return $fields;
});


// replace button submit comment
function spa_custom_submit_button($btn)
{
    $btn = str_replace('class="submit"', 'class="btn btn-danger w-50"', $btn);
    $btn = str_replace('value="Laisser un commentaire"', 'value="Envoyer votre commentaire"', $btn);
    return $btn;
}
