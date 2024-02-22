<?php

require_once('metaboxes/promo.php');
PromoMetaBox::register();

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

    wp_enqueue_style('icon-css', get_template_directory_uri() . '/public/css/all.css', [], false, 'all');

    // JSS
    wp_deregister_script('jquery');

    wp_enqueue_script('jquery', get_template_directory_uri() . '/public/js/jquery.js', [], '3.7.0', true);
    wp_enqueue_script('bootstrap-js', get_template_directory_uri() . '/public/js/bootstrap.js', ['jquery'], false, true);
    wp_enqueue_script('index-js', get_template_directory_uri() . '/public/js/index.js', ['jquery'], false, true);
    wp_enqueue_script('icon-js', get_template_directory_uri() . '/public/js/all.js', [], false, true);

}
function spa_bloginfo($show)
{
    $show = 'SPA CENTELL';
    return $show;
}

// HOOK
add_action('after_setup_theme', 'spa_supports');
add_action('wp_enqueue_scripts', 'spa_register_styles');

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

add_action('send_headers','site_router');

function site_router(){
    $root = str_replace('index.php', '' ,$_SERVER['SCRIPT_NAME']);
    $url = str_replace($root, '' ,$_SERVER['REQUEST_URI']);
    $url = explode('/', $url);
    
    if(count($url) == 1 && $url[0] == 'connexion'){
        require 'page-connexion.php';
        die();
    }else if(count($url) == 1 && $url[0] == 'profil'){
        require 'page-profil.php';
        die();
    }else if(count($url) == 1 && $url[0] == 'deconnexion'){
        wp_logout();
        header('location:' . $root);
        die();
    }else if(count($url) == 1 && $url[0] == 'inscription'){
        require 'page-inscription.php';
        die();
    }
    
}