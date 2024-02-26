<?php

require_once('metaboxes/promo.php');
require_once('metaboxes/Price.php');
PrixMetaBox::register();
PromoMetaBox::register();

function spa_supports()
{
    add_theme_support('title-tag');
    add_theme_support("menus");
    add_theme_support('post-thumbnails');
    register_nav_menu('header', 'En tête');
    register_nav_menu('footer', 'Pieds de page');
}


function spa_custom_post_type()
{
    register_post_type('article' , [
        'label' => 'Actualités' ,
        'menu_position' => 3 ,
        'menu_icon' => 'dashicons-text-page' ,
        'supports' => ['title' , 'editor' , 'thumbnail' , 'excerpt'] ,
        'has_archive' => true , 
        'show_in_rest' => true , 
        'public' => true ,
    ]) ;
    }


function spa_register_styles()
{
    // CSS
    wp_enqueue_style('bootstrap-css', get_template_directory_uri() . '/public/css/bootstrap.css', [], false, 'all');

    wp_enqueue_style('style', get_template_directory_uri() . '/style.css', ['bootstrap-css'], false, 'all');

    wp_enqueue_style('icon-css', get_template_directory_uri() . '/public/css/all.css', [], false, 'all');
    
    wp_enqueue_style('responsive-css', get_template_directory_uri() . '/public/css/responsive.css', [], false, 'all');

    // JSS
    wp_deregister_script('jquery');

    wp_enqueue_script('jquery', get_template_directory_uri() . '/public/js/jquery.js', [], '3.7.0', true);
    wp_enqueue_script('bootstrap-js', get_template_directory_uri() . '/public/js/bootstrap.js', ['jquery'], false, true);
    wp_enqueue_script('index-js', get_template_directory_uri() . '/public/js/index.js', ['jquery'], false, true);
    // Transmissions de la variable ajax_url
    wp_localize_script('index-js', 'ajax_object', array('ajax_url' => admin_url('admin-ajax.php')));
    wp_enqueue_script('icon-js', get_template_directory_uri() . '/public/js/all.js', [], false, true);

}
function spa_bloginfo($show)
{
    $show = 'SPA CENTELL';
    return $show;
}

function add_to_chart_ajax() {
    if (isset($_POST['article_id'])) {
        $article_id = intval($_POST['article_id']);
        $quantite = 1; // Vous pouvez ajuster la quantité au besoin

        // Récupérer le panier actuel depuis les cookies
        $panier = isset($_COOKIE['panier']) ? json_decode(stripslashes($_COOKIE['panier']), true) : array();

        if (isset($panier[$article_id])) {
            // Si l'article est déjà dans le panier, mise à jour de la quantité
            $panier[$article_id]['quantite'] += $quantite;
        } else {
            // Sinon, ajouter l'article au panier
            $panier[$article_id] = array('quantite' => $quantite);
        }

        // Mise à jour des cookies avec le nouveau panier
        setcookie('panier', json_encode($panier), time() + 3600, '/'); // Expire dans 1 heure

        // Retournez une réponse (peut être un message de succès ou d'erreur)
        echo 'Article ajouté au panier avec succès !';

        // Assurez-vous de terminer la requête Ajax
        wp_die();
    }
}

// Fonction pour traiter le formulaire de contact
function traiter_formulaire_contact() {
    if (isset($_POST['submit_formulaire_contact'])) {
        $email_admin = get_option('admin_email'); // Récupérer l'e-mail de l'administrateur

        $sujet = 'Sujet: ' . sanitize_text_field($_POST['subject']) . '</br>';
        $message = 'Nom: ' . sanitize_text_field($_POST['nom']) . "\n" . '</br>';
        $message .= 'E-mail: ' . sanitize_email($_POST['email']) . "\n" . '</br>';
        $message .= 'Message: ' . esc_textarea($_POST['message']) . '</br>';

        $headers = array('Content-Type: text/html; charset=UTF-8');

        // Envoyer l'e-mail
        wp_mail($email_admin, $sujet, $message, $headers);
    }
}




// HOOK
add_action('after_setup_theme', 'spa_supports');
add_action('wp_enqueue_scripts', 'spa_register_styles');
add_action('wp_ajax_add_article_to_chart', 'add_article_to_chart_ajax');
add_action('wp_ajax_nopriv_add_article_to_chart', 'add_article_to_chart_ajax');
add_action('init' , 'spa_custom_post_type') ;
// Hook pour traiter le formulaire lorsqu'il est soumis
add_action('init', 'traiter_formulaire_contact');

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

function spa_pagination()
{
    $pages = paginate_links(['type' => 'array']);

    if ($pages === null) {
        return;
    }

echo '<ul class= "pagination">';

foreach ($pages as $page) {
    $active = strpos($page, 'current');

    $class = "page-item";

    if ($active) {
        $class .= 'active';


        echo '<li class=" ' . $class .  '">';
        echo str_replace('page-numbers', 'page-link', $page);
        echo "</li>";
    }
    echo '</ul>';
}
}


// affichage prix d'article
function show_meta_price() {
    $prix_value = get_post_meta(get_the_ID(), PrixMetaBox::PRIX_META_KEY, true);

    if (!empty($prix_value)) {
        // echo '<div>';
        echo ' ' . esc_html($prix_value) . ' € /h';
        // echo '</div>';
    }
}