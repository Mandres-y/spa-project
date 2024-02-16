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
        <div class="register-button">
          <a href="#" class="original-button">S'inscrire</a>
          <a href="#" class="original-button">Se connecter</a>
        </div>
      </div>
    </section>
  </div>

  <section>
    <nav>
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
          'menu_class' => 'lists'
        ]);
        ?>
          <?= get_search_form() ?>
      </div>
    </nav>
  </section>