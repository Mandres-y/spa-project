<!DOCTYPE html>
<html <?php language_attributes() ?>>

<head>
  <meta charset="<?php bloginfo('charset') ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <?php wp_head() ?>
</head>

<body>
  <div class="background">
    <section>
      <div class="head">
        <div class="logo">
          <h1 class="logo-title">
            <?php bloginfo('name') ?>
          </h1>
        </div>


        <!-- option pour charsetnger de langue -->
        <div class="translate">
          <?= do_shortcode('[gtranslate]') ?>
        </div>

        <!-- bouton pour naviguer à la page d'inscription , à la page de connexion , deconnexion, et edit profil -->
        <div class="register-button">
          <?php $user = wp_get_current_user(); ?>
          <?php if ($user->ID == 0) : ?>
            <a class="original-button" href="<?= bloginfo('url'); ?>/connexion">Se connecter</a>
            <a class="original-button" href="<?= bloginfo('url'); ?>/inscription">S'inscrire</a>
          <?php else : ?>
            <div class="hello">
              Salutation <?= $user->user_login; ?>
            </div>
            <a href="<?= bloginfo('url'); ?>/wp-admin/profile.php" class="btn btn-success btn_readmore"><i class="fas fa-user-edit user"></i> Mon pofil</a>
            <a href="<?= bloginfo('url'); ?>/deconnexion" class="btn btn-danger">Deconnexion</a>
          <?php endif ?>
        </div>
      </div>
    </section>
  </div>

  <section>
    <!-- barre de navigation -->
    <nav id="nav">
      <div class="navbar">
        <!-- <ul class="lists">
          <li> <a href="#"> ACCEUIL</a></li>
          <li> <a href="#"> PAGES</a></li>
          <li> <a href="#"> OFFRES</a></li>
          <li> <a href="#"> CONTACTS</a></li>
          <li> <a href="#"> PANIER</a></li>
        </ul> -->
        <?php
        wp_nav_menu([
          'theme_location' => 'header',
          'container' => 'ul',
          'depth' => 2,
          'menu_class' => 'lists',
          'fallback_cb' => 'wp_bootstrap_navwalker::fallback',
          'walker' => new wp_bootstrap_navwalker()
        ]);
        ?>

        <div id="icons"></div>
        <div class="space"></div>
        <!-- bouton pour afficher la barre de recherche -->
        <div>
          <button class="btn btn_readmore" id="search-btn"><i class="fas fa-search srch-icon"></i></button>
        </div>
      </div>

      <!-- barre de recherche -->
      <div class="search-bar">
        <?= get_search_form() ?>
        <div class="red ml-2" id="close-btn"><i class="fas fa-times"></i></div>

      </div>
    </nav>
  </section>