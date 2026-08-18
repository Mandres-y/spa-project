<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package spa
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<!-- ======================= NAVBAR ======================= -->
	<nav class="navbar navbar-expand-lg navbar-lumeo fixed-top" aria-label="Navigation principale">
		<div class="container">
			<a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">Lumeo <span>Spa</span></a>
			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Ouvrir le menu">
				<span class="navbar-toggler-icon"></span>
			</button>
			<div class="collapse navbar-collapse" id="navMain">
				<ul class="navbar-nav mx-auto mb-2 mb-lg-0">
					<?php
					$menu_name = 'menu';
					$locations = get_nav_menu_locations();
					$menu_id = isset($locations[$menu_name]) ? $locations[$menu_name] : null;
						if ($menu_id) {
                                    $menu_items = wp_get_nav_menu_items($menu_id); 
									if ($menu_items) {
										foreach ($menu_items as $menu_item) {
											echo '<li class="nav-item"><a class="nav-link" href="' . $menu_item->url . '">' . $menu_item->title . '</a></li>';
										}
									}
						}
					?>
				</ul>
				<div class="d-flex align-items-center gap-3">
					<div class="dropdown">
						<button class="btn btn-sm btn-lumeo-outline dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Choisir la langue">
							<i class="bi bi-globe2 me-1" aria-hidden="true"></i><span data-lang-label>FR</span>
						</button>
						<ul class="dropdown-menu dropdown-menu-end">
							<li><a class="dropdown-item" href="#" data-lang="fr">Français</a></li>
							<li><a class="dropdown-item" href="#" data-lang="en">English</a></li>
						</ul>
					</div>
					<a class="btn btn-lumeo" href="<?php echo esc_url( spa_reservation_link() ); ?>">Réserver</a>
				</div>
			</div>
		</div>
	</nav>
	<main>